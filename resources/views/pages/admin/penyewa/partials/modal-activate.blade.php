<template x-if="operationSewa">
    <div class="cat-modal" x-show="openActivateModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="rental-pickup-title">
        <div class="cat-modal-backdrop" @click="openActivateModal = false"></div>
        <section class="cat-modal-panel cat-modal-small">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">SIAP MEMULAI PERJALANAN</p><h2 id="rental-pickup-title">Serah terima peralatan</h2><p x-text="operationSewa.kode_sewa"></p></div><button type="button" class="cat-close" @click="openActivateModal = false" aria-label="Tutup form pengambilan"><span class="material-symbols-outlined">close</span></button></header>
            <form :action="operationSewa.activate_url" method="POST" @submit="submitRental($event,'pickup')" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
                @csrf
                <div class="cat-modal-scroll"><div class="rq-detail-summary"><div><h3 class="rq-name" style="max-width:none" x-text="operationSewa.nama_penyewa"></h3><p class="ov-caption" x-text="operationSewa.cabang + ' · ' + operationSewa.units + ' unit peralatan'"></p></div><span class="ov-icon"><span class="material-symbols-outlined">handshake</span></span></div><div class="cat-form-grid"><label class="cat-field">Tanggal ambil aktual<input class="cat-input" type="date" name="tgl_diambil" x-model="pickupForm.date" max="{{ today()->toDateString() }}" required></label><label class="cat-field">Jam ambil aktual<input class="cat-input" type="time" name="jam_diambil" x-model="pickupForm.time" required></label><label class="cat-field cat-full">Nama penerima / pengambil<input class="cat-input" type="text" name="nama_pengambil" x-model="pickupForm.name" maxlength="255" placeholder="Nama orang yang mengambil barang" required></label></div>@include('pages.admin.partials.stage-payment', [
    'requiredSettlement' => false,
    'remainingExpression' => 'this.operationSewa.remaining_amount',
    'paidExpression' => 'operationSewa.paid_amount',
    'keyExpression' => 'operationSewa.payment_key',
])
<p class="rq-inline-note">Stok dan ketersediaan diperiksa saat barang diserahkan. Status sewa menjadi aktif setelah disimpan.</p><label class="cat-toggle" style="margin-top:18px"><input type="checkbox" x-model="notifyWhatsapp">Buka draft WhatsApp saat diproses</label></div>
                <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openActivateModal = false">Batal</button><button class="ov-button ov-button-primary" :disabled="submitting"><span class="material-symbols-outlined">check</span>Catat pengambilan</button></footer>
            </form>
        </section>
    </div>
</template>
