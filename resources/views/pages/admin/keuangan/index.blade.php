@extends('layouts.admin')

@section('content')
<div x-data="{ showAddModal: false, activeTab: 'semua' }">
<!-- Top Bar -->
<header
    class="min-h-16 py-3 bg-surface-container-lowest border-b border-outline-variant/50 px-4 md:px-8 flex flex-col md:flex-row md:items-center justify-between sticky top-0 z-40 backdrop-blur-md gap-4">
    <div class="flex items-center gap-2 text-sm justify-between w-full md:w-auto">
        <div class="flex items-center gap-2">
            <button @click="sidebarOpen = true"
                class="md:hidden p-2 -ml-2 mr-1 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors flex items-center justify-center"
                aria-label="Open Sidebar">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <span class="text-on-surface-variant">Admin</span>
            <span class="material-symbols-outlined text-base text-outline">chevron_right</span>
            <span class="font-semibold text-primary">Keuangan & Kas</span>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
        <!-- Month Filter Form -->
        <form action="{{ route('admin.keuangan') }}" method="GET"
            class="flex-1 sm:flex-initial flex items-center bg-surface-container px-3 py-1.5 rounded border border-outline-variant/40 gap-2 shrink-0">
            <span class="text-[10px] sm:text-xs text-on-surface-variant font-bold uppercase tracking-wider whitespace-nowrap">Filter Bulan:</span>
            <input type="month" name="month" value="{{ $selectedMonth }}" onchange="this.form.submit()"
                class="border border-outline-variant/60 rounded px-2 py-1 text-xs text-neutral-800 font-semibold focus:ring-1 focus:ring-primary cursor-pointer w-full sm:w-36 bg-white" />
        </form>

        <!-- Quick Add Modal Trigger Button -->
        <button type="button" @click="showAddModal = true"
            class="bg-primary text-white px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider hover:opacity-90 transition-all shadow-sm flex items-center gap-2 cursor-pointer">
            <span class="material-symbols-outlined text-base">add_circle</span>
            <span>Tambah Transaksi</span>
        </button>
    </div>
</header>

<div class="p-4 md:p-8 space-y-6 md:space-y-8 max-w-container-max mx-auto w-full">

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between text-sm">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    @endif

    <!-- Financial Cards Overview -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Pemasukan Bulan Ini -->
        <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">arrow_downward</span>
                    </div>
                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-bold uppercase tracking-wider">
                        {{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }}
                    </span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Pemasukan Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 text-emerald-700">Rp {{ number_format($totalPemasukanBulanIni, 0, ',', '.') }}</h3>
            </div>
            <div class="mt-4 pt-3 border-t border-outline-variant/20 flex justify-between text-[11px] text-on-surface-variant">
                <span>Sewa: Rp {{ number_format($sewaIncomeBulanIni, 0, ',', '.') }}</span>
                <span>Manual: Rp {{ number_format($manualIncomeBulanIni, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Card 2: Pengeluaran Bulan Ini -->
        <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">arrow_upward</span>
                    </div>
                    <span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded text-[10px] font-bold uppercase tracking-wider">
                        Pengeluaran
                    </span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Pengeluaran Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 text-rose-700">Rp {{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}</h3>
            </div>
            <p class="text-[11px] text-on-surface-variant mt-4 pt-3 border-t border-outline-variant/20">
                Biaya operasional, perbaikan & pemeliharaan
            </p>
        </div>

        <!-- Card 3: Saldo Sisa Bulan Ini -->
        <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="p-2.5 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">account_balance</span>
                    </div>
                    <span class="px-2 py-0.5 bg-primary/10 text-primary rounded text-[10px] font-bold uppercase tracking-wider">
                        Net Balance
                    </span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Saldo Sisa Bulan Ini</p>
                <h3 class="text-2xl font-bold mt-1 {{ $saldoSisaBulanIni >= 0 ? 'text-primary' : 'text-rose-600' }}">
                    Rp {{ number_format($saldoSisaBulanIni, 0, ',', '.') }}
                </h3>
            </div>
            <p class="text-[11px] text-on-surface-variant mt-4 pt-3 border-t border-outline-variant/20">
                Selisih Pemasukan & Pengeluaran Bulan Ini
            </p>
        </div>

        <!-- Card 4: Total Pendapatan Lifetime -->
        <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant/30 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="p-2.5 bg-amber-50 text-amber-700 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-xl">savings</span>
                    </div>
                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded text-[10px] font-bold uppercase tracking-wider">
                        Lifetime
                    </span>
                </div>
                <p class="text-on-surface-variant text-xs font-bold uppercase tracking-wider">Total Omzet Seluruhnya</p>
                <h3 class="text-2xl font-bold mt-1 text-amber-800">Rp {{ number_format($totalPendapatanLifetime, 0, ',', '.') }}</h3>
            </div>
            <p class="text-[11px] text-on-surface-variant mt-4 pt-3 border-t border-outline-variant/20">
                Akumulasi seluruh pendapatan sewa & kas
            </p>
        </div>
    </section>

    <!-- Financial Transactions Table -->
    <section class="bg-surface-container-low rounded-xl border border-outline-variant/30 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-outline-variant/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-surface-container-low">
            <div>
                <h3 class="font-bold text-base text-primary">Riwayat Transaksi Keuangan</h3>
                <p class="text-xs text-on-surface-variant">Daftar arus kas (pemasukan & pengeluaran) bulan {{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-surface-container/40 border-b border-outline-variant/20">
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Tanggal</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Jenis</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Kategori</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant">Keterangan</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-right">Nominal</th>
                        <th class="px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-surface-variant text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse ($transaksis as $transaksi)
                        <tr class="hover:bg-surface-container/20 transition-colors">
                            <td class="px-6 py-4 text-xs font-semibold text-on-surface whitespace-nowrap">
                                {{ $transaksi->tanggal->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($transaksi->jenis === 'pemasukan')
                                    <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wide inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">arrow_downward</span> Pemasukan
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wide inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">arrow_upward</span> Pengeluaran
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-on-surface whitespace-nowrap">
                                {{ $transaksi->kategori }}
                            </td>
                            <td class="px-6 py-4 text-xs text-on-surface-variant">
                                {{ $transaksi->keterangan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-right whitespace-nowrap {{ $transaksi->jenis === 'pemasukan' ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $transaksi->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.keuangan.destroy', $transaksi->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 hover:bg-rose-50 rounded text-rose-600 transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-base">delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-on-surface-variant font-medium">
                                Belum ada catatan transaksi keuangan pada bulan {{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksis->hasPages())
            <div class="px-6 py-4 border-t border-outline-variant/20">
                {{ $transaksis->links() }}
            </div>
        @endif
    </section>

    <!-- Modal Form Tambah Transaksi -->
    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="showAddModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-surface-container-lowest rounded-xl shadow-xl border border-outline-variant/30 p-6 overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-outline-variant/20 mb-4">
                    <h3 class="font-bold text-base text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">edit_note</span>
                        Tambah Transaksi Keuangan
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
                        <input type="text" name="kategori" list="kategori-options" placeholder="Contoh: Operasional, Maintenance, Pembelian Alat" required
                            class="w-full border border-outline-variant/60 rounded px-3 py-2 text-xs focus:ring-1 focus:ring-primary bg-white" />
                        <datalist id="kategori-options">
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
                        <input type="number" name="nominal" min="0" step="1000" placeholder="0" required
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
</div>
@endsection
