<!-- MODAL DETAILS -->
<div x-show="openDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
    style="display: none;">
    <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openDetailModal = false"></div>
    <div
        class="relative bg-white w-full max-w-xl rounded-xl shadow-xl border border-neutral-150 p-6 z-10 max-h-[90vh] overflow-y-auto flex flex-col">
        <div class="flex justify-between items-center mb-4 shrink-0 pb-3 border-b border-neutral-100">
            <div>
                <h3 class="text-sm font-semibold text-neutral-900">Detail Penyewaan</h3>
                <p class="text-[10px] text-neutral-400 font-mono mt-0.5"
                    x-text="'KODE: #' + detailSewa.kode_sewa"></p>
            </div>
            <button type="button" @click="openDetailModal = false"
                class="text-neutral-400 hover:text-neutral-600">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>

        <div class="space-y-4 text-xs">
            <!-- Status tag -->
            <div class="flex items-center gap-2">
                <span class="text-neutral-400 font-medium">Status:</span>
                <template x-if="detailSewa.status === 'booking'">
                    <span
                        class="px-2 py-0.5 rounded font-semibold bg-amber-50 text-amber-700 border border-amber-100">Booking</span>
                </template>
                <template x-if="detailSewa.status === 'active'">
                    <span
                        class="px-2 py-0.5 rounded font-semibold bg-blue-50 text-blue-700 border border-blue-100">Active</span>
                </template>
                <template x-if="detailSewa.status === 'completed'">
                    <span
                        class="px-2 py-0.5 rounded font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">Completed</span>
                </template>
                <template x-if="detailSewa.status === 'cancelled'">
                    <span
                        class="px-2 py-0.5 rounded font-semibold bg-red-50 text-red-700 border border-red-100">Cancelled</span>
                </template>
            </div>

            <!-- Grid Details -->
            <div class="grid grid-cols-2 gap-4 bg-neutral-50 p-4 rounded-lg border border-neutral-100">
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Nama Penyewa</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.nama_penyewa"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">No. WhatsApp</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="'+62 ' + detailSewa.no_wa"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Instagram</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="'@' + detailSewa.instagram"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Dokumen Jaminan
                    </p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.jaminan"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Cabang Pengambilan
                    </p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="'Cabang ' + detailSewa.cabang"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Durasi</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.durasi_sewa + ' Hari'">
                    </p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal & Jam Sewa</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_sewa + (detailSewa.jam_sewa ? ' (' + detailSewa.jam_sewa + ')' : '')"></p>
                </div>
                <div>
                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal & Jam Kembali</p>
                    <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_kembali + (detailSewa.jam_kembali ? ' (' + detailSewa.jam_kembali + ')' : '')"></p>
                </div>
                <template x-if="detailSewa.tgl_diambil && detailSewa.tgl_diambil !== '-'">
                    <div class="col-span-2 border-t border-neutral-200/50 pt-2 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal & Jam Pengambilan Aktual</p>
                            <p class="font-bold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_diambil + (detailSewa.jam_diambil && detailSewa.jam_diambil !== '-' ? ' (' + detailSewa.jam_diambil + ')' : '')"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Nama
                                Penerima/Pengambil</p>
                            <p class="font-bold text-neutral-800 mt-0.5" x-text="detailSewa.nama_pengambil"></p>
                        </div>
                    </div>
                </template>
                <template x-if="detailSewa.status === 'completed'">
                    <div class="col-span-2 border-t border-neutral-200/50 pt-2">
                        <p class="text-[10px] text-emerald-600 font-medium uppercase tracking-wider">Tanggal & Jam Dikembalikan Aktual</p>
                        <p class="font-bold text-emerald-700 mt-0.5" x-text="detailSewa.tgl_dikembalikan + (detailSewa.jam_dikembalikan && detailSewa.jam_dikembalikan !== '-' ? ' (' + detailSewa.jam_dikembalikan + ')' : '')"></p>
                    </div>
                </template>
            </div>

            <!-- Alamat -->
            <div>
                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Alamat Penyewa</p>
                <p class="text-neutral-700 mt-1 bg-neutral-50 p-3 rounded-lg border border-neutral-100"
                    x-text="detailSewa.alamat"></p>
            </div>

            <!-- Daftar Alat Rented -->
            <div>
                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider mb-2">Peralatan Yang
                    Disewa</p>
                <div class="border border-neutral-100 rounded-lg overflow-hidden divide-y divide-neutral-50">
                    <template x-for="item in detailSewa.products">
                        <div class="flex justify-between items-center p-3 bg-neutral-50/50">
                            <div>
                                <p class="font-medium text-neutral-800" x-text="item.nama"></p>
                                <p class="text-[10px] text-neutral-400 mt-0.5"
                                    x-text="item.qty + 'x @ Rp ' + item.harga_unit"></p>
                            </div>
                            <span class="font-semibold text-neutral-900 font-mono"
                                x-text="'Rp ' + item.subtotal"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Total -->
            <div class="flex justify-between items-center border-t border-neutral-150 pt-4 mt-2">
                <span class="text-sm font-semibold text-neutral-700">Total Harga Sewa</span>
                <span class="text-lg font-bold text-neutral-900 font-mono"
                    x-text="'Rp ' + detailSewa.total_harga"></span>
            </div>
        </div>

        <div
            class="flex flex-col sm:flex-row items-center justify-between mt-6 pt-4 border-t border-neutral-100 gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Hubungi WA -->
                <a :href="'https://wa.me/' + detailSewa.no_wa" target="_blank"
                    class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 text-xs font-semibold text-neutral-700 rounded-lg flex items-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-sm">chat</span>
                    Hubungi WA
                </a>

                <!-- Edit Button inside Detail Modal -->
                <button type="button" @click="showEdit(detailSewa); openDetailModal = false"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all shadow-sm">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Penyewa
                </button>

                <!-- Serah Terima (Only if booking status) -->
                <template x-if="detailSewa.status === 'booking'">
                    <button type="button"
                        @click="openActivateModal = true; rentalId = detailSewa.kode_sewa; activateActionUrl = '{{ url('admin/penyewa') }}/' + detailSewa.id + '/activate'; openDetailModal = false"
                        class="px-4 py-2 bg-primary hover:bg-neutral-800 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-sm">handshake</span>
                        Serah Terima (Aktifkan)
                    </button>
                </template>

                <!-- Return Button (Only if active status) -->
                <template x-if="detailSewa.status === 'active'">
                    <button type="button"
                        @click="openModal = true; rentalId = detailSewa.kode_sewa; returnActionUrl = '{{ url('admin/penyewa') }}/' + detailSewa.id + '/return'; openDetailModal = false"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all shadow-sm">
                        <span class="material-symbols-outlined text-sm">assignment_return</span>
                        Kembalikan Alat
                    </button>
                </template>

                <!-- Finish Washing Button (If completed status & status_cuci === 'proses_cuci') -->
                <template x-if="detailSewa.status === 'completed' && detailSewa.status_cuci === 'proses_cuci'">
                    <form :action="'{{ url('admin/penyewa') }}/' + detailSewa.id + '/finish-washing'" method="POST"
                        class="inline">
                        @csrf
                        <button type="submit"
                            onclick="return confirm('Apakah Anda yakin ingin menyelesaikan proses pencucian barang ini lebih awal?');"
                            class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all shadow-sm">
                            <span class="material-symbols-outlined text-sm">soap</span>
                            Selesai Cuci (Masuk Stok Ready)
                        </button>
                    </form>
                </template>

                <!-- Cancel Button (If active or booking status) -->
                <template x-if="detailSewa.status === 'active' || detailSewa.status === 'booking'">
                    <form :action="'{{ url('admin/penyewa') }}/' + detailSewa.id + '/cancel'" method="POST"
                        class="inline">
                        @csrf
                        <button type="submit"
                            @click="

        if (!confirm('Apakah Anda yakin ingin membatalkan penyewaan ini?')) {
            $event.preventDefault(); // Batalkan submit jika klik Cancel
            return false;
        }

        let nama = detailSewa.nama_penyewa || 'Pelanggan';
        let kodeSewa = detailSewa.kode_sewa || detailSewa.id || '-';
        
        let pesanText = `Halo Kak ${nama},\n\n` +
                        `Pesanan sewa Anda dengan Kode: *${kodeSewa}* telah *DIBATALKAN*.\n\n` +
                        `Jika ada pertanyaan lebih lanjut terkait Sewa, silakan hubungi kami kembali melalui nomor ini.\n\n` +
                        `Terima kasih.`;

        let urlWa = 'https://wa.me/62' + detailSewa.no_wa + '?text=' + encodeURIComponent(pesanText);
        window.open(urlWa, '_blank');
    "
                            class="px-4 py-2 bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all">
                            <span class="material-symbols-outlined text-sm">cancel</span>
                            Batalkan Sewa
                        </button>
                    </form>
                </template>
            </div>

            <button type="button" @click="openDetailModal = false"
                class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all shrink-0">
                Tutup
            </button>
        </div>
    </div>
</div>
