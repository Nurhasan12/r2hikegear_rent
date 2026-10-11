<!-- MODAL KONFIRMASI PENGEMBALIAN -->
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

        <form :action="returnActionUrl" method="POST" class="flex flex-col gap-4"
            @submit="
        let inputTgl = $el.querySelector('[name=\'tgl_dikembalikan\']');
        let tglDikembalikan = inputTgl ? inputTgl.value : '';

        if (tglDikembalikan) {
            let namaPelanggan = detailSewa.nama_penyewa || 'Pelanggan';
            let kodeSewa = rentalId;
            
            let pesanText = `Halo kak ${namaPelanggan},\n\n` +
                            `Terima kasih! Pesanan sewa Anda dengan Kode: *${kodeSewa}* dinyatakan telah *SELESAI*.\n` +
                            `Barang telah dikembalikan dan diterima oleh admin pada tanggal: *${tglDikembalikan}*.\n\n` +
                            `Kami tunggu orderan Anda selanjutnya! 😊`;

            let urlWa = 'https://wa.me/62' + detailSewa.no_wa + '?text=' + encodeURIComponent(pesanText);
            window.open(urlWa, '_blank');
        }
    ">
            @csrf
            <div>
                <h3 class="text-sm font-semibold text-neutral-900">Konfirmasi Pengembalian</h3>
                <p class="text-xs text-neutral-400 mt-1">Masukkan tanggal pengembalian barang untuk kode sewa <span
                        class="font-mono text-neutral-700 font-medium" x-text="rentalId"></span></p>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Tanggal Kembali Aktual</label>
                    <input type="date" name="tgl_dikembalikan" x-model="returnDate" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Jam Kembali Aktual</label>
                    <input type="time" name="jam_dikembalikan" value="{{ date('H:i') }}" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Status Pencucian Alat</label>
                <select name="mode_cuci" required
                    class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                    <option value="auto">🧺 Masuk Proses Cuci (Otomatis Ready H+1)</option>
                    <option value="direct_ready">✨ Langsung Ready Stock (Sudah Bersih)</option>
                </select>
            </div>

            <div class="flex gap-2 justify-end pt-2">
                <button @click="openModal = false" type="button"
                    class="px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 text-xs font-medium text-neutral-600 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all active:scale-[0.98]">
                    Simpan Data
                </button>
            </div>
        </form>

    </div>
</div>
