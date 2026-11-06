<article class="ov-card ov-metric ov-metric-voucher" title="Potongan {{ $periodLabel }} berdasarkan tanggal konfirmasi sewa, termasuk jadwal sewa mendatang. Voucher {{ $money($loyaltyDiscounts['voucher_amount']) }}; poin {{ $money($loyaltyDiscounts['point_amount']) }}.">
    <div class="ov-metric-top"><span>Potongan voucher & poin</span><span class="ov-icon"><span class="material-symbols-outlined">redeem</span></span></div>
    @include('pages.admin.dashboard-metric-amount', ['value' => $loyaltyDiscounts['total_amount']])
    <p class="ov-metric-foot">Voucher {{ $money($loyaltyDiscounts['voucher_amount']) }} · Poin {{ $money($loyaltyDiscounts['point_amount']) }}</p>
</article>
