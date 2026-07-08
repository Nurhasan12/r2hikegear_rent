<!-- Main Content -->
@extends('layouts.admin')

@section('content')
    <div x-data="{
        openDetailModal: false,
        confirmActionUrl: '',
        rejectActionUrl: '',
        detailSewa: {
            id: null,
            kode_sewa: '',
            nama_penyewa: '',
            alamat: '',
            no_wa: '',
            instagram: '',
            jaminan: '',
            tgl_sewa: '',
            tgl_kembali: '',
            durasi_sewa: '',
            cabang: '',
            total_harga: 0,
            status: '',
            tgl_dikembalikan: '',
            products: []
        },
        showDetails(data) {
            this.detailSewa = data;
            this.confirmActionUrl = '{{ url('admin/request') }}/' + data.id + '/confirm';
            this.rejectActionUrl = '{{ url('admin/request') }}/' + data.id + '/reject';
            this.openDetailModal = true;
        }
    }" class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

        <!-- Header -->
        <header class="h-14 flex items-center px-4 md:px-8 bg-[#fafafa] shrink-0 border-b border-neutral-150 gap-2">
            <button @click="sidebarOpen = true"
                class="md:hidden p-2 -ml-2 mr-1 text-neutral-500 hover:bg-neutral-100 rounded-lg transition-colors flex items-center justify-center"
                aria-label="Open Sidebar">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <div>
                <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Pengajuan Sewa Baru</h2>
                <p class="text-[10px] md:text-xs text-neutral-400 mt-0.5">Menunggu konfirmasi ketersediaan barang</p>
            </div>
        </header>

        @if (session('success'))
            <div
                class="bg-emerald-50 border-b border-emerald-150 px-8 py-2 text-xs font-medium text-emerald-800 flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-sm">check_circle</span>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div
                class="bg-red-50 border-b border-red-150 px-8 py-2 text-xs font-medium text-red-800 flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-sm">error</span>
                {{ session('error') }}
            </div>
        @endif

        <!-- Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden px-4 md:px-8 pb-6 pt-3 min-h-0">

            <div
                class="flex-1 flex flex-col bg-white border border-neutral-150 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.02),0_1px_2px_rgba(0,0,0,0.04)]">

                <!-- Wrapper Scroll -->
                <div class="flex-1 overflow-auto custom-scrollbar min-h-0">
                    <table class="w-full text-left border-collapse table-fixed min-w-[900px]">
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
                            @forelse($sewas as $sewa)
                                <tr class="hover:bg-neutral-50/50 transition-colors">
                                    <td class="px-6 py-3">
                                        <p class="text-[13px] font-medium text-neutral-800 truncate">
                                            {{ $sewa->nama_penyewa }}</p>
                                        <p class="text-[10px] text-neutral-400 font-mono">Cabang {{ $sewa->cabang }}</p>
                                    </td>
                                    <td class="px-6 py-3 text-xs text-neutral-500 font-mono truncate">+62
                                        {{ $sewa->no_wa }}</td>
                                    <td class="px-6 py-3">
                                        <div class="flex flex-col gap-1 max-w-full">
                                            @foreach ($sewa->products as $product)
                                                <div class="flex items-center gap-2 truncate">
                                                    <span class="text-[13px] text-neutral-800 font-normal truncate"
                                                        title="{{ $product->nama }}">{{ $product->nama }}</span>
                                                    <span
                                                        class="text-[10px] bg-neutral-100 text-neutral-600 px-1.5 py-0.5 rounded font-medium shrink-0">{{ $product->pivot->qty }}x</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-xs text-neutral-500">{{ $sewa->jaminan }}</td>
                                    <td class="px-6 py-3 text-xs text-neutral-500 truncate">
                                        {{ $sewa->tgl_sewa->format('d M Y') }}</td>
                                    <td class="px-6 py-3 text-xs text-neutral-500 truncate">
                                        {{ $sewa->tgl_kembali->format('d M Y') }}</td>
                                    <td class="px-6 py-3 text-[13px] font-semibold text-neutral-900 text-right font-mono">Rp
                                        {{ number_format($sewa->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center justify-center">
                                            <button
                                                data-sewa="{{ json_encode([
                                                    'id' => $sewa->id,
                                                    'kode_sewa' => $sewa->kode_sewa,
                                                    'nama_penyewa' => $sewa->nama_penyewa,
                                                    'alamat' => $sewa->alamat,
                                                    'no_wa' => preg_replace('/[^0-9]/', '', $sewa->no_wa),
                                                    'instagram' => $sewa->instagram ?? '-',
                                                    'jaminan' => $sewa->jaminan,
                                                    'tgl_sewa' => $sewa->tgl_sewa->format('d M Y'),
                                                    'tgl_kembali' => $sewa->tgl_kembali->format('d M Y'),
                                                    'durasi_sewa' => $sewa->durasi_sewa,
                                                    'cabang' => $sewa->cabang,
                                                    'total_harga' => number_format($sewa->total_harga, 0, ',', '.'),
                                                    'status' => $sewa->status,
                                                    'tgl_dikembalikan' => $sewa->tgl_dikembalikan
                                                        ? \Carbon\Carbon::parse($sewa->tgl_dikembalikan)->format('d M Y')
                                                        : '-',
                                                    'products' => $sewa->products->map(
                                                        fn($p) => [
                                                            'nama' => $p->nama,
                                                            'qty' => $p->pivot->qty,
                                                            'harga_unit' => number_format($p->pivot->harga_unit, 0, ',', '.'),
                                                            'subtotal' => number_format($p->pivot->harga_unit * $p->pivot->qty, 0, ',', '.'),
                                                        ],
                                                    ),
                                                ]) }}"
                                                @click="showDetails(JSON.parse($el.getAttribute('data-sewa')))"
                                                class="p-1.5 text-neutral-500 hover:text-neutral-900 rounded border border-neutral-200 hover:border-neutral-400 bg-white hover:bg-neutral-50 shadow-sm flex items-center justify-center gap-1 transition-all"
                                                title="Lihat Detail">
                                                <span class="material-symbols-outlined text-lg">visibility</span>
                                                <span class="text-xs font-semibold pr-1">Lihat Detail</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-8 text-xs text-neutral-400">Belum ada pengajuan
                                        sewa baru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer / Pagination -->
                <div
                    class="px-6 py-3 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0">
                    <p class="text-xs text-neutral-400">Menampilkan {{ $sewas->count() }} Pengajuan Baru</p>
                </div>

            </div>
            <!-- MODAL DETAILS -->
            <div x-show="openDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-hidden"
                style="display: none;">
                <div class="absolute inset-0 bg-neutral-900/40 backdrop-blur-sm" @click="openDetailModal = false"></div>
                <div
                    class="relative bg-white w-full max-w-xl rounded-xl shadow-xl border border-neutral-150 p-6 z-10 max-h-[90vh] overflow-y-auto flex flex-col">
                    <div class="flex justify-between items-center mb-4 shrink-0 pb-3 border-b border-neutral-100">
                        <div>
                            <h3 class="text-sm font-semibold text-neutral-900">Detail Pengajuan Sewa</h3>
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
                            <template x-if="detailSewa.status === 'pending'">
                                <span
                                    class="px-2 py-0.5 rounded font-semibold bg-amber-50 text-amber-700 border border-amber-100">Pending
                                    Request</span>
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
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Nama Penyewa
                                </p>
                                <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.nama_penyewa"></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">No. WhatsApp
                                </p>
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
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Cabang
                                    Pengambilan</p>
                                <p class="font-semibold text-neutral-800 mt-0.5" x-text="'Cabang ' + detailSewa.cabang"></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Durasi</p>
                                <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.durasi_sewa + ' Hari'">
                                </p>
                            </div>
                            <div>
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal Sewa
                                </p>
                                <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_sewa"></p>
                            </div>
                            <div>
                                <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal
                                    Kembali</p>
                                <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_kembali"></p>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div>
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Alamat Penyewa</p>
                            <p class="text-neutral-700 mt-1 bg-neutral-50 p-3 rounded-lg border border-neutral-100"
                                x-text="detailSewa.alamat"></p>
                        </div>

                        <!-- Daftar Alat Rented -->
                        <div>
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider mb-2">Peralatan
                                Yang Diajukan</p>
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


                            <!-- Terima Sewa Form -->
                            <div class="flex items-center gap-3">
                                <a :href="'https://wa.me/62' + detailSewa.no_wa" target="_blank"
                                    class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 text-xs font-semibold text-neutral-700 rounded-lg flex items-center gap-1.5 transition-colors">
                                    <span class="material-symbols-outlined text-sm">chat</span>
                                    Hubungi WA
                                </a>

                                <form :action="confirmActionUrl" method="POST" class="inline" x-data="{
                                    kirimNotifWA() {
                                        let namaPenyewa = detailSewa.nama_penyewa || detailSewa.nama || 'Pelanggan';
                                        let cabang = detailSewa.cabang;
                                        let kodesewa = detailSewa.kode_sewa;
                                        let tgl_sewa = detailSewa.tgl_sewa;
                                        let tgl_kembali = detailSewa.tgl_kembali;
                                
                                        // Menggabungkan string menggunakan Template Literals (backtick ``)
                                        let pesanText = `*PEMBERITAHUAN SEWA DISETUJUI* \n\n` +
                                            `Halo Kak *${namaPenyewa}*,\n` +
                                            `Pengajuan sewa Anda dengan kode *${kodesewa}* telah disetujui oleh admin.\n\n` +
                                            `*Detail Pengambilan:* \n` +
                                            `Lokasi Cabang: *${cabang}*\n` +
                                            `Tanggal Sewa: *${tgl_sewa}* sd *${tgl_kembali}*\n\n` +
                                            `Silakan datang ke cabang tersebut pada tanggal *${tgl_sewa}* untuk melakukan pengambilan alat.\n\n` +
                                            `Terima kasih atas kepercayaan Anda!`;
                                
                                        let pesan = encodeURIComponent(pesanText);
                                        let urlWa = 'https://wa.me/62' + detailSewa.no_wa + '?text=' + pesan;
                                
                                        window.open(urlWa, '_blank');
                                    }
                                }"
                                    @submit="kirimNotifWA()">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all shadow-sm">
                                        <span class="material-symbols-outlined text-sm">check_circle</span>
                                        Terima Sewa
                                    </button>
                                </form>
                            </div>

                            <!-- Tolak Sewa Form -->
                            <form :action="rejectActionUrl" method="POST" class="inline" x-data="{
                                tolakDanNotifWA(e) {
                                    // 1. Tampilkan konfirmasi terlebih dahulu
                                    if (!confirm('Apakah Anda yakin ingin menolak pengajuan sewa ini?')) {
                                        e.preventDefault(); // Batalkan submit form jika klik Cancel
                                        return false;
                                    }
                            
                                    // 2. Jika klik OK, susun pesan WhatsApp
                                    let nama = detailSewa.nama_penyewa || 'Pelanggan';
                                    let pesan = encodeURIComponent('Halo ' + nama + ', maaf pengajuan pesanan sewa Anda ditolak oleh admin karena alasan tertentu.');
                                    let urlWa = 'https://wa.me/62' + detailSewa.no_wa + '?text=' + pesan;
                            
                                    // 3. Buka WhatsApp di tab baru
                                    window.open(urlWa, '_blank');
                                }
                            }"
                                @submit="tolakDanNotifWA($event)">
                                @csrf
                                <button type="submit"
                                    class="px-4 py-2 bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-semibold rounded-lg flex items-center gap-1.5 transition-all">
                                    <span class="material-symbols-outlined text-sm">cancel</span>
                                    Tolak Sewa
                                </button>
                            </form>
                        </div>

                        <button type="button" @click="openDetailModal = false"
                            class="px-4 py-2 bg-neutral-900 hover:bg-neutral-800 text-white text-xs font-medium rounded-lg transition-all shrink-0">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
