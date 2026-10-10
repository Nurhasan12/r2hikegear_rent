<!-- MODAL SERAH TERIMA (AKTIFKAN SEWA) -->
<div x-show="openActivateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

    <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openActivateModal = false"></div>

    <div class="relative bg-white w-full max-w-sm rounded-xl shadow-xl border border-neutral-100 p-6 z-10"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

        <form :action="activateActionUrl" method="POST" class="flex flex-col gap-4"
            @submit="
          let inputNama = $el.querySelector('[name=\'nama_pengambil\']');
          let inputTgl = $el.querySelector('[name=\'tgl_diambil\']');
          
          let namaPengambil = inputNama ? inputNama.value.trim() : '';
          let tglDiambil = inputTgl ? inputTgl.value : '';

          if (namaPengambil && tglDiambil) {
              let namaPelanggan = detailSewa.nama_penyewa || 'Pelanggan';
              let kodeSewa = rentalId;
              let tglkmb = detailSewa.tgl_kembali;
              
              let pesanText = `Halo kak ${namaPelanggan},\n\n` +
                              `Pesanan sewa Anda dengan Kode: *${kodeSewa}* telah resmi *AKTIF*.\n` +
                              `Barang telah diambil oleh: *${namaPengambil}*\n` +
                              `Pada tanggal: ${tglDiambil}.\n\n` +
                              `Pengembalian Barang pada tanggal: *${tglkmb}*\n` +
                              `Jangan sampai terlambat ya! 😊\n\n` +
                              `Terima kasih telah menggunakan layanan kami!`;

              let urlWa = 'https://wa.me/62' + detailSewa.no_wa + '?text=' + encodeURIComponent(pesanText);
              window.open(urlWa, '_blank');
          }
      ">
            @csrf
            <div>
                <h3 class="text-sm font-semibold text-neutral-900">Serah Terima (Aktifkan Sewa)</h3>
                <p class="text-xs text-neutral-400 mt-1">Masukkan tanggal pengambilan barang untuk kode sewa <span
                        class="font-mono text-neutral-700 font-medium" x-text="rentalId"></span></p>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Tanggal Ambil Aktual</label>
                    <input type="date" name="tgl_diambil" :value="pickupDate" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Jam Ambil Aktual</label>
                    <input type="time" name="jam_diambil" value="{{ date('H:i') }}" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-medium text-neutral-400 mb-1.5">Nama
                    Penerima/Pengambil</label>
                <input type="text" name="nama_pengambil" required
                    placeholder="Nama orang yang mengambil barang"
                    class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
            </div>

            <div class="flex gap-2 justify-end pt-2">
                <button @click="openActivateModal = false" type="button"
                    class="px-3 py-1.5 border border-neutral-200 hover:bg-neutral-50 text-xs font-medium text-neutral-600 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all active:scale-[0.98]">
                    Aktifkan Sewa
                </button>
            </div>
        </form>
    </div>
</div>
