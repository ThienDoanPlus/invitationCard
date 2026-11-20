/* Trình chỉnh sửa trực quan toàn diện trên trang cưới: chữ, ảnh, căn chỉnh vùng lấy nét, câu chuyện, địa điểm, album và giao diện */
(function () {
    'use strict';

    async function saveAppearance(patch) {
        const fd = new FormData();
        Object.entries(patch).forEach(([k, v]) => fd.append(k, String(v)));
        const res = await window.IC.postForm('/admin/content/appearance', fd);
        if (res.ok) {
            window.IC.showToast('Đã lưu thay đổi.');
        } else {
            window.IC.showToast(res.error || 'Không thể lưu thay đổi.');
        }
        return res.ok;
    }

    // 1. Lưu trực tiếp các trường văn bản đơn lẻ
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
                window.IC.showToast('Đã lưu nội dung.');
            } else {
                el.textContent = initial;
                window.IC.showToast(res.error || 'Không thể lưu nội dung.');
            }
        });
    });

    // 2. Chọn giao diện trực tiếp bằng dải thẻ (Theme Chips) kèm tự động đồng bộ hiệu ứng đặc trưng
    const effectSelect = document.getElementById('editor-effect-select');
    document.querySelectorAll('[data-theme-pick]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const theme = btn.getAttribute('data-theme-pick') || '';
            const defaultEffect = btn.getAttribute('data-default-effect') || 'none';
            if (!theme) return;
            document.documentElement.setAttribute('data-theme', theme);
            document.querySelectorAll('[data-theme-pick]').forEach((b) => b.classList.toggle('is-active', b === btn));
            if (window.ICFx) window.ICFx.setEffect(defaultEffect);
            if (effectSelect) effectSelect.value = defaultEffect;
            await saveAppearance({ theme, effect: defaultEffect });
        });
    });

    // 3. Chọn hiệu ứng rơi, kiểu thiệp mở đầu và trạng thái xuất bản
    if (effectSelect) {
        effectSelect.addEventListener('change', async () => {
            if (window.ICFx) window.ICFx.setEffect(effectSelect.value);
            await saveAppearance({ effect: effectSelect.value });
        });
    }

    const cardSelect = document.getElementById('editor-card-select');
    if (cardSelect) {
        cardSelect.addEventListener('change', async () => {
            await saveAppearance({ card_style: cardSelect.value });
        });
    }

    const pubBtn = document.getElementById('editor-publish-toggle');
    if (pubBtn) {
        pubBtn.addEventListener('click', async () => {
            const current = pubBtn.getAttribute('data-published') === '1';
            const next = current ? '0' : '1';
            const ok = await saveAppearance({ is_published: next });
            if (ok) {
                pubBtn.setAttribute('data-published', next);
                pubBtn.classList.toggle('is-live', next === '1');
                pubBtn.textContent = next === '1' ? 'Khách đang xem bản này' : 'Cho khách xem';
            }
        });
    }

    // 4. Đổi ảnh và căn chỉnh vùng lấy nét cho từng khung ảnh (hero, groom, bride, event, quote, story:N)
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
            const fd = new FormData();
            fd.append('slot', pendingSlot);
            fd.append('photo', slotInput.files[0]);
            window.IC.showToast('Đang tải ảnh lên...');
            const res = await window.IC.postForm('/admin/content/slot-upload', fd);
            if (!res.ok) {
                window.IC.showToast(res.error || 'Tải ảnh thất bại.');
                return;
            }
            const box = document.querySelector(`[data-slot-box="${pendingSlot}"]`);
            if (box) {
                box.classList.add('has-image');
                const ph = box.querySelector('[data-slot-placeholder]');
                if (ph) ph.remove();
                let img = box.querySelector('img');
                if (!img) {
                    img = document.createElement('img');
                    img.setAttribute('data-slot-img', pendingSlot);
                    img.alt = 'Ảnh trang cưới';
                    box.prepend(img);
                }
                img.src = res.url;
                img.style.objectPosition = '50% 50%';
                const repBtn = box.querySelector('[data-slot-reposition]');
                if (repBtn) repBtn.hidden = false;

                if (pendingSlot.startsWith('story:')) {
                    const storyCard = box.closest('[data-story-item]');
                    if (storyCard) {
                        storyCard.setAttribute('data-file-key', res.file_key || '');
                        storyCard.setAttribute('data-ext', res.ext || 'jpg');
                        storyCard.setAttribute('data-pos-x', '50');
                        storyCard.setAttribute('data-pos-y', '50');
                    }
                }
            }
            window.IC.showToast('Đã cập nhật ảnh mới.');
        });
    }

    function toggleReposition(slot, btn) {
        const box = document.querySelector(`[data-slot-box="${slot}"]`);
        const img = box ? box.querySelector('img') : null;
        if (!box || !img) return;

        if (box.classList.contains('is-repositioning')) {
            box.classList.remove('is-repositioning');
            btn.textContent = 'Căn chỉnh';
            if (box._cleanupDrag) {
                box._cleanupDrag();
                box._cleanupDrag = null;
            }
            const posX = box._posX ?? 50;
            const posY = box._posY ?? 50;
            const fd = new FormData();
            fd.append('slot', slot);
            fd.append('pos_x', String(Math.round(posX)));
            fd.append('pos_y', String(Math.round(posY)));
            window.IC.postForm('/admin/content/slot-position', fd).then((r) => {
                window.IC.showToast(r.ok ? 'Đã lưu vị trí căn chỉnh ảnh.' : (r.error || 'Không lưu được vị trí.'));
            });
            return;
        }

        box.classList.add('is-repositioning');
        btn.textContent = 'Lưu vị trí';
        window.IC.showToast('Kéo trực tiếp trên ảnh để căn chỉnh khung hình, sau đó bấm Lưu vị trí.');

        const curPos = (img.style.objectPosition || '50% 50%').split(/\s+/);
        let posX = parseFloat(curPos[0]) || 50;
        let posY = parseFloat(curPos[1]) || 50;
        box._posX = posX;
        box._posY = posY;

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
            img.style.objectPosition = `${posX.toFixed(1)}% ${posY.toFixed(1)}%`;
        };
        const onUp = () => {
            dragging = false;
        };

        box.addEventListener('pointerdown', onDown);
        box.addEventListener('pointermove', onMove);
        box.addEventListener('pointerup', onUp);
        box._cleanupDrag = () => {
            box.removeEventListener('pointerdown', onDown);
            box.removeEventListener('pointermove', onMove);
            box.removeEventListener('pointerup', onUp);
        };
    }

    // 5. Quản lý Chuyện tình yêu trực tiếp (bật/tắt, sửa, sắp xếp, thêm/xóa cột mốc)
    const storyToggle = document.getElementById('editor-story-toggle');
    const storySection = document.getElementById('cau-chuyen');
    const storyHint = document.getElementById('editor-story-hint');
    if (storyToggle) {
        storyToggle.addEventListener('change', async () => {
            const on = storyToggle.checked;
            if (storySection) storySection.classList.toggle('is-section-hidden-guest', !on);
            if (storyHint) storyHint.textContent = on ? 'Mục đang hiển thị công khai.' : 'Mục đang ẩn — khách sẽ không thấy.';
            await saveAppearance({ story_enabled: on ? '1' : '0' });
        });
    }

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
        });
    }

    async function persistStories() {
        if (!timeline) return;
        reindexStorySlots();
        const list = Array.from(timeline.querySelectorAll('[data-story-item]')).map((el) => ({
            year: (el.querySelector('[data-story-field="year"]')?.textContent || '').trim(),
            title: (el.querySelector('[data-story-field="title"]')?.textContent || '').trim(),
            content: (el.querySelector('[data-story-field="content"]')?.textContent || '').trim(),
            file_key: el.getAttribute('data-file-key') || '',
            ext: el.getAttribute('data-ext') || 'jpg',
            pos_x: Number(el.getAttribute('data-pos-x') || 50),
            pos_y: Number(el.getAttribute('data-pos-y') || 50),
        }));
        const fd = new FormData();
        fd.append('stories_json', JSON.stringify(list));
        const res = await window.IC.postForm('/admin/content/stories-ajax', fd);
        window.IC.showToast(res.ok ? 'Đã lưu Chuyện tình yêu.' : (res.error || 'Không lưu được Chuyện tình yêu.'));
    }

    if (timeline) {
        timeline.addEventListener('blur', (event) => {
            if (event.target.matches('[data-story-field]')) persistStories();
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
            const article = document.createElement('article');
            article.className = 'timeline-item';
            article.setAttribute('data-story-item', '');
            article.innerHTML = `
                <div class="timeline-left">
                    <div class="timeline-year" contenteditable="true" data-story-field="year">2026</div>
                    <div class="story-photo-slot media-slot" data-slot-box="story:${idx}">
                        <div class="story-photo-empty" data-slot-placeholder="story:${idx}">Chưa có ảnh</div>
                        <div class="slot-controls">
                            <button type="button" class="slot-ctrl-btn" data-slot-upload="story:${idx}">Đổi ảnh</button>
                            <button type="button" class="slot-ctrl-btn" data-slot-reposition="story:${idx}" hidden>Căn chỉnh</button>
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

    // 6. Quản lý Địa điểm tổ chức trực tiếp trên trang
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
        window.IC.showToast(res.ok ? 'Đã lưu danh sách địa điểm.' : (res.error || 'Không lưu được địa điểm.'));
    }

    if (eventsGrid) {
        eventsGrid.addEventListener('blur', (event) => {
            if (event.target.matches('[data-ev-field]')) persistEvents();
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

    // 7. Thêm và xóa ảnh album trực tiếp trên trang cưới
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

    // 8. Hộp thoại Gửi cho khách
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
