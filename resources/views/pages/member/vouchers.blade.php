<section class="program-card" x-show="tab === 'vouchers'">
    <p class="ms-eyebrow">UNTUK PERJALANAN BERIKUTNYA</p><h2>Voucher untukmu</h2>
    <p class="muted mb-3">Lihat voucher tersedia serta riwayat voucher milikmu. Kuota diperiksa kembali saat pengajuan/konfirmasi sewa.</p>
    <div class="program-grid">
        @forelse($vouchers as $voucher)
            @php
                $remaining = max(0, $voucher->quota - $voucher->total_uses_count);
                $personalRemaining = max(0, $voucher->per_member_limit - $voucher->member_uses_count);
                $voucherStatus = !$voucher->active ? 'Nonaktif' : ($voucher->ends_on->lt(today()) ? 'Kedaluwarsa' : ($voucher->starts_on->gt(today()) ? 'Belum berlaku' : ($remaining === 0 ? 'Kuota habis' : ($personalRemaining === 0 ? 'Batas pemakaian tercapai' : 'Masih tersedia'))));
                $available = $voucherStatus === 'Masih tersedia';
            @endphp
            <article class="notice ms-ticket">
                <span class="material-symbols-outlined">confirmation_number</span><strong>{{ $voucher->code }}</strong>
                <p><span class="tag" style="background:{{ $available ? '#ecfdf3' : '#f3ede5' }};color:{{ $available ? '#166534' : '#78634b' }}">{{ $voucherStatus }}</span></p>
                <p>{{ $voucher->type === 'percent' ? $voucher->value.'%' : 'Rp '.number_format($voucher->value,0,',','.') }} · Minimum Rp {{ number_format($voucher->min_rental,0,',','.') }}</p>
                <p class="muted">Sisa kuota umum {{ $remaining }} · sisa pemakaianmu {{ $personalRemaining }} kali</p>
                <p class="muted">{{ $voucher->member_history_count > 0 ? 'Sudah pernah kamu pakai '.$voucher->member_history_count.' kali' : 'Belum pernah kamu pakai' }}. Pemakaian yang masih dihitung: {{ $voucher->member_uses_count }}/{{ $voucher->per_member_limit }}.</p>
                <p class="muted">{{ $voucher->starts_on->format('d M Y') }} – {{ $voucher->ends_on->format('d M Y') }}@if($voucher->max_discount) · Maks. potongan Rp {{ number_format($voucher->max_discount,0,',','.') }}@endif</p>
            </article>
        @empty
            <div class="ms-empty"><span class="material-symbols-outlined">confirmation_number</span><h3>Belum ada voucher.</h3><p>Voucher tersedia dan riwayat pemakaianmu akan muncul di sini.</p></div>
        @endforelse
    </div>
</section>
