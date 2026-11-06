@include('pages.admin.dashboard-style')
@include('pages.admin.katalog.style')
@php
    $catalogueItems = $products->map(fn ($product) => [
        'id' => $product->id,
        'nama' => $product->nama,
        'deskripsi' => $product->deskripsi ?? '',
        'katalog_id' => (string) $product->katalog_id,
        'category' => $product->katalog?->nama ?? 'Tanpa kategori',
        'stock' => (int) $product->stock,
        'available' => (int) $product->stock_tersedia,
        'stock_cuci' => (int) $product->stock_cuci,
        'washing' => (int) $product->total_cuci_qty,
        'washing_buffer_qty' => (int) $product->washing_buffer_qty,
        'stock_perbaikan' => (int) $product->stock_perbaikan,
        'stock_inspection' => (int) $product->stock_inspection,
        'harga_sewa' => (int) $product->harga_sewa,
        'rental_price' => $product->rental_price,
        'discount_active' => (bool) $product->discount_active,
        'discount_bps' => (int) $product->discount_bps,
        'discount_percent' => $product->discount_percent,
        'discount_status' => $product->discount_status,
        'discount_starts_on' => $product->discount_starts_on?->format('Y-m-d') ?? '',
        'discount_ends_on' => $product->discount_ends_on?->format('Y-m-d') ?? '',
        'status' => $product->status,
        'image' => $product->image ?? '',
        'code' => 'R2H-PROD-'.$product->id,
        'edit_url' => route('admin.product.update', $product),
        'delete_url' => route('admin.product.destroy', $product),
    ])->values();
    $readyPercent = $kpiTotalStok > 0 ? min(100, round($kpiReady / $kpiTotalStok * 100)) : 0;
    $activePromos = $catalogueItems->where('discount_status', 'active')->count();
    $scheduledPromos = $catalogueItems->where('discount_status', 'scheduled')->count();
    $categoryCounts = $products->countBy('katalog_id');
@endphp
<div class="overview catalogue" x-data="{
    items: @js($catalogueItems),
    openExportModal: false, exportPeriod: 'month', exportMonth: '{{ now()->format('Y-m') }}',
    exportFrom: '{{ today()->startOfMonth()->toDateString() }}', exportTo: '{{ today()->toDateString() }}', exportCategory: '',
    openKatalogModal: false,
    openProductModal: false,
    isEditKatalog: false,
    isEditProduct: false,
    katalogActionUrl: '{{ route('admin.katalog.store') }}',
    productActionUrl: '{{ route('admin.product.store') }}',
    filterKatalog: 'All',
    filterStatus: 'all',
    filterDiscount: 'all',
    searchQuery: '',
    sortBy: 'newest',
    viewMode: 'list',
    stockFrom: '{{ $startDate }}',
    stockTo: '{{ $endDate }}',
    katalogForm: { nama: '' },
    productForm: {
        nama: '', deskripsi: '', katalog_id: '', stock: 0, stock_cuci: 0,
        stock_perbaikan: 0, washing_buffer_qty: 0, stock_inspection: 0,
        harga_sewa: 0, discount_percent: 0, discount_active: false,
        discount_starts_on: '', discount_ends_on: '', status: 'Tersedia', image_url: ''
    },
    get filteredProducts() {
        const search = this.searchQuery.trim().toLocaleLowerCase('id-ID');
        return this.items.filter(prod => {
            const category = this.filterKatalog === 'All' || prod.katalog_id === this.filterKatalog;
            const text = [prod.nama, prod.category, prod.code, prod.status].join(' ').toLocaleLowerCase('id-ID').includes(search);
            const status = this.filterStatus === 'all'
                || (this.filterStatus === 'ready' && prod.available > 0)
                || (this.filterStatus === 'unavailable' && prod.available === 0)
                || (this.filterStatus === 'washing' && prod.washing > 0)
                || (this.filterStatus === 'repair' && prod.stock_perbaikan > 0)
                || (this.filterStatus === 'inspection' && prod.stock_inspection > 0);
            return category && text && status && (this.filterDiscount === 'all' || prod.discount_status === this.filterDiscount);
        }).sort((a, b) => {
            if (this.sortBy === 'name') return a.nama.localeCompare(b.nama, 'id');
            if (this.sortBy === 'price-low') return a.rental_price - b.rental_price || b.id - a.id;
            if (this.sortBy === 'price-high') return b.rental_price - a.rental_price || b.id - a.id;
            if (this.sortBy === 'stock') return b.available - a.available || b.id - a.id;
            return b.id - a.id;
        });
    },
    get hasFilters() { return this.searchQuery || this.filterKatalog !== 'All' || this.filterStatus !== 'all' || this.filterDiscount !== 'all'; },
    resetFilters() { this.searchQuery = ''; this.filterKatalog = 'All'; this.filterStatus = 'all'; this.filterDiscount = 'all'; },
    money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); },
    dateLabel(value) { return value ? new Intl.DateTimeFormat('id-ID', {day:'numeric',month:'short',timeZone:'Asia/Jakarta'}).format(new Date(value + 'T00:00:00+07:00')) : ''; },
    editKatalog(kat) { this.isEditKatalog = true; this.katalogForm.nama = kat.nama; this.katalogActionUrl = kat.edit_url; },
    resetKatalogForm() { this.isEditKatalog = false; this.katalogForm.nama = ''; this.katalogActionUrl = '{{ route('admin.katalog.store') }}'; },
    editProduct(prod) {
        if (this.$refs.productImage) this.$refs.productImage.value = '';
        this.isEditProduct = true;
        this.productForm = {
            nama: prod.nama, deskripsi: prod.deskripsi, katalog_id: prod.katalog_id,
            stock: prod.stock, stock_cuci: prod.stock_cuci, stock_perbaikan: prod.stock_perbaikan,
            washing_buffer_qty: prod.washing_buffer_qty, stock_inspection: prod.stock_inspection,
            harga_sewa: prod.harga_sewa, discount_percent: prod.discount_bps / 100,
            discount_active: prod.discount_active, discount_starts_on: prod.discount_starts_on,
            discount_ends_on: prod.discount_ends_on, status: prod.status, image_url: prod.image
        };
        this.productActionUrl = prod.edit_url;
        this.openProductModal = true;
    },
    addProduct() {
        if (this.$refs.productImage) this.$refs.productImage.value = '';
        this.isEditProduct = false;
        this.productForm = {
            nama: '', deskripsi: '', katalog_id: this.filterKatalog === 'All' ? '' : this.filterKatalog,
            stock: 0, stock_cuci: 0, stock_perbaikan: 0, washing_buffer_qty: 0, stock_inspection: 0,
            harga_sewa: 0, discount_percent: 0, discount_active: false, discount_starts_on: '',
            discount_ends_on: '', status: 'Tersedia', image_url: ''
        };
        this.productActionUrl = '{{ route('admin.product.store') }}';
        this.openProductModal = true;
    }
}" @keydown.escape.window="openProductModal = false; openKatalogModal = false; openExportModal = false">
    <header class="ov-topbar">
        <nav class="ov-breadcrumb" aria-label="Breadcrumb"><button type="button" @click="sidebarOpen = !sidebarOpen" class="inline-flex mr-1 p-1.5 rounded-lg hover:bg-surface-container-low" aria-label="Buka atau tutup sidebar" aria-controls="admin-sidebar" :aria-expanded="sidebarOpen"><span class="material-symbols-outlined">menu</span></button><span>Admin</span><span class="material-symbols-outlined" style="font-size:14px">chevron_right</span><strong>Katalog Produk</strong></nav>
        <div class="ov-topdate"><span class="material-symbols-outlined" style="font-size:16px">calendar_today</span>{{ now()->translatedFormat('l, d F Y') }}</div>
    </header>
    <div class="ov-content">
        <div class="ov-heading"><div><p class="ov-eyebrow">R2HIKEGEAR • INVENTORY MANAGEMENT</p><h1>Peralatan siap. Petualangan dimulai.</h1><p class="ov-subtitle">Kelola koleksi alat, ketersediaan stok, dan promo dalam satu tempat.</p></div><div class="ov-actions"><button type="button" class="ov-button" @click="exportCategory = filterKatalog === 'All' ? '' : filterKatalog; openExportModal = true"><span class="material-symbols-outlined">download</span>Ekspor Excel</button><button type="button" class="ov-button" @click="resetKatalogForm(); openKatalogModal = true"><span class="material-symbols-outlined">folder_open</span>Kelola kategori</button><button type="button" class="ov-button ov-button-primary" @click="addProduct()"><span class="material-symbols-outlined">add</span>Tambah alat</button></div></div>

        @if(session('success'))<div class="ov-flash" role="status">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="ov-flash ov-flash-error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

        <section class="ov-metrics cat-metrics cat-inventory-metrics" aria-label="Ringkasan inventaris">
            @foreach([
                ['Koleksi peralatan', $products->count(), 'produk', 'inventory_2', $kpiTotalStok.' unit dalam '.$katalogs->count().' kategori'],
                ['Siap disewa', $kpiReady, 'unit', 'check_circle', 'Stok tersedia sepanjang periode pilihan'],
                ['Dialokasikan', $kpiDisewa, 'unit', 'hiking', 'Reservasi & barang keluar dalam periode'],
                ['Dalam perawatan', $kpiCuci + $kpiPerbaikan + $kpiInspection, 'unit', 'handyman', 'Cuci, perbaikan & pemeriksaan'],
            ] as [$label, $value, $unit, $icon, $caption])
                <article class="ov-card ov-metric"><div class="ov-metric-top"><span>{{ $label }}</span><span class="ov-icon"><span class="material-symbols-outlined">{{ $icon }}</span></span></div><p class="ov-metric-value">{{ number_format($value, 0, ',', '.') }}<span class="cat-metric-unit">{{ $unit }}</span></p><p class="ov-metric-foot">{{ $caption }}</p></article>
            @endforeach
        </section>

        <div class="cat-summary-grid">
            <section class="ov-card"><div class="cat-stock-head"><div><h2>Kesiapan inventaris</h2><p class="ov-caption">{{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p></div><strong class="cat-ready-value">{{ $readyPercent }}<span style="font-size:12px;font-weight:400">%</span></strong></div><div class="cat-stock-track" role="img" aria-label="{{ $readyPercent }} persen stok siap disewa"><span style="width:{{ $readyPercent }}%"></span></div><div class="cat-stock-legend"><span><i class="ov-dot" style="background:#84633d"></i>Siap<strong>{{ $kpiReady }}/{{ $kpiTotalStok }}</strong></span><span><i class="ov-dot" style="background:#cfb48e"></i>Cuci<strong>{{ $kpiCuci }}</strong></span><span><i class="ov-dot" style="background:#b3967d"></i>Perbaikan<strong>{{ $kpiPerbaikan }}</strong></span><span><i class="ov-dot" style="background:#d9cdbb"></i>Pemeriksaan<strong>{{ $kpiInspection }}</strong></span></div></section>
            <section class="ov-card cat-promo"><div><p class="ov-eyebrow" style="margin:0">HARGA SPESIAL, LEBIH BANYAK CERITA</p><h2>{{ $activePromos }} produk diskon aktif</h2><p class="ov-caption">{{ $scheduledPromos }} promo terjadwal · mengikuti periode WIB</p><button type="button" class="ov-link" @click="resetFilters(); filterDiscount = 'active'; $refs.productList.scrollIntoView({behavior: 'smooth', block: 'start'})">Lihat produk diskon<span class="material-symbols-outlined">arrow_forward</span></button></div><span class="cat-promo-icon" aria-hidden="true"><span class="material-symbols-outlined">local_offer</span></span></section>
        </div>

        <section class="ov-card cat-products" x-ref="productList">
            <div class="cat-products-header"><div><h2>Koleksi peralatan</h2><p class="ov-caption">Semua kebutuhan untuk petualangan berikutnya</p></div><div class="cat-view-toggle" role="group" aria-label="Tampilan daftar produk"><button type="button" @click="viewMode = 'list'" :class="{active: viewMode === 'list'}" :aria-pressed="viewMode === 'list'" aria-label="Tampilan daftar"><span class="material-symbols-outlined">view_list</span></button><button type="button" @click="viewMode = 'grid'" :class="{active: viewMode === 'grid'}" :aria-pressed="viewMode === 'grid'" aria-label="Tampilan kartu"><span class="material-symbols-outlined">grid_view</span></button></div></div>
            <div class="cat-tabs" role="group" aria-label="Filter kategori"><button type="button" class="cat-tab" :class="{active: filterKatalog === 'All'}" :aria-pressed="filterKatalog === 'All'" @click="filterKatalog = 'All'">Semua alat<span>{{ $products->count() }}</span></button>@foreach($katalogs as $kat)<button type="button" class="cat-tab" :class="{active: filterKatalog === '{{ $kat->id }}'}" :aria-pressed="filterKatalog === '{{ $kat->id }}'" @click="filterKatalog = '{{ $kat->id }}'">{{ $kat->nama }}<span>{{ $categoryCounts->get($kat->id, 0) }}</span></button>@endforeach</div>
            <div class="cat-toolbar">
                <label class="cat-search"><span class="material-symbols-outlined">search</span><input type="search" x-model.debounce.200ms="searchQuery" placeholder="Cari nama, kategori, atau kode alat…" aria-label="Cari peralatan"></label>
                <div class="cat-toolbar-controls"><select class="cat-select" x-model="filterStatus" aria-label="Filter kondisi stok"><option value="all">Semua kondisi stok</option><option value="ready">Siap disewa</option><option value="unavailable">Tidak tersedia</option><option value="washing">Dalam pencucian</option><option value="repair">Dalam perbaikan</option><option value="inspection">Dalam pemeriksaan</option></select><select class="cat-select" x-model="filterDiscount" aria-label="Filter diskon"><option value="all">Semua promo</option><option value="active">Diskon aktif</option><option value="scheduled">Diskon terjadwal</option><option value="expired">Diskon berakhir</option></select><select class="cat-select" x-model="sortBy" aria-label="Urutkan produk"><option value="newest">Terbaru</option><option value="name">Nama A–Z</option><option value="price-low">Harga terendah</option><option value="price-high">Harga tertinggi</option><option value="stock">Stok terbanyak</option></select></div>
                <form x-navigate-get class="cat-date-form" action="{{ route('admin.katalog') }}" method="GET"><span class="ov-caption" style="margin:0">Cek ketersediaan:</span><div class="cat-date-field"><span class="material-symbols-outlined">date_range</span><input type="date" name="start_date" x-model="stockFrom" required aria-label="Tanggal mulai sewa"><span>—</span><input type="date" name="end_date" x-model="stockTo" :min="stockFrom" required aria-label="Tanggal selesai sewa"></div><button class="ov-button" style="padding:7px 11px">Terapkan</button></form>
            </div>

            <div class="cat-desktop-list cat-table-wrap" x-show="viewMode === 'list'">
                <table x-admin-pagination class="cat-table"><thead><tr><th>Peralatan</th><th>Kategori</th><th>Ketersediaan</th><th>Kondisi alat</th><th>Harga sewa</th><th style="text-align:right">Aksi</th></tr></thead><tbody>
                    <template x-for="prod in filteredProducts" :key="prod.id"><tr><td><div class="cat-product-cell"><div class="cat-thumb"><img :src="prod.image" :alt="prod.nama" loading="lazy" x-on:error="$el.style.display = 'none'"></div><div><p class="cat-product-name" x-text="prod.nama"></p><p class="cat-product-code" x-text="prod.code"></p></div></div></td><td><span class="cat-category" x-text="prod.category"></span></td><td><p class="cat-stock-value"><span x-text="prod.available"></span><small x-text="' / ' + prod.stock + ' unit'"></small></p><div class="cat-mini-track"><span :style="{width: (prod.stock > 0 ? Math.min(100, prod.available / prod.stock * 100) : 0) + '%'}"></span></div><p class="cat-stock-note">Siap pada periode pilihan</p></td><td>@include('pages.admin.katalog.product-status')</td><td>@include('pages.admin.katalog.product-price')</td><td>@include('pages.admin.katalog.product-actions')</td></tr></template>
                </tbody></table>
            </div>

            <div class="cat-mobile-list" x-show="viewMode === 'list'">
                <template x-for="prod in filteredProducts" :key="prod.id"><article class="cat-mobile-row"><div class="cat-mobile-top"><div class="cat-thumb"><img :src="prod.image" :alt="prod.nama" loading="lazy" x-on:error="$el.style.display = 'none'"></div><div class="cat-mobile-main"><div class="ov-row"><span class="cat-category" x-text="prod.category"></span><span class="cat-product-code" x-text="'#' + prod.id"></span></div><h3 class="cat-product-name" style="margin-top:7px" x-text="prod.nama"></h3><p class="cat-product-code"><strong x-text="prod.available" style="color:#8d754f"></strong><span x-text="' / ' + prod.stock + ' unit siap disewa'"></span></p></div></div>@include('pages.admin.katalog.product-status')<div class="cat-mobile-bottom">@include('pages.admin.katalog.product-price')@include('pages.admin.katalog.product-actions')</div></article></template>
            </div>

            <div class="cat-grid" x-show="viewMode === 'grid' && filteredProducts.length" x-cloak>
                <template x-for="prod in filteredProducts" :key="prod.id"><article class="cat-grid-card"><div class="cat-grid-image"><img :src="prod.image" :alt="prod.nama" loading="lazy" x-on:error="$el.style.display = 'none'"><template x-if="prod.discount_status === 'active'"><span class="cat-badge cat-badge-promo"><span class="material-symbols-outlined">sell</span><span x-text="'Diskon ' + prod.discount_percent + '%'"></span></span></template></div><div class="cat-grid-body"><div class="ov-row"><span class="cat-category" x-text="prod.category"></span><span class="cat-product-code" x-text="'#' + prod.id"></span></div><h3 class="cat-product-name" x-text="prod.nama"></h3>@include('pages.admin.katalog.product-status')<div class="cat-grid-stock"><span x-text="prod.available + ' / ' + prod.stock + ' unit siap'"></span><div class="cat-mini-track"><span :style="{width: (prod.stock > 0 ? Math.min(100, prod.available / prod.stock * 100) : 0) + '%'}"></span></div></div><div class="cat-grid-bottom">@include('pages.admin.katalog.product-price')@include('pages.admin.katalog.product-actions')</div></div></article></template>
            </div>

            <div class="cat-empty" x-show="!filteredProducts.length" x-cloak><span class="material-symbols-outlined">inventory_2</span><h3 x-text="items.length ? 'Belum menemukan alat yang dicari.' : 'Koleksi petualanganmu dimulai di sini.'"></h3><p x-text="items.length ? 'Coba kata kunci lain atau ubah filter yang dipilih.' : 'Tambahkan alat pertama untuk mulai mengelola inventaris.'"></p><button type="button" class="ov-button" x-show="items.length" @click="resetFilters()">Reset filter</button><button type="button" class="ov-button ov-button-primary" x-show="!items.length" @click="addProduct()">Tambah alat pertama</button></div>
            <div class="cat-results"><span aria-live="polite">Total sesuai filter <strong x-text="filteredProducts.length"></strong> dari <strong>{{ $products->count() }}</strong> produk</span><button type="button" class="cat-reset" @click="resetFilters()" x-show="hasFilters" x-cloak><span class="material-symbols-outlined">restart_alt</span>Reset filter</button><span x-show="!hasFilters">{{ $katalogs->count() }} kategori peralatan</span></div>
        </section>
        <p class="ov-footer-note"><span class="material-symbols-outlined">info</span>Stok mengikuti periode sewa pilihan. Harga promo mengikuti jadwal diskon pada tanggal pemesanan/konfirmasi.</p>
        <noscript><div class="ov-flash ov-flash-error" style="margin-top:16px">Aktifkan JavaScript untuk mencari, menampilkan, dan mengelola peralatan.</div></noscript>
    </div>
    @include('pages.admin.katalog.modals')
    @include('pages.admin.katalog.export-modal')
</div>
