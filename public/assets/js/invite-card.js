/* Tương tác đóng mở thiệp mời mở đầu và kích hoạt nhạc nền đồng bộ theo chính sách iOS/Zalo WebView (AC-03.2) */
(function () {
    'use strict';

    const overlay = document.querySelector('[data-invite-overlay]');
    if (!overlay) return;

    const triggerMusicOnGesture = () => {
        const audio = document.getElementById('wedding-audio');
        const musicBtn = document.getElementById('music-toggle');
        if (!audio || !audio.paused) return;
        const playPromise = audio.play();
        if (playPromise && typeof playPromise.then === 'function') {
            playPromise.then(() => {
                if (musicBtn) {
                    musicBtn.setAttribute('aria-pressed', 'true');
                    const label = musicBtn.querySelector('[data-music-label]');
                    if (label) label.textContent = 'Tắt nhạc nền';
                }
            }).catch(() => {});
        }
    };

    const dismiss = (immediate, withMusic) => {
        if (withMusic) {
            triggerMusicOnGesture();
        }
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
        btn.addEventListener('click', () => dismiss(false, true));
    });

    const skipBtn = overlay.querySelector('[data-skip-invite]');
    if (skipBtn) {
        skipBtn.addEventListener('click', () => dismiss(true, false));
    }

    document.querySelectorAll('[data-reopen-card]').forEach((btn) => {
        btn.addEventListener('click', reopen);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('is-dismissed')) {
            dismiss(true, false);
        }
    });
})();
