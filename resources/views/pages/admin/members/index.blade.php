@extends('layouts.admin')
@section('content')
<div class="program p-5 md:p-8"><div class="row justify-between mb-6"><div><p class="muted">ADMIN / MEMBER</p><h1>Member R2HikeGear</h1></div><a href="{{ route('admin.leaderboard') }}" class="program-button">Lihat leaderboard</a></div>
@include('partials.program-feedback')
<section class="program-card"><form method="GET" class="row mb-5"><label class="flex-1">Cari nomor HP<input type="tel" name="phone" placeholder="08 atau +62" value="{{ request('phone') }}"></label><button>Cari member</button><a href="{{ route('admin.members.index') }}">Semua member</a></form>
<div class="table-wrap"><table><thead><tr><th>Member</th><th>Nomor HP</th><th>Status</th><th>Saldo poin</th><th>Transaksi</th><th></th></tr></thead><tbody>
@forelse($members as $member)<tr><td>{{ $member->name }}</td><td>{{ $member->phone }}</td><td>{{ $member->member_status }}</td><td>{{ \App\Support\PointAmount::label($member->point_units) }}</td><td>{{ $member->rentals_count }}</td><td><a href="{{ route('admin.members.show',$member) }}">Cek detail member →</a></td></tr>@empty<tr><td colspan="6">Member tidak ditemukan.</td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $members->links() }}</div></section></div>
@endsection
