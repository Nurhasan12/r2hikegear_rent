<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sewa;
use Carbon\CarbonImmutable;

class ProductRentalReportService
{
    public function report(CarbonImmutable $from, CarbonImmutable $to, ?int $categoryId, bool $rentedOnly): array
    {
        $products = Product::with('katalog')->when($categoryId, fn ($query) => $query->where('katalog_id', $categoryId))->orderBy('nama')->get();
        $rows = $products->mapWithKeys(fn ($product) => [$product->id => [
            'name' => $product->nama, 'category' => $product->katalog?->nama ?? 'Tanpa kategori',
            'rentals' => [], 'units' => 0, 'days' => 0, 'unit_days' => 0, 'revenue' => 0,
        ]])->all();
        $rentals = Sewa::with('items')->whereIn('status', ['active', 'completed'])
            ->whereBetween('tgl_sewa', [$from->toDateString(), $to->toDateString()])->get();
        $includedRentals = [];
        foreach ($rentals as $rental) {
            $duration = max(1, (int) $rental->durasi_sewa);
            $items = $rental->items->sortBy('id')->values();
            if ($items->isEmpty()) {
                continue;
            }
            // Allocate the transaction's net amount over ALL items before applying category filters.
            $weights = $items->map(fn ($item) => max(0, (int) $item->qty * (int) $item->harga_unit * $duration));
            if ($weights->sum() === 0) {
                $weights = $items->map(fn ($item) => max(1, (int) $item->qty));
            }
            $weightTotal = $weights->sum();
            $net = max(0, (int) $rental->total_harga - (int) $rental->refunded_rental);
            $allocations = [];
            $remainders = [];
            foreach ($items as $index => $item) {
                $numerator = $net * $weights[$index];
                $allocations[$index] = intdiv($numerator, $weightTotal);
                $remainders[$index] = $numerator % $weightTotal;
            }
            arsort($remainders, SORT_NUMERIC);
            $remaining = $net - array_sum($allocations);
            foreach (array_keys($remainders) as $index) {
                if ($remaining <= 0) {
                    break;
                }
                $allocations[$index]++;
                $remaining--;
            }
            foreach ($items as $index => $item) {
                if (! isset($rows[$item->product_id])) {
                    continue;
                }
                $row = &$rows[$item->product_id];
                if (! isset($row['rentals'][$rental->id])) {
                    $row['rentals'][$rental->id] = true;
                    $row['days'] += $duration;
                }
                $row['units'] += (int) $item->qty;
                $row['unit_days'] += (int) $item->qty * $duration;
                $row['revenue'] += $allocations[$index];
                $includedRentals[$rental->id] = true;
                unset($row);
            }
        }
        $data = collect($rows)->filter(fn ($row) => ! $rentedOnly || count($row['rentals']) > 0)
            ->sortBy([['revenue', 'desc'], ['name', 'asc']])->values();

        return [
            'rows' => $data, 'rental_count' => count($includedRentals),
            'product_count' => $data->filter(fn ($row) => count($row['rentals']) > 0)->count(),
            'units' => $data->sum('units'), 'days' => $data->sum('days'),
            'unit_days' => $data->sum('unit_days'), 'revenue' => $data->sum('revenue'),
        ];
    }
}
