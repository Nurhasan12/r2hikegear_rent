@extends('layouts.admin')
@section('content')
<div class="program p-5 md:p-8"><p class="muted">ADMIN / LAPORAN MEMBER</p><h1>Leaderboard member</h1><p class="muted mb-6">Transaksi selesai dan lunas • {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }} • Asia/Jakarta</p>
@include('partials.program-feedback')
<section class="program-card">@include('partials.report-period',['leaderboard'=>true])
<div class="table-wrap"><table><thead><tr><th>Peringkat</th><th>Member</th><th>Nomor HP</th><th>Transaksi selesai & lunas</th><th>Total nilai sewa bersih</th></tr></thead><tbody>@forelse($rows as $index => $row)<tr><td><strong>#{{ $index+1 }}</strong></td><td><a href="{{ route('admin.members.show',$row['member']) }}">{{ $row['member']->name }}</a></td><td>{{ $row['member']->phone }}</td><td>{{ $row['count'] }}</td><td>Rp {{ number_format($row['value'],0,',','.') }}</td></tr>@empty<tr><td colspan="5">Belum ada transaksi member selesai dan lunas pada periode ini.</td></tr>@endforelse</tbody></table></div>
<p class="muted mt-4">Refund sebagian mengurangi nilai sewa. Refund penuh dan pembatalan dikecualikan.</p></section></div>
@endsection
