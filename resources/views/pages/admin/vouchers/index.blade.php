@extends('layouts.admin')
@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.vouchers.style')
@php
    $money = fn ($amount) => 'Rp '.number_format($amount,0,',','.');
    $statusLabels = ['all'=>'Semua voucher','active'=>'Aktif','scheduled'=>'Terjadwal','expired'=>'Berakhir','exhausted'=>'Kuota habis','inactive'=>'Nonaktif'];
    $filterParams = ['search'=>$searchQuery,'type'=>$typeFilter,'audience'=>$audienceFilter];
    $hasFilters = $searchQuery !== '' || $statusFilter !== 'all' || $typeFilter !== 'all' || $audienceFilter !== 'all';
    $openCreate = $errors->any() && session()->hasOldInput('code');
    $voucherForm = [
        'code'=>old('code',''),'type'=>old('type','fixed'),'value'=>old('value',''),
        'audience'=>old('audience', old('member_id') ? 'personal' : 'members'),
        'min_rental'=>old('min_rental',0),'max_discount'=>old('max_discount',''),
        'starts_on'=>old('starts_on',today()->toDateString()),'ends_on'=>old('ends_on',''),
        'quota'=>old('quota',10),'per_member_limit'=>old('per_member_limit',1),'member_id'=>old('member_id') ?? '',
    ];
@endphp
<div class="overview catalogue voucher-management" x-data="{
    showCreate: @js($openCreate), voucherForm: @js($voucherForm), copiedCode: '',
    money(amount) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(amount || 0)); },
    createVoucher() {
        this.voucherForm = {code:'',type:'fixed',value:'',audience:'members',min_rental:0,max_discount:'',starts_on:'{{ today()->toDateString() }}',ends_on:'',quota:10,per_member_limit:1,member_id:''};
        this.showCreate = true;
    },
    async copyCode(code) {
        try {
            if (!navigator.clipboard) { window.prompt('Salin kode voucher:', code); return; }
            await navigator.clipboard.writeText(code); this.copiedCode = code;
            setTimeout(() => { if(this.copiedCode === code) this.copiedCode = ''; }, 2500);
        } catch { window.prompt('Salin kode voucher:', code); }
    }
}" @keydown.escape.window="showCreate = false">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Voucher Member</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • MEMBER BENEFITS</p><h1>Lebih hemat, lebih banyak petualangan.</h1><p class="ov-subtitle">Buat penawaran untuk member, atur periode, dan pantau penggunaan voucher.</p></div><div class="ov-actions"><a wire:navigate.preserve-scroll class="ov-button" href="{{ route('admin.members.index') }}"><span class="material-symbols-outlined">groups</span>Kelola member</a><button type="button" class="ov-button ov-button-primary" @click="createVoucher()"><span class="material-symbols-outlined">add</span>Buat voucher</button></div></div>
        @include('pages.admin.members.feedback')
        <section class="ov-metrics vc-summary ov-compact-metrics" aria-label="Ringkasan semua voucher">
            @foreach([
                ['Total voucher',number_format($voucherStats['total'],0,',','.'),'confirmation_number','Seluruh penawaran yang dibuat'],
                ['Sedang aktif',number_format($voucherStats['active'],0,',','.'),'verified','Dalam periode & masih ada kuota'],
                ['Voucher ditukarkan',number_format($loyaltyDiscounts['voucher_codes_used'],0,',','.'),'confirmation_number','Kode berbeda pada sewa terkonfirmasi'],
                ['Total pemakaian',number_format($loyaltyDiscounts['voucher_uses'],0,',','.'),'redeem','Sewa booking, aktif, dan selesai'],
                ['Total potongan',$money($loyaltyDiscounts['voucher_amount']),'payments','Akumulasi sejak awal, tanpa pending/batal'],
            ] as [$label,$value,$icon,$caption])
                <article class="ov-card ov-metric"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value">{{ $value }}</p><p class="ov-metric-foot">{{ $caption }}</p></article>
            @endforeach
        </section>
        <div class="vc-intro"><section class="ov-card vc-campaign"><div><h2>Penawaran spesial untuk teman perjalanan.</h2><p>Pilih potongan rupiah atau persentase. Pilih voucher umum untuk semua orang, khusus semua member, atau personal untuk satu member tertentu.</p></div><span class="vc-campaign-icon"><span class="material-symbols-outlined">local_offer</span></span></section><section class="ov-card vc-how"><h2>Kuota mengikuti penggunaan voucher.</h2><p>Voucher nonmember memakai kuota saat pengajuan disimpan; voucher member saat konfirmasi. Kuota dilepas saat sewa dibatalkan. Batas pemakaian mengikuti identitas pelanggan dan nomor WhatsApp.</p><a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.request') }}">Lihat permintaan sewa<span class="material-symbols-outlined">arrow_forward</span></a></section></div>
        <section class="ov-card vc-products">
            <div class="cat-products-header"><div><h2>Koleksi voucher</h2><p class="ov-caption">Pantau penawaran, penerima, dan penggunaan kuota</p></div><span class="ov-tag">{{ $vouchers->total() }} hasil</span></div>
            <nav class="cat-tabs" aria-label="Filter status voucher">@foreach($statusLabels as $key=>$label)<a wire:navigate.preserve-scroll class="cat-tab {{ $statusFilter === $key ? 'active' : '' }}" @if($statusFilter === $key) aria-current="page" @endif href="{{ route('admin.vouchers',array_merge($filterParams,['status'=>$key])) }}">{{ $label }}<span>{{ $key === 'all' ? $voucherStats['total'] : $statusCounts->get($key,0) }}</span></a>@endforeach</nav>
            <form x-navigate-get class="vc-toolbar" action="{{ route('admin.vouchers') }}" method="GET"><input type="hidden" name="status" value="{{ $statusFilter }}"><label class="cat-search"><span class="material-symbols-outlined">search</span><input type="search" name="search" maxlength="100" value="{{ $searchQuery }}" placeholder="Cari kode voucher atau nama penerima…" aria-label="Cari voucher"></label><div class="vc-filters"><select class="cat-select" name="type" aria-label="Jenis potongan"><option value="all" @selected($typeFilter === 'all')>Semua potongan</option><option value="fixed" @selected($typeFilter === 'fixed')>Nominal rupiah</option><option value="percent" @selected($typeFilter === 'percent')>Persentase</option></select><select class="cat-select" name="audience" aria-label="Penerima voucher"><option value="all" @selected($audienceFilter === 'all')>Semua penerima</option><option value="general" @selected($audienceFilter === 'general')>Umum — semua orang</option><option value="members" @selected($audienceFilter === 'members')>Semua member</option><option value="personal" @selected($audienceFilter === 'personal')>Member tertentu</option></select><button class="ov-button" style="padding:8px 13px">Terapkan</button>@if($hasFilters)<a wire:navigate.preserve-scroll class="cat-reset" href="{{ route('admin.vouchers') }}">Reset filter</a>@endif</div></form>
            <div class="vc-grid">
                @forelse($vouchers as $voucher)
                    @php
                        $state = $voucher->availability_status;
                        $remaining = max(0,$voucher->quota-$voucher->uses_count);
                        $usagePercent = $voucher->quota > 0 ? min(100,round($voucher->uses_count/$voucher->quota*100)) : 0;
                        $shareData = [
                            'code' => $voucher->code, 'type' => $voucher->type, 'value' => $voucher->value,
                            'minimum' => $voucher->min_rental, 'maximum' => $voucher->max_discount,
                            'audience' => $voucher->audience_label,
                            'starts' => $voucher->starts_on->locale('id')->translatedFormat('d M Y'),
                            'ends' => $voucher->ends_on->locale('id')->translatedFormat('d M Y'),
                            'limit' => $voucher->per_member_limit, 'url' => route('katalog.lengkap'),
                        ];
                    @endphp
                    <article class="vc-ticket vc-ticket-{{ $state }}">
                        <div class="vc-ticket-main"><div class="vc-ticket-top"><span class="vc-ticket-symbol"><span class="material-symbols-outlined">{{ $voucher->type === 'percent' ? 'percent' : 'payments' }}</span></span><span class="vc-status vc-status-{{ $state }}">{{ $statusLabels[$state] }}</span></div><p class="vc-discount">{{ $voucher->type === 'percent' ? $voucher->value.'%' : $money($voucher->value) }}<small>potongan</small></p><p class="vc-minimum">Min. sewa {{ $money($voucher->min_rental) }}@if($voucher->type === 'percent' && $voucher->max_discount)<br>Maks. potongan {{ $money($voucher->max_discount) }}@endif</p><div class="vc-code-row"><strong class="vc-code">{{ $voucher->code }}</strong><button class="vc-copy" type="button" @click="copyCode(@js($voucher->code))" aria-label="Salin kode {{ $voucher->code }}" title="Salin kode"><span class="material-symbols-outlined">content_copy</span></button></div></div>
                        <div class="vc-ticket-body"><div class="vc-detail"><span class="material-symbols-outlined">{{ $voucher->member_id ? 'person' : 'groups' }}</span><div>@if($voucher->member)<a wire:navigate.preserve-scroll href="{{ route('admin.members.show',$voucher->member) }}">{{ $voucher->member->name }}</a><br><span style="font-size:8px">{{ $voucher->member->phone }}</span>@else{{ $voucher->member_id ? 'Member #'.$voucher->member_id : $voucher->audience_label }}@endif</div></div><div class="vc-detail"><span class="material-symbols-outlined">date_range</span><span>{{ $voucher->starts_on->translatedFormat('d M Y') }} – {{ $voucher->ends_on->translatedFormat('d M Y') }}</span></div><div class="vc-usage"><div class="vc-usage-row"><span>Penggunaan kuota</span><strong>{{ $voucher->uses_count }} / {{ $voucher->quota }}</strong></div><div class="ov-track" role="img" aria-label="{{ $voucher->uses_count }} dari {{ $voucher->quota }} kuota digunakan"><span style="width:{{ $usagePercent }}%"></span></div><p>Sisa {{ $remaining }} pemakaian · maks. {{ $voucher->per_member_limit }} per pelanggan</p><p>{{ $voucher->uses_count > 0 ? 'Sudah dipakai '.$voucher->uses_count.' kali.' : 'Belum pernah dipakai pada transaksi yang masih dihitung.' }} {{ ['active'=>'Masih ada kuota dan bisa digunakan.','scheduled'=>'Belum masuk periode penggunaan.','expired'=>'Sudah kedaluwarsa; sisa kuota tidak dapat digunakan.','exhausted'=>'Kuota sudah habis.','inactive'=>'Dinonaktifkan oleh admin.'][$state] }}</p></div></div>
                        <div class="vc-share-row"><button type="button" class="ov-button" @disabled(!in_array($state, ['active', 'scheduled'])) @click="$dispatch('voucher-share', @js($shareData))" aria-label="Bagikan voucher {{ $voucher->code }}"><span class="material-symbols-outlined">ios_share</span>Bagikan voucher</button></div>
                        <footer class="vc-ticket-footer"><small>{{ $voucher->audience_label }}</small><form action="{{ route('admin.vouchers.toggle',$voucher) }}" method="POST">@csrf<input type="hidden" name="active" value="{{ $voucher->active ? 0 : 1 }}"><button type="submit"><span class="material-symbols-outlined">{{ $voucher->active ? 'pause_circle' : 'play_circle' }}</span>{{ $voucher->active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></footer>
                    </article>
                @empty<div class="ov-empty vc-empty"><span class="material-symbols-outlined" style="display:block;font-size:32px;color:#cfb38c;margin-bottom:12px">local_offer</span>{{ $hasFilters ? 'Belum ada voucher yang sesuai dengan filter.' : 'Belum ada voucher member. Buat penawaran pertama untuk pelanggan.' }}<p style="margin-top:14px">@if($hasFilters)<a wire:navigate.preserve-scroll class="ov-button" href="{{ route('admin.vouchers') }}">Lihat semua voucher</a>@else<button class="ov-button" type="button" @click="createVoucher()">Buat voucher pertama</button>@endif</p></div>@endforelse
            </div>
            <div class="cat-results"><span>Menampilkan <strong>{{ $vouchers->firstItem() ?? 0 }}–{{ $vouchers->lastItem() ?? 0 }}</strong> dari <strong>{{ $vouchers->total() }}</strong> voucher</span><span>Kuota & periode divalidasi saat konfirmasi</span></div>@if($vouchers->hasPages())<div class="vc-pager">{{ $vouchers->links('pagination.navigate') }}</div>@endif
        </section>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Voucher umum berlaku untuk semua orang; voucher semua member memerlukan akun member aktif; voucher khusus hanya untuk member yang dituju. Diskon produk dapat digabung dengan voucher; voucher dan penukaran poin dapat dipakai bersamaan sepanjang total potongan tidak melebihi nilai sewa.</p>
    </div>
    @include('pages.admin.vouchers.create-modal')
    @include('pages.admin.vouchers.share-modal')
    <div class="vc-copy-feedback" x-show="copiedCode" x-cloak role="status" aria-live="polite" x-text="'Kode ' + copiedCode + ' berhasil disalin.'"></div>
</div>
@endsection
