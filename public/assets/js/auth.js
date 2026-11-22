/**
 * Hiệu ứng cánh hoa pastel nhẹ nhàng và tương tác thông minh cho trang Đăng nhập / Đăng ký.
 */
(function () {
    'use strict';

    var i18n = window.IC_I18N || {};

    function t(key, fallback) {
        return typeof i18n[key] === 'string' && i18n[key] !== '' ? i18n[key] : fallback;
    }

    /* 1. Bật / tắt hiển thị mật khẩu */
    function initPasswordToggles() {
        var toggles = document.querySelectorAll('[data-pw-toggle]');
        toggles.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var wrap = btn.closest('.auth-input-wrap');
                if (!wrap) return;
                var input = wrap.querySelector('[data-pw-input]');
                if (!input) return;

                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('is-visible', show);
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                input.focus();
            });
        });
    }

    /* 2. Đánh giá độ mạnh mật khẩu & kiểm tra khớp mật khẩu xác nhận */
    function evaluatePasswordStrength(pw) {
        if (!pw) return 0;
        var score = 0;
        if (pw.length >= 8) score += 1;
        if (pw.length >= 12) score += 1;
        if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score += 1;
        if (/\d/.test(pw)) score += 1;
        if (/[^a-zA-Z0-9]/.test(pw)) score += 1;

        if (pw.length < 8) return 1;
        if (score <= 2) return 2;
        if (score <= 4) return 3;
        return 4;
    }

    function initRegisterHelpers() {
        var pwInput = document.querySelector('[data-pw-strength-input]');
        var strengthBox = document.querySelector('[data-pw-strength]');
        var strengthLabel = document.querySelector('[data-pw-strength-label]');
        var confirmInput = document.querySelector('[data-pw-confirm-input]');
        var matchHint = document.querySelector('[data-pw-match]');

        var labels = {
            1: t('auth.pw_weak', 'Yếu'),
            2: t('auth.pw_fair', 'Trung bình'),
            3: t('auth.pw_good', 'Khá mạnh'),
            4: t('auth.pw_strong', 'Mạnh')
        };

        function updateStrength() {
            if (!pwInput || !strengthBox || !strengthLabel) return;
            var val = pwInput.value;
            if (!val) {
                strengthBox.hidden = true;
                strengthBox.removeAttribute('data-level');
                return;
            }
            var level = evaluatePasswordStrength(val);
            strengthBox.hidden = false;
            strengthBox.setAttribute('data-level', String(level));
            strengthLabel.textContent = labels[level] || '';
        }

        function updateMatch() {
            if (!pwInput || !confirmInput || !matchHint) return;
            var p1 = pwInput.value;
            var p2 = confirmInput.value;
            if (!p2) {
                matchHint.hidden = true;
                matchHint.classList.remove('is-match', 'is-mismatch');
                return;
            }
            var ok = p1 === p2;
            matchHint.hidden = false;
            matchHint.classList.toggle('is-match', ok);
            matchHint.classList.toggle('is-mismatch', !ok);
            matchHint.textContent = ok
                ? t('auth.pw_match_ok', 'Mật khẩu xác nhận đã khớp.')
                : t('auth.pw_match_err', 'Mật khẩu xác nhận chưa khớp.');
        }

        if (pwInput) {
            pwInput.addEventListener('input', function () {
                updateStrength();
                updateMatch();
            });
        }
        if (confirmInput) {
            confirmInput.addEventListener('input', updateMatch);
        }
    }

    /* 3. Canvas cánh hoa hồng pastel & hạt sáng champagne trôi êm dịu */
    function initAmbientPetals() {
        var canvas = document.getElementById('auth-petals-canvas');
        if (!canvas || !canvas.getContext) return;
        var ctx = canvas.getContext('2d');
        if (!ctx) return;

        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        var width = 0;
        var height = 0;
        var particles = [];
        var palette = [
            'rgba(235, 179, 178, 0.56)',
            'rgba(244, 207, 198, 0.54)',
            'rgba(222, 189, 146, 0.45)',
            'rgba(218, 160, 165, 0.48)'
        ];

        function resize() {
            width = window.innerWidth;
            height = window.innerHeight;
            canvas.width = Math.floor(width * dpr);
            canvas.height = Math.floor(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function createParticle(randomY) {
            var isSparkle = Math.random() < 0.34;
            return {
                kind: isSparkle ? 'sparkle' : 'petal',
                x: Math.random() * (width || 1200),
                y: randomY ? Math.random() * (height || 800) : -24 - Math.random() * 60,
                size: isSparkle ? (1.4 + Math.random() * 2.1) : (5.5 + Math.random() * 5.5),
                vx: (Math.random() - 0.5) * 0.28,
                vy: isSparkle ? (0.18 + Math.random() * 0.25) : (0.32 + Math.random() * 0.42),
                swayAmp: 0.22 + Math.random() * 0.55,
                swayPhase: Math.random() * Math.PI * 2,
                swaySpeed: 0.008 + Math.random() * 0.012,
                rot: Math.random() * Math.PI * 2,
                rotSpeed: (Math.random() - 0.5) * 0.014,
                color: palette[Math.floor(Math.random() * palette.length)],
                alpha: 0.35 + Math.random() * 0.45
            };
        }

        function seed() {
            particles = [];
            var count = width < 640 ? 18 : 30;
            for (var i = 0; i < count; i++) {
                particles.push(createParticle(true));
            }
        }

        function drawPetal(p) {
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.globalAlpha = p.alpha;
            ctx.fillStyle = p.color;
            ctx.beginPath();
            ctx.moveTo(0, -p.size);
            ctx.bezierCurveTo(p.size * 0.9, -p.size * 0.45, p.size * 0.72, p.size * 0.75, 0, p.size);
            ctx.bezierCurveTo(-p.size * 0.72, p.size * 0.75, -p.size * 0.9, -p.size * 0.45, 0, -p.size);
            ctx.fill();
            ctx.restore();
        }

        function drawSparkle(p, tick) {
            var pulse = 0.45 + 0.55 * Math.sin(tick * 0.03 + p.swayPhase);
            ctx.save();
            ctx.globalAlpha = p.alpha * pulse;
            ctx.fillStyle = 'rgba(205, 168, 114, 0.78)';
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }

        var tick = 0;
        var rafId = 0;

        function frame() {
            tick += 1;
            ctx.clearRect(0, 0, width, height);

            for (var i = 0; i < particles.length; i++) {
                var p = particles[i];
                p.swayPhase += p.swaySpeed;
                p.x += p.vx + Math.sin(p.swayPhase) * p.swayAmp;
                p.y += p.vy;
                p.rot += p.rotSpeed;

                if (p.y > height + 30 || p.x < -40 || p.x > width + 40) {
                    particles[i] = createParticle(false);
                    continue;
                }

                if (p.kind === 'petal') {
                    drawPetal(p);
                } else {
                    drawSparkle(p, tick);
                }
            }

            rafId = window.requestAnimationFrame(frame);
        }

        resize();
        seed();
        frame();

        window.addEventListener('resize', function () {
            resize();
            seed();
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden && rafId) {
                window.cancelAnimationFrame(rafId);
                rafId = 0;
            } else if (!document.hidden && !rafId) {
                rafId = window.requestAnimationFrame(frame);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initPasswordToggles();
        initRegisterHelpers();
        initAmbientPetals();
    });
})();
