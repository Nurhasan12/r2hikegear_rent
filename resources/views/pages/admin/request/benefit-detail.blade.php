<section class="rq-benefit-detail" x-show="detailSewa.requested_voucher || detailSewa.redemption_status || detailSewa.point_discount > 0">
    <h3><span class="material-symbols-outlined">loyalty</span>Voucher & penukaran poin</h3>
    <div><span>Nilai sewa sebelum potongan voucher/poin</span><strong x-text="money(detailSewa.rental_subtotal)"></strong></div>
    <div x-show="detailSewa.requested_voucher"><span>Voucher <strong x-text="detailSewa.requested_voucher"></strong></span><strong x-text="'− ' + money(detailSewa.quoted_voucher_discount)"></strong></div>
    <p x-show="detailSewa.requested_voucher && !detailSewa.voucher_discount && !detailSewa.voucher_issue">Potongan voucher masih estimasi; diperiksa kembali saat konfirmasi.</p>
    <p class="rq-benefit-warning" x-show="detailSewa.voucher_issue" x-text="detailSewa.voucher_issue"></p>
    <div x-show="detailSewa.redemption_status || detailSewa.point_discount > 0"><span>Poin diajukan: <strong x-text="detailSewa.redeem_points_label || '—'"></strong></span><strong x-text="'− ' + money(detailSewa.quoted_point_discount)"></strong></div>
    <p x-show="detailSewa.redemption_status" x-text="({pending:'Penukaran poin menunggu persetujuan admin; potongan belum diterapkan.',approved:'Penukaran poin sudah disetujui.',rejected:'Penukaran poin ditolak; tidak mengurangi tagihan.',refunded:'Poin sudah dikembalikan.'})[detailSewa.redemption_status] || ''"></p>
    <p class="rq-benefit-warning" x-show="detailSewa.discount_exceeds_total">Total potongan melebihi nilai sewa. Tinjau pengajuan sebelum menyetujui.</p>
    <div class="rq-benefit-final"><span x-text="detailSewa.benefit_pending || detailSewa.voucher_issue ? 'Estimasi total akhir' : 'Total akhir setelah potongan'"></span><strong x-text="detailSewa.discount_exceeds_total ? 'Perlu ditinjau' : money(detailSewa.estimated_final_total)"></strong></div>
    <p x-show="detailSewa.benefit_pending || detailSewa.voucher_issue">Total akhir berlaku setelah voucher valid dan penukaran poin disetujui. Tagihan tersimpan saat ini: <strong x-text="money(detailSewa.total_harga)"></strong>.</p>
</section>
