/* Tương tác trang cưới: đếm ngược, hiệu ứng cuộn, Lightbox, RSVP, lời chúc, VietQR động và nhạc nền */
(function () {
    'use strict';

    // 1. Đếm ngược đến ngày lễ
    const cdRoot = document.querySelector('[data-countdown]');
    if (cdRoot) {
        const targetTime = Date.parse(cdRoot.getAttribute('data-countdown') || '');
        const nodes = {
            days: cdRoot.querySelector('[data-cd="days"]'),
            hours: cdRoot.querySelector('[data-cd="hours"]'),
            minutes: cdRoot.querySelector('[data-cd="minutes"]'),
            seconds: cdRoot.querySelector('[data-cd="seconds"]'),
        };
        const pad = (n) => String(Math.max(0, n)).padStart(2, '0');
        const tick = () => {
            if (Number.isNaN(targetTime)) return;
            const diff = Math.max(0, targetTime - Date.now());
            const totalSec = Math.floor(diff / 1000);
            if (nodes.days) nodes.days.textContent = pad(Math.floor(totalSec / 86400));
            if (nodes.hours) nodes.hours.textContent = pad(Math.floor((totalSec % 86400) / 3600));
            if (nodes.minutes) nodes.minutes.textContent = pad(Math.floor((totalSec % 3600) / 60));
            if (nodes.seconds) nodes.seconds.textContent = pad(totalSec % 60);
        };
        tick();
        setInterval(tick, 1000);
    }

    // 2. Hiệu ứng xuất hiện khi cuộn
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );
        reveals.forEach((el) => observer.observe(el));
    } else {
        reveals.forEach((el) => el.classList.add('is-visible'));
    }

    // 3. Ẩn hoặc hiện trường số người khi khách chọn không tham dự
    const rsvpForm = document.querySelector('[data-ajax-form="rsvp"]');
    if (rsvpForm) {
        const attendFields = rsvpForm.querySelector('[data-rsvp-attend-fields]');
        const syncAttend = () => {
            const checked = rsvpForm.querySelector('input[name="status"]:checked');
            if (attendFields && checked) {
                attendFields.hidden = checked.value === 'no';
            }
        };
        rsvpForm.querySelectorAll('input[name="status"]').forEach((r) => r.addEventListener('change', syncAttend));
        syncAttend();
    }

    // 4. Gửi biểu mẫu RSVP và Lời chúc qua AJAX
    document.querySelectorAll('[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const type = form.getAttribute('data-ajax-form');
            const feedback = form.querySelector('[data-form-feedback]');
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const res = await window.IC.postForm(form.action, new FormData(form));
                if (feedback) {
                    feedback.hidden = false;
                    feedback.className = 'form-feedback ' + (res.ok ? 'is-ok' : 'is-err');
                    feedback.textContent = res.ok ? res.message : (res.error || 'Không thể gửi yêu cầu.');
                }
                if (res.ok) {
                    window.IC.showToast(res.message);
                    if (type === 'wish' && !res.pending && res.wish) {
                        const list = document.getElementById('wishes-list');
                        if (list) {
                            const card = document.createElement('article');
                            card.className = 'wish-card';
                            const head = document.createElement('div');
                            head.className = 'wish-header';
                            const strong = document.createElement('strong');
                            strong.textContent = res.wish.name;
                            head.appendChild(strong);
                            if (res.wish.relation) {
                                const rel = document.createElement('span');
                                rel.className = 'wish-relation';
                                rel.textContent = res.wish.relation;
                                head.appendChild(rel);
                            }
                            const body = document.createElement('p');
                            body.className = 'wish-body';
                            body.textContent = res.wish.message;
                            const time = document.createElement('time');
                            time.className = 'wish-time';
                            time.textContent = res.wish.created_at;
                            card.append(head, body, time);
                            list.prepend(card);
                        }
                        form.reset();
                    }
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });

    // 5. VietQR động theo mệnh giá và lời nhắn
    document.querySelectorAll('[data-gift-card]').forEach((card) => {
        const side = card.getAttribute('data-side') || 'groom';
        const basePayload = card.getAttribute('data-base-payload') || '';
        const staticImg = card.querySelector('[data-static-qr]');
        const dynamicBox = card.querySelector('[data-dynamic-qr]');
        const amountInput = card.querySelector('[data-qr-amount]');
        const noteInput = card.querySelector('[data-qr-note]');
        const genBtn = card.querySelector('[data-generate-qr]');

        if (!staticImg && dynamicBox && basePayload && window.ICQr) {
            dynamicBox.innerHTML = window.ICQr.toSvg(basePayload);
            dynamicBox.hidden = false;
        }

        card.querySelectorAll('[data-amount-chip]').forEach((chip) => {
            chip.addEventListener('click', () => {
                if (amountInput) {
                    amountInput.value = chip.getAttribute('data-amount-chip') || '0';
                }
            });
        });

        if (genBtn) {
            genBtn.addEventListener('click', async () => {
                const amount = Number(amountInput ? amountInput.value : 0) || 0;
                const note = (noteInput ? noteInput.value : '').trim();
                if (amount === 0 && note === '' && staticImg && dynamicBox) {
                    staticImg.hidden = false;
                    dynamicBox.hidden = true;
                    window.IC.showToast('Đã khôi phục mã VietQR mặc định.');
                    return;
                }
                const params = new URLSearchParams({ side, amount: String(amount), note });
                const res = await fetch('/api/vietqr?' + params.toString(), { credentials: 'same-origin' });
                const data = await res.json().catch(() => ({ ok: false }));
                if (data.ok && data.payload && dynamicBox && window.ICQr) {
                    dynamicBox.innerHTML = window.ICQr.toSvg(data.payload);
                    dynamicBox.hidden = false;
                    if (staticImg) staticImg.hidden = true;
                    window.IC.showToast('Đã cập nhật mã VietQR theo thông tin vừa nhập.');
                } else {
                    window.IC.showToast('Không thể tạo mã VietQR động.');
                }
            });
        }
    });

    // 6. Lightbox xem ảnh lớn
    const lightbox = document.getElementById('ic-lightbox');
    const lbImg = document.getElementById('lb-img');
    const lbCaption = document.getElementById('lb-caption');
    const items = Array.from(document.querySelectorAll('[data-lightbox-item]'));
    let activeIdx = -1;

    const showLb = (idx) => {
        if (!lightbox || !lbImg || !items.length) return;
        activeIdx = (idx + items.length) % items.length;
        const item = items[activeIdx];
        lbImg.src = item.getAttribute('href') || '';
        if (lbCaption) lbCaption.textContent = item.getAttribute('data-caption') || '';
        lightbox.hidden = false;
    };

    items.forEach((item, idx) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            showLb(idx);
        });
    });

    if (lightbox) {
        lightbox.querySelector('[data-lb-close]')?.addEventListener('click', () => {
            lightbox.hidden = true;
        });
        lightbox.querySelector('[data-lb-prev]')?.addEventListener('click', () => showLb(activeIdx - 1));
        lightbox.querySelector('[data-lb-next]')?.addEventListener('click', () => showLb(activeIdx + 1));
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) lightbox.hidden = true;
        });
        document.addEventListener('keydown', (event) => {
            if (lightbox.hidden) return;
            if (event.key === 'Escape') lightbox.hidden = true;
            if (event.key === 'ArrowLeft') showLb(activeIdx - 1);
            if (event.key === 'ArrowRight') showLb(activeIdx + 1);
        });
    }

    // 7. Điều khiển nhạc nền
    const audio = document.getElementById('wedding-audio');
    const musicBtn = document.getElementById('music-toggle');
    if (audio && musicBtn) {
        const label = musicBtn.querySelector('[data-music-label]');
        musicBtn.addEventListener('click', async () => {
            if (audio.paused) {
                try {
                    await audio.play();
                    musicBtn.setAttribute('aria-pressed', 'true');
                    if (label) label.textContent = 'Tắt nhạc nền';
                } catch (_) {
                    window.IC.showToast('Trình duyệt yêu cầu tương tác để phát âm thanh.');
                }
            } else {
                audio.pause();
                musicBtn.setAttribute('aria-pressed', 'false');
                if (label) label.textContent = 'Bật nhạc nền';
            }
        });
    }
})();
