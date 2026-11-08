<div class="rs-shortages">
    @foreach ($shortages as $shortage)
        <section class="rs-shortage">
            <h3>{{ $shortage['product'] }}</h3>
            <p>Dibutuhkan <strong>{{ $shortage['needed'] }} unit</strong> · Tersedia
                <strong
                    class="{{ $shortage['available'] > 0 ? 'rs-text-available' : 'rs-text-danger' }}">{{ $shortage['available'] }}
                    unit</strong> · Kurang
                <strong class="rs-text-danger">{{ $shortage['needed'] - $shortage['available'] }} unit</strong>
            </p>
            <ul>
                @foreach ($shortage['reasons'] as $reason)
                    <li>
                        @php
                            $reasonTone = match ($reason['label']) {
                                'Barang terlambat kembali',
                                'Jadwal bertabrakan',
                                'Produk tidak tersedia',
                                'Stok total tidak mencukupi'
                                    => 'danger',
                                'Dalam proses cuci', 'Stok cuci manual' => 'washing',
                                default => 'warning',
                            };
                        @endphp
                        <div class="rs-reason-heading">
                            <strong class="rs-text-{{ $reasonTone }}">{{ $reason['label'] }}</strong>
                            @if ($reason['qty'] !== null)
                                <span>{{ $reason['qty'] }} unit tertahan</span>
                            @endif
                        </div>
                        @if ($source = $reason['rental'])
                            <p><a wire:navigate.preserve-scroll class="ov-link"
                                    href="{{ route('admin.rentals.show', $source) }}">{{ $source->kode_sewa }} ·
                                    {{ $source->nama_penyewa }}<span
                                        class="material-symbols-outlined">arrow_outward</span></a></p>
                        @endif
                        <p>{{ $reason['description'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
    @if (count($shortages) > 0)
        @php
            $pickup = $rental->getScheduledPickupDatetime();
            $suggestions = collect($shortages)->flatMap(fn ($shortage) => $shortage['reasons'])
                ->pluck('suggestion')->unique()->values();
        @endphp
        <div class="rs-action-advice">
            <strong><span class="material-symbols-outlined" aria-hidden="true">task_alt</span>Saran tindakan</strong>
            @foreach ($suggestions as $suggestion)
                <p>{{ $suggestion }}</p>
            @endforeach
        </div>
        <p class="rs-pickup-note {{ $pickup->isPast() ? 'rs-text-danger' : 'rs-text-warning' }}">
            <strong>Sebelum pengambilan {{ $pickup->translatedFormat('d M Y H:i') }} WIB:</strong>
            pastikan kekurangan seluruh barang di atas sudah terpenuhi dan cek ulang ketersediaan pada periode booking ini.
        </p>
    @endif
</div>
