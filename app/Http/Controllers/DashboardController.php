<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin overview dashboard with live metrics.
     */
    public function index(Request $request)
    {
        Product::syncStockTersediaForToday();

        $targetDate = $request->query('date', date('Y-m-d'));

        // Calculate total revenue from active and completed bookings
        $totalRevenue = Sewa::whereIn('status', ['active', 'completed'])->sum('total_harga');

        // Count active rental bookings
        $activeCount = Sewa::where('status', 'active')->count();

        // Calculate how many units are rented on targetDate
        $rentedOnDate = \App\Models\SewaItem::whereHas('sewa', function ($q) use ($targetDate) {
            $q->whereIn('status', ['pending', 'booking', 'active'])
              ->where('tgl_sewa', '<=', $targetDate)
              ->where('tgl_kembali', '>=', $targetDate);
        })->sum('qty');

        // Count new pending requests
        $newRequestsCount = Sewa::where('status', 'pending')->count();

        // Count items in repair
        // Menghitung jumlah total unit dari seluruh produk yang ada
        $totalproductStock = Product::sum('stock');

        // Fetch recent orders
        $recentOrders = Sewa::with('products')->orderBy('id', 'desc')->take(5)->get();

        // Calculate critical items count on targetDate (stock <= 2)
        $criticalCount = 0;
        $allProducts = Product::all();
        foreach ($allProducts as $p) {
            if ($p->status === 'Perbaikan') continue;

            $rented = \App\Models\SewaItem::where('product_id', $p->id)
                ->whereHas('sewa', function ($q) use ($targetDate) {
                    $q->whereIn('status', ['pending', 'booking', 'active'])
                      ->where('tgl_sewa', '<=', $targetDate)
                      ->where('tgl_kembali', '>=', $targetDate);
                })
                ->sum('qty');
            $avail = max(0, $p->stock - $rented);
            if ($avail <= 2) {
                $criticalCount++;
            }
        }

        // Fetch inventory status by category on targetDate
        $inventoryStats = Katalog::with('products')->get()->map(function ($cat) use ($targetDate) {
            $totalStock = 0;
            $availableStock = 0;

            foreach ($cat->products as $product) {
                if ($product->status === 'Perbaikan') {
                    $totalStock += $product->stock;
                    continue;
                }

                $rentedQty = \App\Models\SewaItem::where('product_id', $product->id)
                    ->whereHas('sewa', function ($q) use ($targetDate) {
                        $q->whereIn('status', ['pending', 'booking', 'active'])
                          ->where('tgl_sewa', '<=', $targetDate)
                          ->where('tgl_kembali', '>=', $targetDate);
                    })
                    ->sum('qty');

                $totalStock += $product->stock;
                $availableStock += max(0, $product->stock - $rentedQty);
            }

            $rentedStock = max(0, $totalStock - $availableStock);
            $percentage = $totalStock > 0 ? round(($rentedStock / $totalStock) * 100) : 0;

            return [
                'nama' => $cat->nama,
                'total' => $totalStock,
                'rented' => $rentedStock,
                'percentage' => $percentage,
            ];
        });

        return view('pages.admin.index', compact(
            'totalRevenue',
            'activeCount',
            'rentedOnDate',
            'newRequestsCount',
            'totalproductStock',
            'recentOrders',
            'inventoryStats',
            'targetDate',
            'criticalCount'
        ));
    }
}
