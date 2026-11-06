<section class="ov-metrics" aria-label="Ringkasan total poin member">
    @foreach([
        ['Total poin diperoleh', $points($pointStats['earned_units']).' poin', 'stars', 'Bonus pendaftaran + poin sewa, setelah koreksi refund'],
        ['Poin ditukarkan', $points($loyaltyDiscounts['point_units_used']).' poin', 'redeem', 'Potongan diterapkan: '.$money($loyaltyDiscounts['point_amount'])],
        ['Saldo poin tersisa', $points($pointStats['balance_units']).' poin', 'loyalty', 'Gabungan saldo seluruh member, termasuk koreksi admin'],
        ['Estimasi nilai saldo', $money($pointStats['estimated_value']), 'payments', 'Bisa ditukar saat ini: '.$money($pointStats['redeemable_value'])],
    ] as [$label, $value, $icon, $caption])
        <article class="ov-card ov-metric"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value">{{ $value }}</p><p class="ov-metric-foot">{{ $caption }}</p></article>
    @endforeach
</section>
<p class="ov-caption" style="margin:-6px 0 22px">Akumulasi sejak awal. Nilai saldo adalah estimasi potongan menurut aturan aktif, bukan uang tunai. Nilai yang bisa ditukar hanya mencakup member aktif yang memenuhi minimum dan kelipatan saldo masing-masing.</p>
