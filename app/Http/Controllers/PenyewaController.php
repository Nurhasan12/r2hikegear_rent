<?php

namespace App\Http\Controllers;

use App\Http\Requests\RentalStageRequest;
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
    public function activateRental(RentalStageRequest $request, Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->activate($sewa, $request->validated(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Serah terima tercatat.');
    }

    public function returnRental(RentalStageRequest $request, Sewa $sewa): RedirectResponse
    {
        app(RentalService::class)->returnRental($sewa, $request->validated(), $request->user());
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Pengembalian, kondisi barang, dan pelunasan tercatat.');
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

        return redirect()->back()->with('success', 'Sewa dibatalkan. Alokasi stok telah dilepas.');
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
            'tgl_diambil' => $sewa->status === 'active' ? 'nullable|date' : 'nullable|required_if:status,active,completed|date',
            'jam_diambil' => 'nullable|date_format:H:i',
            'nama_pengambil' => $sewa->status === 'active' ? 'nullable|string|max:255' : 'nullable|required_if:status,active,completed|string|max:255',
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
