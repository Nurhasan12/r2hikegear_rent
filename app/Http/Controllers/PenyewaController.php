<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\Product;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    /**
     * Display a listing of active and logged rentals.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'active');
        $branchFilter = $request->query('branch', 'All');
        $searchQuery = $request->query('search');

        $query = Sewa::with('products');

        // Apply status filter
        if ($statusFilter === 'booking') {
            $query->where('status', 'booking');
        } elseif ($statusFilter === 'active') {
            $query->where('status', 'active');
        } elseif ($statusFilter === 'completed') {
            $query->where('status', 'completed');
        } elseif ($statusFilter === 'cancelled') {
            $query->where('status', 'cancelled');
        } elseif ($statusFilter === 'all') {
            $query->whereIn('status', ['booking', 'active', 'completed', 'cancelled']);
        }

        // Apply branch filter
        if ($branchFilter !== 'All') {
            $query->where('cabang', $branchFilter);
        }

        // Apply search query
        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('nama_penyewa', 'like', '%' . $searchQuery . '%')
                  ->orWhere('kode_sewa', 'like', '%' . $searchQuery . '%');
            });
        }

        $sewas = $query->orderBy('id', 'desc')->get();

        return view('pages.admin.penyewa.index', compact('sewas', 'statusFilter', 'branchFilter', 'searchQuery'));
    }

    /**
     * Activate a booking request when items are physically picked up.
     */
    public function activateRental(Request $request, Sewa $sewa)
    {
        $request->validate([
            'tgl_diambil' => 'required|date',
            'nama_pengambil' => 'required|string|max:255',
        ]);

        if ($sewa->status !== 'booking') {
            return redirect()->back()->with('error', 'Penyewaan ini tidak berstatus booking.');
        }

        $sewa->update([
            'status' => 'active',
            'tgl_diambil' => $request->tgl_diambil,
            'nama_pengambil' => $request->nama_pengambil,
        ]);

        // Sync available stock in DB for today
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Barang sewaan telah berhasil diserahterimakan, status diubah menjadi Aktif!');
    }

    /**
     * Process return of rental gear, updating stock.
     */
    public function returnRental(Request $request, Sewa $sewa)
    {
        $request->validate([
            'tgl_dikembalikan' => 'required|date',
        ]);

        if ($sewa->status !== 'active') {
            return redirect()->back()->with('error', 'Penyewaan ini tidak aktif.');
        }

        $sewa->update([
            'status' => 'completed',
            'tgl_dikembalikan' => $request->tgl_dikembalikan,
        ]);

        // Sync available stock in DB for today
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Barang sewaan telah berhasil dikembalikan, stok otomatis diperbarui!');
    }

    /**
     * Cancel an active or pending rental, updating stock.
     */
    public function cancel(Sewa $sewa)
    {
        if (!in_array($sewa->status, ['pending', 'booking', 'active'])) {
            return redirect()->back()->with('error', 'Status tidak valid untuk dibatalkan.');
        }

        $sewa->update([
            'status' => 'cancelled'
        ]);

        // Sync available stock in DB for today
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Penyewaan berhasil dibatalkan dan stok dikembalikan.');
    }
}
