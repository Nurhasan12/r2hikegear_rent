    <!-- Modal Form Tambah Transaksi (Quick Modal) -->
    <div x-show="showAddModal" x-cloak @keydown.escape.window="showAddModal = false" role="dialog" aria-modal="true" aria-labelledby="dashboard-transaction-title" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="showAddModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-surface-container-lowest rounded-xl shadow-xl border border-outline-variant/30 p-6 overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant/20 mb-4">
                    <h3 id="dashboard-transaction-title" class="font-bold text-base text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">edit_note</span>
                        Catat Transaksi Keuangan (Kas)
                    </h3>
                    <button @click="showAddModal = false" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>

                <form action="{{ route('admin.keuangan.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Jenis Transaksi</label>
                        <select name="jenis" required class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white">
                            <option value="pengeluaran">Pengeluaran (Kas Keluar)</option>
                            <option value="pemasukan">Pemasukan (Kas Masuk)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Kategori</label>
                        <input type="text" name="kategori" list="kategori-dash-options" placeholder="Contoh: Operasional, Maintenance, Pembelian Alat" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                        <datalist id="kategori-dash-options">
                            <option value="Operasional"></option>
                            <option value="Perbaikan Alat"></option>
                            <option value="Pembelian Alat"></option>
                            <option value="Tambahan Kas"></option>
                            <option value="Gaji / Honor"></option>
                            <option value="Lain-lain"></option>
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" min="0" step="1" inputmode="numeric" placeholder="Contoh: 12345" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-1">Keterangan / Catatan</label>
                        <textarea name="keterangan" rows="3" placeholder="Deskripsi singkat..."
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant/20">
                        <button type="button" @click="showAddModal = false"
                            class="px-4 py-2 rounded-lg border border-outline-variant/60 text-xs font-bold uppercase tracking-wider text-on-surface-variant hover:bg-surface-container transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-bold uppercase tracking-wider hover:opacity-90 transition-all shadow-sm">
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
