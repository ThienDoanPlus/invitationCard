/* Tương tác danh sách 40 mẫu bên trái, chế độ Desktop tỉ lệ 16:10 (1440x900) và mô hình iPhone 14 Pro Max (430x932) */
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

    function setViewportMode(mode) {
        currentMode = mode === 'mobile' ? 'mobile' : 'desktop';
        document.querySelectorAll('[data-lp-viewport]').forEach((b) => {
            b.classList.toggle('is-active', b.getAttribute('data-lp-viewport') === currentMode);
        });
        if (stage) {
            stage.classList.toggle('is-desktop', currentMode === 'desktop');
            stage.classList.toggle('is-mobile', currentMode === 'mobile');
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
            const prefix = (window.IC_I18N && window.IC_I18N['home.open_demo_prefix']) || 'Mở demo';
            openBtn.setAttribute('href', openUrl);
            openBtn.textContent = prefix + ' ' + name;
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
            setViewportMode(mode);
        });
    });

    if (stage && 'ResizeObserver' in window) {
        new ResizeObserver(updatePreviewScale).observe(stage);
    }
    window.addEventListener('resize', updatePreviewScale);
    setViewportMode('desktop');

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

    /* Nút cuộn nhanh lên đầu trang (Auto Top) kèm vòng tiến trình đọc */
    const backTopBtn = document.querySelector('[data-back-top]');
    if (backTopBtn) {
        const progressCircle = backTopBtn.querySelector('[data-back-top-progress]');
        const radius = 21;
        const circumference = 2 * Math.PI * radius;
        if (progressCircle) {
            progressCircle.style.strokeDasharray = String(circumference);
            progressCircle.style.strokeDashoffset = String(circumference);
        }

        let ticking = false;
        const syncBackTop = () => {
            ticking = false;
            const scrollY = window.scrollY || document.documentElement.scrollTop || 0;
            const docH = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const ratio = Math.max(0, Math.min(1, scrollY / docH));
            backTopBtn.classList.toggle('is-visible', scrollY > 260);
            if (progressCircle) {
                progressCircle.style.strokeDashoffset = String(circumference * (1 - ratio));
            }
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(syncBackTop);
            }
        }, { passive: true });
        syncBackTop();

        backTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
