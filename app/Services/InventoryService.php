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
        $details = $this->conflictDetails($rentals);

        return $rentals->filter(fn ($rental) => $details->has($rental->id));
    }

    /** Explain shortages using the same allocations as the availability calculation. */
    public function conflictDetails(Collection $rentals): Collection
    {
        if ($rentals->isEmpty()) {
            return collect();
        }

        $productIds = $rentals->flatMap(fn ($rental) => $rental->items->pluck('product_id'))->unique()->values()->all();
        $latestEnd = $rentals->max(fn ($rental) => $rental->tgl_kembali->toDateString());
        $allocations = $this->allocationItems($productIds, $latestEnd)->groupBy('product_id');
        $details = collect();

        foreach ($rentals as $rental) {
            $start = $rental->tgl_sewa->toDateString();
            $end = $rental->tgl_kembali->toDateString();
            $shortages = [];
            foreach ($rental->items as $item) {
                $product = $item->product;
                $others = $allocations->get($item->product_id, collect())->filter(fn ($allocation) => $allocation->sewa_id != $rental->id);
                $available = $product ? $this->availableFromItems($product, $start, $end, $others) : 0;
                if ($product && $available >= $item->qty) {
                    continue;
                }
                $reasons = [];
                foreach ($others as $allocation) {
                    $period = $this->allocationPeriod($allocation, $end);
                    if (! $period || $period['qty'] <= 0 || $period['from'] > $end || $period['until'] < $start) {
                        continue;
                    }
                    $source = $allocation->sewa;
                    $deadline = $source->getEffectiveReturnDatetime();
                    $washing = in_array($source->status, ['completed', 'cancelled']);
                    $overdue = $source->status === 'active' && $deadline?->isPast();
                    $reasons[] = [
                        'label' => $washing ? 'Dalam proses cuci' : ($overdue ? 'Barang terlambat kembali' : 'Jadwal bertabrakan'),
                        'qty' => $period['qty'],
                        'rental' => $source,
                        'suggestion' => $washing
                            ? 'Pastikan pencucian dan pengecekan kondisi selesai sebelum pengambilan. Catat selesai cuci setelah barang benar-benar siap; jika waktunya tidak cukup, siapkan barang pengganti dan konfirmasikan ke penyewa.'
                            : ($overdue
                                ? 'Hubungi penyewa pada transaksi di atas untuk memastikan waktu pengembalian. Setelah barang diterima, catat pengembalian dan selesaikan cuci atau pemeriksaan sebelum pengambilan berikutnya. Jika belum pasti kembali tepat waktu, siapkan barang pengganti.'
                                : 'Koordinasikan perubahan jadwal atau barang pengganti dengan penyewa, lalu perbarui transaksi sesuai kesepakatan. Pastikan alokasi pada periode yang sama tidak melebihi stok.'),
                        'description' => $washing
                            ? 'Perkiraan selesai cuci '.$source->tgl_selesai_cuci->translatedFormat('d M Y H:i').' WIB.'
                            : ($overdue
                                ? 'Tenggat kembali '.$deadline->translatedFormat('d M Y H:i').' WIB. Belum tercatat kembali; stok tetap tertahan meskipun jadwal sewa berbeda.'
                                : 'Jadwal sewa '.$period['from'].' sampai '.$period['until'].'.'),
                    ];
                }
                foreach (['stock_cuci' => 'Stok cuci manual', 'stock_perbaikan' => 'Dalam perbaikan', 'stock_inspection' => 'Menunggu pemeriksaan'] as $field => $label) {
                    if ($product && $product->$field > 0) {
                        $reasons[] = ['label' => $label, 'qty' => (int) $product->$field, 'rental' => null,
                            'description' => 'Tercatat pada kondisi stok produk; sumber transaksi tidak tersedia pada catatan ini.',
                            'suggestion' => match ($field) {
                                'stock_cuci' => 'Selesaikan pencucian dan pengecekan sebelum pengambilan. Perbarui stok cuci setelah barang benar-benar siap.',
                                'stock_perbaikan' => 'Pastikan estimasi perbaikan selesai sebelum pengambilan. Kembalikan ke stok siap hanya setelah alat diperiksa dan layak disewa; siapkan pengganti jika belum siap.',
                                default => 'Periksa kondisi barang sebelum pengambilan, lalu catat hasilnya sebagai siap, cuci, atau perbaikan. Siapkan pengganti jika barang belum layak disewa.',
                            }];
                    }
                }
                if (! $product || $reasons === []) {
                    $reasons[] = ['label' => $product ? 'Stok total tidak mencukupi' : 'Produk tidak tersedia', 'qty' => null, 'rental' => null,
                        'description' => $product ? 'Stok total produk '.$product->stock.' unit.' : 'Produk pada transaksi ini sudah tidak ditemukan.',
                        'suggestion' => 'Konfirmasikan barang pengganti, pengurangan jumlah, atau perubahan jadwal dengan penyewa dan perbarui transaksi. Tambahkan stok hanya jika unit fisiknya sudah tersedia dan layak disewa.'];
                }
                $shortages[] = ['product' => $product?->nama ?? 'Produk lama', 'needed' => (int) $item->qty, 'available' => $available, 'reasons' => $reasons];
            }
            if ($shortages !== []) {
                $details->put($rental->id, $shortages);
            }
        }

        return $details;
    }

    /** Allocation dates are shared by availability and its explanation. */
    private function allocationPeriod(SewaItem $item, string $end): ?array
    {
        $rental = $item->sewa;
        if (in_array($rental->status, ['pending', 'booking', 'active'])) {
            $physicalOut = $rental->status === 'active';
            $from = $rental->tgl_sewa->toDateString();
            if ($rental->tgl_diambil) {
                $from = min($from, $rental->tgl_diambil->toDateString());
            }
            $deadline = $rental->getEffectiveReturnDatetime();
            $overdue = $physicalOut && $deadline && $deadline->lt(now());
            $until = $overdue ? $end : max($rental->tgl_kembali->toDateString(), $physicalOut && $deadline ? $deadline->toDateString() : $rental->tgl_kembali->toDateString());

            return ['from' => $from, 'until' => $until, 'qty' => (int) $item->qty];
        }
        if ($rental->tgl_selesai_cuci) {
            // Date-only searches reserve every day touched by washing. For today's
            // live stock, release the units as soon as the exact ready time passes.
            $until = $rental->tgl_selesai_cuci->copy()->subSecond()->toDateString();
            if ($rental->tgl_selesai_cuci->lte(now()) && $end >= today()->toDateString()) {
                $until = min($until, today()->subDay()->toDateString());
            }
            return [
                'from' => ($rental->tgl_dikembalikan ?? $rental->tgl_kembali)->toDateString(),
                'until' => $until,
                'qty' => max(0, $item->qty - $item->damaged_qty - $item->inspection_qty),
            ];
        }

        return null;
    }

    private function allocationItems(array $productIds, string $end, ?int $exceptRental = null): Collection
    {
        return SewaItem::with('sewa')->whereIn('product_id', $productIds)
            ->when($exceptRental, fn ($q) => $q->where('sewa_id', '!=', $exceptRental))
            ->whereHas('sewa', fn ($q) => $q->where(function ($q) use ($end) {
                $q->whereIn('status', ['pending', 'booking'])
                    ->whereDate('tgl_sewa', '<=', $end)
                    ->orWhere('status', 'active')
                    ->orWhere(fn ($q) => $q->whereIn('status', ['completed', 'cancelled'])->whereNotNull('tgl_dikembalikan')->where('status_cuci', 'proses_cuci'));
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
            $period = $this->allocationPeriod($item, $end);
            if ($period) {
                $add($period['from'], $period['until'], $period['qty']);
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
