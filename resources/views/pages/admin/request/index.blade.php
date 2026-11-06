@extends('layouts.admin')

@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.request.style')
@php
    $today = today()->toDateString();
    $requestItems = $sewas->map(function ($sewa) use ($today, $benefits) {
        $digits = preg_replace('/\D/', '', $sewa->no_wa);
        $phone = str_starts_with($digits, '62') ? $digits : '62'.ltrim($digits, '0');
        $pickup = $sewa->getScheduledPickupDatetime();

        return [
            ...$benefits->get($sewa->id),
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
            'requested_voucher' => $sewa->requested_voucher ?? '',
            'payment_method' => $sewa->payment_method,
            'paid_amount' => (int) $sewa->paid_amount,
            'payment_key' => (string) \Illuminate\Support\Str::uuid(),
            'voucher_discount' => (int) $sewa->voucher_discount, 'point_discount' => (int) $sewa->point_discount,
            'is_member' => (bool) $sewa->member_id,
            'is_today' => $sewa->tgl_sewa->toDateString() === $today,
            'timing' => $pickup && $pickup->isPast() ? 'overdue' : ($sewa->tgl_sewa->toDateString() === $today ? 'today' : 'upcoming'),
            'scheduled_at' => $pickup?->format('Y-m-d H:i') ?? '',
            'units' => (int) $sewa->products->sum('pivot.qty'),
            'products' => $sewa->products->map(fn ($product) => [
                'id' => $product->id, 'nama' => $product->nama, 'image' => $product->image ?? '',
                'qty' => (int) $product->pivot->qty, 'harga_unit' => (int) $product->pivot->harga_unit,
                'discount_bps' => (int) $product->pivot->discount_bps,
            ])->values(),
            'detail_url' => route('admin.rentals.show', $sewa),
            'edit_url' => route('admin.penyewa.update', $sewa),
            'confirm_url' => route('admin.request.confirm', $sewa),
            'reject_url' => route('admin.request.reject', $sewa),
        ];
    })->values();
    $productOptions = $allProducts->map(fn ($product) => ['id' => $product->id, 'nama' => $product->nama, 'harga_sewa' => (int) $product->harga_sewa])->values();
    $todayCount = $requestItems->where('is_today', true)->count();
    $overdueCount = $requestItems->where('timing', 'overdue')->count();
    $upcomingCount = $requestItems->where('timing', 'upcoming')->count();
    $branchCounts = $requestItems->countBy('cabang');
    $upcomingRequests = $requestItems->where('timing', '!=', 'overdue')->sortBy('scheduled_at')->take(3);
@endphp
<div class="overview catalogue rental-requests" x-data="{
    items: @js($requestItems), availableProducts: @js($productOptions),
    searchQuery: '', filterBranch: 'all', filterTiming: 'all', sortBy: 'newest',
    openDetailModal: false, openEditModal: false, openConfirmModal: false, detailSewa: null, editSewa: null,
    submitting: false, notifyWhatsapp: true,
    get filteredRequests() {
        const term = this.searchQuery.trim().toLocaleLowerCase('id-ID');
        const digits = term.replace(/[^0-9]/g, '');
        return this.items.filter(item => {
            const text = [item.nama_penyewa, item.kode_sewa, item.no_wa, item.phone, item.cabang, ...item.products.map(p => p.nama)].join(' ').toLocaleLowerCase('id-ID');
            const search = text.includes(term) || (digits.length >= 4 && item.phone.includes(digits.replace(/^0/, '')));
            const branch = this.filterBranch === 'all' || item.cabang === this.filterBranch;
            const timing = this.filterTiming === 'all' || (this.filterTiming === 'today' ? item.is_today : item.timing === this.filterTiming);
            return search && branch && timing;
        }).sort((a,b) => {
            if (this.sortBy === 'schedule') return a.scheduled_at.localeCompare(b.scheduled_at);
            if (this.sortBy === 'oldest') return a.id - b.id;
            if (this.sortBy === 'value') return b.total_harga - a.total_harga;
            return b.id - a.id;
        });
    },
    get hasFilters() { return this.searchQuery || this.filterBranch !== 'all' || this.filterTiming !== 'all'; },
    resetFilters() { this.searchQuery = ''; this.filterBranch = 'all'; this.filterTiming = 'all'; },
    money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0); },
    initials(name) { return (name || '').trim().split(/\s+/).slice(0,2).map(word => word[0] || '').join('').toLocaleUpperCase('id-ID'); },
    timingLabel(item) { return item.timing === 'overdue' ? 'Jadwal terlewat' : (item.is_today ? 'Jadwal hari ini' : 'Mendatang'); },
    showDetails(data) { this.detailSewa = data; this.submitting = false; this.openDetailModal = true; },
    get confirmationRemaining() {
        if (!this.detailSewa) return 0;
        const item = this.detailSewa;
        const total = item.estimated_final_total + (item.redemption_status === 'pending' ? item.quoted_point_discount : 0);
        return Math.max(0, total - item.paid_amount);
    },
    showConfirmation(item) {
        this.detailSewa = item; this.submitting = false;
        this.openDetailModal = false; this.openConfirmModal = true;
        this.$dispatch('rental-payment-reset');
    },
    showEdit(data) {
        this.editSewa = {...data, no_wa: data.phone ? data.phone.replace(/^62/, '') : data.no_wa, products: data.products.map(p => ({product_id: String(p.id), qty: p.qty}))};
        this.openDetailModal = false; this.openEditModal = true;
    },
    submitDecision(event, decision) {
        if (this.submitting) { event.preventDefault(); return; }
        if (decision === 'reject' && !confirm('Tolak pengajuan ' + this.detailSewa.kode_sewa + '?')) { event.preventDefault(); return; }
        this.submitting = true;
        if (this.notifyWhatsapp && this.detailSewa.phone) {
            const item = this.detailSewa;
            const text = decision === 'confirm'
                ? '*PEMBERITAHUAN SEWA DISETUJUI*\n\nHalo Kak ' + item.nama_penyewa + ', pengajuan sewa ' + item.kode_sewa + ' telah disetujui.\n\nCabang: ' + item.cabang + '\nTanggal sewa: ' + item.tgl_sewa + ' – ' + item.tgl_kembali + '\n\nSilakan datang untuk pengambilan alat. Terima kasih!'
                : 'Halo Kak ' + item.nama_penyewa + ', mohon maaf pengajuan sewa ' + item.kode_sewa + ' belum dapat kami setujui. Silakan hubungi admin untuk informasi lebih lanjut.';
            window.open('https://wa.me/' + item.phone + '?text=' + encodeURIComponent(text), '_blank', 'noopener,noreferrer');
        }
    }
}" @keydown.escape.window="openDetailModal = false; openEditModal = false; openConfirmModal = false">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Permintaan Sewa</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • RENTAL REQUESTS</p><h1>Petualangan berikutnya dimulai di sini.</h1><p class="ov-subtitle">Tinjau pengajuan, periksa kebutuhan alat, dan siapkan perjalanan pelanggan.</p></div><div class="ov-actions"><a wire:navigate.preserve-scroll href="{{ route('admin.katalog') }}" class="ov-button"><span class="material-symbols-outlined">inventory_2</span>Cek katalog</a><a wire:navigate.preserve-scroll href="{{ route('admin.penyewa', ['status' => 'booking']) }}" class="ov-button ov-button-primary"><span class="material-symbols-outlined">event_available</span>Sewa dikonfirmasi</a></div></div>
        @if(session('success'))<div class="ov-flash" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="ov-flash ov-flash-error" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="ov-flash ov-flash-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <section class="ov-metrics ov-compact-metrics" aria-label="Ringkasan pengajuan menunggu">
            @foreach([
                ['Menunggu konfirmasi', $requestItems->count(), 'pengajuan', 'pending_actions', 'Seluruh permintaan berstatus pending'],
                ['Jadwal mulai hari ini', $todayCount, 'pengajuan', 'today', now()->translatedFormat('d F Y')],
                ['Nilai pengajuan', 'Rp '.number_format($requestItems->sum('total_harga'), 0, ',', '.'), '', 'payments', 'Estimasi seluruh pengajuan menunggu'],
                ['Kebutuhan peralatan', $requestItems->sum('units'), 'unit', 'backpack', 'Total unit dalam pengajuan menunggu'],
            ] as [$label, $value, $unit, $icon, $caption])
                <article class="ov-card ov-metric"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value">{{ $value }}<span class="cat-metric-unit">{{ $unit }}</span></p><p class="ov-metric-foot">{{ $caption }}</p></article>
            @endforeach
        </section>

        <div class="rq-layout">
            <section class="ov-card cat-products">
                <div class="cat-products-header"><div><h2>Pengajuan masuk</h2><p class="ov-caption">Periksa detail pelanggan dan peralatan sebelum konfirmasi</p></div><span class="ov-tag">{{ $requestItems->count() }} menunggu</span></div>
                <div class="cat-tabs" role="group" aria-label="Filter jadwal pengajuan">@foreach([['all','Semua pengajuan',$requestItems->count()],['today','Hari ini',$todayCount],['upcoming','Mendatang',$upcomingCount],['overdue','Jadwal lewat',$overdueCount]] as [$key,$label,$count])<button type="button" class="cat-tab" :class="{active: filterTiming === '{{ $key }}'}" :aria-pressed="filterTiming === '{{ $key }}'" @click="filterTiming = '{{ $key }}'">{{ $label }}<span>{{ $count }}</span></button>@endforeach</div>
                <div class="cat-toolbar"><label class="cat-search"><span class="material-symbols-outlined">search</span><input type="search" x-model.debounce.200ms="searchQuery" placeholder="Cari pelanggan, kode, WA, atau alat…" aria-label="Cari pengajuan sewa"></label><div class="cat-toolbar-controls"><select class="cat-select" x-model="filterBranch" aria-label="Filter cabang"><option value="all">Semua cabang</option>@foreach($requestItems->pluck('cabang')->merge(['Situbondo','Bondowoso'])->unique()->filter() as $branch)<option value="{{ $branch }}">{{ $branch }}</option>@endforeach</select><select class="cat-select" x-model="sortBy" aria-label="Urutan pengajuan"><option value="newest">Terbaru</option><option value="oldest">Terlama</option><option value="schedule">Jadwal terdekat</option><option value="value">Nilai tertinggi</option></select></div></div>
                <div class="cat-desktop-list cat-table-wrap"><table x-admin-pagination class="cat-table"><thead><tr><th>Pelanggan</th><th>Peralatan</th><th>Jadwal sewa</th><th>Nilai pengajuan</th><th style="text-align:right">Tindakan</th></tr></thead><tbody><template x-for="item in filteredRequests" :key="item.id"><tr>
                    <td><div class="rq-person"><div class="rq-avatar" x-text="initials(item.nama_penyewa)"></div><div><p class="rq-name" x-text="item.nama_penyewa"></p><p class="rq-code" x-text="item.kode_sewa"></p><a class="rq-contact" :href="'https://wa.me/' + item.phone" target="_blank" rel="noopener noreferrer"><span class="material-symbols-outlined">chat</span><span x-text="'+' + item.phone"></span></a></div></div><p class="rq-code" style="margin-top:9px" x-text="'Cabang ' + item.cabang"></p></td>
                    <td><template x-for="product in item.products.slice(0,2)" :key="product.id"><div class="rq-item"><span x-text="product.nama"></span><span class="rq-item-qty" x-text="'×' + product.qty"></span></div></template><p class="rq-items-more" x-show="item.products.length > 2" x-text="'+' + (item.products.length - 2) + ' jenis alat lainnya'"></p><p class="rq-code" x-text="item.units + ' unit · ' + item.jaminan"></p></td>
                    <td><div class="rq-schedule"><span x-text="item.tgl_sewa"></span><small x-text="'s/d ' + item.tgl_kembali"></small><small x-text="item.durasi_sewa + ' hari · ' + item.jam_sewa + ' WIB'"></small></div><span class="rq-timing" :class="{'rq-timing-today': item.is_today && item.timing !== 'overdue', 'rq-timing-overdue': item.timing === 'overdue'}" x-text="timingLabel(item)"></span></td>
                    <td><p class="rq-value" x-text="money(item.total_harga)"></p>@include('pages.admin.request.benefit-badges')<p class="rq-code" x-text="item.is_member ? 'Pelanggan member' : 'Pelanggan umum'"></p></td>
                    <td>@include('pages.admin.request.actions')</td>
                </tr></template></tbody></table></div>
                <div class="cat-mobile-list"><template x-for="item in filteredRequests" :key="item.id"><article class="rq-mobile"><div class="rq-mobile-top"><div class="rq-person"><span class="rq-avatar" x-text="initials(item.nama_penyewa)"></span><div><h3 class="rq-name" x-text="item.nama_penyewa"></h3><p class="rq-code" x-text="item.kode_sewa + ' · ' + item.cabang"></p></div></div><span class="rq-timing" :class="{'rq-timing-overdue': item.timing === 'overdue'}" x-text="timingLabel(item)"></span></div><div class="rq-mobile-products"><template x-for="product in item.products.slice(0,2)" :key="product.id"><div class="rq-item"><span x-text="product.nama"></span><span class="rq-item-qty" x-text="'×' + product.qty"></span></div></template><p class="rq-items-more" x-show="item.products.length > 2" x-text="'+' + (item.products.length - 2) + ' jenis alat lainnya'"></p><p class="rq-code" style="margin-top:9px" x-text="item.tgl_sewa + ' – ' + item.tgl_kembali + ' · ' + item.durasi_sewa + ' hari'"></p></div><div class="rq-mobile-bottom"><div><p class="rq-value" x-text="money(item.total_harga)"></p>@include('pages.admin.request.benefit-badges')<a class="rq-contact" :href="'https://wa.me/' + item.phone" target="_blank" rel="noopener noreferrer"><span class="material-symbols-outlined">chat</span>Hubungi pelanggan</a></div>@include('pages.admin.request.actions')</div></article></template></div>
                <div class="cat-empty" x-show="!filteredRequests.length" x-cloak><span class="material-symbols-outlined">task_alt</span><h3 x-text="items.length ? 'Pengajuan yang dicari belum ditemukan.' : 'Semua pengajuan sudah tertangani.'"></h3><p x-text="items.length ? 'Coba kata kunci lain atau ubah filter jadwal dan cabang.' : 'Permintaan sewa baru akan tampil di sini untuk ditinjau.'"></p><button type="button" class="ov-button" x-show="items.length" @click="resetFilters()">Reset filter</button><a wire:navigate.preserve-scroll class="ov-button" x-show="!items.length" href="{{ route('admin.penyewa', ['status' => 'booking']) }}">Lihat sewa dikonfirmasi</a></div>
                <div class="cat-results"><span aria-live="polite">Total sesuai filter <strong x-text="filteredRequests.length"></strong> dari <strong>{{ $requestItems->count() }}</strong> pengajuan</span><button class="cat-reset" type="button" x-show="hasFilters" @click="resetFilters()" x-cloak><span class="material-symbols-outlined">restart_alt</span>Reset filter</button><span x-show="!hasFilters">Menunggu konfirmasi admin</span></div>
            </section>

            <aside class="rq-side">
                <section class="ov-card ov-operational"><div class="ov-row"><h2>Perlu ditinjau</h2><span class="ov-live">Pending</span></div><div class="rq-queue-hero"><span class="rq-queue-icon"><span class="material-symbols-outlined">schedule</span></span><div><strong>{{ $overdueCount }}</strong><p>pengajuan melewati jadwal mulai</p></div></div><p class="rq-operational-note">@if($overdueCount)Hubungi pelanggan untuk memastikan ulang jadwal dan kebutuhan peralatannya.@else Belum ada pengajuan yang melewati jadwal mulai. Tinjau pengajuan baru untuk menyiapkan alat berikutnya.@endif</p><button type="button" class="ov-button" style="margin-top:17px" @click="resetFilters(); filterTiming = 'overdue'">Tinjau jadwal terlewat<span class="material-symbols-outlined">arrow_forward</span></button></section>
                <section class="ov-card"><div class="ov-cardhead" style="margin-bottom:5px"><div><h2>Jadwal terdekat</h2><p class="ov-caption">Pengajuan menunggu dengan jadwal mendatang</p></div><span class="ov-icon"><span class="material-symbols-outlined">event_upcoming</span></span></div>@forelse($upcomingRequests as $upcoming)@php($date = \Carbon\Carbon::parse($upcoming['tgl_sewa_raw']))<article class="rq-upcoming"><span class="rq-date-tile"><strong>{{ $date->format('d') }}</strong><span>{{ $date->translatedFormat('M') }}</span></span><div class="rq-upcoming-body"><button type="button" class="rq-upcoming-button" @click="showDetails(items.find(item => item.id === {{ $upcoming['id'] }}))">{{ $upcoming['nama_penyewa'] }}</button><p class="ov-caption">{{ $upcoming['cabang'] }} · {{ $upcoming['jam_sewa'] }} WIB</p><p class="ov-caption">{{ $upcoming['units'] }} unit · {{ $upcoming['durasi_sewa'] }} hari</p></div></article>@empty<p class="ov-caption" style="margin-top:15px">Belum ada pengajuan menunggu dengan jadwal mendatang.</p>@endforelse</section>
                <section class="ov-card"><h2>Pengajuan per cabang</h2><p class="ov-caption">Sebaran seluruh permintaan menunggu</p>@forelse($branchCounts as $branch => $count)<div class="rq-branch"><div class="rq-branch-head"><span>{{ $branch ?: 'Tanpa cabang' }}</span><strong>{{ $count }}</strong></div><div class="ov-track" role="img" aria-label="{{ $branch }}: {{ $count }} pengajuan"><span style="width:{{ $requestItems->count() ? $count / $requestItems->count() * 100 : 0 }}%;background:{{ $loop->index % 2 ? '#cfb48e' : '#84633d' }}"></span></div></div>@empty<p class="ov-caption" style="margin-top:15px">Belum ada pengajuan masuk.</p>@endforelse</section>
                <section class="ov-card rq-guide"><h2>Sebelum konfirmasi</h2>@foreach([['Periksa detail pelanggan','Pastikan kontak, cabang, dan jadwal sudah sesuai.'],['Tinjau kebutuhan alat','Pastikan jenis dan jumlah unit sesuai permintaan.'],['Konfirmasi pengajuan','Stok dan harga diperiksa kembali saat konfirmasi.']] as [$title,$description])<div class="rq-guide-step"><span>{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }}</span><div><strong>{{ $title }}</strong><p>{{ $description }}</p></div></div>@endforeach</section>
            </aside>
        </div>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Nilai pengajuan dapat diperbarui saat konfirmasi. Pengajuan yang diterima masuk ke daftar Booking hingga barang diambil.</p>
        <noscript><div class="ov-flash ov-flash-error" style="margin-top:15px">Aktifkan JavaScript untuk melihat detail dan memproses pengajuan sewa.</div></noscript>
    </div>
    @include('pages.admin.request.modals')
    @include('pages.admin.request.confirm-modal')
</div>
@endsection
