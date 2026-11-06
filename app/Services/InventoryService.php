<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SewaItem;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /** Maximum simultaneous allocation, rather than summing disjoint bookings. */
    public function available(Product $product, string $start, string $end, ?int $exceptRental = null): int
    {
        $items = $this->allocationItems([$product->id], $end, $exceptRental);

        return $this->availableFromItems($product, $start, $end, $items);
    }

    /** Fetch allocations once for all products, keeping the same availability rules. */
    public function availableMany(Collection $products, string $start, string $end): Collection
    {
        if ($products->isEmpty()) {
            return collect();
        }

        $items = $this->allocationItems($products->pluck('id')->all(), $end)->groupBy('product_id');

        return $products->mapWithKeys(fn (Product $product) => [
            $product->id => $this->availableFromItems($product, $start, $end, $items->get($product->id, collect())),
        ]);
    }

    /** Check all reservations using one shared allocation dataset for this request. */
    public function conflictingRentals(Collection $rentals): Collection
    {
        if ($rentals->isEmpty()) {
            return $rentals;
        }

        $productIds = $rentals->flatMap(fn ($rental) => $rental->items->pluck('product_id'))->unique()->values()->all();
        $latestEnd = $rentals->max(fn ($rental) => $rental->tgl_kembali->toDateString());
        $allocations = $this->allocationItems($productIds, $latestEnd)->groupBy('product_id');

        return $rentals->filter(function ($rental) use ($allocations) {
            $start = $rental->tgl_sewa->toDateString();
            $end = $rental->tgl_kembali->toDateString();

            return $rental->items->contains(function ($item) use ($rental, $allocations, $start, $end) {
                if (! $item->product) {
                    return true;
                }

                $otherItems = $allocations->get($item->product_id, collect())->filter(function ($allocation) use ($rental, $end) {
                    return $allocation->sewa_id != $rental->id
                        && (! in_array($allocation->sewa->status, ['pending', 'booking'])
                            || $allocation->sewa->tgl_sewa->toDateString() <= $end);
                });

                return $this->availableFromItems($item->product, $start, $end, $otherItems) < $item->qty;
            });
        });
    }

    private function allocationItems(array $productIds, string $end, ?int $exceptRental = null): Collection
    {
        return SewaItem::with('sewa')->whereIn('product_id', $productIds)
            ->when($exceptRental, fn ($q) => $q->where('sewa_id', '!=', $exceptRental))
            ->whereHas('sewa', fn ($q) => $q->where(function ($q) use ($end) {
                $q->whereIn('status', ['pending', 'booking'])
                    ->where('tgl_sewa', '<=', $end)
                    ->orWhere('status', 'active')
                    ->orWhere(fn ($q) => $q->whereIn('status', ['completed', 'cancelled'])->whereNotNull('tgl_dikembalikan')->where('status_cuci', 'proses_cuci'))
                    ->orWhere(fn ($q) => $q->where('status', 'cancelled')->whereNotNull('tgl_diambil')->whereNull('tgl_dikembalikan'));
            }))->get();
    }

    private function availableFromItems(Product $product, string $start, string $end, Collection $items): int
    {
        $events = [];
        $add = function (string $from, string $until, int $qty) use (&$events, $start, $end): void {
            $from = max($from, $start);
            $until = min($until, $end);
            if ($from > $until || $qty <= 0) {
                return;
            }
            $after = CarbonImmutable::parse($until)->addDay()->toDateString();
            $events[$from] = ($events[$from] ?? 0) + $qty;
            $events[$after] = ($events[$after] ?? 0) - $qty;
        };
        foreach ($items as $item) {
            $rental = $item->sewa;
            if (in_array($rental->status, ['pending', 'booking', 'active']) || ($rental->status === 'cancelled' && ! $rental->tgl_dikembalikan)) {
                $physicalOut = in_array($rental->status, ['active', 'cancelled']);
                $from = $rental->tgl_sewa->toDateString();
                if ($rental->tgl_diambil) {
                    $from = min($from, $rental->tgl_diambil->toDateString());
                }
                $deadline = $rental->getEffectiveReturnDatetime();
                $overdue = $physicalOut && ($rental->status === 'cancelled' || ($deadline && $deadline->lt(now())));
                $until = $overdue ? $end : max($rental->tgl_kembali->toDateString(), $physicalOut && $deadline ? $deadline->toDateString() : $rental->tgl_kembali->toDateString());
                $add($from, $until, (int) $item->qty);
            } elseif ($rental->tgl_selesai_cuci) {
                $add(
                    ($rental->tgl_dikembalikan ?? $rental->tgl_kembali)->toDateString(),
                    $rental->tgl_selesai_cuci->copy()->subDay()->toDateString(),
                    max(0, $item->qty - $item->damaged_qty - $item->inspection_qty)
                );
            }
        }
        ksort($events);
        $allocated = $peak = 0;
        foreach ($events as $delta) {
            $allocated += $delta;
            $peak = max($peak, $allocated);
        }

        return max(0, (int) $product->stock - (int) $product->stock_cuci - (int) $product->stock_perbaikan - (int) $product->stock_inspection - $peak);
    }

    public function assertAvailable(Product $product, string $start, string $end, int $qty, ?int $exceptRental = null): void
    {
        $available = $this->available($product, $start, $end, $exceptRental);
        if ($available < $qty) {
            throw ValidationException::withMessages(['items' => "Stok {$product->nama} hanya {$available} unit pada periode tersebut; dibutuhkan {$qty}."]);
        }
    }
}
