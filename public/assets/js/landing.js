/* Tương tác danh sách 40 mẫu bên trái, chế độ Desktop toàn màn hình 16:10 và mô hình iPhone 14 Pro Max (430x932) */
(function () {
    'use strict';

    const grid = document.getElementById('lp-showcase-grid');
    const shell = document.getElementById('lp-preview-shell');
    const iframe = document.getElementById('lp-preview-iframe');
    const urlLabel = document.getElementById('lp-preview-url');
    const openBtn = document.getElementById('lp-open-demo-btn');
    const exitFsBtn = document.getElementById('lp-exit-fs-btn');
    const descEl = document.getElementById('lp-preview-desc');
    const stage = document.getElementById('lp-preview-stage');
    const filterSelect = document.getElementById('lp-filter-select');
    const mobileSampleSelect = document.getElementById('lp-mobile-sample-select');

    let currentMode = 'desktop';

    function updatePreviewScale() {
        if (!stage) return;
        const stageW = Math.max(280, stage.clientWidth);
        if (currentMode === 'desktop') {
            const scale = Math.min(1, stageW / 1440);
            stage.style.setProperty('--desktop-scale', scale.toFixed(4));
        } else {
            const maxPhoneH = Math.max(460, window.innerHeight - 190);
            const scaleW = (stageW - 24) / 454;
            const scaleH = maxPhoneH / 956;
            const scale = Math.max(0.42, Math.min(0.84, scaleW, scaleH));
            stage.style.setProperty('--phone-scale', scale.toFixed(4));
        }
    }

    function setFullscreen(enabled) {
        if (!shell) return;
        shell.classList.toggle('is-fullscreen', enabled);
        if (exitFsBtn) exitFsBtn.hidden = !enabled;
        document.body.style.overflow = enabled ? 'hidden' : '';
        requestAnimationFrame(updatePreviewScale);
    }

    function setViewportMode(mode, expandDesktopFullscreen) {
        currentMode = mode === 'mobile' ? 'mobile' : 'desktop';
        document.querySelectorAll('[data-lp-viewport]').forEach((b) => {
            b.classList.toggle('is-active', b.getAttribute('data-lp-viewport') === currentMode);
        });
        if (stage) {
            stage.classList.toggle('is-desktop', currentMode === 'desktop');
            stage.classList.toggle('is-mobile', currentMode === 'mobile');
        }
        if (currentMode === 'mobile') {
            setFullscreen(false);
        } else if (expandDesktopFullscreen) {
            setFullscreen(true);
        }
        requestAnimationFrame(updatePreviewScale);
    }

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
            setViewportMode(mode, mode === 'desktop');
        });
    });

    if (exitFsBtn) {
        exitFsBtn.addEventListener('click', () => setFullscreen(false));
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && shell && shell.classList.contains('is-fullscreen')) {
            setFullscreen(false);
        }
    });

    if (stage && 'ResizeObserver' in window) {
        new ResizeObserver(updatePreviewScale).observe(stage);
    }
    window.addEventListener('resize', updatePreviewScale);
    setViewportMode('desktop', false);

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
