/* Thành phần Dropdown nhỏ gọn thay thế select box khi có từ 5 lựa chọn trở lên hoặc ở không gian hẹp */
(function () {
    'use strict';

    const t = (key, fallback) => (window.IC_I18N && window.IC_I18N[key]) || fallback;
    let openInstance = null;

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
        const force = select.hasAttribute('data-dropdown')
            || select.closest('.header-actions, .editor-dock, .filter-bar, .dock-select');
        if (!force && optCount < 5) return;

        select.dataset.icDropdownInit = '1';
        select.classList.add('ic-native-select-hidden');

        const wrap = document.createElement('div');
        wrap.className = 'ic-dd';
        if (select.closest('.editor-dock, .header-actions')) {
            wrap.classList.add('ic-dd--compact');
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
            labelSpan.textContent = selOpt ? selOpt.textContent.trim() : '';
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
                btn.textContent = txt;
                if (opt.value === select.value) {
                    btn.classList.add('is-selected');
                    btn.setAttribute('aria-selected', 'true');
                }
                btn.addEventListener('click', () => {
                    if (select.value !== opt.value) {
                        select.value = opt.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    syncLabel();
                    closeAll();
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

        select.addEventListener('change', syncLabel);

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
