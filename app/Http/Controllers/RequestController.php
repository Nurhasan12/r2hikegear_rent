<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    /**
     * Display pending rental requests in admin.
     */
    public function index()
    {
        $sewas = Sewa::with('products')
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->get();
        $allProducts = \App\Models\Product::orderBy('nama', 'asc')->get();

        return view('pages.admin.request.index', compact('sewas', 'allProducts'));
    }

    /**
     * Confirm a pending rental request to activate it.
     */
    public function confirm(Sewa $sewa)
    {
        if ($sewa->status === 'pending') {
            $sewa->update([
                'status' => 'booking'
            ]);

            \App\Models\Product::syncStockTersediaForToday();

            return redirect()->back()->with('success', 'Penyewaan berhasil dikonfirmasi dan berstatus Booking!');
        }

        return redirect()->back()->with('error', 'Status penyewaan tidak valid untuk dikonfirmasi.');
    }

    /**
     * Reject/Cancel a pending rental request.
     */
    public function reject(Sewa $sewa)
    {
        if ($sewa->status === 'pending') {
            $sewa->update([
                'status' => 'cancelled'
            ]);

            \App\Models\Product::syncStockTersediaForToday();

            return redirect()->back()->with('success', 'Pengajuan sewa berhasil ditolak/dibatalkan!');
        }

        return redirect()->back()->with('error', 'Status penyewaan tidak valid untuk ditolak.');
    }
}
