/* Tương tác thiệp mời 3D hai bước (Mở cổng hai cánh -> Xem thiệp vòm + RSVP trực tiếp -> Vào trang cưới) và bật nhạc đồng bộ iOS/Zalo */
(function () {
    'use strict';

    let activeOverlay = null;

    const triggerMusicOnGesture = () => {
        if (window.ICMusic && typeof window.ICMusic.start === 'function') {
            window.ICMusic.start();
        }
    };

    const getOverlay = () => document.querySelector('[data-invite-overlay]');

    const openEnvelope = () => {
        const overlay = getOverlay();
        if (!overlay) return;
        triggerMusicOnGesture();
        overlay.classList.add('is-opened');
    };

    const dismiss = (withMusic) => {
        const overlay = getOverlay();
        if (!overlay) return;
        if (withMusic) {
            triggerMusicOnGesture();
        }
        overlay.classList.add('is-dismissed');
        document.body.style.overflow = '';
    };

    const reopen = () => {
        const overlay = getOverlay();
        if (!overlay) return;
        const isVipSheet = overlay.classList.contains('is-vip-sheet');
        overlay.classList.remove('is-dismissed');
        overlay.classList.toggle('is-opened', isVipSheet);
        document.body.style.overflow = 'hidden';
    };

    function bindOverlay(forceShow) {
        const overlay = getOverlay();
        activeOverlay = overlay;
        if (!overlay) return;

        if (forceShow) {
            reopen();
        } else if (!overlay.classList.contains('is-dismissed')) {
            document.body.style.overflow = 'hidden';
        }

        if (overlay.getAttribute('data-ic-bound') === '1') return;
        overlay.setAttribute('data-ic-bound', '1');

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

        // Bấm ra ngoài vùng nền tối của thiệp mở đầu để đóng xem trước nhanh
        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                dismiss(false);
            }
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
                    const tenantPrefix = typeof window.IC_TENANT_PREFIX === 'string' ? window.IC_TENANT_PREFIX : '';
                    const res = await window.IC.postForm(tenantPrefix + '/xac-nhan', fd);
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
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-reopen-card]')) {
            reopen();
        }
    });

    document.addEventListener('keydown', (event) => {
        const overlay = activeOverlay || getOverlay();
        if (event.key === 'Escape' && overlay && !overlay.classList.contains('is-dismissed')) {
            dismiss(false);
        }
    });

    window.ICInviteCard = {
        reopen,
        dismiss,
        openEnvelope,
        rebind(forceShow) {
            bindOverlay(Boolean(forceShow));
        },
    };

    bindOverlay(false);
})();
