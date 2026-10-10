@extends('layouts.admin')

@section('content')
    <script>
        window.availableProducts = @json($allProducts);
    </script>
    <div x-data="{
        openModal: false,
        openActivateModal: false,
        openEditModal: false,
        rentalId: null,
        returnDate: new Date().toISOString().split('T')[0],
        pickupDate: new Date().toISOString().split('T')[0],
        returnActionUrl: '',
        activateActionUrl: '',
        editActionUrl: '',
        openDetailModal: false,
        availableProducts: window.availableProducts,
        detailSewa: {
            id: null,
            kode_sewa: '',
            nama_penyewa: '',
            alamat: '',
            no_wa: '',
            instagram: '',
            jaminan: '',
            tgl_sewa: '',
            jam_sewa: '',
            tgl_kembali: '',
            jam_kembali: '',
            tgl_diambil: '',
            jam_diambil: '',
            nama_pengambil: '',
            durasi_sewa: '',
            cabang: '',
            total_harga: 0,
            status: '',
            tgl_dikembalikan: '',
            jam_dikembalikan: '',
            products: []
        },
        editSewa: {
            id: null,
            kode_sewa: '',
            nama_penyewa: '',
            alamat: '',
            no_wa: '',
            instagram: '',
            jaminan: '',
            tgl_sewa_raw: '',
            jam_sewa: '12:00',
            tgl_kembali_raw: '',
            jam_kembali: '12:00',
            tgl_diambil_raw: '',
            jam_diambil: '',
            nama_pengambil: '',
            cabang: '',
            status: '',
            tgl_dikembalikan_raw: '',
            jam_dikembalikan: '',
            products: []
        },
        showDetails(sewa) {
            this.detailSewa = sewa;
            this.openDetailModal = true;
        },
        showEdit(sewa) {
            this.editSewa = {
                id: sewa.id,
                kode_sewa: sewa.kode_sewa,
                nama_penyewa: sewa.nama_penyewa,
                alamat: sewa.alamat,
                no_wa: sewa.no_wa,
                instagram: sewa.instagram === '-' ? '' : sewa.instagram,
                jaminan: sewa.jaminan,
                tgl_sewa_raw: sewa.tgl_sewa_raw,
                jam_sewa: sewa.jam_sewa || '12:00',
                tgl_kembali_raw: sewa.tgl_kembali_raw,
                jam_kembali: sewa.jam_kembali || '12:00',
                tgl_diambil_raw: sewa.tgl_diambil_raw || '',
                jam_diambil: (sewa.jam_diambil && sewa.jam_diambil !== '-') ? sewa.jam_diambil : '12:00',
                nama_pengambil: sewa.nama_pengambil === '-' ? '' : sewa.nama_pengambil,
                cabang: sewa.cabang,
                status: sewa.status,
                tgl_dikembalikan_raw: sewa.tgl_dikembalikan_raw || '',
                jam_dikembalikan: (sewa.jam_dikembalikan && sewa.jam_dikembalikan !== '-') ? sewa.jam_dikembalikan : '12:00',
                products: sewa.products.map(p => ({
                    product_id: p.id,
                    qty: p.qty
                }))
            };
            this.editActionUrl = '{{ url('admin/penyewa') }}/' + sewa.id;
            this.openEditModal = true;
        }
    }" class="flex flex-col h-screen overflow-hidden bg-[#fafafa]">

        <header class="h-14 flex items-center px-4 md:px-8 bg-[#fafafa] shrink-0 border-b border-neutral-150 gap-2">
            <button @click="sidebarOpen = true"
                class="md:hidden p-2 -ml-2 mr-1 text-neutral-500 hover:bg-neutral-100 rounded-lg transition-colors flex items-center justify-center"
                aria-label="Open Sidebar">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <div>
                <h2 class="text-sm font-semibold text-neutral-900 tracking-tight">Active Rentals</h2>
                <p class="text-[10px] md:text-xs text-neutral-400 mt-0.5">Monitoring ongoing gear deployments</p>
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

        <section
            class="px-4 md:px-8 py-2.5 md:py-3 bg-[#fafafa] flex flex-col sm:flex-row gap-2.5 md:gap-3 items-stretch sm:items-center justify-between shrink-0 border-b border-neutral-100">
            <form action="{{ route('admin.penyewa') }}" method="GET" class="relative w-full sm:w-80">
                <input type="hidden" name="branch" value="{{ $branchFilter }}">

                <button type="submit" class="absolute inset-y-0 left-0 pl-3 flex items-center text-neutral-400 hover:text-neutral-600 transition-colors">
                    <span class="material-symbols-outlined text-lg">
                        search
                    </span>
                </button>

                <input name="search" value="{{ $searchQuery }}"
                    @input.debounce.500ms="$el.form.submit()"
                    x-init="
                        if ($el.value) {
                            setTimeout(() => {
                                $el.focus();
                                let len = $el.value.length;
                                $el.setSelectionRange(len, len);
                            }, 50);
                        }
                    "
                    class="w-full pl-9 pr-4 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs placeholder:text-neutral-400 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all shadow-sm"
                    placeholder="Cari nama customer atau alat..." type="text">
            </form>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 md:gap-3 w-full sm:w-auto justify-end">
                <div class="flex items-center justify-between sm:justify-start bg-white border border-neutral-200 rounded-lg px-2.5 py-1 shadow-sm">
                    <span class="text-[11px] text-neutral-400 font-medium mr-1.5">Branch:</span>
                    <select
                        onchange="window.location.href = '{{ route('admin.penyewa') }}?status={{ $statusFilter }}&search={{ $searchQuery }}&branch=' + this.value"
                        class="border-none bg-transparent p-0 text-xs text-neutral-700 font-medium focus:ring-0 cursor-pointer">
                        <option value="All" {{ $branchFilter === 'All' ? 'selected' : '' }}>All Cabang</option>
                        <option value="Situbondo" {{ $branchFilter === 'Situbondo' ? 'selected' : '' }}>Situbondo</option>
                        <option value="Bondowoso" {{ $branchFilter === 'Bondowoso' ? 'selected' : '' }}>Bondowoso</option>
                    </select>
                </div>

                <div
                    class="flex bg-neutral-100/90 p-1 rounded-lg border border-neutral-200/60 overflow-x-auto scrollbar-none flex-nowrap max-w-full gap-1">
                    <a href="{{ route('admin.penyewa') }}?status=all&branch={{ $branchFilter }}&search={{ $searchQuery }}"
                        class="px-2.5 py-1 {{ $statusFilter === 'all' ? 'bg-white text-neutral-900 shadow-sm font-bold' : 'text-neutral-500 hover:text-neutral-800 font-medium' }} rounded-md text-[11px] whitespace-nowrap transition-all">Semua</a>
                    <a href="{{ route('admin.penyewa') }}?status=booking&branch={{ $branchFilter }}&search={{ $searchQuery }}"
                        class="px-2.5 py-1 {{ $statusFilter === 'booking' ? 'bg-white text-neutral-900 shadow-sm font-bold' : 'text-neutral-500 hover:text-neutral-800 font-medium' }} rounded-md text-[11px] whitespace-nowrap transition-all">Booking</a>
                    <a href="{{ route('admin.penyewa') }}?status=active&branch={{ $branchFilter }}&search={{ $searchQuery }}"
                        class="px-2.5 py-1 {{ $statusFilter === 'active' ? 'bg-white text-neutral-900 shadow-sm font-bold' : 'text-neutral-500 hover:text-neutral-800 font-medium' }} rounded-md text-[11px] whitespace-nowrap transition-all">Active</a>
                    <a href="{{ route('admin.penyewa') }}?status=completed&branch={{ $branchFilter }}&search={{ $searchQuery }}"
                        class="px-2.5 py-1 {{ $statusFilter === 'completed' ? 'bg-white text-neutral-900 shadow-sm font-bold' : 'text-neutral-500 hover:text-neutral-800 font-medium' }} rounded-md text-[11px] whitespace-nowrap transition-all">Completed</a>
                    <a href="{{ route('admin.penyewa') }}?status=cancelled&branch={{ $branchFilter }}&search={{ $searchQuery }}"
                        class="px-2.5 py-1 {{ $statusFilter === 'cancelled' ? 'bg-white text-neutral-900 shadow-sm font-bold' : 'text-neutral-500 hover:text-neutral-800 font-medium' }} rounded-md text-[11px] whitespace-nowrap transition-all">Cancelled</a>
                </div>
            </div>
        </section>

        <div class="flex-1 flex flex-col overflow-hidden px-2 md:px-8 pb-3 md:pb-4 pt-2 md:pt-3 min-h-0">
            <div
                class="flex-1 flex flex-col bg-white border border-neutral-200/60 rounded-xl overflow-hidden min-h-0 shadow-[0_1px_3px_rgba(0,0,0,0.01)]">

                <!-- MOBILE CARD LIST VIEW (Visible on mobile < md) -->
                <div class="block md:hidden overflow-y-auto divide-y divide-neutral-100 min-h-0 flex-1">
                    @forelse($sewas as $sewa)
                        @php
                            $today = new \DateTime();
                            $start = new \DateTime($sewa->tgl_sewa->toDateString());
                            $elapsed = 0;
                            if ($today > $start) {
                                $elapsed = $today->diff($start)->days;
                            }
                            $lateInfo = $sewa->getLatenessInfo();

                            $sewaData = json_encode([
                                'id' => $sewa->id,
                                'kode_sewa' => $sewa->kode_sewa,
                                'nama_penyewa' => $sewa->nama_penyewa,
                                'alamat' => $sewa->alamat,
                                'no_wa' => preg_replace('/[^0-9]/', '', $sewa->no_wa),
                                'instagram' => $sewa->instagram ?? '-',
                                'jaminan' => $sewa->jaminan,
                                'tgl_sewa' => $sewa->tgl_sewa->format('d M Y'),
                                'jam_sewa' => $sewa->jam_sewa ?: '12:00',
                                'tgl_kembali' => $sewa->tgl_kembali->format('d M Y'),
                                'jam_kembali' => $sewa->jam_kembali ?: '12:00',
                                'tgl_sewa_raw' => $sewa->tgl_sewa->format('Y-m-d'),
                                'tgl_kembali_raw' => $sewa->tgl_kembali->format('Y-m-d'),
                                'tgl_diambil' => $sewa->tgl_diambil ? \Carbon\Carbon::parse($sewa->tgl_diambil)->format('d M Y') : '-',
                                'jam_diambil' => $sewa->jam_diambil ?: '-',
                                'tgl_diambil_raw' => $sewa->tgl_diambil ? \Carbon\Carbon::parse($sewa->tgl_diambil)->format('Y-m-d') : '',
                                'nama_pengambil' => $sewa->nama_pengambil ?? '-',
                                'durasi_sewa' => $sewa->durasi_sewa,
                                'cabang' => $sewa->cabang,
                                'total_harga' => number_format($sewa->total_harga, 0, ',', '.'),
                                'status' => $sewa->status,
                                'status_cuci' => $sewa->status_cuci ?? '-',
                                'tgl_selesai_cuci' => $sewa->tgl_selesai_cuci ? $sewa->tgl_selesai_cuci->format('d M Y') : '-',
                                'tgl_dikembalikan' => $sewa->tgl_dikembalikan ? \Carbon\Carbon::parse($sewa->tgl_dikembalikan)->format('d M Y') : '-',
                                'jam_dikembalikan' => $sewa->jam_dikembalikan ?: '-',
                                'tgl_dikembalikan_raw' => $sewa->tgl_dikembalikan ? \Carbon\Carbon::parse($sewa->tgl_dikembalikan)->format('Y-m-d') : '',
                                'tenggat_kembali' => $sewa->getEffectiveReturnDatetime()?->format('d M Y (H:i)') ?? '-',
                                'lateness_info' => $lateInfo,
                                'products' => $sewa->products->map(fn($p) => [
                                    'id' => $p->id,
                                    'nama' => $p->nama,
                                    'qty' => $p->pivot->qty,
                                    'harga_unit' => number_format($p->pivot->harga_unit, 0, ',', '.'),
                                    'subtotal' => number_format($p->pivot->harga_unit * $p->pivot->qty, 0, ',', '.'),
                                ]),
                            ]);
                        @endphp
                        <div class="p-3.5 bg-white flex flex-col gap-2 transition-colors hover:bg-neutral-50/60">
                            <!-- Card Top Bar: Customer Name + Kode + Status -->
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <h4 class="text-xs font-bold text-neutral-900 truncate max-w-[180px]">{{ $sewa->nama_penyewa }}</h4>
                                        <span class="text-[9px] font-medium px-1.5 py-0.2 rounded bg-neutral-100 text-neutral-600 border border-neutral-200/50 uppercase">{{ $sewa->cabang }}</span>
                                    </div>
                                    <p class="text-[10px] font-mono text-neutral-400 mt-0.5">#{{ $sewa->kode_sewa }} • {{ $sewa->jaminan }}</p>
                                </div>

                                <div class="shrink-0">
                                    @if ($lateInfo['is_late'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-rose-100 text-rose-800 border border-rose-300 animate-pulse">
                                            ⚠️ {{ $lateInfo['text'] }}
                                        </span>
                                    @elseif ($sewa->status === 'booking')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-100">Booking</span>
                                    @elseif($sewa->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-100">Active</span>
                                    @elseif($sewa->status === 'completed')
                                        @if ($sewa->status_cuci === 'proses_cuci' && \Carbon\Carbon::now()->lt($sewa->tgl_selesai_cuci))
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-amber-100 text-amber-800 border border-amber-300">🧺 Cuci</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">Completed</span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-red-50 text-red-700 border border-red-100">Cancelled</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Products Badge -->
                            <div class="bg-neutral-50 p-2 rounded-lg border border-neutral-100 text-[11px] text-neutral-700 font-medium truncate">
                                📦 {{ $sewa->products->pluck('nama')->implode(', ') }}
                            </div>

                            <!-- Dates Info -->
                            <div class="flex flex-col gap-0.5 text-[10px] font-mono text-neutral-500 bg-neutral-50/50 p-2 rounded border border-neutral-100">
                                @if ($sewa->tgl_diambil)
                                    <p><strong class="text-emerald-700">Ambil Real:</strong> {{ $sewa->tgl_diambil->format('d M Y') }} ({{ $sewa->jam_diambil ?: '12:00' }})</p>
                                    <p><strong class="text-rose-700">Batas Kembali:</strong> {{ $sewa->getEffectiveReturnDatetime()?->format('d M Y (H:i)') }}</p>
                                @else
                                    <p><strong class="text-neutral-500">Rencana:</strong> {{ $sewa->tgl_sewa->format('d M Y') }} - {{ $sewa->tgl_kembali->format('d M Y') }} ({{ $sewa->durasi_sewa }} Hari)</p>
                                @endif
                            </div>

                            <!-- Bottom Row: Price & Buttons -->
                            <div class="flex items-center justify-between pt-1 border-t border-neutral-100/80">
                                <span class="text-xs font-bold text-neutral-900 font-mono">Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}</span>

                                <div class="flex items-center gap-1.5">
                                    @if ($sewa->status === 'completed' && ($sewa->status_cuci ?? '') === 'proses_cuci')
                                        <form action="{{ route('admin.penyewa.finishWashing', $sewa->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" onclick="return confirm('Selesaikan proses cuci barang ini?');"
                                                class="px-2 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded text-[10px] font-bold flex items-center gap-1 shadow-sm">
                                                <span class="material-symbols-outlined text-xs text-amber-600">soap</span>
                                                Selesai Cuci
                                            </button>
                                        </form>
                                    @endif
                                    <button data-sewa="{{ $sewaData }}"
                                        @click="showDetails(JSON.parse($el.getAttribute('data-sewa')))"
                                        class="px-2.5 py-1 text-[11px] font-semibold text-neutral-700 bg-neutral-100 hover:bg-neutral-200 border border-neutral-200/60 rounded flex items-center gap-1 transition-colors">
                                        <span class="material-symbols-outlined text-xs">visibility</span>
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-neutral-400">Belum ada sewa dalam status ini.</div>
                    @endforelse
                </div>

                <!-- DESKTOP TABLE VIEW (Visible on desktop >= md) -->
                <div class="hidden md:block flex-1 overflow-auto custom-scrollbar min-h-0">
                    <table class="w-full text-left border-collapse table-fixed min-w-[1000px]">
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
                            @forelse($sewas as $sewa)
                                @php
                                    $today = new \DateTime();
                                    $start = new \DateTime($sewa->tgl_sewa->toDateString());
                                    $elapsed = 0;
                                    if ($today > $start) {
                                        $elapsed = $today->diff($start)->days;
                                    }
                                    $progressPercent = min(
                                        100,
                                        $sewa->durasi_sewa > 0 ? ($elapsed / $sewa->durasi_sewa) * 100 : 0,
                                    );
                                @endphp
                                <tr class="hover:bg-neutral-50/50 transition-colors group">
                                    <td class="px-6 py-3">
                                        <p class="text-[13px] font-medium text-neutral-800 truncate">
                                            {{ $sewa->nama_penyewa }}</p>
                                        <p class="text-[10px] font-mono text-neutral-400 mt-0.5">#{{ $sewa->kode_sewa }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-3 text-[13px] font-medium text-neutral-700 truncate"
                                        title="{{ $sewa->products->pluck('nama')->implode(', ') }}">
                                        {{ $sewa->products->pluck('nama')->implode(', ') }}
                                    </td>
                                    <td class="px-6 py-3 text-xs text-neutral-600">
                                        <div class="flex flex-col gap-0.5 font-mono text-[11px]">
                                            @if ($sewa->tgl_diambil)
                                                <span title="Waktu Serah Terima Real"><strong class="text-emerald-600 text-[10px]">AMBIL REAL:</strong> {{ $sewa->tgl_diambil->format('d M Y') }} ({{ $sewa->jam_diambil ?: '12:00' }})</span>
                                                <span title="Tenggat Pengembalian ({{ $sewa->durasi_sewa }}x24 Jam dari waktu ambil real)"><strong class="text-rose-600 text-[10px]">BATAS KEMBALI:</strong> {{ $sewa->getEffectiveReturnDatetime()?->format('d M Y (H:i)') }}</span>
                                            @else
                                                <span><strong class="text-neutral-400 text-[10px]">RENCANA AMBIL:</strong> {{ $sewa->tgl_sewa->format('d M Y') }} ({{ $sewa->jam_sewa ?: '12:00' }})</span>
                                                <span><strong class="text-neutral-400 text-[10px]">RENCANA KEMBALI:</strong> {{ $sewa->tgl_kembali->format('d M Y') }} ({{ $sewa->jam_kembali ?: '12:00' }})</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-16 h-1 bg-neutral-100 rounded-full overflow-hidden">
                                                <div class="bg-neutral-800 h-full"
                                                    style="width: {{ $sewa->status === 'completed' ? 100 : $progressPercent }}%">
                                                </div>
                                            </div>
                                            <span class="text-[11px] text-neutral-400 font-medium whitespace-nowrap">
                                                {{ $sewa->status === 'completed' ? $sewa->durasi_sewa : min($sewa->durasi_sewa, $elapsed) }}/{{ $sewa->durasi_sewa }}
                                                hari
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-xs font-semibold text-neutral-800 font-mono">Rp
                                        {{ number_format($sewa->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-3 text-xs text-neutral-500">{{ $sewa->jaminan }}</td>
                                    <td class="px-6 py-3 text-center">
                                        @php $lateInfo = $sewa->getLatenessInfo(); @endphp
                                        @if ($lateInfo['is_late'])
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 animate-pulse" title="{{ $lateInfo['text'] }}">
                                                ⚠️ {{ $lateInfo['text'] }}
                                            </span>
                                        @elseif ($sewa->status === 'booking')
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-100">Booking</span>
                                        @elseif($sewa->status === 'active')
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 text-blue-700 border border-blue-100">Active</span>
                                        @elseif($sewa->status === 'completed')
                                            @if ($sewa->status_cuci === 'proses_cuci' && \Carbon\Carbon::now()->lt($sewa->tgl_selesai_cuci))
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-300" title="Otomatis Ready tgl {{ $sewa->tgl_selesai_cuci?->format('d M Y') }}">
                                                    🧺 Proses Cuci
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">Completed</span>
                                            @endif
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-100">Cancelled</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center justify-center gap-2">
                                            @php
                                                $sewaData = json_encode([
                                                    'id' => $sewa->id,
                                                    'kode_sewa' => $sewa->kode_sewa,
                                                    'nama_penyewa' => $sewa->nama_penyewa,
                                                    'alamat' => $sewa->alamat,
                                                    'no_wa' => preg_replace('/[^0-9]/', '', $sewa->no_wa),
                                                    'instagram' => $sewa->instagram ?? '-',
                                                    'jaminan' => $sewa->jaminan,
                                                    'tgl_sewa' => $sewa->tgl_sewa->format('d M Y'),
                                                    'jam_sewa' => $sewa->jam_sewa ?: '12:00',
                                                    'tgl_kembali' => $sewa->tgl_kembali->format('d M Y'),
                                                    'jam_kembali' => $sewa->jam_kembali ?: '12:00',
                                                    'tgl_sewa_raw' => $sewa->tgl_sewa->format('Y-m-d'),
                                                    'tgl_kembali_raw' => $sewa->tgl_kembali->format('Y-m-d'),
                                                    'tgl_diambil' => $sewa->tgl_diambil
                                                        ? \Carbon\Carbon::parse($sewa->tgl_diambil)->format('d M Y')
                                                        : '-',
                                                    'jam_diambil' => $sewa->jam_diambil ?: '-',
                                                    'tgl_diambil_raw' => $sewa->tgl_diambil
                                                        ? \Carbon\Carbon::parse($sewa->tgl_diambil)->format('Y-m-d')
                                                        : '',
                                                    'nama_pengambil' => $sewa->nama_pengambil ?? '-',
                                                    'durasi_sewa' => $sewa->durasi_sewa,
                                                    'cabang' => $sewa->cabang,
                                                    'total_harga' => number_format($sewa->total_harga, 0, ',', '.'),
                                                    'status' => $sewa->status,
                                                    'status_cuci' => $sewa->status_cuci ?? '-',
                                                    'tgl_selesai_cuci' => $sewa->tgl_selesai_cuci ? $sewa->tgl_selesai_cuci->format('d M Y') : '-',
                                                    'tgl_dikembalikan' => $sewa->tgl_dikembalikan
                                                        ? \Carbon\Carbon::parse($sewa->tgl_dikembalikan)->format('d M Y')
                                                        : '-',
                                                    'jam_dikembalikan' => $sewa->jam_dikembalikan ?: '-',
                                                    'tgl_dikembalikan_raw' => $sewa->tgl_dikembalikan
                                                        ? \Carbon\Carbon::parse($sewa->tgl_dikembalikan)->format('Y-m-d')
                                                        : '',
                                                    'tenggat_kembali' => $sewa->getEffectiveReturnDatetime()?->format('d M Y (H:i)') ?? '-',
                                                    'lateness_info' => $sewa->getLatenessInfo(),
                                                    'products' => $sewa->products->map(
                                                        fn($p) => [
                                                            'id' => $p->id,
                                                            'nama' => $p->nama,
                                                            'qty' => $p->pivot->qty,
                                                            'harga_unit' => number_format(
                                                                $p->pivot->harga_unit,
                                                                0,
                                                                ',',
                                                                '.',
                                                            ),
                                                            'subtotal' => number_format(
                                                                $p->pivot->harga_unit * $p->pivot->qty,
                                                                0,
                                                                ',',
                                                                '.',
                                                            ),
                                                        ],
                                                    ),
                                                ]);
                                            @endphp
                                            @if ($sewa->status === 'completed' && ($sewa->status_cuci ?? '') === 'proses_cuci')
                                                <form action="{{ route('admin.penyewa.finishWashing', $sewa->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menyelesaikan proses pencucian barang ini lebih awal?');"
                                                        class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 rounded shadow-sm flex items-center justify-center gap-1 transition-all"
                                                        title="Selesaikan Pencucian Alat">
                                                        <span class="material-symbols-outlined text-lg text-amber-600">soap</span>
                                                        <span class="text-xs font-semibold pr-1">Selesai Cuci</span>
                                                    </button>
                                                </form>
                                            @endif
                                            <button data-sewa="{{ $sewaData }}"
                                                @click="showDetails(JSON.parse($el.getAttribute('data-sewa')))"
                                                class="p-1.5 text-neutral-500 hover:text-neutral-900 rounded border border-neutral-200 hover:border-neutral-400 bg-white hover:bg-neutral-50 shadow-sm flex items-center justify-center gap-1 transition-all"
                                                title="Lihat Detail">
                                                <span class="material-symbols-outlined text-lg">visibility</span>
                                                <span class="text-xs font-semibold pr-1">Detail</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-8 text-xs text-neutral-400">Belum ada sewa
                                        dalam status ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div
                    class="px-4 md:px-6 py-2 md:py-2.5 bg-neutral-50/50 flex items-center justify-between border-t border-neutral-100 shrink-0 text-xs text-neutral-400">
                    <p>Menampilkan {{ $sewas->count() }} penyewaan</p>
                </div>

            </div>
        </div>

        <!-- Modals -->
        @include('pages.admin.penyewa.partials.modal-return')
        @include('pages.admin.penyewa.partials.modal-activate')
        @include('pages.admin.penyewa.partials.modal-detail')
        @include('pages.admin.penyewa.partials.modal-edit')

    </div>
@endsection
