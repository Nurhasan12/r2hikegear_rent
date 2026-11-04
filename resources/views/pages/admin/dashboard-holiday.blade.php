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

