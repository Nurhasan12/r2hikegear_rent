<!-- Main Content -->
@extends('layouts.admin')

@section('content')
    <div class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

        <!-- Header: Minimalis & Tanpa Border Bawah Kasar -->
        <header class="h-14 flex items-center justify-between px-8 bg-[#fafafa] shrink-0">
            <div>
                <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Pengajuan Sewa Baru</h2>
                <p class="text-xs text-neutral-400 mt-0.5">Menunggu konfirmasi ketersediaan barang</p>
            </div>
            <div class="flex items-center gap-5">
                <div class="relative cursor-pointer hover:bg-neutral-100 p-1.5 rounded-full transition-colors">
                    <span class="material-symbols-outlined text-neutral-700 text-xl">notifications</span>
                    <span class="absolute top-1 right-1 bg-neutral-900 w-1.5 h-1.5 rounded-full"></span>
                </div>
                <div class="h-4 w-px bg-neutral-200"></div>
                <div class="flex items-center gap-1.5">
                    <span class="text-xs text-neutral-400">Sortir:</span>
                    <select
                        class="border-none bg-transparent text-xs p-0 text-neutral-800 font-medium focus:ring-0 cursor-pointer">
                        <option>Terbaru</option>
                        <option>Prioritas</option>
                    </select>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden px-8 pb-6 min-h-0">

            <!-- Table Container: Tanpa border luar kasar, menggunakan efek bayangan tipis modern -->
            <div
                class="flex-1 flex flex-col bg-white border border-neutral-150 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.02),0_1px_2px_rgba(0,0,0,0.04)]">

                <!-- Wrapper Scroll -->
                <div class="flex-1 overflow-y-auto custom-scrollbar min-h-0">
                    <table class="w-full text-left border-collapse table-fixed">
                        <thead>
                            <tr class="bg-neutral-50/75 backdrop-blur border-b border-neutral-100 sticky top-0 z-10">
                                <th class="w-[16%] px-6 py-3 text-xs font-medium text-neutral-500">Nama Pelanggan</th>
                                <th class="w-[14%] px-6 py-3 text-xs font-medium text-neutral-500">No. WhatsApp</th>
                                <th class="w-[20%] px-6 py-3 text-xs font-medium text-neutral-500">Barang</th>
                                <th class="w-[8%] px-6 py-3 text-xs font-medium text-neutral-500">Jaminan</th>
                                <th class="w-[12%] px-6 py-3 text-xs font-medium text-neutral-500">Tgl Sewa</th>
                                <th class="w-[12%] px-6 py-3 text-xs font-medium text-neutral-500">Kembali</th>
                                <th class="w-[10%] px-6 py-3 text-xs font-medium text-neutral-500 text-right">Total</th>
                                <th class="w-[8%] px-6 py-3 text-xs font-medium text-neutral-500 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-50">
                            <!-- Row 1 -->
                            <tr class="hover:bg-neutral-50/50 transition-colors">
                                <td class="px-6 py-3">
                                    <p class="text-[13px] font-medium text-neutral-800 truncate">Aris Setiawan</p>
                                    <p class="text-[10px] text-neutral-400 font-mono">08:30 WIB</p>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500 font-mono truncate">+62 812-3456-7890</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2 truncate">
                                        <span class="text-[13px] text-neutral-800 font-normal truncate">Tenda 4P
                                            Consina</span>
                                        <span
                                            class="text-[10px] bg-neutral-100 text-neutral-600 px-1.5 py-0.5 rounded font-medium shrink-0">2x</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500">KTP</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">12 Mei 2024</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">15 Mei 2024</td>
                                <td class="px-6 py-3 text-[13px] font-semibold text-neutral-900 text-right font-mono">Rp
                                    450.000</td>
                                <td class="px-6 py-3">
                                    <div
                                        class="flex items-center justify-center gap-1 opacity-40 hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1 text-neutral-500 hover:text-neutral-900 rounded transition-colors"
                                            title="Hubungi">
                                            <span class="material-symbols-outlined text-lg">chat</span>
                                        </button>
                                        <button
                                            class="p-1 text-neutral-500 hover:text-emerald-600 rounded transition-colors"
                                            title="Konfirmasi">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-neutral-50/50 transition-colors">
                                <td class="px-6 py-3">
                                    <p class="text-[13px] font-medium text-neutral-800 truncate">Maya Puspita</p>
                                    <p class="text-[10px] text-neutral-400 font-mono">09:15 WIB</p>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500 font-mono truncate">+62 857-8899-2211</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2 truncate">
                                        <span class="text-[13px] text-neutral-800 font-normal truncate">Carrier Osprey
                                            65L</span>
                                        <span
                                            class="text-[10px] bg-neutral-100 text-neutral-600 px-1.5 py-0.5 rounded font-medium shrink-0">1x</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500">SIM</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">13 Mei 2024</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">18 Mei 2024</td>
                                <td class="px-6 py-3 text-[13px] font-semibold text-neutral-900 text-right font-mono">Rp
                                    625.000</td>
                                <td class="px-6 py-3">
                                    <div
                                        class="flex items-center justify-center gap-1 opacity-40 hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1 text-neutral-500 hover:text-neutral-900 rounded transition-colors"
                                            title="Hubungi">
                                            <span class="material-symbols-outlined text-lg">chat</span>
                                        </button>
                                        <button
                                            class="p-1 text-neutral-500 hover:text-emerald-600 rounded transition-colors"
                                            title="Konfirmasi">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-neutral-50/50 transition-colors">
                                <td class="px-6 py-3">
                                    <p class="text-[13px] font-medium text-neutral-800 truncate">Robby Pratama</p>
                                    <p class="text-[10px] text-neutral-400 font-mono">10:02 WIB</p>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500 font-mono truncate">+62 821-0099-3344</td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2 truncate">
                                        <span class="text-[13px] text-neutral-800 font-normal truncate">Matras &amp;
                                            Sleeping Bag</span>
                                        <span
                                            class="text-[10px] bg-neutral-100 text-neutral-600 px-1.5 py-0.5 rounded font-medium shrink-0">4x</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-500">KTP</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">14 Mei 2024</td>
                                <td class="px-6 py-3 text-xs text-neutral-500 truncate">16 Mei 2024</td>
                                <td class="px-6 py-3 text-[13px] font-semibold text-neutral-900 text-right font-mono">Rp
                                    160.000</td>
                                <td class="px-6 py-3">
                                    <div
                                        class="flex items-center justify-center gap-1 opacity-40 hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1 text-neutral-500 hover:text-neutral-900 rounded transition-colors"
                                            title="Hubungi">
                                            <span class="material-symbols-outlined text-lg">chat</span>
                                        </button>
                                        <button
                                            class="p-1 text-neutral-500 hover:text-emerald-600 rounded transition-colors"
                                            title="Konfirmasi">
                                            <span class="material-symbols-outlined text-lg">check_circle</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Pagination: Bersih & Minimalis -->
                <div
                    class="px-6 py-3 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                    <p class="text-xs text-neutral-400">Menampilkan 4 dari 5 Pengajuan</p>
                    <div class="flex gap-1">
                        <button
                            class="px-2.5 py-1 text-xs text-neutral-400 hover:text-neutral-800 disabled:opacity-30 transition-colors"
                            disabled>Sebelumnya</button>
                        <button
                            class="px-2.5 py-1 text-xs text-neutral-600 hover:text-neutral-900 transition-colors">Selanjutnya</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
