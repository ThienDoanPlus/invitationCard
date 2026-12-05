/* Trình chỉnh sửa trực quan toàn diện trên trang cưới: tự động lưu nháp 800ms, tách biệt xuất bản, 8 khối bật/tắt, kéo thả + phóng to ảnh (1.0x-3.0x) */
(function () {
    'use strict';

    const publishBtn = document.getElementById('editor-publish-now');
    const draftStatus = document.getElementById('editor-draft-status');
    const topDraftBar = document.getElementById('editor-top-draft-bar');

    function markUnpublished(isUnpublished) {
        if (topDraftBar) {
            topDraftBar.hidden = !isUnpublished;
        }
        if (publishBtn) {
            publishBtn.classList.toggle('is-live', !isUnpublished);
            publishBtn.classList.toggle('has-draft', isUnpublished);
            publishBtn.textContent = isUnpublished ? 'Xuất bản bản nháp ngay' : 'Đã xuất bản mới nhất';
        }
        if (draftStatus) {
            draftStatus.textContent = isUnpublished
                ? 'Đang có thay đổi chưa xuất bản — khách mời chưa thấy bản cập nhật mới nhất'
                : 'Khách mời đang xem phiên bản mới nhất';
        }
    }

    async function saveAppearance(patch) {
        const fd = new FormData();
        Object.entries(patch).forEach(([k, v]) => fd.append(k, String(v)));
        const res = await window.IC.postForm('/admin/content/appearance', fd);
        if (res.ok) {
            markUnpublished(Boolean(res.unpublished));
            window.IC.showToast('Đã lưu vào bản nháp.');
        } else {
            window.IC.showToast(res.error || 'Không thể lưu thay đổi.');
        }
        return res.ok;
    }

    function extractInitial(fullName, fallback) {
        const clean = String(fullName || '').trim();
        if (!clean) return fallback;
        const parts = clean.split(/\s+/).filter(Boolean);
        const word = parts.length ? parts[parts.length - 1] : clean;
        const match = word.match(/\p{L}/u);
        const ch = match ? match[0] : Array.from(word)[0];
        return ch ? ch.toLocaleUpperCase('vi-VN') : fallback;
    }

    function syncMirroredFields(field, value, sourceEl) {
        if (field === 'groom_name' || field === 'bride_name') {
            const isGroom = field === 'groom_name';
            const initial = extractInitial(value, isGroom ? 'K' : 'T');
            const monoSel = isGroom ? '[data-mono-groom]' : '[data-mono-bride]';
            document.querySelectorAll(monoSel).forEach((node) => {
                node.textContent = initial;
            });
        }
        if (field === 'wedding_lunar_text') {
            document.querySelectorAll('[data-wedding-lunar-display]').forEach((node) => {
                if (node === sourceEl || node === document.activeElement) return;
                node.textContent = value;
            });
            const lunarInput = document.getElementById('editor-wedding-lunar');
            if (lunarInput && lunarInput !== document.activeElement) {
                lunarInput.value = value;
            }
        }
        document.querySelectorAll(`[data-inline-field="${field}"], [data-mirror-field="${field}"]`).forEach((node) => {
            if (node === sourceEl || node === document.activeElement) return;
            node.textContent = value;
        });
    }

    // 1. Tự động lưu bản nháp với debounce 800ms cho các trường văn bản inline (FR-02)
    document.querySelectorAll('[data-inline-field]').forEach((el) => {
        const fieldName = el.getAttribute('data-inline-field') || '';
        let lastSaved = el.textContent.trim();
        let timer = 0;

        const commit = async () => {
            clearTimeout(timer);
            const updated = el.textContent.trim();
            syncMirroredFields(fieldName, updated, el);
            if (updated === lastSaved) return;
            const fd = new FormData();
            fd.append('field', fieldName);
            fd.append('value', updated);
            const res = await window.IC.postForm('/admin/content/inline', fd);
            if (res.ok) {
                lastSaved = res.value !== undefined ? String(res.value) : updated;
                syncMirroredFields(fieldName, lastSaved, el);
                markUnpublished(Boolean(res.unpublished));
                window.IC.showToast('Đã tự động lưu vào bản nháp.');
            } else {
                el.textContent = lastSaved;
                syncMirroredFields(fieldName, lastSaved, el);
                window.IC.showToast(res.error || 'Không thể lưu nội dung.');
            }
        };

        el.addEventListener('input', () => {
            syncMirroredFields(fieldName, el.textContent.trim(), el);
            clearTimeout(timer);
            timer = setTimeout(commit, 800);
        });
        el.addEventListener('blur', commit);
    });

    // 2. Nút Xuất bản rõ ràng trên thanh thông báo phía trên & thanh công cụ đáy (Draft -> Published theo AC-02.2)
    const publishTriggers = document.querySelectorAll('[data-editor-publish-trigger]');
    publishTriggers.forEach((btn) => {
        btn.addEventListener('click', async () => {
            publishTriggers.forEach((b) => { b.disabled = true; });
            try {
                const res = await window.IC.postForm('/admin/content/publish', new FormData());
                if (res.ok) {
                    markUnpublished(false);
                    window.IC.showToast(res.message || 'Đã xuất bản trang cưới cho khách mời.');
                } else {
                    window.IC.showToast(res.error || 'Không thể xuất bản trang cưới.');
                }
            } finally {
                publishTriggers.forEach((b) => { b.disabled = false; });
            }
        });
    });

    // Hộp thoại thân thiện hỏi áp dụng hiệu ứng gợi ý khi chuyển chủ đề
    const themeFxModal = document.getElementById('ic-theme-fx-modal');
    const themeFxTitle = document.getElementById('theme-fx-modal-title');
    const themeFxDesc = themeFxModal ? themeFxModal.querySelector('[data-theme-fx-desc]') : null;
    const themeFxEffectName = themeFxModal ? themeFxModal.querySelector('[data-theme-fx-effect-name]') : null;
    const themeFxAcceptBtn = themeFxModal ? themeFxModal.querySelector('[data-theme-fx-accept]') : null;
    const themeFxKeepBtn = themeFxModal ? themeFxModal.querySelector('[data-theme-fx-keep]') : null;
    const themeFxCancelBtn = themeFxModal ? themeFxModal.querySelector('[data-theme-fx-cancel]') : null;

    function askThemeEffectChoice(themeName, effectLabel) {
        if (!themeFxModal || !themeFxAcceptBtn || !themeFxKeepBtn) {
            return Promise.resolve('apply');
        }
        return new Promise((resolve) => {
            if (themeFxTitle) {
                themeFxTitle.textContent = `Chuyển sang giao diện "${themeName}"`;
            }
            if (themeFxDesc) {
                themeFxDesc.textContent = `Chủ đề này kết hợp rất hài hòa với hiệu ứng "${effectLabel}". Bạn muốn áp dụng ngay hay giữ nguyên hiệu ứng hiện tại?`;
            }
            if (themeFxEffectName) {
                themeFxEffectName.textContent = effectLabel;
            }
            themeFxModal.hidden = false;
            themeFxAcceptBtn.focus();

            const finish = (choice) => {
                themeFxModal.hidden = true;
                themeFxAcceptBtn.removeEventListener('click', onAccept);
                themeFxKeepBtn.removeEventListener('click', onKeep);
                if (themeFxCancelBtn) themeFxCancelBtn.removeEventListener('click', onCancel);
                themeFxModal.removeEventListener('click', onBackdrop);
                document.removeEventListener('keydown', onKeyDown);
                resolve(choice);
            };
            const onAccept = () => finish('apply');
            const onKeep = () => finish('keep');
            const onCancel = () => finish('cancel');
            const onBackdrop = (ev) => {
                if (ev.target === themeFxModal) finish('cancel');
            };
            const onKeyDown = (ev) => {
                if (ev.key === 'Escape') finish('cancel');
            };

            themeFxAcceptBtn.addEventListener('click', onAccept);
            themeFxKeepBtn.addEventListener('click', onKeep);
            if (themeFxCancelBtn) themeFxCancelBtn.addEventListener('click', onCancel);
            themeFxModal.addEventListener('click', onBackdrop);
            document.addEventListener('keydown', onKeyDown);
        });
    }

    // 3. Chọn giao diện trực tiếp — hiển thị hộp thoại thân thiện trước khi đổi hiệu ứng rơi đi kèm (BR-02.2)
    let isSwitchingTheme = false;
    document.querySelectorAll('[data-theme-pick]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (isSwitchingTheme) return;
            const theme = btn.getAttribute('data-theme-pick') || '';
            const themeName = btn.getAttribute('data-theme-name') || theme;
            const defaultEffect = btn.getAttribute('data-default-effect') || 'none';
            const defaultEffectLabel = btn.getAttribute('data-default-effect-label') || defaultEffect;
            if (!theme) return;

            const prevTheme = document.documentElement.getAttribute('data-theme') || '';
            const revertPreview = () => {
                if (!prevTheme) return;
                document.documentElement.setAttribute('data-theme', prevTheme);
                document.querySelectorAll('[data-theme-pick]').forEach((b) => {
                    b.classList.toggle('is-active', b.getAttribute('data-theme-pick') === prevTheme);
                });
            };

            isSwitchingTheme = true;
            document.documentElement.setAttribute('data-theme', theme);
            document.querySelectorAll('[data-theme-pick]').forEach((b) => b.classList.toggle('is-active', b === btn));

            const patch = { theme };
            const fxCanvas = document.getElementById('ic-fx-canvas');
            const currentEffect = fxCanvas ? (fxCanvas.getAttribute('data-effect') || 'none') : 'none';
            if (defaultEffect !== currentEffect) {
                const choice = await askThemeEffectChoice(themeName, defaultEffectLabel);
                if (choice === 'cancel') {
                    isSwitchingTheme = false;
                    revertPreview();
                    return;
                }
                if (choice === 'apply') {
                    patch.effect = defaultEffect;
                    if (window.ICFx) window.ICFx.setEffect(defaultEffect);
                    document.querySelectorAll('[data-fx-chip]').forEach((c) => {
                        c.classList.toggle('is-active', c.getAttribute('data-fx-chip') === defaultEffect);
                    });
                }
            }

            const saved = await saveAppearance(patch);
            if (!saved) {
                isSwitchingTheme = false;
                revertPreview();
                return;
            }

            window.IC.showToast(`Đang cập nhật bố cục giao diện "${themeName}"...`);
            const nextUrl = new URL(window.location.href);
            const hadThemeParam = nextUrl.searchParams.has('theme');
            if (hadThemeParam) {
                nextUrl.searchParams.delete('theme');
                nextUrl.hash = '';
                window.location.replace(nextUrl.pathname + nextUrl.search);
            } else {
                // Xóa #hash trước khi reload để trình duyệt luôn tải lại toàn bộ HTML Hero & bố cục mới từ máy chủ
                if (window.location.hash) {
                    window.history.replaceState(null, '', nextUrl.pathname + nextUrl.search);
                }
                window.location.reload();
            }
        });
    });

    // 4. Chọn kiểu thiệp mở đầu (mở xem trước ngay lập tức), màu chữ và cỡ chữ toàn trang + thiệp mời
    const mainRoot = document.getElementById('dau-trang');
    const cardSelect = document.getElementById('editor-card-select');
    if (cardSelect) {
        cardSelect.addEventListener('change', async () => {
            const pickedStyle = cardSelect.value;
            await saveAppearance({ card_style: pickedStyle });
            try {
                const resp = await fetch('/admin/content/card-preview?card_style=' + encodeURIComponent(pickedStyle), {
                    credentials: 'same-origin',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await resp.json();
                if (data && data.ok && data.html) {
                    const tmp = document.createElement('div');
                    tmp.innerHTML = data.html.trim();
                    const freshOverlay = tmp.querySelector('[data-invite-overlay]');
                    if (freshOverlay) {
                        const existing = document.querySelector('[data-invite-overlay]');
                        if (existing) {
                            existing.replaceWith(freshOverlay);
                        } else {
                            const fx = document.getElementById('ic-fx-canvas');
                            if (fx && fx.parentNode) {
                                fx.parentNode.insertBefore(freshOverlay, fx.nextSibling);
                            } else {
                                document.body.prepend(freshOverlay);
                            }
                        }
                        if (window.ICInviteCard && typeof window.ICInviteCard.rebind === 'function') {
                            window.ICInviteCard.rebind(true);
                        }
                        return;
                    }
                }
            } catch (_) {
                // Dự phòng: cập nhật class tại chỗ và mở lớp thiệp hiện có
            }
            const overlay = document.querySelector('[data-invite-overlay]');
            if (overlay) {
                overlay.className = 'invite-overlay style-' + pickedStyle;
                if (window.ICInviteCard) window.ICInviteCard.reopen();
            }
        });
    }

    const cardColorInput = document.getElementById('editor-card-color');
    const cardColorResetBtn = document.getElementById('editor-color-reset');

    function applyTextColor(color) {
        if (mainRoot) {
            if (color) {
                mainRoot.style.setProperty('--user-text-color', color);
                mainRoot.classList.add('has-custom-text-color');
            } else {
                mainRoot.style.removeProperty('--user-text-color');
                mainRoot.classList.remove('has-custom-text-color');
            }
        }
        const overlay = document.querySelector('[data-invite-overlay]');
        const env = document.querySelector('[data-invite-envelope]');
        if (overlay) overlay.classList.toggle('has-custom-card-color', Boolean(color));
        if (env) {
            if (color) env.style.setProperty('--card-text-color', color);
            else env.style.removeProperty('--card-text-color');
        }
        if (cardColorResetBtn) cardColorResetBtn.hidden = !color;
    }

    if (cardColorInput) {
        cardColorInput.addEventListener('input', () => {
            applyTextColor(cardColorInput.value);
        });
        cardColorInput.addEventListener('change', async () => {
            applyTextColor(cardColorInput.value);
            await saveAppearance({ card_text_color: cardColorInput.value });
        });
    }

    if (cardColorResetBtn) {
        cardColorResetBtn.addEventListener('click', async () => {
            applyTextColor('');
            await saveAppearance({ card_text_color_reset: '1' });
        });
    }

    const cardSizeInput = document.getElementById('editor-card-size');
    function applyFontSize(val) {
        const clamped = Math.max(14, Math.min(32, parseInt(val, 10) || 18));
        const scale = (clamped / 18).toFixed(4);
        if (mainRoot) {
            mainRoot.style.setProperty('--user-font-scale', scale);
            mainRoot.classList.toggle('has-custom-font-size', clamped !== 18);
        }
        const env = document.querySelector('[data-invite-envelope]');
        if (env) {
            env.style.setProperty('--card-font-size', clamped + 'px');
            env.style.setProperty('--card-font-scale', scale);
        }
        return clamped;
    }

    if (cardSizeInput) {
        let sizeTimer = 0;
        cardSizeInput.addEventListener('input', () => {
            const raw = parseInt(cardSizeInput.value, 10);
            if (!Number.isNaN(raw) && raw >= 14 && raw <= 32) {
                applyFontSize(raw);
                clearTimeout(sizeTimer);
                sizeTimer = setTimeout(() => {
                    saveAppearance({ card_font_size: raw });
                }, 450);
            }
        });
        cardSizeInput.addEventListener('change', async () => {
            clearTimeout(sizeTimer);
            const clamped = applyFontSize(cardSizeInput.value);
            cardSizeInput.value = String(clamped);
            await saveAppearance({ card_font_size: clamped });
        });
    }

    // 5. Bật/Tắt 8 khối nội dung chuẩn (FR-02) — ẩn/hiện đồng bộ toàn bộ các section & link điều hướng
    const blocksToggle = document.querySelector('[data-blocks-popover-toggle]');
    const blocksPopover = document.querySelector('[data-blocks-popover]');
    const blocksCountEl = document.querySelector('[data-blocks-count]');

    function updateBlocksCounter() {
        if (!blocksCountEl) return;
        const all = Array.from(document.querySelectorAll('[data-block-toggle]'));
        const checked = all.filter((cb) => cb.checked).length;
        blocksCountEl.textContent = `${checked}/${all.length}`;
    }

    if (blocksToggle && blocksPopover) {
        blocksToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const nextHidden = !blocksPopover.hidden;
            blocksPopover.hidden = nextHidden;
            blocksToggle.setAttribute('aria-expanded', nextHidden ? 'false' : 'true');
        });
        document.addEventListener('click', (event) => {
            if (!blocksPopover.hidden && !event.target.closest('.dock-blocks-anchor')) {
                blocksPopover.hidden = true;
                blocksToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('[data-block-toggle]').forEach((checkbox) => {
        checkbox.addEventListener('change', async () => {
            const block = checkbox.getAttribute('data-block-toggle') || '';
            const visible = checkbox.checked;
            document.querySelectorAll(`[data-block-section="${block}"]`).forEach((section) => {
                section.classList.toggle('is-section-hidden-guest', !visible);
            });
            document.querySelectorAll(`[data-nav-block="${block}"]`).forEach((navLink) => {
                navLink.classList.toggle('is-section-hidden-guest', !visible);
            });
            updateBlocksCounter();

            const fd = new FormData();
            fd.append('block', block);
            fd.append('visible', visible ? '1' : '0');
            const res = await window.IC.postForm('/admin/content/blocks', fd);
            if (res.ok) {
                markUnpublished(Boolean(res.unpublished));
                window.IC.showToast(visible ? 'Đã hiển thị khối trên trang cưới.' : 'Đã ẩn khối khỏi trang cưới.');
            } else {
                checkbox.checked = !visible;
                document.querySelectorAll(`[data-block-section="${block}"]`).forEach((section) => {
                    section.classList.toggle('is-section-hidden-guest', visible);
                });
                document.querySelectorAll(`[data-nav-block="${block}"]`).forEach((navLink) => {
                    navLink.classList.toggle('is-section-hidden-guest', visible);
                });
                updateBlocksCounter();
                window.IC.showToast(res.error || 'Không thể cập nhật khối nội dung.');
            }
        });
    });

    // 5b. Chỉnh sửa trực tiếp Ngày giờ cưới, Âm lịch & Đồng hồ đếm ngược khi bấm vào ngày giờ hoặc đồng hồ
    const dtModal = document.getElementById('ic-datetime-modal');
    const dtForm = document.getElementById('editor-datetime-form');
    const dtDateInput = document.getElementById('editor-wedding-date');
    const dtTimeInput = document.getElementById('editor-wedding-time');
    const dtLunarInput = document.getElementById('editor-wedding-lunar');

    function openDatetimeModal() {
        if (!dtModal) return;
        dtModal.hidden = false;
        if (dtDateInput) dtDateInput.focus();
    }

    function closeDatetimeModal() {
        if (!dtModal) return;
        dtModal.hidden = true;
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('[contenteditable="true"]')) return;
        const trigger = event.target.closest('[data-open-datetime-picker]');
        if (trigger && dtModal) {
            event.preventDefault();
            openDatetimeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (dtModal && !dtModal.hidden && event.key === 'Escape') {
            closeDatetimeModal();
            return;
        }
        if ((event.key === 'Enter' || event.key === ' ') && document.activeElement?.matches('[data-open-datetime-picker]')) {
            if (document.activeElement.matches('[contenteditable="true"]')) return;
            event.preventDefault();
            openDatetimeModal();
        }
    });

    if (dtModal) {
        dtModal.addEventListener('click', (event) => {
            if (event.target === dtModal || event.target.closest('[data-dt-close]')) {
                closeDatetimeModal();
            }
        });
    }

    if (dtForm) {
        dtForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const fd = new FormData(dtForm);
            const res = await window.IC.postForm('/admin/content/datetime', fd);
            if (!res.ok) {
                window.IC.showToast(res.error || 'Không thể cập nhật ngày giờ cưới.');
                return;
            }

            const heroText = `${res.weekday}, ${res.slash_date} · ${res.wedding_time}`;
            document.querySelectorAll('[data-wedding-datetime-display]').forEach((el) => {
                el.textContent = el.getAttribute('data-dt-wrap') === 'tilde'
                    ? `~ ${heroText} ~`
                    : heroText;
            });
            document.querySelectorAll('[data-ceremony-weekday]').forEach((el) => {
                el.textContent = `${res.weekday} · ${res.wedding_time}`;
            });
            document.querySelectorAll('[data-cal-day]').forEach((el) => {
                el.textContent = res.day;
            });
            document.querySelectorAll('[data-cal-month]').forEach((el) => {
                el.textContent = res.month;
            });
            document.querySelectorAll('[data-cal-year]').forEach((el) => {
                el.textContent = res.year;
            });
            document.querySelectorAll('[data-formatted-date]').forEach((el) => {
                el.textContent = res.formatted_date;
            });
            document.querySelectorAll('[data-wedding-lunar-display]').forEach((el) => {
                el.textContent = res.lunar_text;
            });
            if (dtLunarInput && !dtLunarInput.value.trim()) {
                dtLunarInput.placeholder = res.lunar_text;
            }
            if (window.ICCountdown && typeof window.ICCountdown.setTarget === 'function') {
                window.ICCountdown.setTarget(res.countdown_iso);
            }
            markUnpublished(Boolean(res.unpublished));
            closeDatetimeModal();
            window.IC.showToast('Đã cập nhật ngày giờ cưới, âm lịch và bộ đếm ngược.');
        });
    }

    // 6. Đổi ảnh và căn chỉnh tọa độ x, y + phóng to zoom (1.0x - 3.0x) theo AC-02.3
    const slotInput = document.getElementById('editor-slot-input');
    let pendingSlot = '';

    document.addEventListener('click', (event) => {
        const upBtn = event.target.closest('[data-slot-upload]');
        if (upBtn && slotInput) {
            pendingSlot = upBtn.getAttribute('data-slot-upload') || '';
            slotInput.value = '';
            slotInput.click();
            return;
        }

        const repBtn = event.target.closest('[data-slot-reposition]');
        if (repBtn) {
            const slot = repBtn.getAttribute('data-slot-reposition') || '';
            toggleReposition(slot, repBtn);
        }
    });

    if (slotInput) {
        slotInput.addEventListener('change', async () => {
            if (!pendingSlot || !slotInput.files || !slotInput.files[0]) return;
            const pickedSlot = pendingSlot;
            window.IC.showToast('Đang tối ưu và tải ảnh lên...');
            const readyFile = window.IC.compressImage
                ? await window.IC.compressImage(slotInput.files[0], 1920, 0.86)
                : slotInput.files[0];
            const fd = new FormData();
            fd.append('slot', pickedSlot);
            fd.append('photo', readyFile);
            const res = await window.IC.postForm('/admin/content/slot-upload', fd);
            slotInput.value = '';
            if (!res.ok) {
                window.IC.showToast(res.error || 'Tải ảnh thất bại.');
                return;
            }
            const box = document.querySelector(`[data-slot-box="${pickedSlot}"]`);
            if (box) {
                box.classList.add('has-image');
                box.setAttribute('data-zoom', '1.00');
                const ph = box.querySelector('[data-slot-placeholder]');
                if (ph) ph.remove();
                let img = box.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    img.setAttribute('data-slot-img', pickedSlot);
                    img.alt = 'Ảnh trang cưới';
                    box.prepend(img);
                }
                img.src = res.url;
                img.style.objectPosition = '50% 50%';
                img.style.transform = 'scale(1.00)';
                img.style.transformOrigin = '50% 50%';
                const upBtn = document.querySelector(`[data-slot-upload="${pickedSlot}"]`);
                if (upBtn) {
                    upBtn.textContent = 'Đổi ảnh';
                    upBtn.hidden = false;
                }
                const repBtn = document.querySelector(`[data-slot-reposition="${pickedSlot}"]`);
                if (repBtn) {
                    repBtn.hidden = false;
                    repBtn.textContent = 'Căn chỉnh';
                }
                const zoomWrap = document.querySelector(`[data-slot-zoom-wrap="${pickedSlot}"]`);
                if (zoomWrap) zoomWrap.hidden = true;

                if (pickedSlot.startsWith('story:')) {
                    const storyCard = box.closest('[data-story-item]');
                    if (storyCard) {
                        storyCard.setAttribute('data-file-key', res.file_key || '');
                        storyCard.setAttribute('data-ext', res.ext || 'jpg');
                        storyCard.setAttribute('data-pos-x', '50');
                        storyCard.setAttribute('data-pos-y', '50');
                        storyCard.setAttribute('data-zoom', '1.00');
                    }
                }
            }
            markUnpublished(Boolean(res.unpublished));
            window.IC.showToast('Đã cập nhật ảnh mới vào bản nháp.');
        });
    }

    function applyCropTransform(img, x, y, zoom) {
        img.style.objectPosition = `${x.toFixed(1)}% ${y.toFixed(1)}%`;
        img.style.transformOrigin = `${x.toFixed(1)}% ${y.toFixed(1)}%`;
        img.style.transform = `scale(${zoom.toFixed(2)})`;
    }

    function toggleReposition(slot, btn) {
        const box = document.querySelector(`[data-slot-box="${slot}"]`);
        const img = box ? box.querySelector('img') : null;
        const upBtn = document.querySelector(`[data-slot-upload="${slot}"]`);
        const zoomWrap = document.querySelector(`[data-slot-zoom-wrap="${slot}"]`);
        const zoomSlider = document.querySelector(`[data-slot-zoom="${slot}"]`);
        if (!box || !img) return;

        if (box.classList.contains('is-repositioning')) {
            box.classList.remove('is-repositioning');
            btn.textContent = 'Căn chỉnh';
            if (upBtn) upBtn.hidden = false;
            if (zoomWrap) zoomWrap.hidden = true;
            if (box._cleanupDrag) {
                box._cleanupDrag();
                box._cleanupDrag = null;
            }
            const posX = box._posX ?? 50;
            const posY = box._posY ?? 50;
            const zoom = box._zoom ?? 1.0;
            box.setAttribute('data-zoom', zoom.toFixed(2));
            const fd = new FormData();
            fd.append('slot', slot);
            fd.append('pos_x', String(Math.round(posX)));
            fd.append('pos_y', String(Math.round(posY)));
            fd.append('zoom', zoom.toFixed(2));
            window.IC.postForm('/admin/content/slot-position', fd).then((r) => {
                if (r.ok) {
                    markUnpublished(Boolean(r.unpublished));
                    window.IC.showToast('Đã lưu vị trí và tỷ lệ phóng to ảnh.');
                } else {
                    window.IC.showToast(r.error || 'Không lưu được vị trí.');
                }
            });
            return;
        }

        box.classList.add('is-repositioning');
        btn.textContent = 'Lưu vị trí';
        if (upBtn) upBtn.hidden = true;
        if (zoomWrap) zoomWrap.hidden = false;
        window.IC.showToast('Kéo trên ảnh để đổi vùng lấy nét và kéo thanh phóng to (1.0x - 3.0x), sau đó bấm Lưu vị trí.');

        const curPos = (img.style.objectPosition || '50% 50%').split(/\s+/);
        let posX = parseFloat(curPos[0]) || 50;
        let posY = parseFloat(curPos[1]) || 50;
        let zoom = parseFloat(box.getAttribute('data-zoom') || '1') || 1.0;
        box._posX = posX;
        box._posY = posY;
        box._zoom = zoom;
        if (zoomSlider) zoomSlider.value = zoom.toFixed(2);

        let dragging = false;
        let startX = 0;
        let startY = 0;

        const onDown = (e) => {
            if (e.target.closest('.slot-controls')) return;
            dragging = true;
            startX = e.clientX;
            startY = e.clientY;
            box.setPointerCapture?.(e.pointerId);
        };
        const onMove = (e) => {
            if (!dragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            startX = e.clientX;
            startY = e.clientY;
            posX = Math.max(0, Math.min(100, posX - (dx / Math.max(1, box.clientWidth)) * 100));
            posY = Math.max(0, Math.min(100, posY - (dy / Math.max(1, box.clientHeight)) * 100));
            box._posX = posX;
            box._posY = posY;
            applyCropTransform(img, posX, posY, zoom);
        };
        const onUp = () => {
            dragging = false;
        };
        const onZoom = () => {
            zoom = Math.max(1.0, Math.min(3.0, parseFloat(zoomSlider.value) || 1.0));
            box._zoom = zoom;
            applyCropTransform(img, posX, posY, zoom);
        };

        box.addEventListener('pointerdown', onDown);
        box.addEventListener('pointermove', onMove);
        box.addEventListener('pointerup', onUp);
        if (zoomSlider) zoomSlider.addEventListener('input', onZoom);
        box._cleanupDrag = () => {
            box.removeEventListener('pointerdown', onDown);
            box.removeEventListener('pointermove', onMove);
            box.removeEventListener('pointerup', onUp);
            if (zoomSlider) zoomSlider.removeEventListener('input', onZoom);
        };
    }

    // 7. Quản lý Chuyện tình yêu trực tiếp (tối đa 6 cột mốc theo FR-02)
    const timeline = document.getElementById('story-timeline');
    function reindexStorySlots() {
        if (!timeline) return;
        timeline.querySelectorAll('[data-story-item]').forEach((item, idx) => {
            const key = `story:${idx}`;
            const box = item.querySelector('[data-slot-box]');
            if (box) box.setAttribute('data-slot-box', key);
            const up = item.querySelector('[data-slot-upload]');
            if (up) up.setAttribute('data-slot-upload', key);
            const rep = item.querySelector('[data-slot-reposition]');
            if (rep) rep.setAttribute('data-slot-reposition', key);
            const zw = item.querySelector('[data-slot-zoom-wrap]');
            if (zw) zw.setAttribute('data-slot-zoom-wrap', key);
            const zs = item.querySelector('[data-slot-zoom]');
            if (zs) zs.setAttribute('data-slot-zoom', key);
        });
    }

    async function persistStories() {
        if (!timeline) return;
        reindexStorySlots();
        const list = Array.from(timeline.querySelectorAll('[data-story-item]')).slice(0, 6).map((el) => ({
            year: (el.querySelector('[data-story-field="year"]')?.textContent || '').trim(),
            title: (el.querySelector('[data-story-field="title"]')?.textContent || '').trim(),
            content: (el.querySelector('[data-story-field="content"]')?.textContent || '').trim(),
            file_key: el.getAttribute('data-file-key') || '',
            ext: el.getAttribute('data-ext') || 'jpg',
            pos_x: Number(el.getAttribute('data-pos-x') || 50),
            pos_y: Number(el.getAttribute('data-pos-y') || 50),
            zoom: Number(el.getAttribute('data-zoom') || 1.0),
        }));
        const fd = new FormData();
        fd.append('stories_json', JSON.stringify(list));
        const res = await window.IC.postForm('/admin/content/stories-ajax', fd);
        if (res.ok) {
            markUnpublished(Boolean(res.unpublished));
            window.IC.showToast('Đã lưu Chuyện tình yêu vào bản nháp.');
        } else {
            window.IC.showToast(res.error || 'Không lưu được Chuyện tình yêu.');
        }
    }

    if (timeline) {
        let stTimer = 0;
        timeline.addEventListener('input', (event) => {
            if (event.target.matches('[data-story-field]')) {
                clearTimeout(stTimer);
                stTimer = setTimeout(persistStories, 800);
            }
        }, true);
        timeline.addEventListener('blur', (event) => {
            if (event.target.matches('[data-story-field]')) {
                clearTimeout(stTimer);
                persistStories();
            }
        }, true);

        timeline.addEventListener('click', (event) => {
            const card = event.target.closest('[data-story-item]');
            if (!card) return;
            const moveBtn = event.target.closest('[data-story-move]');
            if (moveBtn) {
                const dir = moveBtn.getAttribute('data-story-move');
                if (dir === 'up' && card.previousElementSibling) {
                    timeline.insertBefore(card, card.previousElementSibling);
                    persistStories();
                } else if (dir === 'down' && card.nextElementSibling) {
                    timeline.insertBefore(card.nextElementSibling, card);
                    persistStories();
                }
                return;
            }
            if (event.target.closest('[data-story-delete]')) {
                if (confirm('Xóa cột mốc này khỏi Chuyện tình yêu?')) {
                    card.remove();
                    persistStories();
                }
            }
        });
    }

    const addStoryBtn = document.getElementById('editor-add-story');
    if (addStoryBtn && timeline) {
        addStoryBtn.addEventListener('click', () => {
            const idx = timeline.querySelectorAll('[data-story-item]').length;
            if (idx >= 6) {
                window.IC.showToast('Chuyện tình yêu hỗ trợ tối đa 6 cột mốc.');
                return;
            }
            const article = document.createElement('article');
            article.className = 'timeline-item';
            article.setAttribute('data-story-item', '');
            article.setAttribute('data-zoom', '1.00');
            article.innerHTML = `
                <div class="timeline-left">
                    <div class="timeline-year" contenteditable="true" data-story-field="year">2026</div>
                    <div class="story-photo-slot media-slot" data-slot-box="story:${idx}" data-zoom="1.00">
                        <div class="story-photo-empty" data-slot-placeholder="story:${idx}">
                            <svg class="empty-photo-icon" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                <circle cx="8.5" cy="10" r="1.5"/>
                                <path d="M21 15.5 L16 10.5 L6.5 19"/>
                            </svg>
                            <span>Chưa có ảnh</span>
                        </div>
                        <div class="slot-controls">
                            <button type="button" class="slot-ctrl-btn" data-slot-upload="story:${idx}">Thêm ảnh</button>
                            <button type="button" class="slot-ctrl-btn" data-slot-reposition="story:${idx}" hidden>Căn chỉnh</button>
                            <label class="slot-zoom-wrap" data-slot-zoom-wrap="story:${idx}" hidden><span>Phóng</span><input type="range" min="1" max="3" step="0.05" value="1.00" data-slot-zoom="story:${idx}"></label>
                        </div>
                    </div>
                </div>
                <div class="timeline-body">
                    <h3 contenteditable="true" data-story-field="title">Cột mốc đáng nhớ</h3>
                    <p contenteditable="true" data-story-field="content">Nhập kỷ niệm đáng nhớ của hai bạn tại đây.</p>
                    <div class="item-inline-actions">
                        <button type="button" class="btn btn-ghost btn-xs" data-story-move="up">Đưa lên</button>
                        <button type="button" class="btn btn-ghost btn-xs" data-story-move="down">Đưa xuống</button>
                        <button type="button" class="btn btn-danger btn-xs" data-story-delete>Xóa cột mốc</button>
                    </div>
                </div>
            `;
            timeline.appendChild(article);
            persistStories();
        });
    }

    // 8. Quản lý Địa điểm tổ chức trực tiếp trên trang (tự đọc địa chỉ & cập nhật bản đồ từ link Google Maps)
    const eventsGrid = document.getElementById('events-grid');
    const mapLinkModal = document.getElementById('ic-map-link-modal');
    const mapLinkForm = document.getElementById('editor-map-link-form');
    const mapUrlInput = document.getElementById('editor-map-url-input');
    const mapSyncAllCheckbox = document.getElementById('editor-map-sync-all');
    const mapModalStatus = mapLinkModal ? mapLinkModal.querySelector('[data-map-modal-status]') : null;
    const mapModalSubmit = mapLinkModal ? mapLinkModal.querySelector('[data-map-modal-submit]') : null;
    let activeMapCard = null;

    function updateCardMapEmbed(card, embedQuery, captionText) {
        if (!card || !embedQuery) return;
        let box = card.querySelector('[data-map-box]');
        if (!box) {
            box = document.createElement('div');
            box.className = 'venue-map-strip';
            box.setAttribute('data-map-box', '');
            card.appendChild(box);
        }
        box.setAttribute('data-map-query', embedQuery);
        const embedSrc = 'https://maps.google.com/maps?q=' + encodeURIComponent(embedQuery) + '&z=16&output=embed';
        const existingIframe = box.querySelector('iframe');
        if (existingIframe) {
            existingIframe.src = embedSrc;
        } else {
            const iframe = document.createElement('iframe');
            iframe.loading = 'lazy';
            iframe.referrerPolicy = 'no-referrer-when-downgrade';
            iframe.title = 'Bản đồ địa điểm tổ chức';
            iframe.src = embedSrc;
            box.innerHTML = '';
            box.classList.add('is-loaded');
            box.appendChild(iframe);
        }
        const caption = box.querySelector('.venue-map-caption');
        if (caption && captionText) {
            caption.textContent = captionText;
        }
    }

    async function persistEvents() {
        if (!eventsGrid) return;
        const list = Array.from(eventsGrid.querySelectorAll('[data-event-item]')).map((el) => ({
            title: (el.querySelector('[data-ev-field="title"]')?.textContent || '').trim(),
            date: (el.querySelector('[data-ev-field="date"]')?.textContent || el.getAttribute('data-ev-date') || '').trim(),
            time: (el.querySelector('[data-ev-field="time"]')?.textContent || el.getAttribute('data-ev-time') || '').trim(),
            end_time: el.getAttribute('data-ev-end') || '',
            venue: (el.querySelector('[data-ev-field="venue"]')?.textContent || '').trim(),
            address: (el.querySelector('[data-ev-field="address"]')?.textContent || '').trim(),
            dress_code: (el.querySelector('[data-ev-field="dress_code"]')?.textContent || '').trim(),
            map_url: el.getAttribute('data-ev-map') || '',
            coords: el.getAttribute('data-ev-coords') || '',
        }));
        const fd = new FormData();
        fd.append('events_json', JSON.stringify(list));
        const res = await window.IC.postForm('/admin/content/events-ajax', fd);
        if (res.ok) {
            markUnpublished(Boolean(res.unpublished));
            window.IC.showToast('Đã lưu danh sách địa điểm vào bản nháp.');
        } else {
            window.IC.showToast(res.error || 'Không lưu được địa điểm.');
        }
    }

    function openMapLinkModal(card) {
        if (!mapLinkModal || !mapUrlInput) return;
        activeMapCard = card;
        mapUrlInput.value = card.getAttribute('data-ev-map') || '';
        if (mapSyncAllCheckbox && eventsGrid) {
            const allCards = Array.from(eventsGrid.querySelectorAll('[data-event-item]'));
            const addresses = new Set(allCards.map((c) => (c.querySelector('[data-ev-field="address"]')?.textContent || '').trim()));
            mapSyncAllCheckbox.checked = allCards.length > 1 && addresses.size <= 1;
        }
        if (mapModalStatus) {
            mapModalStatus.className = 'map-modal-status';
            mapModalStatus.textContent = 'Hệ thống sẽ tự đọc địa chỉ từ liên kết Google Maps, điền vào mục địa chỉ và cập nhật bản đồ hiển thị.';
        }
        mapLinkModal.hidden = false;
        mapUrlInput.focus();
        mapUrlInput.select();
    }

    if (mapLinkModal) {
        mapLinkModal.addEventListener('click', (event) => {
            if (event.target === mapLinkModal || event.target.closest('[data-map-modal-close]')) {
                mapLinkModal.hidden = true;
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mapLinkModal.hidden) {
                mapLinkModal.hidden = true;
            }
        });
    }

    if (mapLinkForm && mapUrlInput) {
        mapLinkForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!activeMapCard) return;
            const rawUrl = mapUrlInput.value.trim();
            if (!rawUrl) return;

            if (mapModalSubmit) {
                mapModalSubmit.disabled = true;
                mapModalSubmit.textContent = 'Đang đọc địa chỉ...';
            }
            if (mapModalStatus) {
                mapModalStatus.className = 'map-modal-status';
                mapModalStatus.textContent = 'Đang phân tích liên kết Google Maps và đọc địa chỉ...';
            }

            try {
                const fd = new FormData();
                fd.append('map_url', rawUrl);
                const res = await window.IC.postForm('/admin/content/resolve-map', fd);
                if (!res.ok) {
                    if (mapModalStatus) {
                        mapModalStatus.className = 'map-modal-status is-error';
                        mapModalStatus.textContent = res.error || 'Không thể đọc liên kết bản đồ này.';
                    }
                    return;
                }

                const syncAll = Boolean(mapSyncAllCheckbox && mapSyncAllCheckbox.checked);
                const targetCards = syncAll && eventsGrid
                    ? Array.from(eventsGrid.querySelectorAll('[data-event-item]'))
                    : [activeMapCard];

                targetCards.forEach((card) => {
                    card.setAttribute('data-ev-map', res.map_url || rawUrl);
                    card.setAttribute('data-ev-coords', res.coords || '');

                    const mapLinkEl = card.querySelector('[data-ev-map-link]');
                    if (mapLinkEl && (res.map_url || rawUrl)) {
                        mapLinkEl.setAttribute('href', res.map_url || rawUrl);
                    }

                    const addrEl = card.querySelector('[data-ev-field="address"]');
                    if (addrEl && res.address) {
                        addrEl.textContent = res.address;
                    }

                    const venueEl = card.querySelector('[data-ev-field="venue"]');
                    if (venueEl && res.venue) {
                        const curVenue = (venueEl.textContent || '').trim();
                        if (!curVenue || curVenue === 'Tên nhà hàng / Tư gia') {
                            venueEl.textContent = res.venue;
                        }
                    }

                    const queryForEmbed = res.embed_query || res.coords || res.address || (addrEl ? addrEl.textContent.trim() : '');
                    if (queryForEmbed) {
                        updateCardMapEmbed(card, queryForEmbed, res.address || queryForEmbed);
                    }
                });

                await persistEvents();
                mapLinkModal.hidden = true;
                window.IC.showToast(
                    res.address
                        ? `Đã cập nhật địa chỉ: ${res.address}`
                        : 'Đã cập nhật liên kết và bản đồ Google Maps.'
                );
            } finally {
                if (mapModalSubmit) {
                    mapModalSubmit.disabled = false;
                    mapModalSubmit.textContent = 'Đọc địa chỉ & Cập nhật bản đồ';
                }
            }
        });
    }

    if (eventsGrid) {
        let evTimer = 0;
        eventsGrid.addEventListener('input', (event) => {
            if (event.target.matches('[data-ev-field]')) {
                clearTimeout(evTimer);
                evTimer = setTimeout(persistEvents, 800);
            }
        }, true);
        eventsGrid.addEventListener('blur', (event) => {
            if (event.target.matches('[data-ev-field]')) {
                clearTimeout(evTimer);
                persistEvents();
            }
        }, true);

        eventsGrid.addEventListener('click', (event) => {
            const card = event.target.closest('[data-event-item]');
            if (!card) return;
            if (event.target.closest('[data-ev-edit-map]')) {
                openMapLinkModal(card);
                return;
            }
            if (event.target.closest('[data-ev-delete]')) {
                if (confirm('Xóa địa điểm này khỏi lịch trình?')) {
                    card.remove();
                    persistEvents();
                }
            }
        });
    }

    const addEventBtn = document.getElementById('editor-add-event');
    if (addEventBtn && eventsGrid) {
        addEventBtn.addEventListener('click', () => {
            const card = document.createElement('article');
            card.className = 'venue-bundle';
            card.setAttribute('data-event-item', '');
            card.setAttribute('data-ev-date', '2026-12-20');
            card.setAttribute('data-ev-time', '17:30');
            card.setAttribute('data-ev-map', 'https://maps.google.com/');
            card.setAttribute('data-ev-coords', '');
            card.innerHTML = `
                <div class="venue-card-top">
                    <div class="venue-card-inner">
                        <p class="event-time">
                            <span contenteditable="true" data-ev-field="time">17:30</span> &middot;
                            <span contenteditable="true" data-ev-field="date">2026-12-20</span>
                        </p>
                        <h3 contenteditable="true" data-ev-field="title">Tiệc Mừng Thân Mật</h3>
                        <p class="event-venue" contenteditable="true" data-ev-field="venue">Tên nhà hàng / Tư gia</p>
                        <p class="event-address" contenteditable="true" data-ev-field="address">Nhập địa chỉ tổ chức</p>
                        <p class="event-dress">Trang phục gợi ý: <span contenteditable="true" data-ev-field="dress_code">Trang phục dự tiệc</span></p>
                        <div class="event-actions">
                            <a href="https://maps.google.com/" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" data-ev-map-link>Chỉ đường Google Maps</a>
                        </div>
                        <div class="item-inline-actions">
                            <button type="button" class="btn btn-outline btn-xs" data-ev-edit-map>Link bản đồ riêng</button>
                            <button type="button" class="btn btn-danger btn-xs" data-ev-delete>Xóa địa điểm</button>
                        </div>
                    </div>
                </div>
                <div class="venue-map-strip" data-map-box data-map-query="Việt Nam">
                    <button type="button" class="venue-map-btn" data-load-map>Xem bản đồ</button>
                    <p class="venue-map-caption">Nhập địa chỉ hoặc gắn link Google Maps</p>
                </div>
            `;
            eventsGrid.appendChild(card);
            persistEvents();
        });
    }

    // 9. Thêm và xóa ảnh album trực tiếp trên trang cưới
    const albumAddBtn = document.getElementById('editor-album-add');
    const albumInput = document.getElementById('editor-album-input');
    const photoGrid = document.getElementById('wedding-photo-grid');

    if (albumAddBtn && albumInput) {
        albumAddBtn.addEventListener('click', () => {
            albumInput.value = '';
            albumInput.click();
        });
        albumInput.addEventListener('change', async () => {
            if (!albumInput.files || !albumInput.files.length) return;
            window.IC.showToast('Đang nén nhẹ và tải ảnh vào album...');
            const fd = new FormData();
            const rawFiles = Array.from(albumInput.files);
            for (const f of rawFiles) {
                const compressed = window.IC.compressImage
                    ? await window.IC.compressImage(f, 1920, 0.84)
                    : f;
                fd.append('photos[]', compressed);
            }
            const res = await window.IC.postForm('/admin/content/album-upload', fd);
            if (!res.ok || !Array.isArray(res.photos)) {
                window.IC.showToast(res.error || 'Tải ảnh thất bại.');
                return;
            }
            if (photoGrid) {
                photoGrid.querySelectorAll('.photo-item--demo').forEach((demoEl) => demoEl.remove());
                res.photos.forEach((p) => {
                    const fig = document.createElement('figure');
                    fig.className = 'photo-item';
                    fig.setAttribute('data-photo-id', String(p.id));
                    fig.innerHTML = `<a href="${p.med_url}" data-lightbox-item><img src="${p.thumb_url}" alt="Ảnh cưới" loading="lazy"></a>`
                        + `<button type="button" class="photo-delete-btn" data-album-delete="${p.id}" title="Xóa ảnh khỏi album">Xóa</button>`;
                    photoGrid.prepend(fig);
                });
            }
            window.IC.showToast(`Đã thêm ${res.photos.length} ảnh vào album.`);
        });
    }

    if (photoGrid) {
        photoGrid.addEventListener('click', async (event) => {
            const delBtn = event.target.closest('[data-album-delete]');
            if (!delBtn) return;
            const id = delBtn.getAttribute('data-album-delete') || '';
            if (!confirm('Xóa ảnh này khỏi album cưới?')) return;
            const fd = new FormData();
            fd.append('photo_id', id);
            const res = await window.IC.postForm('/admin/content/album-delete', fd);
            if (res.ok) {
                delBtn.closest('.photo-item')?.remove();
                window.IC.showToast('Đã xóa ảnh khỏi album.');
            } else {
                window.IC.showToast(res.error || 'Không thể xóa ảnh.');
            }
        });
    }

    // 10. Hộp thoại Gửi cho khách (Nút Việc cần làm, Hiệu ứng, Nhạc nền & Tải MP3 đã được gom gọn vào cụm icon bên phải)
    const shareOpenBtn = document.getElementById('editor-open-share');
    const shareModal = document.getElementById('ic-share-modal');
    if (shareOpenBtn && shareModal) {
        shareOpenBtn.addEventListener('click', () => {
            shareModal.hidden = false;
            if (window.ICQr) window.ICQr.renderAll();
        });
        shareModal.addEventListener('click', (event) => {
            if (event.target === shareModal || event.target.closest('[data-share-close]')) {
                shareModal.hidden = true;
            }
        });
    }
})();
