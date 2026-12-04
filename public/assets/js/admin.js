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

    // Kiểm tra kết nối và sao chép mã Google Apps Script tại /admin/settings#luu-tru-anh
    const gdriveTestBtn = document.querySelector('[data-gdrive-test]');
    const gdriveResult = document.querySelector('[data-gdrive-test-result]');
    const gdriveWebhookInput = document.getElementById('gdrive-webhook-url');
    const gdriveSecretInput = document.getElementById('gdrive-secret');
    const gdriveFolderInput = document.getElementById('gdrive-folder-id');
    const gdriveCopyBtn = document.querySelector('[data-gdrive-copy-script]');
    const gdriveCodeEl = document.getElementById('gdrive-apps-script-code');

    if (gdriveTestBtn && window.IC) {
        gdriveTestBtn.addEventListener('click', async () => {
            const url = (gdriveWebhookInput?.value || '').trim();
            const secret = (gdriveSecretInput?.value || '').trim();
            const folder = (gdriveFolderInput?.value || '').trim();
            if (!url) {
                if (gdriveResult) {
                    gdriveResult.className = 'gdrive-test-result is-err';
                    gdriveResult.textContent = 'Vui lòng dán URL Google Apps Script trước khi kiểm tra.';
                }
                return;
            }

            gdriveTestBtn.disabled = true;
            if (gdriveResult) {
                gdriveResult.className = 'gdrive-test-result';
                gdriveResult.textContent = 'Đang kiểm tra kết nối tới Google Drive...';
            }
            try {
                const fd = new FormData();
                fd.append('gdrive_webhook_url', url);
                fd.append('gdrive_secret', secret);
                fd.append('gdrive_folder_id', folder);
                const res = await window.IC.postForm('/admin/settings/gdrive-test', fd);
                if (gdriveResult) {
                    gdriveResult.className = 'gdrive-test-result ' + (res.ok ? 'is-ok' : 'is-err');
                    gdriveResult.textContent = res.message || (res.ok ? 'Kết nối thành công.' : 'Kết nối thất bại.');
                }
            } finally {
                gdriveTestBtn.disabled = false;
            }
        });
    }

    if (gdriveCopyBtn && gdriveCodeEl && window.IC) {
        gdriveCopyBtn.addEventListener('click', async () => {
            let code = gdriveCodeEl.textContent || '';
            const liveSecret = (gdriveSecretInput?.value || '').trim().replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            const rawFolder = (gdriveFolderInput?.value || '').trim();
            const folderMatch = rawFolder.match(/\/folders\/([A-Za-z0-9_-]{10,120})/) || rawFolder.match(/^[A-Za-z0-9_-]{10,120}$/);
            const liveFolder = folderMatch ? (folderMatch[1] || folderMatch[0]) : '';
            if (liveSecret) {
                code = code.replace(/const SECRET_TOKEN = '[^']*';/, `const SECRET_TOKEN = '${liveSecret}';`);
            }
            code = code.replace(/const DEFAULT_ROOT_FOLDER_ID = '[^']*';/, `const DEFAULT_ROOT_FOLDER_ID = '${liveFolder}';`);
            gdriveCodeEl.textContent = code;

            const copied = await window.IC.copyText(code);
            window.IC.showToast(copied ? 'Đã sao chép mã Google Apps Script.' : 'Không thể sao chép tự động, vui lòng bôi đen để chép.');
        });
    }
})();
