/* Màn hình trình chiếu trực tiếp tại sảnh tiệc cưới: tự động cập nhật ảnh và lời chúc */
(function () {
    'use strict';

    const root = document.querySelector('[data-slideshow-root]');
    if (!root) return;

    const img = document.getElementById('ss-photo');
    const placeholder = document.getElementById('ss-placeholder');
    const caption = document.getElementById('ss-caption');
    const wishBox = document.getElementById('ss-wish-box');
    const toggleBtn = document.getElementById('ss-toggle-play');
    const fsBtn = document.getElementById('ss-fullscreen');

    let photos = [];
    let wishes = [];
    let photoIdx = 0;
    let wishIdx = 0;
    let playing = true;

    const feedUrl = root.getAttribute('data-feed-url') || '/api/slideshow';

    async function refreshFeed() {
        try {
            const res = await fetch(feedUrl, { cache: 'no-store' });
            const data = await res.json();
            if (!data.ok) return;
            photos = Array.isArray(data.photos) ? data.photos : [];
            wishes = Array.isArray(data.wishes) ? data.wishes : [];
            renderPhoto();
            renderWish();
        } catch (_) {
            // Giữ nguyên trạng thái hiện tại khi mất kết nối tạm thời
        }
    }

    function renderPhoto() {
        if (!photos.length || !img || !placeholder) {
            if (img) img.hidden = true;
            if (placeholder) placeholder.hidden = false;
            if (caption) caption.hidden = true;
            return;
        }
        photoIdx = photoIdx % photos.length;
        const p = photos[photoIdx];
        img.src = p.url;
        img.hidden = false;
        placeholder.hidden = true;
        if (caption) {
            const label = [p.guest_name, p.caption].filter(Boolean).join(' - ');
            caption.textContent = label;
            caption.hidden = !label;
        }
    }

    function renderWish() {
        if (!wishBox) return;
        if (!wishes.length) {
            wishBox.innerHTML = '<p class="ss-wish-text">Chưa có lời chúc nào được gửi.</p>';
            return;
        }
        wishIdx = wishIdx % wishes.length;
        const w = wishes[wishIdx];
        wishBox.innerHTML = '';
        const textEl = document.createElement('p');
        textEl.className = 'ss-wish-text';
        textEl.textContent = w.message;
        const authorEl = document.createElement('p');
        authorEl.className = 'ss-wish-author';
        authorEl.textContent = w.name + (w.relation ? ' (' + w.relation + ')' : '');
        wishBox.append(textEl, authorEl);
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            playing = !playing;
            toggleBtn.textContent = playing ? 'Tạm dừng' : 'Tiếp tục';
        });
    }

    if (fsBtn) {
        fsBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        });
    }

    refreshFeed();
    setInterval(() => {
        if (!playing) return;
        if (photos.length > 1) {
            photoIdx = (photoIdx + 1) % photos.length;
            renderPhoto();
        }
        if (wishes.length > 1) {
            wishIdx = (wishIdx + 1) % wishes.length;
            renderWish();
        }
    }, 6000);
    setInterval(refreshFeed, 15000);
})();
