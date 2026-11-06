@php($remaining = $sewa->status === 'cancelled' ? 0 : max(0, (int) $sewa->total_harga - (int) $sewa->paid_amount))
<div class="program-card">
    <h2>Pembayaran DP & pelunasan</h2>
    @php($lateFee = $sewa->getLateFeeInfo())
    @if ($lateFee['hours'] > 0)
        <p>{{ $sewa->tgl_dikembalikan ? 'Denda keterlambatan' : 'Estimasi denda berjalan' }}:
            <strong>Rp {{ number_format($lateFee['amount'], 0, ',', '.') }}</strong> · {{ $lateFee['hours'] }} jam penuh
        </p>
        <p class="muted">Harga sewa ÷ 24 × jam keterlambatan penuh. Denda mulai setelah terlambat 1 jam dari jadwal
            kembali, dan ditambahkan ke tagihan saat pengembalian disimpan.</p>
    @endif
    <p>Total tagihan{{ $sewa->late_fee > 0 ? ' termasuk denda' : '' }}: <strong>Rp
            {{ number_format($sewa->total_harga, 0, ',', '.') }}</strong></p>
    <p class="muted">Pilihan pelanggan:
        {{ $sewa->payment_method ? strtoupper($sewa->payment_method) : 'Belum dipilih' }}</p>
    <p>Diterima: <strong>Rp {{ number_format($sewa->paid_amount, 0, ',', '.') }}</strong></p>
    <p>Sisa tagihan: <strong>Rp {{ number_format($remaining, 0, ',', '.') }}</strong></p>
    <p>{{ $sewa->status === 'cancelled' ? 'Sewa dibatalkan' : ($sewa->paid_at ? 'Lunas pada ' . $sewa->paid_at->format('d M Y H:i') : ($sewa->paid_amount > 0 ? 'DP / pembayaran bertahap' : 'Belum dibayar')) }}
    </p>
    <p class="muted">Poin masuk setelah selesai dan lunas. Pengakuan laporan:
        {{ $sewa->recognized_at?->format('d M Y H:i') ?? 'Belum memenuhi syarat' }}.</p>
    @if (!$sewa->paid_at && in_array($sewa->status, ['booking', 'active', 'completed']))
        <form method="POST" action="{{ route('admin.rentals.pay', $sewa) }}" class="mt-3">
            @csrf
            <input type="hidden" name="payment_key" value="{{ \Illuminate\Support\Str::uuid() }}">
            <label>Nominal diterima sekarang (Rp)<input type="number" name="amount"
                    min="{{ $remaining === 0 ? 0 : 1 }}" max="{{ $remaining }}" step="1" inputmode="numeric"
                    placeholder="Contoh: 12345" value="{{ old('amount') }}" required></label>
            <label>Metode penerimaan<select name="method" required>
                    <option value="">Pilih metode</option>
                    @foreach (['cash' => 'Cash / tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer bank'] as $key => $label)
                        <option value="{{ $key }}" @selected(old('method') === $key)>{{ $label }}</option>
                    @endforeach
                </select></label>
            <label>Catatan<input name="notes" value="{{ old('notes') }}" maxlength="1000"
                    placeholder="DP booking / pelunasan"></label>
            <button>Simpan pembayaran</button>
        </form>
    @endif
</div>
