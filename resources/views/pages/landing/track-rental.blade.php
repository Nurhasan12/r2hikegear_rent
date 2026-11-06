@extends('layouts.landing')
@section('content')
    @include('pages.landing.track-rental-style')
    <main class="rental-tracking">
        <header class="rt-heading">
            <p class="rt-eyebrow">R2HIKEGEAR · PERJALANAN PESANANMU</p>
            <h1>Sudah sampai tahap mana?</h1>
            <p>Cek status, perlengkapan, dan tagihan sewa dengan kode rentalmu.</p>
        </header>

        <section class="rt-search-card" aria-label="Cari pesanan">
            <form method="GET" action="{{ route('rental.track') }}">
                <label for="rental-code">Kode rental</label>
                <div class="rt-search-row">
                    <div class="rt-search-input"><span class="material-symbols-outlined">confirmation_number</span><input
                            id="rental-code" name="kode" value="{{ old('kode', $code) }}"
                            placeholder="Contoh: REN-XXXXXXXXXX" maxlength="50" autocomplete="off"
                            autocapitalize="characters" spellcheck="false" required></div>
                    <button type="submit"><span class="material-symbols-outlined">search</span>Lacak pesanan</button>
                </div>
                <p class="rt-help">Kode rental tersedia pada pesan konfirmasi WhatsApp atau dashboard member.</p>
                @error('kode')
                    <p class="rt-error" role="alert">{{ $message }}</p>
                @enderror
            </form>
        </section>

        @if ($code !== '' && !$rental)
            <section class="rt-empty" role="status"><span class="material-symbols-outlined">search_off</span>
                <h2>Pesanan belum ditemukan</h2>
                <p>Periksa kembali kode rentalmu. Pastikan semua huruf, angka, dan tanda hubung sudah sesuai.</p>
            </section>
        @elseif ($rental)
            @php
                $money = fn($value) => 'Rp ' . number_format($value, 0, ',', '.');
                $statuses = [
                    'pending' => ['Menunggu konfirmasi', 'Pesanan diterima dan sedang menunggu konfirmasi admin.'],
                    'booking' => [
                        'Booking dikonfirmasi',
                        'Pesanan sudah dikonfirmasi. Ambil perlengkapan sesuai jadwal.',
                    ],
                    'active' => ['Sedang disewa', 'Perlengkapan sudah diambil. Selamat menikmati petualanganmu!'],
                    'completed' => [
                        'Selesai',
                        'Pengembalian perlengkapan sudah tercatat. Terima kasih sudah berpetualang bersama kami.',
                    ],
                    'cancelled' => ['Dibatalkan', 'Pesanan ini dibatalkan. Hubungi admin jika memerlukan bantuan.'],
                ];
                [$statusLabel, $statusDescription] = $statuses[$rental->status] ?? [
                    'Sedang diproses',
                    'Hubungi admin untuk informasi pesanan.',
                ];
                $steps = [
                    'pending' => 'Diajukan',
                    'booking' => 'Dikonfirmasi',
                    'active' => 'Diambil',
                    'completed' => 'Dikembalikan',
                ];
                $stepIndex = array_search($rental->status, array_keys($steps), true);
                $cancelled = $rental->status === 'cancelled';
                $remaining = $cancelled ? 0 : max(0, (int) $rental->total_harga - (int) $rental->paid_amount);
                $late = $rental->getLatenessInfo();
                $lateFee = $rental->getLateFeeInfo();
            @endphp
            <section class="rt-result" aria-label="Hasil pelacakan">
                <article class="rt-card rt-status-card">
                    <div class="rt-result-head">
                        <div>
                            <p class="rt-eyebrow">PESANAN DITEMUKAN</p>
                            <h2>{{ $rental->kode_sewa }}</h2>
                            <p class="rt-description">Penyewa: <strong>{{ $rental->nama_penyewa }}</strong></p>
                        </div><span class="rt-badge rt-badge-{{ $rental->status }}">{{ $statusLabel }}</span>
                    </div>
                    <p class="rt-description">{{ $statusDescription }}</p>
                    @unless ($cancelled)
                        <ol class="rt-progress" aria-label="Tahap pesanan">
                            @foreach ($steps as $key => $label)
                                <li class="{{ $stepIndex !== false && $loop->index <= $stepIndex ? 'is-done' : '' }}"
                                    @if ($key === $rental->status) aria-current="step" @endif><span
                                        class="rt-step-number">{{ $stepIndex !== false && $loop->index < $stepIndex ? '✓' : $loop->iteration }}</span><span>{{ $label }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endunless
                    @if ($late['is_late'] && $late['type'] !== 'pickup')
                        <p class="rt-late"><span class="material-symbols-outlined">schedule</span>{{ $late['text'] }}</p>
                    @endif
                    <div class="rt-schedule">
                        <div><span>Cabang pengambilan</span><strong>{{ $rental->cabang }}</strong></div>
                        <div><span>Durasi sewa</span><strong>{{ $rental->durasi_sewa }} hari</strong></div>
                        <div><span>Jadwal pengambilan</span><strong>{{ $rental->tgl_sewa->translatedFormat('d M Y') }} ·
                                {{ substr($rental->jam_sewa ?: '12:00', 0, 5) }} WIB</strong></div>
                        <div><span>Jadwal pengembalian</span><strong>{{ $rental->tgl_kembali->translatedFormat('d M Y') }}
                                · {{ substr($rental->jam_kembali ?: '12:00', 0, 5) }} WIB</strong></div>
                        @if ($rental->tgl_diambil)
                            <div><span>Diambil
                                    pada</span><strong>{{ $rental->getActualPickupDatetime()?->translatedFormat('d M Y · H:i') }}
                                    WIB</strong></div>
                        @endif
                        @if ($rental->tgl_dikembalikan)
                            <div><span>Dikembalikan
                                    pada</span><strong>{{ $rental->getActualReturnDatetime()?->translatedFormat('d M Y · H:i') }}
                                    WIB</strong></div>
                        @endif
                    </div>
                </article>

                <div class="rt-columns">
                    <article class="rt-card">
                        <div class="rt-section-head">
                            <h2>Perlengkapan pesanan</h2><span>{{ $rental->items->sum('qty') }} unit</span>
                        </div>
                        @forelse ($rental->items as $item)
                            <div class="rt-product">
                                <div class="rt-product-icon"><span class="material-symbols-outlined">backpack</span></div>
                                <div>
                                    <h3>{{ $item->product?->nama ?? 'Perlengkapan rental' }}</h3>
                                    <p>{{ $item->qty }} unit × {{ $money($item->harga_unit) }} / hari ×
                                        {{ $rental->durasi_sewa }} hari</p>
                                </div>
                                <strong>{{ $money($item->qty * $item->harga_unit * $rental->durasi_sewa) }}</strong>
                            </div>
                        @empty
                            <p class="rt-description">Rincian perlengkapan belum tersedia. Hubungi admin dengan kode rental
                                ini.</p>
                        @endforelse
                    </article>

                    <aside class="rt-card rt-bill">
                        <div class="rt-section-head">
                            <h2>Ringkasan tagihan</h2><span
                                class="rt-payment-label">{{ $cancelled ? 'Dibatalkan' : ($rental->paid_at ? 'Lunas' : ($rental->paid_amount > 0 ? 'DP / bertahap' : 'Belum bayar')) }}</span>
                        </div>
                        <dl>
                            <div>
                                <dt>Subtotal sewa</dt>
                                <dd>{{ $money($rental->rental_subtotal ?? $rental->total_harga - (int) $rental->late_fee + (int) $rental->voucher_discount + (int) $rental->point_discount) }}
                                </dd>
                            </div>
                            @if ($rental->voucher_discount > 0)
                                <div>
                                    <dt>Potongan voucher</dt>
                                    <dd>− {{ $money($rental->voucher_discount) }}</dd>
                                </div>
                            @endif
                            @if ($rental->point_discount > 0)
                                <div>
                                    <dt>Potongan poin</dt>
                                    <dd>− {{ $money($rental->point_discount) }}</dd>
                                </div>
                            @endif
                            @if ($rental->late_fee > 0)
                                <div class="rt-fee">
                                    <dt>Denda · {{ $rental->late_fee_hours }} jam</dt>
                                    <dd>{{ $money($rental->late_fee) }}</dd>
                                </div>
                            @endif
                            <div class="rt-bill-total">
                                <dt>Total tagihan</dt>
                                <dd>{{ $money($rental->total_harga) }}</dd>
                            </div>
                            <div>
                                <dt>Sudah dibayar</dt>
                                <dd>{{ $money($rental->paid_amount) }}</dd>
                            </div>
                            @unless ($cancelled)
                                <div class="rt-bill-remaining">
                                    <dt>Sisa pembayaran</dt>
                                    <dd>{{ $money($remaining) }}</dd>
                                </div>
                            @endunless
                            @if ($rental->refunded_rental > 0)
                                <div>
                                    <dt>Sudah direfund</dt>
                                    <dd>{{ $money($rental->refunded_rental) }}</dd>
                                </div>
                            @endif
                        </dl>
                        @if ($rental->status === 'active' && $lateFee['hours'] > 0)
                            <p class="rt-fee-note">Estimasi denda berjalan
                                <strong>{{ $money($lateFee['amount']) }}</strong> ({{ $lateFee['hours'] }} jam penuh).
                                Belum termasuk total di atas; denda final dicatat saat pengembalian.
                            </p>
                        @endif
                        <p class="rt-help">
                            {{ $cancelled ? 'Tidak ada tagihan lanjutan. Hubungi admin untuk pengembalian pembayaran yang belum diselesaikan.' : ($rental->status === 'pending' ? 'Nilai pengajuan dapat berubah setelah diperiksa dan dikonfirmasi admin.' : 'Pembayaran diperbarui setelah dicatat oleh admin.') }}
                        </p>
                    </aside>
                </div>
                <p class="rt-privacy"><span class="material-symbols-outlined">lock</span>Simpan kode rentalmu. Nomor HP dan alamat
                    tidak ditampilkan di halaman pelacakan.</p>
            </section>
        @else
            <section class="rt-empty"><span class="material-symbols-outlined">travel_explore</span>
                <h2>Semua kabar pesanan, satu kode.</h2>
                <p>Masukkan kode rental untuk melihat perlengkapan yang dipesan, jadwal, status, dan sisa pembayaran. Bisa
                    diakses tanpa login.</p>
            </section>
        @endif
    </main>
@endsection
