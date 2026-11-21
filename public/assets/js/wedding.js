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

    // 8. Hiệu ứng rơi tinh tế trên nền Canvas (tôn trọng prefers-reduced-motion và tự mờ khi qua vùng mã QR)
    const fxCanvas = document.getElementById('ic-fx-canvas');
    const fxQuickBtn = document.getElementById('fx-quick-toggle');
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeEffect = fxCanvas ? (fxCanvas.getAttribute('data-effect') || 'none') : 'none';
    let fxRunning = !reducedMotion && activeEffect !== 'none';
    let fxRaf = 0;

    function initEffects() {
        if (!fxCanvas) return;
        const ctx = fxCanvas.getContext('2d');
        if (!ctx) return;

        let width = (fxCanvas.width = window.innerWidth);
        let height = (fxCanvas.height = window.innerHeight);
        window.addEventListener('resize', () => {
            width = fxCanvas.width = window.innerWidth;
            height = fxCanvas.height = window.innerHeight;
        });

        const palette = {
            petals: ['#f4b8c8', '#e88da5', '#fad8e0'],
            lotus: ['#f2a7be', '#d97695', '#fae0e8'],
            lanterns: ['#f59e0b', '#ea580c', '#fcd34d'],
            gold: ['#d8b774', '#f0d89d', '#b9934c'],
            snow: ['#ffffff', '#e6eff8', '#d7e5f3'],
            stars: ['#f5e6b8', '#d8b774', '#ffffff'],
            leaves: ['#c9863f', '#a65c2e', '#d9a752'],
            bubbles: ['#7cc6e8', '#bae6fd', '#e0f2fe'],
        };

        const count = Math.min(38, Math.max(18, Math.floor(width / 36)));
        const particles = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            r: 3.5 + Math.random() * 5.5,
            vx: -0.38 + Math.random() * 0.76,
            vy: 0.45 + Math.random() * 0.85,
            angle: Math.random() * Math.PI * 2,
            spin: -0.024 + Math.random() * 0.048,
            phase: Math.random() * Math.PI * 2,
            ci: Math.floor(Math.random() * 3),
        }));

        let meteor = null;

        const render = () => {
            ctx.clearRect(0, 0, width, height);
            if (!fxRunning || activeEffect === 'none' || document.hidden) {
                fxRaf = 0;
                return;
            }
            const colors = palette[activeEffect] || palette.petals;
            const rising = activeEffect === 'lanterns' || activeEffect === 'bubbles';

            for (const p of particles) {
                p.x += p.vx + Math.sin(p.angle) * 0.35;
                p.y += rising ? -p.vy * 0.75 : p.vy;
                p.angle += p.spin;
                p.phase += 0.04;

                if (!rising && p.y > height + 16) {
                    p.y = -16;
                    p.x = Math.random() * width;
                } else if (rising && p.y < -18) {
                    p.y = height + 18;
                    p.x = Math.random() * width;
                }
                if (p.x < -16) p.x = width + 16;
                if (p.x > width + 16) p.x = -16;

                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.fillStyle = colors[p.ci];

                if (activeEffect === 'lanterns') {
                    const glow = 0.55 + Math.sin(p.phase) * 0.2;
                    ctx.globalAlpha = glow * 0.35;
                    ctx.beginPath();
                    ctx.arc(0, 0, p.r * 2.1, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.globalAlpha = glow;
                    ctx.beginPath();
                    ctx.roundRect ? ctx.roundRect(-p.r * 0.65, -p.r * 0.85, p.r * 1.3, p.r * 1.7, 3) : ctx.rect(-p.r * 0.65, -p.r * 0.85, p.r * 1.3, p.r * 1.7);
                    ctx.fill();
                } else if (activeEffect === 'bubbles') {
                    ctx.globalAlpha = 0.45;
                    ctx.strokeStyle = colors[p.ci];
                    ctx.lineWidth = 1.2;
                    ctx.beginPath();
                    ctx.arc(0, 0, p.r * 0.9, 0, Math.PI * 2);
                    ctx.stroke();
                    ctx.globalAlpha = 0.16;
                    ctx.fill();
                } else if (activeEffect === 'snow' || activeEffect === 'gold') {
                    ctx.globalAlpha = activeEffect === 'gold' ? (0.45 + Math.sin(p.phase) * 0.35) : 0.72;
                    ctx.beginPath();
                    ctx.arc(0, 0, p.r * 0.55, 0, Math.PI * 2);
                    ctx.fill();
                } else if (activeEffect === 'stars') {
                    ctx.rotate(p.angle * 0.5);
                    ctx.globalAlpha = 0.4 + Math.abs(Math.sin(p.phase)) * 0.55;
                    ctx.beginPath();
                    ctx.moveTo(0, -p.r);
                    ctx.lineTo(p.r * 0.28, -p.r * 0.28);
                    ctx.lineTo(p.r, 0);
                    ctx.lineTo(p.r * 0.28, p.r * 0.28);
                    ctx.lineTo(0, p.r);
                    ctx.lineTo(-p.r * 0.28, p.r * 0.28);
                    ctx.lineTo(-p.r, 0);
                    ctx.lineTo(-p.r * 0.28, -p.r * 0.28);
                    ctx.closePath();
                    ctx.fill();
                } else if (activeEffect === 'lotus') {
                    ctx.rotate(p.angle);
                    ctx.globalAlpha = 0.68;
                    ctx.beginPath();
                    ctx.moveTo(0, -p.r * 1.15);
                    ctx.quadraticCurveTo(p.r * 0.9, 0, 0, p.r * 1.15);
                    ctx.quadraticCurveTo(-p.r * 0.9, 0, 0, -p.r * 1.15);
                    ctx.fill();
                } else {
                    ctx.rotate(p.angle);
                    ctx.globalAlpha = 0.65;
                    ctx.beginPath();
                    ctx.ellipse(0, 0, p.r, p.r * 0.52, 0, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.restore();
            }

            // Sao băng thỉnh thoảng lướt qua ở hiệu ứng Đêm sao
            if (activeEffect === 'stars') {
                if (!meteor && Math.random() < 0.008) {
                    meteor = { x: Math.random() * width * 0.8 + width * 0.1, y: Math.random() * height * 0.35, vx: 8, vy: 4.5, life: 1 };
                }
                if (meteor) {
                    ctx.save();
                    const grad = ctx.createLinearGradient(meteor.x, meteor.y, meteor.x - meteor.vx * 9, meteor.y - meteor.vy * 9);
                    grad.addColorStop(0, `rgba(245, 230, 184, ${meteor.life})`);
                    grad.addColorStop(1, 'rgba(245, 230, 184, 0)');
                    ctx.strokeStyle = grad;
                    ctx.lineWidth = 1.8;
                    ctx.beginPath();
                    ctx.moveTo(meteor.x, meteor.y);
                    ctx.lineTo(meteor.x - meteor.vx * 9, meteor.y - meteor.vy * 9);
                    ctx.stroke();
                    ctx.restore();
                    meteor.x += meteor.vx;
                    meteor.y += meteor.vy;
                    meteor.life -= 0.03;
                    if (meteor.life <= 0) meteor = null;
                }
            } else {
                meteor = null;
            }

            fxRaf = requestAnimationFrame(render);
        };

        const syncFx = () => {
            if (fxQuickBtn) {
                fxQuickBtn.classList.toggle('is-active', fxRunning && activeEffect !== 'none');
            }
            if (fxRunning && activeEffect !== 'none') {
                if (!fxRaf) fxRaf = requestAnimationFrame(render);
            } else {
                if (fxRaf) cancelAnimationFrame(fxRaf);
                fxRaf = 0;
                ctx.clearRect(0, 0, width, height);
            }
        };

        if (fxQuickBtn) {
            fxQuickBtn.addEventListener('click', () => {
                if (activeEffect === 'none') {
                    activeEffect = 'petals';
                    fxRunning = true;
                } else {
                    fxRunning = !fxRunning;
                }
                syncFx();
            });
        }

        const giftSec = document.getElementById('mung-cuoi');
        if (giftSec && 'IntersectionObserver' in window) {
            new IntersectionObserver(
                (entries) => {
                    entries.forEach((en) => {
                        fxCanvas.style.opacity = en.isIntersecting ? '0.08' : '1';
                    });
                },
                { threshold: 0.35 }
            ).observe(giftSec);
        }

        window.ICFx = {
            setEffect(name) {
                activeEffect = name || 'none';
                fxRunning = !reducedMotion && activeEffect !== 'none';
                fxCanvas.setAttribute('data-effect', activeEffect);
                syncFx();
            },
        };

        syncFx();
    }

    initEffects();
})();


/* 9. Tải lười bản đồ Google Maps khi khách bấm Xem bản đồ, Popover chọn hiệu ứng rơi và phân trang lời chúc */
(function () {
    'use strict';

    document.addEventListener('click', (event) => {
        const mapBtn = event.target.closest('[data-load-map]');
        if (mapBtn) {
            const box = mapBtn.closest('[data-map-box]');
            const query = box ? (box.getAttribute('data-map-query') || '') : '';
            if (box && query) {
                const iframe = document.createElement('iframe');
                iframe.loading = 'lazy';
                iframe.referrerPolicy = 'no-referrer-when-downgrade';
                iframe.title = 'Bản đồ địa điểm tổ chức';
                iframe.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(query) + '&z=16&output=embed';
                box.innerHTML = '';
                box.classList.add('is-loaded');
                box.appendChild(iframe);
            }
            return;
        }

        const fxToggle = event.target.closest('[data-fx-popover-toggle]');
        const popover = document.querySelector('[data-fx-popover]');
        if (fxToggle && popover) {
            const nextHidden = !popover.hidden;
            popover.hidden = nextHidden;
            fxToggle.setAttribute('aria-expanded', nextHidden ? 'false' : 'true');
            return;
        }

        const fxChip = event.target.closest('[data-fx-chip]');
        if (fxChip) {
            const eff = fxChip.getAttribute('data-fx-chip') || 'none';
            if (window.ICFx) window.ICFx.setEffect(eff);
            document.querySelectorAll('[data-fx-chip]').forEach((c) => c.classList.toggle('is-active', c === fxChip));
            const editorSel = document.getElementById('editor-effect-select');
            if (editorSel) editorSel.value = eff;
            if (popover) popover.hidden = true;
            return;
        }

        if (popover && !popover.hidden && !event.target.closest('.fx-popover-anchor')) {
            popover.hidden = true;
        }

        const moreBtn = event.target.closest('[data-wishes-more]');
        if (moreBtn) {
            document.querySelectorAll('.is-wish-collapsed').forEach((card) => {
                card.hidden = false;
                card.classList.remove('is-wish-collapsed');
            });
            moreBtn.remove();
        }
    });
})();


/* 10. Menu mục lục di động trên trang cưới và nút thu gọn thanh sửa trực tiếp */
(function () {
    'use strict';

    const wdToggle = document.querySelector('[data-wd-menu-toggle]');
    const wdMenu = document.getElementById('wd-mobile-nav');
    if (wdToggle && wdMenu) {
        wdToggle.addEventListener('click', () => {
            const nextHidden = !wdMenu.hidden;
            wdMenu.hidden = nextHidden;
            wdToggle.setAttribute('aria-expanded', nextHidden ? 'false' : 'true');
        });
        wdMenu.querySelectorAll('a').forEach((a) => {
            a.addEventListener('click', () => {
                wdMenu.hidden = true;
                wdToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const dockCollapse = document.querySelector('[data-dock-collapse]');
    const dock = document.getElementById('ic-editor-dock');
    if (dockCollapse && dock) {
        dockCollapse.addEventListener('click', () => {
            const collapsed = dock.classList.toggle('is-collapsed');
            dockCollapse.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            dockCollapse.textContent = collapsed ? 'Mở thanh sửa' : 'Thu gọn';
        });
    }
})();
