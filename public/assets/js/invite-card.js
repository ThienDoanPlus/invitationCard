/* Tương tác đóng mở thiệp mời mở đầu */
(function () {
    'use strict';

    const overlay = document.querySelector('[data-invite-overlay]');
    if (!overlay) return;

    const dismiss = (immediate) => {
        if (immediate) {
            overlay.classList.add('is-dismissed');
            document.body.style.overflow = '';
            return;
        }
        overlay.classList.add('is-opening');
        setTimeout(() => {
            overlay.classList.add('is-dismissed');
            document.body.style.overflow = '';
        }, 520);
    };

    const reopen = () => {
        overlay.classList.remove('is-opening', 'is-dismissed');
        document.body.style.overflow = 'hidden';
    };

    document.body.style.overflow = 'hidden';

    overlay.querySelectorAll('[data-open-invite]').forEach((btn) => {
        btn.addEventListener('click', () => dismiss(false));
    });

    const skipBtn = overlay.querySelector('[data-skip-invite]');
    if (skipBtn) {
        skipBtn.addEventListener('click', () => dismiss(true));
    }

    document.querySelectorAll('[data-reopen-card]').forEach((btn) => {
        btn.addEventListener('click', reopen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('is-dismissed')) {
            dismiss(true);
        }
    });
})();
