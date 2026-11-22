/* Trình chỉnh sửa trực quan toàn diện trên trang cưới: tự động lưu nháp 800ms, tách biệt xuất bản, 8 khối bật/tắt, kéo thả + phóng to ảnh (1.0x-3.0x) */
(function () {
    'use strict';

    const publishBtn = document.getElementById('editor-publish-now');
    const draftStatus = document.getElementById('editor-draft-status');

    function markUnpublished(isUnpublished) {
        if (!publishBtn) return;
        publishBtn.classList.toggle('is-live', !isUnpublished);
        publishBtn.classList.toggle('has-draft', isUnpublished);
        publishBtn.textContent = isUnpublished ? 'Xuất bản bản nháp ngay' : 'Đã xuất bản mới nhất';
        if (draftStatus) {
            draftStatus.textContent = isUnpublished
                ? 'Đang có thay đổi trong bản nháp — bấm Xuất bản để khách mời thấy'
                : 'Khách mời đang xem phiên bản mới nhất (tự động lưu nháp sau 800ms)';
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

    function syncCoupleIdentity(field, value, sourceEl) {
        if (field !== 'groom_name' && field !== 'bride_name') return;
        const isGroom = field === 'groom_name';
        const initial = extractInitial(value, isGroom ? 'Đ' : 'A');
        const monoSel = isGroom ? '[data-mono-groom]' : '[data-mono-bride]';
        document.querySelectorAll(monoSel).forEach((node) => {
            node.textContent = initial;
        });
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
            syncCoupleIdentity(fieldName, updated, el);
            if (updated === lastSaved) return;
            const fd = new FormData();
            fd.append('field', fieldName);
            fd.append('value', updated);
            const res = await window.IC.postForm('/admin/content/inline', fd);
            if (res.ok) {
                lastSaved = res.value !== undefined ? String(res.value) : updated;
                syncCoupleIdentity(fieldName, lastSaved, el);
                markUnpublished(Boolean(res.unpublished));
                window.IC.showToast('Đã tự động lưu vào bản nháp.');
            } else {
                el.textContent = lastSaved;
                syncCoupleIdentity(fieldName, lastSaved, el);
                window.IC.showToast(res.error || 'Không thể lưu nội dung.');
            }
        };

        el.addEventListener('input', () => {
            syncCoupleIdentity(fieldName, el.textContent.trim(), el);
            clearTimeout(timer);
            timer = setTimeout(commit, 800);
        });
        el.addEventListener('blur', commit);
    });

    // 2. Nút Xuất bản rõ ràng (Draft -> Published theo AC-02.2)
    if (publishBtn) {
        publishBtn.addEventListener('click', async () => {
            publishBtn.disabled = true;
            try {
                const res = await window.IC.postForm('/admin/content/publish', new FormData());
                if (res.ok) {
                    markUnpublished(false);
                    window.IC.showToast(res.message || 'Đã xuất bản trang cưới cho khách mời.');
                } else {
                    window.IC.showToast(res.error || 'Không thể xuất bản trang cưới.');
                }
            } finally {
                publishBtn.disabled = false;
            }
        });
    }

    // 3. Chọn giao diện trực tiếp — hỏi xác nhận trước khi đổi hiệu ứng rơi đi kèm (BR-02.2)
    const effectSelect = document.getElementById('editor-effect-select');
    document.querySelectorAll('[data-theme-pick]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const theme = btn.getAttribute('data-theme-pick') || '';
            const themeName = btn.getAttribute('data-theme-name') || theme;
            const defaultEffect = btn.getAttribute('data-default-effect') || 'none';
            if (!theme) return;

            document.documentElement.setAttribute('data-theme', theme);
            document.querySelectorAll('[data-theme-pick]').forEach((b) => b.classList.toggle('is-active', b === btn));

            const patch = { theme };
            const currentEffect = effectSelect ? effectSelect.value : 'none';
            if (defaultEffect !== currentEffect) {
                const applyFx = window.confirm(
                    `Chủ đề "${themeName}" gợi ý hiệu ứng nền phù hợp. Bạn có muốn đổi sang hiệu ứng gợi ý không? (Bấm Hủy để giữ hiệu ứng hiện tại)`
                );
                if (applyFx) {
                    patch.effect = defaultEffect;
                    if (window.ICFx) window.ICFx.setEffect(defaultEffect);
                    if (effectSelect) effectSelect.value = defaultEffect;
                }
            }

            const saved = await saveAppearance(patch);
            if (saved) {
                const nextUrl = new URL(window.location.href);
                nextUrl.searchParams.delete('theme');
                window.location.assign(nextUrl.toString());
            }
        });
    });

    // 4. Hiệu ứng rơi, kiểu thiệp mở đầu, màu chữ & cỡ chữ thiệp bìa
    if (effectSelect) {
        effectSelect.addEventListener('change', async () => {
            const eff = effectSelect.value;
            if (window.ICFx) window.ICFx.setEffect(eff);
            document.querySelectorAll('[data-fx-chip]').forEach((c) => {
                c.classList.toggle('is-active', c.getAttribute('data-fx-chip') === eff);
            });
            await saveAppearance({ effect: eff });
        });
    }

    const cardSelect = document.getElementById('editor-card-select');
    if (cardSelect) {
        cardSelect.addEventListener('change', async () => {
            const overlay = document.querySelector('[data-invite-overlay]');
            if (overlay) {
                overlay.className = 'invite-overlay style-' + cardSelect.value + (overlay.classList.contains('is-dismissed') ? ' is-dismissed' : '');
            }
            await saveAppearance({ card_style: cardSelect.value });
        });
    }

    const cardColorInput = document.getElementById('editor-card-color');
    if (cardColorInput) {
        cardColorInput.addEventListener('change', async () => {
            const env = document.querySelector('[data-invite-envelope]');
            if (env) env.style.setProperty('--card-text-color', cardColorInput.value);
            await saveAppearance({ card_text_color: cardColorInput.value });
        });
    }

    const cardSizeInput = document.getElementById('editor-card-size');
    if (cardSizeInput) {
        cardSizeInput.addEventListener('change', async () => {
            const val = Math.max(14, Math.min(32, parseInt(cardSizeInput.value, 10) || 18));
            cardSizeInput.value = String(val);
            const env = document.querySelector('[data-invite-envelope]');
            if (env) env.style.setProperty('--card-font-size', val + 'px');
            await saveAppearance({ card_font_size: val });
        });
    }

    // 5. Bật/Tắt 8 khối nội dung chuẩn (FR-02) từ hộp chọn gọn trên thanh công cụ đáy
    const blocksToggle = document.querySelector('[data-blocks-popover-toggle]');
    const blocksPopover = document.querySelector('[data-blocks-popover]');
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
            const section = document.querySelector(`[data-block-section="${block}"]`);
            const hint = document.querySelector(`[data-block-hint="${block}"]`);
            if (section) section.classList.toggle('is-section-hidden-guest', !visible);
            if (hint) {
                hint.textContent = visible
                    ? 'Khối đang bật trong bản nháp.'
                    : 'Khối đang tắt — khách mời sẽ không thấy sau khi xuất bản.';
            }
            const fd = new FormData();
            fd.append('block', block);
            fd.append('visible', visible ? '1' : '0');
            const res = await window.IC.postForm('/admin/content/blocks', fd);
            if (res.ok) {
                markUnpublished(Boolean(res.unpublished));
                window.IC.showToast('Đã cập nhật trạng thái hiển thị khối.');
            } else {
                window.IC.showToast(res.error || 'Không thể cập nhật khối nội dung.');
            }
        });
    });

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
            const fd = new FormData();
            fd.append('slot', pickedSlot);
            fd.append('photo', slotInput.files[0]);
            window.IC.showToast('Đang tải ảnh lên...');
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
                        <div class="story-photo-empty" data-slot-placeholder="story:${idx}">Chưa có ảnh</div>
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

    // 8. Quản lý Địa điểm tổ chức trực tiếp trên trang
    const eventsGrid = document.getElementById('events-grid');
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
                const cur = card.getAttribute('data-ev-map') || '';
                const next = window.prompt('Nhập liên kết Google Maps cho địa điểm này:', cur);
                if (next !== null) {
                    card.setAttribute('data-ev-map', next.trim());
                    const link = card.querySelector('[data-ev-map-link]');
                    if (link && next.trim()) link.setAttribute('href', next.trim());
                    persistEvents();
                }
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
            card.className = 'event-card';
            card.setAttribute('data-event-item', '');
            card.setAttribute('data-ev-date', '2026-12-20');
            card.setAttribute('data-ev-time', '17:30');
            card.setAttribute('data-ev-map', 'https://maps.google.com/');
            card.innerHTML = `
                <p class="event-time">
                    <span contenteditable="true" data-ev-field="time">17:30</span> |
                    <span contenteditable="true" data-ev-field="date">2026-12-20</span>
                </p>
                <h3 contenteditable="true" data-ev-field="title">Tiệc Mừng Thân Mật</h3>
                <p class="event-venue" contenteditable="true" data-ev-field="venue">Tên nhà hàng / Tư gia</p>
                <p class="event-address" contenteditable="true" data-ev-field="address">Nhập địa chỉ tổ chức</p>
                <p class="event-dress">Trang phục gợi ý: <span contenteditable="true" data-ev-field="dress_code">Trang phục dự tiệc</span></p>
                <div class="item-inline-actions">
                    <button type="button" class="btn btn-outline btn-xs" data-ev-edit-map>Link bản đồ riêng</button>
                    <button type="button" class="btn btn-danger btn-xs" data-ev-delete>Xóa địa điểm</button>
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
            const fd = new FormData();
            Array.from(albumInput.files).forEach((f) => fd.append('photos[]', f));
            window.IC.showToast('Đang tải ảnh vào album...');
            const res = await window.IC.postForm('/admin/content/album-upload', fd);
            if (!res.ok || !Array.isArray(res.photos)) {
                window.IC.showToast(res.error || 'Tải ảnh thất bại.');
                return;
            }
            if (photoGrid) {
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

    // 10. Hộp thoại Gửi cho khách & Widget tiến độ 7 bước (FR-01)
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

    const onboardToggle = document.getElementById('onboarding-float-toggle');
    const onboardBody = document.getElementById('onboarding-float-body');
    if (onboardToggle && onboardBody) {
        onboardToggle.addEventListener('click', () => {
            onboardBody.hidden = !onboardBody.hidden;
        });
    }

    // 11. Chọn giai điệu nhạc nền & tải tệp MP3 trực tiếp từ thanh chỉnh sửa
    const musicSelect = document.getElementById('editor-music-select');
    if (musicSelect) {
        musicSelect.addEventListener('change', async () => {
            const val = musicSelect.value;
            const fd = new FormData();
            fd.append('music_preset', val);
            const res = await window.IC.postForm('/admin/content/music', fd);
            if (res.ok) {
                if (window.ICMusic) {
                    window.ICMusic.setPreset(val, false);
                    if (val !== 'off') window.ICMusic.start();
                }
                markUnpublished(Boolean(res.unpublished));
                window.IC.showToast('Đã cập nhật giai điệu nhạc nền.');
            } else {
                window.IC.showToast(res.error || 'Không thể cập nhật nhạc nền.');
            }
        });
    }

    const musicUploadBtn = document.getElementById('editor-music-upload-btn');
    const musicFileInput = document.getElementById('editor-music-input');
    if (musicUploadBtn && musicFileInput) {
        musicUploadBtn.addEventListener('click', () => {
            const libTrigger = document.querySelector('[data-music-upload-trigger]');
            if (libTrigger) {
                libTrigger.click();
                return;
            }
            musicFileInput.value = '';
            musicFileInput.click();
        });
        musicFileInput.addEventListener('change', async () => {
            if (!musicFileInput.files || !musicFileInput.files[0]) return;
            const fd = new FormData();
            fd.append('music', musicFileInput.files[0]);
            window.IC.showToast('Đang tải tệp nhạc nền lên...');
            const res = await window.IC.postForm('/admin/content/music', fd);
            musicFileInput.value = '';
            if (res.ok && res.url) {
                if (window.ICMusic) {
                    window.ICMusic.setCustomSource(res.url, res.title || 'Nhạc nền', res.music_preset || '');
                    window.ICMusic.start();
                }
                window.IC.showToast(res.message || 'Đã kích hoạt tệp nhạc nền mới.');
            } else {
                window.IC.showToast(res.error || 'Tải tệp nhạc thất bại.');
            }
        });
    }
})();
