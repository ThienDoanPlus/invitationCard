/* Trình chỉnh sửa trực tiếp nội dung và giao diện dành cho quản trị viên */
(function () {
    'use strict';

    const themeSelect = document.getElementById('editor-theme-select');
    const cardSelect = document.getElementById('editor-card-select');
    const saveAppBtn = document.getElementById('editor-save-appearance');

    if (themeSelect) {
        themeSelect.addEventListener('change', () => {
            document.documentElement.setAttribute('data-theme', themeSelect.value);
        });
    }

    if (saveAppBtn) {
        saveAppBtn.addEventListener('click', async () => {
            const fd = new FormData();
            if (themeSelect) fd.append('theme', themeSelect.value);
            if (cardSelect) fd.append('card_style', cardSelect.value);
            const res = await window.IC.postForm('/admin/content/appearance', fd);
            window.IC.showToast(res.ok ? 'Đã lưu giao diện trang cưới.' : (res.error || 'Không thể lưu giao diện.'));
        });
    }

    document.querySelectorAll('[data-inline-field]').forEach((el) => {
        let initial = el.textContent.trim();
        el.addEventListener('focus', () => {
            initial = el.textContent.trim();
        });
        el.addEventListener('blur', async () => {
            const updated = el.textContent.trim();
            if (updated === initial) return;
            const fd = new FormData();
            fd.append('field', el.getAttribute('data-inline-field') || '');
            fd.append('value', updated);
            const res = await window.IC.postForm('/admin/content/inline', fd);
            if (res.ok) {
                initial = updated;
                window.IC.showToast('Đã lưu thay đổi nội dung.');
            } else {
                el.textContent = initial;
                window.IC.showToast(res.error || 'Không thể lưu thay đổi.');
            }
        });
    });
})();
