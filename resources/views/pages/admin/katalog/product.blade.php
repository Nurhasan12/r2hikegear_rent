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
        stock_cuci: 0,
        stock_perbaikan: 0,
        washing_buffer_qty: 0,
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
        this.productForm.stock_cuci = prod.stock_cuci || 0;
        this.productForm.stock_perbaikan = prod.stock_perbaikan || 0;
        this.productForm.washing_buffer_qty = prod.washing_buffer_qty || 0;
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
        this.productForm.stock_cuci = 0;
        this.productForm.stock_perbaikan = 0;
        this.productForm.washing_buffer_qty = 0;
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

    <div class="flex-1 flex flex-col overflow-hidden px-3 md:px-8 pb-3 md:pb-4 pt-2 md:pt-3 min-h-0 gap-2.5 md:gap-3">

        <!-- Stats KPI Section Pertanggal (Ultra Compact Mobile Scroll) -->
        <div class="flex overflow-x-auto no-scrollbar sm:grid sm:grid-cols-5 gap-2 shrink-0 py-0.5 -mx-1 px-1">

            <!-- Total Item -->
            <div
                class="min-w-[105px] flex-1 bg-white p-2 sm:p-3 rounded-lg sm:rounded-xl flex items-center justify-between border border-neutral-200/60 shadow-[0_1px_2px_rgba(0,0,0,0.01)] shrink-0">
                <div>
                    <p
                        class="text-[9px] sm:text-[10px] font-bold text-neutral-400 uppercase tracking-wider leading-none">
                        Total Item</p>
                    <h3 class="text-xs sm:text-lg font-bold text-neutral-900 mt-1 leading-none">
                        {{ $kpiTotalStok }}
                        <span class="text-[9px] sm:text-[10px] font-normal text-neutral-400">Unit</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-neutral-400 text-lg hidden sm:inline">inventory_2</span>
            </div>

            <!-- Ready -->
            <div
                class="min-w-[105px] flex-1 bg-emerald-50/40 p-2 sm:p-3 rounded-lg sm:rounded-xl flex items-center justify-between border border-emerald-100/80 shadow-[0_1px_2px_rgba(0,0,0,0.01)] shrink-0">
                <div>
                    <p
                        class="text-[9px] sm:text-[10px] font-bold text-emerald-600 uppercase tracking-wider leading-none">
                        Ready</p>
                    <h3 class="text-xs sm:text-lg font-bold text-emerald-800 mt-1 leading-none">
                        {{ $kpiReady }}
                        <span class="text-[9px] sm:text-[10px] font-normal text-emerald-600">Unit</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-emerald-500 text-lg hidden sm:inline">check_circle</span>
            </div>

            <!-- Disewa -->
            <div
                class="min-w-[105px] flex-1 bg-blue-50/40 p-2 sm:p-3 rounded-lg sm:rounded-xl flex items-center justify-between border border-blue-100/80 shadow-[0_1px_2px_rgba(0,0,0,0.01)] shrink-0">
                <div>
                    <p class="text-[9px] sm:text-[10px] font-bold text-blue-600 uppercase tracking-wider leading-none">
                        Disewa</p>
                    <h3 class="text-xs sm:text-lg font-bold text-blue-800 mt-1 leading-none">
                        {{ $kpiDisewa }}
                        <span class="text-[9px] sm:text-[10px] font-normal text-blue-600">Unit</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-blue-500 text-lg hidden sm:inline">handyman</span>
            </div>

            <!-- Proses Cuci -->
            <div
                class="min-w-[105px] flex-1 bg-amber-50/40 p-2 sm:p-3 rounded-lg sm:rounded-xl flex items-center justify-between border border-amber-100/80 shadow-[0_1px_2px_rgba(0,0,0,0.01)] shrink-0">
                <div>
                    <p class="text-[9px] sm:text-[10px] font-bold text-amber-600 uppercase tracking-wider leading-none">
                        Proses Cuci</p>
                    <h3 class="text-xs sm:text-lg font-bold text-amber-800 mt-1 leading-none">
                        {{ $kpiCuci }}
                        <span class="text-[9px] sm:text-[10px] font-normal text-amber-600">Unit</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-amber-500 text-lg hidden sm:inline">soap</span>
            </div>

            <!-- Perbaikan -->
            <div
                class="min-w-[105px] flex-1 bg-rose-50/40 p-2 sm:p-3 rounded-lg sm:rounded-xl flex items-center justify-between border border-rose-100/80 shadow-[0_1px_2px_rgba(0,0,0,0.01)] shrink-0">
                <div>
                    <p class="text-[9px] sm:text-[10px] font-bold text-rose-600 uppercase tracking-wider leading-none">
                        Perbaikan</p>
                    <h3 class="text-xs sm:text-lg font-bold text-rose-800 mt-1 leading-none">
                        {{ $kpiPerbaikan }}
                        <span class="text-[9px] sm:text-[10px] font-normal text-rose-600">Unit</span>
                    </h3>
                </div>
                <span class="material-symbols-outlined text-rose-500 text-lg hidden sm:inline">build</span>
            </div>

        </div>

        <!-- Filter & Search Section (Ultra Compact Mobile) -->
        <section class="flex flex-col lg:flex-row gap-1.5 lg:gap-3 items-center justify-between shrink-0 bg-[#fafafa]">

            <!-- Search Input -->
            <div class="relative w-full lg:w-72">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                    <span class="material-symbols-outlined text-neutral-400 text-base">search</span>
                </div>
                <input x-model="searchQuery"
                    class="w-full pl-8 pr-3 py-1 sm:py-1.5 bg-white border border-neutral-200 rounded-lg text-xs placeholder:text-neutral-400 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"
                    placeholder="Cari nama alat..." type="text">
            </div>

            <!-- Filters Container (Mobile Grid 2 Kolom) -->
            <div class="grid grid-cols-2 gap-1.5 w-full lg:w-auto lg:flex lg:items-center lg:gap-2.5">

                <!-- Date Filter Form -->
                <form action="{{ route('admin.katalog') }}" method="GET"
                    class="flex items-center justify-between bg-white border border-neutral-200 rounded-lg px-2 py-1 shrink-0 w-full lg:w-auto">
                    <input type="date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()"
                        class="border-none bg-transparent p-0 text-[10px] sm:text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-[45%]" />
                    <span class="text-neutral-300 text-xs font-bold">-</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()"
                        class="border-none bg-transparent p-0 text-[10px] sm:text-xs text-neutral-800 font-semibold focus:ring-0 cursor-pointer w-[45%] text-right" />
                </form>

                <!-- Katalog Select Filter -->
                <div
                    class="flex items-center bg-white border border-neutral-200 rounded-lg px-2 py-1 w-full lg:w-auto min-w-0">
                    <select x-model="filterKatalog"
                        class="border-none bg-transparent p-0 text-[10px] sm:text-xs text-neutral-700 font-medium focus:ring-0 cursor-pointer truncate w-full">
                        <option value="All">Semua Katalog</option>
                        @foreach ($katalogs as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </section>

        <!-- Product Container -->
        <div
            class="flex-1 flex flex-col bg-white border border-neutral-200/60 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.01)]">

            <!-- MOBILE CARD LIST VIEW (Visible on mobile < md) -->
            <div class="block md:hidden overflow-y-auto divide-y divide-neutral-100 min-h-0 flex-1">
                @forelse($products as $product)
                    <div x-show="(filterKatalog === 'All' || '{{ $product->katalog_id }}' === filterKatalog) && ('{{ strtolower($product->nama) }}'.includes(searchQuery.toLowerCase()) || '{{ strtolower($product->status) }}'.includes(searchQuery.toLowerCase()))"
                        class="p-3 bg-white flex flex-col gap-2 transition-colors hover:bg-neutral-50/60">

                        <!-- Top Row: Image + Name + Category -->
                        <div class="flex items-center gap-2.5">
                            <div
                                class="w-10 h-10 rounded-lg bg-neutral-50 flex items-center justify-center overflow-hidden border border-neutral-150 shrink-0">
                                <img class="w-full h-full object-cover" src="{{ $product->image }}"
                                    alt="{{ $product->nama }}">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <h4 class="text-xs font-bold text-neutral-900 truncate">{{ $product->nama }}</h4>
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-semibold bg-neutral-100 text-neutral-600 border border-neutral-200 uppercase shrink-0">{{ $product->katalog->nama }}</span>
                                </div>
                                <p class="text-[9px] font-mono text-neutral-400 mt-0.5">R2H-PROD-{{ $product->id }}
                                </p>
                            </div>
                        </div>

                        <!-- Status Badges Row -->
                        <div
                            class="flex flex-wrap items-center gap-1 bg-neutral-50/80 p-1.5 rounded-lg border border-neutral-100">
                            <span class="text-[9px] font-medium text-neutral-500 mr-1">Stok Total:
                                <strong>{{ $product->stock }}</strong></span>
                            @if ($product->stock_tersedia > 0)
                                <span
                                    class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[9px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    Ready: {{ $product->stock_tersedia }}
                                </span>
                            @endif
                            @if (($product->total_cuci_qty ?? 0) > 0)
                                <span
                                    class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[9px] font-semibold bg-amber-100 text-amber-800 border border-amber-200"
                                    title="{{ $product->washing_buffer_qty ?? 0 }} dari sewa + {{ $product->manual_cuci_qty ?? 0 }} manual">
                                    🧺 Cuci: {{ $product->total_cuci_qty }}
                                </span>
                            @endif
                            @if (($product->stock_perbaikan ?? 0) > 0)
                                <span
                                    class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[9px] font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                    🔧 Perbaikan: {{ $product->stock_perbaikan }}
                                </span>
                            @endif
                        </div>

                        <!-- Price & Action Buttons -->
                        <div class="flex items-center justify-between pt-1 border-t border-neutral-100/80">
                            <span class="text-xs font-bold text-neutral-900 font-mono">Rp
                                {{ number_format($product->harga_sewa, 0, ',', '.') }} <span
                                    class="text-[9px] font-normal text-neutral-400">/ hari</span></span>

                            <div class="flex items-center gap-1.5">
                                <button
                                    @click="editProduct({
                                    id: {{ $product->id }},
                                    nama: '{{ addslashes($product->nama) }}',
                                    deskripsi: '{{ addslashes($product->deskripsi) }}',
                                    katalog_id: '{{ $product->katalog_id }}',
                                    stock: {{ $product->stock }},
                                    stock_cuci: {{ $product->stock_cuci ?? 0 }},
                                    stock_perbaikan: {{ $product->stock_perbaikan ?? 0 }},
                                    washing_buffer_qty: {{ $product->washing_buffer_qty ?? 0 }},
                                    harga_sewa: {{ $product->harga_sewa }},
                                    status: '{{ $product->status }}',
                                    image: '{{ $product->image }}'
                                })"
                                    class="px-2 py-0.5 text-[10px] font-semibold text-neutral-700 bg-neutral-100 hover:bg-neutral-200 border border-neutral-200/60 rounded flex items-center gap-1 transition-colors">
                                    <span class="material-symbols-outlined text-[13px]">edit</span>
                                    Edit
                                </button>
                                <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-0.5 text-red-500 hover:text-red-700 rounded transition-colors"
                                        title="Hapus">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-neutral-400">Belum ada produk perlengkapan.</div>
                @endforelse
            </div>

            <!-- DESKTOP TABLE VIEW (Visible on desktop >= md) -->
            <div class="hidden md:block flex-1 overflow-auto custom-scrollbar min-h-0">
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
                            <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Status
                            </th>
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
                                    <div class="flex flex-wrap items-center justify-center gap-1">
                                        @if ($product->stock_tersedia > 0)
                                            <span
                                                class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100"
                                                title="Ready / Tersedia">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Ready:
                                                {{ $product->stock_tersedia }}
                                            </span>
                                        @endif
                                        @if (($product->total_cuci_qty ?? 0) > 0)
                                            <span
                                                class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-800 border border-amber-200"
                                                title="{{ $product->washing_buffer_qty ?? 0 }} unit dari sewa + {{ $product->manual_cuci_qty ?? 0 }} unit manual">
                                                🧺 Cuci: {{ $product->total_cuci_qty }}
                                            </span>
                                        @endif
                                        @if (($product->stock_perbaikan ?? 0) > 0)
                                            <span
                                                class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-rose-100 text-rose-800 border border-rose-200"
                                                title="Manual Perbaikan / Rusak">
                                                🔧 Perbaikan: {{ $product->stock_perbaikan }}
                                            </span>
                                        @endif
                                        @if ($product->stock_tersedia <= 0 && ($product->total_cuci_qty ?? 0) <= 0 && ($product->stock_perbaikan ?? 0) <= 0)
                                            <span
                                                class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-neutral-100 text-neutral-600 border border-neutral-200">
                                                Habis
                                            </span>
                                        @endif
                                    </div>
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
                                            stock_cuci: {{ $product->stock_cuci ?? 0 }},
                                            stock_perbaikan: {{ $product->stock_perbaikan ?? 0 }},
                                            washing_buffer_qty: {{ $product->washing_buffer_qty ?? 0 }},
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

            <!-- Footer Info Count -->
            <div
                class="px-4 sm:px-6 py-2 sm:py-2.5 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                <p class="text-[11px] sm:text-xs text-neutral-400">Menampilkan {{ $products->count() }} perlengkapan
                </p>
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

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-600 mb-1.5">Total Stok</label>
                        <input type="number" name="stock" x-model="productForm.stock" required min="0"
                            placeholder="10"
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-amber-700 mb-1.5">Stok Cuci (Manual)</label>
                        <input type="number" name="stock_cuci" x-model="productForm.stock_cuci" min="0"
                            placeholder="0"
                            class="w-full px-3 py-1.5 bg-amber-50/30 border border-amber-200 rounded-lg text-xs text-amber-900 focus:outline-none focus:border-amber-400 focus:ring-0 transition-all" />
                        <p x-show="productForm.washing_buffer_qty > 0"
                            class="text-[10px] font-medium text-amber-700 mt-1 leading-tight">
                            ℹ️ +<span x-text="productForm.washing_buffer_qty"></span> dicuci dari pengembalian sewa
                        </p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-rose-700 mb-1.5">Stok Perbaikan</label>
                        <input type="number" name="stock_perbaikan" x-model="productForm.stock_perbaikan"
                            min="0" placeholder="0"
                            class="w-full px-3 py-1.5 bg-rose-50/30 border border-rose-200 rounded-lg text-xs text-rose-900 focus:outline-none focus:border-rose-400 focus:ring-0 transition-all" />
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
