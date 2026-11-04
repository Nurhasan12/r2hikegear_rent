<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sewa;
use App\Services\RentalService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display pending rental requests in admin.
     */
    public function index(): View
    {
        $sewas = Sewa::with('products')
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->get();
        $allProducts = Product::orderBy('nama', 'asc')->get();

        return view('pages.admin.request.index', compact('sewas', 'allProducts'));
    }

    /**
     * Confirm a pending rental request to activate it.
     */
    public function confirm(Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->confirm($sewa);
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Penyewaan dikonfirmasi; harga dan aturan poin tersimpan.');
    }

    public function reject(Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->cancel($sewa, request()->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Permintaan dibatalkan.');
    }
}
