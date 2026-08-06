<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\StoreHoliday;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin overview dashboard with live metrics.
     */
    public function index(Request $request)
    {
        Product::syncStockTersediaForToday();

        $targetDate = $request->query('date', date('Y-m-d'));
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // Fetch Store Holiday configuration
        $storeHoliday = StoreHoliday::firstOrCreate(['id' => 1]);

        // 1. Total Pendapatan Seluruhnya (Lifetime Revenue)
        $sewaIncomeLifetime = Sewa::whereIn('status', ['active', 'completed'])->sum('total_harga');
        $manualIncomeLifetime = TransaksiKeuangan::pemasukan()->sum('nominal');
        $totalRevenue = $sewaIncomeLifetime + $manualIncomeLifetime;

        // 2. Total Pendapatan Bulan Ini (Reset Setiap Tgl 1)
        $sewaIncomeMonth = Sewa::whereIn('status', ['active', 'completed'])
            ->whereYear('tgl_sewa', $currentYear)
            ->whereMonth('tgl_sewa', $currentMonth)
            ->sum('total_harga');
        $manualIncomeMonth = TransaksiKeuangan::pemasukan()
            ->bulanIni($currentYear, $currentMonth)
            ->sum('nominal');
        $monthlyRevenue = $sewaIncomeMonth + $manualIncomeMonth;

        // 3. Pengeluaran Bulan Ini
        $monthlyExpenses = TransaksiKeuangan::pengeluaran()
            ->bulanIni($currentYear, $currentMonth)
            ->sum('nominal');

        // 4. Saldo Sisa Bulan Ini (Net Cashflow Bulan Ini)
        $monthlyNetBalance = $monthlyRevenue - $monthlyExpenses;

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

        // Menghitung jumlah total unit dari seluruh produk yang ada
        $totalproductStock = Product::sum('stock');

        // Fetch recent orders
        $recentOrders = Sewa::with('products')->orderBy('id', 'desc')->take(5)->get();

        // 5. Ringkasan Pemakaian Alat / Jumlah Sewa per Alat (Bulan Ini & Hanya yang Pernah Disewa)
        $equipmentUsageSummary = Product::with(['katalog', 'sewaItems.sewa'])
            ->get()
            ->map(function ($product) use ($currentYear, $currentMonth) {
                $validItems = $product->sewaItems->filter(function ($item) use ($currentYear, $currentMonth) {
                    if (!$item->sewa || !in_array($item->sewa->status, ['active', 'completed'])) {
                        return false;
                    }
                    $tglSewa = $item->sewa->tgl_sewa;
                    return $tglSewa && $tglSewa->year == $currentYear && $tglSewa->month == $currentMonth;
                });

                $totalKaliDisewa = $validItems->pluck('sewa_id')->unique()->count();
                $totalUnitDisewa = $validItems->sum('qty');

                $totalPendapatanAlat = $validItems->sum(function ($item) {
                    $durasi = $item->sewa->durasi_sewa ?? 1;
                    return $item->qty * $item->harga_unit * $durasi;
                });

                return [
                    'id' => $product->id,
                    'nama' => $product->nama,
                    'katalog' => $product->katalog->nama ?? 'Umum',
                    'stock' => $product->stock,
                    'stock_tersedia' => $product->stock_tersedia,
                    'harga_sewa' => $product->harga_sewa,
                    'status' => $product->status,
                    'total_kali_disewa' => $totalKaliDisewa,
                    'total_unit_disewa' => $totalUnitDisewa,
                    'total_pendapatan' => $totalPendapatanAlat,
                ];
            })
            ->filter(function ($item) {
                return $item['total_unit_disewa'] > 0;
            })
            ->sortByDesc('total_unit_disewa')
            ->values();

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
            'monthlyRevenue',
            'monthlyExpenses',
            'monthlyNetBalance',
            'activeCount',
            'rentedOnDate',
            'newRequestsCount',
            'totalproductStock',
            'recentOrders',
            'equipmentUsageSummary',
            'inventoryStats',
            'targetDate',
            'criticalCount',
            'storeHoliday'
        ));
    }

    /**
     * Update store holiday configurations.
     */
    public function updateHoliday(Request $request)
    {
        $request->validate([
            'is_active' => 'nullable',
            'tgl_mulai' => 'required_if:is_active,1,on,true|nullable|date',
            'tgl_selesai' => 'required_if:is_active,1,on,true|nullable|date|after_or_equal:tgl_mulai',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $isActive = $request->has('is_active') && ($request->is_active == 1 || $request->is_active == 'on' || $request->is_active == 'true');

        $holiday = StoreHoliday::firstOrCreate(['id' => 1]);
        $holiday->update([
            'is_active' => $isActive,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'keterangan' => $request->keterangan,
        ]);

        $msg = $holiday->is_active
            ? 'Fitur Libur Toko berhasil DIAKTIFKAN! Banner pemberitahuan libur & pemblokiran transaksi pada periode libur otomatis berlaku.'
            : 'Fitur Libur Toko berhasil DINONAKTIFKAN! Toko kembali beroperasi secara normal.';

        return redirect()->back()->with('success', $msg);
    }
}
