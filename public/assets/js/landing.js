/* Tương tác danh sách 40 mẫu giao diện & thiệp VIP bên trái (Desktop) đồng bộ Dropdown tìm nhanh (Mobile) */
(function () {
    'use strict';

    const grid = document.getElementById('lp-showcase-grid');
    const iframe = document.getElementById('lp-preview-iframe');
    const urlLabel = document.getElementById('lp-preview-url');
    const openBtn = document.getElementById('lp-open-demo-btn');
    const descEl = document.getElementById('lp-preview-desc');
    const stage = document.getElementById('lp-preview-stage');
    const filterSelect = document.getElementById('lp-filter-select');
    const mobileSampleSelect = document.getElementById('lp-mobile-sample-select');

    function activateItem(btn) {
        if (!btn || !grid || !iframe) return;
        const preview = btn.getAttribute('data-lp-preview') || '';
        const openUrl = btn.getAttribute('data-lp-open') || preview;
        const name = btn.getAttribute('data-lp-name') || '';
        const slug = btn.getAttribute('data-lp-slug') || '';
        const desc = btn.getAttribute('data-lp-desc') || '';
        const key = btn.getAttribute('data-lp-key') || '';

        grid.querySelectorAll('[data-lp-item]').forEach((el) => {
            const active = el === btn;
            el.classList.toggle('is-active', active);
            el.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        if (preview) iframe.src = preview;
        if (urlLabel) urlLabel.textContent = slug + '.invitationcard';
        if (openBtn) {
            openBtn.setAttribute('href', openUrl);
            openBtn.textContent = 'Mở demo ' + name;
        }
        if (descEl) descEl.textContent = desc;
        if (mobileSampleSelect && key && mobileSampleSelect.value !== key) {
            mobileSampleSelect.value = key;
            mobileSampleSelect.dispatchEvent(new Event('change'));
        }
    }

    if (grid && iframe) {
        grid.addEventListener('click', (event) => {
            const btn = event.target.closest('[data-lp-item]');
            if (btn) activateItem(btn);
        });
    }

    if (mobileSampleSelect && grid) {
        mobileSampleSelect.addEventListener('change', () => {
            const targetKey = mobileSampleSelect.value;
            const match = grid.querySelector(`[data-lp-key="${targetKey}"]`);
            if (match && !match.classList.contains('is-active')) {
                activateItem(match);
            }
        });
    }

    if (filterSelect && grid) {
        filterSelect.addEventListener('change', () => {
            const target = filterSelect.value || 'all';
            let firstVisible = null;
            let activeVisible = false;
            grid.querySelectorAll('[data-lp-item]').forEach((item) => {
                const grp = item.getAttribute('data-lp-group') || '';
                const hidden = target !== 'all' && grp !== target;
                item.hidden = hidden;
                if (!hidden) {
                    if (!firstVisible) firstVisible = item;
                    if (item.classList.contains('is-active')) activeVisible = true;
                }
            });
            if (!activeVisible && firstVisible) {
                activateItem(firstVisible);
            }
        });
    }

    document.querySelectorAll('[data-lp-viewport]').forEach((vpBtn) => {
        vpBtn.addEventListener('click', () => {
            const mode = vpBtn.getAttribute('data-lp-viewport') || 'desktop';
            document.querySelectorAll('[data-lp-viewport]').forEach((b) => b.classList.toggle('is-active', b === vpBtn));
            if (stage) stage.classList.toggle('is-mobile', mode === 'mobile');
        });
    });

    /* Menu điều hướng di động trên Trang chủ giới thiệu */
    const toggle = document.querySelector('[data-lp-menu-toggle]');
    const menu = document.getElementById('lp-mobile-nav');
    if (toggle && menu) {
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
    }
})();
