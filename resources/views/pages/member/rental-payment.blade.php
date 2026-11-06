@php
    $cancelled = $rental->status === 'cancelled';
    $remaining = $cancelled ? 0 : max(0, (int) $rental->total_harga - (int) $rental->paid_amount);
    $paymentLabel = $cancelled ? 'Sewa dibatalkan' : ($rental->paid_at ? 'Lunas' : ($rental->paid_amount > 0 ? 'DP / pembayaran bertahap' : 'Belum bayar'));
@endphp
<div class="ms-payment">
    <strong>{{ $paymentLabel }}</strong>
    <dl>
        <div><dt>Tagihan sewa</dt><dd>Rp {{ number_format($rental->total_harga - (int) $rental->late_fee, 0, ',', '.') }}</dd></div>
        @if($rental->late_fee > 0)
            <div><dt>Denda telat · {{ $rental->late_fee_hours }} jam</dt><dd>Rp {{ number_format($rental->late_fee, 0, ',', '.') }}</dd></div>
            <div><dt>Total tagihan</dt><dd>Rp {{ number_format($rental->total_harga, 0, ',', '.') }}</dd></div>
        @endif
        <div><dt>Sudah dibayar{{ !$rental->paid_at && $rental->paid_amount > 0 ? ' (DP / bertahap)' : '' }}</dt><dd>Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</dd></div>
        @unless($cancelled)<div><dt>Sisa pembayaran</dt><dd>Rp {{ number_format($remaining, 0, ',', '.') }}</dd></div>@endunless
        @if($rental->refunded_rental > 0)<div><dt>Sudah dikembalikan (refund)</dt><dd>Rp {{ number_format($rental->refunded_rental, 0, ',', '.') }}</dd></div>@endif
    </dl>
    @if($cancelled)
        <p class="muted">Tidak ada tagihan lanjutan. Hubungi admin untuk pengembalian pembayaran yang belum diselesaikan.</p>
    @elseif(!$rental->paid_at)
        <p class="muted">Diperbarui setelah admin mencatat pembayaran. Poin masuk setelah sewa selesai dan lunas.</p>
    @endif
</div>
