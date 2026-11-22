<section style="margin-top:22px">
    <h3 class="rq-detail-section">Pembayaran DP & pelunasan</h3>
    <div class="rn-late-fee" x-show="detailSewa.late_fee_info.hours > 0 && detailSewa.late_fee_info.amount > 0">
        <div class="rn-late-fee-head"><span class="material-symbols-outlined">schedule</span><strong
                x-text="detailSewa.can_return ? 'Estimasi denda berjalan' : 'Denda keterlambatan'"></strong></div>
        <p class="ov-caption" x-text="detailSewa.late_fee_info.hours + ' jam penuh × (harga sewa ÷ 24)'"></p>
        <div class="rn-late-fee-total"><span
                x-text="detailSewa.can_return ? 'Ditambahkan saat pengembalian disimpan' : 'Sudah termasuk dalam total tagihan'"></span><strong
                x-text="money(detailSewa.late_fee_info.amount)"></strong></div>
    </div>
    <p class="ov-caption">Pilihan pelanggan: <span
            x-text="detailSewa.payment_method ? detailSewa.payment_method.toUpperCase() : 'Belum dipilih'"></span>.
        Metode penerimaan dicatat admin pada setiap pembayaran.</p>
    <div class="rq-detail-grid" style="margin-top:12px">
        <div>
            <p class="rq-detail-label">Sudah dibayar</p>
            <p class="rq-detail-value" x-text="money(detailSewa.paid_amount)"></p>
        </div>
        <div>
            <p class="rq-detail-label">Sisa tagihan</p>
            <p class="rq-detail-value" x-text="money(detailSewa.remaining_amount)"></p>
        </div>
    </div>
    <p class="ov-caption"
        x-text="detailSewa.status === 'cancelled' ? 'Sewa dibatalkan. Kelola pengembalian DP melalui rincian transaksi.' : (detailSewa.is_paid ? 'Lunas' : (detailSewa.paid_amount > 0 ? 'DP / pembayaran bertahap' : 'Belum ada pembayaran'))">
    </p>
    <template x-if="!detailSewa.is_paid && ['booking','active','completed'].includes(detailSewa.status)">
        <form :action="detailSewa.pay_url" method="POST" style="margin-top:16px" x-data="{ paymentAmount: '' }"
            @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }">
            @csrf
            <input type="hidden" name="payment_key" :value="detailSewa.payment_key">
            <div class="cat-form-grid">
                <label class="cat-field">Nominal diterima sekarang (Rp)<input class="cat-input" type="number"
                        name="amount" x-model.number="paymentAmount" :min="detailSewa.remaining_amount === 0 ? 0 : 1"
                        :max="detailSewa.remaining_amount" step="1" inputmode="numeric"
                        placeholder="Contoh: 12345" required>
                </label>
                <label class="cat-field">Metode pembayaran<select class="cat-input" name="method" required>
                        <option value="">Pilih metode penerimaan</option>
                        <option value="cash">Cash / tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer bank</option>
                    </select></label>
                <label class="cat-field cat-full">Catatan<input class="cat-input" name="notes" maxlength="1000"
                        placeholder="Contoh: DP booking atau pelunasan via BCA"></label>
            </div>
            <p class="ov-caption"
                x-text="'Sisa setelah pembayaran ini: ' + money(Math.max(0, detailSewa.remaining_amount - Number(paymentAmount || 0)))">
            </p>
            <button type="button" class="ov-button" style="margin-top:12px"
                @click="paymentAmount = detailSewa.remaining_amount">Isi sisa pelunasan</button>
            <button class="ov-button ov-button-primary" style="margin-top:12px" :disabled="submitting"><span
                    class="material-symbols-outlined">payments</span>Simpan pembayaran</button>
        </form>
    </template>
    <p class="rq-inline-note" x-show="detailSewa.is_member && !detailSewa.is_paid">DP belum menghasilkan poin. Poin
        masuk setelah sewa selesai dan lunas.</p>
</section>
