<div class="cat-modal" x-show="showAddModal" x-cloak style="display:none" role="dialog" aria-modal="true" aria-labelledby="finance-transaction-title">
    <div class="cat-modal-backdrop" @click="showAddModal = false"></div>
    <section class="cat-modal-panel cat-modal-small">
        <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">CATAT SETIAP PERGERAKAN</p><h2 id="finance-transaction-title" x-text="editingTransaction ? 'Edit transaksi kas' : 'Transaksi keuangan'"></h2><p>Lengkapi pemasukan atau biaya operasional usaha.</p></div><button class="cat-close" type="button" @click="showAddModal = false" aria-label="Tutup form transaksi"><span class="material-symbols-outlined">close</span></button></header>
        <form :action="transactionAction" method="POST" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
            @csrf
            <template x-if="editingTransaction"><input type="hidden" name="_method" value="PUT"></template>
            <input type="hidden" name="transaction_id" :value="transactionId">
            <input type="hidden" name="affects_profit" :value="transactionForm.affects_profit ? '1' : '0'">
            <div class="cat-modal-scroll">
                @if($openForm)<div class="ov-flash ov-flash-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
                <input type="hidden" name="jenis" x-model="transactionForm.jenis">
                <div class="fn-type-selector" role="group" aria-label="Jenis transaksi"><button type="button" :class="{selected:transactionForm.jenis === 'pemasukan'}" :aria-pressed="transactionForm.jenis === 'pemasukan'" @click="transactionForm.jenis = 'pemasukan'"><span class="material-symbols-outlined">south_west</span>Pemasukan</button><button type="button" :class="{selected:transactionForm.jenis === 'pengeluaran'}" :aria-pressed="transactionForm.jenis === 'pengeluaran'" @click="transactionForm.jenis = 'pengeluaran'"><span class="material-symbols-outlined">north_east</span>Pengeluaran</button></div>
                <div class="cat-form-grid">
                    <label class="cat-field">Tanggal transaksi<input class="cat-input" type="date" name="tanggal" x-model="transactionForm.tanggal" required></label>
                    <label class="cat-field">Kategori<input class="cat-input" type="text" name="kategori" list="finance-category-options" x-model="transactionForm.kategori" maxlength="100" placeholder="Contoh: Operasional" required></label>
                    <datalist id="finance-category-options">@foreach($cashCategories->merge(['Operasional','Perbaikan Alat','Pembelian Alat','Tambahan Kas','Gaji / Honor','Lain-lain'])->unique() as $category)<option value="{{ $category }}"></option>@endforeach</datalist>
                    <label class="cat-field cat-full">Nominal (Rp)<input class="cat-input" type="number" name="nominal" x-model="transactionForm.nominal" max="9999999999999.99" min="0" step="0.01" inputmode="decimal" placeholder="0" required></label>
                    <label class="cat-field cat-full">Catatan (opsional)<textarea class="cat-input" name="keterangan" x-model="transactionForm.keterangan" maxlength="500" rows="3" placeholder="Jelaskan kebutuhan atau sumber transaksi…"></textarea></label>
                </div>
                <div class="fn-form-preview" :class="transactionForm.jenis === 'pemasukan' ? 'fn-preview-in' : 'fn-preview-out'"><span x-text="transactionForm.jenis === 'pemasukan' ? 'Kas masuk' : 'Kas keluar'"></span><strong x-text="money(transactionForm.nominal)"></strong></div>
                <div class="fn-profit-toggle"><label class="cat-toggle"><input type="checkbox" x-model="transactionForm.affects_profit">Masuk perhitungan laba</label><p class="cat-field-note">Nonaktifkan untuk setoran modal, pinjaman, penarikan dana, atau pergerakan uang yang bukan pendapatan/biaya usaha. Saldo rekening koran tetap berubah.</p></div>
                <p class="cat-field-note" style="margin-top:14px">Tanggal transaksi menentukan bulan pencatatan. Nilai sewa aktif/selesai sudah masuk dalam pendapatan penyewaan.</p>
            </div>
            <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="showAddModal = false">Batal</button><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">check</span><span x-text="editingTransaction ? 'Simpan perubahan' : 'Simpan transaksi'"></span></button></footer>
        </form>
    </section>
</div>
