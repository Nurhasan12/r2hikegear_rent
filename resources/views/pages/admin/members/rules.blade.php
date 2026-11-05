@extends('layouts.admin')
@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.members.rules-style')
@php
    $money = fn ($value) => 'Rp '.number_format($value,0,',','.');
    $points = fn ($units) => \App\Support\PointAmount::label((int) $units);
    $display = fn ($units) => \App\Support\PointAmount::display((int) $units);
    $ruleForm = [
        'registration_points'=>old('registration_points',$display($currentRule?->registration_units ?? 10000)),
        'earn_rupiah'=>old('earn_rupiah',$currentRule?->earn_rupiah ?? 10000),
        'earn_points'=>old('earn_points',$display($currentRule?->earn_units ?? 10000)),
        'redeem_min'=>old('redeem_min',$display($currentRule?->redeem_min_units ?? 200000)),
        'redeem_step'=>old('redeem_step',$display($currentRule?->redeem_step_units ?? 200000)),
        'redeem_value'=>old('redeem_value',$currentRule?->redeem_value ?? 5000),
        'effective_at'=>old('effective_at',now()->addMinutes(5)->format('Y-m-d\TH:i')),
    ];
@endphp
<div class="overview catalogue point-rules" x-data="{
    ruleForm: @js($ruleForm), sampleRent: 75000, sampleBalance: '27.5',
    money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); },
    units(value) {
        const text = String(value ?? '').trim();
        if (!/^\d{1,10}(?:\.\d{1,4})?$/.test(text)) return null;
        const parts = text.split('.');
        return Number(parts[0]) * 10000 + Number((parts[1] || '').padEnd(4,'0'));
    },
    points(value) {
        if (value === null || !Number.isFinite(value)) return '—';
        const whole = Math.floor(Math.abs(value) / 10000);
        const fraction = String(Math.trunc(Math.abs(value)) % 10000).padStart(4,'0').replace(/0+$/,'');
        return (value < 0 ? '−' : '') + new Intl.NumberFormat('id-ID').format(whole) + (fraction ? ',' + fraction : '');
    },
    get validRule() {
        const earn = this.units(this.ruleForm.earn_points), min = this.units(this.ruleForm.redeem_min), step = this.units(this.ruleForm.redeem_step);
        const rupiah = Number(this.ruleForm.earn_rupiah), value = Number(this.ruleForm.redeem_value);
        const registration = this.units(this.ruleForm.registration_points);
        return registration !== null && registration >= 0 && registration <= 1000000 && earn > 0 && earn <= 1000000 && min > 0 && step > 0 && min <= 10000000000 && step <= 10000000000 && min % step === 0
            && Number.isInteger(rupiah) && rupiah > 0 && rupiah <= 100000000 && Number.isInteger(value) && value > 0 && value <= 100000000;
    },
    get earnedUnits() {
        const amount = Number(this.sampleRent);
        return this.validRule && Number.isInteger(amount) && amount >= 0 && amount <= 2000000000
            ? Math.floor(amount * this.units(this.ruleForm.earn_points) / Number(this.ruleForm.earn_rupiah)) : null;
    },
    get redeemUnits() {
        const balance = this.units(this.sampleBalance);
        if (!this.validRule || balance === null) return null;
        if (balance < this.units(this.ruleForm.redeem_min)) return 0;
        return Math.floor(balance / this.units(this.ruleForm.redeem_step)) * this.units(this.ruleForm.redeem_step);
    },
    get discountLabel() {
        if (this.redeemUnits === null) return '—';
        return this.money(BigInt(this.redeemUnits) / BigInt(this.units(this.ruleForm.redeem_step)) * BigInt(Number(this.ruleForm.redeem_value)));
    }
}">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Aturan Poin</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • LOYALTY PROGRAM</p><h1>Setiap perjalanan, ada apresiasi.</h1><p class="ov-subtitle">Atur cara member mengumpulkan dan menukarkan poin, lengkap dengan riwayat versi.</p></div><div class="ov-actions"><a class="ov-button" href="{{ route('admin.members.index') }}"><span class="material-symbols-outlined">groups</span>Kelola member</a><button type="button" class="ov-button ov-button-primary" @click="$refs.ruleForm.scrollIntoView({behavior:'smooth',block:'start'})"><span class="material-symbols-outlined">add</span>Jadwalkan aturan</button></div></div>
        @include('pages.admin.members.feedback')
        <div class="pr-current-head"><div><h2>Aturan yang sedang berlaku</h2><p class="ov-caption">{{ $currentRule ? 'Berlaku sejak '.$currentRule->effective_at->translatedFormat('d F Y, H:i').' WIB' : 'Belum ada versi aturan yang mulai berlaku.' }}</p></div>@if($currentRule)<span class="pr-version">Versi #{{ $currentRule->id }} · Aktif</span>@endif</div>
        @if($currentRule)<section class="pr-overview" aria-label="Ringkasan aturan poin aktif"><article class="ov-card pr-current-card"><div class="pr-current-label"><span>Bonus pendaftaran</span><span class="material-symbols-outlined">person_add</span></div><p class="pr-current-value">{{ $points($currentRule->registration_units) }} <small>poin</small></p><p class="pr-current-description">Otomatis satu kali untuk member baru.<br>{{ $currentRule->registration_units > 0 ? 'Mengikuti aturan saat mendaftar.' : 'Bonus pendaftaran dinonaktifkan.' }}</p></article><article class="ov-card pr-current-card"><div class="pr-current-label"><span>Pengumpulan poin</span><span class="material-symbols-outlined">stars</span></div><p class="pr-current-value">{{ $points($currentRule->earn_units) }} <small>poin</small></p><p class="pr-current-description">Setiap {{ $money($currentRule->earn_rupiah) }} nilai sewa bersih.<br>Dihitung proporsional.</p></article><article class="ov-card pr-current-card"><div class="pr-current-label"><span>Nilai penukaran</span><span class="material-symbols-outlined">redeem</span></div><p class="pr-current-value">{{ $money($currentRule->redeem_value) }}</p><p class="pr-current-description">Potongan untuk setiap {{ $points($currentRule->redeem_step_units) }} poin.<br>Melalui persetujuan admin.</p></article><article class="ov-card pr-current-card"><div class="pr-current-label"><span>Minimum penukaran</span><span class="material-symbols-outlined">loyalty</span></div><p class="pr-current-value">{{ $points($currentRule->redeem_min_units) }} <small>poin</small></p><p class="pr-current-description">Kelipatan {{ $points($currentRule->redeem_step_units) }} poin.<br>Sisa saldo tetap tersimpan.</p></article></section>@endif
        @if($scheduledRules->isNotEmpty())@php($nextRule=$scheduledRules->first())<section class="pr-next"><span class="material-symbols-outlined">event_upcoming</span><div><h2>Aturan berikutnya sudah terjadwal.</h2><p>Versi #{{ $nextRule->id }} mulai {{ $nextRule->effective_at->translatedFormat('d F Y, H:i') }} WIB. Ada {{ $scheduledRules->count() }} versi terjadwal.</p></div><a class="ov-link" href="#rule-history">Lihat riwayat<span class="material-symbols-outlined">arrow_forward</span></a></section>@endif
        <div class="pr-layout">
            <section class="ov-card" x-ref="ruleForm" id="new-point-rule">
                <div class="pr-form-title"><span class="ov-icon"><span class="material-symbols-outlined">tune</span></span><div><h2>Jadwalkan versi aturan baru</h2><p class="ov-caption">Pratinjau perubahan sebelum aturan mulai berlaku</p></div></div>
                <form action="{{ route('admin.point-rules.store') }}" method="POST">
                    @csrf
                    <fieldset class="pr-section"><legend><span class="cat-section-num">01</span>Bonus member baru</legend><label class="cat-field">Poin saat mendaftar<input class="cat-input" name="registration_points" x-model="ruleForm.registration_points" inputmode="decimal" required><span class="cat-field-note">Nilai awal 1 poin. Isi 0 untuk menonaktifkan, maksimal 100 poin dan 4 angka desimal.</span></label><p class="pr-rule-note">Masuk otomatis satu kali setelah pendaftaran berhasil. Mengikuti versi aturan yang aktif saat pendaftaran; saldo member lama tidak berubah.</p></fieldset>
                    <fieldset class="pr-section"><legend><span class="cat-section-num">02</span>Pengumpulan poin</legend><div class="cat-form-grid"><label class="cat-field">Setiap nilai sewa (Rp)<input class="cat-input" type="number" name="earn_rupiah" x-model="ruleForm.earn_rupiah" min="1" max="100000000" step="1" required></label><label class="cat-field">Memperoleh poin<input class="cat-input" name="earn_points" x-model="ruleForm.earn_points" inputmode="decimal" required><span class="cat-field-note">Maksimal 100 poin, hingga 4 angka desimal.</span></label></div><p class="pr-rule-note">Poin dihitung dari nilai sewa bersih secara proporsional dan masuk setelah penyewaan selesai serta lunas.</p></fieldset>
                    <fieldset class="pr-section"><legend><span class="cat-section-num">03</span>Penukaran poin</legend><div class="cat-form-grid"><label class="cat-field">Minimum penukaran (poin)<input class="cat-input" name="redeem_min" x-model="ruleForm.redeem_min" inputmode="decimal" required></label><label class="cat-field">Kelipatan penukaran (poin)<input class="cat-input" name="redeem_step" x-model="ruleForm.redeem_step" inputmode="decimal" required></label><label class="cat-field cat-full">Potongan per kelipatan (Rp)<input class="cat-input" type="number" name="redeem_value" x-model="ruleForm.redeem_value" min="1" max="100000000" step="1" required></label></div><p class="pr-rule-note pr-rule-warning" x-show="units(ruleForm.redeem_min) > 0 && units(ruleForm.redeem_step) > 0 && units(ruleForm.redeem_min) % units(ruleForm.redeem_step) !== 0" x-cloak>Minimum penukaran harus merupakan kelipatan dari poin penukaran.</p><p class="cat-field-note" style="margin-top:12px">Gunakan titik untuk desimal, contoh 7.5. Minimum dan kelipatan harus positif, maksimal 1.000.000 poin.</p></fieldset>
                    <fieldset class="pr-section"><legend><span class="cat-section-num">04</span>Waktu mulai berlaku</legend><label class="cat-field">Tanggal & jam mulai (WIB)<input class="cat-input" type="datetime-local" name="effective_at" x-model="ruleForm.effective_at" required></label><p class="pr-rule-note">Perubahan disimpan sebagai versi baru. Transaksi yang sudah dikonfirmasi tetap menggunakan aturan yang tersimpan saat konfirmasi.</p></fieldset>
                    <div class="pr-form-footer"><p>Versi yang disimpan berlaku sesuai jadwal dan tetap tercatat dalam riwayat.</p><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">schedule</span>Simpan versi aturan</button></div>
                </form>
            </section>
            <aside class="pr-side">
                <section class="ov-card pr-simulation"><div class="ov-cardhead" style="margin-bottom:7px"><div><h2>Simulasi aturan baru</h2><p class="ov-caption">Mengikuti angka pada form, tanpa mengubah saldo member</p></div><span class="ov-icon"><span class="material-symbols-outlined">calculate</span></span></div><div class="pr-result" style="margin-bottom:18px"><span>BONUS SAAT PENDAFTARAN</span><strong><span x-text="points(units(ruleForm.registration_points))"></span> <small>poin</small></strong><p>Satu kali untuk member baru. Nilai 0 menonaktifkan bonus.</p></div><label class="cat-field">Contoh nilai sewa bersih (Rp)<input class="cat-input" type="number" x-model="sampleRent" min="0" max="2000000000" step="1"></label><div class="pr-result"><span>POIN YANG DIPEROLEH</span><strong><span x-text="points(earnedUnits)"></span> <small>poin</small></strong><p>Poin masuk jika transaksi selesai dan lunas.</p></div><div class="pr-simulation-divider"><h3>Contoh penukaran saldo</h3><label class="cat-field">Saldo poin tersedia<input class="cat-input" x-model="sampleBalance" inputmode="decimal" placeholder="Contoh: 27.5"></label><div class="pr-result"><span>NILAI POTONGAN</span><strong x-text="discountLabel"></strong><p x-show="redeemUnits === 0 && validRule">Saldo belum mencapai minimum penukaran.</p><p x-show="!validRule">Lengkapi aturan dengan angka yang valid untuk melihat simulasi.</p><div class="pr-result-line"><span>Poin ditukarkan</span><b x-text="points(redeemUnits)"></b></div><div class="pr-result-line"><span>Poin tersisa</span><b x-text="points(redeemUnits === null ? null : units(sampleBalance) - redeemUnits)"></b></div></div><p class="cat-field-note" style="margin-top:12px">Simulasi mengikuti kelipatan poin. Pemakaian sebenarnya memerlukan persetujuan admin dan dibatasi nilai tagihan.</p></div></section>
                <section class="ov-card"><h2>Ketentuan program</h2>@foreach([['person_add','Bonus pendaftaran','Diberikan sekali saat berhasil mendaftar, sesuai aturan yang aktif.'],['verified','Selesai dan lunas','Penghasilan poin dicatat setelah kedua syarat terpenuhi.'],['approval','Persetujuan admin','Permintaan penukaran ditinjau sebelum potongan diberikan.'],['all_inclusive','Poin tetap tersimpan','Tidak kedaluwarsa selama program aktif.'],['history','Riwayat tetap utuh','Versi baru tidak menghitung ulang transaksi terkonfirmasi.']] as [$icon,$title,$text])<div class="pr-policy"><span class="material-symbols-outlined">{{ $icon }}</span><div><strong>{{ $title }}</strong><p>{{ $text }}</p></div></div>@endforeach</section>
            </aside>
        </div>
        <section class="ov-card pr-history" id="rule-history"><div class="cat-products-header"><div><h2>Riwayat versi aturan</h2><p class="ov-caption">{{ $rules->count() }} versi tercatat · waktu Asia/Jakarta</p></div><div class="pr-status-list"><span><i style="background:#8b9c73"></i>Aktif</span><span><i style="background:#c6a264"></i>Terjadwal</span><span><i style="background:#c1ae91"></i>Riwayat</span></div></div><div class="cat-table-wrap"><table class="cat-table"><thead><tr><th>Versi / mulai berlaku</th><th>Bonus pendaftaran</th><th>Pengumpulan</th><th>Penukaran</th><th>Status</th><th>Dicatat oleh</th></tr></thead><tbody>@forelse($rules as $rule)@php($state = $currentRule?->id === $rule->id ? 'current' : ($rule->effective_at->gt(now()) ? 'scheduled' : 'history'))<tr class="{{ $state === 'current' ? 'pr-history-row-current' : '' }}"><td><strong>Versi #{{ $rule->id }}</strong><p class="pr-history-label pr-history-date">{{ $rule->effective_at->format('d M Y · H:i') }} WIB</p></td><td><strong>{{ $points($rule->registration_units) }} poin</strong><p class="pr-history-label">{{ $rule->registration_units > 0 ? 'Satu kali saat mendaftar' : 'Bonus dinonaktifkan' }}</p></td><td><strong>{{ $money($rule->earn_rupiah) }}</strong> = {{ $points($rule->earn_units) }} poin<p class="pr-history-label">Dihitung proporsional</p></td><td>{{ $points($rule->redeem_step_units) }} poin = <strong>{{ $money($rule->redeem_value) }}</strong><p class="pr-history-label">Minimum {{ $points($rule->redeem_min_units) }} poin</p></td><td><span class="pr-status pr-status-{{ $state }}">{{ ['current'=>'Sedang aktif','scheduled'=>'Terjadwal','history'=>'Versi lama'][$state] }}</span></td><td>{{ $rule->admin?->name ?? ($rule->admin_id ? 'Admin #'.$rule->admin_id : 'Aturan awal') }}<p class="pr-history-label">{{ $rule->created_at?->format('d M Y') }}</p></td></tr>@empty<tr><td colspan="6"><div class="ov-empty">Belum ada aturan yang tercatat.</div></td></tr>@endforelse</tbody></table></div></section>
    </div>
</div>
@endsection
