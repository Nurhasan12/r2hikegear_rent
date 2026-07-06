<div class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

    <header class="h-14 flex justify-between items-center px-8 bg-[#fafafa] shrink-0">
        <div>
            <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Manajemen Katalog</h2>
            <nav class="flex gap-1.5 items-center text-neutral-400 text-[11px] mt-0.5">
                <span>Dashboard</span>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                <span class="text-neutral-600 font-medium">Katalog Perlengkapan</span>
            </nav>
        </div>

        <div class="flex items-center gap-2">
            <button
                class="bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium px-3 py-1.5 rounded-lg flex items-center gap-1.5 active:scale-[0.98] transition-all">
                <span class="material-symbols-outlined text-sm">add</span>
                Tambah Katalog
            </button>
            <button
                class="bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium px-3 py-1.5 rounded-lg flex items-center gap-1.5 active:scale-[0.98] transition-all">
                <span class="material-symbols-outlined text-sm">add</span>
                Tambah Alat Baru
            </button>
        </div>
    </header>

    <div class="flex-1 flex flex-col overflow-hidden px-8 pb-4 min-h-0 gap-3">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 shrink-0">
            <div
                class="bg-white p-4 rounded-xl flex items-center justify-between border border-neutral-200/60 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[11px] font-medium text-neutral-400 uppercase tracking-wider">Total Item</p>
                    <h3 class="text-xl font-bold text-neutral-900 mt-0.5">156 <span
                            class="text-[11px] font-normal text-emerald-600 ml-1">↑ +5</span></h3>
                </div>
                <span class="material-symbols-outlined text-neutral-400 text-xl">inventory_2</span>
            </div>
            <div
                class="bg-white p-4 rounded-xl flex items-center justify-between border border-neutral-200/60 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[11px] font-medium text-neutral-400 uppercase tracking-wider">Sedang Disewa</p>
                    <h3 class="text-xl font-bold text-neutral-900 mt-0.5">84 <span
                            class="text-[11px] font-normal text-neutral-400 ml-1">(54% Cap.)</span></h3>
                </div>
                <span class="material-symbols-outlined text-neutral-400 text-xl">handyman</span>
            </div>
            <div
                class="bg-red-50/20 p-4 rounded-xl flex items-center justify-between border border-red-100 shadow-[0_1px_2px_rgba(0,0,0,0.01)]">
                <div>
                    <p class="text-[11px] font-medium text-red-500 uppercase tracking-wider">Stok Kritis</p>
                    <h3 class="text-xl font-bold text-red-600 mt-0.5">3 <span
                            class="text-[11px] font-normal text-red-400 ml-1">Cek Segera</span></h3>
                </div>
                <span class="material-symbols-outlined text-red-400 text-xl">warning</span>
            </div>
        </div>

        <section class="flex flex-col sm:flex-row gap-3 items-center justify-between shrink-0 bg-[#fafafa]">
            <div class="relative w-full sm:w-80">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 text-lg">search</span>
                <input
                    class="w-full pl-9 pr-4 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs placeholder:text-neutral-400 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"
                    placeholder="Cari nama Katalog, atau status..." type="text">
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <div class="flex items-center bg-white border border-neutral-200 rounded-lg px-2 py-1">
                    <span class="text-[11px] text-neutral-400 font-medium mr-1.5">Katalog:</span>
                    <select
                        class="border-none bg-transparent p-0 text-xs text-neutral-700 font-medium focus:ring-0 cursor-pointer">
                        <option>Semua Katalog</option>
                        <option>Tenda</option>
                        <option>Tas Carrier</option>
                        <option>Peralatan Masak</option>
                        <option>Sepatu Gunung</option>
                    </select>
                </div>

                <button
                    class="flex items-center gap-1.5 px-3 py-1.5 bg-white border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                    <span class="material-symbols-outlined text-base">filter_list</span>
                    <span class="text-xs font-medium">Urutkan</span>
                </button>
            </div>
        </section>

        <div
            class="flex-1 flex flex-col bg-white border border-neutral-200/60 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.01)]">

            <div class="flex-1 overflow-y-auto custom-scrollbar min-h-0">
                <table class="w-full text-left border-collapse table-fixed">
                    <thead>
                        <tr class="bg-neutral-50/75 backdrop-blur border-b border-neutral-100 sticky top-0 z-10">
                            <th class="w-[8%] px-6 py-2.5 text-xs font-medium text-neutral-400">Foto</th>
                            <th class="w-[28%] px-6 py-2.5 text-xs font-medium text-neutral-400">Nama Alat</th>
                            <th class="w-[16%] px-6 py-2.5 text-xs font-medium text-neutral-400">Katalog</th>
                            <th class="w-[12%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Stok</th>
                            <th class="w-[12%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">
                                Tersedia</th>
                            <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-right">Sewa / Hari
                            </th>
                            <th class="w-[14%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Status</th>
                            <th class="w-[8%] px-6 py-2.5 text-xs font-medium text-neutral-400 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-50">
                        <tr class="hover:bg-neutral-50/50 transition-colors group">
                            <td class="px-6 py-2">
                                <div
                                    class="w-10 h-10 rounded-lg bg-neutral-50 flex items-center justify-center overflow-hidden border border-neutral-150 shrink-0">
                                    <img class="w-full h-full object-cover"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlzq5anzf-8KSpZu3FzNH22AoGS3ByRrW3V8NHKnIyw01Is0F_hQ-hEA-MPK_HIpiL-4cJk4-bKfBK398CGC-7glTSJ3tUtyTcMQpDmnKTd6e-78whWDTgTpoc8Zk98hMg77e3MSY5lxF9fBsdZEWeJEqJan_CambibRAecm9ewPeo4Ja-ta5QOMTzUrlRoK3JF6gvTvIQt0eEStAJO2blMfS6PawsgCSF959Z9amTFXlcA_541m1s"
                                        alt="Tent">
                                </div>
                            </td>
                            <td class="px-6 py-2">
                                <p class="text-[13px] font-medium text-neutral-800 truncate">Tenda Apex 4P Ultralight
                                </p>
                                <p class="text-[10px] font-mono text-neutral-400 mt-0.5">ID: R2H-TEN-001</p>
                            </td>
                            <td class="px-6 py-2">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-neutral-100 text-neutral-600 border border-neutral-200/40 uppercase tracking-wider">Tenda</span>
                            </td>
                            <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">12</td>
                            <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">1</td>
                            <td class="px-6 py-2 text-right text-xs font-semibold text-neutral-900 font-mono">Rp 45.000
                            </td>
                            <td class="px-6 py-2 text-center">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <span class="w-1 h-1 rounded-full bg-emerald-500"></span> Tersedia
                                </span>
                            </td>
                            <td class="px-6 py-2">
                                <div
                                    class="flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        class="p-1 text-neutral-400 hover:text-neutral-900 rounded transition-colors"
                                        title="Ubah">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <button class="p-1 text-neutral-400 hover:text-red-600 rounded transition-colors"
                                        title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr class="hover:bg-neutral-50/50 transition-colors group">
                            <td class="px-6 py-2">
                                <div
                                    class="w-10 h-10 rounded-lg bg-neutral-50 flex items-center justify-center overflow-hidden border border-neutral-150 shrink-0">
                                    <img class="w-full h-full object-cover"
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB29NjwJFJPNfZscNHX5lDB9jZm_SOx0ooUwOmnDejne8lKGMNQ0b05JM_THUBgmHKy-Ian3kUSzTeX6S2NgvvqoFh-S_92AVTzQ4388XC5GCwSYOarbNHlCbdajp7se1Xlpz2m2ZZtZaZbiPRbQOMehjwB-aDE8tk-jF91HSleOD5uoNIzCvttsgge9GOBS0L_mqclMWdyM8GliEhGXp3PQnTfSl7tZbjxMlaZDgE3RZa2PbQWtR46"
                                        alt="Backpack">
                                </div>
                            </td>
                            <td class="px-6 py-2">
                                <p class="text-[13px] font-medium text-neutral-800 truncate">Osprey Aether 65L</p>
                                <p class="text-[10px] font-mono text-neutral-400 mt-0.5">ID: R2H-TAS-042</p>
                            </td>
                            <td class="px-6 py-2">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-neutral-100 text-neutral-600 border border-neutral-200/40 uppercase tracking-wider">Tas
                                    Carrier</span>
                            </td>
                            <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">8 </td>
                            <td class="px-6 py-2 text-center text-xs text-neutral-700 font-medium">4 </td>
                            <td class="px-6 py-2 text-right text-xs font-semibold text-neutral-900 font-mono">Rp 35.000
                            </td>
                            <td class="px-6 py-2 text-center">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                    <span class="w-1 h-1 rounded-full bg-amber-500"></span> Perbaikan
                                </span>
                            </td>
                            <td class="px-6 py-2">
                                <div
                                    class="flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        class="p-1 text-neutral-400 hover:text-neutral-900 rounded transition-colors"
                                        title="Ubah">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </button>
                                    <button class="p-1 text-neutral-400 hover:text-red-600 rounded transition-colors"
                                        title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="px-6 py-2.5 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                <p class="text-xs text-neutral-400">Menampilkan 1-2 dari 42 perlengkapan</p>
                <div class="flex items-center gap-1">
                    <button class="p-1.5 text-neutral-400 hover:text-neutral-800 transition-colors rounded"><span
                            class="material-symbols-outlined text-base">chevron_left</span></button>
                    <button class="px-2 py-0.5 text-xs font-semibold bg-neutral-900 text-white rounded">1</button>
                    <button class="px-2 py-0.5 text-xs text-neutral-600 hover:bg-neutral-100 rounded">2</button>
                    <button class="p-1.5 text-neutral-400 hover:text-neutral-800 transition-colors rounded"><span
                            class="material-symbols-outlined text-base">chevron_right</span></button>
                </div>
            </div>

        </div>
    </div>
</div>
