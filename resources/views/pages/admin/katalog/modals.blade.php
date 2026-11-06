<div class="cat-modal" x-show="openKatalogModal" x-cloak style="display:none" role="dialog" aria-modal="true" aria-labelledby="category-modal-title" x-effect="if(openKatalogModal) $nextTick(() => $refs.categoryName.focus())">
    <div class="cat-modal-backdrop" @click="openKatalogModal = false; resetKatalogForm()"></div>
    <section class="cat-modal-panel cat-modal-small">
        <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">RAPIKAN KOLEKSI</p><h2 id="category-modal-title">Kelola kategori</h2><p>Kelompokkan alat agar lebih mudah ditemukan.</p></div><button type="button" class="cat-close" @click="openKatalogModal = false; resetKatalogForm()" aria-label="Tutup pengaturan kategori"><span class="material-symbols-outlined">close</span></button></header>
        <div class="cat-modal-scroll">
            <form :action="katalogActionUrl" method="POST" class="cat-category-form">
                @csrf
                <template x-if="isEditKatalog"><input type="hidden" name="_method" value="PUT"></template>
                <div class="cat-category-form-row"><label class="cat-field"><span x-text="isEditKatalog ? 'Ubah nama kategori' : 'Kategori baru'"></span><input type="text" name="nama" x-model="katalogForm.nama" x-ref="categoryName" class="cat-input" required maxlength="255" placeholder="Contoh: Tenda, Carrier, Aksesoris"></label><button class="ov-button ov-button-primary" style="padding:10px 13px" x-text="isEditKatalog ? 'Simpan' : 'Tambah'"></button></div>
                <button type="button" class="cat-reset" style="margin-top:10px" x-show="isEditKatalog" @click="resetKatalogForm(); $refs.categoryName.focus()">Batal mengubah kategori</button>
            </form>
            <p class="ov-eyebrow" style="font-size:9px">{{ $katalogs->count() }} KATEGORI PERALATAN</p>
            @forelse($katalogs as $kat)
                <div class="cat-category-entry"><div><strong style="font-weight:500">{{ $kat->nama }}</strong><p class="ov-caption">{{ $categoryCounts->get($kat->id, 0) }} produk</p></div><div class="cat-category-entry-actions"><button type="button" class="cat-action" @click="editKatalog(@js(['nama' => $kat->nama, 'edit_url' => route('admin.katalog.update', $kat)])); $refs.categoryName.focus()" aria-label="Edit kategori {{ $kat->nama }}"><span class="material-symbols-outlined">edit</span></button><form action="{{ route('admin.katalog.destroy', $kat) }}" method="POST" onsubmit="return confirm('Menghapus kategori ini akan menghapus semua produk di dalamnya secara permanen. Lanjutkan?')">@csrf @method('DELETE')<button class="cat-action cat-action-delete" aria-label="Hapus kategori {{ $kat->nama }}"><span class="material-symbols-outlined">delete</span></button></form></div></div>
            @empty<div class="ov-empty" style="margin-top:15px">Belum ada kategori. Tambahkan kategori pertama di atas.</div>@endforelse
        </div>
        <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openKatalogModal = false; resetKatalogForm()">Selesai</button></footer>
    </section>
</div>

<div class="cat-modal" x-show="openProductModal" x-cloak style="display:none" role="dialog" aria-modal="true" aria-labelledby="product-modal-title" x-effect="if(openProductModal) $nextTick(() => $refs.productName.focus())">
    <div class="cat-modal-backdrop" @click="openProductModal = false"></div>
    <section class="cat-modal-panel">
        <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">DETAIL KOLEKSI</p><h2 id="product-modal-title" x-text="isEditProduct ? 'Edit peralatan' : 'Tambah peralatan baru'"></h2><p>Lengkapi informasi, stok, dan penawaran untuk alat ini.</p></div><button type="button" class="cat-close" @click="openProductModal = false" aria-label="Tutup form peralatan"><span class="material-symbols-outlined">close</span></button></header>
        <form :action="productActionUrl" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;min-height:0;overflow:hidden" x-ref="productFormElement">
            @csrf
            <template x-if="isEditProduct"><input type="hidden" name="_method" value="PUT"></template>
            <div class="cat-modal-scroll">
                <fieldset class="cat-form-section"><legend><span class="cat-section-num">01</span>Informasi peralatan</legend><div class="cat-form-grid">
                    <label class="cat-field cat-full">Nama alat<input type="text" name="nama" x-model="productForm.nama" x-ref="productName" required maxlength="255" class="cat-input" placeholder="Contoh: Tenda Apex 4P Ultralight"></label>
                    <label class="cat-field cat-full">Deskripsi / spesifikasi<textarea name="deskripsi" x-model="productForm.deskripsi" rows="3" class="cat-input" placeholder="Kapasitas, bahan, ukuran, dan keunggulan alat…"></textarea></label>
                    <label class="cat-field">Kategori<select name="katalog_id" x-model="productForm.katalog_id" required class="cat-input"><option value="">Pilih kategori</option>@foreach($katalogs as $kat)<option value="{{ $kat->id }}">{{ $kat->nama }}</option>@endforeach</select></label>
                    <label class="cat-field">Harga normal / hari (Rp)<input type="number" name="harga_sewa" x-model="productForm.harga_sewa" required min="0" max="2000000000" step="1" class="cat-input" placeholder="45000"></label>
                </div></fieldset>

                <fieldset class="cat-form-section"><legend><span class="cat-section-num">02</span>Stok & kondisi alat</legend><div class="cat-form-grid">
                    <label class="cat-field">Total stok (unit)<input type="number" name="stock" x-model="productForm.stock" required min="0" max="1000000" step="1" class="cat-input"><span class="cat-field-note">Seluruh unit alat yang dimiliki.</span></label>
                    <label class="cat-field">Stok cuci manual<input type="number" name="stock_cuci" x-model="productForm.stock_cuci" min="0" step="1" class="cat-input"><span class="cat-field-note" x-show="productForm.washing_buffer_qty > 0" x-text="'+ ' + productForm.washing_buffer_qty + ' unit cuci dari pengembalian sewa'"></span></label>
                    <label class="cat-field">Dalam perbaikan<input type="number" name="stock_perbaikan" x-model="productForm.stock_perbaikan" min="0" step="1" class="cat-input"></label>
                    <label class="cat-field">Menunggu pemeriksaan<input type="number" name="stock_inspection" x-model="productForm.stock_inspection" min="0" step="1" class="cat-input"></label>
                </div><p class="cat-field-note" style="margin-top:12px">Unit dalam perawatan belum siap disewa. Perbarui jumlah setelah pemeriksaan atau perbaikan selesai.</p></fieldset>

                <fieldset class="cat-form-section"><legend><span class="cat-section-num">03</span>Diskon & jadwal promo</legend><div class="cat-form-promo"><div class="cat-form-grid">
                    <label class="cat-field">Diskon produk (%)<input type="number" name="discount_percent" x-model="productForm.discount_percent" min="0" max="100" step="0.01" class="cat-input"></label>
                    <label class="cat-toggle" style="align-self:center;padding-top:16px"><input type="checkbox" name="discount_active" value="1" x-model="productForm.discount_active">Aktifkan diskon</label>
                    <label class="cat-field">Mulai tanggal<input type="date" name="discount_starts_on" x-model="productForm.discount_starts_on" :required="!!productForm.discount_ends_on" class="cat-input"></label>
                    <label class="cat-field">Sampai tanggal<input type="date" name="discount_ends_on" x-model="productForm.discount_ends_on" :required="!!productForm.discount_starts_on" :min="productForm.discount_starts_on" class="cat-input"></label>
                </div><div class="cat-form-promo-preview">Harga saat promo berlaku: <strong x-text="money(Math.floor((Number(productForm.harga_sewa || 0) * (10000 - Math.round(Math.min(100, Math.max(0, Number(productForm.discount_percent || 0))) * 100)) + 5000) / 10000))"></strong> / hari</div><p class="cat-field-note">Kosongkan kedua tanggal untuk diskon tanpa batas waktu. Periode berlaku sampai akhir tanggal selesai (WIB), pada pemesanan/konfirmasi. Harga transaksi terkonfirmasi tetap tersimpan.</p></div></fieldset>

                <fieldset class="cat-form-section"><legend><span class="cat-section-num">04</span>Foto peralatan</legend><div class="cat-form-grid">
                    <label class="cat-field cat-full">Unggah foto baru<input type="file" name="image" accept="image/*" class="cat-input" x-ref="productImage"><span class="cat-field-note">JPG, PNG, atau format gambar lain · maksimal 2 MB.</span></label>
                    <label class="cat-field cat-full">Atau gunakan URL gambar<input type="text" name="image_url" x-model="productForm.image_url" placeholder="https://…" class="cat-input"></label>
                </div></fieldset>
            </div>
            <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openProductModal = false">Batal</button><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">check</span><span x-text="isEditProduct ? 'Simpan perubahan' : 'Tambahkan alat'"></span></button></footer>
        </form>
    </section>
</div>
