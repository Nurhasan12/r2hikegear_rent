export function registerHolidayNotice(Alpine) {
    Alpine.data('holidayNotice', (options) => ({
        visible: true,
        bannerDismissed: false,
        upcoming: false,
        timer: null,
        init() {
            this.sync();
            this.timer = setInterval(() => this.sync(), 1000);
            this.$nextTick(() => {
                let dismissed = false;
                try { dismissed = sessionStorage.getItem(options.key) === '1'; } catch { /* Storage is optional. */ }
                if (this.visible && !dismissed) this.open();
            });
        },
        sync() {
            const now = Date.now();
            this.upcoming = now < Date.parse(options.startsAt);
            this.visible = now < Date.parse(options.reopensAt);
            if (!this.visible) this.$refs.dialog.close();
        },
        open() {
            this.sync();
            if (this.visible) this.$refs.dialog.showModal();
        },
        dismiss() {
            this.$refs.dialog.close();
            try { sessionStorage.setItem(options.key, '1'); } catch { /* Storage is optional. */ }
        },
        destroy() { clearInterval(this.timer); },
    }));
}
