<div class="rq-benefit-badges" x-show="item.requested_voucher || item.redemption_status || item.point_discount > 0">
    <span class="rq-benefit-badge" x-show="item.requested_voucher" x-text="'Voucher ' + item.requested_voucher + ' · − ' + money(item.quoted_voucher_discount)"></span>
    <span class="rq-benefit-badge" x-show="item.redemption_status || item.point_discount > 0" x-text="(item.redeem_points_label ? item.redeem_points_label + ' poin' : 'Potongan poin') + (item.redemption_status === 'pending' ? ' · menunggu persetujuan' : (item.redemption_status === 'rejected' ? ' · ditolak' : (item.redemption_status === 'refunded' ? ' · dikembalikan' : '')))"></span>
    <span class="rq-benefit-caption" x-text="item.discount_exceeds_total ? 'Potongan perlu ditinjau' : ((item.benefit_pending || item.voucher_issue ? 'Estimasi akhir: ' : 'Total akhir: ') + money(item.estimated_final_total))"></span>
</div>
