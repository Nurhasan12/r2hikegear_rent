@extends('layouts.landing')
@section('content')
<main class="program max-w-6xl mx-auto px-5 pt-32 pb-16">
    <div class="row justify-between mb-6"><div><p class="muted">RUANG MEMBER</p><h1>Halo, {{ $member->name }}</h1><p class="muted">{{ $member->phone }} • {{ $member->member_status === 'active' ? 'Member aktif' : 'Member nonaktif' }}</p></div>
    <div class="row"><a class="program-button" href="{{ route('katalog.lengkap') }}">Sewa perlengkapan</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form></div></div>
    @include('partials.program-feedback')
    @if($member->member_status !== 'active')<div class="notice">Akun nonaktif tetap dapat melihat riwayat. Pengumpulan dan penukaran poin dinonaktifkan.</div>@endif
    <div class="program-grid">
        <div class="program-card"><p class="muted">SALDO POIN TERSEDIA</p><p class="stat">{{ \App\Support\PointAmount::label($member->point_units) }}</p><p class="muted">Tidak kedaluwarsa selama program aktif</p></div>
        <div class="program-card"><p class="muted">POTONGAN YANG DAPAT DITUKAR</p><p class="stat">Rp {{ number_format($member->member_status === 'active' && $member->point_units >= $rule->redeem_min_units ? intdiv($member->point_units, $rule->redeem_step_units) * $rule->redeem_value : 0, 0, ',', '.') }}</p><p class="muted">Melalui persetujuan admin, sesuai nilai transaksi</p></div>
        <div class="program-card"><h2>Ketentuan poin</h2><p>Rp {{ number_format($rule->earn_rupiah, 0, ',', '.') }} = {{ \App\Support\PointAmount::label($rule->earn_units) }} poin.</p><p>{{ \App\Support\PointAmount::label($rule->redeem_step_units) }} poin = Rp {{ number_format($rule->redeem_value, 0, ',', '.') }}.</p><p class="muted">Minimum {{ \App\Support\PointAmount::label($rule->redeem_min_units) }} poin. Poin masuk setelah selesai dan lunas. Tidak dapat diuangkan/dipindahkan. Voucher dan poin tidak dipakai bersamaan.</p></div>
    </div>
    <section class="program-card"><h2>Riwayat transaksi</h2><p class="muted mb-4">Hanya transaksi yang dibuat saat masuk akun ini. Harga pengajuan dapat diperbarui saat konfirmasi admin.</p>
        @forelse($rentals as $rental)
        <article class="border-b border-neutral-200 py-4"><div class="row justify-between"><div><strong>{{ $rental->kode_sewa }}</strong> <span class="tag">{{ $rental->status }}</span><p class="muted">{{ $rental->tgl_sewa->format('d M Y') }} – {{ $rental->tgl_kembali->format('d M Y') }} • {{ $rental->paid_at ? 'Lunas' : 'Belum lunas' }}</p></div><strong>Rp {{ number_format($rental->net_rental, 0, ',', '.') }}</strong></div>
        <ul class="mt-2">@foreach($rental->items as $item)<li>{{ $item->product?->nama ?? 'Produk lama' }} × {{ $item->qty }} — Rp {{ number_format($item->harga_unit, 0, ',', '.') }}/hari @if($item->discount_bps) <del>Rp {{ number_format($item->normal_price, 0, ',', '.') }}</del> (diskon {{ $item->discount_bps / 100 }}%) @endif</li>@endforeach</ul>
        <p class="muted">Potongan voucher Rp {{ number_format($rental->voucher_discount, 0, ',', '.') }} • Poin Rp {{ number_format($rental->point_discount, 0, ',', '.') }} • Refund Rp {{ number_format($rental->refunded_rental, 0, ',', '.') }}</p>
        @if($rental->redemption)<p class="mt-2">Penukaran {{ \App\Support\PointAmount::label($rental->redemption->units) }} poin: <span class="tag">{{ $rental->redemption->status }}</span></p>
        @elseif($member->member_status === 'active' && in_array($rental->status, ['pending','booking']) && !$rental->paid_at && !$rental->requested_voucher)
        @php($redemptionRule = $rental->point_rule_snapshot ?? $rule->snapshot())
        <p class="muted mt-2">Aturan transaksi: minimum {{ \App\Support\PointAmount::label($redemptionRule['redeem_min_units']) }} poin, kelipatan {{ \App\Support\PointAmount::label($redemptionRule['redeem_step_units']) }} poin.</p>
        <form method="POST" action="{{ route('member.redeem', $rental) }}" class="row mt-3">@csrf<label class="mb-0">Poin yang diajukan<input name="points" inputmode="decimal" placeholder="{{ \App\Support\PointAmount::display($redemptionRule['redeem_min_units']) }}" required></label><button>Ajukan penukaran</button></form>
        @endif</article>
        @empty<p>Belum ada transaksi. Pilih perlengkapan untuk memulai sewa.</p>@endforelse
        <div class="mt-4">{{ $rentals->withQueryString()->links() }}</div>
    </section>
    <section class="program-card"><h2>Riwayat poin</h2>@include('partials.point-ledger')</section>
    <section class="program-card"><h2>Voucher untukmu</h2><p class="muted mb-3">Masukkan kode saat pengajuan sewa; kelayakan dan kuota diperiksa lagi oleh admin saat konfirmasi.</p><div class="program-grid">@forelse($vouchers as $voucher)<div class="notice"><strong>{{ $voucher->code }}</strong><p class="muted">Sisa kuota {{ max(0, $voucher->quota - $voucher->total_uses_count) }} • Pemakaianmu {{ $voucher->member_uses_count }}/{{ $voucher->per_member_limit }}</p><p>{{ $voucher->type === 'percent' ? $voucher->value.'%' : 'Rp '.number_format($voucher->value,0,',','.') }} • Minimum Rp {{ number_format($voucher->min_rental,0,',','.') }}</p><p class="muted">Berlaku sampai {{ $voucher->ends_on->format('d M Y') }}@if($voucher->max_discount) • Maksimal Rp {{ number_format($voucher->max_discount,0,',','.') }}@endif</p></div>@empty<p>Belum ada voucher yang berlaku.</p>@endforelse</div></section>
    <section class="program-card"><h2>Profil</h2><form method="POST" action="{{ route('member.profile') }}">@csrf<label>Nama lengkap<input name="name" value="{{ old('name', $member->name) }}" required maxlength="255"></label><button>Simpan profil</button> <a href="{{ route('security.edit') }}">Kelola kata sandi</a></form></section>
</main>
@endsection
