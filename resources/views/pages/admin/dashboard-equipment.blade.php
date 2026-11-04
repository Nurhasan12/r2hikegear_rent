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

