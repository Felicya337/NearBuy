const modal = document.getElementById('info-modal');

if (modal) {
    const panels = modal.querySelectorAll('[data-info-panel]');
    const keys = [...panels].map((p) => p.dataset.infoPanel);
    let lastFocus = null;

    const open = (key) => {
        const target = modal.querySelector(`[data-info-panel="${key}"]`);
        if (!target) return;
        panels.forEach((p) => (p.hidden = p !== target));
        modal.setAttribute('aria-labelledby', `info-title-${key}`);
        lastFocus = document.activeElement;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('info-open');
        setTimeout(() => target.querySelector('[data-info-focus]')?.focus(), 150);
    };

    const close = (restoreFocus = true) => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('info-open');
        if (restoreFocus) lastFocus?.focus?.();
    };

    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-open-info]');
        if (opener) {
            e.preventDefault();
            return open(opener.dataset.openInfo);
        }
        if (e.target.closest('[data-info-close]')) return close();
        // tombol "Daftar Sekarang" di dalam modal info: tutup info, modal daftar dibuka oleh register.js
        if (e.target.closest('[data-open-register]') && modal.classList.contains('is-open')) close(false);
    });

    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('is-open')) return;
        if (e.key === 'Escape') return close();
        if (e.key === 'Tab') {
            const f = [...modal.querySelectorAll('a[href], button:not([disabled])')].filter(
                (el) => el.offsetParent !== null,
            );
            if (!f.length) return;
            const first = f[0],
                last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    // buka langsung kalau URL berisi /#tentang atau /#cara-kerja
    const hash = location.hash.slice(1);
    if (keys.includes(hash)) open(hash);
}
