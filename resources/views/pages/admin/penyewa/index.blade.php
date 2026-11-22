@extends('layouts.admin')

@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.request.style')
@include('pages.admin.penyewa.style')
@php
    $today = today()->toDateString();
    $rentalItems = $sewas->map(function ($sewa) use ($today) {
        $digits = preg_replace('/\D/', '', $sewa->no_wa);
        $phone = str_starts_with($digits, '62') ? $digits : '62'.ltrim($digits, '0');
        $pickup = $sewa->getScheduledPickupDatetime();
        $deadline = $sewa->getEffectiveReturnDatetime();
        $lateInfo = $sewa->getLatenessInfo();
        $canReturn = $sewa->status === 'active' || ($sewa->status === 'cancelled' && $sewa->tgl_diambil && ! $sewa->tgl_dikembalikan);
        $isWashing = $sewa->isInWashingBuffer();

        return [
            'id' => $sewa->id, 'kode_sewa' => $sewa->kode_sewa,
            'nama_penyewa' => $sewa->nama_penyewa, 'alamat' => $sewa->alamat,
            'no_wa' => $sewa->no_wa, 'phone' => $digits ? $phone : '',
            'instagram' => $sewa->instagram ?? '', 'jaminan' => $sewa->jaminan,
            'cabang' => $sewa->cabang, 'status' => $sewa->status,
            'tgl_sewa' => $sewa->tgl_sewa->translatedFormat('d M Y'),
            'tgl_kembali' => $sewa->tgl_kembali->translatedFormat('d M Y'),
            'tgl_sewa_raw' => $sewa->tgl_sewa->toDateString(),
            'tgl_kembali_raw' => $sewa->tgl_kembali->toDateString(),
            'jam_sewa' => substr($sewa->jam_sewa ?: '12:00', 0, 5),
            'jam_kembali' => substr($sewa->jam_kembali ?: '12:00', 0, 5),
            'tgl_diambil_raw' => $sewa->tgl_diambil?->toDateString() ?? '',
            'jam_diambil' => $sewa->jam_diambil ?? '', 'nama_pengambil' => $sewa->nama_pengambil ?? '',
            'tgl_dikembalikan_raw' => $sewa->tgl_dikembalikan?->toDateString() ?? '',
            'jam_dikembalikan' => $sewa->jam_dikembalikan ?? '',
            'durasi_sewa' => (int) $sewa->durasi_sewa, 'total_harga' => (int) $sewa->total_harga,
            'late_fee' => (int) $sewa->late_fee,
            'late_fee_info' => $sewa->getLateFeeInfo(),
            'effective_return_at' => $deadline?->toIso8601String(),
            'requested_voucher' => $sewa->requested_voucher ?? '',
            'payment_method' => $sewa->payment_method,
            'voucher_discount' => (int) $sewa->voucher_discount, 'point_discount' => (int) $sewa->point_discount,
            'is_member' => (bool) $sewa->member_id,
            'is_today' => $sewa->tgl_sewa->toDateString() === $today,
            'timing' => $pickup && $pickup->isPast() ? 'overdue' : ($sewa->tgl_sewa->toDateString() === $today ? 'today' : 'upcoming'),
            'scheduled_at' => $pickup?->format('Y-m-d H:i') ?? '',
            'deadline' => $deadline?->translatedFormat('d M Y · H:i') ?? '',
            'deadline_sort' => $deadline?->format('Y-m-d H:i') ?? '',
            'due_today' => $canReturn && $deadline?->isToday(),
            'is_late' => $canReturn && $deadline?->isPast(),
            'lateness_info' => $lateInfo,
            'lateness_short' => str_replace(
                ['Telat pengembalian · ', 'Telat Diambil (', 'kurang dari 1 menit', ' jam', ' menit', ' Jam)'],
                ['Telat ', 'Telat ambil ', '<1m', 'j', 'm', 'j'],
                $lateInfo['text']
            ),
            'is_washing' => (bool) $isWashing, 'can_return' => (bool) $canReturn,
            'can_edit' => $sewa->status === 'active' || (! $sewa->paid_at && ! $sewa->paid_amount && ! in_array($sewa->status, ['completed', 'cancelled'])),
            'is_paid' => (bool) $sewa->paid_at,
            'paid_amount' => (int) $sewa->paid_amount,
            'remaining_amount' => $sewa->status === 'cancelled' ? 0 : max(0, (int) $sewa->total_harga - (int) $sewa->paid_amount),
            'payment_key' => (string) \Illuminate\Support\Str::uuid(),
            'tgl_diambil' => $sewa->tgl_diambil?->translatedFormat('d M Y') ?? '',
            'tgl_dikembalikan' => $sewa->tgl_dikembalikan?->translatedFormat('d M Y') ?? '',
            'tgl_selesai_cuci' => $sewa->tgl_selesai_cuci ? $sewa->tgl_selesai_cuci->translatedFormat('d M Y H:i').' WIB' : '',
            'net_rental' => $sewa->net_rental, 'refunded_rental' => (int) $sewa->refunded_rental,
            'units' => (int) $sewa->products->sum('pivot.qty'),
            'products' => $sewa->products->map(fn ($product) => [
                'id' => $product->id, 'nama' => $product->nama, 'image' => $product->image ?? '',
                'qty' => (int) $product->pivot->qty, 'harga_unit' => (int) $product->pivot->harga_unit,
                'discount_bps' => (int) $product->pivot->discount_bps,
                'damaged_qty' => (int) $product->pivot->damaged_qty,
                'inspection_qty' => (int) $product->pivot->inspection_qty,
                'return_notes' => $product->pivot->return_notes ?? '',
            ])->values(),
            'detail_url' => route('admin.rentals.show', $sewa),
            'pay_url' => route('admin.rentals.pay', $sewa),
            'edit_url' => route('admin.penyewa.update', $sewa),
            'activate_url' => route('admin.penyewa.activate', $sewa),
            'return_url' => route('admin.penyewa.return', $sewa),
            'testimonial_url' => \Illuminate\Support\Facades\URL::signedRoute('testimonials.create', $sewa),
            'wash_url' => route('admin.penyewa.finishWashing', $sewa),
            'cancel_url' => route('admin.penyewa.cancel', $sewa),
        ];
    })->values();
    $productOptions = $allProducts->map(fn ($product) => ['id' => $product->id, 'nama' => $product->nama, 'harga_sewa' => (int) $product->harga_sewa])->values();
    $lateCount = $rentalItems->where('is_late', true)->count();
    $dueTodayCount = $rentalItems->where('due_today', true)->count();
    $washingCount = $rentalItems->where('is_washing', true)->count();
    $statusLabels = ['all' => 'Semua sewa', 'booking' => 'Booking', 'active' => 'Sedang disewa', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
    $filterParams = ['branch' => $branchFilter, 'search' => $searchQuery];
    $timingFilter = in_array(request('timing'), ['all', 'late', 'today', 'washing'], true) ? request('timing') : 'all';
    $sortFilter = in_array(request('sort'), ['newest', 'deadline', 'name', 'value'], true) ? request('sort') : 'newest';
@endphp
<div class="overview catalogue rental-requests rental-management" x-data="{
    items: @js($rentalItems), availableProducts: @js($productOptions),
    filterTiming: @js($timingFilter), sortBy: @js($sortFilter),
    detailSewa: null, editSewa: null, operationSewa: null,
    openDetailModal: false, openEditModal: false, openActivateModal: false, openModal: false,
    submitting: false, notifyWhatsapp: true,
    pickupForm: {date:'{{ $today }}', time:'{{ now()->format('H:i') }}', name:''},
    returnForm: {date:'{{ $today }}', time:'{{ now()->format('H:i') }}', mode:'auto', rentalAmount:null, feeAmount:null}, returnItems: [],
    get filteredRentals() {
        return this.items.filter(item => this.filterTiming === 'all'
            || (this.filterTiming === 'late' && item.is_late)
            || (this.filterTiming === 'today' && item.due_today)
            || (this.filterTiming === 'washing' && item.is_washing))
            .sort((a,b) => {
                if (this.sortBy === 'deadline') return a.deadline_sort.localeCompare(b.deadline_sort);
                if (this.sortBy === 'name') return a.nama_penyewa.localeCompare(b.nama_penyewa, 'id');
                if (this.sortBy === 'value') return b.total_harga - a.total_harga;
                return b.id - a.id;
            });
    },
    money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0); },
    initials(name) { return (name || '').trim().split(/\s+/).slice(0,2).map(word => word[0] || '').join('').toLocaleUpperCase('id-ID'); },
    statusLabel(status) { return {booking:'Booking',active:'Sedang disewa',completed:'Selesai',cancelled:'Dibatalkan',pending:'Menunggu konfirmasi'}[status] || status; },
    showDetails(item) { this.detailSewa = item; this.submitting = false; this.openDetailModal = true; },
    showEdit(item) {
        this.editSewa = {...item, wasActive:item.status === 'active', no_wa: item.phone ? item.phone.replace(/^62/,'') : item.no_wa, products:item.products.map(p => ({product_id:String(p.id),qty:p.qty,originalQty:item.status === 'active' ? p.qty : 0}))};
        this.openDetailModal = false; this.openEditModal = true;
    },
    showPickup(item) {
        this.operationSewa = item; this.submitting = false;
        this.$dispatch('rental-payment-reset');
        this.pickupForm = {date:'{{ $today }}',time:'{{ now()->format('H:i') }}',name:item.nama_penyewa};
        this.openDetailModal = false; this.openActivateModal = true;
    },
    get returnLateFee() {
        const item = this.operationSewa;
        if (!item || item.status === 'cancelled') return {hours:0,amount:0,rate:0};
        const deadline = new Date(item.effective_return_at).getTime();
        const actual = new Date(this.returnForm.date + 'T' + this.returnForm.time + ':00+07:00').getTime();
        const hours = Number.isFinite(actual) && Number.isFinite(deadline) ? Math.floor(Math.max(0, actual - deadline) / 3600000) : 0;
        const base = Math.max(0, item.total_harga - item.late_fee);
        return {hours,amount:Math.round(base * hours / 24),rate:base / 24};
    },
    get returnRentalDue() {
        if (!this.operationSewa) return 0;
        if (this.returnForm.rentalAmount !== null) return Number(this.returnForm.rentalAmount || 0);
        return Math.max(0, this.operationSewa.total_harga - this.operationSewa.late_fee - this.operationSewa.paid_amount);
    },
    get returnFeeDue() {
        if (!this.operationSewa) return 0;
        if (this.returnForm.feeAmount !== null) return Number(this.returnForm.feeAmount || 0);
        const paidFee = Math.max(0, this.operationSewa.paid_amount - (this.operationSewa.total_harga - this.operationSewa.late_fee));
        return Math.max(0, this.returnLateFee.amount - paidFee);
    },
    get returnRemaining() {
        if (!this.operationSewa || this.operationSewa.status === 'cancelled') return 0;
        return this.returnRentalDue + this.returnFeeDue;
    },
    showReturn(item) {
        this.operationSewa = item; this.submitting = false;
        this.$dispatch('rental-payment-reset');
        this.returnForm = {date:'{{ $today }}',time:'{{ now()->format('H:i') }}',mode:'auto',rentalAmount:null,feeAmount:null};
        this.returnItems = item.products.map(p => ({...p,damaged:0,inspection:0,notes:'Sisanya diperiksa dan baik'}));
        this.openDetailModal = false; this.openModal = true;
    },
    submitRental(event, action) {
        if (this.submitting) { event.preventDefault(); return; }
        this.submitting = true;
        const item = action === 'cancel' ? this.detailSewa : this.operationSewa;
        if (this.notifyWhatsapp && item.phone) {
            const intro = 'Halo Kak ' + item.nama_penyewa + ',\n\n';
            const text = action === 'pickup'
                ? intro + 'Sewa ' + item.kode_sewa + ' sudah aktif.\nBarang diambil oleh: ' + this.pickupForm.name + '\nTanggal: ' + this.pickupForm.date + ' (' + this.pickupForm.time + ' WIB).\n\nTerima kasih telah menggunakan layanan kami!'
                : action === 'return'
                    ? intro + 'Terima kasih! Pengembalian barang untuk sewa ' + item.kode_sewa + ' tercatat pada ' + this.returnForm.date + ' (' + this.returnForm.time + ' WIB).\n\nGimana pengalaman sewanya, Kak? Yuk, beri bintang dan bagikan cerita lewat link ini:\n' + item.testimonial_url + '\n\nKami tunggu petualangan berikutnya!'
                    : intro + 'Sewa ' + item.kode_sewa + ' telah dibatalkan. Silakan hubungi admin untuk informasi lebih lanjut.';
            window.open('https://wa.me/' + item.phone + '?text=' + encodeURIComponent(text),'_blank','noopener,noreferrer');
        }
    }
}" @keydown.escape.window="openDetailModal = false; openEditModal = false; openActivateModal = false; openModal = false">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Penyewa</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • RENTAL MANAGEMENT</p><h1>Setiap perjalanan, terpantau.</h1><p class="ov-subtitle">Kelola booking, barang keluar, pengembalian, dan kesiapan alat berikutnya.</p></div><div class="ov-actions"><a wire:navigate.preserve-scroll href="{{ route('admin.reports.stock') }}" class="ov-button"><span class="material-symbols-outlined">inventory</span>Barang keluar</a><a wire:navigate.preserve-scroll href="{{ route('admin.request') }}" class="ov-button ov-button-primary"><span class="material-symbols-outlined">pending_actions</span>Permintaan baru</a></div></div>
        @if(session('success'))<div class="ov-flash" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="ov-flash ov-flash-error" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="ov-flash ov-flash-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

        <section class="ov-metrics ov-compact-metrics" aria-label="Seluruh penyewaan, semua cabang dan periode">
            @foreach([['booking','Menunggu pengambilan','event_available','Booking yang sudah dikonfirmasi'],['active','Sedang disewa','hiking','Barang sedang digunakan pelanggan'],['completed','Penyewaan selesai','task_alt','Riwayat sewa yang sudah kembali'],['cancelled','Dibatalkan','event_busy','Riwayat pembatalan tetap tersimpan']] as [$key,$label,$icon,$caption])
                <a wire:navigate.preserve-scroll href="{{ route('admin.penyewa', ['status' => $key]) }}" class="ov-card ov-metric rn-metric-link {{ $statusFilter === $key ? 'active' : '' }}"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value">{{ number_format($rentalStatusCounts[$key] ?? 0, 0, ',', '.') }}<span class="cat-metric-unit">sewa</span></p><p class="ov-metric-foot">{{ $caption }}</p></a>
            @endforeach
        </section>

        <div class="rn-overview">
            <section class="ov-card"><div class="ov-row"><div><h2>Prioritas operasional</h2><p class="ov-caption">Ringkasan dari status, cabang, dan pencarian yang sedang dipilih</p></div><span class="ov-icon"><span class="material-symbols-outlined">notifications_active</span></span></div><div class="rn-attention"><button type="button" :class="{active:filterTiming === 'late'}" @click="filterTiming = filterTiming === 'late' ? 'all' : 'late'"><strong>{{ $lateCount }}</strong><span>Lewat tenggat kembali</span></button><button type="button" :class="{active:filterTiming === 'today'}" @click="filterTiming = filterTiming === 'today' ? 'all' : 'today'"><strong>{{ $dueTodayCount }}</strong><span>Tenggat kembali hari ini</span></button><button type="button" :class="{active:filterTiming === 'washing'}" @click="filterTiming = filterTiming === 'washing' ? 'all' : 'washing'"><strong>{{ $washingCount }}</strong><span>Sewa masih proses cuci</span></button></div></section>
            <section class="ov-card rn-reminder"><span class="rn-reminder-icon"><span class="material-symbols-outlined">handshake</span></span><div><h2>Dari serah terima hingga kembali.</h2><p class="ov-caption" style="margin-top:7px;line-height:1.9">Catat waktu pengambilan dan kondisi setiap alat saat kembali untuk menjaga stok tetap akurat.</p><a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.reports.stock') }}">Lihat reservasi & konflik stok<span class="material-symbols-outlined">arrow_forward</span></a></div></section>
        </div>

        <section class="ov-card cat-products">
            <div class="cat-products-header"><div><h2>Daftar penyewa</h2><p class="ov-caption">Pantau jadwal, status, dan peralatan dalam setiap penyewaan</p></div><span class="ov-tag">{{ $rentalItems->count() }} hasil</span></div>
            <nav class="cat-tabs" aria-label="Filter status penyewaan">@foreach($statusLabels as $key => $label)<a wire:navigate.preserve-scroll class="cat-tab {{ $statusFilter === $key ? 'active' : '' }}" @if($statusFilter === $key) aria-current="page" @endif href="{{ route('admin.penyewa', array_merge($filterParams, ['status' => $key])) }}">{{ $label }}<span>{{ $key === 'all' ? $rentalStatusCounts->sum() : ($rentalStatusCounts[$key] ?? 0) }}</span></a>@endforeach</nav>
            <form x-navigate-get class="cat-toolbar" action="{{ route('admin.penyewa') }}" method="GET"><input type="hidden" name="status" value="{{ $statusFilter }}"><label class="cat-search rn-page-search"><button type="submit" style="display:flex" aria-label="Cari penyewa"><span class="material-symbols-outlined">search</span></button><input type="search" name="search" value="{{ $searchQuery }}" placeholder="Cari nama, kode sewa, atau peralatan…" aria-label="Cari penyewa"></label><div class="cat-toolbar-controls"><select class="cat-select" name="branch" aria-label="Filter cabang" onchange="this.form.requestSubmit()"><option value="All" @selected($branchFilter === 'All')>Semua cabang</option><option value="Situbondo" @selected($branchFilter === 'Situbondo')>Situbondo</option><option value="Bondowoso" @selected($branchFilter === 'Bondowoso')>Bondowoso</option></select><select class="cat-select rn-timing-select" name="timing" x-model="filterTiming" aria-label="Filter tindak lanjut"><option value="all">Semua jadwal</option><option value="late">Lewat tenggat</option><option value="today">Kembali hari ini</option><option value="washing">Proses cuci</option></select><select class="cat-select" name="sort" x-model="sortBy" aria-label="Urutkan penyewaan"><option value="newest">Terbaru</option><option value="deadline">Tenggat terdekat</option><option value="name">Nama A–Z</option><option value="value">Nilai tertinggi</option></select><button class="ov-button" style="padding:7px 11px">Terapkan</button></div></form>
            <p class="rn-filter-note">Ringkasan kartu dan jumlah pada tab mencakup semua cabang/periode. Daftar di bawah mengikuti filter yang dipilih.</p>
            <div class="cat-desktop-list cat-table-wrap"><table x-admin-pagination class="cat-table"><thead><tr><th>Pelanggan</th><th>Peralatan</th><th>Jadwal & tenggat</th><th>Status</th><th>Nilai sewa</th><th style="text-align:right">Tindakan</th></tr></thead><tbody><template x-for="item in filteredRentals" :key="item.id"><tr>
                <td><div class="rq-person"><span class="rq-avatar" x-text="initials(item.nama_penyewa)"></span><div><p class="rq-name" x-text="item.nama_penyewa"></p><p class="rq-code" x-text="item.kode_sewa"></p><a class="rq-contact" :href="'https://wa.me/' + item.phone" target="_blank" rel="noopener noreferrer"><span class="material-symbols-outlined">chat</span><span x-text="'+' + item.phone"></span></a></div></div><p class="rq-code" style="margin-top:9px" x-text="'Cabang ' + item.cabang"></p></td>
                <td><template x-for="product in item.products.slice(0,2)" :key="product.id"><div class="rq-item"><span x-text="product.nama"></span><span class="rq-item-qty" x-text="'×' + product.qty"></span></div></template><p class="rq-items-more" x-show="item.products.length > 2" x-text="'+' + (item.products.length - 2) + ' jenis alat lainnya'"></p><p class="rq-code" x-text="item.units + ' unit · ' + item.jaminan"></p></td>
                <td><div class="rq-schedule"><span x-text="item.tgl_sewa"></span><small x-text="'s/d ' + item.tgl_kembali"></small></div><p class="rn-schedule-foot" x-text="item.durasi_sewa + ' hari'"></p><p class="rn-deadline" x-show="item.can_return" x-text="'Tenggat: ' + item.deadline + ' WIB'"></p><p class="rn-schedule-foot" x-show="item.tgl_dikembalikan" x-text="'Kembali: ' + item.tgl_dikembalikan"></p></td>
                <td>@include('pages.admin.penyewa.partials.status')</td><td><p class="rq-value" x-text="money(item.total_harga)"></p><p class="rq-code" x-text="item.is_paid ? 'Lunas' : (item.paid_amount > 0 ? 'DP / bertahap' : 'Belum bayar')"></p><p class="rq-code" x-text="'Dibayar ' + money(item.paid_amount) + ' · Sisa ' + money(item.remaining_amount)"></p><p class="rq-code" x-show="item.refunded_rental > 0" x-text="'Refund ' + money(item.refunded_rental)"></p></td><td>@include('pages.admin.penyewa.partials.actions')</td>
            </tr></template></tbody></table></div>
            <div class="cat-mobile-list"><template x-for="item in filteredRentals" :key="item.id"><article class="rn-mobile"><div class="rq-mobile-top"><div class="rq-person"><span class="rq-avatar" x-text="initials(item.nama_penyewa)"></span><div><h3 class="rq-name" x-text="item.nama_penyewa"></h3><p class="rq-code" x-text="item.kode_sewa + ' · ' + item.cabang"></p></div></div><span class="rn-status" :class="'rn-status-' + item.status" x-text="statusLabel(item.status)"></span></div><div class="rq-mobile-products"><template x-for="product in item.products.slice(0,2)" :key="product.id"><div class="rq-item"><span x-text="product.nama"></span><span class="rq-item-qty" x-text="'×' + product.qty"></span></div></template><p class="rq-items-more" x-show="item.products.length > 2" x-text="'+' + (item.products.length - 2) + ' jenis alat lainnya'"></p><p class="rn-schedule-foot" x-text="item.tgl_sewa + ' – ' + item.tgl_kembali + ' · ' + item.durasi_sewa + ' hari'"></p><p class="rn-deadline" x-show="item.can_return" x-text="'Tenggat: ' + item.deadline + ' WIB'"></p></div><div style="display:flex;gap:5px;flex-wrap:wrap;margin-bottom:12px">@include('pages.admin.penyewa.partials.lateness')<span class="cat-badge cat-badge-care" x-show="item.is_washing">Proses cuci</span><span class="cat-badge cat-badge-empty" x-show="item.status === 'cancelled' && item.can_return">Barang belum kembali</span></div><div class="rq-mobile-bottom"><div><p class="rq-value" x-text="money(item.total_harga)"></p><p class="rq-code" x-text="item.is_paid ? 'Lunas' : (item.paid_amount > 0 ? 'DP / bertahap' : 'Belum bayar')"></p><p class="rq-code" x-text="'Dibayar ' + money(item.paid_amount) + ' · Sisa ' + money(item.remaining_amount)"></p></div>@include('pages.admin.penyewa.partials.actions')</div></article></template></div>
            <div class="cat-empty" x-show="!filteredRentals.length" x-cloak><span class="material-symbols-outlined">hiking</span><h3>Belum ada penyewaan pada pilihan ini.</h3><p>Ubah status, cabang, kata kunci, atau filter jadwal untuk melihat penyewaan lain.</p><button type="button" class="ov-button" x-show="filterTiming !== 'all'" @click="filterTiming = 'all'">Reset filter jadwal</button><a wire:navigate.preserve-scroll class="ov-button" href="{{ route('admin.penyewa', ['status' => 'all']) }}">Lihat semua penyewaan</a></div>
            <div class="cat-results"><span aria-live="polite">Total sesuai filter <strong x-text="filteredRentals.length"></strong> dari <strong>{{ $rentalItems->count() }}</strong> hasil</span><a wire:navigate.preserve-scroll class="cat-reset" href="{{ route('admin.penyewa', ['status' => 'all']) }}"><span class="material-symbols-outlined">restart_alt</span>Reset semua filter</a></div>
        </section>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Tenggat kembali mengikuti waktu pengambilan aktual dan durasi sewa. Barang cuci, rusak, atau menunggu pemeriksaan belum siap disewa.</p>
        <noscript><div class="ov-flash ov-flash-error" style="margin-top:15px">Aktifkan JavaScript untuk menampilkan dan mengelola penyewaan.</div></noscript>
    </div>
    @include('pages.admin.penyewa.partials.modal-detail')
    @include('pages.admin.penyewa.partials.modal-edit')
    @include('pages.admin.penyewa.partials.modal-activate')
    @include('pages.admin.penyewa.partials.modal-return')
</div>
@endsection
