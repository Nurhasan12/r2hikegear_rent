<section class="checkout-card">
    <div class="checkout-section-head"><span class="material-symbols-outlined">payments</span><div><p class="checkout-eyebrow">PEMBAYARAN</p><h2>Pilih cara pembayaran.</h2></div></div>
    <fieldset>
        <legend class="sr-only">Metode pembayaran</legend>
        <div class="checkout-choice-grid">
            <label class="checkout-choice"><input class="checkout-radio" type="radio" name="payment_method" value="cash" @checked(old('payment_method', 'cash') === 'cash') required><span><strong>Cash</strong><small>Bayar tunai saat pengambilan.</small></span></label>
            <label class="checkout-choice"><input class="checkout-radio" type="radio" name="payment_method" value="qris" @checked(old('payment_method') === 'qris') required><span><strong>QRIS</strong><small>Pembayaran QRIS dikonfirmasi admin.</small></span></label>
        </div>
    </fieldset>
    <p class="checkout-caption">Pilihan ini akan dicantumkan pada pesanan dan pesan WhatsApp. Pembayaran lunas dicatat setelah diterima admin.</p>
</section>
