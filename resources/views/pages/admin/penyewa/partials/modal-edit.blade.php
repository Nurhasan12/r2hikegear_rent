<!-- MODAL EDIT PENYEWA -->
<div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

    <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openEditModal = false"></div>

    <div class="relative bg-white w-full max-w-xl rounded-xl shadow-xl border border-neutral-100 p-6 z-10 max-h-[90vh] overflow-y-auto"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

        <form :action="editActionUrl" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="flex justify-between items-center shrink-0 pb-3 border-b border-neutral-100">
                <div>
                    <h3 class="text-sm font-semibold text-neutral-900">Edit Data Penyewa</h3>
                    <p class="text-[10px] text-neutral-400 font-mono mt-0.5"
                        x-text="'KODE: #' + editSewa.kode_sewa"></p>
                </div>
                <button type="button" @click="openEditModal = false"
                    class="text-neutral-400 hover:text-neutral-600">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Nama Penyewa</label>
                    <input type="text" name="nama_penyewa" x-model="editSewa.nama_penyewa" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">No. WhatsApp (Tanpa +62 / 0
                        depan)</label>
                    <div class="flex items-center">
                        <span
                            class="bg-neutral-100 px-3 py-1.5 border border-neutral-200 border-r-0 rounded-l-lg text-xs text-neutral-500 font-mono">+62</span>
                        <input type="text" name="no_wa" x-model="editSewa.no_wa" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-r-lg text-xs font-mono text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Instagram</label>
                    <div class="flex items-center">
                        <span
                            class="bg-neutral-100 px-3 py-1.5 border border-neutral-200 border-r-0 rounded-l-lg text-xs text-neutral-500 font-mono">@</span>
                        <input type="text" name="instagram" x-model="editSewa.instagram"
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-r-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Jaminan Dokumen</label>
                    <select name="jaminan" x-model="editSewa.jaminan" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                        <option value="KTP">KTP</option>
                        <option value="SIM">SIM</option>
                        <option value="Kartu Mahasiswa">Kartu Mahasiswa</option>
                        <option value="Kartu Pelajar">Kartu Pelajar</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Cabang</label>
                    <select name="cabang" x-model="editSewa.cabang" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                        <option value="Situbondo">Situbondo</option>
                        <option value="Bondowoso">Bondowoso</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Status</label>
                    <select name="status" x-model="editSewa.status" required
                        class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                        <option value="pending">Pending Request</option>
                        <option value="booking">Booking</option>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Sewa</label>
                        <input type="date" name="tgl_sewa" x-model="editSewa.tgl_sewa_raw" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1">Jam Sewa</label>
                        <input type="time" name="jam_sewa" x-model="editSewa.jam_sewa" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Kembali</label>
                        <input type="date" name="tgl_kembali" x-model="editSewa.tgl_kembali_raw" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-neutral-400 mb-1">Jam Kembali</label>
                        <input type="time" name="jam_kembali" x-model="editSewa.jam_kembali" required
                            class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                    </div>
                </div>

                <!-- Conditional active/completed fields -->
                <template x-if="editSewa.status === 'active' || editSewa.status === 'completed'">
                    <div
                        class="col-span-1 sm:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-3 border-t border-neutral-100 pt-3">
                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Ambil
                                Aktual</label>
                            <input type="date" name="tgl_diambil" x-model="editSewa.tgl_diambil_raw"
                                :required="editSewa.status === 'active' || editSewa.status === 'completed'"
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Jam Ambil
                                Aktual</label>
                            <input type="time" name="jam_diambil" x-model="editSewa.jam_diambil"
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Nama
                                Pengambil</label>
                            <input type="text" name="nama_pengambil" x-model="editSewa.nama_pengambil"
                                :required="editSewa.status === 'active' || editSewa.status === 'completed'"
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all"
                                placeholder="Nama pengambil barang" />
                        </div>
                    </div>
                </template>

                <!-- Conditional completed fields -->
                <template x-if="editSewa.status === 'completed'">
                    <div class="col-span-1 sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-neutral-100 pt-3">
                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Kembali
                                Aktual</label>
                            <input type="date" name="tgl_dikembalikan" x-model="editSewa.tgl_dikembalikan_raw"
                                :required="editSewa.status === 'completed'"
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Jam Kembali
                                Aktual</label>
                            <input type="time" name="jam_dikembalikan" x-model="editSewa.jam_dikembalikan"
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>
                    </div>
                </template>

                <!-- Daftar Barang Rented Editor -->
                <div class="col-span-1 sm:col-span-2 border-t border-neutral-100 pt-3">
                    <label class="block text-[11px] font-medium text-neutral-400 mb-2">Daftar Barang Sewa</label>
                    <div class="space-y-2">
                        <template x-for="(item, index) in editSewa.products" :key="index">
                            <div
                                class="flex items-center gap-2 bg-neutral-50 p-2 rounded-lg border border-neutral-100">
                                <!-- Select Product -->
                                <div class="flex-1">
                                    <select :name="'items[' + index + '][product_id]'" x-model="item.product_id"
                                        required
                                        class="w-full px-2 py-1 bg-white border border-neutral-200 rounded-md text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all">
                                        <option value="">-- Pilih Barang --</option>
                                        <template x-for="p in availableProducts" :key="p.id">
                                            <option :value="p.id" :selected="p.id == item.product_id"
                                                x-text="p.nama + ' (Rp ' + new Intl.NumberFormat('id-ID').format(p.harga_sewa) + '/hari)'">
                                            </option>
                                        </template>
                                    </select>
                                </div>
                                <!-- Quantity -->
                                <div class="w-20">
                                    <input type="number" :name="'items[' + index + '][qty]'" x-model="item.qty"
                                        min="1" required
                                        class="w-full px-2 py-1 bg-white border border-neutral-200 rounded-md text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all text-center"
                                        placeholder="Qty" />
                                </div>
                                <!-- Delete Button -->
                                <button type="button" @click="editSewa.products.splice(index, 1)"
                                    class="p-1 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-md transition-colors flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="editSewa.products.push({ product_id: '', qty: 1 })"
                        class="mt-2 text-xs font-semibold text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">add_circle</span>
                        Tambah Barang
                    </button>
                </div>
            </div>

            <div class="text-xs">
                <label class="block text-[11px] font-medium text-neutral-400 mb-1">Alamat Penyewa</label>
                <textarea name="alamat" x-model="editSewa.alamat" required rows="3"
                    class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all resize-none"></textarea>
            </div>

            <div class="flex gap-2 justify-end pt-3 border-t border-neutral-100">
                <button @click="openEditModal = false" type="button"
                    class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 text-xs font-semibold text-neutral-600 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-semibold rounded-lg transition-all active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
