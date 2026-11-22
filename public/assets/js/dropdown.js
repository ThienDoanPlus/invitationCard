/* Thành phần Dropdown nhỏ gọn thay thế select box khi có từ 5 lựa chọn trở lên hoặc ở không gian hẹp */
(function () {
    'use strict';

    const t = (key, fallback) => (window.IC_I18N && window.IC_I18N[key]) || fallback;
    let openInstance = null;

    /* Biểu tượng lá cờ vector SVG cho 6 ngôn ngữ hỗ trợ */
    const LANG_FLAGS = {
        vi: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="24" height="16" fill="#DA251D"/><polygon points="12,3.4 13.25,7.2 17.2,7.2 14,9.55 15.2,13.3 12,11 8.8,13.3 10,9.55 6.8,7.2 10.75,7.2" fill="#FFCD00"/></svg>',
        en: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="24" height="16" fill="#012169"/><path d="M0 0 L24 16 M24 0 L0 16" stroke="#FFFFFF" stroke-width="3.2"/><path d="M0 0 L24 16 M24 0 L0 16" stroke="#C8102E" stroke-width="1.6"/><path d="M12 0 V16 M0 8 H24" stroke="#FFFFFF" stroke-width="4.6"/><path d="M12 0 V16 M0 8 H24" stroke="#C8102E" stroke-width="2.6"/></svg>',
        zh: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="24" height="16" fill="#DE2910"/><polygon points="5.2,2.4 5.9,4.5 8.1,4.5 6.3,5.8 7,7.9 5.2,6.6 3.4,7.9 4.1,5.8 2.3,4.5 4.5,4.5" fill="#FFDE00"/><circle cx="10.2" cy="2.6" r="0.7" fill="#FFDE00"/><circle cx="11.6" cy="4.2" r="0.7" fill="#FFDE00"/><circle cx="11.6" cy="6.4" r="0.7" fill="#FFDE00"/><circle cx="10.2" cy="8" r="0.7" fill="#FFDE00"/></svg>',
        th: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="24" height="16" fill="#A51931"/><rect y="2.67" width="24" height="10.66" fill="#FFFFFF"/><rect y="5.33" width="24" height="5.34" fill="#2D2A4A"/></svg>',
        lo: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="24" height="16" fill="#CE1126"/><rect y="4" width="24" height="8" fill="#002868"/><circle cx="12" cy="8" r="3" fill="#FFFFFF"/></svg>',
        fr: '<svg class="ic-flag-svg" viewBox="0 0 24 16" width="22" height="15" aria-hidden="true"><rect width="8" height="16" fill="#002395"/><rect x="8" width="8" height="16" fill="#FFFFFF"/><rect x="16" width="8" height="16" fill="#ED2939"/></svg>',
    };

    function navigateLanguage(code) {
        if (!code) return;
        try {
            const url = new URL(window.location.href);
            url.searchParams.set('lang', code);
            window.location.assign(url.toString());
        } catch (_) {
            const sep = window.location.search ? '&' : '?';
            window.location.href = window.location.pathname + window.location.search + sep + 'lang=' + encodeURIComponent(code);
        }
    }

    function closeAll() {
        if (!openInstance) return;
        openInstance.wrap.classList.remove('is-open');
        openInstance.trigger.setAttribute('aria-expanded', 'false');
        openInstance.menu.hidden = true;
        openInstance = null;
    }

    function enhanceSelect(select) {
        if (select.dataset.icDropdownInit === '1' || select.multiple) return;
        const optCount = select.options ? select.options.length : 0;
        const isLangSelect = select.classList.contains('lang-select') || select.hasAttribute('data-lang-select');
        const force = select.hasAttribute('data-dropdown')
            || isLangSelect
            || select.closest('.header-actions, .lp-header-actions, .editor-dock, .filter-bar, .dock-select');
        if (!force && optCount < 5) return;

        select.dataset.icDropdownInit = '1';
        select.classList.add('ic-native-select-hidden');

        const wrap = document.createElement('div');
        wrap.className = 'ic-dd';
        if (select.closest('.editor-dock, .header-actions, .lp-header-actions')) {
            wrap.classList.add('ic-dd--compact');
        }
        if (isLangSelect) {
            wrap.classList.add('ic-dd--flag');
        }
        if (select.closest('.editor-dock')) {
            wrap.classList.add('ic-dd--dark', 'is-dropup');
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'ic-dd-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'ic-dd-label';

        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('viewBox', '0 0 16 16');
        chevron.setAttribute('width', '14');
        chevron.setAttribute('height', '14');
        chevron.setAttribute('aria-hidden', 'true');
        chevron.classList.add('ic-dd-caret');
        chevron.innerHTML = '<path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>';

        trigger.append(labelSpan, chevron);

        const menu = document.createElement('div');
        menu.className = 'ic-dd-menu';
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;

        let searchInput = null;
        if (optCount >= 8) {
            const searchWrap = document.createElement('div');
            searchWrap.className = 'ic-dd-search-wrap';
            searchInput = document.createElement('input');
            searchInput.type = 'search';
            searchInput.className = 'ic-dd-search';
            searchInput.placeholder = t('dropdown.search_ph', 'Tìm nhanh...');
            searchWrap.appendChild(searchInput);
            menu.appendChild(searchWrap);
        }

        const list = document.createElement('div');
        list.className = 'ic-dd-list';
        menu.appendChild(list);

        const emptyNote = document.createElement('div');
        emptyNote.className = 'ic-dd-empty';
        emptyNote.textContent = t('dropdown.empty', 'Không tìm thấy kết quả');
        emptyNote.hidden = true;
        menu.appendChild(emptyNote);

        const syncLabel = () => {
            const selOpt = select.options[select.selectedIndex];
            const txt = selOpt ? selOpt.textContent.trim() : '';
            if (isLangSelect && selOpt && LANG_FLAGS[selOpt.value]) {
                labelSpan.innerHTML = LANG_FLAGS[selOpt.value];
                trigger.title = txt;
                trigger.setAttribute('aria-label', txt);
            } else {
                labelSpan.textContent = txt;
            }
            list.querySelectorAll('.ic-dd-opt').forEach((btn) => {
                const active = btn.dataset.value === select.value;
                btn.classList.toggle('is-selected', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        };

        const renderOptions = (filterText) => {
            const q = (filterText || '').trim().toLowerCase();
            list.innerHTML = '';
            let visible = 0;
            Array.from(select.options).forEach((opt) => {
                const txt = (opt.textContent || '').trim();
                if (q && !txt.toLowerCase().includes(q)) return;
                visible++;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ic-dd-opt';
                btn.setAttribute('role', 'option');
                btn.dataset.value = opt.value;
                if (isLangSelect && LANG_FLAGS[opt.value]) {
                    btn.classList.add('ic-dd-opt--flag');
                    btn.innerHTML = LANG_FLAGS[opt.value] + '<span></span>';
                    btn.querySelector('span').textContent = txt;
                } else {
                    btn.textContent = txt;
                }
                if (opt.value === select.value) {
                    btn.classList.add('is-selected');
                    btn.setAttribute('aria-selected', 'true');
                }
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    const prevVal = select.value;
                    select.value = opt.value;
                    syncLabel();
                    closeAll();
                    if (isLangSelect) {
                        if (opt.value !== prevVal || new URLSearchParams(window.location.search).get('lang') !== opt.value) {
                            navigateLanguage(opt.value);
                        }
                        return;
                    }
                    if (prevVal !== opt.value) {
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    trigger.focus();
                });
                list.appendChild(btn);
            });
            emptyNote.hidden = visible > 0;
        };

        renderOptions('');
        syncLabel();

        if (searchInput) {
            searchInput.addEventListener('input', () => renderOptions(searchInput.value));
            searchInput.addEventListener('click', (e) => e.stopPropagation());
        }

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpening = menu.hidden;
            closeAll();
            if (!isOpening) return;

            const rect = trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            const forceUp = select.closest('.editor-dock') !== null;
            wrap.classList.toggle('is-dropup', forceUp || (spaceBelow < 250 && rect.top > 250));

            menu.hidden = false;
            wrap.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openInstance = { wrap, trigger, menu };

            if (searchInput) {
                searchInput.value = '';
                renderOptions('');
                setTimeout(() => searchInput.focus(), 10);
            }
            const activeItem = list.querySelector('.ic-dd-opt.is-selected');
            if (activeItem) activeItem.scrollIntoView({ block: 'nearest' });
        });

        select.addEventListener('change', () => {
            syncLabel();
            if (isLangSelect && select.value) {
                navigateLanguage(select.value);
            }
        });

        select.parentNode.insertBefore(wrap, select);
        wrap.append(select, trigger, menu);
    }

    function initAll() {
        document.querySelectorAll('select').forEach(enhanceSelect);
    }

    document.addEventListener('click', (e) => {
        if (openInstance && !openInstance.wrap.contains(e.target)) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && openInstance) {
            const btn = openInstance.trigger;
            closeAll();
            btn.focus();
        }
    });

    window.ICDropdown = { initAll, enhanceSelect };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
