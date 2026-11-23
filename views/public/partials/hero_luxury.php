<?php
/**
 * 10 bố cục Hero chuyên biệt cho Bộ sưu tập Cao cấp Bản online (21–30).
 *
 * @var string $heroVariant
 * @var string $heroDisplayUrl
 * @var string $sideLeftUrl
 * @var string $sideRightUrl
 * @var bool $hasHeroUpload
 * @var array<string, mixed>|null $heroSlot
 * @var array<string, mixed>|null $invite
 * @var array<string, string> $voice
 * @var string $displayGreeting
 * @var string $heroSubtitle
 * @var string $groom
 * @var string $bride
 * @var string $groomInit
 * @var string $brideInit
 * @var string $weekdayLabel
 * @var string $slashDate
 * @var string $dotDate
 * @var string $dayNum
 * @var string $monthNum
 * @var string $weddingTime
 * @var string $secondaryDate
 * @var array<string, string> $blockLabels
 * @var callable $renderBlockBar
 * @var callable $renderSlotControls
 * @var callable $renderHeroCta
 * @var callable $editableAttr
 * @var callable $imgStyle
 * @var callable $e
 */
?>

<?php if ($heroVariant === 'gatsby'): ?>
    <div class="gatsby-sunburst" aria-hidden="true"></div>
    <div class="gatsby-side-rails" aria-hidden="true"></div>
    <div class="container gatsby-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

        <div class="gatsby-frame-wrap">
            <div class="gatsby-deco-frame">
                <svg class="gatsby-deco-border" viewBox="0 0 340 420" preserveAspectRatio="none" fill="none" aria-hidden="true">
                    <path d="M84 4 H256 V22 H290 V42 H316 V64 H334 V414 H6 V64 H24 V42 H50 V22 H84 Z" stroke="#d8b666" stroke-width="2"/>
                    <path d="M92 12 H248 V30 H282 V50 H308 V72 H326 V406 H14 V72 H32 V50 H58 V30 H92 Z" stroke="#d8b666" stroke-width="1" opacity="0.72"/>
                </svg>
                <div class="gatsby-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                    <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                </div>
            </div>
            <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
        </div>

        <svg class="gatsby-fan-ornament" viewBox="0 0 96 48" width="76" height="38" fill="none" stroke="#d8b666" stroke-width="1" aria-hidden="true">
            <path d="M8 44 A40 40 0 0 1 88 44 Z"/>
            <path d="M22 44 A26 26 0 0 1 74 44"/>
            <path d="M48 44 L48 4 M48 44 L28 10 M48 44 L68 10 M48 44 L14 24 M48 44 L82 24"/>
        </svg>

        <?php if ($invite !== null): ?>
            <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
        <?php endif; ?>
        <p class="hero-eyebrow gatsby-ruled-kicker">
            <i aria-hidden="true"></i>
            <span<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></span>
            <i aria-hidden="true"></i>
        </p>

        <h1 class="hero-names gatsby-names">
            <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
            <span class="name-amp" aria-hidden="true"><i></i>&amp;<i></i></span>
            <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
        </h1>

        <div class="hero-date-block gatsby-date-box">
            <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
            <?php if ($secondaryDate !== ''): ?>
                <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
            <?php endif; ?>
        </div>
        <?= $renderHeroCta() ?>
    </div>

<?php elseif ($heroVariant === 'imperial'): ?>
    <div class="imperial-clouds" aria-hidden="true">
        <svg class="imp-cloud imp-cloud-tl" viewBox="0 0 120 48" fill="none" stroke="#c89e3c" stroke-width="1.6">
            <path d="M12 40 H108 C114 40 116 32 108 28 C104 20 92 20 88 26 C84 12 64 6 52 16 C40 8 20 14 20 28 C10 28 6 40 12 40 Z" fill="#fef7dc"/>
        </svg>
        <svg class="imp-cloud imp-cloud-bl" viewBox="0 0 110 44" fill="none" stroke="#c89e3c" stroke-width="1.4">
            <path d="M12 36 H98 C104 36 106 28 98 25 C94 18 82 18 78 24 C74 12 58 8 46 16 C36 10 20 14 20 26 C10 26 8 36 12 36 Z" fill="#fef7dc"/>
        </svg>
        <svg class="imp-cloud imp-cloud-br" viewBox="0 0 130 48" fill="none" stroke="#c89e3c" stroke-width="1.5">
            <path d="M14 40 H116 C122 40 124 32 116 28 C110 18 96 18 92 24 C86 10 66 6 54 16 C42 8 22 14 22 28 C12 28 8 40 14 40 Z" fill="#fef7dc"/>
        </svg>
    </div>

    <div class="container imperial-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="lux-split-grid lux-imperial-grid">
            <div class="imperial-gate-col">
                <div class="imperial-gate-stage">
                    <div class="imperial-sun-halo" aria-hidden="true"></div>
                    <div class="imperial-gate-structure">
                        <svg class="imperial-roof" viewBox="0 0 420 96" fill="none" aria-hidden="true">
                            <path d="M18 76 C58 64, 108 38, 134 20 H286 C312 38, 362 64, 402 76 Z" fill="#d9ad3f" stroke="#1b3d7a" stroke-width="2.5"/>
                            <path d="M4 66 C26 78, 52 72, 76 58 M416 66 C394 78, 368 72, 344 58" stroke="#1b3d7a" stroke-width="2.8" stroke-linecap="round"/>
                            <rect x="132" y="16" width="156" height="14" rx="4" fill="#1b3d7a" stroke="#e4bc55" stroke-width="1.8"/>
                            <circle cx="210" cy="12" r="6" fill="#e4bc55" stroke="#1b3d7a" stroke-width="1.8"/>
                            <rect x="34" y="76" width="352" height="16" fill="#1b3d7a" stroke="#e4bc55" stroke-width="1.8"/>
                        </svg>
                        <div class="imperial-gate-body">
                            <div class="imperial-pillar imperial-pillar-left" aria-hidden="true"><i></i></div>
                            <div class="imperial-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                            </div>
                            <div class="imperial-pillar imperial-pillar-right" aria-hidden="true"><i></i></div>
                        </div>
                        <div class="imperial-gate-base" aria-hidden="true"></div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="imperial-scroll-col">
                <div class="imperial-scroll-card">
                    <div class="imperial-seal-badge" aria-hidden="true">
                        <span><span data-mono-groom><?= $e($groomInit) ?></span> &middot; <span data-mono-bride><?= $e($brideInit) ?></span></span>
                    </div>
                    <span class="imperial-rod imperial-rod-top" aria-hidden="true"></span>
                    <div class="imperial-scroll-paper">
                        <?php if ($invite !== null): ?>
                            <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                        <?php endif; ?>
                        <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                        <h1 class="hero-names hero-names--stacked">
                            <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                            <span class="name-amp-ruled" aria-hidden="true"><i></i><em>&amp;</em><i></i></span>
                            <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                        </h1>
                        <div class="hero-date-block">
                            <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                            <?php if ($secondaryDate !== ''): ?>
                                <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                            <?php endif; ?>
                        </div>
                        <svg class="lux-motif-divider" viewBox="0 0 180 20" width="150" height="16" fill="none" stroke="#c89e3c" stroke-width="1.3" aria-hidden="true">
                            <path d="M12 10 H68 M112 10 H168"/>
                            <polygon points="90,3 97,10 90,17 83,10" fill="#c89e3c"/>
                        </svg>
                        <?= $renderHeroCta() ?>
                    </div>
                    <span class="imperial-rod imperial-rod-bottom" aria-hidden="true"></span>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'pearl'): ?>
    <div class="container pearl-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <?php if ($invite !== null): ?>
            <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
        <?php endif; ?>

        <div class="pearl-triptych">
            <div class="pearl-col-left">
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names pearl-name-side">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                </h1>
                <span class="hero-date-main pearl-date-side" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
            </div>

            <div class="pearl-col-center">
                <div class="pearl-arch-outer">
                    <div class="pearl-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                    </div>
                    <div class="pearl-medallion" aria-hidden="true">
                        <span><span data-mono-groom><?= $e($groomInit) ?></span> &amp; <span data-mono-bride><?= $e($brideInit) ?></span></span>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                <div class="pearl-bead-string" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span>
                    <i class="pearl-bead-main"></i>
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>

            <div class="pearl-col-right">
                <div class="pearl-amp-line" aria-hidden="true"><i></i><em>&amp;</em></div>
                <p class="hero-names pearl-name-side">
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </p>
                <?php if ($secondaryDate !== ''): ?>
                    <span class="hero-date-lunar pearl-lunar-side"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="pearl-cta-wrap">
            <?= $renderHeroCta() ?>
        </div>
    </div>

<?php elseif ($heroVariant === 'cinema'): ?>
    <div class="cinema-viewport">
        <div class="cinema-bg media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
        </div>
        <div class="cinema-scrim" aria-hidden="true"></div>

        <div class="cinema-hud" aria-hidden="true">
            <span class="cinema-bracket cb-tl"></span>
            <span class="cinema-bracket cb-tr"></span>
            <span class="cinema-bracket cb-bl"></span>
            <span class="cinema-bracket cb-br"></span>
            <span class="cinema-rec"><i></i>REC</span>
            <span class="cinema-tc">00:00:05:13</span>
            <span class="cinema-fps">24 FPS &middot; 2.39 : 1</span>
        </div>

        <div class="container cinema-overlay-copy">
            <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
            <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            <?php if ($invite !== null): ?>
                <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
            <?php endif; ?>
            <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
            <h1 class="hero-names cinema-title">
                <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                <span class="name-amp" aria-hidden="true">&amp;</span>
                <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
            </h1>
            <p class="cinema-tagline">một câu chuyện tình</p>
        </div>
    </div>

    <div class="cinema-letterbox-bar">
        <div class="container">
            <div class="hero-date-block">
                <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                <?php if ($secondaryDate !== ''): ?>
                    <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                <?php endif; ?>
            </div>
            <?= $renderHeroCta() ?>
        </div>
    </div>

<?php elseif ($heroVariant === 'provence'): ?>
    <div class="provence-washes" aria-hidden="true">
        <span class="prov-wash prov-wash-lavender"></span>
        <span class="prov-wash prov-wash-butter"></span>
        <svg class="prov-lavender-sprig" viewBox="0 0 80 180" fill="none" stroke="#6f7da2" stroke-width="1.4" stroke-linecap="round">
            <path d="M36 174 C38 122, 46 66, 56 12"/>
            <path d="M40 120 L26 98 M43 96 L58 76"/>
            <g fill="#8c92bd" stroke="none">
                <ellipse cx="56" cy="20" rx="3.5" ry="6"/><ellipse cx="50" cy="34" rx="3.5" ry="6"/><ellipse cx="59" cy="36" rx="3.5" ry="6"/>
                <ellipse cx="47" cy="50" rx="3.5" ry="6"/><ellipse cx="56" cy="52" rx="3.5" ry="6"/><ellipse cx="44" cy="66" rx="3.5" ry="6"/>
            </g>
        </svg>
    </div>

    <div class="container provence-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="lux-split-grid lux-provence-grid">
            <div class="provence-stamps-col">
                <div class="provence-stamp-stage">
                    <figure class="prov-stamp prov-stamp-tl" aria-hidden="true">
                        <img src="<?= $e($sideLeftUrl) ?>" alt="" loading="eager">
                    </figure>

                    <div class="prov-stamp prov-stamp-main">
                        <div class="prov-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>

                    <figure class="prov-stamp prov-stamp-br" aria-hidden="true">
                        <img src="<?= $e($sideRightUrl) ?>" alt="" loading="eager">
                    </figure>

                    <svg class="prov-postmark" viewBox="0 0 210 110" fill="none" stroke="#6d7899" stroke-width="1.3" aria-hidden="true">
                        <circle cx="54" cy="55" r="46"/>
                        <circle cx="54" cy="55" r="32"/>
                        <text x="54" y="60" text-anchor="middle" fill="#6d7899" stroke="none" font-size="13" font-weight="600" font-family="serif"><?= $e($dayNum . '.' . $monthNum) ?></text>
                        <text x="54" y="21" text-anchor="middle" fill="#6d7899" stroke="none" font-size="7.5" letter-spacing="1.4"><?= $e($dotDate) ?></text>
                        <path d="M106 34 Q122 28 138 34 T170 34 T202 34 M106 48 Q122 42 138 48 T170 48 T202 48 M106 62 Q122 56 138 62 T170 62 T202 62"/>
                    </svg>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="lux-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <svg class="lux-motif-divider" viewBox="0 0 180 20" width="150" height="16" fill="none" stroke="#cfa355" stroke-width="1.3" aria-hidden="true">
                    <path d="M16 10 Q54 2 90 10 T164 10"/>
                </svg>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'zen'): ?>
    <div class="container zen-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="lux-split-grid lux-zen-grid">
            <div class="zen-copy-col">
                <div class="zen-copy-main">
                    <div class="zen-enso-wrap" aria-hidden="true">
                        <svg class="zen-enso-svg" viewBox="0 0 180 180" fill="none">
                            <path d="M138 38 C102 10, 44 16, 26 60 C10 102, 34 152, 82 160 C128 166, 162 128, 158 84" stroke="#2c2925" stroke-width="12" stroke-linecap="round" opacity="0.88"/>
                        </svg>
                        <span class="zen-hanko-stamp"><i data-mono-groom><?= $e($groomInit) ?></i><i data-mono-bride><?= $e($brideInit) ?></i></span>
                    </div>

                    <?php if ($invite !== null): ?>
                        <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                    <?php endif; ?>

                    <h1 class="hero-names zen-staggered-names">
                        <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                        <span class="name-amp" aria-hidden="true">&amp;<i></i></span>
                        <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                    </h1>

                    <div class="hero-date-block hero-date-block--left">
                        <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                        <?php if ($secondaryDate !== ''): ?>
                            <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                        <?php endif; ?>
                    </div>
                    <svg class="zen-brush-stroke" viewBox="0 0 160 12" width="128" height="10" fill="none" aria-hidden="true">
                        <path d="M4 7 C42 4, 108 4, 154 7 C110 9, 44 10, 4 7 Z" fill="#2c2925"/>
                    </svg>
                    <?= $renderHeroCta() ?>
                </div>

                <div class="zen-vertical-kicker">
                    <span<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></span>
                    <i aria-hidden="true"></i>
                </div>
            </div>

            <div class="zen-photo-col">
                <div class="zen-photo-stage">
                    <svg class="zen-sakura-branch" viewBox="0 0 280 170" fill="none" aria-hidden="true">
                        <path d="M276 8 C210 34, 154 74, 90 124 M192 54 C160 44, 134 40, 102 44" stroke="#2c2320" stroke-width="3.2" stroke-linecap="round"/>
                        <g fill="#f6c2cc">
                            <circle cx="196" cy="54" r="10"/><circle cx="144" cy="48" r="9"/><circle cx="222" cy="84" r="11"/>
                            <circle cx="172" cy="96" r="8"/><circle cx="136" cy="116" r="10"/><circle cx="246" cy="40" r="8"/>
                        </g>
                        <g fill="#d17083">
                            <circle cx="196" cy="54" r="2.5"/><circle cx="144" cy="48" r="2.2"/><circle cx="222" cy="84" r="2.8"/>
                            <circle cx="136" cy="116" r="2.5"/>
                        </g>
                    </svg>
                    <div class="zen-photo-mat">
                        <div class="zen-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'velvet-rose'): ?>
    <div class="velvet-outer-frame">
        <svg class="velvet-rose-art velvet-rose-bl" viewBox="0 0 220 180" fill="none" aria-hidden="true">
            <path d="M10 172 C68 152, 134 114, 186 48" stroke="#d8b574" stroke-width="1.5"/>
            <path d="M46 154 C28 134, 30 110, 48 104 C56 120, 56 138, 46 154 Z" stroke="#d8b574" stroke-width="1.2"/>
            <path d="M126 106 C144 96, 166 96, 178 108 C162 120, 142 120, 126 106 Z" stroke="#d8b574" stroke-width="1.2"/>
            <circle cx="106" cy="98" r="30" fill="#8e2139" stroke="#e4c280" stroke-width="1.4"/>
            <path d="M92 98 C92 88, 106 82, 116 90 C124 98, 114 112, 102 110 C92 108, 90 96, 100 92 C108 88, 112 96, 106 102" stroke="#e4c280" stroke-width="1.3"/>
        </svg>
        <svg class="velvet-rose-art velvet-rose-br" viewBox="0 0 220 180" fill="none" aria-hidden="true">
            <path d="M210 172 C152 152, 86 114, 34 48" stroke="#d8b574" stroke-width="1.5"/>
            <path d="M174 154 C192 134, 190 110, 172 104 C164 120, 164 138, 174 154 Z" stroke="#d8b574" stroke-width="1.2"/>
            <path d="M94 106 C76 96, 54 96, 42 108 C58 120, 78 120, 94 106 Z" stroke="#d8b574" stroke-width="1.2"/>
            <circle cx="114" cy="98" r="30" fill="#8e2139" stroke="#e4c280" stroke-width="1.4"/>
            <path d="M128 98 C128 88, 114 82, 104 90 C96 98, 106 112, 118 110 C128 108, 130 96, 120 92 C112 88, 108 96, 114 102" stroke="#e4c280" stroke-width="1.3"/>
        </svg>

        <div class="container velvet-inner">
            <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
            <div class="lux-split-grid lux-velvet-grid">
                <div class="velvet-oval-col">
                    <div class="velvet-oval-halo">
                        <div class="velvet-oval-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                    <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                </div>

                <div class="lux-copy-col">
                    <?php if ($invite !== null): ?>
                        <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                    <?php endif; ?>
                    <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                    <h1 class="hero-names hero-names--stacked">
                        <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                        <span class="name-amp-ruled" aria-hidden="true"><i></i><em>&amp;</em><i></i></span>
                        <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                    </h1>
                    <div class="hero-date-block">
                        <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                        <?php if ($secondaryDate !== ''): ?>
                            <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                        <?php endif; ?>
                    </div>
                    <svg class="lux-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#e2c282" stroke-width="1.1" aria-hidden="true">
                        <path d="M12 13 H70 M110 13 H168" opacity="0.6"/>
                        <path d="M90 4 C95 10, 94 16, 90 19 C86 16, 85 10, 90 4 Z" fill="#e2c282" stroke="none"/>
                        <path d="M90 19 C82 15, 78 12, 80 8 M90 19 C98 15, 102 12, 100 8"/>
                    </svg>
                    <?= $renderHeroCta() ?>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'crystal'): ?>
    <div class="crystal-bg media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
    </div>
    <div class="container crystal-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
        <div class="crystal-glass-panel">
            <?php if ($invite !== null): ?>
                <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
            <?php endif; ?>
            <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
            <h1 class="hero-names">
                <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                <span class="name-amp" aria-hidden="true">&amp;</span>
                <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
            </h1>
            <div class="crystal-date-inline">
                <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                <?php if ($secondaryDate !== ''): ?>
                    <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                <?php endif; ?>
            </div>
            <svg class="lux-motif-divider" viewBox="0 0 180 20" width="144" height="16" fill="none" stroke="#6f90ad" stroke-width="1.2" aria-hidden="true">
                <path d="M16 10 H72 M108 10 H164" opacity="0.6"/>
                <polygon points="90,3 97,10 90,17 83,10"/>
            </svg>
            <?= $renderHeroCta() ?>
        </div>
    </div>

<?php elseif ($heroVariant === 'santorini'): ?>
    <div class="santo-backdrop" aria-hidden="true">
        <span class="santo-sun"></span>
        <svg class="santo-dome" viewBox="0 0 180 156" fill="none">
            <path d="M90 12 L80 24 H100 Z" fill="#1e53a4"/>
            <path d="M36 92 C36 48, 60 26, 90 26 C120 26, 144 48, 144 92 Z" fill="#1e53a4"/>
            <rect x="20" y="92" width="140" height="64" fill="#ffffff"/>
            <path d="M40 156 V116 C40 108 54 108 54 116 V156 Z M126 156 V116 C126 108 140 108 140 116 V156 Z" fill="#1e53a4"/>
            <path d="M74 156 V112 C74 100 106 100 106 112 V156 Z" fill="#ebe5d8"/>
        </svg>
        <div class="santo-sea-band">
            <svg viewBox="0 0 1440 160" preserveAspectRatio="none" fill="none">
                <defs>
                    <linearGradient id="icSantoSea" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3693b2"/>
                        <stop offset="68%" stop-color="#5bb2cc"/>
                        <stop offset="100%" stop-color="#f4f9fc"/>
                    </linearGradient>
                </defs>
                <rect width="1440" height="160" fill="url(#icSantoSea)"/>
                <path d="M0 24 Q60 12 120 24 T240 24 T360 24 T480 24 T600 24 T720 24 T840 24 T960 24 T1080 24 T1200 24 T1320 24 T1440 24" stroke="#ffffff" stroke-width="1.3" opacity="0.45"/>
                <path d="M0 56 Q75 44 150 56 T300 56 T450 56 T600 56 T750 56 T900 56 T1050 56 T1200 56 T1350 56 T1440 56" stroke="#ffffff" stroke-width="1.2" opacity="0.35"/>
            </svg>
        </div>
    </div>

    <div class="container santo-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="lux-split-grid lux-santo-grid">
            <div class="santo-arches-col">
                <div class="santo-arches-stage">
                    <figure class="santo-mini-arch" aria-hidden="true">
                        <img src="<?= $e($sideLeftUrl) ?>" alt="" loading="eager">
                    </figure>

                    <div class="santo-main-arch-wrap">
                        <svg class="santo-bougainvillea" viewBox="0 0 180 120" fill="none" aria-hidden="true">
                            <g fill="#458255">
                                <ellipse cx="96" cy="24" rx="22" ry="9" transform="rotate(-24 96 24)"/>
                                <ellipse cx="52" cy="52" rx="20" ry="8" transform="rotate(20 52 52)"/>
                                <ellipse cx="136" cy="52" rx="18" ry="8" transform="rotate(34 136 52)"/>
                            </g>
                            <g fill="#d1266c">
                                <circle cx="42" cy="68" r="10"/><circle cx="66" cy="48" r="12"/><circle cx="88" cy="34" r="11"/>
                                <circle cx="110" cy="48" r="10"/><circle cx="128" cy="68" r="11"/><circle cx="76" cy="78" r="9"/>
                            </g>
                            <g fill="#f17ca8">
                                <circle cx="52" cy="84" r="7"/><circle cx="96" cy="64" r="8"/><circle cx="116" cy="30" r="7"/>
                                <circle cx="144" cy="58" r="6"/>
                            </g>
                        </svg>
                        <div class="santo-main-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="lux-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <svg class="santo-meander" viewBox="0 0 180 18" width="160" height="16" fill="none" stroke="#3a90a8" stroke-width="1.5" aria-hidden="true">
                    <path d="M4 15 H176 M4 3 H176"/>
                    <path d="M8 15 V6 H20 V12 H14 V9 M28 15 V6 H40 V12 H34 V9 M48 15 V6 H60 V12 H54 V9 M68 15 V6 H80 V12 H74 V9 M88 15 V6 H100 V12 H94 V9 M108 15 V6 H120 V12 H114 V9 M128 15 V6 H140 V12 H134 V9 M148 15 V6 H160 V12 H154 V9"/>
                </svg>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'emerald'): ?>
    <div class="container emerald-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

        <div class="emerald-arch-stage">
            <svg class="emerald-plume emerald-plume-left" viewBox="0 0 110 420" fill="none" stroke="#cba95c" stroke-width="1.2" opacity="0.72" aria-hidden="true">
                <path d="M98 412 C32 308, 22 146, 86 10"/>
                <path d="M68 350 L36 336 M52 302 L20 288 M42 254 L12 238 M38 206 L10 188 M42 158 L16 138 M52 110 L28 88 M68 64 L48 40"/>
                <path d="M68 350 L88 334 M52 302 L72 288 M42 254 L62 242 M38 206 L58 196 M42 158 L62 150 M52 110 L74 104"/>
            </svg>

            <div class="emerald-arch-wrap">
                <div class="emerald-ogee-frame">
                    <svg class="emerald-ogee-outline" viewBox="0 0 320 400" preserveAspectRatio="none" fill="none" aria-hidden="true">
                        <path d="M160 12 C110 38, 56 84, 48 150 L24 172 V388 H296 V172 L272 150 C264 84, 210 38, 160 12 Z" stroke="#d8b664" stroke-width="1.8"/>
                        <path d="M160 2 C154 10, 154 20, 160 26 C166 20, 166 10, 160 2 Z" fill="#d8b664"/>
                        <circle cx="160" cy="14" r="2.6" fill="#154032"/>
                    </svg>
                    <div class="emerald-ogee-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <svg class="emerald-plume emerald-plume-right" viewBox="0 0 110 420" fill="none" stroke="#cba95c" stroke-width="1.2" opacity="0.72" aria-hidden="true">
                <path d="M12 412 C78 308, 88 146, 24 10"/>
                <path d="M42 350 L74 336 M58 302 L90 288 M68 254 L98 238 M72 206 L100 188 M68 158 L94 138 M58 110 L82 88 M42 64 L62 40"/>
                <path d="M42 350 L22 334 M58 302 L38 288 M68 254 L48 242 M72 206 L52 196 M68 158 L48 150 M58 110 L36 104"/>
            </svg>
        </div>

        <svg class="emerald-eye-divider" viewBox="0 0 180 34" width="150" height="28" fill="none" stroke="#d8b664" stroke-width="1.2" aria-hidden="true">
            <path d="M12 18 Q44 6 70 18 M168 18 Q136 6 110 18"/>
            <path d="M90 4 C80 14, 80 26, 90 30 C100 26, 100 14, 90 4 Z"/>
            <circle cx="90" cy="18" r="4" fill="#d8b664"/>
            <circle cx="90" cy="18" r="1.6" fill="#154032"/>
        </svg>

        <?php if ($invite !== null): ?>
            <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
        <?php endif; ?>
        <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
        <h1 class="hero-names">
            <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
            <span class="name-amp" aria-hidden="true">&amp;</span>
            <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
        </h1>
        <div class="hero-date-block">
            <span class="hero-date-main" data-wedding-datetime-display data-dt-wrap="tilde"<?= $dtPickAttr ?>>~ <?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?> ~</span>
            <?php if ($secondaryDate !== ''): ?>
                <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
            <?php endif; ?>
        </div>
        <?= $renderHeroCta() ?>
    </div>
<?php endif; ?>
