<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Product;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Display a listing of products and categories in admin.
     */
    public function index(Request $request)
    {
        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        if ($endDate < $startDate) {
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 day'));
        }

        $products = Product::with('katalog')->orderBy('id', 'desc')->get();

        foreach ($products as $product) {
            if ($product->status === 'Perbaikan') {
                $product->stock_tersedia = 0;
                continue;
            }

            $rentedQty = \App\Models\SewaItem::where('product_id', $product->id)
                ->whereHas('sewa', function ($q) use ($startDate, $endDate) {
                    $q->whereIn('status', ['pending', 'booking', 'active'])
                      ->where('tgl_sewa', '<=', $endDate)
                      ->where('tgl_kembali', '>=', $startDate);
                })
                ->sum('qty');

            $product->stock_tersedia = max(0, $product->stock - $rentedQty);
        }

        $katalogs = Katalog::orderBy('nama', 'asc')->get();

        return view('pages.admin.katalog.index', compact('products', 'katalogs', 'startDate', 'endDate'));
    }

    /**
     * Store a new catalog category.
     */
    public function store(Request $request)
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
    public function update(Request $request, Katalog $katalog)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:katalogs,nama,' . $katalog->id,
        ]);

        $katalog->update([
            'nama' => $request->nama,
        ]);

        return redirect()->back()->with('success', 'Katalog berhasil diperbarui!');
    }

    /**
     * Remove the specified catalog category.
     */
    public function destroy(Katalog $katalog)
    {
        $katalog->delete();

        return redirect()->back()->with('success', 'Katalog berhasil dihapus!');
    }
}
