/* Tương tác thiệp mời 3D hai bước (Mở cổng hai cánh -> Xem thiệp vòm + RSVP trực tiếp -> Vào trang cưới) và bật nhạc đồng bộ iOS/Zalo */
(function () {
    'use strict';

    const overlay = document.querySelector('[data-invite-overlay]');
    if (!overlay) return;

    const triggerMusicOnGesture = () => {
        if (window.ICMusic && typeof window.ICMusic.start === 'function') {
            window.ICMusic.start();
        }
    };

    const openEnvelope = () => {
        triggerMusicOnGesture();
        overlay.classList.add('is-opened');
    };

    const dismiss = (withMusic) => {
        if (withMusic) {
            triggerMusicOnGesture();
        }
        overlay.classList.add('is-dismissed');
        document.body.style.overflow = '';
    };

    const isVipSheet = overlay.classList.contains('is-vip-sheet');

    const reopen = () => {
        overlay.classList.remove('is-dismissed');
        overlay.classList.toggle('is-opened', isVipSheet);
        document.body.style.overflow = 'hidden';
    };

    if (!overlay.classList.contains('is-dismissed')) {
        document.body.style.overflow = 'hidden';
    }

    overlay.querySelectorAll('[data-open-cover]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            openEnvelope();
        });
    });

    overlay.querySelectorAll('[data-enter-wedding]').forEach((btn) => {
        btn.addEventListener('click', () => dismiss(true));
    });

    const skipBtn = overlay.querySelector('[data-skip-invite]');
    if (skipBtn) {
        skipBtn.addEventListener('click', () => dismiss(false));
    }

    document.querySelectorAll('[data-reopen-card]').forEach((btn) => {
        btn.addEventListener('click', reopen);
    });

    // RSVP nhanh trực tiếp ngay trong tờ thiệp vòm
    const cardRsvp = overlay.querySelector('[data-card-rsvp]');
    if (cardRsvp) {
        const inviteId = cardRsvp.getAttribute('data-invite-id') || '0';
        const promptBox = cardRsvp.querySelector('[data-card-rsvp-prompt]');
        let doneBox = cardRsvp.querySelector('[data-card-rsvp-done]');

        cardRsvp.addEventListener('click', async (event) => {
            if (event.target.closest('[data-card-rsvp-reset]')) {
                if (doneBox) doneBox.hidden = true;
                if (promptBox) promptBox.hidden = false;
                return;
            }
            const choiceBtn = event.target.closest('[data-card-rsvp-choice]');
            if (!choiceBtn) return;
            const status = choiceBtn.getAttribute('data-card-rsvp-choice') || 'yes';
            choiceBtn.disabled = true;
            try {
                const fd = new FormData();
                fd.append('invite_id', inviteId);
                fd.append('status', status);
                fd.append('guests', status === 'yes' ? '1' : '0');
                const res = await window.IC.postForm('/xac-nhan', fd);
                if (res.ok) {
                    if (promptBox) promptBox.hidden = true;
                    if (!doneBox) {
                        doneBox = document.createElement('div');
                        doneBox.className = 'card-rsvp-done';
                        doneBox.setAttribute('data-card-rsvp-done', '');
                        cardRsvp.prepend(doneBox);
                    }
                    doneBox.hidden = false;
                    doneBox.innerHTML = `<p class="card-rsvp-status">${status === 'yes' ? 'Đã xác nhận sẽ tham dự lễ cưới' : 'Đã ghi nhận phản hồi và lời chúc'}</p>`
                        + `<button type="button" class="card-rsvp-change" data-card-rsvp-reset>Đổi câu trả lời</button>`;
                    window.IC.showToast(res.message || 'Đã lưu phản hồi của bạn.');
                } else {
                    window.IC.showToast(res.error || 'Không thể gửi phản hồi.');
                }
            } finally {
                choiceBtn.disabled = false;
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('is-dismissed')) {
            dismiss(false);
        }
    });
})();
