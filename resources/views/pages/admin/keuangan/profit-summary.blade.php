<section class="ov-card">
    <div class="ov-cardhead"><div><h2>Perhitungan laba periode</h2><p class="ov-caption">{{ $periodLabel }}</p></div><a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.keuangan',array_merge($periodParams,['view'=>'books'])) }}">Buku bulanan<span class="material-symbols-outlined">arrow_forward</span></a></div>
    <div class="fn-profit-row"><span>Pendapatan yang memengaruhi laba</span><strong class="fn-income">{{ $money($report['profit_income']) }}</strong></div>
    <div class="fn-profit-row"><span>Biaya yang memengaruhi laba</span><strong class="fn-expense">− {{ $money($report['profit_expenses']) }}</strong></div>
    <div class="fn-profit-row fn-profit-total"><span>{{ $report['profit'] >= 0 ? 'Laba tercatat' : 'Rugi tercatat' }}</span><strong class="{{ $report['profit'] >= 0 ? 'fn-income' : 'fn-expense' }}">{{ $money($report['profit']) }}</strong></div>
    <div class="fn-profit-excluded"><div><span>Masuk non-laba</span><strong class="fn-income">{{ $money($report['non_profit_income']) }}</strong></div><div><span>Keluar non-laba</span><strong class="fn-expense">{{ $money($report['non_profit_expenses']) }}</strong></div><div><span>Perubahan saldo</span><strong class="{{ $report['movement'] >= 0 ? 'fn-income' : 'fn-expense' }}">{{ $money($report['movement']) }}</strong></div></div>
    <p class="fn-source-note">Laba tercatat hanya mencakup pendapatan dan biaya yang dimasukkan ke perhitungan laba. Modal, pinjaman, atau penarikan dana tetap mengubah saldo. Biaya yang belum dicatat belum termasuk.</p>
</section>
