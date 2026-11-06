export function registerRentalCheckout(Alpine) {
    Alpine.data('rentalCheckout', (config) => ({
        ...config,
        verifiedVoucher: null, voucherMessage: '', voucherError: false, checkingVoucher: false, voucherVersion: 0,
        get hasVouchers() { return this.active && this.vouchers.some(v => v.remaining > 0 && v.used < v.limit); },
        init() {
            if (this.guestVoucher) {
                this.mode = 'none';
                ['voucherCode', 'guestPhone', 'rentalSubtotal'].forEach(key => this.$watch(key, () => this.invalidateGuestVoucher()));
                return;
            }
            if (this.mode === 'both' && (!this.enoughPoints || !this.hasVouchers)) {
                this.mode = this.hasVouchers ? 'voucher' : (this.enoughPoints ? 'points' : 'none');
            }
            if ((this.mode === 'points' && !this.enoughPoints) || (this.mode === 'voucher' && !this.hasVouchers)) this.mode = 'none';
        },
        invalidateGuestVoucher() {
            this.voucherVersion++;
            this.verifiedVoucher = null;
            this.checkingVoucher = false;
            this.mode = 'none';
            this.voucherError = false;
            this.voucherMessage = this.voucherCode.trim() ? 'Periksa kode voucher agar potongannya diterapkan ke pesanan terbaru.' : '';
        },
        async checkGuestVoucher() {
            const version = ++this.voucherVersion;
            this.verifiedVoucher = null;
            this.mode = 'none';
            this.voucherMessage = '';
            this.voucherError = false;
            if (!this.voucherCode.trim() || !this.guestPhone.trim() || this.rentalSubtotal <= 0) {
                this.voucherMessage = 'Isi kode voucher, nomor WhatsApp, dan tanggal sewa terlebih dahulu.';
                this.voucherError = true;
                return;
            }
            this.checkingVoucher = true;
            try {
                const response = await fetch(this.voucherCheckUrl, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.$el.closest('form').querySelector('input[name="_token"]').value },
                    body: JSON.stringify({ code: this.voucherCode.trim(), phone: this.guestPhone, subtotal: this.rentalSubtotal }),
                });
                const result = await response.json();
                if (version !== this.voucherVersion) return;
                if (!response.ok) {
                    this.voucherError = true;
                    this.voucherMessage = Object.values(result.errors || {}).flat()[0] || (response.status === 429 ? 'Terlalu banyak pemeriksaan. Coba lagi sebentar.' : 'Voucher belum bisa digunakan. Silakan periksa kembali.');
                    return;
                }
                this.verifiedVoucher = result;
                this.mode = 'voucher';
                this.voucherMessage = result.description;
            } catch {
                if (version !== this.voucherVersion) return;
                this.voucherError = true;
                this.voucherMessage = 'Voucher belum bisa diperiksa. Periksa koneksi lalu coba lagi.';
            } finally {
                if (version === this.voucherVersion) this.checkingVoucher = false;
            }
        },
        clearGuestVoucher() {
            this.voucherCode = '';
            this.invalidateGuestVoucher();
        },
        async submitCheckout(event) {
            if (!this.guestVoucher || !this.voucherCode.trim() || this.verifiedVoucher) return;
            event.preventDefault();
            if (this.checkingVoucher) return;
            const form = event.target;
            await this.checkGuestVoucher();
            if (!this.verifiedVoucher) {
                const input = form.querySelector('#guest-voucher-code');
                input?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                input?.focus({ preventScroll: true });
                return;
            }
            await this.$nextTick();
            form.requestSubmit();
        },
        get usesPoints() { return this.mode === 'points' || this.mode === 'both'; },
        get usesVoucher() { return this.mode === 'voucher' || this.mode === 'both'; },
        get enoughPoints() { return this.active && this.balance >= this.rule.minimum; },
        money(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); },
        points(units) { return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 4 }).format(units / 10000); },
        pointUnits(value) {
            const text = String(value || '').trim();
            if (!/^\d{1,10}(?:\.\d{1,4})?$/.test(text)) return null;
            const [whole, decimal = ''] = text.split('.');
            return Number(whole) * 10000 + Number(decimal.padEnd(4, '0'));
        },
        get selectedVoucher() { return this.vouchers.find(v => v.code === this.voucherCode.trim().toUpperCase()); },
        get pointDiscount() {
            const units = this.pointUnits(this.redeemPoints);
            return units !== null && this.rule.step > 0 ? Math.floor(units / this.rule.step) * this.rule.value : 0;
        },
        get pointIssue() {
            if (!this.enoughPoints) return 'Poin Anda kurang. Minimum penukaran ' + this.points(this.rule.minimum) + ' poin; saldo Anda ' + this.points(this.balance) + ' poin.';
            const units = this.pointUnits(this.redeemPoints);
            if (units === null) return 'Masukkan jumlah poin dengan maksimal 4 angka desimal.';
            if (units < this.rule.minimum) return 'Minimum penukaran ' + this.points(this.rule.minimum) + ' poin.';
            if (units % this.rule.step !== 0) return 'Gunakan kelipatan ' + this.points(this.rule.step) + ' poin.';
            if (units > this.balance) return 'Jumlah poin melebihi saldomu.';
            if (this.pointDiscount + this.voucherDiscount > this.rentalSubtotal) return 'Total potongan poin dan voucher tidak boleh melebihi nilai sewa.';
            return '';
        },
        voucherIssue(voucher) {
            if (!voucher) return 'Kode akan diperiksa admin saat konfirmasi; estimasi potongan belum tersedia.';
            if (voucher.remaining <= 0) return 'Kuota voucher sudah habis.';
            if (voucher.used >= voucher.limit) return 'Batas pemakaian voucher untuk akunmu sudah tercapai.';
            if (this.rentalSubtotal < voucher.minimum) return 'Minimum nilai sewa ' + this.money(voucher.minimum) + '.';
            return '';
        },
        get voucherDiscount() {
            if (this.guestVoucher) return this.mode === 'voucher' ? (this.verifiedVoucher?.discount || 0) : 0;
            if (!this.usesVoucher || this.voucherIssue(this.selectedVoucher)) return 0;
            const voucher = this.selectedVoucher;
            let discount = voucher.type === 'fixed' ? voucher.value : Math.floor((this.rentalSubtotal * voucher.value + 50) / 100);
            if (voucher.type === 'percent' && voucher.maximum !== null) discount = Math.min(discount, voucher.maximum);
            return Math.min(this.rentalSubtotal, discount);
        },
        get estimatedDiscount() { return this.voucherDiscount + (this.usesPoints && !this.pointIssue ? this.pointDiscount : 0); },
        get estimatedTotal() { return Math.max(0, this.rentalSubtotal - this.estimatedDiscount); },
        get estimatedPoints() {
            return this.active && this.rule.rupiah > 0 ? Math.floor(this.estimatedTotal * this.rule.earn / this.rule.rupiah) : 0;
        },
        useMaximumPoints() {
            const maximum = Math.min(this.balance, Math.floor(Math.max(0, this.rentalSubtotal - this.voucherDiscount) / this.rule.value) * this.rule.step);
            this.redeemPoints = String(Math.floor(maximum / this.rule.step) * this.rule.step / 10000);
        },
    }));
}
