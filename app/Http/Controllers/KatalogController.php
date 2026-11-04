<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Product;
use App\Models\SewaItem;
use App\Services\BusinessTransaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KatalogController extends Controller
{
    /**
     * Display a listing of products and categories in admin.
     */
    public function index(Request $request): View
    {
        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        if ($endDate < $startDate) {
            $endDate = Carbon::parse($startDate)->addDay()->toDateString();
        }

        $products = Product::with('katalog')->orderBy('id', 'desc')->get();

        foreach ($products as $product) {
            $washingBufferQty = (int) SewaItem::where('product_id', $product->id)
                ->whereHas('sewa', function ($q) use ($startDate) {
                    $q->whereIn('status', ['completed', 'cancelled'])->whereNotNull('tgl_dikembalikan')
                        ->where('status_cuci', 'proses_cuci')
                        ->where('tgl_selesai_cuci', '>', $startDate);
                })
                ->sum('qty');

            $product->washing_buffer_qty = $washingBufferQty;
            $product->manual_cuci_qty = max(0, intval($product->stock_cuci ?? 0));
            $product->total_cuci_qty = $product->washing_buffer_qty + $product->manual_cuci_qty;

            $product->stock_tersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);
        }

        // Calculate KPI metrics for the selected date range
        $kpiTotalStok = $products->sum('stock');
        $kpiReady = $products->sum('stock_tersedia');

        $kpiDisewa = SewaItem::whereHas('sewa', function ($q) use ($startDate, $endDate) {
            $q->whereIn('status', ['pending', 'booking', 'active'])
                ->where('tgl_sewa', '<=', $endDate)
                ->where(function ($subQ) use ($startDate) {
                    $subQ->where('tgl_kembali', '>=', $startDate)
                        ->orWhere(function ($overdueQ) use ($startDate) {
                            $overdueQ->where('status', 'active')
                                ->where('tgl_kembali', '<', $startDate);
                        });
                });
        })->sum('qty');

        $washingBufferQty = (int) SewaItem::whereHas('sewa', function ($q) use ($startDate) {
            $q->whereIn('status', ['completed', 'cancelled'])->whereNotNull('tgl_dikembalikan')
                ->where('status_cuci', 'proses_cuci')
                ->where('tgl_selesai_cuci', '>', $startDate);
        })->sum('qty');
        $manualCuciQty = $products->sum('stock_cuci');
        $kpiCuci = $washingBufferQty + $manualCuciQty;

        $kpiPerbaikan = $products->sum('stock_perbaikan');
        $kpiInspection = $products->sum('stock_inspection');

        $katalogs = Katalog::orderBy('nama', 'asc')->get();

        return view('pages.admin.katalog.index', compact(
            'products', 'katalogs', 'startDate', 'endDate',
            'kpiTotalStok', 'kpiReady', 'kpiDisewa', 'kpiCuci', 'kpiPerbaikan', 'kpiInspection'
        ));
    }

    /**
     * Store a new catalog category.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:katalogs,nama',
        ]);

        Katalog::create([
            'nama' => $request->nama,
        ]);

        return redirect()->back()->with('success', 'Katalog berhasil ditambahkan!');
    }

    /**
     * Update the specified catalog category.
     */
    public function update(Request $request, Katalog $katalog): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:katalogs,nama,'.$katalog->id,
        ]);

        $katalog->update([
            'nama' => $request->nama,
        ]);

        return redirect()->back()->with('success', 'Katalog berhasil diperbarui!');
    }

    /**
     * Remove the specified catalog category.
     */
    public function destroy(Katalog $katalog): RedirectResponse
    {
        BusinessTransaction::run(function () use ($katalog) {
            if ($katalog->products()->exists()) {
                throw ValidationException::withMessages(['katalog' => 'Pindahkan produk terlebih dahulu. Kategori berisi produk tidak dapat dihapus.']);
            }
            $katalog->delete();
        });

        return redirect()->back()->with('success', 'Katalog berhasil dihapus!');
    }
}
