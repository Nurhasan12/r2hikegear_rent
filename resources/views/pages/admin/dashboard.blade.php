<!-- Top Bar -->
<header
    class="h-20 bg-surface-container-lowest border-b border-outline-variant px-margin-desktop flex items-center justify-between sticky top-0 z-40">
    <div class="flex items-center gap-2 text-sm">
        <span class="text-on-surface-variant">Admin</span>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="font-semibold text-primary">Dashboard Overview</span>
    </div>
    <div class="flex items-center gap-6">
        <!-- Date Filter Form -->
        <form action="{{ route('dashboard') }}" method="GET" class="flex items-center bg-surface-container px-3 py-1.5 rounded border border-outline-variant/30 gap-2 shrink-0">
            <span class="text-[10px] text-on-surface-variant font-bold uppercase tracking-wider whitespace-nowrap">Stok per Tanggal:</span>
            <input type="date" name="date" value="{{ $targetDate }}" onchange="this.form.submit()"
                class="border border-outline-variant/60 rounded px-2 py-1 text-xs text-neutral-800 font-semibold focus:ring-1 focus:ring-primary cursor-pointer w-36 bg-white" />
        </form>

        <div class="relative group">
            <span
                class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline group-focus-within:text-primary transition-colors">search</span>
            <input
                class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded text-sm w-80 focus:ring-1 focus:ring-primary/20 transition-all placeholder:text-outline"
                placeholder="Search gear, orders..." type="text" />
        </div>
        <button
            class="relative p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors">
            <span class="material-symbols-outlined">notifications</span>
            <span
                class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface-container-lowest"></span>
        </button>
        <button
            class="bg-primary text-white text-sm font-semibold px-5 py-2.5 rounded flex items-center gap-2 hover:opacity-90 transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">add</span>
            Add New Gear
        </button>
    </div>
</header>
<div class="p-margin-desktop space-y-gutter max-w-container-max mx-auto w-full">
    <!-- Summary Analytics -->
    <section class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-primary/5 rounded text-primary">
                    <span class="material-symbols-outlined">payments</span>
                </div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Total Pendapatan</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <div class="mt-4 h-0.5 w-full bg-outline-variant/20 rounded-full">
                <div class="h-full bg-primary w-3/4 rounded-full"></div>
            </div>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-secondary/5 rounded text-secondary">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <div class="px-2 py-1 bg-surface-variant rounded text-[10px] font-bold text-on-surface-variant">AKTIF</div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Disewa pada Tanggal</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">{{ $rentedOnDate }} <span
                    class="text-sm font-normal text-on-surface-variant">Unit</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3 truncate" title="Jumlah alat disewa pada {{ \Carbon\Carbon::parse($targetDate)->format('d M Y') }}">
                Peralatan disewa pada {{ \Carbon\Carbon::parse($targetDate)->format('d M Y') }}
            </p>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-neutral-100 rounded text-neutral-800">
                    <span class="material-symbols-outlined">pending_actions</span>
                </div>
                @if ($newRequestsCount > 0)
                    <span class="flex h-2 w-2 rounded-full bg-error"></span>
                @endif
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Pengajuan Baru</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">{{ $newRequestsCount }} <span
                    class="text-xs font-bold text-error ml-1">MENUNGGU</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3">Menunggu persetujuan admin</p>
        </div>
        <div
            class="bg-surface-container-low p-6 rounded border border-outline-variant/30 hover:shadow-sm transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 bg-warning/5 rounded text-warning">
                    <span class="material-symbols-outlined">build</span>
                </div>
            </div>
            <p class="text-on-surface-variant text-[10px] font-semibold uppercase tracking-wider">Alat Diperbaiki</p>
            <h3 class="text-2xl font-bold mt-1 text-primary">{{ $repairCount }} <span
                    class="text-sm font-normal text-on-surface-variant">Unit</span></h3>
            <p class="text-[11px] text-on-surface-variant mt-3">Sedang dalam proses pemeliharaan</p>
        </div>
    </section>
    <!-- Operational Summary & Inventory Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <!-- Operational Summary Replace Chart -->
        <div class="lg:col-span-2 bg-surface-container-low rounded border border-outline-variant/30 p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h3 class="font-bold text-lg text-primary">Informasi Operasional</h3>
                    <p class="text-sm text-on-surface-variant">Metrik performa rental R2HikeGear</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">verified_user</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Audit Kebersihan</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">100%</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Steril & siap digunakan kembali</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">timer</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Efisiensi</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">Lancar</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Pengambilan & pengembalian teratur</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-lg">location_on</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest">Cabang</span>
                    </div>
                    <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                        <p class="text-2xl font-bold text-primary">2</p>
                        <p class="text-[11px] text-on-surface-variant mt-1">Situbondo & Bondowoso aktif</p>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-outline-variant/20">
                <div class="flex items-center justify-between text-xs font-medium mb-4">
                    <span class="text-on-surface-variant uppercase tracking-widest text-[10px]">Hari Terpadat</span>
                    <span class="text-primary">Kamis - Sabtu</span>
                </div>
                <div class="flex gap-1 h-12">
                    <div class="flex-1 bg-surface-container-high rounded-sm opacity-35"></div>
                    <div class="flex-1 bg-surface-container-high rounded-sm opacity-40"></div>
                    <div class="flex-1 bg-primary/20 rounded-sm"></div>
                    <div class="flex-1 bg-primary/40 rounded-sm"></div>
                    <div class="flex-1 bg-primary/60 rounded-sm"></div>
                    <div class="flex-1 bg-primary/80 rounded-sm"></div>
                    <div class="flex-1 bg-primary rounded-sm"></div>
                </div>
                <div class="flex justify-between mt-2 text-[9px] text-outline uppercase tracking-tighter">
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                    <span>Min</span>
                </div>
            </div>
        </div>
        <!-- Inventory Snapshot -->
        <div class="bg-surface-container-low rounded border border-outline-variant/30 p-6 flex flex-col">
            <h3 class="font-bold text-lg mb-6 text-primary">Status Inventaris</h3>
            <div class="space-y-6 flex-1 overflow-y-auto max-h-[280px] pr-1">
                @forelse ($inventoryStats as $stat)
                <div class="flex items-center gap-4">
                    <div class="progress-circle w-12 h-12 rounded-full flex items-center justify-center text-[10px] font-bold text-primary"
                        style="--percentage: {{ $stat['percentage'] }}">
                        {{ $stat['percentage'] }}%
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm font-bold text-on-surface">{{ $stat['nama'] }}</span>
                            <span class="text-xs text-on-surface-variant font-medium">{{ $stat['rented'] }}/{{ $stat['total'] }}</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant">Disewa dari total stok</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-on-surface-variant text-center py-4">Belum ada katalog barang.</p>
                @endforelse
            </div>
            <a href="{{ route('admin.katalog') }}"
                class="mt-6 w-full py-2.5 text-center border border-outline-variant/40 rounded text-[10px] font-bold uppercase tracking-widest text-primary hover:bg-surface-container transition-colors">
                Kelola Katalog
            </a>
        </div>
    </div>
    <!-- Recent Orders Table -->
    <section class="bg-surface-container-low rounded border border-outline-variant/30 overflow-hidden shadow-sm">
        <div class="px-8 py-6 border-b border-outline-variant/30 flex justify-between items-center">
            <h3 class="font-bold text-lg text-primary">Sewa Terbaru</h3>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.penyewa') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua Sewa</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container/30">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Penyewa</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Barang</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Masa Sewa</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            Status</th>
                        <th
                            class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant text-right">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($recentOrders as $order)
                    <tr class="hover:bg-surface-container/20 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded bg-primary-container/20 text-primary flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($order->nama_penyewa, 0, 2)) }}</div>
                                <div>
                                    <p class="text-sm font-semibold text-on-surface">{{ $order->nama_penyewa }}</p>
                                    <p class="text-[10px] text-on-surface-variant">ID: #{{ $order->kode_sewa }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-surface-container-high/50 rounded flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-primary text-xl">
                                        @if($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama), 'tenda'))
                                            tent
                                        @elseif($order->products->first() && str_contains(strtolower($order->products->first()->katalog->nama), 'tas'))
                                            backpack
                                        @else
                                            inventory_2
                                        @endif
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm text-on-surface truncate">{{ $order->products->pluck('nama')->implode(', ') }}</p>
                                    <p class="text-[10px] text-on-surface-variant truncate">Cabang {{ $order->cabang }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="text-xs">
                                <p class="font-medium text-on-surface">{{ $order->tgl_sewa->format('d M') }} - {{ $order->tgl_kembali->format('d M Y') }}</p>
                                <p class="text-on-surface-variant text-[10px]">{{ $order->durasi_sewa }} Hari</p>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            @if ($order->status === 'pending')
                                <span class="px-3 py-1 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-100 uppercase">Pending</span>
                            @elseif ($order->status === 'active')
                                <span class="px-3 py-1 rounded text-[10px] font-bold bg-secondary-container/30 text-on-secondary-container uppercase">Active</span>
                            @elseif ($order->status === 'completed')
                                <span class="px-3 py-1 rounded text-[10px] font-bold bg-green-50 text-green-700 uppercase border border-green-100">Completed</span>
                            @else
                                <span class="px-3 py-1 rounded text-[10px] font-bold bg-red-50 text-red-700 uppercase border border-red-100">Cancelled</span>
                            @endif
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->no_wa) }}" target="_blank"
                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"
                                    title="Hubungi WA"><span
                                        class="material-symbols-outlined text-lg">chat</span></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-8 text-center text-xs text-on-surface-variant">Belum ada sewa terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
