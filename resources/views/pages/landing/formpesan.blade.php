@include('pages.landing.checkout-style')
@php
    $checkoutConfig = [
        'active' => $member?->member_status === 'active',
        'guestVoucher' => !$member,
        'guestPhone' => old('no_wa', $member?->phone ? substr($member->phone, 2) : ''),
        'voucherCheckUrl' => route('sewa.check-voucher'),
        'balance' => (int) ($member?->point_units ?? 0),
        'mode' =>
            $member?->member_status === 'active'
                ? old('loyalty_option', old('voucher_code') ? 'voucher' : 'none')
                : 'none',
        'redeemPoints' => old('redeem_points', ''),
        'voucherCode' => old('voucher_code', ''),
        'rentalSubtotal' =>
            $totalHargaSewaPerHari *
            max(1, (int) \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate))),
        'rule' => [
            'minimum' => (int) ($pointRule?->redeem_min_units ?? 0),
            'step' => (int) ($pointRule?->redeem_step_units ?? 1),
            'value' => (int) ($pointRule?->redeem_value ?? 1),
            'rupiah' => (int) ($pointRule?->earn_rupiah ?? 1),
            'earn' => (int) ($pointRule?->earn_units ?? 0),
        ],
        'vouchers' => $memberVouchers
            ->map(
                fn($voucher) => [
                    'code' => $voucher->code,
                    'type' => $voucher->type,
                    'value' => (int) $voucher->value,
                    'minimum' => (int) $voucher->min_rental,
                    'maximum' => $voucher->max_discount === null ? null : (int) $voucher->max_discount,
                    'remaining' => max(0, $voucher->quota - $voucher->total_uses_count),
                    'used' => (int) $voucher->member_uses_count,
                    'limit' => (int) $voucher->per_member_limit,
                ],
            )
            ->values(),
    ];
@endphp
<form id="form-sewa" action="{{ route('sewa.store') }}" method="POST" class="w-full rental-checkout" x-data="rentalCheckout(@js($checkoutConfig))"
    @rental-total="rentalSubtotal = $event.detail.subtotal" @submit="submitCheckout($event)">
    @csrf
    <!-- JSON list item yang dipilih -->
    <input type="hidden" name="items"
        value="{{ json_encode(collect($selectedProducts)->map(fn($item) => ['product_id' => $item['product']->id, 'qty' => $item['qty']])) }}">

    <!-- pt-20 di mobile agar tidak terlalu turun dari navbar, md:pt-32 di desktop -->
    <main class="pt-28 md:pt-36 pb-12 px-4 md:px-margin-desktop max-w-container-max mx-auto">

        <!-- Page Title -->
        <div class="mb-6 md:mb-stack-lg border-l-4 border-primary pl-4 md:pl-6">
            <h1 class="font-headline-lg text-2xl md:text-headline-lg text-primary uppercase tracking-tight">
                Pengajuan Sewa
            </h1>
            <p class="font-body-md text-xs md:text-body-md text-on-surface-variant mt-1 max-w-2xl leading-relaxed">
                Lengkapi detail anda di bawah ini. Tim kami akan segera mengonfirmasi pesanan anda.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded bg-red-50 text-xs text-red-800 border border-red-150 space-y-1">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">error</span>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($member)
            <div class="checkout-account"><span>Pesanan terhubung ke akun <strong>{{ $member->name }}</strong> ·
                    {{ $member->member_status === 'active' ? 'Member aktif' : 'Member nonaktif' }}</span><a
                    href="{{ route('member.dashboard') }}">Lihat akun & poin ↗</a></div>
        @else
            <div class="checkout-account"><span>Sudah jadi member? login untuk menghubungkan pesanan dan mengumpulkan
                    poin
                    serta menggunakan voucher.</span><a href="{{ route('member.login') }}">Masuk sebagai member ↗</a>
            </div>
        @endif
        <p class="text-xs mb-4">Harga pengajuan diperiksa kembali saat konfirmasi admin. Harga transaksi terkonfirmasi
            tetap tersimpan.</p>
        <!-- Susunan Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-stack-lg items-start">

            <!-- Left Column: Form -->
            <section class="lg:col-span-7 space-y-4 md:space-y-stack-md">
                <!-- Form Identitas -->
                <div class="alpine-card p-4 md:p-gutter">
                    <h2
                        class="font-label-caps text-[11px] md:text-label-caps text-primary mb-4 border-b border-outline-variant pb-2 tracking-wider">
                        Identitas Penyewa
                    </h2>
                    <div class="space-y-4 mt-2">
                        <div>
                            <label
                                class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Nama
                                Lengkap</label>
                            <input id="input-nama" name="nama_penyewa"
                                value="{{ old('nama_penyewa', auth()->user()?->name) }}"
                                class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                placeholder="Masukkan nama sesuai identitas" type="text" required />
                        </div>
                        <div>
                            <label
                                class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Alamat
                                Lengkap</label>
                            <textarea id="input-alamat" name="alamat"
                                class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                placeholder="Alamat pengiriman atau rumah" rows="2" required>{{ old('alamat') }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label
                                    class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">No.
                                    WhatsApp (Tanpa +62 / 0 depan)</label>
                                <div class="flex">
                                    <span
                                        class="bg-surface-variant px-3 py-2.5 md:py-3 text-sm text-on-surface-variant border-b border-outline-variant">+62</span>
                                    <input id="input-wa" name="no_wa" x-model="guestPhone"
                                        value="{{ old('no_wa', auth()->user()?->phone ? substr(auth()->user()->phone, 2) : '') }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        placeholder="8123456789" type="tel" required />
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Akun
                                    Instagram</label>
                                <div class="flex">
                                    <span
                                        class="bg-surface-variant px-3 py-2.5 md:py-3 text-sm text-on-surface-variant border-b border-outline-variant">@</span>
                                    <input id="input-ig" name="instagram" value="{{ old('instagram') }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        placeholder="username" type="text" />
                                </div>
                            </div>
                        </div>

                        <fieldset class="pt-2">
                            <legend class="block text-xs text-on-surface-variant mb-3">Dokumen jaminan</legend>
                            <div class="checkout-choice-grid">
                                @foreach (['KTP', 'SIM', 'Kartu Mahasiswa', 'Kartu Pelajar'] as $document)
                                    <label class="checkout-choice" for="jaminan-{{ $loop->index }}">
                                        <input class="checkout-radio" id="jaminan-{{ $loop->index }}" name="jaminan"
                                            type="radio" value="{{ $document }}" @checked(old('jaminan', 'KTP') === $document)
                                            required>
                                        <span>{{ $document }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </div>

                @include('pages.landing.checkout-benefits')
                @include('pages.landing.checkout-guest-voucher')
                @include('pages.landing.checkout-payment')

                <!-- Form Durasi & Cabang -->
                <div class="alpine-card p-4 md:p-gutter">
                    <h2
                        class="font-label-caps text-[11px] md:text-label-caps text-primary mb-4 border-b border-outline-variant pb-2 tracking-wider">
                        Durasi & Lokasi
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                        <div>
                            <label
                                class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Tanggal
                                &amp; Jam Pengambilan</label>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="col-span-2 relative">
                                    <input id="input-tgl-sewa" name="tgl_sewa"
                                        value="{{ old('tgl_sewa', $startDate) }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        type="date" required />
                                </div>
                                <div>
                                    <input id="input-jam-sewa" name="jam_sewa" value="{{ old('jam_sewa', '12:00') }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        type="time" required />
                                </div>
                            </div>
                        </div>
                        <div>
                            <label
                                class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1">Tanggal
                                &amp; Jam Pengembalian</label>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="col-span-2 relative">
                                    <input id="input-tgl-kembali" name="tgl_kembali"
                                        value="{{ old('tgl_kembali', $endDate) }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        type="date" required />
                                </div>
                                <div>
                                    <input id="input-jam-kembali" name="jam_kembali"
                                        value="{{ old('jam_kembali', '12:00') }}"
                                        class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 text-sm focus:border-primary transition-all"
                                        type="time" required />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-outline-variant/30" x-data="{
                        start: @js(old('tgl_sewa', $startDate)),
                        end: @js(old('tgl_kembali', $endDate)),
                        holidayStart: @js($activeHoliday?->tgl_mulai?->format('Y-m-d')),
                        holidayEnd: @js($activeHoliday?->tgl_selesai?->format('Y-m-d')),
                        reopensAt: @js($activeHoliday?->tgl_selesai?->copy()->addDay()->startOfDay()->toIso8601String()),
                        now: Date.now(),
                        timer: null,
                        init() { this.timer = setInterval(() => this.now = Date.now(), 1000); },
                        destroy() { clearInterval(this.timer); },
                        branches: @js($activeHoliday?->closedBranches() ?? []),
                        selected: @js(old('cabang', '')),
                        get closed() { return this.holidayStart && this.now < Date.parse(this.reopensAt) && this.start && this.end && this.start <= this.holidayEnd && this.end >= this.holidayStart ? this.branches : []; }
                    }"
                        @change.window="if ($event.target.name === 'tgl_sewa') start = $event.target.value; if ($event.target.name === 'tgl_kembali') end = $event.target.value"
                        x-effect="if (closed.includes(selected)) selected = ''">
                        <label for="lokasi-cabang"
                            class="block font-label-caps text-[9px] md:text-[10px] uppercase text-on-surface-variant mb-1.5">
                            Cabang Pengambilan Barang
                        </label>
                        <div class="relative">
                            <select id="lokasi-cabang" name="cabang" required x-model="selected"
                                aria-describedby="branch-holiday-notice"
                                class="w-full bg-surface-container-low border-b border-outline-variant p-2.5 md:p-3 pr-10 text-sm text-neutral-800 appearance-none focus:outline-none focus:border-primary transition-all cursor-pointer">
                                <option value="" disabled {{ old('cabang') === null ? 'selected' : '' }}>Pilih
                                    lokasi cabang...</option>
                                @foreach (\App\Models\StoreHoliday::BRANCHES as $branch)
                                    <option value="{{ $branch }}"
                                        :disabled="closed.includes(@js($branch))"
                                        x-text="'Cabang {{ $branch }}' + (closed.includes(@js($branch)) ? ' — Cabang tutup' : '')">
                                        Cabang {{ $branch }}</option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-sm text-on-surface-variant pointer-events-none">
                                keyboard_arrow_down
                            </span>
                        </div>
                        <p id="branch-holiday-notice" x-show="closed.length" x-cloak
                            class="mt-2 text-xs text-amber-700" role="status"
                            x-text="'Cabang ' + closed.join(' & ') + ' tutup pada tanggal sewa yang dipilih. ' + (closed.length === 2 ? 'Silakan pilih tanggal lain.' : 'Silakan pilih cabang lainnya atau ubah tanggal sewa.')">
                        </p>
                        @error('cabang')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Right Column: Order Summary -->
            <aside class="lg:col-span-5 lg:sticky lg:top-32 space-y-4">
                <div class="bg-surface-container p-4 md:p-gutter rounded-lg border border-outline-variant/30">
                    <h2 class="font-headline-md text-lg md:text-headline-md text-primary mb-4">Ringkasan Pesanan</h2>

                    <!-- Daftar Produk -->
                    <div class="space-y-3 mb-6 max-h-[300px] overflow-y-auto pr-1">
                        @forelse ($selectedProducts as $item)
                            <div
                                class="product-item flex gap-3 items-center pb-3 {{ $loop->last ? '' : 'border-b border-outline-variant/20' }}">
                                <div
                                    class="w-12 h-12 md:w-16 md:h-16 bg-white overflow-hidden rounded border border-outline-variant/10 flex-shrink-0">
                                    <img class="w-full h-full object-cover" src="{{ $item['product']->image }}"
                                        alt="{{ $item['product']->nama }}" />
                                </div>
                                <div class="flex-grow min-w-0">
                                    <p class="font-label-caps text-xs md:text-label-caps text-primary truncate">
                                        {{ $item['product']->nama }}</p>

                                    <!-- Qty Picker Buttons -->
                                    <div class="flex items-center gap-1.5 mt-1.5">
                                        <button type="button"
                                            onclick="changeProductQty({{ $item['product']->id }}, -1)"
                                            class="w-5 h-5 rounded border border-outline-variant flex items-center justify-center text-xs font-semibold text-on-surface-variant hover:bg-neutral-100 active:bg-neutral-200 transition-colors">-</button>
                                        <span id="qty-display-{{ $item['product']->id }}"
                                            class="w-6 text-center text-xs font-bold text-neutral-800">{{ $item['qty'] }}</span>
                                        <button type="button"
                                            onclick="changeProductQty({{ $item['product']->id }}, 1)"
                                            class="w-5 h-5 rounded border border-outline-variant flex items-center justify-center text-xs font-semibold text-on-surface-variant hover:bg-neutral-100 active:bg-neutral-200 transition-colors">+</button>
                                        <span id="stock-display-{{ $item['product']->id }}"
                                            class="text-[9px] text-neutral-400 font-medium whitespace-nowrap ml-1">(Stok:
                                            {{ $item['product']->stock_tersedia }})</span>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="font-label-caps text-xs md:text-label-caps text-primary font-bold"
                                        id="price-display-{{ $item['product']->id }}">Rp
                                        {{ number_format($item['product']->rental_price * $item['qty'], 0, ',', '.') }}
                                    </p>
                                    <p class="text-[9px] uppercase text-on-surface-variant">
                                        {{ $item['product']->katalog->nama }}</p>
                                </div>
                            </div>
                        @empty
                            <div
                                class="rounded border border-outline-variant/20 bg-white/60 p-4 text-xs text-on-surface-variant">
                                Belum ada produk yang dipilih dari katalog.
                            </div>
                        @endforelse
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="space-y-2 border-t border-primary/20 pt-4 text-xs md:text-sm">
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Subtotal / Hari</span>
                            <span class="font-medium text-neutral-800" id="display-subtotal">Rp
                                {{ number_format($totalHargaSewaPerHari, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Durasi Sewa</span>
                            <span id="display-durasi" class="font-medium text-neutral-800">-</span>
                        </div>
                        <div
                            class="flex justify-between text-base md:text-headline-md font-bold text-primary pt-2 border-t border-dashed border-outline-variant/40">
                            <span>Nilai sewa</span>
                            <span id="display-total">Rp
                                {{ number_format($totalHargaSewaPerHari, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @unless ($member)
                        <div class="checkout-loyalty-summary" x-show="verifiedVoucher" x-cloak>
                            <div><span>Potongan voucher <strong x-text="verifiedVoucher?.code"></strong></span><strong
                                    class="checkout-estimate" x-text="'− ' + money(voucherDiscount)"></strong></div>
                            <div><strong>Total setelah voucher</strong><strong x-text="money(estimatedTotal)"></strong>
                            </div>
                            <p class="checkout-caption" x-text="voucherMessage"></p>
                        </div>
                    @endunless

                    @if ($member?->member_status === 'active')
                        <div class="checkout-loyalty-summary" x-show="mode !== 'none'" x-cloak>
                            <div x-show="usesVoucher"><span>Estimasi potongan voucher</span><strong
                                    class="checkout-estimate" x-text="'− ' + money(voucherDiscount)"></strong></div>
                            <div x-show="usesPoints"><span>Estimasi potongan poin</span><strong
                                    class="checkout-estimate"
                                    x-text="'− ' + money(pointIssue ? 0 : pointDiscount)"></strong></div>
                            <div><span>Estimasi setelah potongan</span><strong x-text="money(estimatedTotal)"></strong>
                            </div>
                            <p class="checkout-caption">Estimasi mengikuti pilihanmu. Harga pengajuan di atas belum
                                dipotong; nilai akhir ditetapkan setelah pemeriksaan dan persetujuan admin.</p>
                        </div>
                        <div class="checkout-earned"><span class="material-symbols-outlined"
                                style="font-size:15px;vertical-align:middle">stars</span> Potensi mendapatkan <strong
                                x-text="points(estimatedPoints) + ' poin'"></strong><br><small>Masuk setelah sewa
                                selesai dan lunas. Penghitungan mengikuti nilai sewa bersih serta aturan saat
                                dikonfirmasi.</small></div>
                    @endif

                    <!-- Button Utama -->
                    <button type="submit" {{ count($selectedProducts) > 0 ? '' : 'disabled' }}
                        :disabled="@js(count($selectedProducts) === 0) || (usesPoints && !!pointIssue) || checkingVoucher"
                        class="w-full mt-5 bg-primary text-on-primary py-3.5 md:py-4 px-6 font-button text-xs md:text-button uppercase tracking-widest flex items-center justify-center gap-3 hover:opacity-90 active:scale-[0.98] transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-sm md:text-base">forum</span>
                        Ajukan Sewa &amp; Konfirmasi WA
                    </button>
                    <p class="text-center text-[9px] uppercase text-on-surface-variant mt-3 leading-relaxed">
                        Pesanan akan disimpan ke database kami dan anda akan diarahkan ke admin WhatsApp untuk
                        konfirmasi serah terima barang.
                    </p>
                </div>

                <!-- Info Box -->
                <div
                    class="flex items-start gap-2.5 p-3 md:p-4 bg-primary-container/5 border border-primary/10 rounded">
                    <span class="material-symbols-outlined text-primary text-base md:text-lg flex-shrink-0">info</span>
                    <p class="text-[11px] md:text-xs text-on-surface-variant leading-relaxed">
                        Sewa perlengkapan di R2HikeGear dijamin steril. Kami melakukan pembersihan mendalam setelah
                        setiap penggunaan.
                    </p>
                </div>
            </aside>
        </div>
    </main>
</form>

<!-- JAVASCRIPT LOGIC -->
<script>
    // 1. Pindahkan variabel state dan fungsi ke global scope agar langsung bisa diakses oleh HTML onclick
    let selectedItems = [
        @foreach ($selectedProducts as $item)
            {
                product_id: {{ $item['product']->id }},
                nama: '{{ addslashes($item['product']->nama) }}',
                harga_sewa: {{ $item['product']->rental_price }},
                qty: {{ $item['qty'] }},
                stock_tersedia: {{ $item['product']->stock_tersedia }}
            },
        @endforeach
    ];

    // Deklarasikan fungsi langsung tanpa membungkusnya di DOMContentLoaded
    function changeProductQty(productId, delta) {
        const item = selectedItems.find(i => i.product_id === productId);
        if (!item) return;

        const newQty = item.qty + delta;
        if (newQty < 1) return;
        if (newQty > item.stock_tersedia) {
            window.r2Alert(`Maaf, batas maksimum stok tersedia untuk alat ini adalah ${item.stock_tersedia} unit.`);
            return;
        }

        item.qty = newQty;

        // Update UI elements
        document.getElementById(`qty-display-${productId}`).textContent = String(newQty);
        const lineTotal = item.harga_sewa * newQty;
        document.getElementById(`price-display-${productId}`).textContent = 'Rp ' + lineTotal.toLocaleString('id-ID');

        // Update items hidden input
        const itemsHiddenInput = document.querySelector('input[name="items"]');
        if (itemsHiddenInput) {
            const itemsData = selectedItems.map(i => ({
                product_id: i.product_id,
                qty: i.qty
            }));
            itemsHiddenInput.value = JSON.stringify(itemsData);
        }

        // Recalculate billing
        hitungDurasi();
    }

    // Buat fungsi hitung durasi global agar bisa dipanggil dari fungsi changeProductQty
    // Mengubah hitungDurasi menjadi async karena butuh fetch data ke server
    // Mengubah hitungDurasi menjadi async karena butuh fetch data ke server
    async function hitungDurasi() {
        const tglSewaInput = document.getElementById('input-tgl-sewa');
        const tglKembaliInput = document.getElementById('input-tgl-kembali');
        const displayDurasi = document.getElementById('display-durasi');
        const displaySubtotal = document.getElementById('display-subtotal');
        const displayTotal = document.getElementById('display-total');

        if (!displaySubtotal || !displayTotal || !displayDurasi) return;

        const tglSewaVal = tglSewaInput?.value;
        const tglKembaliVal = tglKembaliInput?.value;

        // JIKA TANGGAL DIPILIH: Update stok tersedia dari server secara real-time
        if (tglSewaVal && tglKembaliVal && selectedItems.length > 0) {
            try {
                // Lakukan cek stok untuk setiap item di keranjang menggunakan Promise.all agar cepat
                await Promise.all(selectedItems.map(async (item) => {
                    const response = await fetch(
                        `/check-product-stock?product_id=${item.product_id}&tgl_sewa=${tglSewaVal}&tgl_kembali=${tglKembaliVal}`
                    );
                    if (response.ok) {
                        const data = await response.json();

                        // 1. Update nilai di dalam array objek javascript
                        item.stock_tersedia = data.stock_tersedia;

                        // 2. Update teks indikator stok di HTML secara real-time
                        const stockDisplayEl = document.getElementById(
                            `stock-display-${item.product_id}`);
                        if (stockDisplayEl) {
                            stockDisplayEl.textContent = `(Stok: ${data.stock_tersedia})`;
                        }

                        // 3. Validasi: Jika Qty saat ini melebihi stok yang tersedia di tanggal baru, paksa turunkan ke batas maksimal
                        if (item.qty > item.stock_tersedia) {
                            // Jika stok ternyata 0 pada tanggal tersebut, beri tahu user
                            if (item.stock_tersedia === 0) {
                                window.r2Alert(
                                    `Alat "${item.nama}" sudah habis dipesan pada tanggal yang Anda pilih.`
                                );
                            }

                            // Set kuantitas lokal ke batas maksimal stok baru
                            item.qty = item.stock_tersedia;

                            // Perbarui tampilan angka qty dan subtotal per baris produk di UI
                            const qtyDisplayEl = document.getElementById(
                                `qty-display-${item.product_id}`);
                            if (qtyDisplayEl) {
                                qtyDisplayEl.textContent = String(item.qty);
                            }

                            const priceDisplayEl = document.getElementById(
                                `price-display-${item.product_id}`);
                            if (priceDisplayEl) {
                                const lineTotal = item.harga_sewa * item.qty;
                                priceDisplayEl.textContent = 'Rp ' + lineTotal.toLocaleString(
                                    'id-ID');
                            }
                        }
                    }
                }));
            } catch (error) {
                console.error('Gagal memperbarui data stok:', error);
            }
        }

        // Kalkulasi subtotal harian dari seluruh item berdasarkan kuantitas terbaru
        const dailyTotal = selectedItems.reduce((acc, curr) => acc + (curr.harga_sewa * curr.qty), 0);
        displaySubtotal.textContent = `Rp ` + dailyTotal.toLocaleString('id-ID');
        let rentalSubtotal = dailyTotal;

        // Hitung selisih hari (durasi sewa)
        if (tglSewaVal && tglKembaliVal) {
            const tglSewa = new Date(tglSewaVal);
            const tglKembali = new Date(tglKembaliVal);
            const diffTime = tglKembali - tglSewa;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            let durasi = 0;
            if (diffDays > 0) {
                durasi = diffDays;
                displayDurasi.textContent = `${durasi} Hari`;
            } else if (diffDays === 0) {
                durasi = 1;
                displayDurasi.textContent = `1 Hari`;
            } else {
                displayDurasi.textContent = `-`;
            }

            // Kalkulasi total biaya keseluruhan (Harga Per Hari x Durasi)
            if (durasi > 0) {
                const totalCost = dailyTotal * durasi;
                rentalSubtotal = totalCost;
                displayTotal.textContent = `Rp ` + totalCost.toLocaleString('id-ID');
            } else {
                displayTotal.textContent = `-`;
                rentalSubtotal = 0;
            }
        } else {
            displayTotal.textContent = `Rp ` + dailyTotal.toLocaleString('id-ID');
        }

        document.getElementById('form-sewa')?.dispatchEvent(new CustomEvent('rental-total', {
            detail: {
                subtotal: rentalSubtotal
            }
        }));

        // Selalu sinkronkan perubahan data terbaru ke input hidden "items" agar data form akurat saat submit
        const itemsHiddenInput = document.querySelector('input[name="items"]');
        if (itemsHiddenInput) {
            const itemsData = selectedItems.map(i => ({
                product_id: i.product_id,
                qty: i.qty
            }));
            itemsHiddenInput.value = JSON.stringify(itemsData);
        }
    }

    // 2. Gunakan DOMContentLoaded hanya untuk memasang event listener pada elemen DOM
    document.addEventListener('DOMContentLoaded', function() {
        const tglSewaInput = document.getElementById('input-tgl-sewa');
        const tglKembaliInput = document.getElementById('input-tgl-kembali');

        if (tglSewaInput && tglKembaliInput) {
            tglSewaInput.addEventListener('change', hitungDurasi);
            tglKembaliInput.addEventListener('change', hitungDurasi);
        }

        // Run once on load
        hitungDurasi();
    });
</script>
