<div class="table-wrap"><table>
<thead><tr><th>Waktu</th><th>Jenis / transaksi</th><th>Perubahan</th><th>Saldo sebelum → sesudah</th><th>Alasan / admin</th></tr></thead>
<tbody>@forelse($ledgers as $entry)
<tr><td>{{ $entry->created_at->format('d M Y H:i') }}</td><td>{{ $entry->kind }}<br>{{ $entry->sewa?->kode_sewa }}</td>
<td>{{ \App\Support\PointAmount::label($entry->delta_units) }}</td><td>{{ \App\Support\PointAmount::label($entry->before_units) }} → {{ \App\Support\PointAmount::label($entry->after_units) }}</td>
<td>{{ $entry->reason }}@if(auth()->user()->isAdmin())<br><span class="muted">{{ $entry->admin?->name ?? 'Sistem' }}</span>@endif</td></tr>
@empty<tr><td colspan="5">Belum ada riwayat poin.</td></tr>@endforelse</tbody></table></div>
<div class="mt-4">{{ $ledgers->withQueryString()->links() }}</div>
