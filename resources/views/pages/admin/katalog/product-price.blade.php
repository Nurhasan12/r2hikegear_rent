<div>
    <template x-if="prod.discount_status === 'active'"><del class="cat-old-price" x-text="money(prod.harga_sewa)"></del></template>
    <p class="cat-price"><span x-text="money(prod.rental_price)"></span><small> / hari</small></p>
    <template x-if="prod.discount_active && prod.discount_bps > 0"><p class="cat-promo-caption"><span x-text="prod.discount_percent + '% · ' + ({active: 'Promo aktif', scheduled: 'Terjadwal', expired: 'Berakhir'}[prod.discount_status] || 'Nonaktif')"></span><span x-show="prod.discount_starts_on && prod.discount_ends_on" style="display:block" x-text="dateLabel(prod.discount_starts_on) + ' – ' + dateLabel(prod.discount_ends_on)"></span></p></template>
</div>
