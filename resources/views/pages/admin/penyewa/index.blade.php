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
            tgl_kembali: '',
            tgl_diambil: '',
            nama_pengambil: '',
            durasi_sewa: '',
            cabang: '',
            total_harga: 0,
            status: '',
            tgl_dikembalikan: '',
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
            tgl_kembali_raw: '',
            tgl_diambil_raw: '',
            nama_pengambil: '',
            cabang: '',
            status: '',
            tgl_dikembalikan_raw: '',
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
                tgl_kembali_raw: sewa.tgl_kembali_raw,
                tgl_diambil_raw: sewa.tgl_diambil_raw || '',
                nama_pengambil: sewa.nama_pengambil === '-' ? '' : sewa.nama_pengambil,
                cabang: sewa.cabang,
                status: sewa.status,
                tgl_dikembalikan_raw: sewa.tgl_dikembalikan_raw || '',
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
                            <input type="date" name="tgl_dikembalikan" :value="returnDate" required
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
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal Sewa</p>
                            <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_sewa"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal Kembali
                            </p>
                            <p class="font-semibold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_kembali"></p>
                        </div>
                        <template x-if="detailSewa.tgl_diambil && detailSewa.tgl_diambil !== '-'">
                            <div class="col-span-2 border-t border-neutral-200/50 pt-2 grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[10px] text-neutral-400 font-medium uppercase tracking-wider">Tanggal
                                        Pengambilan Aktual</p>
                                    <p class="font-bold text-neutral-800 mt-0.5" x-text="detailSewa.tgl_diambil"></p>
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
                                <p class="text-[10px] text-emerald-600 font-medium uppercase tracking-wider">Tanggal
                                    Dikembalikan Aktual</p>
                                <p class="font-bold text-emerald-700 mt-0.5" x-text="detailSewa.tgl_dikembalikan"></p>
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

                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Sewa</label>
                            <input type="date" name="tgl_sewa" x-model="editSewa.tgl_sewa_raw" required
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>

                        <div>
                            <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Kembali</label>
                            <input type="date" name="tgl_kembali" x-model="editSewa.tgl_kembali_raw" required
                                class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
                        </div>

                        <!-- Conditional active/completed fields -->
                        <template x-if="editSewa.status === 'active' || editSewa.status === 'completed'">
                            <div
                                class="col-span-1 sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-neutral-100 pt-3">
                                <div>
                                    <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Ambil
                                        Aktual</label>
                                    <input type="date" name="tgl_diambil" x-model="editSewa.tgl_diambil_raw"
                                        :required="editSewa.status === 'active' || editSewa.status === 'completed'"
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
                            <div class="col-span-1 sm:col-span-2 border-t border-neutral-100 pt-3">
                                <label class="block text-[11px] font-medium text-neutral-400 mb-1">Tanggal Kembali
                                    Aktual</label>
                                <input type="date" name="tgl_dikembalikan" x-model="editSewa.tgl_dikembalikan_raw"
                                    :required="editSewa.status === 'completed'"
                                    class="w-full px-3 py-1.5 bg-white border border-neutral-200 rounded-lg text-xs text-neutral-800 focus:outline-none focus:border-neutral-400 focus:ring-0 transition-all" />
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

    </div>
@endsection
