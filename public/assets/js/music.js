/* Bộ phát nhạc nền đa âm (12 bản cổ điển/cưới có sẵn ngoại tuyến + tệp MP3/M4A/OGG tải lên + thư viện 17 bài hát cưới phổ biến) */
(function () {
    'use strict';

    const t = (key, fallback) => (window.IC_I18N && window.IC_I18N[key]) || fallback;

    const LEGACY_MAP = {
        'piano-canon': 'canon-in-d',
        'musicbox-romance': 'there-is-romance',
        'harp-garden': 'canon-in-d-harps',
        'guitar-sunset': 'crinoline-dreams',
    };

    // 12 bản hòa âm đa âm [giai điệu, trầm, hòa âm] phát mượt qua Web Audio API
    const PRESETS = {
        'canon-in-d': {
            title: 'Canon in D — Pachelbel',
            tempo: 520,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 2400,
            steps: [
                [739.99, 146.83, 293.66], [587.33, 0, 440.0], [659.25, 110.0, 329.63], [554.37, 0, 440.0],
                [587.33, 123.47, 293.66], [493.88, 0, 369.99], [554.37, 92.5, 277.18], [440.0, 0, 369.99],
                [493.88, 98.0, 293.66], [392.0, 0, 493.88], [440.0, 146.83, 293.66], [587.33, 0, 369.99],
                [493.88, 98.0, 392.0], [587.33, 0, 493.88], [554.37, 110.0, 329.63], [659.25, 0, 440.0],
                [739.99, 146.83, 369.99], [880.0, 0, 587.33], [659.25, 110.0, 329.63], [739.99, 0, 554.37],
                [587.33, 123.47, 369.99], [659.25, 0, 493.88], [554.37, 92.5, 277.18], [659.25, 0, 440.0],
                [493.88, 98.0, 293.66], [587.33, 0, 392.0], [587.33, 146.83, 369.99], [739.99, 0, 440.0],
                [783.99, 98.0, 392.0], [659.25, 0, 493.88], [554.37, 110.0, 329.63], [440.0, 0, 329.63],
            ],
        },
        'bridal-chorus': {
            title: 'Bridal Chorus (Here Comes the Bride) — Wagner',
            tempo: 480,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 2100,
            steps: [
                [349.23, 116.54, 233.08], [466.16, 116.54, 293.66], [466.16, 0, 293.66], [466.16, 116.54, 349.23],
                [349.23, 174.61, 261.63], [523.25, 174.61, 329.63], [440.0, 174.61, 261.63], [466.16, 116.54, 293.66],
                [349.23, 116.54, 233.08], [466.16, 116.54, 293.66], [622.25, 155.56, 392.0], [622.25, 0, 392.0],
                [587.33, 116.54, 349.23], [523.25, 174.61, 349.23], [466.16, 155.56, 293.66], [523.25, 174.61, 349.23],
                [349.23, 116.54, 233.08], [466.16, 116.54, 293.66], [466.16, 0, 293.66], [466.16, 116.54, 349.23],
                [349.23, 174.61, 261.63], [523.25, 174.61, 329.63], [440.0, 174.61, 261.63], [466.16, 116.54, 293.66],
            ],
        },
        'wedding-march': {
            title: 'Wedding March — Mendelssohn',
            tempo: 420,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 2600,
            steps: [
                [392.0, 130.81, 261.63], [392.0, 0, 0], [392.0, 0, 0], [523.25, 130.81, 329.63],
                [392.0, 130.81, 261.63], [392.0, 0, 0], [392.0, 0, 0], [523.25, 130.81, 329.63],
                [659.25, 130.81, 392.0], [587.33, 196.0, 392.0], [523.25, 174.61, 349.23], [493.88, 196.0, 392.0],
                [523.25, 130.81, 329.63], [659.25, 130.81, 392.0], [783.99, 130.81, 523.25], [0, 0, 0],
                [659.25, 174.61, 349.23], [587.33, 196.0, 392.0], [523.25, 130.81, 329.63], [440.0, 174.61, 349.23],
                [392.0, 196.0, 293.66], [493.88, 196.0, 392.0], [523.25, 130.81, 329.63], [0, 130.81, 261.63],
            ],
        },
        'air-on-g-string': {
            title: 'Air on the G String — Bach',
            tempo: 660,
            wave: 'sine',
            bassWave: 'triangle',
            filterHz: 1850,
            steps: [
                [739.99, 146.83, 293.66], [739.99, 138.59, 0], [783.99, 123.47, 369.99], [659.25, 110.0, 329.63],
                [554.37, 98.0, 329.63], [587.33, 92.5, 293.66], [493.88, 110.0, 293.66], [440.0, 146.83, 293.66],
                [493.88, 123.47, 369.99], [587.33, 110.0, 369.99], [659.25, 98.0, 392.0], [739.99, 110.0, 440.0],
                [587.33, 146.83, 369.99], [554.37, 110.0, 329.63], [587.33, 146.83, 293.66], [0, 146.83, 293.66],
            ],
        },
        'ave-maria': {
            title: 'Ave Maria — Schubert / Gounod',
            tempo: 540,
            wave: 'sine',
            bassWave: 'triangle',
            filterHz: 2050,
            steps: [
                [466.16, 116.54, 293.66], [0, 0, 349.23], [440.0, 116.54, 293.66], [466.16, 0, 349.23],
                [587.33, 146.83, 349.23], [523.25, 0, 349.23], [466.16, 116.54, 293.66], [0, 0, 349.23],
                [523.25, 130.81, 329.63], [523.25, 0, 392.0], [587.33, 146.83, 349.23], [523.25, 0, 392.0],
                [466.16, 155.56, 392.0], [440.0, 174.61, 349.23], [466.16, 116.54, 293.66], [0, 116.54, 349.23],
            ],
        },
        'reawakening': {
            title: 'Reawakening — piano & cello',
            tempo: 580,
            wave: 'triangle',
            bassWave: 'sawtooth',
            filterHz: 1450,
            steps: [
                [523.25, 110.0, 329.63], [659.25, 0, 392.0], [587.33, 130.81, 329.63], [523.25, 0, 392.0],
                [493.88, 98.0, 293.66], [587.33, 0, 392.0], [659.25, 174.61, 349.23], [523.25, 0, 440.0],
                [659.25, 130.81, 392.0], [783.99, 0, 523.25], [659.25, 110.0, 329.63], [587.33, 0, 440.0],
                [523.25, 174.61, 349.23], [493.88, 196.0, 293.66], [523.25, 130.81, 329.63], [0, 130.81, 261.63],
            ],
        },
        'there-is-romance': {
            title: 'There is Romance — piano',
            tempo: 540,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 2200,
            steps: [
                [523.25, 174.61, 349.23], [587.33, 0, 440.0], [659.25, 174.61, 349.23], [587.33, 0, 440.0],
                [523.25, 146.83, 349.23], [440.0, 0, 293.66], [466.16, 116.54, 293.66], [523.25, 0, 349.23],
                [698.46, 174.61, 440.0], [659.25, 0, 392.0], [587.33, 116.54, 349.23], [523.25, 0, 349.23],
                [440.0, 130.81, 329.63], [523.25, 0, 392.0], [587.33, 174.61, 349.23], [523.25, 0, 440.0],
            ],
        },
        'gymnopedie-no-1': {
            title: 'Gymnopédie No. 1 — Satie',
            tempo: 700,
            wave: 'sine',
            bassWave: 'triangle',
            filterHz: 1600,
            steps: [
                [0, 98.0, 293.66], [739.99, 0, 369.99], [880.0, 0, 493.88],
                [783.99, 146.83, 293.66], [739.99, 0, 369.99], [554.37, 0, 440.0],
                [493.88, 98.0, 293.66], [554.37, 0, 369.99], [587.33, 0, 493.88],
                [440.0, 146.83, 293.66], [0, 0, 369.99], [0, 0, 440.0],
                [0, 98.0, 293.66], [739.99, 0, 369.99], [880.0, 0, 493.88],
                [783.99, 146.83, 293.66], [739.99, 0, 369.99], [659.25, 0, 440.0],
            ],
        },
        'prelude-in-c': {
            title: 'Prelude in C — Bach',
            tempo: 350,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 2500,
            steps: [
                [261.63, 130.81, 0], [329.63, 0, 0], [392.0, 0, 0], [523.25, 0, 0], [659.25, 0, 0], [392.0, 0, 0], [523.25, 0, 0], [659.25, 0, 0],
                [261.63, 130.81, 0], [293.66, 0, 0], [440.0, 0, 0], [587.33, 0, 0], [698.46, 0, 0], [440.0, 0, 0], [587.33, 0, 0], [698.46, 0, 0],
                [246.94, 123.47, 0], [293.66, 0, 0], [392.0, 0, 0], [587.33, 0, 0], [698.46, 0, 0], [392.0, 0, 0], [587.33, 0, 0], [698.46, 0, 0],
                [261.63, 130.81, 0], [329.63, 0, 0], [392.0, 0, 0], [523.25, 0, 0], [659.25, 0, 0], [392.0, 0, 0], [523.25, 0, 0], [659.25, 0, 0],
            ],
        },
        'canon-in-d-harps': {
            title: 'Canon in D (hai đàn hạc) — Pachelbel',
            tempo: 390,
            wave: 'sine',
            bassWave: 'sine',
            filterHz: 2900,
            steps: [
                [587.33, 146.83, 293.66], [739.99, 0, 440.0], [880.0, 0, 587.33], [739.99, 0, 440.0],
                [554.37, 110.0, 329.63], [659.25, 0, 440.0], [880.0, 0, 554.37], [659.25, 0, 440.0],
                [493.88, 123.47, 293.66], [587.33, 0, 369.99], [739.99, 0, 493.88], [587.33, 0, 369.99],
                [440.0, 92.5, 277.18], [554.37, 0, 369.99], [739.99, 0, 440.0], [554.37, 0, 369.99],
                [392.0, 98.0, 293.66], [493.88, 0, 392.0], [783.99, 0, 493.88], [587.33, 0, 392.0],
                [587.33, 146.83, 293.66], [739.99, 0, 440.0], [880.0, 0, 587.33], [739.99, 0, 440.0],
                [493.88, 98.0, 392.0], [587.33, 0, 493.88], [659.25, 110.0, 329.63], [554.37, 0, 440.0],
            ],
        },
        'crinoline-dreams': {
            title: 'Crinoline Dreams — piano & dây',
            tempo: 560,
            wave: 'triangle',
            bassWave: 'sine',
            filterHz: 1900,
            steps: [
                [392.0, 98.0, 293.66], [493.88, 0, 392.0], [587.33, 98.0, 493.88], [659.25, 0, 392.0],
                [587.33, 164.81, 329.63], [493.88, 0, 392.0], [523.25, 130.81, 329.63], [587.33, 0, 392.0],
                [659.25, 130.81, 392.0], [783.99, 0, 523.25], [739.99, 146.83, 369.99], [587.33, 0, 440.0],
                [493.88, 98.0, 293.66], [587.33, 0, 392.0], [392.0, 98.0, 293.66], [0, 98.0, 293.66],
            ],
        },
        'procession-of-the-king': {
            title: 'Procession of the King — dàn dây',
            tempo: 620,
            wave: 'sawtooth',
            bassWave: 'triangle',
            filterHz: 1350,
            steps: [
                [587.33, 146.83, 369.99], [659.25, 146.83, 440.0], [739.99, 146.83, 440.0], [587.33, 123.47, 369.99],
                [659.25, 110.0, 329.63], [739.99, 110.0, 440.0], [880.0, 146.83, 587.33], [739.99, 146.83, 440.0],
                [783.99, 98.0, 493.88], [739.99, 146.83, 440.0], [659.25, 110.0, 329.63], [587.33, 123.47, 369.99],
                [659.25, 98.0, 392.0], [554.37, 110.0, 329.63], [587.33, 146.83, 369.99], [0, 146.83, 293.66],
            ],
        },
    };

    function normalizePreset(key) {
        if (!key) return 'canon-in-d';
        if (key === 'off' || key.startsWith('upload:') || key.startsWith('local:')) return key;
        if (LEGACY_MAP[key]) return LEGACY_MAP[key];
        return PRESETS[key] ? key : 'canon-in-d';
    }

    const audioEl = document.getElementById('wedding-audio');
    const root = document.querySelector('[data-music-player]');
    let currentPreset = normalizePreset((root && root.getAttribute('data-music-preset')) || 'canon-in-d');
    let hasCustomFile = Boolean(audioEl && audioEl.getAttribute('src'));
    let activeKey = hasCustomFile ? currentPreset : normalizePreset(currentPreset);
    let activeTitle = (document.querySelector('[data-music-track-title]')?.textContent || '').trim()
        || (PRESETS[activeKey] ? PRESETS[activeKey].title : 'Canon in D — Pachelbel');
    let isPlaying = false;
    let volume = 0.65;

    let audioCtx = null;
    let masterGain = null;
    let filterNode = null;
    let synthTimer = 0;
    let stepIndex = 0;

    function ensureAudioContext(filterHz) {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return null;
        if (!audioCtx) {
            audioCtx = new Ctx();
            filterNode = audioCtx.createBiquadFilter();
            filterNode.type = 'lowpass';
            filterNode.frequency.value = filterHz || 2200;
            filterNode.Q.value = 0.7;

            masterGain = audioCtx.createGain();
            masterGain.gain.value = volume * 0.22;

            filterNode.connect(masterGain);
            masterGain.connect(audioCtx.destination);
        } else if (filterNode && filterHz) {
            filterNode.frequency.setTargetAtTime(filterHz, audioCtx.currentTime, 0.08);
        }
        if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function playVoice(freq, durationMs, wave, gainScale) {
        if (!freq || !audioCtx || !filterNode) return;
        const now = audioCtx.currentTime;
        const osc = audioCtx.createOscillator();
        const noteGain = audioCtx.createGain();
        osc.type = wave || 'triangle';
        osc.frequency.setValueAtTime(freq, now);

        const peak = Math.max(0.05, gainScale || 0.55);
        const tail = (durationMs / 1000) * 1.8;
        noteGain.gain.setValueAtTime(0.0001, now);
        noteGain.gain.linearRampToValueAtTime(peak, now + 0.045);
        noteGain.gain.exponentialRampToValueAtTime(0.0006, now + tail);

        osc.connect(noteGain);
        noteGain.connect(filterNode);
        osc.start(now);
        osc.stop(now + tail + 0.05);
    }

    function playStep(spec, idx) {
        const chord = spec.steps[idx % spec.steps.length];
        if (!chord) return;
        const [mel, bass, harm] = chord;
        if (mel) playVoice(mel, spec.tempo, spec.wave, 0.56);
        if (bass) playVoice(bass, spec.tempo * 1.45, spec.bassWave || 'sine', 0.36);
        if (harm) playVoice(harm, spec.tempo * 1.25, 'sine', 0.24);
    }

    function stopSynth() {
        if (synthTimer) {
            clearInterval(synthTimer);
            synthTimer = 0;
        }
    }

    function startSynth() {
        stopSynth();
        const key = normalizePreset(currentPreset);
        const spec = PRESETS[key];
        if (!spec) return false;
        const ctx = ensureAudioContext(spec.filterHz);
        if (!ctx) return false;
        stepIndex = 0;
        playStep(spec, 0);
        stepIndex = 1;
        synthTimer = setInterval(() => {
            if (!isPlaying) {
                stopSynth();
                return;
            }
            playStep(spec, stepIndex);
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

        document.querySelectorAll('[data-music-eq]').forEach((eq) => {
            eq.classList.toggle('is-playing', isPlaying);
        });

        const fabMusic = document.getElementById('music-toggle');
        if (fabMusic) {
            fabMusic.classList.toggle('is-playing', isPlaying);
            fabMusic.classList.toggle('is-active', isPlaying);
            fabMusic.setAttribute('data-tooltip', t('music.credit', 'Nhạc nền') + ': ' + activeTitle);
        }

        document.querySelectorAll('[data-music-track-title]').forEach((el) => {
            if (activeTitle) el.textContent = activeTitle;
        });

        // Đồng bộ trạng thái đang phát & đang chọn trong thư viện nhạc
        document.querySelectorAll('[data-music-item]').forEach((row) => {
            const rKey = row.getAttribute('data-track-key') || '';
            const isMatch = rKey === activeKey;
            row.classList.toggle('is-playing', isPlaying && isMatch);
            const pBtn = row.querySelector('[data-music-preview]');
            if (pBtn) pBtn.setAttribute('aria-pressed', isPlaying && isMatch ? 'true' : 'false');
        });
    }

    function markSelectedRow(key) {
        document.querySelectorAll('[data-music-item]').forEach((row) => {
            const match = (row.getAttribute('data-track-key') || '') === key;
            row.classList.toggle('is-selected', match);
            row.setAttribute('aria-selected', match ? 'true' : 'false');
        });
        const dockSel = document.getElementById('editor-music-select');
        if (dockSel && PRESETS[key]) {
            dockSel.value = key;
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
        if (isPlaying) pause();
        else start();
    }

    function setPreset(presetKey, useCustomAudio) {
        const norm = normalizePreset(presetKey);
        currentPreset = norm;
        if (useCustomAudio === false) {
            hasCustomFile = false;
            if (audioEl && !audioEl.paused) audioEl.pause();
        }
        activeKey = norm;
        if (PRESETS[norm]) {
            activeTitle = PRESETS[norm].title;
        } else if (norm === 'off') {
            activeTitle = 'Tắt nhạc nền mặc định';
        }
        markSelectedRow(activeKey);
        if (norm === 'off' && !hasCustomFile) {
            pause();
            return;
        }
        if (isPlaying) start();
        else updateUi();
    }

    function setCustomSource(url, title, uploadKey) {
        if (!audioEl) return;
        stopSynth();
        if (audioEl.getAttribute('src') !== url) {
            audioEl.src = url;
        }
        hasCustomFile = Boolean(url);
        activeKey = uploadKey || currentPreset || 'custom';
        currentPreset = activeKey;
        if (title) activeTitle = title;
        markSelectedRow(activeKey);
        if (isPlaying) start();
        else updateUi();
    }

    function setVolume(val) {
        volume = Math.max(0, Math.min(1, Number(val)));
        if (audioEl) audioEl.volume = volume;
        if (masterGain && audioCtx) {
            masterGain.gain.setTargetAtTime(volume * 0.22, audioCtx.currentTime, 0.04);
        }
    }

    // Tương tác Thư viện Nhạc nền dùng chung trên cả /thiep-cuoi và /admin/settings
    function initMusicLibraries() {
        const libs = document.querySelectorAll('[data-music-library]');
        if (!libs.length) return;

        libs.forEach((lib) => {
            const canManage = lib.getAttribute('data-can-manage') === '1';
            const fileInput = lib.querySelector('[data-music-library-file]');
            const trackList = lib.querySelector('[data-music-track-list]');
            let pendingPopularSlug = '';
            let pendingPopularTitle = '';

            async function persistBuiltin(key) {
                if (!canManage || !window.IC) return;
                const fd = new FormData();
                fd.append('music_preset', key);
                const res = await window.IC.postForm('/admin/content/music', fd);
                if (res.ok) {
                    window.IC.showToast(res.message || 'Đã cập nhật nhạc nền.');
                } else {
                    window.IC.showToast(res.error || 'Không thể lưu nhạc nền.');
                }
            }

            async function persistUploadSelect(uploadId) {
                if (!canManage || !window.IC) return;
                const fd = new FormData();
                fd.append('upload_id', uploadId);
                const res = await window.IC.postForm('/admin/content/music', fd);
                if (res.ok) {
                    window.IC.showToast(res.message || 'Đã chọn bài hát tải lên.');
                } else {
                    window.IC.showToast(res.error || 'Không thể chọn bài hát.');
                }
            }

            function appendUploadedRowToAll(track) {
                if (!track) return;
                document.querySelectorAll('[data-music-library]').forEach((targetLib) => {
                    const list = targetLib.querySelector('[data-music-track-list]');
                    if (!list) return;
                    const allowDel = targetLib.getAttribute('data-can-manage') === '1';
                    list.querySelectorAll('[data-music-item][data-track-kind="upload"]').forEach((old) => {
                        if (
                            old.getAttribute('data-upload-id') === track.id
                            || (track.popular_slug && old.getAttribute('data-popular-slug') === track.popular_slug)
                        ) {
                            old.remove();
                        }
                    });

                    const row = document.createElement('div');
                    row.className = 'ml-row ml-row--uploaded is-selected';
                    row.setAttribute('role', 'option');
                    row.setAttribute('aria-selected', 'true');
                    row.setAttribute('data-music-item', '');
                    row.setAttribute('data-track-kind', 'upload');
                    row.setAttribute('data-track-key', 'upload:' + track.id);
                    row.setAttribute('data-upload-id', track.id);
                    row.setAttribute('data-upload-url', track.url);
                    row.setAttribute('data-popular-slug', track.popular_slug || '');
                    row.setAttribute('data-track-title', track.title);

                    const mainBtn = document.createElement('button');
                    mainBtn.type = 'button';
                    mainBtn.className = 'ml-row-main';
                    mainBtn.setAttribute('data-music-select', '');

                    const titleSpan = document.createElement('span');
                    titleSpan.className = 'ml-row-title';
                    titleSpan.textContent = track.title;

                    const creditSpan = document.createElement('span');
                    creditSpan.className = 'ml-row-credit ml-row-credit--uploaded';
                    creditSpan.textContent = 'Bạn tải lên';

                    mainBtn.append(titleSpan, creditSpan);

                    const acts = document.createElement('div');
                    acts.className = 'ml-row-actions';
                    acts.innerHTML =
                        '<button type="button" class="ml-icon-btn ml-play-btn" data-music-preview title="Phát / Tạm dừng">'
                        + '<svg class="ml-ic-play" viewBox="0 0 16 16" width="13" height="13" fill="currentColor" aria-hidden="true"><polygon points="4,2.5 13.5,8 4,13.5"/></svg>'
                        + '<svg class="ml-ic-pause" viewBox="0 0 16 16" width="13" height="13" fill="currentColor" aria-hidden="true"><rect x="3.5" y="2.8" width="3.2" height="10.4" rx="0.8"/><rect x="9.3" y="2.8" width="3.2" height="10.4" rx="0.8"/></svg>'
                        + '</button>'
                        + (allowDel
                            ? '<button type="button" class="ml-icon-btn ml-delete-btn" data-music-delete="' + track.id + '" title="Xóa bài hát">'
                              + '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4.2 H13.5 M6 4.2 V2.6 H10 V4.2 M4.2 4.2 L4.8 13.2 H11.2 L11.8 4.2 M6.7 6.8 V10.8 M9.3 6.8 V10.8"/></svg>'
                              + '</button>'
                            : '');

                    row.append(mainBtn, acts);
                    list.appendChild(row);
                });
            }

            lib.addEventListener('click', async (event) => {
                // 1. Nút xóa bài đã tải lên
                const delBtn = event.target.closest('[data-music-delete]');
                if (delBtn && canManage) {
                    event.stopPropagation();
                    const id = delBtn.getAttribute('data-music-delete') || '';
                    if (!id || !confirm('Xóa bài hát này khỏi danh sách nhạc nền?')) return;
                    const fd = new FormData();
                    fd.append('delete_upload_id', id);
                    const res = await window.IC.postForm('/admin/content/music', fd);
                    if (res.ok) {
                        document.querySelectorAll(`[data-music-item][data-upload-id="${id}"]`).forEach((r) => r.remove());
                        if (res.popular_slug) {
                            document.querySelectorAll(`[data-popular-row="${res.popular_slug}"]`).forEach((popRow) => {
                                popRow.classList.remove('is-uploaded');
                                const st = popRow.querySelector('[data-popular-status]');
                                if (st) st.textContent = 'Cần tải bài';
                            });
                        }
                        if (res.was_active) {
                            if (res.fallback_url) {
                                setCustomSource(res.fallback_url, res.fallback_title || '', res.fallback_preset || '');
                            } else {
                                setPreset(res.fallback_preset || 'canon-in-d', false);
                            }
                        }
                        window.IC.showToast(res.message || 'Đã xóa bài hát.');
                    } else {
                        window.IC.showToast(res.error || 'Không thể xóa bài hát.');
                    }
                    return;
                }

                // 2. Nút nghe thử Phát / Tạm dừng trên từng dòng
                const previewBtn = event.target.closest('[data-music-preview]');
                if (previewBtn) {
                    event.stopPropagation();
                    const row = previewBtn.closest('[data-music-item]');
                    if (!row) return;
                    const kind = row.getAttribute('data-track-kind');
                    const key = row.getAttribute('data-track-key') || '';
                    const title = row.getAttribute('data-track-title') || '';
                    if (isPlaying && activeKey === key) {
                        pause();
                        return;
                    }
                    if (kind === 'local') {
                        const url = row.getAttribute('data-track-url') || '';
                        setCustomSource(url, title, key);
                        start();
                    } else if (kind === 'upload') {
                        const url = row.getAttribute('data-upload-url') || '';
                        setCustomSource(url, title, key);
                        start();
                    } else {
                        setPreset(key, false);
                        start();
                    }
                    return;
                }

                // 3. Bấm vào dòng bài hát để chọn làm nhạc nền chính
                const selectBtn = event.target.closest('[data-music-select]');
                if (selectBtn) {
                    const row = selectBtn.closest('[data-music-item]');
                    if (!row) return;
                    const kind = row.getAttribute('data-track-kind');
                    const key = row.getAttribute('data-track-key') || '';
                    const title = row.getAttribute('data-track-title') || '';
                    if (kind === 'local') {
                        const url = row.getAttribute('data-track-url') || '';
                        setCustomSource(url, title, key);
                        start();
                        await persistBuiltin(key);
                    } else if (kind === 'upload') {
                        const url = row.getAttribute('data-upload-url') || '';
                        const upId = row.getAttribute('data-upload-id') || '';
                        setCustomSource(url, title, key);
                        start();
                        await persistUploadSelect(upId);
                    } else {
                        setPreset(key, false);
                        start();
                        await persistBuiltin(key);
                    }
                    return;
                }

                // 4. Bấm vào 1 bài hát cưới phổ biến -> chọn file MP3 trên máy
                const popPick = event.target.closest('[data-popular-pick]');
                if (popPick && fileInput && canManage) {
                    const popRow = popPick.closest('[data-popular-row]');
                    pendingPopularSlug = popRow ? (popRow.getAttribute('data-popular-row') || '') : '';
                    pendingPopularTitle = popRow ? (popRow.getAttribute('data-popular-title') || '') : '';
                    fileInput.value = '';
                    fileInput.click();
                    return;
                }

                // 5. Nút "+ Tải bài hát lên (MP3, M4A · tối đa 20 MB)"
                if (event.target.closest('[data-music-upload-trigger]') && fileInput && canManage) {
                    pendingPopularSlug = '';
                    pendingPopularTitle = '';
                    fileInput.value = '';
                    fileInput.click();
                }
            });

            if (fileInput && canManage) {
                fileInput.addEventListener('change', async () => {
                    if (!fileInput.files || !fileInput.files[0]) return;
                    const file = fileInput.files[0];
                    const fd = new FormData();
                    fd.append('music', file);
                    if (pendingPopularSlug) fd.append('popular_slug', pendingPopularSlug);
                    if (pendingPopularTitle) fd.append('music_title', pendingPopularTitle);
                    if (window.IC) window.IC.showToast('Đang tải tệp nhạc lên...');
                    const res = await window.IC.postForm('/admin/content/music', fd);
                    fileInput.value = '';
                    if (res.ok && res.track) {
                        appendUploadedRowToAll(res.track);
                        if (res.track.popular_slug) {
                            document.querySelectorAll(`[data-popular-row="${res.track.popular_slug}"]`).forEach((popRow) => {
                                popRow.classList.add('is-uploaded');
                                const st = popRow.querySelector('[data-popular-status]');
                                if (st) st.textContent = 'Đã tải lên';
                            });
                        }
                        setCustomSource(res.track.url, res.track.title, 'upload:' + res.track.id);
                        start();
                        if (window.IC) window.IC.showToast(res.message || 'Đã tải lên bài hát mới.');
                    } else if (window.IC) {
                        window.IC.showToast(res.error || 'Tải tệp nhạc thất bại.');
                    }
                    pendingPopularSlug = '';
                    pendingPopularTitle = '';
                });
            }
        });
    }

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-music-toggle]')) {
            toggle();
        }
    });

    document.querySelectorAll('[data-music-volume]').forEach((volSlider) => {
        volSlider.addEventListener('input', () => {
            setVolume(volSlider.value);
            document.querySelectorAll('[data-music-volume]').forEach((other) => {
                if (other !== volSlider) other.value = volSlider.value;
            });
        });
    });

    window.ICMusic = { start, pause, toggle, setPreset, setCustomSource, setVolume, isPlaying: () => isPlaying };
    initMusicLibraries();
    updateUi();
})();
