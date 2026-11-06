<div class="rn-status-stack">
    <span class="rn-status" :class="'rn-status-' + item.status" x-text="statusLabel(item.status)"></span>
    @include('pages.admin.penyewa.partials.lateness')
    <span class="cat-badge cat-badge-care" x-show="item.is_washing">Proses cuci</span>
    <span class="cat-badge cat-badge-empty" x-show="item.status === 'cancelled' && item.can_return">Barang belum kembali</span>
    <span class="ov-caption" x-show="item.is_washing && item.tgl_selesai_cuci" x-text="'Selesai cuci: ' + item.tgl_selesai_cuci"></span>
</div>
