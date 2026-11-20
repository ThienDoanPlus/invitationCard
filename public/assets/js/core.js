/* Tiện ích nền tảng phía trình duyệt: CSRF, AJAX, Toast và sao chép bộ nhớ tạm */
(function () {
    'use strict';

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

    function showToast(message) {
        const el = document.getElementById('ic-toast');
        if (!el) return;
        el.textContent = message;
        el.hidden = false;
        clearTimeout(el._timer);
        el._timer = setTimeout(() => {
            el.hidden = true;
        }, 2800);
    }

    async function postForm(url, formData) {
        if (!formData.has('csrf_token') && csrfToken) {
            formData.append('csrf_token', csrfToken);
        }
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfToken,
                'Accept': 'application/json',
            },
        });
        const data = await res.json().catch(() => ({ ok: false, error: 'Phản hồi máy chủ không hợp lệ.' }));
        if (!res.ok && data.ok !== false) {
            return { ok: false, error: data.error || 'Có lỗi xảy ra, vui lòng thử lại.' };
        }
        return data;
    }

    async function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(text);
                return true;
            } catch (_) {
                // Dự phòng khi trình duyệt hạn chế Clipboard API
            }
        }
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        let ok = false;
        try {
            ok = document.execCommand('copy');
        } catch (_) {
            ok = false;
        }
        ta.remove();
        return ok;
    }

    document.addEventListener('click', async (event) => {
        const closeBtn = event.target.closest('.flash-close');
        if (closeBtn) {
            const banner = closeBtn.closest('.flash-banner');
            if (banner) banner.remove();
            return;
        }

        const copyBtn = event.target.closest('[data-copy-text]');
        if (copyBtn) {
            const text = copyBtn.getAttribute('data-copy-text') || '';
            const ok = await copyText(text);
            showToast(ok ? 'Đã sao chép vào bộ nhớ tạm.' : 'Không thể sao chép tự động, vui lòng chép thủ công.');
        }
    });

    window.IC = {
        csrfToken,
        showToast,
        postForm,
        copyText,
    };
})();
