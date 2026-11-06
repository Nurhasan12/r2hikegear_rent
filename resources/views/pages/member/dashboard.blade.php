@extends('layouts.landing')
@section('content')
@include('pages.member.dashboard-style')
@php
    $activeTab = request('tab') ?: (request()->has('points_page') ? 'points' : 'rentals');
    $statusLabels = ['pending'=>'Menunggu konfirmasi','booking'=>'Booking','active'=>'Sedang disewa','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
@endphp
<main class="program member-space max-w-6xl mx-auto px-5 pt-32 pb-16" x-data="navigationTabs(@js($activeTab))">
    <div class="ms-breadcrumb"><a href="{{ route('katalog.lengkap') }}">R2HikeGear</a><span class="material-symbols-outlined">chevron_right</span>Akun member</div>
    <header class="ms-hero">
        <div class="ms-welcome"><span class="ms-avatar">{{ $member->initials() }}</span><div><p class="ms-eyebrow">RUANG PETUALANGMU</p><h1>Halo, {{ $member->name }}.</h1><p>Perjalanan berikutnya dimulai dari sini.</p><span class="ms-member-badge"><i></i>{{ $member->member_status === 'active' ? 'Member aktif' : 'Member nonaktif' }} · {{ $member->phone }}</span></div></div>
        <div class="ms-hero-actions"><a class="program-button" href="{{ route('katalog.lengkap') }}"><span class="material-symbols-outlined">backpack</span>Sewa perlengkapan</a><button type="button" class="ms-ghost" data-select-member-tab @click="selectTab('profile')"><span class="material-symbols-outlined">manage_accounts</span>Kelola profil</button></div>
    </header>
    @include('partials.program-feedback')
    @if($member->member_status !== 'active')<div class="notice">Akun nonaktif tetap dapat melihat riwayat. Pengumpulan dan penukaran poin dinonaktifkan.</div>@endif
    <div class="ms-metrics">
        <div class="program-card ms-points"><div class="ms-metric-label">Saldo poin<span class="material-symbols-outlined">stars</span></div><p class="stat">{{ \App\Support\PointAmount::label($member->point_units) }} <small>poin</small></p><p class="muted">Tersimpan untuk perjalanan berikutnya</p></div>
        <div class="program-card"><div class="ms-metric-label">Potensi potongan<span class="material-symbols-outlined">redeem</span></div><p class="stat">Rp {{ number_format($member->member_status === 'active' && $member->point_units >= $rule->redeem_min_units ? intdiv($member->point_units, $rule->redeem_step_units) * $rule->redeem_value : 0, 0, ',', '.') }}</p><p class="muted">Sesuai tagihan & persetujuan admin</p></div>
        <div class="program-card"><div class="ms-metric-label">Sedang disewa<span class="material-symbols-outlined">hiking</span></div><p class="stat">{{ $rentalCounts->get('active', 0) }} <small>transaksi</small></p><p class="muted">{{ $rentalCounts->get('completed', 0) }} perjalanan selesai</p></div>
        <div class="program-card"><div class="ms-metric-label">Peringkatmu<span class="material-symbols-outlined">trophy</span></div><p class="stat">{{ $myRanking ? '#'.$myRanking['rank'] : '—' }}</p><button type="button" class="ms-text-button" data-select-member-tab @click="selectTab('leaderboard')">{{ $rankingSort === 'points' ? 'Leaderboard saldo poin' : ($rankingPeriod === 'month' ? 'Nilai sewa bulan ini' : 'Nilai sewa sepanjang waktu') }} <span aria-hidden="true">↗</span></button></div>
    </div>
    <nav class="ms-tabs" aria-label="Menu akun member">
        @foreach([['rentals','backpack','Penyewaan'],['points','stars','Riwayat poin'],['vouchers','confirmation_number','Voucher'],['leaderboard','leaderboard','Leaderboard'],['profile','person','Profil']] as [$key,$icon,$label])
            <button type="button" data-select-member-tab @click="selectTab('{{ $key }}')" :class="{ 'is-active': tab === '{{ $key }}' }" :aria-pressed="tab === '{{ $key }}'"><span class="material-symbols-outlined">{{ $icon }}</span>{{ $label }}</button>
        @endforeach
    </nav>
    <div class="ms-body-grid" x-cloak><div class="ms-main">
    <section class="program-card" x-show="tab === 'rentals'"><div class="ms-section-head"><div><p class="ms-eyebrow">PERJALANANMU</p><h2>Riwayat penyewaan</h2></div><span class="tag">{{ $rentals->total() }} transaksi</span></div><p class="muted mb-4">Hanya transaksi yang dibuat saat masuk akun ini. Harga pengajuan dapat diperbarui saat konfirmasi admin.</p>
        @forelse($rentals as $rental)
        <article class="ms-rental"><div class="row justify-between"><div><strong>{{ $rental->kode_sewa }}</strong> <span class="tag ms-status-{{ $rental->status }}">{{ $statusLabels[$rental->status] ?? $rental->status }}</span><p class="muted">{{ $rental->tgl_sewa->format('d M Y') }} – {{ $rental->tgl_kembali->format('d M Y') }} • {{ $rental->status === 'cancelled' ? 'Dibatalkan' : ($rental->paid_at ? 'Lunas' : ($rental->paid_amount > 0 ? 'DP / bertahap' : 'Belum bayar')) }}</p></div><strong>Rp {{ number_format($rental->net_rental, 0, ',', '.') }}</strong></div>
        <ul class="mt-2">@foreach($rental->items as $item)<li>{{ $item->product?->nama ?? 'Produk lama' }} × {{ $item->qty }} — Rp {{ number_format($item->harga_unit, 0, ',', '.') }}/hari @if($item->discount_bps) <del>Rp {{ number_format($item->normal_price, 0, ',', '.') }}</del> (diskon {{ $item->discount_bps / 100 }}%) @endif</li>@endforeach</ul>
        <p class="muted">Potongan voucher Rp {{ number_format($rental->voucher_discount, 0, ',', '.') }} • Poin Rp {{ number_format($rental->point_discount, 0, ',', '.') }} • Refund Rp {{ number_format($rental->refunded_rental, 0, ',', '.') }}</p>
        @include('pages.member.rental-payment')
        @if($rental->redemption)<p class="mt-2">Penukaran {{ \App\Support\PointAmount::label($rental->redemption->units) }} poin: <span class="tag">{{ $rental->redemption->status }}</span></p>
        @elseif($member->member_status === 'active' && in_array($rental->status, ['pending','booking']) && !$rental->paid_at && !$rental->paid_amount)
        @php($redemptionRule = $rental->point_rule_snapshot ?? $rule->snapshot())
        <p class="muted mt-2">Aturan transaksi: minimum {{ \App\Support\PointAmount::label($redemptionRule['redeem_min_units']) }} poin, kelipatan {{ \App\Support\PointAmount::label($redemptionRule['redeem_step_units']) }} poin.</p>
        @if($member->point_units < $redemptionRule['redeem_min_units'])
            <p class="muted mt-2">Poin Anda kurang. Minimum penukaran {{ \App\Support\PointAmount::label($redemptionRule['redeem_min_units']) }} poin.</p>
        @endif
        <form method="POST" action="{{ route('member.redeem', $rental) }}" class="row mt-3">@csrf<label class="mb-0">Poin yang diajukan<input name="points" @disabled($member->point_units < $redemptionRule['redeem_min_units']) inputmode="decimal" placeholder="{{ \App\Support\PointAmount::display($redemptionRule['redeem_min_units']) }}" required></label><button @disabled($member->point_units < $redemptionRule['redeem_min_units'])>Ajukan penukaran</button></form>
        @endif</article>
        @empty<div class="ms-empty"><span class="material-symbols-outlined">camping</span><h3>Petualanganmu menunggu.</h3><p>Belum ada transaksi. Pilih perlengkapan untuk memulai sewa.</p><a class="program-button" href="{{ route('katalog.lengkap') }}">Jelajahi perlengkapan</a></div>@endforelse
        <div class="mt-4">{{ $rentals->withQueryString()->appends(['tab' => 'rentals'])->links('pagination.navigate') }}</div>
    </section>
    <section class="program-card" x-show="tab === 'points'"><p class="ms-eyebrow">SETIAP POIN PUNYA CERITA</p><h2>Riwayat poin</h2>@include('pages.member.point-history')</section>
    @include('pages.member.vouchers')
    <section class="program-card" x-show="tab === 'leaderboard'">@include('pages.member.leaderboard')</section>
    <section class="program-card" x-show="tab === 'profile'"><p class="ms-eyebrow">AKUN PRIBADIMU</p><h2>Profil member</h2><form method="POST" action="{{ route('member.profile') }}">@csrf<label>Nama lengkap<input name="name" value="{{ old('name', $member->name) }}" required maxlength="255"></label><div class="ms-profile-info"><div><span>Nomor HP</span><strong>{{ $member->phone }}</strong></div><div><span>Email</span><strong>{{ $member->email }}</strong></div></div><div class="row"><button>Simpan profil</button><a href="{{ route('member.password.edit') }}">Kelola kata sandi</a></div></form><div class="ms-logout"><p class="muted">Selesai mengelola akun?</p><form method="POST" action="{{ route('logout') }}">@csrf<button class="ms-logout-button">Keluar dari akun</button></form></div></section>
    </div><aside class="ms-side"><section class="program-card"><span class="ms-side-icon material-symbols-outlined">loyalty</span><h2>Poin jadi bekal perjalanan.</h2><p class="muted">Setiap Rp {{ number_format($rule->earn_rupiah, 0, ',', '.') }} nilai sewa bersih menghasilkan {{ \App\Support\PointAmount::label($rule->earn_units) }} poin setelah selesai dan lunas.</p><div class="ms-rule-row"><span>Nilai penukaran</span><strong>{{ \App\Support\PointAmount::label($rule->redeem_step_units) }} poin = Rp {{ number_format($rule->redeem_value, 0, ',', '.') }}</strong></div><div class="ms-rule-row"><span>Minimum penukaran</span><strong>{{ \App\Support\PointAmount::label($rule->redeem_min_units) }} poin</strong></div><p class="muted">Poin tidak kedaluwarsa selama program aktif dan tidak dapat diuangkan atau dipindahkan. Voucher dan poin bisa dipakai bersamaan; total potongan maksimal sebesar nilai sewa.</p></section><section class="program-card ms-community"><span class="ms-side-icon material-symbols-outlined">landscape</span><h2>Lebih sering menjelajah, lebih banyak cerita.</h2><p class="muted">Temukan para petualang teraktif dan lihat posisi perjalananmu di komunitas.</p><button type="button" class="ms-text-button" data-select-member-tab @click="selectTab('leaderboard')">Lihat leaderboard <span aria-hidden="true">↗</span></button></section></aside></div>
</main>
@endsection
