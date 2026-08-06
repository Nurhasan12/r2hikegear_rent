<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\SewaItem;
use App\Models\StoreHoliday;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page with featured products.
     */
    public function index(Request $request)
    {
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+1 day'));

        // Load latest 8 products for the featured list
        $products = Product::with('katalog')
            ->where('status', '!=', 'Perbaikan')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        foreach ($products as $product) {
            $product->stock_tersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);
        }

        $activeHoliday = StoreHoliday::getActiveHoliday();

        return view('pages.landing.index', compact('products', 'activeHoliday'));
    }

    /**
     * Display the full catalog page with date filters.
     */
    public function katalogLengkap(Request $request)
    {
        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        // Ensure dates are valid
        if ($endDate < $startDate) {
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 day'));
        }

        $katalogs = Katalog::orderBy('nama', 'asc')->get();
        $products = Product::with('katalog')->orderBy('nama', 'asc')->get();

        foreach ($products as $product) {
            $product->stock_tersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);

            // Auto status Habis for this specific date range if stock is 0
            if ($product->stock_tersedia <= 0) {
                $product->status = 'Habis';
            }
        }

        $activeHoliday = StoreHoliday::getActiveHoliday();

        return view('pages.landing.katalog-page', compact('products', 'katalogs', 'startDate', 'endDate', 'activeHoliday'));
    }

    /**
     * Show the booking form with selected products.
     */
    public function formPesan(Request $request)
    {
        $itemsJson = $request->query('items', '[]');
        $items = json_decode($itemsJson, true);
        if (!is_array($items)) {
            $items = [];
        }

        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        if ($endDate < $startDate) {
            $endDate = date('Y-m-d', strtotime($startDate . ' +1 day'));
        }

        // If we have single product parameter fallback
        if (empty($items) && $request->filled('product')) {
            $productName = $request->query('product');
            $product = Product::where('nama', $productName)->first();
            if ($product) {
                $items = [[
                    'id' => $product->id,
                    'qty' => $request->query('qty', 1)
                ]];
            }
        }

        $selectedProducts = [];
        $totalHargaSewaPerHari = 0;

        foreach ($items as $item) {
            $product = null;
            if (isset($item['id'])) {
                $product = Product::with('katalog')->find($item['id']);
            } elseif (isset($item['title'])) {
                $product = Product::with('katalog')->where('nama', $item['title'])->first();
            }

            if ($product) {
                $product->stock_tersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);
                $qty = isset($item['qty']) ? intval($item['qty']) : 1;
                if ($qty > $product->stock_tersedia) {
                    $qty = max(1, $product->stock_tersedia);
                }

                $selectedProducts[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'harga_sewa' => $product->harga_sewa,
                ];
                $totalHargaSewaPerHari += ($product->harga_sewa * $qty);
            }
        }

        $activeHoliday = StoreHoliday::getActiveHoliday();

        return view('pages.landing.formpesan-page', compact('selectedProducts', 'totalHargaSewaPerHari', 'startDate', 'endDate', 'activeHoliday'));
    }

    /**
     * Save the rental request and redirect to WhatsApp.
     */
    public function storeSewa(Request $request)
    {
        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_wa' => 'required|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'jaminan' => 'required|string|in:KTP,SIM,Kartu Mahasiswa,Kartu Pelajar',
            'tgl_sewa' => 'required|date|after_or_equal:today',
            'jam_sewa' => 'nullable|string|max:10',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa',
            'jam_kembali' => 'nullable|string|max:10',
            'cabang' => 'required|string|in:Situbondo,Bondowoso',
            'items' => 'required|json', // JSON array of items: [{"product_id":X, "qty":Y}]
        ]);

        // Validate Store Holiday Overlap
        $holidayCheck = StoreHoliday::isDateRangeOverlapping($request->tgl_sewa, $request->tgl_kembali);
        if ($holidayCheck['is_blocked']) {
            return redirect()->back()->withErrors(['tgl_sewa' => $holidayCheck['message']])->withInput();
        }

        $jamSewa = $request->jam_sewa ?: '12:00';
        $jamKembali = $request->jam_kembali ?: '12:00';

        $items = json_decode($request->items, true);
        if (empty($items) || !is_array($items)) {
            return redirect()->back()->withErrors(['items' => 'Anda harus memilih minimal 1 produk dari katalog!'])->withInput();
        }

        // Calculate duration in days
        $tglSewa = new \DateTime($request->tgl_sewa);
        $tglKembali = new \DateTime($request->tgl_kembali);
        $diff = $tglSewa->diff($tglKembali);
        $durasiSewa = $diff->days;
        if ($durasiSewa == 0) {
            $durasiSewa = 1; // Minimum 1 day
        }

        // Verify stock for the specific date range requested
        $totalHarga = 0;
        $validatedItems = [];
        foreach ($items as $item) {
            $productId = $item['product_id'] ?? null;
            $product = Product::find($productId);
            if (!$product) {
                return redirect()->back()->withErrors(['items' => 'Ada produk terpilih yang tidak valid dalam sistem!'])->withInput();
            }

            $qty = intval($item['qty'] ?? 1);
            if ($qty <= 0) {
                $qty = 1;
            }

            $availableForRange = Product::calculateStockTersediaForRange($product, $request->tgl_sewa, $request->tgl_kembali);

            if ($availableForRange < $qty) {
                return redirect()->back()->withErrors(['items' => "Stok untuk {$product->nama} tidak mencukupi untuk rentang tanggal tersebut! Hanya tersedia {$availableForRange} unit."])->withInput();
            }

            $validatedItems[] = [
                'product' => $product,
                'qty' => $qty,
                'harga_unit' => $product->harga_sewa,
            ];

            $totalHarga += ($product->harga_sewa * $qty);
        }

        // Multiply total cost by rental duration
        $totalHarga = $totalHarga * $durasiSewa;

        // Generate unique booking code
        $kodeSewa = 'REN-' . rand(10000, 99999);

        // Save sewa record
        $sewa = Sewa::create([
            'kode_sewa' => $kodeSewa,
            'nama_penyewa' => $request->nama_penyewa,
            'alamat' => $request->alamat,
            'no_wa' => $request->no_wa,
            'instagram' => $request->instagram,
            'jaminan' => $request->jaminan,
            'tgl_sewa' => $request->tgl_sewa,
            'jam_sewa' => $jamSewa,
            'tgl_kembali' => $request->tgl_kembali,
            'jam_kembali' => $jamKembali,
            'durasi_sewa' => $durasiSewa,
            'cabang' => $request->cabang,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        // Save sewa items
        foreach ($validatedItems as $valItem) {
            SewaItem::create([
                'sewa_id' => $sewa->id,
                'product_id' => $valItem['product']->id,
                'qty' => $valItem['qty'],
                'harga_unit' => $valItem['harga_unit'],
            ]);
        }

        // Synchronize available stock in DB for today
        Product::syncStockTersediaForToday();

        // Tentukan nomor admin berdasarkan cabang
        $adminBondowoso = "6285232452682"; // Nomor Admin Malam
        $adminPanji = "6289682736504";     // Nomor Admin Pagi / Utama

        if (strtolower($sewa->cabang) === 'bondowoso') {
            $noAdmin = $adminBondowoso;
        } else {
            $noAdmin = $adminPanji;
        }

        // Construct WhatsApp message URL
        $textProduk = '';
        foreach ($validatedItems as $index => $valItem) {
            $textProduk .= ($index + 1) . ". " . $valItem['product']->nama . " (Rp " . number_format($valItem['harga_unit'], 0, ',', '.') . " x " . $valItem['qty'] . ")\n";
        }

        $teksPesan = "Halo Admin R2HikeGear, saya ingin mengajukan sewa perlengkapan dengan detail berikut:\n\n"
            . "*LOKASI PENGAMBILAN:*\n Cabang: *{$sewa->cabang}*\n\n"
            . "*IDENTITAS PENYEWA:*\n"
            . "• Nama: {$sewa->nama_penyewa}\n"
            . "• No. WA: +62{$sewa->no_wa}\n"
            . "• Instagram: @" . ($sewa->instagram ?? '-') . "\n"
            . "• Alamat: {$sewa->alamat}\n"
            . "• Jaminan: {$sewa->jaminan}\n\n"
            . "*DURASI & WAKTU SEWA:*\n"
            . "• Tgl & Jam Pengambilan: " . $sewa->tgl_sewa->format('d M Y') . " Jam {$sewa->jam_sewa}\n"
            . "• Tgl & Jam Pengembalian: " . $sewa->tgl_kembali->format('d M Y') . " Jam {$sewa->jam_kembali}\n"
            . "• Total Durasi: {$sewa->durasi_sewa} Hari\n\n"
            . "*DAFTAR BARANG:*\n{$textProduk}\n"
            . "*TOTAL HARGA SEWA:*\n *Rp " . number_format($sewa->total_harga, 0, ',', '.') . "*\n\n"
            . "Terima kasih.\n\n";

        $waUrl = "https://wa.me/{$noAdmin}?text=" . rawurlencode($teksPesan);

        return redirect()->away($waUrl);
    }

    public function checkStock(Request $request)
    {
        $productId = $request->query('product_id');
        $startDate = $request->query('tgl_sewa');
        $endDate = $request->query('tgl_kembali');

        // Validasi dasar parameter
        if (!$productId || !$startDate || !$endDate) {
            return response()->json(['error' => 'Parameter tidak lengkap'], 400);
        }

        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }

        $holidayCheck = StoreHoliday::isDateRangeOverlapping($startDate, $endDate);
        if ($holidayCheck['is_blocked']) {
            return response()->json([
                'product_id' => $product->id,
                'stock_tersedia' => 0,
                'is_holiday' => true,
                'message' => $holidayCheck['message']
            ]);
        }

        $stockTersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);

        return response()->json([
            'product_id' => $product->id,
            'stock_tersedia' => $stockTersedia
        ]);
    }
}
