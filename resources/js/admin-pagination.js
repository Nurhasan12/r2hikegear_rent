export function registerAdminPagination(Alpine) {
    Alpine.directive('admin-pagination', (table, _, { cleanup }) => {
        const size = 10;
        let page = 1;
        let signature = '';
        let frame;
        let disposed = false;
        const identities = new WeakMap();
        let nextIdentity = 0;
        const wrapper = table.closest('.cat-table-wrap, .table-wrap, .overflow-x-auto') || table;
        const variants = [...(wrapper.parentElement?.children || [])]
            .filter(el => el.matches('.cat-mobile-list, .cat-grid'));
        const pager = document.createElement('nav');
        pager.className = 'admin-table-pagination';
        pager.setAttribute('aria-label', 'Navigasi tabel, 10 baris per halaman');
        (variants.at(-1) || wrapper).after(pager);

        const rows = () => [...table.tBodies].flatMap(body => [...body.rows])
            .filter(row => !(row.cells.length === 1 && row.cells[0].colSpan > 1));
        const isVisible = (row) => row.style.display !== 'none';
        const identity = (row) => {
            if (!identities.has(row)) identities.set(row, ++nextIdentity);
            return identities.get(row);
        };
        const button = (label, target, disabled = false, active = false) => {
            const el = document.createElement('button');
            el.type = 'button';
            el.textContent = label;
            el.disabled = disabled;
            el.className = active ? 'is-active' : '';
            if (active) el.setAttribute('aria-current', 'page');
            el.addEventListener('click', () => { page = target; render(); });
            return el;
        };
        function render() {
            if (disposed) return;
            const all = rows();
            const filtered = all.filter(isVisible);
            const nextSignature = filtered.map(identity).join(',');
            if (nextSignature !== signature) { page = 1; signature = nextSignature; }
            const pages = Math.max(1, Math.ceil(filtered.length / size));
            page = Math.min(page, pages);
            const visible = new Set(filtered.slice((page - 1) * size, page * size));
            all.forEach(row => row.toggleAttribute('data-admin-page-hidden', !visible.has(row)));
            variants.forEach(variant => {
                const cards = [...variant.children].filter(el => el.tagName !== 'TEMPLATE');
                cards.forEach((card, index) => card.toggleAttribute('data-admin-page-hidden', !visible.has(all[index])));
            });
            pager.replaceChildren();
            pager.hidden = filtered.length <= size;
            if (pager.hidden) return;
            const label = document.createElement('span');
            label.setAttribute('aria-live', 'polite');
            label.textContent = `Menampilkan ${(page - 1) * size + 1}–${Math.min(page * size, filtered.length)} dari ${filtered.length} · 10 per halaman`;
            const controls = document.createElement('div');
            controls.className = 'admin-table-pagination-controls';
            controls.append(button('Sebelumnya', page - 1, page === 1));
            const numbered = [...new Set([1, page - 1, page, page + 1, pages])].filter(n => n > 0 && n <= pages).sort((a, b) => a - b);
            numbered.forEach((number, index) => {
                if (index && number - numbered[index - 1] > 1) {
                    const gap = document.createElement('span');
                    gap.textContent = '…';
                    controls.append(gap);
                }
                controls.append(button(String(number), number, false, page === number));
            });
            controls.append(button('Berikutnya', page + 1, page === pages));
            pager.append(label, controls);
        }
        const schedule = () => {
            if (!frame && !disposed) frame = requestAnimationFrame(() => { frame = null; render(); });
        };
        const observer = new MutationObserver(schedule);
        const watch = { childList: true, subtree: true, attributes: true, attributeFilter: ['style'] };
        observer.observe(table, watch);
        variants.forEach(variant => observer.observe(variant, watch));
        schedule();
        cleanup(() => {
            disposed = true;
            observer.disconnect();
            if (frame) cancelAnimationFrame(frame);
            pager.remove();
        });
    });
}
