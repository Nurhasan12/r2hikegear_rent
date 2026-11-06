const money = (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
export const voucherDiscount = (voucher) => voucher.type === 'percent' ? `${voucher.value}%` : money(voucher.value);
export function voucherCaption(v) {
    return [
        `Petualangan makin hemat bareng R2HIKEGEAR!`,
        `Diskon ${voucherDiscount(v)} dengan kode ${v.code}.`,
        `Min. sewa ${money(v.minimum)}${v.type === 'percent' && v.maximum ? ` · Maks. potongan ${money(v.maximum)}` : ''}.`,
        `Berlaku ${v.starts} – ${v.ends}.`,
        `${v.audience} · Maks. ${v.limit} kali per pelanggan.`,
        'Selama kuota tersedia. Syarat dan ketentuan berlaku.',
        `Sewa perlengkapanmu: ${v.url}`,
    ].join('\n');
}

export function drawVoucherStory(v) {
    const canvas = document.createElement('canvas');
    canvas.width = 1080;
    canvas.height = 1920;
    const c = canvas.getContext('2d');
    if (!c) throw new Error('Canvas unavailable');
    const gradient = c.createLinearGradient(0, 0, 1080, 1920);
    gradient.addColorStop(0, '#342d22'); gradient.addColorStop(1, '#6c593d');
    c.fillStyle = gradient; c.fillRect(0, 0, 1080, 1920);
    // Contour lines and mountain silhouettes are drawn locally for a crisp export.
    c.strokeStyle = '#ffffff10'; c.lineWidth = 2;
    for (let i = 0; i < 15; i++) {
        c.beginPath(); c.ellipse(1080, 170, 170 + i * 52, 120 + i * 60, -.4, 0, Math.PI * 2); c.stroke();
    }
    function mountain(points, color) {
        c.fillStyle = color; c.beginPath(); c.moveTo(0, 1920);
        for (const [x, y] of points) c.lineTo(x, y);
        c.lineTo(1080, 1920); c.closePath(); c.fill();
    }
    mountain([[0, 1610], [250, 1350], [530, 1650], [850, 1290], [1080, 1550]], '#bba48222');
    mountain([[0, 1760], [300, 1530], [610, 1790], [930, 1490], [1080, 1650]], '#241e1a55');
    function text(value, y, size, color = '#fff7e9', weight = 400, maxWidth = 880) {
        c.textAlign = 'center'; c.fillStyle = color;
        c.font = `${weight} ${size}px Arial, sans-serif`;
        while (c.measureText(value).width > maxWidth && size > 16) {
            size -= 1; c.font = `${weight} ${size}px Arial, sans-serif`;
        }
        c.fillText(value, 540, y);
    }
    text('R2HIKEGEAR', 245, 38, '#f3ddbb', 700);
    text('RENTAL OUTDOOR • SITUBONDO & BONDOWOSO', 294, 19, '#d0bfa4');
    text('Keluar sebentar.', 435, 72, '#fff7e9', 700);
    text('Petualangan menanti.', 520, 72, '#fff7e9', 700);
    text('Perlengkapannya, biar kami yang siapkan.', 582, 27, '#ddceb8');
    c.fillStyle = '#fff7ea'; c.beginPath(); c.roundRect(92, 672, 896, 810, 38); c.fill();
    text('VOUCHER SPESIAL', 755, 23, '#8b7351', 700);
    text('HEMAT', 830, 28, '#8b7351', 700);
    text(voucherDiscount(v), 970, 132, '#563e1d', 700, 790);
    text(`Min. sewa ${money(v.minimum)}`, 1036, 27, '#766449');
    if (v.type === 'percent' && v.maximum) text(`Maks. potongan ${money(v.maximum)}`, 1080, 25, '#766449');
    c.setLineDash([10, 12]); c.strokeStyle = '#d5c4aa'; c.lineWidth = 2;
    c.beginPath(); c.moveTo(130, 1120); c.lineTo(950, 1120); c.stroke(); c.setLineDash([]);
    text('PAKAI KODE', 1180, 21, '#8b7351', 700);
    // Split long codes instead of clipping or truncating redeemable characters.
    const lines = v.code.match(/.{1,25}/g) || [''];
    lines.forEach((line, index) => text(line, 1240 + index * 48, 44, '#563e1d', 700, 770));
    text(`${v.starts} – ${v.ends}`, 1370, 25, '#766449');
    text(v.audience, 1424, 25, '#563e1d', 700);
    text(`Maks. ${v.limit} kali per pelanggan · Selama kuota tersedia`, 1558, 23, '#efdfc6');
    text('Syarat dan ketentuan berlaku.', 1598, 22, '#cfbea4');
    text('Siap berangkat? Sewa sekarang.', 1720, 34, '#fff7e9', 700);
    const site = new URL(v.url);
    text(site.host, 1770, 27, '#e0c9a6');
    return canvas;
}

export function registerVoucherShare(Alpine) {
    Alpine.data('voucherShare', () => ({
        voucher: null, preview: '', file: null, busy: false, sharing: false, message: '', caption: '', generation: 0,
        async open(voucher) {
            const generation = ++this.generation;
            this.voucher = voucher; this.file = null; this.busy = true; this.message = '';
            this.caption = voucherCaption(voucher);
            this.releasePreview();
            if (!this.$refs.dialog.open) this.$refs.dialog.showModal();
            try {
                const canvas = drawVoucherStory(voucher);
                const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
                if (generation !== this.generation) return;
                if (!blob) throw new Error('Export failed');
                this.file = new File([blob], `voucher-${voucher.code}.png`, { type: 'image/png' });
                this.preview = URL.createObjectURL(blob);
            } catch { if (generation === this.generation) this.message = 'Gambar belum bisa dibuat. Tutup lalu coba lagi.'; }
            finally { if (generation === this.generation) this.busy = false; }
        },
        download() {
            if (!this.file) return;
            const link = document.createElement('a'); link.href = this.preview; link.download = this.file.name;
            document.body.appendChild(link); link.click(); link.remove();
            this.message = 'Gambar diunduh. Pilih gambar ini dari galeri untuk Story atau Status.';
        },
        async share() {
            if (!this.file || this.sharing) return;
            if (!navigator.canShare?.({ files: [this.file] })) { this.download(); return; }
            this.sharing = true;
            try { await navigator.share({ files: [this.file], title: `Voucher ${this.voucher.code}` }); }
            catch (error) { if (error.name !== 'AbortError') this.message = 'Berbagi belum tersedia. Gunakan Unduh Story untuk menyimpan gambar.'; }
            finally { this.sharing = false; }
        },
        async copyCaption() {
            try { await navigator.clipboard.writeText(this.caption); this.message = 'Caption berhasil disalin.'; }
            catch { this.message = 'Pilih dan salin teks caption di bawah secara manual.'; }
        },
        releasePreview() { if (this.preview) URL.revokeObjectURL(this.preview); this.preview = ''; },
        close() { this.generation++; this.$refs.dialog.close(); this.releasePreview(); this.file = null; },
        destroy() { this.generation++; this.releasePreview(); },
    }));
}
