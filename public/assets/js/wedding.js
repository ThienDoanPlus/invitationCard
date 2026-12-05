/* Tương tác trang cưới: đếm ngược, hiệu ứng cuộn, Lightbox, RSVP, lời chúc, VietQR động và nhạc nền */
(function () {
    'use strict';

    // 1. Đếm ngược đến ngày lễ (hỗ trợ cập nhật trực tiếp khi người dùng đổi ngày giờ)
    const cdRoot = document.querySelector('[data-countdown]');
    if (cdRoot) {
        let targetTime = Date.parse(cdRoot.getAttribute('data-countdown') || '');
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

        window.ICCountdown = {
            setTarget(isoStr) {
                const parsed = Date.parse(isoStr || '');
                if (Number.isNaN(parsed)) return;
                targetTime = parsed;
                cdRoot.setAttribute('data-countdown', isoStr);
                tick();
            },
        };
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
                const tenantPrefix = typeof window.IC_TENANT_PREFIX === 'string' ? window.IC_TENANT_PREFIX : '';
                const res = await fetch(tenantPrefix + '/api/vietqr?' + params.toString(), { credentials: 'same-origin' });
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

    // 7. Điều khiển nhạc nền đã được chuyển sang music.js (window.ICMusic)

    // 8. Hệ thống 8 hiệu ứng chuyển động đa tầng có chuyển cảnh mờ dần êm dịu (Dual-Layer Crossfade)
    const fxCanvas = document.getElementById('ic-fx-canvas');
    const fxQuickBtn = document.getElementById('fx-quick-toggle');
    let activeEffect = fxCanvas ? (fxCanvas.getAttribute('data-effect') || 'none') : 'none';
    let fxRunning = activeEffect !== 'none';
    let fxRaf = 0;

    function initEffects() {
        if (!fxCanvas) return;
        const ctx = fxCanvas.getContext('2d');
        if (!ctx) return;

        let width = window.innerWidth;
        let height = window.innerHeight;
        let dpr = Math.min(window.devicePixelRatio || 1, 2);

        const resizeCanvas = () => {
            width = window.innerWidth;
            height = window.innerHeight;
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            fxCanvas.width = Math.max(1, Math.floor(width * dpr));
            fxCanvas.height = Math.max(1, Math.floor(height * dpr));
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        const palette = {
            petals: ['#f48fb1', '#ec407a', '#f8bbd0', '#e05780'],
            lotus: ['#ec6d96', '#d84a79', '#f7a6c0', '#b83260'],
            lanterns: ['#f59e0b', '#e65100', '#fbbf24', '#d9381e'],
            gold: ['#e3b341', '#c99322', '#f5d57a', '#b37b14'],
            snow: ['#ffffff', '#dceeff', '#b8dcff', '#edf6ff'],
            stars: ['#e8b944', '#d49a24', '#f7dc7e', '#f5b82e'],
            leaves: ['#d97724', '#b84a1b', '#d49b1a', '#9a3412'],
            bubbles: ['#0ea5e9', '#38bdf8', '#0284c7', '#7dd3fc'],
        };

        const count = Math.min(60, Math.max(32, Math.floor(width / 24)));
        const makeParticle = (scatterY) => {
            const depth = 0.65 + Math.random() * 0.85;
            return {
                x: Math.random() * width,
                y: scatterY ? Math.random() * height : -24,
                r: (5.5 + Math.random() * 7.5) * depth,
                depth,
                vx: (-0.52 + Math.random() * 1.04) * depth,
                vy: (0.65 + Math.random() * 1.15) * depth,
                swayAmp: 0.42 + Math.random() * 1.1,
                swayFreq: 0.014 + Math.random() * 0.022,
                angle: Math.random() * Math.PI * 2,
                spin: (-0.026 + Math.random() * 0.052),
                tumble: Math.random() * Math.PI * 2,
                tumbleSpeed: 0.024 + Math.random() * 0.036,
                phase: Math.random() * Math.PI * 2,
                ci: Math.floor(Math.random() * 4),
            };
        };

        const createLayer = (effectName, startAlpha) => ({
            effect: effectName,
            particles: Array.from({ length: count }, () => makeParticle(true)),
            meteors: [],
            alpha: startAlpha,
            targetAlpha: 1,
            fadeRate: 0.0014,
        });

        let activeLayer = null;
        let switchTimer = 0;
        let baseOpacity = 1;

        if (fxRunning && activeEffect !== 'none') {
            activeLayer = createLayer(activeEffect, 1);
        }

        let tick = 0;
        let lastTime = performance.now();

        const stopLoopAndClear = () => {
            if (fxRaf) {
                cancelAnimationFrame(fxRaf);
                fxRaf = 0;
            }
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, width, height);
        };

        const drawLayer = (layer, dtScale) => {
            const eff = layer.effect;
            const colors = palette[eff] || palette.petals;
            const rising = eff === 'lanterns' || eff === 'bubbles';
            const wind = Math.sin(tick * 0.008) * 0.42;
            const easeAlpha = layer.alpha * layer.alpha * (3 - 2 * layer.alpha);
            if (easeAlpha <= 0.004) return;

            for (const p of layer.particles) {
                if (eff === 'stars') {
                    p.x += p.vx * 0.16 * dtScale;
                    p.y += p.vy * 0.1 * dtScale;
                } else {
                    p.x += (p.vx + wind * p.depth + Math.sin(p.phase) * p.swayAmp) * dtScale;
                    p.y += (rising ? -p.vy * 0.82 : p.vy) * dtScale;
                }
                p.angle += p.spin * dtScale;
                p.tumble += p.tumbleSpeed * dtScale;
                p.phase += p.swayFreq * dtScale;

                if (!rising && p.y > height + 30) {
                    p.y = -28;
                    p.x = Math.random() * width;
                } else if (rising && p.y < -36) {
                    p.y = height + 34;
                    p.x = Math.random() * width;
                }
                if (p.x < -36) p.x = width + 34;
                if (p.x > width + 36) p.x = -34;

                const col = colors[p.ci % colors.length];
                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.fillStyle = col;

                if (eff === 'petals') {
                    ctx.rotate(p.angle);
                    ctx.scale(1, 0.45 + Math.abs(Math.cos(p.tumble)) * 0.65);
                    ctx.globalAlpha = 0.78 * easeAlpha;
                    const s = p.r * 1.15;
                    ctx.beginPath();
                    ctx.moveTo(0, s * 0.85);
                    ctx.bezierCurveTo(s * 0.95, s * 0.35, s * 0.9, -s * 0.75, s * 0.2, -s * 0.9);
                    ctx.lineTo(0, -s * 0.55);
                    ctx.lineTo(-s * 0.2, -s * 0.9);
                    ctx.bezierCurveTo(-s * 0.9, -s * 0.75, -s * 0.95, s * 0.35, 0, s * 0.85);
                    ctx.closePath();
                    ctx.fill();
                } else if (eff === 'lotus') {
                    ctx.rotate(p.angle);
                    ctx.scale(1, 0.52 + Math.abs(Math.cos(p.tumble)) * 0.55);
                    ctx.globalAlpha = 0.76 * easeAlpha;
                    const s = p.r * 1.45;
                    ctx.beginPath();
                    ctx.moveTo(0, -s);
                    ctx.quadraticCurveTo(s * 0.78, -s * 0.1, 0, s);
                    ctx.quadraticCurveTo(-s * 0.78, -s * 0.1, 0, -s);
                    ctx.closePath();
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(255, 245, 232, 0.55)';
                    ctx.lineWidth = 0.8;
                    ctx.stroke();
                } else if (eff === 'lanterns') {
                    const glow = (0.68 + Math.sin(p.phase * 2.2) * 0.22) * easeAlpha;
                    const s = p.r * 1.35;
                    ctx.globalAlpha = easeAlpha;
                    const rad = ctx.createRadialGradient(0, 0, s * 0.2, 0, 0, s * 2.6);
                    rad.addColorStop(0, 'rgba(255, 214, 102, 0.55)');
                    rad.addColorStop(0.5, 'rgba(245, 130, 32, 0.18)');
                    rad.addColorStop(1, 'rgba(245, 130, 32, 0)');
                    ctx.fillStyle = rad;
                    ctx.beginPath();
                    ctx.arc(0, 0, s * 2.6, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.rotate(Math.sin(p.phase) * 0.12);
                    ctx.globalAlpha = glow;
                    ctx.fillStyle = col;
                    ctx.beginPath();
                    ctx.ellipse(0, 0, s * 0.72, s * 0.95, 0, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.strokeStyle = '#fde68a';
                    ctx.lineWidth = 0.9;
                    ctx.stroke();
                    ctx.fillStyle = '#fef08a';
                    ctx.fillRect(-s * 0.34, -s * 1.05, s * 0.68, s * 0.16);
                    ctx.fillRect(-s * 0.3, s * 0.9, s * 0.6, s * 0.15);
                    ctx.beginPath();
                    ctx.moveTo(0, s * 1.05);
                    ctx.lineTo(0, s * 1.65);
                    ctx.stroke();
                } else if (eff === 'gold') {
                    const sparkle = (0.38 + Math.abs(Math.sin(p.tumble * 1.6)) * 0.62) * easeAlpha;
                    ctx.globalAlpha = sparkle;
                    ctx.rotate(p.angle);
                    if (p.ci % 2 === 0) {
                        const s = p.r * 1.1;
                        ctx.beginPath();
                        ctx.moveTo(0, -s);
                        ctx.lineTo(s * 0.24, -s * 0.24);
                        ctx.lineTo(s, 0);
                        ctx.lineTo(s * 0.24, s * 0.24);
                        ctx.lineTo(0, s);
                        ctx.lineTo(-s * 0.24, s * 0.24);
                        ctx.lineTo(-s, 0);
                        ctx.lineTo(-s * 0.24, -s * 0.24);
                        ctx.closePath();
                        ctx.fill();
                    } else {
                        ctx.scale(1, Math.cos(p.tumble));
                        ctx.fillRect(-p.r * 0.65, -p.r * 0.35, p.r * 1.3, p.r * 0.7);
                    }
                } else if (eff === 'snow') {
                    ctx.globalAlpha = 0.88 * easeAlpha;
                    if (p.ci % 2 === 0) {
                        ctx.rotate(p.angle * 0.6);
                        ctx.strokeStyle = '#7bb8e8';
                        ctx.lineWidth = 1.45;
                        const s = p.r * 0.98;
                        for (let arm = 0; arm < 3; arm++) {
                            ctx.rotate(Math.PI / 3);
                            ctx.beginPath();
                            ctx.moveTo(-s, 0);
                            ctx.lineTo(s, 0);
                            ctx.stroke();
                        }
                        ctx.fillStyle = '#ffffff';
                        ctx.beginPath();
                        ctx.arc(0, 0, s * 0.22, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        const rad = ctx.createRadialGradient(0, 0, 0, 0, 0, p.r * 0.9);
                        rad.addColorStop(0, 'rgba(255,255,255,0.96)');
                        rad.addColorStop(0.55, 'rgba(170,214,250,0.72)');
                        rad.addColorStop(1, 'rgba(170,214,250,0)');
                        ctx.fillStyle = rad;
                        ctx.beginPath();
                        ctx.arc(0, 0, p.r * 0.9, 0, Math.PI * 2);
                        ctx.fill();
                    }
                } else if (eff === 'stars') {
                    const pulse = (0.28 + Math.abs(Math.sin(p.phase * 1.8)) * 0.72) * easeAlpha;
                    ctx.globalAlpha = pulse;
                    ctx.rotate(p.angle * 0.35);
                    const s = p.r * 1.15;
                    ctx.beginPath();
                    ctx.moveTo(0, -s);
                    ctx.lineTo(s * 0.22, -s * 0.22);
                    ctx.lineTo(s, 0);
                    ctx.lineTo(s * 0.22, s * 0.22);
                    ctx.lineTo(0, s);
                    ctx.lineTo(-s * 0.22, s * 0.22);
                    ctx.lineTo(-s, 0);
                    ctx.lineTo(-s * 0.22, -s * 0.22);
                    ctx.closePath();
                    ctx.fill();
                } else if (eff === 'leaves') {
                    ctx.rotate(p.angle);
                    ctx.scale(1, 0.55 + Math.abs(Math.cos(p.tumble)) * 0.5);
                    ctx.globalAlpha = 0.84 * easeAlpha;
                    const s = p.r * 1.35;
                    ctx.beginPath();
                    ctx.moveTo(0, -s);
                    ctx.bezierCurveTo(s * 0.85, -s * 0.35, s * 0.75, s * 0.55, 0, s);
                    ctx.bezierCurveTo(-s * 0.75, s * 0.55, -s * 0.85, -s * 0.35, 0, -s);
                    ctx.closePath();
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(255, 244, 214, 0.48)';
                    ctx.lineWidth = 0.9;
                    ctx.beginPath();
                    ctx.moveTo(0, -s * 0.85);
                    ctx.lineTo(0, s * 1.25);
                    ctx.stroke();
                } else if (eff === 'bubbles') {
                    const s = p.r * 1.15;
                    ctx.globalAlpha = 0.55 * easeAlpha;
                    ctx.strokeStyle = col;
                    ctx.lineWidth = 1.3;
                    ctx.beginPath();
                    ctx.arc(0, 0, s, 0, Math.PI * 2);
                    ctx.stroke();
                    ctx.globalAlpha = 0.16 * easeAlpha;
                    ctx.fill();
                    ctx.globalAlpha = 0.82 * easeAlpha;
                    ctx.fillStyle = '#ffffff';
                    ctx.beginPath();
                    ctx.ellipse(-s * 0.34, -s * 0.34, s * 0.24, s * 0.13, -Math.PI / 4, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.restore();
            }

            if (eff === 'stars') {
                if (layer.targetAlpha > 0 && layer.meteors.length < 2 && Math.random() < 0.022) {
                    const fromRight = Math.random() > 0.4;
                    layer.meteors.push({
                        x: fromRight ? width * (0.45 + Math.random() * 0.5) : width * (0.05 + Math.random() * 0.45),
                        y: Math.random() * height * 0.4,
                        vx: fromRight ? -(7 + Math.random() * 4) : (7 + Math.random() * 4),
                        vy: 3.5 + Math.random() * 2.5,
                        life: 1,
                    });
                }
                layer.meteors = layer.meteors.filter((m) => {
                    const a = m.life * easeAlpha;
                    ctx.save();
                    const grad = ctx.createLinearGradient(m.x, m.y, m.x - m.vx * 12, m.y - m.vy * 12);
                    grad.addColorStop(0, `rgba(255, 248, 214, ${a})`);
                    grad.addColorStop(1, 'rgba(255, 248, 214, 0)');
                    ctx.strokeStyle = grad;
                    ctx.lineWidth = 2.2;
                    ctx.lineCap = 'round';
                    ctx.beginPath();
                    ctx.moveTo(m.x, m.y);
                    ctx.lineTo(m.x - m.vx * 12, m.y - m.vy * 12);
                    ctx.stroke();
                    ctx.fillStyle = `rgba(255, 252, 232, ${a})`;
                    ctx.beginPath();
                    ctx.arc(m.x, m.y, 2.4, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                    m.x += m.vx * dtScale;
                    m.y += m.vy * dtScale;
                    m.life -= 0.024 * dtScale;
                    return m.life > 0;
                });
            }
        };

        const render = (now) => {
            const dtMs = Math.min(48, Math.max(4, now - lastTime));
            lastTime = now;
            const dtScale = dtMs / 16.67;

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, width, height);
            if (document.hidden || !activeLayer) {
                fxRaf = 0;
                return;
            }
            tick += dtScale;
            drawLayer(activeLayer, dtScale);

            if (activeLayer) {
                fxRaf = requestAnimationFrame(render);
            } else {
                fxRaf = 0;
                ctx.clearRect(0, 0, width, height);
            }
        };

        const syncFxIndicators = () => {
            const isOn = fxRunning && activeEffect !== 'none';
            if (fxQuickBtn) {
                fxQuickBtn.classList.toggle('is-active', isOn);
            }
            const fxToolBtn = document.querySelector('[data-fx-popover-toggle]');
            if (fxToolBtn) {
                fxToolBtn.classList.toggle('is-active', isOn);
            }
            const dot = document.querySelector('[data-fx-status-dot]');
            if (dot) {
                dot.hidden = !isOn;
            }
        };

        const ensureLoop = () => {
            syncFxIndicators();
            if (activeLayer && !fxRaf) {
                lastTime = performance.now();
                fxRaf = requestAnimationFrame(render);
            }
        };

        const applyFreshEffect = (target) => {
            // Hủy sạch 100% khung hình và mảng hạt của hiệu ứng trước để không bao giờ còn tàn dư
            stopLoopAndClear();
            activeLayer = null;
            tick = 0;

            activeEffect = target;
            fxRunning = target !== 'none';
            fxCanvas.setAttribute('data-effect', target);

            if (fxRunning) {
                activeLayer = createLayer(target, 1);
                ensureLoop();
                requestAnimationFrame(() => {
                    fxCanvas.style.opacity = String(baseOpacity);
                });
            } else {
                syncFxIndicators();
                fxCanvas.style.opacity = '0';
            }
        };

        const transitionTo = (nextEffect) => {
            const target = nextEffect || 'none';
            if (switchTimer) {
                clearTimeout(switchTimer);
                switchTimer = 0;
            }
            fxCanvas.style.transition = 'opacity 180ms ease';

            // Nếu đang chạy một hiệu ứng khác, hạ opacity xuống 0 rồi mới xóa sạch và vẽ hiệu ứng mới
            if (activeLayer && activeLayer.effect !== target) {
                fxCanvas.style.opacity = '0';
                switchTimer = setTimeout(() => {
                    switchTimer = 0;
                    applyFreshEffect(target);
                }, 185);
            } else {
                applyFreshEffect(target);
            }
        };

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && activeLayer) {
                ensureLoop();
            }
        });

        if (fxQuickBtn) {
            fxQuickBtn.addEventListener('click', () => {
                if (!fxRunning || activeEffect === 'none') {
                    transitionTo(activeEffect === 'none' ? 'petals' : activeEffect);
                } else {
                    transitionTo('none');
                }
            });
        }

        const giftSec = document.getElementById('mung-cuoi');
        if (giftSec && 'IntersectionObserver' in window) {
            new IntersectionObserver(
                (entries) => {
                    entries.forEach((en) => {
                        baseOpacity = en.isIntersecting ? 0.08 : 1;
                        if (activeLayer && !switchTimer) {
                            fxCanvas.style.opacity = String(baseOpacity);
                        }
                    });
                },
                { threshold: 0.35 }
            ).observe(giftSec);
        }

        window.ICFx = {
            setEffect(name) {
                transitionTo(name || 'none');
            },
        };

        ensureLoop();
    }

    initEffects();
})();


/* 9. Tải lười bản đồ Google Maps khi khách bấm Xem bản đồ, Popover chọn hiệu ứng rơi và phân trang lời chúc */
(function () {
    'use strict';

    function closeAllRightPopovers(exceptName) {
        document.querySelectorAll('[data-right-popover]').forEach((pop) => {
            const name = pop.getAttribute('data-right-popover');
            if (exceptName && name === exceptName) return;
            pop.hidden = true;
        });
        document.querySelectorAll('[data-right-popover-toggle]').forEach((btn) => {
            const name = btn.getAttribute('data-right-popover-toggle');
            if (exceptName && name === exceptName) return;
            btn.setAttribute('aria-expanded', 'false');
        });
    }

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

        const rightToggle = event.target.closest('[data-right-popover-toggle]');
        if (rightToggle) {
            event.stopPropagation();
            const name = rightToggle.getAttribute('data-right-popover-toggle') || '';
            const pop = document.querySelector(`[data-right-popover="${name}"]`);
            if (pop) {
                const nextHidden = !pop.hidden;
                closeAllRightPopovers(nextHidden ? '' : name);
                pop.hidden = nextHidden;
                rightToggle.setAttribute('aria-expanded', nextHidden ? 'false' : 'true');
            }
            return;
        }

        const fxChip = event.target.closest('[data-fx-chip]');
        if (fxChip) {
            const eff = fxChip.getAttribute('data-fx-chip') || 'none';
            if (window.ICFx) window.ICFx.setEffect(eff);
            document.querySelectorAll('[data-fx-chip]').forEach((c) => c.classList.toggle('is-active', c === fxChip));
            closeAllRightPopovers('');
            // Lưu ngay vào bản nháp nếu đang ở chế độ chỉnh sửa
            if (document.body.classList.contains('is-edit-mode') && window.IC && typeof window.IC.postForm === 'function') {
                const fd = new FormData();
                fd.append('effect', eff);
                window.IC.postForm('/admin/content/appearance', fd).then((res) => {
                    if (res && res.ok) {
                        window.IC.showToast('Đã đổi hiệu ứng nền vào bản nháp.');
                    }
                });
            }
            return;
        }

        if (!event.target.closest('.floating-right-stack')) {
            closeAllRightPopovers('');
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

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllRightPopovers('');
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
        const dockCollapseLabel = dockCollapse.querySelector('[data-dock-collapse-label]');
        dockCollapse.addEventListener('click', () => {
            const collapsed = dock.classList.toggle('is-collapsed');
            dockCollapse.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            if (dockCollapseLabel) {
                dockCollapseLabel.textContent = collapsed ? 'Mở thanh công cụ' : 'Thu gọn';
            } else {
                dockCollapse.textContent = collapsed ? 'Mở thanh công cụ' : 'Thu gọn';
            }
        });
    }

    // Nén ảnh trên trình duyệt khách trước khi gửi lên /gui-anh (tối ưu tốc độ & đẩy thẳng Google Drive)
    const guestUploadForm = document.querySelector('[data-guest-upload-form]');
    if (guestUploadForm && window.IC) {
        const fileInput = guestUploadForm.querySelector('[data-guest-upload-files]');
        const submitBtn = guestUploadForm.querySelector('[data-guest-upload-submit]');
        const statusEl = guestUploadForm.querySelector('[data-guest-upload-status]');

        guestUploadForm.addEventListener('submit', async (event) => {
            if (!fileInput || !fileInput.files || !fileInput.files.length) return;
            event.preventDefault();
            const picked = Array.from(fileInput.files).slice(0, 5);
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Đang tối ưu và gửi ảnh...';
            }
            if (statusEl) {
                statusEl.textContent = `Đang nén nhẹ ${picked.length} ảnh trước khi tải lên...`;
            }
            try {
                const fd = new FormData();
                const nameInput = guestUploadForm.querySelector('input[name="guest_name"]');
                const capInput = guestUploadForm.querySelector('input[name="caption"]');
                if (nameInput) fd.append('guest_name', nameInput.value);
                if (capInput) fd.append('caption', capInput.value);

                for (const file of picked) {
                    const ready = window.IC.compressImage
                        ? await window.IC.compressImage(file, 1920, 0.84)
                        : file;
                    fd.append('photos[]', ready);
                }
                if (statusEl) {
                    statusEl.textContent = 'Đang đẩy ảnh lên kho lưu trữ...';
                }
                const res = await window.IC.postForm(guestUploadForm.getAttribute('action') || '/gui-anh', fd);
                if (res.ok) {
                    window.IC.showToast(res.message || 'Đã gửi ảnh thành công.');
                    if (statusEl) statusEl.textContent = res.message || 'Đã gửi ảnh thành công.';
                    setTimeout(() => window.location.reload(), 700);
                } else {
                    window.IC.showToast(res.error || 'Tải ảnh thất bại.');
                    if (statusEl) statusEl.textContent = res.error || 'Tải ảnh thất bại.';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Tải ảnh lên ngay';
                }
            }
        });
    }
})();
