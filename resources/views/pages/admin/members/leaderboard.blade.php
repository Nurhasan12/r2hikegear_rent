@extends('layouts.admin')
@section('content')
@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@include('pages.admin.members.leaderboard-style')
@php
    $money = fn ($value) => 'Rp '.number_format($value,0,',','.');
    $totalValue = $rows->sum('value');
    $totalRentals = $rows->sum('count');
    $totalPoints = $rows->sum('points');
    $score = fn ($row) => $sortBy === 'points' ? \App\Support\PointAmount::label($row['points']).' poin' : $money($row['value']);
    $metricTotal = $sortBy === 'value' ? $totalValue : $totalPoints;
    $topShare = $metricTotal > 0 ? round($rows->take(3)->sum($sortBy) / $metricTotal * 100,1) : 0;
    $periodTitle = match ($periodMode) {
        'month' => \Carbon\Carbon::parse($selectedMonth.'-01')->translatedFormat('F Y'),
        'all' => 'Sepanjang waktu', '7' => '7 hari terakhir', '30' => '30 hari terakhir', default => 'Rentang pilihan',
    };
    if ($sortBy === 'points') $periodTitle = 'Saldo poin terkini';
    $periodParams = ['period'=>$periodMode,'sort'=>$sortBy];
    if ($periodMode === 'month') $periodParams['month'] = $selectedMonth;
    if ($periodMode === 'custom') $periodParams = [...$periodParams,'from'=>$from->toDateString(),'to'=>$to->toDateString()];
@endphp
<div class="overview catalogue leaderboard" x-data="{ rankingPeriod: @js($periodMode) }">
    <header class="ov-topbar"><nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Leaderboard Member</strong></nav><div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div></header>
    <div class="ov-content">
        <div class="ov-heading lb-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • COMMUNITY LEADERBOARD</p><h1>Para juara petualangan.</h1><p class="ov-subtitle">Apresiasi member yang terus kembali untuk perjalanan berikutnya.</p></div><div class="ov-actions"><a wire:navigate.preserve-scroll class="ov-button" href="{{ route('admin.members.index') }}"><span class="material-symbols-outlined">groups</span>Kelola member</a><a wire:navigate.preserve-scroll class="ov-button ov-button-primary" href="{{ route('admin.vouchers') }}"><span class="material-symbols-outlined">local_offer</span>Kelola voucher</a></div></div>
        @include('pages.admin.members.feedback')
        <section class="ov-card lb-filter fn-noprint"><form x-navigate-get action="{{ route('admin.leaderboard') }}" method="GET"><label class="cat-field">Periode<select class="cat-input" name="period" x-model="rankingPeriod"><option value="month">Bulanan</option><option value="all">Semua waktu</option><option value="7">7 hari terakhir</option><option value="30">30 hari terakhir</option><option value="custom">Rentang tanggal</option></select></label><label class="cat-field" x-show="rankingPeriod === 'month'">Bulan<input class="cat-input" type="month" name="month" value="{{ $selectedMonth }}" :disabled="rankingPeriod !== 'month'" :required="rankingPeriod === 'month'"></label><label class="cat-field" x-show="rankingPeriod === 'custom'" x-cloak>Dari tanggal<input class="cat-input" type="date" name="from" value="{{ $from->toDateString() }}" :disabled="rankingPeriod !== 'custom'" :required="rankingPeriod === 'custom'"></label><label class="cat-field" x-show="rankingPeriod === 'custom'" x-cloak>Sampai tanggal<input class="cat-input" type="date" name="to" value="{{ $to->toDateString() }}" :disabled="rankingPeriod !== 'custom'" :required="rankingPeriod === 'custom'"></label><label class="cat-field">Peringkat berdasarkan<select class="cat-input" name="sort"><option value="points" @selected($sortBy === 'points')>Saldo poin</option><option value="value" @selected($sortBy === 'value')>Nilai sewa bersih</option></select></label><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">tune</span>Terapkan</button></form><p class="lb-period-label"><span class="material-symbols-outlined">date_range</span>{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }} · periode nilai sewa · WIB. Saldo poin selalu memakai nilai terkini.</p></section>
        <div class="lb-layout">
            <div class="lb-main">
                @if($rows->isNotEmpty())
                    <section class="lb-podium-stage" aria-label="Tiga besar member berdasarkan {{ $sortBy === 'points' ? 'saldo poin' : 'nilai sewa bersih' }}">
                        @foreach([2,1,3] as $place)
                            @php($winner = $rows->get($place-1))
                            <article class="lb-podium-person lb-place-{{ $place }} {{ !$winner ? 'lb-podium-placeholder' : '' }}" aria-label="Peringkat {{ $place }}">
                                <div class="lb-podium-info">
                                    @if($winner)
                                        @if($place === 1)<span class="material-symbols-outlined lb-crown" aria-hidden="true">crown</span>@endif
                                        <a wire:navigate.preserve-scroll class="lb-podium-avatar" href="{{ route('admin.members.show',$winner['member']) }}" aria-label="Profil {{ $winner['member']->name }}">{{ $winner['member']->initials() }}</a><a wire:navigate.preserve-scroll class="lb-podium-name" href="{{ route('admin.members.show',$winner['member']) }}" title="{{ $winner['member']->name }}">{{ $winner['member']->name }}</a><span class="lb-podium-score" title="{{ \App\Support\PointAmount::label($winner['points']) }} poin · {{ $money($winner['value']) }}">{{ $score($winner) }}</span>
                                    @else<span class="lb-podium-avatar"><span class="material-symbols-outlined">person</span></span><span class="lb-podium-name">Belum ada member</span><span class="lb-podium-score">—</span>@endif
                                </div>
                                <div class="lb-podium-block" aria-hidden="true"><strong>{{ $place }}</strong></div>
                            </article>
                        @endforeach
                    </section>
                @else
                    <section class="lb-empty-podium"><span class="material-symbols-outlined" aria-hidden="true">emoji_events</span><h2>Podium menunggu juara berikutnya.</h2><p>Belum ada akun member dalam peringkat.</p></section>
                @endif
                <section class="lb-rank-panel" aria-label="Daftar peringkat member">
                    <div class="lb-rank-head"><div class="lb-rank-title"><span class="material-symbols-outlined">calendar_month</span><h2>{{ $periodTitle }}</h2></div><div class="lb-period-switch"><a wire:navigate.preserve-scroll class="{{ $periodMode === 'month' ? 'active' : '' }}" href="{{ route('admin.leaderboard',['period'=>'month','month'=>$selectedMonth,'sort'=>$sortBy]) }}">Bulanan</a><a wire:navigate.preserve-scroll class="{{ $periodMode === 'all' ? 'active' : '' }}" href="{{ route('admin.leaderboard',['period'=>'all','sort'=>$sortBy]) }}">Semua waktu</a></div></div>
                    <form x-navigate-get class="lb-list-search" method="GET" action="{{ route('admin.leaderboard') }}">@foreach($periodParams as $key=>$value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach<label class="cat-search"><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $searchQuery }}" maxlength="100" placeholder="Cari nama atau nomor HP member…" aria-label="Cari member dalam peringkat"></label><button class="ov-button" style="padding:8px 11px">Cari</button></form>
                    <div class="lb-rank-columns"><span>Saldo poin</span><span>Nilai sewa bersih</span></div>
                    @forelse($ranking as $row)
                        <article class="lb-rank-row {{ $row['rank'] <= 3 ? 'lb-rank-top' : '' }} lb-rank-{{ $row['rank'] }}"><span class="lb-number" title="Peringkat {{ $row['rank'] }}">{{ $row['rank'] }}</span><a wire:navigate.preserve-scroll class="lb-list-avatar" href="{{ route('admin.members.show',$row['member']) }}" aria-label="Profil {{ $row['member']->name }}">{{ $row['member']->initials() }}</a><div class="lb-rank-person"><a wire:navigate.preserve-scroll href="{{ route('admin.members.show',$row['member']) }}">{{ $row['member']->name }}</a><p>{{ $row['member']->phone }} · {{ $row['member']->member_status === 'active' ? 'Member aktif' : 'Member nonaktif' }}</p></div><strong class="lb-rank-count {{ $sortBy === 'points' ? 'lb-metric-active' : '' }}">{{ \App\Support\PointAmount::label($row['points']) }}</strong><strong class="lb-rank-value {{ $sortBy === 'value' ? 'lb-metric-active' : '' }}">{{ $money($row['value']) }}</strong></article>
                    @empty<div class="ov-empty">{{ $searchQuery ? 'Member yang dicari belum ditemukan dalam peringkat periode ini.' : 'Belum ada member yang memenuhi kriteria pada periode ini.' }}@if($searchQuery)<p style="margin-top:10px"><a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.leaderboard',$periodParams) }}">Reset pencarian →</a></p>@endif</div>@endforelse
                    <div class="lb-list-footer"><span>Menampilkan {{ $ranking->firstItem() ?? 0 }}–{{ $ranking->lastItem() ?? 0 }} dari {{ $ranking->total() }} member</span><span>{{ $sortBy === 'points' ? 'Diurutkan dari saldo poin terbanyak' : 'Diurutkan dari nilai sewa terbesar' }}</span></div>
                    @if($ranking->hasPages())<div class="lb-pager">{{ $ranking->links('pagination.navigate') }}</div>@endif
                    <p class="lb-list-note">Hanya akun member yang masuk peringkat, termasuk member yang belum menyewa. Poin memakai saldo terkini tanpa batas periode. Nilai sewa mengikuti periode pengakuan transaksi selesai dan lunas; refund sebagian mengurangi nilai, refund penuh dan pembatalan dikecualikan. Pencarian mempertahankan posisi peringkat asli.</p>
                </section>
            </div>
            <aside class="lb-side">
                <section class="ov-card lb-side-overview"><div class="lb-spotlight-head"><span class="material-symbols-outlined lb-trophy-icon" aria-hidden="true">emoji_events</span><div><p>{{ $periodMode === 'all' ? 'Komunitas sepanjang waktu' : 'Komunitas periode pilihan' }}</p><h2>Hall of Hikers</h2></div></div><div class="lb-side-stats"><div class="lb-side-stat"><span>Total saldo poin member</span><strong>{{ \App\Support\PointAmount::label($totalPoints) }}</strong><small>Saldo terkini, tidak dibatasi periode.</small></div><div class="lb-side-stat"><span>Total nilai sewa bersih</span><strong>{{ $money($totalValue) }}</strong><small>Akumulasi transaksi member selesai dan lunas.</small></div><div class="lb-side-stat"><span>Member dalam peringkat</span><strong>{{ $rows->count() }}</strong></div><div class="lb-side-stat"><span>Transaksi selesai & lunas</span><strong>{{ $totalRentals }}</strong></div><div class="lb-side-stat"><span>Rata-rata nilai transaksi</span><strong>{{ $money($totalRentals ? round($totalValue / $totalRentals) : 0) }}</strong></div></div><div class="lb-contribution"><div><span>Kontribusi tiga besar</span><strong>{{ number_format($topShare,1,',','.') }}%</strong></div><div class="ov-track" role="img" aria-label="Tiga besar menyumbang {{ $topShare }} persen {{ $sortBy === 'points' ? 'saldo poin' : 'nilai sewa' }}"><span style="width:{{ $topShare }}%"></span></div><p class="lb-side-note">Dari {{ $sortBy === 'points' ? 'total saldo poin terkini' : 'total nilai sewa bersih pada periode pilihan' }} member.</p></div></section>
                <section class="ov-card"><div class="ov-cardhead" style="margin-bottom:5px"><div><h2>Lima besar komunitas</h2><p class="ov-caption">{{ $sortBy === 'points' ? 'Member dengan saldo poin terbanyak' : 'Member dengan nilai sewa terbesar' }}</p></div><span class="ov-icon"><span class="material-symbols-outlined">workspace_premium</span></span></div>@forelse($rows->take(5) as $row)<article class="lb-top-contributor"><span class="lb-number">{{ $row['rank'] }}</span><div><a wire:navigate.preserve-scroll href="{{ route('admin.members.show',$row['member']) }}">{{ $row['member']->name }}</a><small>{{ $row['count'] }} transaksi selesai & lunas</small></div><strong>{{ $score($row) }}</strong></article>@empty<p class="lb-side-note">Belum ada member pada peringkat periode ini.</p>@endforelse</section>
                <section class="ov-card lb-method"><span class="material-symbols-outlined">verified</span><h2>Apresiasi lewat perjalanan nyata.</h2><p>Peringkat utama memakai saldo poin, termasuk bonus pendaftaran dan pengurangan penukaran. Jika poin sama, diurutkan berdasarkan nama lalu ID. Pada peringkat rupiah, saldo poin menjadi pembanding jika nilai sewa sama. Admin dan penyewa tanpa akun member dikecualikan.</p><a wire:navigate.preserve-scroll class="ov-link" style="margin-top:15px" href="{{ route('admin.members.index') }}">Lihat seluruh member<span class="material-symbols-outlined">arrow_forward</span></a></section>
            </aside>
        </div>
    </div>
</div>
@endsection
