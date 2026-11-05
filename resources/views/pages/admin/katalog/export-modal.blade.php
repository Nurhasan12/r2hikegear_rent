<div class="cat-modal" x-show="openExportModal" x-cloak style="display:none" role="dialog" aria-modal="true" aria-labelledby="catalogue-export-title">
    <div class="cat-modal-backdrop" @click="openExportModal = false"></div>
    <section class="cat-modal-panel cat-modal-small">
        <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">LAPORAN KINERJA PERALATAN</p><h2 id="catalogue-export-title">Ekspor penyewaan produk</h2><p>Frekuensi sewa, jumlah unit, durasi, dan pendapatan per alat.</p></div><button class="cat-close" type="button" @click="openExportModal = false" aria-label="Tutup ekspor"><span class="material-symbols-outlined">close</span></button></header>
        <form action="{{ route('admin.katalog.export') }}" method="GET" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
            <div class="cat-modal-scroll"><div class="cat-form-grid">
                <label class="cat-field cat-full">Periode laporan<select class="cat-input" name="period" x-model="exportPeriod"><option value="month">Per bulan</option><option value="custom">Rentang tanggal</option></select></label>
                <label class="cat-field cat-full" x-show="exportPeriod === 'month'">Bulan<input class="cat-input" type="month" name="month" x-model="exportMonth" :required="exportPeriod === 'month'" :disabled="exportPeriod !== 'month'"></label>
                <label class="cat-field" x-show="exportPeriod === 'custom'" x-cloak>Dari tanggal<input class="cat-input" type="date" name="from" x-model="exportFrom" :required="exportPeriod === 'custom'" :disabled="exportPeriod !== 'custom'"></label>
                <label class="cat-field" x-show="exportPeriod === 'custom'" x-cloak>Sampai tanggal<input class="cat-input" type="date" name="to" x-model="exportTo" :min="exportFrom" :required="exportPeriod === 'custom'" :disabled="exportPeriod !== 'custom'"></label>
                <label class="cat-field cat-full">Kategori<select class="cat-input" name="katalog_id" x-model="exportCategory"><option value="">Semua kategori</option>@foreach($katalogs as $kat)<option value="{{ $kat->id }}">{{ $kat->nama }}</option>@endforeach</select></label>
                <label class="cat-field cat-full">Produk dalam laporan<select class="cat-input" name="rented_only"><option value="1">Hanya produk yang disewa pada periode ini</option><option value="0">Semua produk, termasuk yang belum disewa</option></select></label>
            </div><div style="margin-top:20px;padding:14px;background:#faf5ed;border:1px solid #eee1cd;border-radius:9px"><p class="cat-field-note" style="margin:0">Excel berisi produk, kategori, jumlah transaksi sewa, unit disewa, total durasi, unit-hari, dan pendapatan bersih. Urutan berdasarkan pendapatan tertinggi.</p><p class="cat-field-note">Contoh: 2 unit alat selama 3 hari = 1 kali sewa, 3 hari durasi, dan 6 unit-hari.</p><p class="cat-field-note">Hanya sewa aktif/selesai dengan tanggal mulai di periode pilihan. Rentang maksimal 367 hari.</p></div></div>
            <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openExportModal = false">Batal</button><button class="ov-button ov-button-primary"><span class="material-symbols-outlined">download</span>Unduh Excel</button></footer>
        </form>
    </section>
</div>
