@extends('layouts.admin')
@section('content')
<div class="program p-5 md:p-8"><p class="muted">ADMIN / PROGRAM MEMBER</p><h1>Voucher member</h1><p class="muted mb-6">Kuota dipakai saat konfirmasi sewa. Pembatalan melepaskan kuota.</p>@include('partials.program-feedback')
<section class="program-card"><h2>Buat voucher</h2><form method="POST" action="{{ route('admin.vouchers.store') }}">@csrf<div class="program-grid">
<label>Kode unik<input name="code" required maxlength="50" value="{{ old('code') }}" placeholder="Contoh: PETUALANG25"></label>
<label>Jenis potongan<select name="type"><option value="fixed" @selected(old('type') === 'fixed')>Nominal rupiah</option><option value="percent" @selected(old('type') === 'percent')>Persentase</option></select></label>
<label>Nilai potongan (rupiah / persen)<input type="number" name="value" required min="1" value="{{ old('value') }}"></label>
<label>Minimum nilai sewa<input type="number" name="min_rental" min="0" value="{{ old('min_rental',0) }}" required></label>
<label>Batas potongan persentase (opsional)<input type="number" name="max_discount" min="1" value="{{ old('max_discount') }}"></label>
<label>Mulai berlaku<input type="date" name="starts_on" value="{{ old('starts_on',today()->toDateString()) }}" required></label>
<label>Berlaku sampai<input type="date" name="ends_on" value="{{ old('ends_on') }}" required></label>
<label>Kuota total<input type="number" name="quota" min="1" value="{{ old('quota',10) }}" required></label>
<label>Batas pemakaian per member<input type="number" name="per_member_limit" min="1" value="{{ old('per_member_limit',1) }}" required></label>
<label>Penerima<select name="member_id"><option value="">Semua member</option>@foreach($members as $member)<option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>{{ $member->name }} • {{ $member->phone }}</option>@endforeach</select></label>
</div><button>Buat voucher</button></form></section>
<section class="program-card"><h2>Daftar voucher</h2><div class="table-wrap"><table><thead><tr><th>Kode / penerima</th><th>Potongan</th><th>Periode</th><th>Penggunaan</th><th>Status</th></tr></thead><tbody>@forelse($vouchers as $voucher)<tr><td><strong>{{ $voucher->code }}</strong><p class="muted">{{ $voucher->member_id ? 'Member #'.$voucher->member_id : 'Semua member' }}</p></td><td>{{ $voucher->type === 'percent' ? $voucher->value.'%' : 'Rp '.number_format($voucher->value,0,',','.') }}<p class="muted">Minimum Rp {{ number_format($voucher->min_rental,0,',','.') }}@if($voucher->max_discount)<br>Maksimal Rp {{ number_format($voucher->max_discount,0,',','.') }}@endif</p></td><td>{{ $voucher->starts_on->format('d M Y') }} – {{ $voucher->ends_on->format('d M Y') }}</td><td>{{ $voucher->uses_count }} / {{ $voucher->quota }}<p class="muted">Maks {{ $voucher->per_member_limit }} per member</p></td><td><form method="POST" action="{{ route('admin.vouchers.toggle',$voucher) }}">@csrf<input type="hidden" name="active" value="{{ $voucher->active ? 0 : 1 }}"><button>{{ $voucher->active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form></td></tr>@empty<tr><td colspan="5">Belum ada voucher.</td></tr>@endforelse</tbody></table></div><div class="mt-4">{{ $vouchers->links() }}</div></section></div>
@endsection
