/* Tương tác bộ chọn 40 mẫu giao diện & thiệp VIP trên Trang chủ giới thiệu */
(function () {
    'use strict';

    const grid = document.getElementById('lp-showcase-grid');
    const iframe = document.getElementById('lp-preview-iframe');
    const urlLabel = document.getElementById('lp-preview-url');
    const openBtn = document.getElementById('lp-open-demo-btn');
    const descEl = document.getElementById('lp-preview-desc');
    const stage = document.getElementById('lp-preview-stage');
    if (!grid || !iframe) return;

    grid.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-lp-item]');
        if (!btn) return;
        const preview = btn.getAttribute('data-lp-preview') || '';
        const openUrl = btn.getAttribute('data-lp-open') || preview;
        const name = btn.getAttribute('data-lp-name') || '';
        const slug = btn.getAttribute('data-lp-slug') || '';
        const desc = btn.getAttribute('data-lp-desc') || '';

        grid.querySelectorAll('[data-lp-item]').forEach((el) => el.classList.toggle('is-active', el === btn));
        if (preview) iframe.src = preview;
        if (urlLabel) urlLabel.textContent = slug + '.invitationcard';
        if (openBtn) {
            openBtn.setAttribute('href', openUrl);
            openBtn.textContent = 'Mở demo ' + name;
        }
        if (descEl) descEl.textContent = desc;
    });

    document.querySelectorAll('[data-lp-filter]').forEach((filterBtn) => {
        filterBtn.addEventListener('click', () => {
            const target = filterBtn.getAttribute('data-lp-filter') || 'all';
            document.querySelectorAll('[data-lp-filter]').forEach((b) => b.classList.toggle('is-active', b === filterBtn));
            grid.querySelectorAll('[data-lp-item]').forEach((item) => {
                const grp = item.getAttribute('data-lp-group') || '';
                item.hidden = target !== 'all' && grp !== target;
            });
        });
    });

    document.querySelectorAll('[data-lp-viewport]').forEach((vpBtn) => {
        vpBtn.addEventListener('click', () => {
            const mode = vpBtn.getAttribute('data-lp-viewport') || 'desktop';
            document.querySelectorAll('[data-lp-viewport]').forEach((b) => b.classList.toggle('is-active', b === vpBtn));
            if (stage) stage.classList.toggle('is-mobile', mode === 'mobile');
        });
    });
})();


/* Menu điều hướng di động trên Trang chủ giới thiệu */
(function () {
    'use strict';
    const toggle = document.querySelector('[data-lp-menu-toggle]');
    const menu = document.getElementById('lp-mobile-nav');
    if (!toggle || !menu) return;

    const closeMenu = () => {
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const nextHidden = !menu.hidden;
        menu.hidden = nextHidden;
        toggle.setAttribute('aria-expanded', nextHidden ? 'false' : 'true');
    });

    menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', closeMenu));
})();
