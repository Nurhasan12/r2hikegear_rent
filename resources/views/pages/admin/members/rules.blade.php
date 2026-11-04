@extends('layouts.admin')
@section('content')
<div class="program p-5 md:p-8"><p class="muted">ADMIN / PROGRAM MEMBER</p><h1>Aturan poin</h1><p class="muted mb-6">Setiap perubahan menjadi versi baru. Aturan transaksi terkonfirmasi tetap tersimpan.</p>@include('partials.program-feedback')
<section class="program-card"><h2>Jadwalkan aturan baru</h2><form method="POST" action="{{ route('admin.point-rules.store') }}">@csrf<div class="program-grid">
<label>Nilai sewa (rupiah)<input type="number" name="earn_rupiah" min="1" max="100000000" value="{{ old('earn_rupiah',10000) }}" required></label>
<label>Memperoleh poin<input name="earn_points" value="{{ old('earn_points','1') }}" required></label>
<label>Minimum penukaran (poin)<input name="redeem_min" value="{{ old('redeem_min','20') }}" required></label>
<label>Kelipatan penukaran (poin)<input name="redeem_step" value="{{ old('redeem_step','20') }}" required></label>
<label>Potongan per kelipatan (rupiah)<input type="number" name="redeem_value" min="1" value="{{ old('redeem_value',5000) }}" required></label>
<label>Mulai berlaku (WIB)<input type="datetime-local" name="effective_at" value="{{ old('effective_at',now()->addMinute()->format('Y-m-d\TH:i')) }}" required></label>
</div><button>Simpan versi aturan</button></form></section>
<section class="program-card"><h2>Riwayat konfigurasi</h2><div class="table-wrap"><table><thead><tr><th>Versi / berlaku</th><th>Pengumpulan</th><th>Minimum / kelipatan</th><th>Potongan</th><th>Admin</th></tr></thead><tbody>@foreach($rules as $rule)<tr><td>#{{ $rule->id }} • {{ $rule->effective_at->format('d M Y H:i') }}</td><td>Rp {{ number_format($rule->earn_rupiah,0,',','.') }} = {{ \App\Support\PointAmount::label($rule->earn_units) }} poin</td><td>{{ \App\Support\PointAmount::label($rule->redeem_min_units) }} / {{ \App\Support\PointAmount::label($rule->redeem_step_units) }}</td><td>Rp {{ number_format($rule->redeem_value,0,',','.') }}</td><td>{{ $rule->admin_id ? '#'.$rule->admin_id : 'Aturan awal' }}</td></tr>@endforeach</tbody></table></div></section></div>
@endsection
