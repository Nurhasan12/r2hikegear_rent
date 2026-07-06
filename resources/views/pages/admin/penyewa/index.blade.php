@extends('layouts.admin')

@section('content')
    <div x-data="{ openModal: false, rentalId: null, returnDate: '' }" class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

        <header class="h-14 flex items-center justify-between px-8 bg-[#fafafa] shrink-0">
            <div>
                <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Active Rentals</h2>
                <p class="text-xs text-neutral-400 mt-0.5">Monitoring ongoing gear deployments</p>
            </div>
            <button
                class="flex items-center gap-1.5 px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 active:bg-neutral-100 transition-colors rounded-lg text-neutral-700">
                <span class="material-symbols-outlined text-base">sync</span>
                <span class="text-xs font-medium">Refresh</span>
            </button>
        </header>

        <section
            class="px-8 py-3 bg-[#fafafa] flex flex-col sm:flex-row gap-3 items-center justify-between shrink-0 border-b border-neutral-100">
            <div class="relative w-full sm:w-80">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 text-lg">search</span>
                <input
                    class="w-full pl-9 pr-4 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs placeholder:text-neutral-400 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"
                    placeholder="Search customer or gear..." type="text">
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <div class="flex items-center bg-white border border-neutral-200 rounded-lg px-2 py-1">
                    <span class="text-[11px] text-neutral-400 font-medium mr-1.5">Branch:</span>
                    <select
                        class="border-none bg-transparent p-0 text-xs text-neutral-700 font-medium focus:ring-0 cursor-pointer">
                        <option>All</option>
                        <option>Situbondo</option>
                        <option>Bondowoso</option>
                    </select>
                </div>

                <div class="flex bg-neutral-100 p-0.5 rounded-lg border border-neutral-200/50">
                    <button
                        class="px-3 py-1 bg-white text-neutral-800 shadow-sm rounded-md text-xs font-medium">All</button>
                    <button
                        class="px-3 py-1 text-neutral-500 hover:text-neutral-800 transition-colors text-xs font-medium">Active</button>
                    <button
                        class="px-3 py-1 text-neutral-500 hover:text-neutral-800 transition-colors text-xs font-medium">Overdue</button>
                </div>
            </div>
        </section>

        <div class="flex-1 flex flex-col overflow-hidden px-8 pb-4 pt-3 min-h-0">
            <div
                class="flex-1 flex flex-col bg-white border border-neutral-200/60 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.01)]">

                <div class="flex-1 overflow-y-auto custom-scrollbar min-h-0">
                    <table class="w-full text-left border-collapse table-fixed">
                        <thead>
                            <tr class="bg-neutral-50/75 backdrop-blur border-b border-neutral-100 sticky top-0 z-10">
                                <th class="w-[16%] px-6 py-2.5 text-xs font-medium text-neutral-400">Penyewa</th>
                                <th class="w-[18%] px-6 py-2.5 text-xs font-medium text-neutral-400">Barang</th>
                                <th class="w-[18%] px-6 py-2.5 text-xs font-medium text-neutral-400">Masa Pinjam</th>
                                <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400">Progress</th>
                                <th class="w-[10%] px-6 py-2.5 text-xs font-medium text-neutral-400">Harga</th>
                                <th class="w-[8%] px-6 py-2.5 text-xs font-medium text-neutral-400">Identitas</th>
                                <th class="w-[10%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Status</th>
                                <th class="w-[10%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-50">
                            <tr class="hover:bg-neutral-50/50 transition-colors group">
                                <td class="px-6 py-3">
                                    <p class="text-[13px] font-medium text-neutral-800 truncate">Arya Dimas</p>
                                    <p class="text-[10px] font-mono text-neutral-400 mt-0.5">#REN-78291</p>
                                </td>
                                <td class="px-6 py-3 text-[13px] font-medium text-neutral-700 truncate">Osprey Atmos AG 65
                                </td>
                                <td class="px-6 py-3 text-xs text-neutral-600">
                                    <div class="flex items-center gap-1.5 font-mono text-[11px]">
                                        <span>12 Oct</span>
                                        <span class="text-neutral-300">→</span>
                                        <span>15 Oct 2024</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 h-1 bg-neutral-100 rounded-full overflow-hidden">
                                            <div class="bg-neutral-800 h-full" style="width: 66%"></div>
                                        </div>
                                        <span class="text-[11px] text-neutral-400 font-medium whitespace-nowrap">2/3
                                            hari</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-xs font-semibold text-neutral-800 font-mono">Rp 150.000</td>
                                <td class="px-6 py-3 text-xs text-neutral-500">KTP</td>
                                <td class="px-6 py-3 text-center">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-neutral-100 text-neutral-700 border border-neutral-200/40">Active</span>
                                </td>
                                <td class="px-6 py-3">
                                    <div
                                        class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1 text-neutral-400 hover:text-neutral-900 rounded transition-colors"
                                            title="Chat WA">
                                            <span class="material-symbols-outlined text-lg">chat</span>
                                        </button>
                                        <button @click="openModal = true; rentalId = 'REN-78291'"
                                            class="p-1 text-neutral-400 hover:text-emerald-600 rounded transition-colors"
                                            title="Kembali">
                                            <span class="material-symbols-outlined text-lg">assignment_return</span>
                                        </button>
                                        <button class="p-1 text-neutral-400 hover:text-red-600 rounded transition-colors"
                                            title="Batalkan">
                                            <span class="material-symbols-outlined text-lg">cancel</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    class="px-6 py-2.5 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                    <p class="text-xs text-neutral-400">Showing 1 of 24 rentals</p>
                    <div class="flex items-center gap-1">
                        <button class="p-1.5 text-neutral-400 hover:text-neutral-800 transition-colors rounded"><span
                                class="material-symbols-outlined text-base">chevron_left</span></button>
                        <button class="px-2 py-0.5 text-xs font-semibold bg-neutral-900 text-white rounded">1</button>
                        <button class="p-1.5 text-neutral-400 hover:text-neutral-800 transition-colors rounded"><span
                                class="material-symbols-outlined text-base">chevron_right</span></button>
                    </div>
                </div>

            </div>
        </div>

        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

            <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openModal = false"></div>

            <div class="relative bg-white w-full max-w-sm rounded-xl shadow-xl border border-neutral-100 p-6 z-10"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                <div class="flex flex-col gap-4">
                    <div>
                        <h3 class="text-sm font-semibold text-neutral-900">Konfirmasi Pengembalian</h3>
                        <p class="text-xs text-neutral-400 mt-1">Masukkan tanggal pengembalian barang untuk kode sewa <span
                                class="font-mono text-neutral-700 font-medium" x-text="rentalId"></span></p>
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Tanggal Kembali</label>
                        <input type="date" x-model="returnDate"
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>

                    <div class="flex gap-2 justify-end pt-2">
                        <button @click="openModal = false" type="button"
                            class="px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 text-xs font-medium text-neutral-600 rounded-lg transition-colors">
                            Batal
                        </button>
                        <button
                            @click="alert('Simpan data id: ' + rentalId + ' pada tanggal: ' + returnDate); openModal = false;"
                            type="button"
                            class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all active:scale-[0.98]">
                            Simpan data
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
