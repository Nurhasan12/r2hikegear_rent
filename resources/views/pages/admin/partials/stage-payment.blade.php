<section class="stage-payment" x-data="{
    choice: 'none', amount: '', method: '', notes: '',
    mustSettle: @js($requiredSettlement ?? false),
    get due() { return Math.max(0, {{ $remainingExpression }}); },
    get mode() { return this.due === 0 ? 'none' : (this.mustSettle ? 'full' : this.choice); },
    get received() { return this.mode === 'full' ? this.due : (this.mode === 'partial' ? Number(this.amount || 0) : 0); }
}" @rental-payment-reset.window="choice = 'none'; amount = ''; method = ''; notes = ''">
    <div class="stage-payment-head"><span class="material-symbols-outlined">payments</span><h3>{{ ($requiredSettlement ?? false) ? 'Pelunasan pengembalian' : 'Terima pembayaran' }}</h3><span class="stage-payment-tag" x-text="due === 0 ? 'Lunas' : (mustSettle ? 'Wajib lunas' : 'Opsional')"></span></div>
    <div class="stage-payment-summary"><div><span>Sudah dibayar</span><strong x-text="money({{ $paidExpression }})"></strong></div><div><span x-text="mustSettle ? 'Sisa termasuk denda' : 'Sisa tagihan'"></span><strong x-text="money(due)"></strong></div></div>
    <input type="hidden" name="payment_option" :value="mode">
    <input type="hidden" name="payment_key" :value="{{ $keyExpression }}">

    <p class="stage-payment-success" x-show="due === 0"><span class="material-symbols-outlined">check_circle</span>Tagihan sudah lunas. Tidak ada pembayaran tambahan.</p>
    <div x-show="due > 0">
        @unless ($requiredSettlement ?? false)
            <label class="cat-field">Pembayaran saat ini<select class="cat-input" x-model="choice" :disabled="due === 0"><option value="none">Belum menerima pembayaran</option><option value="partial">Terima DP / tambah pembayaran</option><option value="full">Lunasi seluruh sisa tagihan</option></select></label>
        @endunless
        <div x-show="mode !== 'none'" class="stage-payment-fields">
            <div class="cat-form-grid">
                <label class="cat-field" x-show="mode === 'partial'">Nominal diterima (Rp)<input class="cat-input" type="number" name="payment_amount" x-model.number="amount" min="1" :max="due" step="1" inputmode="numeric" placeholder="Contoh: 12345" :required="mode === 'partial'" :disabled="mode !== 'partial'"><span class="cat-field-note">Nominal bebas per Rp1, maksimal sesuai sisa tagihan.</span></label>
                <label class="cat-field" x-show="mode === 'full'">Nominal pelunasan<input class="cat-input" type="text" :value="money(due)" readonly tabindex="-1"></label>
                <label class="cat-field">Metode penerimaan<select class="cat-input" name="payment_method" x-model="method" :required="mode !== 'none'" :disabled="mode === 'none'"><option value="">Pilih metode</option><option value="cash">Cash / tunai</option><option value="qris">QRIS</option><option value="transfer">Transfer bank</option></select></label>
                <label class="cat-field cat-full">Catatan pembayaran <span class="cat-field-note" style="display:inline">(opsional)</span><input class="cat-input" name="payment_notes" x-model="notes" maxlength="1000" placeholder="Contoh: DP atau pelunasan via BCA" :disabled="mode === 'none'"></label>
            </div>
            <p class="stage-payment-balance" x-text="'Sisa setelah pembayaran: ' + money(Math.max(0, due - received))"></p>
        </div>
        @if ($requiredSettlement ?? false)
            <p class="cat-field-note">Pastikan pembayaran sudah diterima. Pelunasan dan pengembalian disimpan sekaligus.</p>
        @endif
    </div>
</section>
