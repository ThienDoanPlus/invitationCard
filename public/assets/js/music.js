/* Bộ phát âm nhạc trang cưới hỗ trợ cả tệp MP3/M4A/OGG tải lên và 4 bản hòa âm cưới tích hợp sẵn ngoại tuyến */
(function () {
    'use strict';

    const t = (key, fallback) => (window.IC_I18N && window.IC_I18N[key]) || fallback;

    // 4 giai điệu cưới dịu nhẹ (tần số Hz) phát qua Web Audio API không phụ thuộc máy chủ ngoài
    const PRESETS = {
        'piano-canon': {
            title: 'Canon in D (Piano dịu nhẹ)',
            tempo: 560,
            wave: 'triangle',
            notes: [
                587.33, 440.0, 587.33, 739.99, 659.25, 493.88, 659.25, 783.99,
                739.99, 554.37, 739.99, 880.0, 587.33, 392.0, 493.88, 587.33,
                392.0, 493.88, 587.33, 783.99, 587.33, 440.0, 587.33, 739.99,
                392.0, 493.88, 659.25, 783.99, 440.0, 554.37, 659.25, 880.0,
            ],
        },
        'musicbox-romance': {
            title: 'Hộp nhạc lãng mạn (Music Box)',
            tempo: 480,
            wave: 'sine',
            notes: [
                523.25, 659.25, 783.99, 1046.5, 987.77, 783.99, 659.25, 587.33,
                440.0, 523.25, 659.25, 880.0, 783.99, 659.25, 523.25, 493.88,
                349.23, 440.0, 523.25, 698.46, 659.25, 523.25, 440.0, 392.0,
                392.0, 493.88, 587.33, 783.99, 659.25, 587.33, 523.25, 0,
            ],
        },
        'harp-garden': {
            title: 'Đàn hạc vườn hoa (Harp)',
            tempo: 420,
            wave: 'sine',
            notes: [
                329.63, 392.0, 493.88, 659.25, 783.99, 659.25, 493.88, 392.0,
                261.63, 329.63, 392.0, 523.25, 659.25, 523.25, 392.0, 329.63,
                293.66, 369.99, 440.0, 587.33, 739.99, 587.33, 440.0, 369.99,
                246.94, 329.63, 392.0, 493.88, 659.25, 493.88, 392.0, 329.63,
            ],
        },
        'guitar-sunset': {
            title: 'Guitar hoàng hôn (Acoustic)',
            tempo: 520,
            wave: 'triangle',
            notes: [
                293.66, 440.0, 587.33, 659.25, 587.33, 440.0, 329.63, 493.88,
                392.0, 493.88, 587.33, 783.99, 659.25, 587.33, 493.88, 440.0,
                329.63, 392.0, 493.88, 659.25, 587.33, 493.88, 440.0, 369.99,
                293.66, 369.99, 440.0, 587.33, 440.0, 369.99, 293.66, 0,
            ],
        },
    };

    const audioEl = document.getElementById('wedding-audio');
    const root = document.querySelector('[data-music-player]');
    let currentPreset = (root && root.getAttribute('data-music-preset')) || 'piano-canon';
    let hasCustomFile = Boolean(audioEl && audioEl.getAttribute('src'));
    let isPlaying = false;
    let volume = 0.65;

    let audioCtx = null;
    let masterGain = null;
    let synthTimer = 0;
    let stepIndex = 0;

    function ensureAudioContext() {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return null;
        if (!audioCtx) {
            audioCtx = new Ctx();
            masterGain = audioCtx.createGain();
            masterGain.gain.value = volume * 0.22;
            masterGain.connect(audioCtx.destination);
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function playSynthNote(freq, durationMs, wave) {
        if (!freq || !audioCtx || !masterGain) return;
        const now = audioCtx.currentTime;
        const osc = audioCtx.createOscillator();
        const noteGain = audioCtx.createGain();
        osc.type = wave || 'triangle';
        osc.frequency.setValueAtTime(freq, now);

        noteGain.gain.setValueAtTime(0.0001, now);
        noteGain.gain.linearRampToValueAtTime(0.65, now + 0.04);
        noteGain.gain.exponentialRampToValueAtTime(0.0008, now + (durationMs / 1000) * 1.65);

        osc.connect(noteGain);
        noteGain.connect(masterGain);
        osc.start(now);
        osc.stop(now + (durationMs / 1000) * 1.7);
    }

    function stopSynth() {
        if (synthTimer) {
            clearInterval(synthTimer);
            synthTimer = 0;
        }
    }

    function startSynth() {
        stopSynth();
        const spec = PRESETS[currentPreset];
        if (!spec) return false;
        const ctx = ensureAudioContext();
        if (!ctx) return false;
        stepIndex = 0;
        playSynthNote(spec.notes[0], spec.tempo, spec.wave);
        stepIndex = 1;
        synthTimer = setInterval(() => {
            if (!isPlaying) {
                stopSynth();
                return;
            }
            const freq = spec.notes[stepIndex % spec.notes.length];
            playSynthNote(freq, spec.tempo, spec.wave);
            stepIndex++;
        }, spec.tempo);
        return true;
    }

    function updateUi() {
        const playText = t('music.play', 'Bật nhạc nền');
        const pauseText = t('music.pause', 'Tắt nhạc nền');
        const playingState = t('music.now_playing', 'Đang phát');
        const pausedState = t('music.paused_state', 'Đang tạm dừng');

        document.querySelectorAll('[data-music-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isPlaying ? 'true' : 'false');
            const lbl = btn.querySelector('[data-music-label]');
            if (lbl) lbl.textContent = isPlaying ? pauseText : playText;
        });

        document.querySelectorAll('[data-music-state]').forEach((el) => {
            el.textContent = isPlaying ? playingState : pausedState;
        });

        const eq = document.querySelector('[data-music-eq]');
        if (eq) eq.classList.toggle('is-playing', isPlaying);

        const titleEl = document.querySelector('[data-music-track-title]');
        if (titleEl && !hasCustomFile && PRESETS[currentPreset]) {
            titleEl.textContent = PRESETS[currentPreset].title;
        }
    }

    async function start() {
        if (currentPreset === 'off' && !hasCustomFile) return;
        if (hasCustomFile && audioEl) {
            stopSynth();
            audioEl.volume = volume;
            try {
                await audioEl.play();
                isPlaying = true;
                updateUi();
            } catch (_) {
                isPlaying = false;
                updateUi();
            }
            return;
        }
        if (startSynth()) {
            isPlaying = true;
            updateUi();
        }
    }

    function pause() {
        if (audioEl && !audioEl.paused) {
            audioEl.pause();
        }
        stopSynth();
        isPlaying = false;
        updateUi();
    }

    function toggle() {
        if (isPlaying) {
            pause();
        } else {
            start();
        }
    }

    function setPreset(presetKey, useCustomAudio) {
        currentPreset = presetKey || 'piano-canon';
        if (useCustomAudio === false) {
            hasCustomFile = false;
        }
        if (currentPreset === 'off' && !hasCustomFile) {
            pause();
            return;
        }
        if (isPlaying) {
            start();
        } else {
            updateUi();
        }
    }

    function setCustomSource(url, title) {
        if (!audioEl) return;
        audioEl.src = url;
        hasCustomFile = Boolean(url);
        const titleEl = document.querySelector('[data-music-track-title]');
        if (titleEl && title) titleEl.textContent = title;
        if (isPlaying) start();
        else updateUi();
    }

    function setVolume(val) {
        volume = Math.max(0, Math.min(1, Number(val)));
        if (audioEl) audioEl.volume = volume;
        if (masterGain) masterGain.gain.value = volume * 0.22;
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-music-toggle]')) {
            toggle();
        }
    });

    const volSlider = document.querySelector('[data-music-volume]');
    if (volSlider) {
        volSlider.addEventListener('input', () => setVolume(volSlider.value));
    }

    const trackSelect = document.querySelector('[data-music-track-select]');
    if (trackSelect) {
        trackSelect.addEventListener('change', () => {
            const val = trackSelect.value;
            if (val === 'custom' && audioEl && audioEl.getAttribute('data-custom-src')) {
                hasCustomFile = true;
                audioEl.src = audioEl.getAttribute('data-custom-src');
                if (isPlaying) start();
                else updateUi();
                return;
            }
            setPreset(val, false);
            if (!isPlaying && val !== 'off') start();
        });
    }

    window.ICMusic = { start, pause, toggle, setPreset, setCustomSource, setVolume, isPlaying: () => isPlaying };
    updateUi();
})();
