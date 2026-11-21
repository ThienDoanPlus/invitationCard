/* Tiện ích khu vực quản trị: mã QR và thanh điều hướng dạng ngăn kéo (off-canvas drawer) trên thiết bị di động */
(function () {
    'use strict';

    if (window.ICQr) {
        window.ICQr.renderAll();
    }

    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.querySelector('[data-admin-backdrop]');
    const openBtn = document.querySelector('[data-admin-drawer-open]');
    const closeBtn = document.querySelector('[data-admin-drawer-close]');

    if (!sidebar) return;

    const setOpen = (isOpen) => {
        sidebar.classList.toggle('is-open', isOpen);
        if (backdrop) backdrop.hidden = !isOpen;
        if (openBtn) openBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        document.body.style.overflow = isOpen ? 'hidden' : '';
    };

    if (openBtn) openBtn.addEventListener('click', () => setOpen(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
    if (backdrop) backdrop.addEventListener('click', () => setOpen(false));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 980) setOpen(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
            setOpen(false);
        }
    });
})();
