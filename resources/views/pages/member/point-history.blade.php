@php
    $pointKinds = ['registration'=>'Bonus pendaftaran','earn'=>'Poin penyewaan','redeem'=>'Penukaran poin','redeem_reversal'=>'Pengembalian poin','earn_reversal'=>'Koreksi poin penyewaan','adjustment'=>'Penyesuaian poin'];
@endphp
<p class="muted mb-4">Lihat poin masuk, penukaran, dan perubahan saldomu.</p>
<div class="table-wrap"><table>
    <thead><tr><th>Waktu / aktivitas</th><th>Perubahan</th><th>Saldo</th><th>Catatan</th></tr></thead>
    <tbody>
        @forelse($ledgers as $entry)
            <tr>
                <td><strong>{{ $pointKinds[$entry->kind] ?? $entry->kind }}</strong><p class="muted">{{ $entry->created_at->format('d M Y · H:i') }}</p><p class="muted">{{ $entry->sewa?->kode_sewa }}</p></td>
                <td style="color:{{ $entry->delta_units >= 0 ? '#6d8253' : '#af7161' }};white-space:nowrap;font-weight:600">{{ $entry->delta_units > 0 ? '+' : '' }}{{ \App\Support\PointAmount::label($entry->delta_units) }}</td>
                <td style="white-space:nowrap">{{ \App\Support\PointAmount::label($entry->before_units) }} → {{ \App\Support\PointAmount::label($entry->after_units) }}</td>
                <td>{{ $entry->reason }}</td>
            </tr>
        @empty
            <tr><td colspan="4"><div class="ms-empty"><span class="material-symbols-outlined">stars</span><h3>Riwayat poinmu dimulai di sini.</h3><p>Bonus, poin sewa, dan penukaran akan tercatat otomatis.</p></div></td></tr>
        @endforelse
    </tbody>
</table></div>
<div class="mt-4">{{ $ledgers->withQueryString()->appends(['tab' => 'points'])->links('pagination.navigate') }}</div>
