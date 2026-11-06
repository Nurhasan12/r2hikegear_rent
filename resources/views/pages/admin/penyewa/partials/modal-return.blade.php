<template x-if="operationSewa">
    <div class="cat-modal" x-show="openModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="rental-return-title">
        <div class="cat-modal-backdrop" @click="openModal = false"></div>
        <section class="cat-modal-panel">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">AKHIR PERJALANAN, AWAL CERITA BARU</p><h2 id="rental-return-title">Pengembalian peralatan</h2><p x-text="operationSewa.kode_sewa + ' · ' + operationSewa.nama_penyewa"></p></div><button type="button" class="cat-close" @click="openModal = false" aria-label="Tutup form pengembalian"><span class="material-symbols-outlined">close</span></button></header>
            <form :action="operationSewa.return_url" method="POST" @submit="submitRental($event,'return')" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
                @csrf
                <div class="cat-modal-scroll">
                    <div class="cat-form-grid"><label class="cat-field">Tanggal kembali aktual<input class="cat-input" type="date" name="tgl_dikembalikan" x-model="returnForm.date" :min="operationSewa.tgl_diambil_raw" max="{{ today()->toDateString() }}" required></label><label class="cat-field">Jam kembali aktual<input class="cat-input" type="time" name="jam_dikembalikan" x-model="returnForm.time" required></label><label class="cat-field cat-full">Penanganan alat yang baik<select class="cat-input" name="mode_cuci" x-model="returnForm.mode" required><option value="auto">Masuk proses cuci · siap otomatis H+1</option><option value="direct_ready">Langsung siap disewa · sudah bersih</option></select></label></div>
                    <section class="rn-late-fee" x-show="operationSewa.status !== 'cancelled'" aria-live="polite">
                        <div class="rn-late-fee-head"><span class="material-symbols-outlined">schedule</span><strong>Denda keterlambatan</strong><span class="ov-tag" x-text="returnLateFee.hours ? returnLateFee.hours + ' jam penuh' : 'Belum kena denda'"></span></div>
                        <p class="ov-caption" x-text="'Jadwal kembali: ' + operationSewa.tgl_kembali + ' · ' + operationSewa.jam_kembali + ' WIB'"></p>
                        <p class="ov-caption">Denda mulai setelah terlambat 1 jam. Dihitung per jam penuh dari jadwal kembali; sisa menit belum dikenakan denda.</p>
                        <label class="cat-field" style="margin-top:14px">Denda pengembalian (otomatis)<input class="cat-input" type="text" :value="money(returnLateFee.amount)" readonly tabindex="-1"></label>
                        <p class="ov-caption" x-text="money(operationSewa.total_harga - operationSewa.late_fee) + ' ÷ 24 × ' + returnLateFee.hours + ' jam'"></p>
                        <p class="ov-caption" x-text="'Total tagihan setelah pengembalian: ' + money(operationSewa.total_harga - operationSewa.late_fee + returnLateFee.amount)"></p>
                    </section>
                    <h3 class="rq-detail-section">Periksa kondisi setiap peralatan</h3><p class="cat-field-note">Catat unit rusak dan unit yang masih perlu pemeriksaan. Sisa unit dianggap sudah diperiksa dan baik.</p>
                    <template x-for="product in returnItems" :key="product.id"><fieldset class="rn-return-product"><legend x-text="product.nama + ' · ' + product.qty + ' unit'"></legend><div class="cat-form-grid"><label class="cat-field">Unit rusak<input class="cat-input" type="number" min="0" :max="Math.max(0, product.qty - Number(product.inspection || 0))" step="1" x-model.number="product.damaged" :name="'conditions[' + product.id + '][damaged_qty]'" required></label><label class="cat-field">Menunggu pemeriksaan<input class="cat-input" type="number" min="0" :max="Math.max(0, product.qty - Number(product.damaged || 0))" step="1" x-model.number="product.inspection" :name="'conditions[' + product.id + '][inspection_qty]'" required></label><label class="cat-field cat-full">Catatan kondisi<input class="cat-input" type="text" maxlength="1000" x-model="product.notes" :name="'conditions[' + product.id + '][notes]'"></label></div><p class="rn-return-good" x-text="Math.max(0, product.qty - Number(product.damaged || 0) - Number(product.inspection || 0)) + ' unit baik · ' + (returnForm.mode === 'auto' ? 'masuk proses cuci' : 'langsung siap disewa')"></p></fieldset></template>
                    <div x-show="operationSewa.status !== 'cancelled'">
                        @include('pages.admin.partials.stage-payment', [
                            'requiredSettlement' => true,
                            'remainingExpression' => 'this.returnRemaining',
                            'paidExpression' => 'operationSewa.paid_amount',
                            'keyExpression' => 'operationSewa.payment_key',
                        ])
                    </div>
                    <p class="rq-inline-note">Unit rusak dan menunggu pemeriksaan belum tersedia untuk disewa. Sewa selesai setelah kondisi barang dan pelunasan tersimpan.</p><label class="cat-toggle" style="margin-top:18px"><input type="checkbox" x-model="notifyWhatsapp">Buka draft WhatsApp saat diproses</label>
                </div>
                <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openModal = false">Batal</button><button class="ov-button ov-button-primary" :disabled="submitting"><span class="material-symbols-outlined">check</span><span x-text="returnRemaining > 0 ? 'Lunasi & kembalikan' : 'Simpan pengembalian'"></span></button></footer>
            </form>
        </section>
    </div>
</template>
