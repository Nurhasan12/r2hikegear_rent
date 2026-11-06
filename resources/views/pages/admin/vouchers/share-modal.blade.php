<style>
    .voucher-management .vc-share-row{padding:0 18px 16px}.voucher-management .vc-share-row .ov-button{width:100%;justify-content:center}.voucher-management .vc-share-row button:disabled{opacity:.45;cursor:not-allowed}
    .vc-share-dialog{margin:auto;padding:0;width:calc(100% - 28px);max-width:760px;max-height:calc(100dvh - 28px);overflow:auto;border:1px solid #e6d9c9;border-radius:22px;background:#fffbf5;color:#563e1d;box-shadow:0 24px 100px #241b1340}
    .vc-share-dialog::backdrop{background:#241b1399;backdrop-filter:blur(5px)}.vc-share-heading{padding:20px 24px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e6d9c9}.vc-share-heading h2{font-size:18px;font-weight:600;margin:0}.vc-share-heading p{font-size:11px;color:#8b7351;margin-top:5px}.vc-share-close{background:transparent;border:0;cursor:pointer;padding:8px;border-radius:8px}
    .vc-share-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;padding:24px}.vc-share-preview{aspect-ratio:9/16;border-radius:16px;background:#e9dfd0;overflow:hidden;display:grid;place-items:center;font-size:12px}.vc-share-preview img{display:block;width:100%;height:auto}.vc-share-controls{display:flex;flex-direction:column;gap:12px}.vc-share-controls .ov-button{justify-content:center}.vc-share-controls button:disabled{opacity:.5;cursor:wait}.vc-share-help{font-size:11px;line-height:1.8;color:#806b50}.vc-share-controls label{font-size:11px;font-weight:600}.vc-share-caption{width:100%;min-height:200px;padding:12px;background:#fff;border:1px solid #e6d9c9;border-radius:10px;font-size:11px;line-height:1.8;color:#66543e;resize:vertical}.vc-share-message{font-size:11px;line-height:1.7;color:#567047}
    @media(max-width:540px){.vc-share-layout{grid-template-columns:1fr;padding:18px}.vc-share-preview{width:100%;max-width:250px;margin:auto}.vc-share-heading{padding:18px}.vc-share-heading h2{font-size:16px}}
</style>
<div x-data="voucherShare" @voucher-share.window="open($event.detail)">
    <dialog x-ref="dialog" class="vc-share-dialog" aria-labelledby="vc-share-title" aria-describedby="vc-share-description" @cancel.prevent="close()" @click="if ($event.target === $refs.dialog) close()">
        <header class="vc-share-heading"><div><h2 id="vc-share-title">Bagikan petualangan hemat.</h2><p>Story 9:16 · PNG 1080 × 1920</p></div><button type="button" @click="close()" class="vc-share-close" aria-label="Tutup berbagi voucher"><span class="material-symbols-outlined">close</span></button></header>
        <div class="vc-share-layout">
            <div class="vc-share-preview" :aria-busy="busy"><img x-show="preview" :src="preview || null" alt="Pratinjau Story voucher R2HIKEGEAR"><span x-show="busy">Menyiapkan Story…</span></div>
            <div class="vc-share-controls">
                <p id="vc-share-description" class="vc-share-help">Siap untuk Instagram Story dan Status WhatsApp. Unduh gambar, lalu pilih dari galeri saat membuat Story atau Status. Di perangkat yang mendukung, gunakan Bagikan gambar untuk memilih aplikasi.</p>
                <button type="button" class="ov-button ov-button-primary" :disabled="!file || busy" @click="download()"><span class="material-symbols-outlined">download</span>Unduh Story</button>
                <button type="button" class="ov-button" :disabled="!file || busy || sharing" @click="share()"><span class="material-symbols-outlined">ios_share</span>Bagikan gambar</button>
                <button type="button" class="ov-button" @click="copyCaption()"><span class="material-symbols-outlined">content_copy</span>Salin caption</button>
                <p class="vc-share-message" role="status" aria-live="polite" x-text="message"></p>
                <label for="vc-share-caption">Caption & syarat voucher</label>
                <textarea id="vc-share-caption" class="vc-share-caption" readonly :value="caption" @focus="$el.select()"></textarea>
            </div>
        </div>
    </dialog>
</div>
