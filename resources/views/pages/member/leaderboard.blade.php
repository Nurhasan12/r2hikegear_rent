@php
    $score = fn ($row) => $rankingSort === 'points' ? \App\Support\PointAmount::label($row['points']).' poin' : 'Rp '.number_format($row['value'], 0, ',', '.');
    $publicName = function ($user) use ($member) {
        if ($user->id === $member->id) return $user->name;
        $parts = preg_split('/\s+/u', trim($user->name), -1, PREG_SPLIT_NO_EMPTY);
        return ($parts[0] ?? 'Member').(count($parts) > 1 ? ' '.mb_substr(end($parts), 0, 1).'.' : '');
    };
@endphp
<div class="ms-section-head"><div><p class="ms-eyebrow">PARA PENJELAJAH TERAKTIF</p><h2>Leaderboard member</h2></div><span class="ms-side-icon material-symbols-outlined">trophy</span></div>
<form x-navigate-get method="GET" action="{{ route('member.dashboard') }}" class="ms-ranking-filter">
    <input type="hidden" name="tab" value="leaderboard">
    <label>Peringkat berdasarkan<select name="ranking_sort"><option value="points" @selected($rankingSort === 'points')>Saldo poin</option><option value="value" @selected($rankingSort === 'value')>Total nilai sewa (Rp)</option></select></label>
    <label>Periode peringkat<select name="ranking_period"><option value="month" @selected($rankingPeriod === 'month')>Bulan ini · {{ now('Asia/Jakarta')->translatedFormat('F Y') }}</option><option value="all" @selected($rankingPeriod === 'all')>Sepanjang waktu</option></select></label>
    <button type="submit">Tampilkan</button>
</form>
<p class="muted">Khusus akun member. Peringkat poin memakai saldo terkini, termasuk bonus pendaftaran dan pengurangan penukaran; tidak dibatasi periode. Peringkat rupiah memakai nilai sewa bersih dari transaksi selesai dan lunas pada periode pilihan, setelah refund.</p>
@if($leaderboard->isNotEmpty())
    <div class="ms-podium" aria-label="Tiga besar leaderboard">
        @foreach([2, 1, 3] as $place)
            @php($winner = $leaderboard->firstWhere('rank', $place))
            @if($winner)
                <div class="ms-podium-person ms-place-{{ $place }}">
                    @if($place === 1)
                        <span class="ms-crown material-symbols-outlined">crown</span>
                    @endif
                    <span class="ms-rank-avatar">{{ $winner['member']->initials() }}</span>
                    <strong>{{ $publicName($winner['member']) }}</strong>
                    <span class="ms-podium-count">{{ $score($winner) }}</span>
                    <div class="ms-podium-step">{{ $place }}</div>
                </div>
            @else
                <div class="ms-podium-person ms-place-{{ $place }} ms-podium-vacant"><span class="muted">Belum terisi</span><div class="ms-podium-step">{{ $place }}</div></div>
            @endif
        @endforeach
    </div>
@endif
<div class="ms-my-rank"><span class="material-symbols-outlined">explore</span><div><strong>{{ $myRanking ? 'Kamu di peringkat #'.$myRanking['rank'] : 'Perjalananmu belum masuk peringkat.' }}</strong><p class="muted">{{ $myRanking ? $score($myRanking).' · '.$participantCount.' member dalam peringkat' : 'Peringkat tersedia untuk akun member.' }}</p></div></div>
<div class="ms-section-head ms-ranking-heading"><h3>Top 10 member</h3><span class="muted">{{ $rankingSort === 'points' ? 'Saldo poin terkini' : ($rankingPeriod === 'month' ? now('Asia/Jakarta')->translatedFormat('F Y') : 'Sepanjang waktu') }}</span></div>
<ol class="ms-ranking-list">
    @forelse($leaderboard as $row)
        <li class="{{ $row['member']->id === $member->id ? 'is-you' : '' }}"><span class="ms-rank-number">{{ str_pad($row['rank'], 2, '0', STR_PAD_LEFT) }}</span><span class="ms-rank-avatar">{{ $row['member']->initials() }}</span><div class="ms-rank-name"><strong>{{ $publicName($row['member']) }}</strong><p class="muted">{{ $row['member']->id === $member->id ? 'Kamu · Member R2HikeGear' : 'Member R2HikeGear' }}</p></div><strong class="ms-rank-score">{{ $score($row) }}</strong></li>
    @empty
        <li class="ms-empty"><span class="material-symbols-outlined">landscape</span><h3>Jadi penjelajah pertama.</h3><p>Belum ada transaksi selesai dan lunas yang memenuhi syarat pada periode ini.</p></li>
    @endforelse
</ol>
<p class="muted ms-ranking-note">Jika poin sama, urutan mengikuti nama lalu ID member. Jika nilai sewa sama, saldo poin menjadi pembeda, lalu nama. Akun admin dan penyewa tanpa akun member tidak masuk peringkat.</p>
