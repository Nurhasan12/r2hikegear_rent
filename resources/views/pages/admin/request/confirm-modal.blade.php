<template x-if="detailSewa">
    <div class="cat-modal" x-show="openConfirmModal" x-cloak role="dialog" aria-modal="true" aria-labelledby="request-confirm-title">
        <div class="cat-modal-backdrop" @click="openConfirmModal = false"></div>
        <section class="cat-modal-panel cat-modal-small">
            <header class="cat-modal-head"><div><p class="ov-eyebrow" style="margin:0 0 5px">SIAPKAN PERJALANAN BERIKUTNYA</p><h2 id="request-confirm-title">Setujui pengajuan sewa</h2><p x-text="detailSewa.kode_sewa + ' · ' + detailSewa.nama_penyewa"></p></div><button type="button" class="cat-close" @click="openConfirmModal = false" aria-label="Tutup persetujuan sewa"><span class="material-symbols-outlined">close</span></button></header>
            <form :action="detailSewa.confirm_url" method="POST" @submit="submitDecision($event, 'confirm')" style="display:flex;flex-direction:column;min-height:0;overflow:hidden">
                @csrf
                <div class="cat-modal-scroll">
                    <p class="ov-caption" x-text="detailSewa.cabang + ' · ' + detailSewa.units + ' unit · ' + detailSewa.durasi_sewa + ' hari'"></p>
                    <p class="rq-inline-note">Sudah menerima pembayaran? Catat DP atau langsung lunasi di sini. Pengajuan juga bisa disetujui tanpa pembayaran.</p>
                    <p class="rq-inline-note" x-show="detailSewa.redemption_status === 'pending'">Penukaran poin masih menunggu persetujuan. Selesaikan persetujuan poin sebelum menerima pembayaran, atau lanjutkan tanpa pembayaran.</p>
                    @include('pages.admin.partials.stage-payment', [
                        'requiredSettlement' => false,
                        'remainingExpression' => 'this.confirmationRemaining',
                        'paidExpression' => 'detailSewa.paid_amount',
                        'keyExpression' => 'detailSewa.payment_key',
                    ])
                    <p class="cat-field-note" style="margin-top:12px">Harga dan voucher diperiksa kembali saat disetujui. Pilihan pelunasan memakai total final dari sistem.</p>
                    <label class="cat-toggle" style="margin-top:18px"><input type="checkbox" x-model="notifyWhatsapp">Buka draft WhatsApp saat diproses</label>
                </div>
                <footer class="cat-modal-foot"><button type="button" class="ov-button" @click="openConfirmModal = false">Batal</button><button class="ov-button ov-button-primary" :disabled="submitting"><span class="material-symbols-outlined">check_circle</span>Setujui & simpan</button></footer>
            </form>
        </section>
    </div>
</template>
