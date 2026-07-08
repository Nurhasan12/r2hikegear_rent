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

        <!-- Add New Gear button icon-only on mobile -->
        {{-- <div class="flex md:hidden items-center gap-2">
            <button
                class="bg-primary text-white p-2 rounded-lg hover:opacity-90 transition-all shadow-sm flex items-center justify-center"
                aria-label="Add Gear">
                <span class="material-symbols-outlined text-xl">add</span>
            </button>
        </div> --}}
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

    </div>
</header>

<div class="p-4 md:p-8 space-y-6 md:space-y-8 max-w-container-max mx-auto w-full">
    <!-- Summary Analytics -->
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-primary/5 rounded-lg text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">payments</span>
                    </div>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Total Pendapatan</p>
                <h3 class="text-2xl font-bold mt-1 text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-6 h-1 w-full bg-outline-variant/20 rounded-full overflow-hidden">
                <div class="h-full bg-primary w-3/4 rounded-full"></div>
            </div>
        </div>

        <!-- Card 2 -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-secondary/5 rounded-lg text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">shopping_cart</span>
                    </div>
                    <span
                        class="px-2 py-0.5 bg-surface-variant rounded text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Aktif</span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Disewa pada Tanggal</p>
                <h3 class="text-2xl font-bold mt-1 text-primary">
                    {{ $rentedOnDate }} <span class="text-sm font-normal text-on-surface-variant">Unit</span>
                </h3>
            </div>
            <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2 truncate"
                title="Jumlah alat disewa pada {{ \Carbon\Carbon::parse($targetDate)->format('d M Y') }}">
                Peralatan disewa pada {{ \Carbon\Carbon::parse($targetDate)->format('d M Y') }}
            </p>
        </div>

        <!-- Card 3 -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-neutral-100 rounded-lg text-neutral-800 flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">pending_actions</span>
                    </div>
                    @if ($newRequestsCount > 0)
                        <span class="flex h-2 w-2 rounded-full bg-error animate-pulse"></span>
                    @endif
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Pengajuan Baru</p>
                <h3 class="text-2xl font-bold mt-1 text-primary">
                    {{ $newRequestsCount }} <span
                        class="text-xs font-bold text-error ml-1 bg-error/10 px-1.5 py-0.5 rounded">MENUNGGU</span>
                </h3>
            </div>
            <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2">Menunggu persetujuan
                admin</p>
        </div>

        <!-- Card 4 -->
        <div
            class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2.5 bg-warning/5 rounded-lg text-warning flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">build</span>
                    </div>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Total Alat</p>
                <h3 class="text-2xl font-bold mt-1 text-primary">
                    {{ $totalproductStock }} <span class="text-sm font-normal text-on-surface-variant">Unit</span>
                </h3>
            </div>
            {{-- <p class="text-xs text-on-surface-variant mt-6 border-t border-outline-variant/20 pt-2">Sedang dalam
                pemeliharaan</p> --}}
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
                        <p class="text-[11px] text-on-surface-variant leading-tight">Steril & siap digunakan</p>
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
                        <p class="text-[11px] text-on-surface-variant leading-tight">Situbondo & Bondowoso</p>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-6 border-t border-outline-variant/20">
                <div class="flex items-center justify-between text-xs font-medium mb-3">
                    <span class="text-on-surface-variant uppercase tracking-wider text-[10px] font-bold">Hari
                    </span>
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
                            <!-- Modernized Circle Metric via Inline Gradient Style -->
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
                                            @if ($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama), 'tenda'))
                                                tent
                                            @elseif($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama), 'tas'))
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
                                    <p class="font-semibold text-on-surface">{{ $order->tgl_sewa->format('d M') }} -
                                        {{ $order->tgl_kembali->format('d M Y') }}</p>
                                    <p class="text-on-surface-variant text-[11px] mt-0.5">{{ $order->durasi_sewa }}
                                        Hari</p>
                                </div>
                            </td>
                            <td class="px-6 py-4.5 whitespace-nowrap">
                                @if ($order->status === 'pending')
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
</div>
