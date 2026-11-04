<template x-if="detailSewa">
    <div class="cat-modal" x-show="openDetailModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="request-detail-title">
        <div class="cat-modal-backdrop" @click="openDetailModal = false"></div>
        <section class="cat-modal-panel">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">TINJAU PENGAJUAN</p><h2 id="request-detail-title">Detail permintaan sewa</h2><p x-text="detailSewa.kode_sewa"></p></div><button type="button" class="cat-close" @click="openDetailModal = false" aria-label="Tutup detail pengajuan"><span class="material-symbols-outlined">close</span></button></header>
            <div class="cat-modal-scroll">
                <div class="rq-detail-summary"><div class="rq-person"><span class="rq-avatar" x-text="initials(detailSewa.nama_penyewa)"></span><div><h3 class="rq-name" style="font-size:13px;max-width:none" x-text="detailSewa.nama_penyewa"></h3><p class="rq-code" x-text="detailSewa.is_member ? 'Pelanggan member' : 'Pelanggan umum'"></p></div></div><span class="cat-badge cat-badge-care"><span class="material-symbols-outlined">pending_actions</span>Menunggu konfirmasi</span></div>
                <div class="rq-detail-grid">
                    <div><p class="rq-detail-label">WhatsApp</p><a class="rq-detail-value" :href="'https://wa.me/' + detailSewa.phone" target="_blank" rel="noopener noreferrer" x-text="'+' + detailSewa.phone"></a></div>
                    <div><p class="rq-detail-label">Instagram</p><p class="rq-detail-value" x-text="detailSewa.instagram || 'Tidak dicantumkan'"></p></div>
                    <div><p class="rq-detail-label">Cabang pengambilan</p><p class="rq-detail-value" x-text="detailSewa.cabang"></p></div>
                    <div><p class="rq-detail-label">Dokumen jaminan</p><p class="rq-detail-value" x-text="detailSewa.jaminan"></p></div>
                    <div><p class="rq-detail-label">Mulai sewa</p><p class="rq-detail-value" x-text="detailSewa.tgl_sewa + ' · ' + detailSewa.jam_sewa + ' WIB'"></p></div>
                    <div><p class="rq-detail-label">Jadwal kembali</p><p class="rq-detail-value" x-text="detailSewa.tgl_kembali + ' · ' + detailSewa.jam_kembali + ' WIB'"></p></div>
                </div>
                <h3 class="rq-detail-section">Alamat pelanggan</h3><p class="rq-detail-address" x-text="detailSewa.alamat"></p>
                <div class="ov-row" style="margin-top:22px"><h3 class="rq-detail-section" style="margin:0">Peralatan yang diajukan</h3><span class="ov-caption" x-text="detailSewa.units + ' unit · ' + detailSewa.durasi_sewa + ' hari'"></span></div>
                <template x-for="product in detailSewa.products" :key="product.id"><article class="rq-detail-item"><div class="cat-thumb"><img :src="product.image" :alt="product.nama" loading="lazy" x-on:error="$el.style.display = 'none'"></div><div class="rq-detail-item-body"><p class="rq-name" style="max-width:none" x-text="product.nama"></p><p class="ov-caption" x-text="product.qty + ' × ' + money(product.harga_unit) + ' / hari × ' + detailSewa.durasi_sewa + ' hari'"></p><p class="ov-caption" x-show="product.discount_bps > 0" x-text="'Diskon produk ' + product.discount_bps / 100 + '%'"></p></div><strong class="rq-value" x-text="money(product.qty * product.harga_unit * detailSewa.durasi_sewa)"></strong></article></template>
                <div class="rq-inline-note" x-show="detailSewa.requested_voucher || detailSewa.voucher_discount || detailSewa.point_discount"><p x-show="detailSewa.requested_voucher" x-text="'Voucher diajukan: ' + detailSewa.requested_voucher"></p><p x-show="detailSewa.voucher_discount" x-text="'Potongan voucher: ' + money(detailSewa.voucher_discount)"></p><p x-show="detailSewa.point_discount" x-text="'Potongan poin: ' + money(detailSewa.point_discount)"></p></div>
                <div class="rq-detail-total"><span>Nilai pengajuan</span><strong x-text="money(detailSewa.total_harga)"></strong></div><p class="cat-field-note" style="margin-top:12px">Harga, promo, dan ketersediaan diperiksa kembali oleh sistem saat konfirmasi.</p>
                <div class="ov-row" style="margin-top:20px;gap:12px;flex-wrap:wrap"><label class="cat-toggle"><input type="checkbox" x-model="notifyWhatsapp">Buka draft WhatsApp saat diproses</label><a class="ov-link" :href="detailSewa.detail_url">Rincian transaksi<span class="material-symbols-outlined">arrow_outward</span></a></div>
            </div>
            <footer class="cat-modal-foot rq-detail-foot"><div><a class="ov-button" :href="'https://wa.me/' + detailSewa.phone" target="_blank" rel="noopener noreferrer"><span class="material-symbols-outlined">chat</span>WhatsApp</a><button type="button" class="ov-button" @click="showEdit(detailSewa)"><span class="material-symbols-outlined">edit</span>Edit</button></div><div><form :action="detailSewa.reject_url" method="POST" @submit="submitDecision($event, 'reject')">@csrf<button class="ov-button rq-reject" :disabled="submitting">Tolak</button></form><form :action="detailSewa.confirm_url" method="POST" @submit="submitDecision($event, 'confirm')">@csrf<button class="ov-button ov-button-primary" :disabled="submitting"><span class="material-symbols-outlined">check_circle</span>Terima sewa</button></form></div></footer>
        </section>
    </div>
</template>

<template x-if="editSewa">
    <div class="cat-modal" x-show="openEditModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="request-edit-title">
        <div class="cat-modal-backdrop" @click="openEditModal = false"></div>
        <section class="cat-modal-panel">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">KELOLA PENGAJUAN</p><h2 id="request-edit-title">Edit permintaan sewa</h2><p x-text="editSewa.kode_sewa"></p></div><button type="button" class="cat-close" @click="openEditModal = false" aria-label="Tutup form edit"><span class="material-symbols-outlined">close</span></button></header>
            <form :action="editSewa.edit_url" method="POST" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
                @csrf
                @method('PUT')
                <div class="cat-modal-scroll">
                    <fieldset class="cat-form-section"><legend><span class="cat-section-num">01</span>Informasi pelanggan</legend><div class="cat-form-grid">
                        <label class="cat-field cat-full">Nama pelanggan<input class="cat-input" type="text" name="nama_penyewa" x-model="editSewa.nama_penyewa" required maxlength="255"></label>
                        <label class="cat-field">Nomor WhatsApp (tanpa +62 / 0)<input class="cat-input" type="tel" name="no_wa" x-model="editSewa.no_wa" required maxlength="20"><span class="cat-field-note">Contoh: 81234567890. Kode negara +62 ditambahkan saat menghubungi pelanggan.</span></label>
                        <label class="cat-field">Instagram<input class="cat-input" type="text" name="instagram" x-model="editSewa.instagram" maxlength="255" placeholder="Nama akun (opsional)"></label>
                        <label class="cat-field cat-full">Alamat<textarea class="cat-input" name="alamat" x-model="editSewa.alamat" rows="2" required></textarea></label>
                        <label class="cat-field">Dokumen jaminan<select class="cat-input" name="jaminan" x-model="editSewa.jaminan" required><option value="KTP">KTP</option><option value="SIM">SIM</option><option value="Kartu Mahasiswa">Kartu Mahasiswa</option><option value="Kartu Pelajar">Kartu Pelajar</option></select></label>
                        <label class="cat-field">Cabang<select class="cat-input" name="cabang" x-model="editSewa.cabang" required><option value="Situbondo">Situbondo</option><option value="Bondowoso">Bondowoso</option></select></label>
                    </div></fieldset>
                    <fieldset class="cat-form-section"><legend><span class="cat-section-num">02</span>Jadwal & status sewa</legend><div class="cat-form-grid">
                        <label class="cat-field">Tanggal mulai<input class="cat-input" type="date" name="tgl_sewa" x-model="editSewa.tgl_sewa_raw" required></label>
                        <label class="cat-field">Tanggal kembali<input class="cat-input" type="date" name="tgl_kembali" x-model="editSewa.tgl_kembali_raw" :min="editSewa.tgl_sewa_raw" required></label>
                        <label class="cat-field">Jam mulai<input class="cat-input" type="time" name="jam_sewa" x-model="editSewa.jam_sewa"></label>
                        <label class="cat-field">Jam kembali<input class="cat-input" type="time" name="jam_kembali" x-model="editSewa.jam_kembali"></label>
                        <label class="cat-field cat-full">Status<select class="cat-input" name="status" x-model="editSewa.status" required><option value="pending">Menunggu konfirmasi</option><option value="booking">Booking</option><option value="active">Sedang disewa</option><option value="completed">Selesai</option><option value="cancelled">Dibatalkan</option></select></label>
                    </div>
                    <template x-if="['active','completed'].includes(editSewa.status)"><div class="cat-form-grid" style="margin-top:15px"><label class="cat-field">Tanggal ambil aktual<input type="date" class="cat-input" name="tgl_diambil" x-model="editSewa.tgl_diambil_raw" required></label><label class="cat-field">Jam ambil aktual<input type="time" class="cat-input" name="jam_diambil" x-model="editSewa.jam_diambil"></label><label class="cat-field cat-full">Nama pengambil<input type="text" class="cat-input" name="nama_pengambil" x-model="editSewa.nama_pengambil" required maxlength="255"></label></div></template>
                    <template x-if="editSewa.status === 'completed'"><div class="cat-form-grid" style="margin-top:15px"><label class="cat-field">Tanggal kembali aktual<input type="date" class="cat-input" name="tgl_dikembalikan" x-model="editSewa.tgl_dikembalikan_raw" required></label><label class="cat-field">Jam kembali aktual<input type="time" class="cat-input" name="jam_dikembalikan" x-model="editSewa.jam_dikembalikan"></label></div></template>
                    </fieldset>
                    <fieldset class="cat-form-section"><legend><span class="cat-section-num">03</span>Peralatan & jumlah unit</legend><div class="ov-row"><span class="cat-field">Peralatan</span><span class="cat-field" style="padding-right:40px">Jumlah</span></div>
                        <template x-for="(product,index) in editSewa.products" :key="index"><div class="rq-editor-row"><select class="cat-input" :name="'items[' + index + '][product_id]'" x-model="product.product_id" required :aria-label="'Peralatan ' + (index + 1)"><option value="">Pilih peralatan</option><template x-for="option in availableProducts" :key="option.id"><option :value="String(option.id)" :selected="String(option.id) === String(product.product_id)" x-text="option.nama + ' · ' + money(option.harga_sewa) + '/hari'"></option></template></select><input class="cat-input" type="number" :name="'items[' + index + '][qty]'" x-model="product.qty" min="1" max="10000" step="1" required :aria-label="'Jumlah peralatan ' + (index + 1)"><button type="button" class="cat-action cat-action-delete" @click="editSewa.products.splice(index,1)" :disabled="editSewa.products.length <= 1" :aria-label="'Hapus peralatan ' + (index + 1)"><span class="material-symbols-outlined">close</span></button></div></template>
                        <button type="button" class="ov-link" style="margin-top:14px" @click="editSewa.products.push({product_id:'',qty:1})"><span class="material-symbols-outlined">add_circle</span>Tambah peralatan</button><p class="cat-field-note" style="margin-top:12px">Harga pada pilihan alat adalah harga normal katalog. Harga transaksi dan ketersediaan dihitung oleh sistem saat disimpan.</p>
                    </fieldset>
                </div>
                <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openEditModal = false">Batal</button><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">check</span>Simpan perubahan</button></footer>
            </form>
        </section>
    </div>
</template>
