export function confirmationOptions(form, submitter) {
    const method = form.querySelector('[name="_method"]')?.value?.toUpperCase();
    const path = new URL(submitter?.getAttribute('formaction') || form.action, location.href).pathname;
    let title = 'Simpan perubahan?';
    let text = 'Pastikan data yang diisi sudah benar sebelum melanjutkan.';
    let confirmButtonText = 'Ya, simpan';
    let icon = 'question';
    if (method === 'DELETE') {
        title = 'Hapus data ini?';
        text = 'Data yang dihapus tidak dapat dikembalikan.';
        confirmButtonText = 'Ya, hapus';
        icon = 'warning';
    } else if (/\/(cancel|reject)$/.test(path)) {
        title = path.endsWith('/reject') ? 'Tolak pengajuan?' : 'Batalkan penyewaan?';
        text = 'Pastikan transaksi yang dipilih sudah benar.';
        confirmButtonText = 'Ya, lanjutkan';
        icon = 'warning';
    } else if (/\/(pay|refund|confirm|activate|return|finish-washing)$/.test(path)) {
        title = 'Lanjutkan proses ini?';
        text = 'Periksa kembali data barang, waktu, dan pembayaran sebelum melanjutkan.';
        confirmButtonText = 'Ya, lanjutkan';
    }
    return { titleText: title, text: form.dataset.confirm || text, confirmButtonText, icon,
        showCancelButton: true, focusCancel: true, reverseButtons: true };
}

export function registerAlertController(popup) {
    const controller = new AbortController();
    const pending = new WeakSet();
    const approved = new WeakSet();

    // Confirm before Alpine submit handlers run, so cancelling has no side effects.
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented) return;
        if (!document.body.hasAttribute('data-admin-confirm') && !form.hasAttribute('data-confirm')) return;
        if (form.method.toLowerCase() === 'get' || form.dataset.confirm === 'false') return;
        if (new URL(form.action, location.href).pathname.endsWith('/logout')) return;
        if (approved.has(form)) {
            approved.delete(form);
            return;
        }
        event.preventDefault();
        event.stopImmediatePropagation();
        if (pending.has(form)) return;
        pending.add(form);
        const button = event.submitter;
        try {
            const result = await popup.fire(confirmationOptions(form, button));
            if (!result.isConfirmed || !form.isConnected) return;
            approved.add(form);
            // Preserve validation, named buttons, and existing Alpine submit handlers.
            form.requestSubmit(button?.form === form ? button : undefined);
        } finally {
            approved.delete(form);
            pending.delete(form);
        }
    }, { capture: true, signal: controller.signal });

    const showFeedback = () => {
        const notices = [...document.querySelectorAll('.ov-flash, .notice.success, .notice.error')]
            // Livewire navigation can parse noscript contents as DOM elements.
            .filter(element => !element.closest('noscript, template') && !element.dataset.alertShown);
        if (!notices.length) return;
        const errors = notices.filter(element => element.classList.contains('ov-flash-error') || element.classList.contains('error'));
        const messages = (errors.length ? errors : notices).map(element =>
            [...element.querySelectorAll('p')].map(p => p.textContent.trim()).join('\n') || element.textContent.trim());
        notices.forEach(element => { element.hidden = true; element.dataset.alertShown = 'true'; });
        popup.fire({ icon: errors.length ? 'error' : 'success', titleText: errors.length ? 'Periksa kembali' : 'Berhasil',
            text: [...new Set(messages)].join('\n') });
    };
    document.addEventListener('livewire:navigated', showFeedback, { signal: controller.signal });
    document.addEventListener('livewire:navigating', () => popup.close(), { signal: controller.signal });
    queueMicrotask(showFeedback);

    return () => { controller.abort(); popup.close(); };
}
