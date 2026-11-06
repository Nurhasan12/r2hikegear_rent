<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use App\Models\PointRule;
use App\Models\Product;
use App\Models\Sewa;
use App\Models\StoreHoliday;
use App\Models\Voucher;
use App\Services\InventoryService;
use App\Services\RentalService;
use App\Services\VoucherService;
use App\Support\PointAmount;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LandingController extends Controller
{
    public function trackRental(Request $request): Response
    {
        $request->validate(['kode' => $request->has('kode') ? 'required|string|max:50' : 'nullable|string|max:50']);
        $code = strtoupper(trim((string) $request->query('kode', '')));
        // Retrieve tracking details and the renter name; omit contact details and internal notes.
        $rental = $code === '' ? null : Sewa::query()->select([
            'id', 'kode_sewa', 'nama_penyewa', 'status', 'cabang', 'tgl_sewa', 'jam_sewa', 'tgl_kembali', 'jam_kembali',
            'durasi_sewa', 'tgl_diambil', 'jam_diambil', 'tgl_dikembalikan', 'jam_dikembalikan',
            'status_cuci', 'tgl_selesai_cuci', 'rental_subtotal', 'voucher_discount', 'point_discount',
            'total_harga', 'late_fee', 'late_fee_hours', 'paid_amount', 'paid_at', 'refunded_rental',
        ])->with(['items' => fn ($query) => $query->select('id', 'sewa_id', 'product_id', 'qty', 'harga_unit'),
            'items.product:id,nama,image'])->where('kode_sewa', $code)->first();

        return response()->view('pages.landing.track-rental', [
            'rental' => $rental, 'code' => $code,
            'metaTitle' => 'Lacak Pesanan · R2Hikegear', 'metaRobots' => 'noindex, nofollow',
        ])->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function checkVoucher(Request $request, VoucherService $vouchers): JsonResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:50', 'subtotal' => 'required|integer|min:1|max:2000000000',
            'phone' => 'nullable|string|max:30',
        ]);
        $member = $request->user()?->role === 'member' ? $request->user() : null;
        $quote = $vouchers->quote($data['code'], (int) $data['subtotal'], $member, $member?->phone ?: ($data['phone'] ?? ''));
        $voucher = $quote['voucher'];

        return response()->json([
            'code' => $voucher->code, 'discount' => $quote['discount'],
            'description' => 'Voucher '.$voucher->code.' berhasil dipakai: potongan Rp '.number_format($quote['discount'], 0, ',', '.').'.',
        ]);
    }

    /**
     * Display the landing page with featured products.
     */
    public function index(Request $request): View
    {
        $startDate = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+1 day'));

        // Load latest 8 products for the featured list
        $products = Product::with('katalog')
            ->where('status', '!=', 'Perbaikan')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        $availability = app(InventoryService::class)->availableMany($products, $startDate, $endDate);
        foreach ($products as $product) {
            $product->stock_tersedia = $availability->get($product->id, 0);
        }

        $activeHoliday = StoreHoliday::getActiveHoliday();

        return view('pages.landing.index', compact('products', 'activeHoliday'));
    }

    /**
     * Display the full catalog page with date filters.
     */
    public function katalogLengkap(Request $request): View
    {
        $request->validate(['start_date' => 'nullable|date_format:Y-m-d', 'end_date' => 'nullable|date_format:Y-m-d']);
        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        // Ensure dates are valid
        if ($endDate < $startDate) {
            $endDate = Carbon::parse($startDate)->addDay()->toDateString();
        }

        $katalogs = Katalog::orderBy('nama', 'asc')->get();
        $products = Product::with('katalog')->orderBy('nama', 'asc')->get();

        $availability = app(InventoryService::class)->availableMany($products, $startDate, $endDate);
        foreach ($products as $product) {
            $product->stock_tersedia = $availability->get($product->id, 0);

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
    public function formPesan(Request $request): View
    {
        $request->validate(['start_date' => 'nullable|date_format:Y-m-d', 'end_date' => 'nullable|date_format:Y-m-d', 'items' => 'nullable|json']);
        $itemsJson = $request->query('items', '[]');
        $items = json_decode($itemsJson, true);
        if (! is_array($items)) {
            $items = [];
        }

        $startDate = $request->query('start_date', date('Y-m-d'));
        $endDate = $request->query('end_date', date('Y-m-d', strtotime('+1 day')));

        if ($endDate < $startDate) {
            $endDate = Carbon::parse($startDate)->addDay()->toDateString();
        }

        // If we have single product parameter fallback
        if (empty($items) && $request->filled('product')) {
            $productName = $request->query('product');
            $product = Product::where('nama', $productName)->first();
            if ($product) {
                $items = [[
                    'id' => $product->id,
                    'qty' => $request->query('qty', 1),
                ]];
            }
        }

        $selectedProducts = [];
        $totalHargaSewaPerHari = 0;

        foreach ($items as $item) {
            $product = null;
            if (isset($item['id'])) {
                $product = Product::with('katalog')->whereKey($item['id'])->first();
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
                    'harga_sewa' => $product->rental_price,
                ];
                $totalHargaSewaPerHari += ($product->rental_price * $qty);
            }
        }

        $activeHoliday = StoreHoliday::getActiveHoliday();

        $member = $request->user()?->role === 'member' ? $request->user() : null;
        $pointRule = $member ? PointRule::current() : null;
        $memberVouchers = $member ? Voucher::withCount([
            'uses as total_uses_count' => fn ($q) => $q->whereNull('released_at'),
            'uses as member_uses_count' => fn ($q) => $q->whereNull('released_at')->where('member_id', $member->id),
        ])->where('active', true)->whereDate('starts_on', '<=', today())->whereDate('ends_on', '>=', today())
            ->where(fn ($q) => $q->whereIn('audience', ['general', 'members'])
                ->orWhere(fn ($personal) => $personal->where('audience', 'personal')->where('member_id', $member->id)))->orderBy('ends_on')->get() : collect();

        return view('pages.landing.formpesan-page', compact('selectedProducts', 'totalHargaSewaPerHari', 'startDate', 'endDate', 'activeHoliday', 'member', 'pointRule', 'memberVouchers'));
    }

    /**
     * Save the rental request and redirect to WhatsApp.
     */
    public function storeSewa(Request $request): RedirectResponse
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
            'voucher_code' => 'nullable|string|max:50',
            'loyalty_option' => 'nullable|in:none,points,voucher,both',
            'redeem_points' => ['nullable', 'required_if:loyalty_option,points,both', 'regex:/^\d{1,10}(\.\d{1,4})?$/'],
            'payment_method' => 'required|in:cash,qris',
            'items' => 'required|json', // JSON array of items: [{"product_id":X, "qty":Y}]
        ]);
        if ($request->filled('loyalty_option')) {
            $request->merge([
                'voucher_code' => in_array($request->input('loyalty_option'), ['voucher', 'both']) ? $request->input('voucher_code') : null,
                'redeem_points' => in_array($request->input('loyalty_option'), ['points', 'both']) ? $request->input('redeem_points') : null,
            ]);
            if (in_array($request->input('loyalty_option'), ['voucher', 'both'])) {
                $request->validate(['voucher_code' => 'required|string|max:50']);
            }
        }

        // Validate Store Holiday Overlap
        $holidayCheck = StoreHoliday::isDateRangeOverlapping($request->tgl_sewa, $request->tgl_kembali, $request->cabang);
        if ($holidayCheck['is_blocked']) {
            return redirect()->back()->withErrors(['cabang' => $holidayCheck['message']])->withInput();
        }

        $jamSewa = $request->jam_sewa ?: '12:00';
        $jamKembali = $request->jam_kembali ?: '12:00';

        $items = json_decode($request->items, true);
        if (empty($items) || ! is_array($items)) {
            return redirect()->back()->withErrors(['items' => 'Anda harus memilih minimal 1 produk dari katalog!'])->withInput();
        }

        $member = $request->user()?->role === 'member' ? $request->user() : null;
        [$sewa, $validatedItems] = app(RentalService::class)->create(
            [...$request->all(), 'jam_sewa' => $jamSewa, 'jam_kembali' => $jamKembali], $items, $member
        );
        Product::syncStockTersediaForToday();

        // Tentukan nomor admin berdasarkan cabang
        $adminBondowoso = '6285232452682'; // Nomor Admin Malam
        $adminPanji = '6289682736504';     // Nomor Admin Pagi / Utama

        if (strtolower($sewa->cabang) === 'bondowoso') {
            $noAdmin = $adminBondowoso;
        } else {
            $noAdmin = $adminPanji;
        }

        // Construct WhatsApp message URL
        $textProduk = '';
        foreach ($validatedItems as $index => $valItem) {
            $textProduk .= ($index + 1).'. '.$valItem['product']->nama.' (Rp '.number_format($valItem['harga_unit'], 0, ',', '.').' x '.$valItem['qty'].")\n";
        }

        $teksPesan = "Halo Admin R2HikeGear, saya ingin mengajukan sewa perlengkapan dengan detail berikut:\n\n"
            ."*KODE RENTAL:* {$sewa->kode_sewa}\n"
            .'Lacak pesanan: '.route('rental.track', ['kode' => $sewa->kode_sewa])."\n\n"
            ."*LOKASI PENGAMBILAN:*\n Cabang: *{$sewa->cabang}*\n\n"
            ."*IDENTITAS PENYEWA:*\n"
            ."• Nama: {$sewa->nama_penyewa}\n"
            ."• No. WA: +62{$sewa->no_wa}\n"
            .'• Instagram: @'.($sewa->instagram ?? '-')."\n"
            ."• Alamat: {$sewa->alamat}\n"
            ."• Jaminan: {$sewa->jaminan}\n\n"
            ."*DURASI & WAKTU SEWA:*\n"
            .'• Tgl & Jam Pengambilan: '.$sewa->tgl_sewa->format('d M Y')." Jam {$sewa->jam_sewa}\n"
            .'• Tgl & Jam Pengembalian: '.$sewa->tgl_kembali->format('d M Y')." Jam {$sewa->jam_kembali}\n"
            ."• Total Durasi: {$sewa->durasi_sewa} Hari\n\n"
            ."*DAFTAR BARANG:*\n{$textProduk}\n"
            ."*TOTAL HARGA SEWA:*\n *Rp ".number_format($sewa->total_harga, 0, ',', '.')."*\n\n"
            ."Terima kasih.\n\n";

        $redemption = $sewa->relationLoaded('redemption') ? $sewa->getRelation('redemption') : null;
        if ($redemption) {
            $teksPesan .= '*PERMINTAAN PENUKARAN POIN:* '.PointAmount::label($redemption->units).' poin'
                .' (Rp '.number_format($redemption->discount, 0, ',', '.').") — menunggu persetujuan admin.\n";
        }
        if ($sewa->requested_voucher) {
            $teksPesan .= '*KODE VOUCHER:* '.$sewa->requested_voucher.($sewa->voucher_discount > 0
                ? ' — potongan Rp '.number_format($sewa->voucher_discount, 0, ',', '.')." sudah diterapkan.\n"
                : " — diperiksa saat konfirmasi admin.\n");
        }
        $teksPesan .= '*METODE PEMBAYARAN:* '.strtoupper($sewa->payment_method)."\n";
        $waUrl = "https://wa.me/{$noAdmin}?text=".rawurlencode($teksPesan);

        return redirect()->away($waUrl);
    }

    public function productDetail(Request $request, Product $product): View
    {
        $request->validate(['start_date' => 'nullable|date_format:Y-m-d', 'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date']);
        $startDate = $request->query('start_date', today()->toDateString());
        $endDate = $request->query('end_date', today()->addDay()->toDateString());
        $product->load('katalog');
        $product->stock_tersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);

        return view('pages.landing.product-detail', compact('product', 'startDate', 'endDate'));
    }

    public function checkStock(Request $request): JsonResponse
    {
        $productId = $request->query('product_id');
        $startDate = $request->query('tgl_sewa');
        $endDate = $request->query('tgl_kembali');

        // Validasi dasar parameter
        if (! $productId || ! $startDate || ! $endDate) {
            return response()->json(['error' => 'Parameter tidak lengkap'], 400);
        }

        $request->validate(['product_id' => 'required|integer|min:1', 'tgl_sewa' => 'required|date_format:Y-m-d', 'tgl_kembali' => 'required|date_format:Y-m-d|after_or_equal:tgl_sewa']);

        $product = Product::whereKey($productId)->first();
        if (! $product) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 404);
        }

        $holidayCheck = StoreHoliday::isDateRangeOverlapping($startDate, $endDate);
        if ($holidayCheck['is_blocked']) {
            return response()->json([
                'product_id' => $product->id,
                'stock_tersedia' => 0,
                'is_holiday' => true,
                'message' => $holidayCheck['message'],
            ]);
        }

        $stockTersedia = Product::calculateStockTersediaForRange($product, $startDate, $endDate);

        return response()->json([
            'product_id' => $product->id,
            'stock_tersedia' => $stockTersedia,
        ]);
    }
}
