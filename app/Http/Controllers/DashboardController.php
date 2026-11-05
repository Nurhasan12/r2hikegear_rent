<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\PointRedemption;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\SewaItem;
use App\Models\StoreHoliday;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin overview dashboard with live metrics.
     */
    public function index(Request $request): View
    {
        $request->validate(['date' => 'nullable|date_format:Y-m-d']);
        $allProducts = Product::syncStockTersediaForToday();
        $targetDate = $request->query('date') ?: date('Y-m-d');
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

        $memberCount = User::where('role', 'member')->count();
        $pendingRedemptionCount = PointRedemption::where('status', 'pending')->count();
        $unreturnedCount = Sewa::where('status', 'active')->where('tgl_kembali', '<', today())->count();

        // Count active rental bookings
        $activeCount = Sewa::where('status', 'active')->count();

        // Calculate how many units are rented on targetDate
        $rentedOnDate = SewaItem::whereHas('sewa', function ($q) use ($targetDate) {
            $q->whereIn('status', ['pending', 'booking', 'active'])
                ->where('tgl_sewa', '<=', $targetDate)
                ->where('tgl_kembali', '>=', $targetDate);
        })->sum('qty');

        // Count new pending requests
        $newRequestsCount = Sewa::where('status', 'pending')->count();

        // Menghitung jumlah total unit dari seluruh produk yang ada
        $totalproductStock = $allProducts->sum('stock');

        // Fetch recent orders
        $recentOrders = Sewa::with('products')->orderBy('id', 'desc')->take(5)->get();

        // 5. Ringkasan Pemakaian Alat / Jumlah Sewa per Alat (Bulan Ini & Hanya yang Pernah Disewa)
        $allProducts->load(['katalog', 'sewaItems' => function ($query) use ($currentYear, $currentMonth) {
            $query->whereHas('sewa', fn ($rental) => $rental->whereIn('status', ['active', 'completed'])
                ->whereYear('tgl_sewa', $currentYear)->whereMonth('tgl_sewa', $currentMonth))->with('sewa');
        }]);
        $equipmentUsageSummary = $allProducts->map(function ($product) use ($currentYear, $currentMonth) {
            $validItems = $product->sewaItems->filter(function ($item) use ($currentYear, $currentMonth) {
                if (! $item->sewa || ! in_array($item->sewa->status, ['active', 'completed'])) {
                    return false;
                }
                $tglSewa = $item->sewa->tgl_sewa;

                return $tglSewa->year == $currentYear && $tglSewa->month == $currentMonth;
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
            ->sortByDesc('total_kali_disewa')
            ->values();

        // Calculate critical items count on targetDate (stock <= 2)
        $criticalCount = 0;
        $availableStock = 0;
        $availability = $targetDate === date('Y-m-d')
            ? $allProducts->pluck('stock_tersedia', 'id')
            : app(InventoryService::class)->availableMany($allProducts, $targetDate, $targetDate);
        foreach ($allProducts as $p) {
            if ($p->status === 'Perbaikan') {
                continue;
            }

            $avail = $availability->get($p->id, 0);
            $availableStock += $avail;
            if ($avail <= 2) {
                $criticalCount++;
            }
        }

        // Fetch inventory status by category on targetDate
        $productsByCategory = $allProducts->groupBy('katalog_id');
        $inventoryStats = Katalog::all()->map(function ($cat) use ($availability, $productsByCategory) {
            $totalStock = 0;
            $availableStock = 0;

            foreach ($productsByCategory->get($cat->id, collect()) as $product) {
                $totalStock += $product->stock;
                if ($product->status === 'Perbaikan') {
                    continue;
                }

                $availableStock += $availability->get($product->id, 0);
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

        // Use the same revenue basis as the overview totals: active/completed rentals + manual income.
        $chartStart = now()->startOfMonth()->subMonths(5);
        $chartEnd = now()->endOfMonth();
        $rentalDaily = Sewa::whereIn('status', ['active', 'completed'])
            ->whereBetween('tgl_sewa', [$chartStart->toDateString(), $chartEnd->toDateString()])
            ->selectRaw('tgl_sewa, SUM(total_harga) as amount')->groupBy('tgl_sewa')->get()
            ->groupBy(fn ($row) => $row->tgl_sewa->format('Y-m'));
        $cashDaily = TransaksiKeuangan::whereBetween('tanggal', [$chartStart->toDateString(), $chartEnd->toDateString()])
            ->selectRaw('tanggal, jenis, SUM(nominal) as amount')->groupBy('tanggal', 'jenis')->get()
            ->groupBy(fn ($row) => $row->tanggal->format('Y-m'));
        $financialHistory = collect(range(0, 5))->map(function ($offset) use ($chartStart, $rentalDaily, $cashDaily) {
            $month = $chartStart->copy()->addMonths($offset);
            $cash = $cashDaily->get($month->format('Y-m'), collect());

            return [
                'label' => $month->translatedFormat('M'),
                'period' => $month->translatedFormat('F Y'),
                'income' => $rentalDaily->get($month->format('Y-m'), collect())->sum('amount') + $cash->where('jenis', 'pemasukan')->sum('amount'),
                'expenses' => $cash->where('jenis', 'pengeluaran')->sum('amount'),
            ];
        });
        $previousRevenue = $financialHistory[4]['income'];
        $revenueGrowth = $previousRevenue > 0 ? round(($monthlyRevenue - $previousRevenue) / $previousRevenue * 100, 1) : null;
        $expenseBreakdown = TransaksiKeuangan::pengeluaran()->bulanIni($currentYear, $currentMonth)
            ->selectRaw('kategori, SUM(nominal) as total')->groupBy('kategori')->orderByDesc('total')->get();
        $rentalStatusCounts = Sewa::whereYear('tgl_sewa', $currentYear)->whereMonth('tgl_sewa', $currentMonth)
            ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $monthlyRentalCount = $rentalStatusCounts->sum();
        $topEquipment = $equipmentUsageSummary->take(5);
        $dueTodayCount = Sewa::where('status', 'active')->whereDate('tgl_kembali', today())->count();
        $discountProducts = $allProducts->filter(fn ($product) => $product->discount_active && $product->discount_bps > 0)
            ->sortBy('nama')->sortBy(fn ($product) => ['active' => 0, 'scheduled' => 1, 'expired' => 2][$product->discount_status] ?? 3)->values();
        $activeDiscountCount = $discountProducts->where('discount_status', 'active')->count();
        $scheduledDiscountCount = $discountProducts->where('discount_status', 'scheduled')->count();

        return view('pages.admin.index', compact(
            'discountProducts', 'activeDiscountCount', 'scheduledDiscountCount',
            'financialHistory', 'revenueGrowth', 'expenseBreakdown', 'rentalStatusCounts',
            'monthlyRentalCount', 'topEquipment', 'availableStock', 'dueTodayCount',
            'memberCount', 'pendingRedemptionCount', 'unreturnedCount',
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
    public function updateHoliday(Request $request): RedirectResponse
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
