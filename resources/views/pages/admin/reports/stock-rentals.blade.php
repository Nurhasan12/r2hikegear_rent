<div class="cat-desktop-list cat-table-wrap">
    <table x-admin-pagination class="cat-table">
        <thead>
            <tr>
                <th>Pelanggan / kode</th>
                <th>Peralatan</th>
                <th>{{ $kind === 'outstanding' ? 'Pengambilan & tenggat' : 'Jadwal sewa' }}</th>
                <th>Status</th>
                <th style="text-align:right">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rentals as $rental)
                @php
                    $deadline = $rental->getEffectiveReturnDatetime();
                    $late = $rental->getLatenessInfo();
                    $physicalOverdue = $kind === 'outstanding' && $deadline?->isPast();
                @endphp
                <tr x-show="matches(@js($searchText($rental)),@js((string)$rental->cabang))">
                    <td>
                        <div class="rq-person">
                            <span class="rq-avatar">{{ mb_strtoupper(mb_substr($rental->nama_penyewa,0,2)) }}</span>
                            <div>
                                <p class="rq-name">{{ $rental->nama_penyewa }}</p>
                                <a wire:navigate.preserve-scroll class="ov-link" style="font-size:9px;margin-top:5px" href="{{ route('admin.rentals.show',$rental) }}">{{ $rental->kode_sewa }}</a>
                                <p class="rq-code">{{ $rental->cabang }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="rs-item-list">
                            @foreach($rental->items->take(2) as $item)
                                <div class="rs-item"><span title="{{ $item->product?->nama }}">{{ $item->product?->nama ?? 'Produk lama' }}</span><strong>×{{ $item->qty }}</strong></div>
                            @endforeach
                        </div>
                        @if($rental->items->count() > 2)
                            <p class="rq-code">+{{ $rental->items->count()-2 }} jenis alat lainnya</p>
                        @endif
                        <p class="rs-unit-count">{{ $rental->items->sum('qty') }} unit</p>
                    </td>
                    <td>
                        <div class="rs-small-date">
                            @if($kind === 'outstanding')
                                Diambil {{ $rental->tgl_diambil?->format('d M Y') ?? 'Belum dicatat' }}<br>
                                <strong>Tenggat {{ $deadline?->format('d M Y H:i') }} WIB</strong>
                            @else
                                <strong>{{ $rental->tgl_sewa->translatedFormat('d M Y') }}</strong><br>
                                s/d {{ $rental->tgl_kembali->translatedFormat('d M Y') }}<br>
                                {{ $rental->durasi_sewa }} hari
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="rs-status rs-status-{{ $rental->status }}">{{ $statusLabels[$rental->status] ?? $rental->status }}</span>
                        @if($rental->status === 'cancelled')
                            <p class="rs-warning">Sewa batal, barang masih keluar</p>
                        @elseif($late['is_late'])
                            <p class="rs-warning">{{ $late['text'] }}</p>
                        @elseif($physicalOverdue)
                            <p class="rs-warning">Lewat tenggat kembali</p>
                        @endif
                    </td>
                    <td>
                        <div class="rs-list-actions">
                            <a wire:navigate.preserve-scroll class="rq-detail-button" href="{{ route('admin.rentals.show',$rental) }}"><span class="material-symbols-outlined">visibility</span>Detail</a>
                            @if($kind === 'outstanding')
                                <a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.penyewa',['status'=>$rental->status,'search'=>$rental->kode_sewa]) }}">Kelola pengembalian<span class="material-symbols-outlined">arrow_forward</span></a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="cat-mobile-list">
    @foreach($rentals as $rental)
        @php
            $late = $rental->getLatenessInfo();
        @endphp
        <article class="rs-mobile" x-show="matches(@js($searchText($rental)),@js((string)$rental->cabang))">
            <div class="rs-mobile-head">
                <div><h3 class="rq-name">{{ $rental->nama_penyewa }}</h3><p class="rq-code">{{ $rental->kode_sewa }} · {{ $rental->cabang }}</p></div>
                <span class="rs-status rs-status-{{ $rental->status }}">{{ $statusLabels[$rental->status] ?? $rental->status }}</span>
            </div>
            <div class="rs-mobile-body">
                @foreach($rental->items->take(2) as $item)
                    <div class="rs-item"><span>{{ $item->product?->nama ?? 'Produk lama' }}</span><strong>×{{ $item->qty }}</strong></div>
                @endforeach
                @if($rental->items->count() > 2)
                    <p class="rq-code">+{{ $rental->items->count()-2 }} jenis alat lainnya</p>
                @endif
                <p class="rs-unit-count">{{ $rental->items->sum('qty') }} unit · {{ $rental->durasi_sewa }} hari</p>
                <p class="rs-small-date" style="margin-top:9px">
                    @if($kind === 'outstanding')
                        Tenggat {{ $rental->getEffectiveReturnDatetime()?->format('d M Y H:i') }} WIB
                    @else
                        {{ $rental->tgl_sewa->format('d M Y') }} – {{ $rental->tgl_kembali->format('d M Y') }}
                    @endif
                </p>
                @if($rental->status === 'cancelled')
                    <p class="rs-warning">Sewa batal, barang masih keluar</p>
                @elseif($late['is_late'])
                    <p class="rs-warning">{{ $late['text'] }}</p>
                @endif
            </div>
            <div class="rs-mobile-foot">
                <a wire:navigate.preserve-scroll class="rq-detail-button" href="{{ route('admin.rentals.show',$rental) }}"><span class="material-symbols-outlined">visibility</span>Detail transaksi</a>
                @if($kind === 'outstanding')
                    <a wire:navigate.preserve-scroll class="ov-link" href="{{ route('admin.penyewa',['status'=>$rental->status,'search'=>$rental->kode_sewa]) }}">Kelola pengembalian<span class="material-symbols-outlined">arrow_forward</span></a>
                @endif
            </div>
        </article>
    @endforeach
</div>
