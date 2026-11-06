@unless($member)
    <section class="checkout-card">
        <div class="checkout-section-head"><span class="material-symbols-outlined">confirmation_number</span><div><p class="checkout-eyebrow">VOUCHER UNTUKMU</p><h2>Punya kode voucher?</h2></div></div>
        <p class="checkout-caption">Voucher opsional; kosongkan jika tidak memakai voucher. Voucher umum bisa dipakai tanpa menjadi member. Isi nomor WhatsApp, lalu periksa kodemu untuk langsung melihat potongannya.</p>
        <input type="hidden" name="loyalty_option" :value="mode" value="none">
        <div class="checkout-benefit-panel">
            <label for="guest-voucher-code">Kode voucher</label>
            <div class="checkout-voucher-entry">
                <input id="guest-voucher-code" name="voucher_code" x-model="voucherCode" maxlength="50" placeholder="Masukkan kode voucher" autocomplete="off" style="text-transform:uppercase">
                <button type="button" @click="checkGuestVoucher()" :disabled="checkingVoucher" x-text="checkingVoucher ? 'Memeriksa…' : 'Gunakan'"></button>
            </div>
            <p x-show="voucherMessage" x-cloak role="status" :class="voucherError ? 'checkout-validation' : 'checkout-caption'" x-text="voucherMessage"></p>
            <button type="button" class="checkout-voucher-remove" x-show="voucherCode.trim()" x-cloak @click="clearGuestVoucher()">Hapus kode voucher</button>
            <p class="checkout-caption">Kode diperiksa kembali saat pengajuan disimpan. Batas pemakaian mengikuti nomor WhatsApp; voucher personal memerlukan akun member yang dituju.</p>
        </div>
    </section>
@endunless
