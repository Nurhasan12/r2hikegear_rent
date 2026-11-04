<div class="rn-actions">
    <template x-if="item.status === 'booking'"><button type="button" class="cat-action rn-action-primary" @click="showPickup(item)" :aria-label="'Serah terima ' + item.kode_sewa" title="Catat pengambilan"><span class="material-symbols-outlined">handshake</span>Ambil</button></template>
    <template x-if="item.can_return"><button type="button" class="cat-action rn-action-primary" @click="showReturn(item)" :aria-label="'Kembalikan alat ' + item.kode_sewa" title="Catat pengembalian"><span class="material-symbols-outlined">assignment_return</span>Kembali</button></template>
    <template x-if="item.is_washing"><form :action="item.wash_url" method="POST" @submit="if(!confirm('Selesaikan proses cuci untuk ' + item.kode_sewa + '?')) $event.preventDefault()">@csrf<button class="cat-action rn-action-primary" title="Selesaikan pencucian"><span class="material-symbols-outlined">water_drop</span>Selesai cuci</button></form></template>
    <button type="button" class="rq-detail-button" @click="showDetails(item)" :aria-label="'Detail ' + item.kode_sewa"><span class="material-symbols-outlined">visibility</span>Detail</button>
</div>
