<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sewa;
use App\Services\BusinessTransaction;
use App\Services\RentalService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PenyewaController extends Controller
{
    /**
     * Display a listing of active and logged rentals.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', $request->has('search') ? 'all' : 'active');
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
                $q->where('nama_penyewa', 'like', '%'.$searchQuery.'%')
                    ->orWhere('kode_sewa', 'like', '%'.$searchQuery.'%')
                    ->orWhereHas('products', function ($pq) use ($searchQuery) {
                        $pq->where('nama', 'like', '%'.$searchQuery.'%');
                    });
            });
        }

        $sewas = $query->orderBy('id', 'desc')->get();
        $allProducts = Product::orderBy('nama', 'asc')->get();
        $rentalStatusCounts = Sewa::whereIn('status', ['booking', 'active', 'completed', 'cancelled'])
            ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('pages.admin.penyewa.index', compact('sewas', 'statusFilter', 'branchFilter', 'searchQuery', 'allProducts', 'rentalStatusCounts'));
    }

    /**
     * Activate a booking request when items are physically picked up.
     */
    public function activateRental(Request $request, Sewa $sewa): RedirectResponse
    {
        $request->validate([
            'tgl_diambil' => 'required|date|before_or_equal:today',
            'jam_diambil' => 'nullable|date_format:H:i',
            'nama_pengambil' => 'required|string|max:255',
        ]);

        app(RentalService::class)->activate($sewa, $request->all(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Serah terima tercatat.');
    }

    public function returnRental(Request $request, Sewa $sewa): RedirectResponse
    {
        $request->validate([
            'tgl_dikembalikan' => 'required|date|before_or_equal:today',
            'jam_dikembalikan' => 'nullable|date_format:H:i',
            'mode_cuci' => 'nullable|in:auto,direct_ready',
            'conditions' => 'nullable|array',
            'conditions.*.damaged_qty' => 'nullable|integer|min:0',
            'conditions.*.inspection_qty' => 'nullable|integer|min:0',
            'conditions.*.notes' => 'nullable|string|max:1000',
        ]);
        app(RentalService::class)->returnRental($sewa, $request->all(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Pengembalian dan kondisi barang tercatat.');
    }

    /**
     * Manually mark rental washing process as completed before scheduled H+1.
     */
    public function finishWashing(Sewa $sewa): RedirectResponse
    {
        BusinessTransaction::run(function () use ($sewa) {
            $sewa->refresh();
            if (! in_array($sewa->status, ['completed', 'cancelled']) || ! $sewa->tgl_dikembalikan) {
                throw ValidationException::withMessages(['status' => 'Barang belum tercatat kembali.']);
            }
            if ($sewa->status_cuci === 'selesai_cuci') {
                return;
            }

            $sewa->update([
                'status_cuci' => 'selesai_cuci',
                'tgl_selesai_cuci' => date('Y-m-d'),
            ]);
        });

        // Sync available stock in DB for today
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Pencucian barang selesai! Alat telah masuk kembali ke stok ready.');
    }

    /**
     * Cancel an active or pending rental, updating stock.
     */
    public function cancel(Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->cancel($sewa, request()->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Sewa dibatalkan. Barang yang masih keluar tetap menahan stok sampai kembali.');
    }

    /**
     * Update the specified rental booking details.
     */
    public function update(Request $request, Sewa $sewa): RedirectResponse
    {
        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'jaminan' => 'required|string|in:KTP,SIM,Kartu Mahasiswa,Kartu Pelajar',
            'cabang' => 'required|string|in:Situbondo,Bondowoso',
            'tgl_sewa' => 'required|date',
            'jam_sewa' => 'nullable|string|max:10',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa',
            'jam_kembali' => 'nullable|string|max:10',
            'status' => 'required|string|in:pending,booking,active,completed,cancelled',
            'tgl_diambil' => 'nullable|required_if:status,active,completed|date',
            'jam_diambil' => 'nullable|date_format:H:i',
            'nama_pengambil' => 'nullable|required_if:status,active,completed|string|max:255',
            'tgl_dikembalikan' => 'nullable|required_if:status,completed|date',
            'jam_dikembalikan' => 'nullable|string|max:10',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|distinct|exists:products,id',
            'items.*.qty' => 'required|integer|min:1|max:10000',
        ]);

        app(RentalService::class)->edit($sewa, $request->all(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Data penyewa berhasil diperbarui!');
    }
}
