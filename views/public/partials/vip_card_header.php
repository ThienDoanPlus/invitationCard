<?php
/**
 * Đồ họa đỉnh thiệp chuyên biệt cho 10 mẫu Thiệp mở đầu VIP (31–40).
 *
 * @var string $cardStyle
 * @var string $heroDisplayUrl
 * @var string $groomInit
 * @var string $brideInit
 * @var string $dotDate
 * @var string $yearNum
 * @var callable $e
 */
?>
<?php if ($cardStyle === 'art-deco-gala'): ?>
    <svg class="vip-deco-corner vip-deco-tl" viewBox="0 0 44 44" fill="none" stroke="#d8b666" stroke-width="1.3" aria-hidden="true">
        <path d="M2 42 V2 H42 M8 32 V8 H32 M2 16 H16 V2"/>
        <polygon points="16,16 21,16 16,21" fill="#d8b666"/>
    </svg>
    <svg class="vip-deco-corner vip-deco-tr" viewBox="0 0 44 44" fill="none" stroke="#d8b666" stroke-width="1.3" aria-hidden="true">
        <path d="M42 42 V2 H2 M36 32 V8 H12 M42 16 H28 V2"/>
        <polygon points="28,16 23,16 28,21" fill="#d8b666"/>
    </svg>
    <div class="vip-gatsby-top">
        <svg class="vip-gatsby-rays" viewBox="0 0 320 170" fill="none" stroke="#d8b666" stroke-width="1" aria-hidden="true">
            <g opacity="0.65">
                <line x1="160" y1="138" x2="160" y2="10"/>
                <line x1="160" y1="138" x2="128" y2="14"/><line x1="160" y1="138" x2="192" y2="14"/>
                <line x1="160" y1="138" x2="96" y2="26"/><line x1="160" y1="138" x2="224" y2="26"/>
                <line x1="160" y1="138" x2="66" y2="46"/><line x1="160" y1="138" x2="254" y2="46"/>
                <line x1="160" y1="138" x2="42" y2="74"/><line x1="160" y1="138" x2="278" y2="74"/>
                <line x1="160" y1="138" x2="24" y2="106"/><line x1="160" y1="138" x2="296" y2="106"/>
                <line x1="160" y1="138" x2="14" y2="138"/><line x1="160" y1="138" x2="306" y2="138"/>
            </g>
            <path d="M56 138 A104 104 0 0 1 264 138" opacity="0.45"/>
            <path d="M84 138 A76 76 0 0 1 236 138" opacity="0.55"/>
        </svg>
        <div class="vip-octagon-photo">
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
        </div>
    </div>

<?php elseif ($cardStyle === 'lacquer-silk'): ?>
    <div class="vip-scroll-rod" aria-hidden="true">
        <span class="vip-rod-knob is-left"></span>
        <span class="vip-rod-bar"></span>
        <span class="vip-rod-knob is-right"></span>
    </div>
    <div class="vip-imperial-fret" aria-hidden="true"></div>
    <div class="vip-imperial-photo-wrap">
        <div class="vip-imperial-photo">
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
        </div>
    </div>
    <svg class="vip-imperial-lotus" viewBox="0 0 64 28" width="52" height="24" fill="none" stroke="#c89e3c" stroke-width="1.3" aria-hidden="true">
        <path d="M32 4 C37 12, 37 20, 32 24 C27 20, 27 12, 32 4 Z"/>
        <path d="M32 24 C22 20, 16 14, 14 8 C22 10, 28 16, 32 24 Z"/>
        <path d="M32 24 C42 20, 48 14, 50 8 C42 10, 36 16, 32 24 Z"/>
        <path d="M12 24 H52" opacity="0.6"/>
    </svg>

<?php elseif ($cardStyle === 'pearl-box'): ?>
    <svg class="vip-pearl-swags" viewBox="0 0 360 58" fill="none" aria-hidden="true">
        <path d="M6 8 Q180 50 354 8" stroke="#d8d4d0" stroke-width="6" stroke-dasharray="1 10" stroke-linecap="round"/>
        <path d="M6 8 Q180 50 354 8" stroke="#ffffff" stroke-width="3" stroke-dasharray="1 10" stroke-linecap="round"/>
        <circle cx="180" cy="40" r="8" fill="url(#icPearlDrop)" stroke="#dcd8d4" stroke-width="0.8"/>
        <defs>
            <radialGradient id="icPearlDrop" cx="35%" cy="30%">
                <stop offset="0%" stop-color="#ffffff"/>
                <stop offset="70%" stop-color="#e8e4e0"/>
                <stop offset="100%" stop-color="#ccc7c2"/>
            </radialGradient>
        </defs>
    </svg>
    <div class="vip-pearl-monogram" aria-hidden="true">
        <span><span data-mono-groom><?= $e($groomInit) ?></span><em>&amp;</em><span data-mono-bride><?= $e($brideInit) ?></span></span>
    </div>

<?php elseif ($cardStyle === 'cinema-ticket'): ?>
    <div class="vip-cinema-reel" aria-hidden="true">
        <span class="vip-reel-hole h1"></span>
        <span class="vip-reel-hole h2"></span>
        <span class="vip-reel-hole h3"></span>
        <span class="vip-reel-hole h4"></span>
        <strong><span data-mono-groom><?= $e($groomInit) ?></span><em>&amp;</em><span data-mono-bride><?= $e($brideInit) ?></span></strong>
    </div>

<?php elseif ($cardStyle === 'provence-postcard'): ?>
    <div class="vip-provence-top">
        <div class="vip-provence-stamp">
            <span class="vip-stamp-country">VIỆT NAM</span>
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
            <span class="vip-stamp-year"><?= $e($yearNum) ?></span>
        </div>
        <svg class="vip-provence-cancel" viewBox="0 0 110 110" fill="none" stroke="#6d7899" stroke-width="1.3" aria-hidden="true">
            <circle cx="55" cy="55" r="46"/>
            <circle cx="55" cy="55" r="31"/>
            <text x="55" y="21" text-anchor="middle" fill="#6d7899" stroke="none" font-size="8.5" letter-spacing="1.4">BƯU ĐIỆN</text>
            <text x="55" y="54" text-anchor="middle" fill="#6d7899" stroke="none" font-size="10.5" font-weight="600"><?= $e(substr($dotDate, 0, 5)) ?></text>
            <text x="55" y="67" text-anchor="middle" fill="#6d7899" stroke="none" font-size="10.5" font-weight="600"><?= $e($yearNum) ?></text>
            <text x="55" y="96" text-anchor="middle" fill="#6d7899" stroke="none" font-size="8" letter-spacing="1.3">NGÀY VUI</text>
        </svg>
    </div>

<?php elseif ($cardStyle === 'zen-letter'): ?>
    <svg class="vip-zen-sakura" viewBox="0 0 180 120" fill="none" aria-hidden="true">
        <path d="M0 4 C44 26, 86 64, 134 106 M58 40 C86 30, 110 24, 132 22" stroke="#2c2320" stroke-width="2.6" stroke-linecap="round"/>
        <g fill="#f5bcc7">
            <circle cx="28" cy="48" r="8"/><circle cx="72" cy="54" r="7"/><circle cx="116" cy="24" r="9"/>
            <circle cx="96" cy="84" r="6"/>
        </g>
        <g fill="#cf6c80">
            <circle cx="28" cy="48" r="2"/><circle cx="72" cy="54" r="1.8"/><circle cx="116" cy="24" r="2.2"/>
        </g>
    </svg>
    <div class="vip-zen-top">
        <div class="vip-zen-enso">
            <svg class="vip-zen-ring" viewBox="0 0 180 180" fill="none" aria-hidden="true">
                <path d="M138 36 C100 8, 42 16, 24 62 C8 106, 36 154, 84 162 C130 168, 164 128, 160 82" stroke="#282522" stroke-width="11" stroke-linecap="round"/>
            </svg>
            <div class="vip-zen-photo">
                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
            </div>
            <span class="vip-zen-hanko" aria-hidden="true"><i data-mono-groom><?= $e($groomInit) ?></i><i data-mono-bride><?= $e($brideInit) ?></i></span>
        </div>
    </div>

<?php elseif ($cardStyle === 'velvet-rose-box'): ?>
    <svg class="vip-flourish-corner vip-flourish-tl" viewBox="0 0 46 46" fill="none" stroke="#c8a258" stroke-width="1.2" aria-hidden="true">
        <path d="M4 40 C4 16, 16 4, 40 4 M8 28 C10 14, 14 10, 28 8 M4 14 C10 14, 14 10, 14 4"/>
    </svg>
    <svg class="vip-flourish-corner vip-flourish-tr" viewBox="0 0 46 46" fill="none" stroke="#c8a258" stroke-width="1.2" aria-hidden="true">
        <path d="M42 40 C42 16, 30 4, 6 4 M38 28 C36 14, 32 10, 18 8 M42 14 C36 14, 32 10, 32 4"/>
    </svg>
    <div class="vip-velvet-top">
        <div class="vip-velvet-oval">
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
        </div>
        <svg class="vip-rose-bloom is-bl" viewBox="0 0 80 80" fill="none" aria-hidden="true">
            <ellipse cx="22" cy="60" rx="14" ry="7" transform="rotate(-32 22 60)" fill="#4d6b47"/>
            <ellipse cx="56" cy="64" rx="13" ry="6" transform="rotate(24 56 64)" fill="#4d6b47"/>
            <circle cx="40" cy="40" r="24" fill="#9c1932"/>
            <circle cx="40" cy="40" r="18" fill="#b72441"/>
            <path d="M30 40 C30 32, 42 28, 49 34 C54 40, 47 50, 38 49 C31 48, 30 39, 37 36 C42 34, 45 40, 40 43" stroke="#6b0d1f" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <svg class="vip-rose-bloom is-tr" viewBox="0 0 80 80" fill="none" aria-hidden="true">
            <ellipse cx="60" cy="24" rx="12" ry="6" transform="rotate(-24 60 24)" fill="#4d6b47"/>
            <circle cx="40" cy="40" r="22" fill="#9c1932"/>
            <circle cx="40" cy="40" r="16" fill="#ba2744"/>
            <path d="M31 40 C31 33, 42 30, 48 35 C52 40, 46 48, 39 48 C33 47, 32 39, 38 37" stroke="#6b0d1f" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </div>

<?php elseif ($cardStyle === 'glass-frost'): ?>
    <span class="vip-crystal-pin is-tl" aria-hidden="true"></span>
    <span class="vip-crystal-pin is-tr" aria-hidden="true"></span>
    <div class="vip-crystal-arch">
        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
    </div>

<?php elseif ($cardStyle === 'mediterranean-arch'): ?>
    <svg class="vip-santo-floral" viewBox="0 0 130 120" fill="none" aria-hidden="true">
        <path d="M4 6 C36 22, 68 54, 92 98" stroke="#4f7c54" stroke-width="1.8" stroke-linecap="round"/>
        <g fill="#458255">
            <ellipse cx="48" cy="36" rx="10" ry="4" transform="rotate(24 48 36)"/>
            <ellipse cx="72" cy="64" rx="10" ry="4" transform="rotate(-20 72 64)"/>
        </g>
        <g fill="#d1266c">
            <circle cx="24" cy="18" r="6"/><circle cx="38" cy="28" r="7"/><circle cx="22" cy="36" r="5"/>
            <circle cx="56" cy="48" r="6"/><circle cx="72" cy="62" r="7"/><circle cx="84" cy="84" r="6"/>
        </g>
        <g fill="#f27da9">
            <circle cx="30" cy="46" r="4.5"/><circle cx="46" cy="18" r="4.5"/><circle cx="66" cy="42" r="4.5"/><circle cx="94" cy="96" r="4.5"/>
        </g>
    </svg>
    <div class="vip-santo-window">
        <div class="vip-santo-shutter is-left" aria-hidden="true"><i></i></div>
        <div class="vip-santo-arch-photo">
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
        </div>
        <div class="vip-santo-shutter is-right" aria-hidden="true"><i></i></div>
    </div>

<?php elseif ($cardStyle === 'emerald-box'): ?>
    <svg class="vip-flourish-corner vip-flourish-tl" viewBox="0 0 46 46" fill="none" stroke="#c8a258" stroke-width="1.2" aria-hidden="true">
        <path d="M4 40 C4 16, 16 4, 40 4 M8 28 C10 14, 14 10, 28 8 M4 14 C10 14, 14 10, 14 4"/>
    </svg>
    <svg class="vip-flourish-corner vip-flourish-tr" viewBox="0 0 46 46" fill="none" stroke="#c8a258" stroke-width="1.2" aria-hidden="true">
        <path d="M42 40 C42 16, 30 4, 6 4 M38 28 C36 14, 32 10, 18 8 M42 14 C36 14, 32 10, 32 4"/>
    </svg>
    <div class="vip-emerald-top">
        <svg class="vip-peacock-fan is-left" viewBox="0 0 110 180" fill="none" aria-hidden="true">
            <path d="M104 134 C66 130, 32 114, 8 92 C36 90, 68 100, 104 134 Z" fill="#7fb096"/>
            <ellipse cx="44" cy="108" rx="14" ry="8" transform="rotate(20 44 108)" fill="#d8b664"/>
            <ellipse cx="42" cy="107" rx="8" ry="5" transform="rotate(20 42 107)" fill="#1d657a"/>
            <circle cx="40" cy="107" r="3" fill="#132c42"/>

            <path d="M104 96 C66 78, 36 52, 20 24 C50 34, 78 58, 104 96 Z" fill="#72a68a"/>
            <ellipse cx="52" cy="58" rx="14" ry="8" transform="rotate(42 52 58)" fill="#d8b664"/>
            <ellipse cx="50" cy="56" rx="8" ry="5" transform="rotate(42 50 56)" fill="#1d657a"/>
            <circle cx="49" cy="55" r="3" fill="#132c42"/>
        </svg>
        <div class="vip-emerald-arch">
            <svg class="vip-emerald-outline" viewBox="0 0 220 260" preserveAspectRatio="none" fill="none" aria-hidden="true">
                <path d="M110 10 C74 30, 32 62, 24 108 L10 124 V254 H210 V124 L196 108 C188 62, 146 30, 110 10 Z" stroke="#cfa958" stroke-width="2"/>
                <path d="M110 2 C105 9, 105 17, 110 22 C115 17, 115 9, 110 2 Z" fill="#cfa958"/>
            </svg>
            <div class="vip-emerald-photo">
                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh cặp đôi">
            </div>
        </div>
        <svg class="vip-peacock-fan is-right" viewBox="0 0 110 180" fill="none" aria-hidden="true">
            <path d="M6 134 C44 130, 78 114, 102 92 C74 90, 42 100, 6 134 Z" fill="#7fb096"/>
            <ellipse cx="66" cy="108" rx="14" ry="8" transform="rotate(-20 66 108)" fill="#d8b664"/>
            <ellipse cx="68" cy="107" rx="8" ry="5" transform="rotate(-20 68 107)" fill="#1d657a"/>
            <circle cx="70" cy="107" r="3" fill="#132c42"/>

            <path d="M6 96 C44 78, 74 52, 90 24 C60 34, 32 58, 6 96 Z" fill="#72a68a"/>
            <ellipse cx="58" cy="58" rx="14" ry="8" transform="rotate(-42 58 58)" fill="#d8b664"/>
            <ellipse cx="60" cy="56" rx="8" ry="5" transform="rotate(-42 60 56)" fill="#1d657a"/>
            <circle cx="61" cy="55" r="3" fill="#132c42"/>
        </svg>
    </div>
<?php endif; ?>
