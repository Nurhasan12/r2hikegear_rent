<div x-data="{
    openKatalogModal: false,
    openProductModal: false,
    isEditKatalog: false,
    isEditProduct: false,
    katalogActionUrl: '{{ route('admin.katalog.store') }}',
    productActionUrl: '{{ route('admin.product.store') }}',
    filterKatalog: 'All',
    searchQuery: '',
    katalogForm: { nama: '' },
    productForm: {
        nama: '',
        deskripsi: '',
        katalog_id: '',
        stock: 0,
        harga_sewa: 0,
        status: 'Tersedia',
        image_url: ''
    },
    editKatalog(kat) {
        this.isEditKatalog = true;
        this.katalogForm.nama = kat.nama;
        this.katalogActionUrl = '/admin/katalog/' + kat.id;
    },
    resetKatalogForm() {
        this.isEditKatalog = false;
        this.katalogForm.nama = '';
        this.katalogActionUrl = '{{ route('admin.katalog.store') }}';
    },
    editProduct(prod) {
        this.isEditProduct = true;
        this.productForm.nama = prod.nama;
        this.productForm.deskripsi = prod.deskripsi || '';
        this.productForm.katalog_id = prod.katalog_id;
        this.productForm.stock = prod.stock;
        this.productForm.harga_sewa = prod.harga_sewa;
        this.productForm.status = prod.status;
        this.productForm.image_url = prod.image || '';
        this.productActionUrl = '/admin/product/' + prod.id;
        this.openProductModal = true;
    },
    addProduct() {
        this.isEditProduct = false;
        this.productForm.nama = '';
        this.productForm.deskripsi = '';
        this.productForm.katalog_id = '';
        this.productForm.stock = 0;
        this.productForm.harga_sewa = 0;
        this.productForm.status = 'Tersedia';
        this.productForm.image_url = '';
        this.productActionUrl = '{{ route('admin.product.store') }}';
        this.openProductModal = true;
    }
}" class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

    <header
        class="min-h-14 py-3 flex flex-col sm:flex-row justify-between sm:items-center px-4 md:px-8 bg-[#fafafa] shrink-0 border-b border-neutral-150 gap-3">
        <div class="flex items-center gap-2">
            <button @click="sidebarOpen = true"
                class="md:hidden p-2 -ml-2 mr-1 text-neutral-500 hover:bg-neutral-100 rounded-lg transition-colors flex items-center justify-center"
                aria-label="Open Sidebar">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <div>
                <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Manajemen Katalog</h2>
                <nav class="flex gap-1.5 items-center text-neutral-400 text-[11px] mt-0.5">
                    <span>Admin</span>
                    <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                    <span class="text-neutral-600 font-medium">Katalog Perlengkapan</span>
                </nav>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button @click="openKatalogModal = true"
                class="bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium px-3 py-1.5 rounded-lg flex items-center gap-1.5 active:scale-[0.98] transition-all">
                <span class="material-symbols-outlined text-sm">folder_open</span>
                <span class="hidden sm:inline">Kelola & Tambah Katalog</span>
                <span class="sm:hidden">Katalog</span>
            </button>
            <button @click="addProduct()"
                class="bg-primary hover:bg-primary-container text-white text-xs font-medium px-3 py-1.5 rounded-lg flex items-center gap-1.5 active:scale-[0.98] transition-all">
                <span class="material-symbols-outlined text-sm">add</span>
                <span class="hidden sm:inline">Tambah Alat Baru</span>
                <span class="sm:hidden">Alat</span>
            </button>
        </div>
    </header>

    @if (session('success'))
        <div
            class="bg-emerald-50 border-b border-emerald-150 px-8 py-2 text-xs font-medium text-emerald-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border-b border-red-150 px-8 py-2 text-xs font-medium text-red-800 flex flex-col gap-1">
            @foreach ($errors->all() as $error)
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $error }}
                </div>
            @endforeach
        </div>
    @endif

    <div class="flex-1 flex flex-col overflow-hidden px-4 md:px-8 pb-4 pt-3 min-h-0 gap-3">

        <!-- Stats Section -->
        <div class="grid grid-cols-3 gap-2 md:gap-4 shrink-0">
            <div
                class="bg-white p-3 md:p-4 rounded-xl flex items-center justify-between border border-neutral-200/60 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[10px] md:text-[11px] font-medium text-neutral-400 uppercase tracking-wider">Total
                        Item</p>
                    <h3 class="text-lg md:text-xl font-bold text-neutral-900 mt-0.5">
                        {{ $products->sum('stock') }}
                        <span class="text-[10px] md:text-[11px] font-normal text-neutral-400 ml-0.5 md:ml-1">Unit</span>
                    </h3>
                </div>
                <span
                    class="material-symbols-outlined text-neutral-400 text-lg md:text-xl hidden sm:inline">inventory_2</span>
            </div>

            <div
                class="bg-white p-3 md:p-4 rounded-xl flex items-center justify-between border border-neutral-200/60 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[10px] md:text-[11px] font-medium text-neutral-400 uppercase tracking-wider">Disewa
                    </p>
                    <h3 class="text-lg md:text-xl font-bold text-neutral-900 mt-0.5">
                        {{ $products->sum('stock') - $products->sum('stock_tersedia') }}
                        <span class="text-[10px] md:text-[11px] font-normal text-neutral-400 ml-0.5 md:ml-1">Unit</span>
                    </h3>
                </div>
                <span
                    class="material-symbols-outlined text-neutral-400 text-lg md:text-xl hidden sm:inline">handyman</span>
            </div>

            <div
                class="bg-red-50/20 p-3 md:p-4 rounded-xl flex items-center justify-between border border-red-100 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[10px] md:text-[11px] font-medium text-red-500 uppercase tracking-wider">Kritis</p>
                    <h3 class="text-lg md:text-xl font-bold text-red-600 mt-0.5">
                        {{ $products->where('stock_tersedia', '<=', 2)->where('status', '!=', 'Perbaikan')->count() }}
                        <span
                            class="text-[10px] md:text-[11px] font-normal text-red-400 ml-0.5 md:ml-1 hidden sm:inline">Dipantau</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-red-400 text-lg md:text-xl hidden sm:inline">warning</span>
            </div>
        </div>

        <!-- Filter & Search Section -->
        <section class="flex flex-col lg:flex-row gap-3 items-center justify-between shrink-0 bg-[#fafafa]">
            <div class="relative w-full lg:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-neutral-400 text-lg">
                        search
                    </span>
                </div>

                <input x-model="searchQuery"
                    class="w-full pl-9 pr-4 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs placeholder:text-neutral-400 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"
                    placeholder="Cari nama alat..." type="text">
            </div>

            <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full lg:w-auto justify-start lg:justify-end">
                <!-- Date Filter Form -->
                <form action="{{ route('admin.katalog') }}" method="GET"
                    class="flex flex-wrap sm:flex-nowrap items-center bg-white border border-neutral-200 rounded-lg px-2 sm:px-3 py-1 gap-2 shrink-0 max-w-full">
                    <div class="flex items-center gap-1">
                        <span
                            class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider whitespace-nowrap">Mulai:</span>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            onchange="this.form.submit()"
                            class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-24 sm:w-28" />
                    </div>
                    <div class="hidden sm:block h-4 w-px bg-neutral-200"></div>
                    <div class="flex items-center gap-1">
                        <span
                            class="text-[10px] text-neutral-400 font-bold uppercase tracking-wider whitespace-nowrap">Selesai:</span>
                        <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()"
                            class="border-none bg-transparent p-0 text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-24 sm:w-28" />
                    </div>
                </form>

                <div
                    class="flex items-center bg-white border border-neutral-200 rounded-lg px-2 py-1 max-w-full overflow-hidden">
                    <span class="text-[11px] text-neutral-400 font-medium mr-1.5">Katalog:</span>
                    <select x-model="filterKatalog"
                        class="border-none bg-transparent p-0 text-xs text-neutral-700 font-medium focus:ring-0 cursor-pointer truncate max-w-[150px]">
                        <option value="All">Semua Katalog</option>
                        @foreach ($katalogs as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <!-- Product Table Container -->
        <div
            class="flex-1 flex flex-col bg-white border border-neutral-200/60 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.01)]">

            <div class="flex-1 overflow-auto custom-scrollbar min-h-0">
                <table class="w-full text-left border-collapse table-fixed min-w-[850px]">
                    <thead>
                        <tr class="bg-neutral-50/75 backdrop-blur border-b border-neutral-100 sticky top-0 z-10">
                            <th class="w-[8%] px-6 py-2.5 text-xs font-medium text-neutral-400">Foto</th>
                            <th class="w-[28%] px-6 py-2.5 text-xs font-medium text-neutral-400">Nama Alat</th>
                            <th class="w-[16%] px-6 py-2.5 text-xs font-medium text-neutral-400">Katalog</th>
                            <th class="w-[12%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Stok</th>
                            <th class="w-[12%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Tersedia
                            </th>
                            <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-right">Sewa / Hari
                            </th>
                            <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Status</th>
                            <th class="w-[10%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-50">
                        @forelse($products as $product)
                            <tr x-show="(filterKatalog === 'All' || '{{ $product->katalog_id }}' === filterKatalog) && ('{{ strtolower($product->nama) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($product->status) }}'.includes(searchQuery.toLowerCase()))"
                                class="hover:bg-neutral-50/50 transition-colors group">
                                <td class="px-6 py-2">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-neutral-50 flex items-center justify-center overflow-hidden border border-neutral-150 shrink-0">
                                        <img class="w-full h-full object-cover" src="{{ $product->image }}"
                                            alt="{{ $product->nama }}">
                                    </div>
                                </td>
                                <td class="px-6 py-2">
                                    <p class="text-[13px] font-medium text-neutral-800 truncate">{{ $product->nama }}
                                    </p>
                                    <p class="text-[10px] font-mono text-neutral-400 mt-0.5">ID:
                                        R2H-PROD-{{ $product->id }}</p>
                                </td>
                                <td class="px-6 py-2">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-neutral-100 text-neutral-600 border border-neutral-200/40 uppercase tracking-wider">{{ $product->katalog->nama }}</span>
                                </td>
                                <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">
                                    {{ $product->stock }}</td>
                                <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">
                                    {{ $product->stock_tersedia }}</td>
                                <td class="px-6 py-2 text-right text-xs font-semibold text-neutral-900 font-mono">Rp
                                    {{ number_format($product->harga_sewa, 0, ',', '.') }}</td>
                                <td class="px-6 py-2 text-center">
                                    @if ($product->stock_tersedia >= 3)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                            ({{ $product->stock_tersedia }})
                                        </span>
                                    @elseif ($product->stock_tersedia > 0 && $product->stock_tersedia <= 2)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menipis
                                            ({{ $product->stock_tersedia }})
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-2">
                                    <div class="flex items-center justify-center gap-1">
                                        <button
                                            @click="editProduct({
                                        id: {{ $product->id }},
                                        nama: '{{ addslashes($product->nama) }}',
                                        deskripsi: '{{ addslashes($product->deskripsi) }}',
                                        katalog_id: '{{ $product->katalog_id }}',
                                        stock: {{ $product->stock }},
                                        harga_sewa: {{ $product->harga_sewa }},
                                        status: '{{ $product->status }}',
                                        image: '{{ $product->image }}'
                                    })"
                                            class="p-1 text-neutral-400 hover:text-neutral-900 rounded transition-colors"
                                            title="Ubah">
                                            <span class="material-symbols-outlined text-lg">edit</span>
                                        </button>
                                        <form action="{{ route('admin.product.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1 text-neutral-400 hover:text-red-600 rounded transition-colors"
                                                title="Hapus">
                                                <span class="material-symbols-outlined text-lg">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-xs text-neutral-400">Belum ada data
                                    produk di katalog.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div
                class="px-6 py-2.5 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                <p class="text-xs text-neutral-400">Menampilkan {{ $products->count() }} perlengkapan</p>
            </div>
        </div>
    </div>

    <!-- MODAL 1: KELOLA & TAMBAH KATALOG -->
    <div x-show="openKatalogModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
        style="display: none;">
        <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm"
            @click="openKatalogModal = false; resetKatalogForm()"></div>
        <div
            class="relative bg-white w-full max-w-md rounded-xl shadow-xl border border-neutral-100 p-6 z-10 flex flex-col max-h-[90vh]">
            <div class="flex justify-between items-center mb-4 shrink-0">
                <h3 class="text-sm font-semibold text-neutral-900"
                    x-text="isEditKatalog ? 'Ubah Katalog' : 'Kelola & Tambah Katalog'"></h3>
                <button @click="openKatalogModal = false; resetKatalogForm()"
                    class="text-neutral-400 hover:text-neutral-600">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <!-- Form input -->
            <form :action="katalogActionUrl" method="POST" class="shrink-0 mb-6 pb-6 border-b border-neutral-150">
                @csrf
                <template x-if="isEditKatalog">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Nama Katalog Category</label>
                    <div class="flex gap-2">
                        <input type="text" name="nama" x-model="katalogForm.nama" required
                            placeholder="Contoh: Tenda, Aksesoris"
                            class="flex-1 px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        <button type="submit"
                            class="px-4 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all"
                            x-text="isEditKatalog ? 'Simpan' : 'Tambah'"></button>
                    </div>
                </div>
                <template x-if="isEditKatalog">
                    <button type="button" @click="resetKatalogForm()"
                        class="mt-2 text-[10px] text-neutral-400 hover:text-neutral-600 underline">Batal Ubah / Tambah
                        Baru</button>
                </template>
            </form>

            <!-- List of existing catalogs -->
            <div class="flex-1 overflow-y-auto">
                <h4 class="text-[11px] font-semibold text-neutral-400 uppercase tracking-wider mb-2">Daftar Katalog
                    Saat Ini</h4>
                <div class="divide-y divide-neutral-100 border border-neutral-150 rounded-lg overflow-hidden">
                    @foreach ($katalogs as $kat)
                        <div class="flex items-center justify-between p-3 bg-neutral-50/50">
                            <span class="text-xs font-medium text-neutral-700">{{ $kat->nama }}</span>
                            <div class="flex gap-2.5 items-center">
                                <button type="button"
                                    @click="editKatalog({ id: {{ $kat->id }}, nama: '{{ addslashes($kat->nama) }}' })"
                                    class="text-xs text-neutral-500 hover:text-neutral-900 underline">Ubah</button>

                                <form action="{{ route('admin.katalog.destroy', $kat->id) }}" method="POST"
                                    onsubmit="return confirm('Menghapus katalog ini akan menghapus semua produk di dalamnya secara permanen! Lanjutkan?');"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700 underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: TAMBAH / UBAH ALAT BARU -->
    <div x-show="openProductModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
        style="display: none;">
        <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openProductModal = false"></div>
        <div
            class="relative bg-white w-full max-w-lg rounded-xl shadow-xl border border-neutral-100 p-6 z-10 max-h-[90vh] overflow-y-auto flex flex-col">
            <div class="flex justify-between items-center mb-4 shrink-0">
                <h3 class="text-sm font-semibold text-neutral-900"
                    x-text="isEditProduct ? 'Ubah Informasi Alat' : 'Tambah Alat Baru ke Katalog'"></h3>
                <button @click="openProductModal = false" class="text-neutral-400 hover:text-neutral-600">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <form :action="productActionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEditProduct">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Nama Alat</label>
                    <input type="text" name="nama" x-model="productForm.nama" required
                        placeholder="Contoh: Tenda Apex 4P Ultralight"
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Deskripsi / Spesifikasi
                        Singkat</label>
                    <textarea name="deskripsi" x-model="productForm.deskripsi" rows="3"
                        placeholder="Contoh: Ultralight, Double Layer, Kapasitas 4 Orang"
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Kategori Katalog</label>
                        <select name="katalog_id" x-model="productForm.katalog_id" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                            <option value="">Pilih Kategori...</option>
                            @foreach ($katalogs as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Harga Sewa / Hari
                            (Rp)</label>
                        <input type="number" name="harga_sewa" x-model="productForm.harga_sewa" required
                            min="0" placeholder="45000"
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Total Stok</label>
                        <input type="number" name="stock" x-model="productForm.stock" required min="0"
                            placeholder="10"
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Status Alat</label>
                        <select name="status" x-model="productForm.status" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Perbaikan">Perbaikan</option>
                            <option value="Habis">Habis (Kosong)</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-neutral-100 pt-3">
                    <p class="text-[11px] font-semibold text-neutral-400 uppercase tracking-wider mb-2">Foto Produk</p>
                    <div class="space-y-2">
                        <div>
                            <label class="block text-[10px] text-neutral-400 mb-1">Unggah File Gambar</label>
                            <input type="file" name="image" accept="image/*"
                                class="w-full text-xs text-neutral-500 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-neutral-100 file:text-neutral-800 hover:file:bg-neutral-200 cursor-pointer" />
                        </div>
                        <div class="relative flex py-2 items-center">
                            <div class="flex-grow border-t border-neutral-200/50"></div>
                            <span class="flex-shrink mx-3 text-[10px] text-neutral-300 uppercase">Atau</span>
                            <div class="flex-grow border-t border-neutral-200/50"></div>
                        </div>
                        <div>
                            <label class="block text-[10px] text-neutral-400 mb-1">Tautkan URL Gambar Langsung</label>
                            <input type="text" name="image_url" x-model="productForm.image_url"
                                placeholder="https://unsplash.com/..."
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 justify-end pt-4 border-t border-neutral-100 shrink-0">
                    <button @click="openProductModal = false" type="button"
                        class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 text-xs font-medium text-neutral-600 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all active:scale-[0.98]">
                        Simpan Alat
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
