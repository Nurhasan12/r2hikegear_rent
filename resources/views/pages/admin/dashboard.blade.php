<div x-data="{ showAddModal: false }">
    <!-- Top Bar -->
    <header
        class="min-h-16 py-3 bg-surface-container-lowest border-b border-outline-variant/50 px-4 md:px-8 flex flex-col md:flex-row md:items-center justify-between sticky top-0 z-40 backdrop-blur-md gap-4">
        <div class="flex items-center gap-2 text-sm justify-between w-full md:w-auto">
            <div class="flex items-center gap-2">
                <button @click="sidebarOpen = true"
                    class="md:hidden p-2 -ml-2 mr-1 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors flex items-center justify-center"
                    aria-label="Open Sidebar">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
                <span class="text-on-surface-variant">Admin</span>
                <span class="material-symbols-outlined text-base text-outline">chevron_right</span>
                <span class="font-semibold text-primary">Dashboard</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <!-- Date Filter Form -->
            <form action="{{ route('dashboard') }}" method="GET"
                class="flex-1 sm:flex-initial flex items-center bg-surface-container px-3 py-1.5 rounded border border-outline-variant/40 gap-2 shrink-0">
                <span
                    class="text-[10px] sm:text-xs text-on-surface-variant font-bold uppercase tracking-wider whitespace-nowrap">Stok
                    per Tanggal:</span>
                <input type="date" name="date" value="{{ $targetDate }}" onchange="this.form.submit()"
                    class="border border-outline-variant/60 rounded px-2 py-1 text-xs text-neutral-800 font-semibold focus:ring-1 focus:ring-primary cursor-pointer w-full sm:w-36 bg-white" />
            </form>

            <!-- Quick Add Transaction Modal Trigger -->
            <button type="button" @click="showAddModal = true"
                class="bg-primary text-white px-3 py-1.5 rounded text-xs font-bold uppercase tracking-wider hover:opacity-90 transition-all shadow-sm flex items-center gap-1.5 shrink-0 cursor-pointer">
                <span class="material-symbols-outlined text-base">add_circle</span>
                <span>Catat Transaksi</span>
            </button>
        </div>
    </header>

    <!-- Fitur Libur Toko Settings Card -->
    <div class="bg-white p-4 sm:p-5 rounded-xl border border-neutral-200/80 shadow-sm transition-all">
        <form action="{{ route('admin.dashboard.holiday') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-neutral-100">
                <div class="flex items-center gap-2.5">
                    <div class="p-2 bg-amber-50 rounded-lg text-amber-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-xl">event_busy</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-neutral-900">Pengaturan Libur / Penutupan Operasional Toko</h4>
                        <p class="text-xs text-neutral-400">Atur jadwal libur toko. Banner pemberitahuan &amp; pemblokiran transaksi akan berlaku otomatis pada rentang tanggal tersebut.</p>
                    </div>
                </div>

                <!-- Toggle Switch -->
                <div class="flex items-center gap-2 shrink-0 bg-neutral-50 px-3 py-1.5 rounded-lg border border-neutral-200/60 self-start sm:self-auto">
                    <span class="text-xs font-bold text-neutral-700">Status Libur:</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ ($storeHoliday->is_active ?? false) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-neutral-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-neutral-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                    </label>
                    <span class="text-xs font-bold {{ ($storeHoliday->is_active ?? false) ? 'text-amber-700' : 'text-neutral-400' }}">
                        {{ ($storeHoliday->is_active ?? false) ? 'AKTIF (Toko Libur)' : 'TIDAK AKTIF' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-1">
                <div>
                    <label class="block text-xs font-semibold text-neutral-700 mb-1">Mulai Tanggal Libur</label>
                    <input type="date" name="tgl_mulai" value="{{ optional($storeHoliday->tgl_mulai)->format('Y-m-d') }}"
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-neutral-700 mb-1">Sampai Tanggal Libur</label>
                    <input type="date" name="tgl_selesai" value="{{ optional($storeHoliday->tgl_selesai)->format('Y-m-d') }}"
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-neutral-700 mb-1">Keterangan / Alasan Libur <span class="text-neutral-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="keterangan" value="{{ $storeHoliday->keterangan ?? '' }}" placeholder="Opsional (boleh dikosongkan)"
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500" />
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-neutral-100">
                <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg transition-all shadow-sm flex items-center gap-1.5 cursor-pointer">
                    <span class="material-symbols-outlined text-sm">save</span>
                    Simpan Pengaturan Libur
                </button>
            </div>
        </form>
    </div>

    <!-- Section 1: Financial Analytics Cards (Top Row) -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Pendapatan Seluruhnya -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-primary/10 rounded-lg text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">payments</span>
                    </div>
                    <span class="px-2 py-0.5 bg-primary/10 rounded text-[10px] font-bold text-primary uppercase tracking-wider">Lifetime</span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Total Pendapatan Seluruhnya</p>
                <h3 class="text-2xl font-bold mt-1 text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-6 border-t border-outline-variant/20 pt-2 flex justify-between text-[11px] text-on-surface-variant">
                <span>Akumulasi sewa &amp; kas</span>
                <a href="{{ route('admin.keuangan') }}" class="font-bold text-primary hover:underline">Detail &rarr;</a>
            </div>
        </div>

        <!-- Card 2: Total Pendapatan Bulan Ini (Reset setiap tgl 1) -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-emerald-50 rounded-lg text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">calendar_month</span>
                    </div>
                    <span
                        class="px-2 py-0.5 bg-emerald-100 rounded text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Reset Tgl 1</span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Pendapatan Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 text-emerald-700">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
            </div>
            <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2 truncate">
                Resets otomatis setiap tgl 1 bulan baru
            </p>
        </div>

        <!-- Card 3: Total Pengeluaran Bulan Ini -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-rose-50 rounded-lg text-rose-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">account_balance_wallet</span>
                    </div>
                    <span class="px-2 py-0.5 bg-rose-100 rounded text-[10px] font-bold text-rose-800 uppercase tracking-wider">Bulan Ini</span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Pengeluaran Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 text-rose-700">Rp {{ number_format($monthlyExpenses, 0, ',', '.') }}</h3>
            </div>
            <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2">
                Biaya operasional &amp; pemeliharaan
            </p>
        </div>

        <!-- Card 4: Saldo Sisa Bulan Ini -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-amber-50 rounded-lg text-amber-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">savings</span>
                    </div>
                    <span class="px-2 py-0.5 bg-amber-100 rounded text-[10px] font-bold text-amber-800 uppercase tracking-wider">Net Cash Flow</span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Saldo Sisa Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 {{ $monthlyNetBalance >= 0 ? 'text-primary' : 'text-rose-600' }}">
                    Rp {{ number_format($monthlyNetBalance, 0, ',', '.') }}
                </h3>
            </div>
            <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2">
                Pemasukan minus Pengeluaran bulan ini
            </p>
        </div>
    </section>

    <!-- Section 2: Secondary Operational Quick Stats -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-secondary/10 text-secondary rounded-lg">
                    <span class="material-symbols-outlined text-lg">shopping_cart</span>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider">Disewa per {{ \Carbon\Carbon::parse($targetDate)->format('d M') }}</p>
                    <p class="text-lg font-bold text-primary">{{ $rentedOnDate }} <span class="text-xs font-normal text-on-surface-variant">Unit</span></p>
                </div>
            </div>
        </div>

        <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-amber-100 text-amber-800 rounded-lg">
                    <span class="material-symbols-outlined text-lg">pending_actions</span>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider">Pengajuan Menunggu</p>
                    <p class="text-lg font-bold text-primary">{{ $newRequestsCount }} <span class="text-xs font-normal text-on-surface-variant">Request</span></p>
                </div>
            </div>
            @if ($newRequestsCount > 0)
                <a href="{{ route('admin.request') }}" class="text-xs font-bold text-error bg-error/10 px-2 py-1 rounded hover:underline">Tinjau</a>
            @endif
        </div>

        <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-primary/10 text-primary rounded-lg">
                    <span class="material-symbols-outlined text-lg">build</span>
                </div>
                <div>
                    <p class="text-[11px] text-on-surface-variant font-bold uppercase tracking-wider">Total Stok Alat</p>
                    <p class="text-lg font-bold text-primary">{{ $totalproductStock }} <span class="text-xs font-normal text-on-surface-variant">Unit</span></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Operational Summary & Inventory Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Operational Summary -->
        <div
            class="lg:col-span-2 bg-surface-container-low rounded-xl border border-outline-variant/30 p-6 flex flex-col justify-between h-full">
            <div>
                <div class="mb-6">
                    <h3 class="font-bold text-base text-primary">Informasi Operasional</h3>
                    <p class="text-xs text-on-surface-variant">Metrik performa rental R2HikeGear</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-surface-container rounded-xl border border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-1.5 text-on-surface-variant">
                            <span class="material-symbols-outlined text-base">verified_user</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Audit Kebersihan</span>
                        </div>
                        <p class="text-xl font-bold text-primary">100%</p>
                        <p class="text-[11px] text-on-surface-variant leading-tight">Steril &amp; siap digunakan</p>
                    </div>
                    <div class="p-4 bg-surface-container rounded-xl border border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-1.5 text-on-surface-variant">
                            <span class="material-symbols-outlined text-base">timer</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Efisiensi</span>
                        </div>
                        <p class="text-xl font-bold text-primary">Lancar</p>
                        <p class="text-[11px] text-on-surface-variant leading-tight">Sirkulasi alat teratur</p>
                    </div>
                    <div class="p-4 bg-surface-container rounded-xl border border-outline-variant/10 space-y-2">
                        <div class="flex items-center gap-1.5 text-on-surface-variant">
                            <span class="material-symbols-outlined text-base">location_on</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider">Cabang</span>
                        </div>
                        <p class="text-xl font-bold text-primary">2</p>
                        <p class="text-[11px] text-on-surface-variant leading-tight">Situbondo &amp; Bondowoso</p>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-outline-variant/20">
                <div class="flex items-center justify-between text-xs font-medium mb-3">
                    <span class="text-on-surface-variant uppercase tracking-wider text-[10px] font-bold">Hari</span>
                    <span class="text-primary font-semibold text-xs">Kamis - Sabtu</span>
                </div>
                <div class="flex gap-1.5 h-8 items-end">
                    <div class="flex-1 bg-surface-container-high h-2 rounded-sm opacity-35"></div>
                    <div class="flex-1 bg-surface-container-high h-3 rounded-sm opacity-40"></div>
                    <div class="flex-1 bg-primary/20 h-4 rounded-sm"></div>
                    <div class="flex-1 bg-primary/40 h-6 rounded-sm"></div>
                    <div class="flex-1 bg-primary/60 h-8 rounded-sm"></div>
                    <div class="flex-1 bg-primary/80 h-8 rounded-sm"></div>
                    <div class="flex-1 bg-primary h-8 rounded-sm"></div>
                </div>
                <div
                    class="flex justify-between mt-2 text-[10px] text-outline font-medium uppercase tracking-wider px-0.5">
                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                </div>
            </div>
        </div>

        <!-- Inventory Snapshot -->
        <div
            class="bg-surface-container-low rounded-xl border border-outline-variant/30 p-6 flex flex-col h-full justify-between">
            <div>
                <h3 class="font-bold text-base mb-4 text-primary">Status Inventaris</h3>
                <div class="space-y-4 max-h-[220px] overflow-y-auto pr-1 custom-scrollbar">
                    @forelse ($inventoryStats as $stat)
                        <div class="flex items-center gap-3 py-1.5 border-b border-outline-variant/10 last:border-0">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-[10px] font-bold text-primary bg-surface-container shrink-0"
                                style="background: conic-gradient(var(--tw-gradient-to, rgba(var(--color-primary), 0.1)) {{ $stat['percentage'] }}%, transparent 0)">
                                <div
                                    class="w-8 h-8 bg-surface-container-low rounded-full flex items-center justify-center">
                                    {{ $stat['percentage'] }}%
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline">
                                    <span
                                        class="text-sm font-semibold text-on-surface truncate pr-2">{{ $stat['nama'] }}</span>
                                    <span
                                        class="text-xs text-on-surface-variant font-bold shrink-0">{{ $stat['rented'] }}/{{ $stat['total'] }}</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant">Disewa dari total stok</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-on-surface-variant text-center py-6">Belum ada katalog barang.</p>
                    @endforelse
                </div>
            </div>
            <a href="{{ route('admin.katalog') }}"
                class="mt-4 w-full py-2 text-center border border-outline-variant/60 rounded-lg text-xs font-bold uppercase tracking-wider text-primary hover:bg-surface-container transition-colors block">
                Kelola Katalog
            </a>
        </div>
    </div>

    <!-- Section 3: Ringkasan Pemakaian Alat / Jumlah Sewa per Alat -->
    <section class="bg-surface-container-low rounded-xl border border-outline-variant/30 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-outline-variant/30 flex justify-between items-center bg-surface-container-low">
            <div>
                <h3 class="font-bold text-base text-primary">Ringkasan Pemakaian Alat Bulan Ini</h3>
                <p class="text-xs text-on-surface-variant">Statistik pemakaian peralatan hiking bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }} (hanya menampilkan alat yang pernah disewa bulan ini)</p>
            </div>
            <span class="text-xs font-bold text-primary bg-primary/10 px-2.5 py-1 rounded">
                Total: {{ count($equipmentUsageSummary) }} Produk
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="bg-surface-container/40 border-b border-outline-variant/20">
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Peralatan</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Kategori</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-center">Jumlah Sewa (Kali)</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-center">Total Unit Keluar</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-right">Omzet Alat (Bulan Ini)</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-center">Stok Tersedia Hari Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse ($equipmentUsageSummary as $item)
                        <tr class="hover:bg-surface-container/20 transition-colors">
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-surface-container-high flex items-center justify-center text-primary font-bold text-xs shrink-0">
                                        <span class="material-symbols-outlined text-base">hiking</span>
                                    </div>
                                    <span class="text-sm font-semibold text-on-surface">{{ $item['nama'] }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-on-surface-variant whitespace-nowrap">
                                {{ $item['katalog'] }}
                            </td>
                            <td class="px-6 py-3.5 text-xs font-bold text-center text-primary whitespace-nowrap">
                                {{ $item['total_kali_disewa'] }} Transaksi
                            </td>
                            <td class="px-6 py-3.5 text-xs font-bold text-center text-on-surface whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-surface-container text-primary font-bold">
                                    {{ $item['total_unit_disewa'] }} Unit
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-xs font-bold text-right text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($item['total_pendapatan'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                @if ($item['stock_tersedia'] > 0)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $item['stock_tersedia'] }} / {{ $item['stock'] }} Tersedia
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis (0/{{ $item['stock'] }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-xs text-on-surface-variant font-medium">
                                Belum ada peralatan yang disewa pada bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Recent Orders Table -->
    <section class="bg-surface-container-low rounded-xl border border-outline-variant/30 overflow-hidden shadow-sm">
        <div
            class="px-6 py-4 border-b border-outline-variant/30 flex justify-between items-center bg-surface-container-low">
            <h3 class="font-bold text-base text-primary">Sewa Terbaru</h3>
            <a href="{{ route('admin.penyewa') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua
                Sewa</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[850px]">
                <thead>
                    <tr class="bg-surface-container/40 border-b border-outline-variant/20">
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">
                            Penyewa</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Barang
                        </th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Masa
                            Sewa</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Status
                        </th>
                        <th
                            class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-right">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-surface-container/20 transition-colors group">
                            <td class="px-6 py-4.5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($order->nama_penyewa, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-on-surface leading-tight">
                                            {{ $order->nama_penyewa }}</p>
                                        <p class="text-[11px] text-on-surface-variant mt-0.5">ID:
                                            #{{ $order->kode_sewa }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4.5">
                                <div class="flex items-center gap-3 min-w-[200px]">
                                    <div
                                        class="w-9 h-9 bg-surface-container-high/40 rounded-lg flex items-center justify-center shrink-0 border border-outline-variant/10">
                                        <span class="material-symbols-outlined text-primary text-lg">
                                            @if ($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama ?? ''), 'tenda'))
                                                tent
                                            @elseif($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama ?? ''), 'tas'))
                                                backpack
                                            @else
                                                inventory_2
                                            @endif
                                        </span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm text-on-surface font-medium truncate">
                                            {{ $order->products->pluck('nama')->implode(', ') }}</p>
                                        <p class="text-[11px] text-on-surface-variant mt-0.5 truncate">Cabang
                                            {{ $order->cabang }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4.5 whitespace-nowrap">
                                <div class="text-xs">
                                    <p class="font-semibold text-on-surface">{{ $order->tgl_sewa->format('d M') }} ({{ $order->jam_sewa ?: '12:00' }}) -
                                        {{ $order->tgl_kembali->format('d M Y') }} ({{ $order->jam_kembali ?: '12:00' }})</p>
                                    <p class="text-on-surface-variant text-[11px] mt-0.5">{{ $order->durasi_sewa }}
                                        Hari</p>
                                </div>
                            </td>
                            <td class="px-6 py-4.5 whitespace-nowrap">
                                @php $lateInfo = $order->getLatenessInfo(); @endphp
                                @if ($lateInfo['is_late'])
                                    <span
                                        class="px-2.5 py-1 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 uppercase tracking-wide animate-pulse" title="{{ $lateInfo['text'] }}">
                                        ⚠️ {{ $lateInfo['text'] }}
                                    </span>
                                @elseif ($order->status === 'pending')
                                    <span
                                        class="px-2.5 py-1 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase tracking-wide">Pending</span>
                                @elseif ($order->status === 'active')
                                    <span
                                        class="px-2.5 py-1 rounded text-[10px] font-bold bg-secondary-container/20 text-on-secondary-container border border-secondary/10 uppercase tracking-wide">Active</span>
                                @elseif ($order->status === 'completed')
                                    <span
                                        class="px-2.5 py-1 rounded text-[10px] font-bold bg-green-50 text-green-700 border border-green-200 uppercase tracking-wide">Completed</span>
                                @else
                                    <span
                                        class="px-2.5 py-1 rounded text-[10px] font-bold bg-red-50 text-red-700 border border-red-200 uppercase tracking-wide">Cancelled</span>
                                @endif
                            </td>
                            <td class="px-6 py-4.5 text-right whitespace-nowrap">
                                <div
                                    class="flex justify-end items-center md:opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->no_wa) }}"
                                        target="_blank"
                                        class="p-1.5 hover:bg-surface-container-high rounded-md text-on-surface-variant inline-flex items-center justify-center transition-colors border border-outline-variant/10"
                                        title="Hubungi WA">
                                        <span class="material-symbols-outlined text-base">chat</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-6 py-10 text-center text-xs text-on-surface-variant font-medium">Belum ada
                                sewa terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal Form Tambah Transaksi (Quick Modal) -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="showAddModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-surface-container-lowest rounded-xl shadow-xl border border-outline-variant/30 p-6 overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant/20 mb-4">
                    <h3 class="font-bold text-base text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">edit_note</span>
                        Catat Transaksi Keuangan (Kas)
                    </h3>
                    <button @click="showAddModal = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>

                <form action="{{ route('admin.keuangan.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Jenis Transaksi</label>
                        <select name="jenis" required class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white">
                            <option value="pengeluaran">Pengeluaran (Kas Keluar)</option>
                            <option value="pemasukan">Pemasukan (Kas Masuk)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Kategori</label>
                        <input type="text" name="kategori" list="kategori-dash-options" placeholder="Contoh: Operasional, Maintenance, Pembelian Alat" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                        <datalist id="kategori-dash-options">
                            <option value="Operasional"></option>
                            <option value="Perbaikan Alat"></option>
                            <option value="Pembelian Alat"></option>
                            <option value="Tambahan Kas"></option>
                            <option value="Gaji / Honor"></option>
                            <option value="Lain-lain"></option>
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" min="0" step="1000" placeholder="0" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Keterangan / Catatan</label>
                        <textarea name="keterangan" rows="3" placeholder="Deskripsi singkat..."
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant/20">
                        <button type="button" @click="showAddModal = false"
                            class="px-4 py-2 rounded-lg border border-outline-variant/60 text-xs font-bold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold uppercase tracking-wider hover:opacity-90 transition-all shadow-sm">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
