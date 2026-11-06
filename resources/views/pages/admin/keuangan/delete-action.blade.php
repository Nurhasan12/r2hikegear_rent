<div class="fn-record-actions fn-noprint">
    <button type="button" class="cat-action" title="Edit transaksi" aria-label="Edit transaksi KAS-{{ $transaksi->id }}" @click="editTransaction(@js(['id'=>$transaksi->id,'tanggal'=>$transaksi->tanggal->toDateString(),'jenis'=>$transaksi->jenis,'kategori'=>$transaksi->kategori,'nominal'=>$transaksi->nominal,'keterangan'=>$transaksi->keterangan ?? '', 'affects_profit'=>(bool)$transaksi->affects_profit,'update_url'=>route('admin.keuangan.update',$transaksi)]))"><span class="material-symbols-outlined">edit</span></button>
    <form class="fn-record-delete" action="{{ route('admin.keuangan.destroy', $transaksi) }}" method="POST" onsubmit="return confirm('Hapus catatan transaksi ini? Saldo berjalan, laba, dan rekap bulanan akan ikut berubah.')">
        @csrf @method('DELETE')
        <button class="cat-action cat-action-delete" type="submit" aria-label="Hapus transaksi KAS-{{ $transaksi->id }}" title="Hapus catatan"><span class="material-symbols-outlined">delete</span></button>
    </form>
</div>
