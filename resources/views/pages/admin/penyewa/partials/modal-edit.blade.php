<template x-if="editSewa">
    <div class="cat-modal" x-show="openEditModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="rental-edit-title">
        <div class="cat-modal-backdrop" @click="openEditModal = false"></div>
        <section class="cat-modal-panel">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">KELOLA PENGAJUAN</p><h2 id="rental-edit-title">Edit data penyewaan</h2><p x-text="editSewa.kode_sewa"></p></div><button type="button" class="cat-close" @click="openEditModal = false" aria-label="Tutup form edit"><span class="material-symbols-outlined">close</span></button></header>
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
