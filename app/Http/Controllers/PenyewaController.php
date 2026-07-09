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
                $q->where('nama_penyewa', 'like', '%' . $searchQuery . '%')
                  ->orWhere('kode_sewa', 'like', '%' . $searchQuery . '%')
                  ->orWhereHas('products', function ($pq) use ($searchQuery) {
                      $pq->where('nama', 'like', '%' . $searchQuery . '%');
                  });
            });
        }

        $sewas = $query->orderBy('id', 'desc')->get();
        $allProducts = Product::orderBy('nama', 'asc')->get();

        return view('pages.admin.penyewa.index', compact('sewas', 'statusFilter', 'branchFilter', 'searchQuery', 'allProducts'));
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

    /**
     * Update the specified rental booking details.
     */
    public function update(Request $request, Sewa $sewa)
    {
        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'jaminan' => 'required|string|in:KTP,SIM,Kartu Mahasiswa,Kartu Pelajar',
            'cabang' => 'required|string|in:Situbondo,Bondowoso',
            'tgl_sewa' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa',
            'status' => 'required|string|in:pending,booking,active,completed,cancelled',
            'tgl_diambil' => 'nullable|required_if:status,active,completed|date',
            'nama_pengambil' => 'nullable|required_if:status,active,completed|string|max:255',
            'tgl_dikembalikan' => 'nullable|required_if:status,completed|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $tglSewaNew = $request->tgl_sewa;
        $tglKembaliNew = $request->tgl_kembali;

        // Cek ketersediaan stok produk untuk rentang tanggal baru
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $rentedQty = \App\Models\SewaItem::where('product_id', $product->id)
                ->where('sewa_id', '!=', $sewa->id)
                ->whereHas('sewa', function ($q) use ($tglSewaNew, $tglKembaliNew) {
                    $q->whereIn('status', ['pending', 'booking', 'active'])
                      ->where('tgl_sewa', '<=', $tglKembaliNew)
                      ->where('tgl_kembali', '>=', $tglSewaNew);
                })
                ->sum('qty');

            $availableForRange = max(0, $product->stock - $rentedQty);

            if ($product->status === 'Perbaikan') {
                $availableForRange = 0;
            }

            $requestedQty = intval($item['qty']);
            if ($availableForRange < $requestedQty) {
                return redirect()->back()->with('error', "Stok untuk {$product->nama} tidak mencukupi untuk rentang tanggal baru tersebut! Hanya tersedia {$availableForRange} unit.");
            }
        }

        // Recalculate duration & price
        $tglSewaDt = new \DateTime($tglSewaNew);
        $tglKembaliDt = new \DateTime($tglKembaliNew);
        $durasiSewa = $tglSewaDt->diff($tglKembaliDt)->days ?: 1;

        // Sync items and calculate price
        $syncData = [];
        $sumHargaPerHari = 0;
        
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $existingItem = $sewa->products->where('id', $product->id)->first();
            $hargaUnit = $existingItem ? $existingItem->pivot->harga_unit : $product->harga_sewa;
            
            $syncData[$product->id] = [
                'qty' => $item['qty'],
                'harga_unit' => $hargaUnit,
            ];
            
            $sumHargaPerHari += ($hargaUnit * intval($item['qty']));
        }

        $totalHarga = $sumHargaPerHari * $durasiSewa;

        // Update data
        $sewa->update([
            'nama_penyewa' => $request->nama_penyewa,
            'alamat' => $request->alamat,
            'no_wa' => $request->no_wa,
            'instagram' => $request->instagram,
            'jaminan' => $request->jaminan,
            'cabang' => $request->cabang,
            'tgl_sewa' => $tglSewaNew,
            'tgl_kembali' => $tglKembaliNew,
            'durasi_sewa' => $durasiSewa,
            'total_harga' => $totalHarga,
            'status' => $request->status,
            'tgl_diambil' => in_array($request->status, ['active', 'completed']) ? $request->tgl_diambil : null,
            'nama_pengambil' => in_array($request->status, ['active', 'completed']) ? $request->nama_pengambil : null,
            'tgl_dikembalikan' => $request->status === 'completed' ? $request->tgl_dikembalikan : null,
        ]);

        // Sync pivot items
        $sewa->products()->sync($syncData);

        // Sync stock
        Product::syncStockTersediaForToday();

        return redirect()->back()->with('success', 'Data penyewa berhasil diperbarui!');
    }
}
