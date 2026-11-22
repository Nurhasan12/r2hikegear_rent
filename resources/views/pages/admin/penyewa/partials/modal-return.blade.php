<template x-if="operationSewa">
    <div class="cat-modal" x-show="openModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="rental-return-title">
        <div class="cat-modal-backdrop" @click="openModal = false"></div>
        <section class="cat-modal-panel">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">AKHIR PERJALANAN, AWAL CERITA BARU</p><h2 id="rental-return-title">Pengembalian peralatan</h2><p x-text="operationSewa.kode_sewa + ' · ' + operationSewa.nama_penyewa"></p></div><button type="button" class="cat-close" @click="openModal = false" aria-label="Tutup form pengembalian"><span class="material-symbols-outlined">close</span></button></header>
            <form :action="operationSewa.return_url" method="POST" @submit="submitRental($event,'return')" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
                @csrf
                <div class="cat-modal-scroll">
                    <div class="cat-form-grid"><label class="cat-field">Tanggal kembali aktual<input class="cat-input" type="date" name="tgl_dikembalikan" x-model="returnForm.date" :min="operationSewa.tgl_diambil_raw" max="{{ today()->toDateString() }}" required></label><label class="cat-field">Jam kembali aktual<input class="cat-input" type="time" name="jam_dikembalikan" x-model="returnForm.time" required></label><label class="cat-field cat-full">Penanganan alat yang baik<select class="cat-input" name="mode_cuci" x-model="returnForm.mode" required><option value="auto">Masuk proses cuci · siap 24 jam setelah kembali aktual</option><option value="direct_ready">Langsung siap disewa · sudah bersih</option></select></label></div>
                    <section class="rn-late-fee" x-show="operationSewa.status !== 'cancelled' && returnLateFee.hours > 0 && returnLateFee.amount > 0 && returnFeeDue > 0" aria-live="polite">
                        <div class="rn-late-fee-head"><span class="material-symbols-outlined">schedule</span><strong>Denda keterlambatan</strong><span class="ov-tag" x-text="returnLateFee.hours ? returnLateFee.hours + ' jam penuh' : 'Belum kena denda'"></span></div>
                        <p class="ov-caption" x-text="'Jadwal kembali: ' + operationSewa.tgl_kembali + ' · ' + operationSewa.jam_kembali + ' WIB'"></p>
                        <p class="ov-caption">Denda mulai setelah terlambat 1 jam. Dihitung per jam penuh dari jadwal kembali; sisa menit belum dikenakan denda.</p>
                        <label class="cat-field" style="margin-top:14px">Estimasi denda otomatis<input class="cat-input" type="text" :value="money(returnLateFee.amount)" readonly tabindex="-1"></label>
                        <p class="ov-caption" x-text="money(operationSewa.total_harga - operationSewa.late_fee) + ' ÷ 24 × ' + returnLateFee.hours + ' jam'"></p>
                    </section>
                    <details class="rn-condition-accordion" @rental-payment-reset.window="$el.open = false" @invalid.capture="$el.open = true">
                        <summary><span><strong>Periksa kondisi setiap peralatan</strong><small x-text="returnItems.length + ' jenis peralatan · buka untuk mencatat kondisi'"></small></span><span class="material-symbols-outlined rn-condition-chevron" aria-hidden="true">expand_more</span></summary>
                        <div class="rn-condition-content">
                    <p class="cat-field-note">Catat unit rusak dan unit yang masih perlu pemeriksaan. Sisa unit dianggap sudah diperiksa dan baik.</p>
                    <template x-for="product in returnItems" :key="product.id"><fieldset class="rn-return-product"><legend x-text="product.nama + ' · ' + product.qty + ' unit'"></legend><div class="cat-form-grid"><label class="cat-field">Unit rusak<input class="cat-input" type="number" min="0" :max="Math.max(0, product.qty - Number(product.inspection || 0))" step="1" x-model.number="product.damaged" :name="'conditions[' + product.id + '][damaged_qty]'" required></label><label class="cat-field">Menunggu pemeriksaan<input class="cat-input" type="number" min="0" :max="Math.max(0, product.qty - Number(product.damaged || 0))" step="1" x-model.number="product.inspection" :name="'conditions[' + product.id + '][inspection_qty]'" required></label><label class="cat-field cat-full">Catatan kondisi<input class="cat-input" type="text" maxlength="1000" x-model="product.notes" :name="'conditions[' + product.id + '][notes]'"></label></div><p class="rn-return-good" x-text="Math.max(0, product.qty - Number(product.damaged || 0) - Number(product.inspection || 0)) + ' unit baik · ' + (returnForm.mode === 'auto' ? 'masuk proses cuci' : 'langsung siap disewa')"></p></fieldset></template>
                        </div>
                    </details>
                    <div x-show="operationSewa.status !== 'cancelled'">
                        <section class="stage-payment" x-data="{ method:'', notes:'', manual:false }" @rental-payment-reset.window="method = ''; notes = ''; manual = false">
                            <div class="stage-payment-head"><span class="material-symbols-outlined">payments</span><h3>Pelunasan pengembalian</h3><span class="stage-payment-tag" x-show="returnRemaining === 0">Lunas</span></div>
                            <p class="stage-payment-balance" x-text="'Sudah dibayar: ' + money(operationSewa.paid_amount)"></p>
                            <div class="rn-settled-notice" x-show="returnRemaining === 0">
                                <p class="stage-payment-success"><span class="material-symbols-outlined">check_circle</span>Lunas. Tidak ada pembayaran tambahan.</p>
                                <button type="button" class="ov-button" x-show="!manual" @click="manual = true; $nextTick(() => $refs.returnRentalAmount.focus())"><span class="material-symbols-outlined">edit</span>Isi manual</button>
                            </div>
                            <div x-show="manual || returnRemaining > 0">
                            <div class="cat-form-grid stage-payment-fields">
                                <label class="cat-field">Pelunasan sewa (Rp)<input class="cat-input" type="number" name="return_rental_amount" x-ref="returnRentalAmount" :value="returnRentalDue" @input="manual = true; returnForm.rentalAmount = $event.target.value" min="0" max="2000000000" step="1" inputmode="numeric" :disabled="operationSewa.status === 'cancelled'" required><span class="cat-field-note">Sisa biaya sewa setelah pembayaran sebelumnya.</span></label>
                                <label class="cat-field">Pelunasan denda (Rp)<input class="cat-input" type="number" name="return_late_fee_amount" :value="returnFeeDue" @input="manual = true; returnForm.feeAmount = $event.target.value" min="0" max="2000000000" step="1" inputmode="numeric" :disabled="operationSewa.status === 'cancelled'" required><span class="cat-field-note">Terisi otomatis; dapat disesuaikan admin.</span></label>
                            </div>
                            <div class="stage-payment-summary" style="margin-top:16px"><div><span>Total pelunasan saat ini</span><strong x-text="money(returnRemaining)"></strong></div><div><span>Total tagihan akhir</span><strong x-text="money(operationSewa.paid_amount + returnRemaining)"></strong></div></div>
                            <input type="hidden" name="payment_option" :value="returnRemaining > 0 ? 'full' : 'none'">
                            <input type="hidden" name="payment_key" :value="operationSewa.payment_key">
                            <div class="cat-form-grid">
                                <label class="cat-field cat-full" x-show="returnRemaining > 0">Metode penerimaan<select class="cat-input" name="payment_method" x-model="method" :required="returnRemaining > 0" :disabled="returnRemaining === 0 || operationSewa.status === 'cancelled'"><option value="">Pilih metode</option><option value="cash">Cash / tunai</option><option value="qris">QRIS</option><option value="transfer">Transfer bank</option></select></label>
                                <label class="cat-field cat-full">Catatan pembayaran / penyesuaian<input class="cat-input" name="payment_notes" x-model="notes" maxlength="1000" placeholder="Contoh: keringanan denda" :disabled="operationSewa.status === 'cancelled'"></label>
                            </div>
                            <p class="cat-field-note" style="margin-top:12px">Perubahan nominal menjadi tagihan akhir. Poin hanya dari biaya sewa. Pastikan total pelunasan sudah diterima sebelum menyimpan.</p>
                            </div>
                        </section>
                    </div>
                    <p class="rq-inline-note">Unit rusak dan menunggu pemeriksaan belum tersedia untuk disewa. Sewa selesai setelah kondisi barang dan pelunasan tersimpan.</p><label class="cat-toggle" style="margin-top:18px"><input type="checkbox" x-model="notifyWhatsapp">Buka draft WhatsApp saat diproses</label>
                </div>
                <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openModal = false">Batal</button><button class="ov-button ov-button-primary" :disabled="submitting"><span class="material-symbols-outlined">check</span><span x-text="returnRemaining > 0 ? 'Lunasi & kembalikan' : 'Simpan pengembalian'"></span></button></footer>
            </form>
        </section>
    </div>
</template>
