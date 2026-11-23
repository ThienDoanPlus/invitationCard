<?php
/**
 * 10 bố cục Hero chuyên biệt cho Bộ sưu tập Di sản & Phong cảnh Việt Nam (11–20).
 *
 * @var string $heroVariant
 * @var string $heroDisplayUrl
 * @var bool $hasHeroUpload
 * @var array<string, mixed>|null $heroSlot
 * @var array<string, mixed>|null $invite
 * @var array<string, string> $voice
 * @var string $displayGreeting
 * @var string $heroSubtitle
 * @var string $groom
 * @var string $bride
 * @var string $weekdayLabel
 * @var string $slashDate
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

<?php if ($heroVariant === 'lotus'): ?>
    <svg class="lotus-watermark" viewBox="0 0 260 220" fill="currentColor" aria-hidden="true">
        <path d="M130 16 C152 68, 154 134, 130 198 C106 134, 108 68, 130 16 Z" opacity="0.45"/>
        <path d="M130 198 C94 148, 72 96, 66 44 C104 80, 122 134, 130 198 Z" opacity="0.34"/>
        <path d="M130 198 C166 148, 188 96, 194 44 C156 80, 138 134, 130 198 Z" opacity="0.34"/>
        <path d="M130 198 C76 172, 34 138, 16 98 C64 114, 104 148, 130 198 Z" opacity="0.24"/>
        <path d="M130 198 C184 172, 226 138, 244 98 C196 114, 156 148, 130 198 Z" opacity="0.24"/>
    </svg>
    <div class="container">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-lotus-grid">
            <div class="lotus-visual-col">
                <div class="lotus-stage">
                    <svg class="lotus-pond-svg" viewBox="0 0 540 210" fill="none" aria-hidden="true">
                        <ellipse cx="270" cy="116" rx="210" ry="62" stroke="#d5c6c9" stroke-width="1"/>
                        <ellipse cx="270" cy="116" rx="146" ry="42" stroke="#cbb8bc" stroke-width="1"/>
                        <ellipse cx="270" cy="116" rx="88" ry="24" stroke="#c3acb2" stroke-width="1"/>
                        <path d="M26 122 C28 96, 70 86, 102 104 C124 116, 118 144, 84 146 C50 148, 24 138, 26 122 Z" fill="#7aa692"/>
                        <path d="M74 114 L54 96" stroke="#fdf4f4" stroke-width="2.5"/>
                        <ellipse cx="140" cy="126" rx="8" ry="20" transform="rotate(-22 140 126)" fill="#9ac1ae"/>
                        <path d="M402 132 C424 102, 474 82, 502 96 C518 106, 496 138, 456 150 C424 158, 392 148, 402 132 Z" fill="#82ad99"/>
                        <path d="M454 118 L434 100" stroke="#fdf4f4" stroke-width="2.5"/>
                        <path d="M412 104 C414 68, 412 36, 412 12" stroke="#6f9c86" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M412 18 C402 4, 404 -10, 412 -18 C420 -10, 422 4, 412 18 Z" fill="#e689a6"/>
                        <path d="M412 20 C404 18, 400 10, 402 2 C407 8, 410 14, 412 20 Z" fill="#709e88"/>
                        <path d="M412 20 C420 18, 424 10, 422 2 C417 8, 414 14, 412 20 Z" fill="#709e88"/>
                    </svg>

                    <div class="lotus-petal-cradle">
                        <svg class="lotus-cradle-petals" viewBox="0 0 380 260" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="icLotusLeft" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#dd6f92"/>
                                    <stop offset="100%" stop-color="#f6c7d6"/>
                                </linearGradient>
                                <linearGradient id="icLotusRight" x1="1" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#dd6f92"/>
                                    <stop offset="100%" stop-color="#f6c7d6"/>
                                </linearGradient>
                            </defs>
                            <path d="M184 242 C96 238, 22 178, 12 76 C58 76, 108 118, 152 192 C164 214, 174 232, 184 242 Z" fill="url(#icLotusLeft)"/>
                            <path d="M196 242 C284 238, 358 178, 368 76 C322 76, 272 118, 228 192 C216 214, 206 232, 196 242 Z" fill="url(#icLotusRight)"/>
                            <circle cx="190" cy="232" r="5" fill="#e8b84b"/>
                            <circle cx="180" cy="236" r="3.6" fill="#f0c869"/>
                            <circle cx="200" cy="236" r="3.6" fill="#f0c869"/>
                        </svg>
                        <div class="lotus-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 24" width="150" height="20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                    <path d="M12 14 H66 M114 14 H168" opacity="0.5"/>
                    <path d="M90 4 C94 10, 94 16, 90 20 C86 16, 86 10, 90 4 Z" fill="currentColor" stroke="none"/>
                    <path d="M90 20 C82 16, 78 10, 80 6 C86 10, 88 15, 90 20 Z" fill="currentColor" opacity="0.75" stroke="none"/>
                    <path d="M90 20 C98 16, 102 10, 100 6 C94 10, 92 15, 90 20 Z" fill="currentColor" opacity="0.75" stroke="none"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'spring-scroll'): ?>
    <svg class="spring-branch-peach" viewBox="0 0 560 220" fill="none" aria-hidden="true">
        <path d="M-10 42 C96 42, 180 96, 304 118 C362 128, 412 114, 466 96" stroke="#2f2120" stroke-width="5" stroke-linecap="round"/>
        <path d="M134 72 C158 46, 188 26, 224 12 M276 112 C320 144, 358 176, 386 212 M186 88 C164 114, 152 138, 146 168" stroke="#2f2120" stroke-width="3" stroke-linecap="round"/>
        <g fill="#f5a5be">
            <circle cx="110" cy="48" r="14"/><circle cx="182" cy="84" r="16"/><circle cx="242" cy="52" r="12"/>
            <circle cx="326" cy="112" r="15"/><circle cx="382" cy="88" r="13"/><circle cx="94" cy="118" r="10"/>
        </g>
        <g fill="#c9385b">
            <circle cx="110" cy="48" r="3.5"/><circle cx="182" cy="84" r="4"/><circle cx="242" cy="52" r="3"/>
            <circle cx="326" cy="112" r="3.8"/><circle cx="382" cy="88" r="3.2"/><circle cx="94" cy="118" r="2.6"/>
        </g>
    </svg>

    <svg class="spring-branch-apricot" viewBox="0 0 520 200" fill="none" aria-hidden="true">
        <path d="M530 168 C420 164, 326 116, 206 106 C148 100, 92 64, 44 18" stroke="#2f2120" stroke-width="5" stroke-linecap="round"/>
        <path d="M372 140 C340 164, 314 184, 286 196 M258 112 C282 78, 304 52, 324 22" stroke="#2f2120" stroke-width="3" stroke-linecap="round"/>
        <g fill="#f4c438">
            <circle cx="122" cy="128" r="14"/><circle cx="192" cy="108" r="12"/><circle cx="264" cy="150" r="11"/>
            <circle cx="348" cy="126" r="13"/><circle cx="418" cy="166" r="15"/><circle cx="212" cy="58" r="10"/>
        </g>
        <g fill="#b86b18">
            <circle cx="122" cy="128" r="3.2"/><circle cx="192" cy="108" r="3"/><circle cx="264" cy="150" r="2.8"/>
            <circle cx="348" cy="126" r="3.2"/><circle cx="418" cy="166" r="3.6"/><circle cx="212" cy="58" r="2.6"/>
        </g>
    </svg>

    <div class="spring-couplet spring-couplet-left" aria-hidden="true">
        <span>Trăm</span><span>năm</span><span>hạnh</span><span>phúc</span>
    </div>
    <div class="spring-couplet spring-couplet-right" aria-hidden="true">
        <span>Sắt</span><span>son</span><span>một</span><span>lòng</span>
    </div>

    <div class="container spring-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-spring-grid">
            <div class="spring-scroll-col">
                <div class="spring-scroll-frame">
                    <span class="spring-rod spring-rod-top" aria-hidden="true"></span>
                    <div class="spring-scroll-mat">
                        <div class="spring-scroll-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                    <span class="spring-rod spring-rod-bottom" aria-hidden="true"></span>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main spring-date-pill" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 20" width="144" height="16" fill="none" stroke="currentColor" stroke-width="1.1" aria-hidden="true">
                    <path d="M14 10 H72 M108 10 H166" opacity="0.6"/>
                    <circle cx="90" cy="10" r="6" fill="currentColor" stroke="none"/>
                    <circle cx="90" cy="10" r="2.2" fill="#f7d165" stroke="none"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'hoian'): ?>
    <svg class="hoian-lantern-garland" viewBox="0 0 1440 280" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M-20 34 Q720 176 1460 34" stroke="#5c422c" stroke-width="2" opacity="0.8"/>
        <path d="M-20 66 Q380 222 720 180 T1460 66" stroke="#5c422c" stroke-width="1.8" opacity="0.75"/>
        <g>
            <ellipse cx="64" cy="136" rx="34" ry="48" fill="#c93c32"/>
            <ellipse cx="64" cy="136" rx="18" ry="48" stroke="#f3be65" stroke-width="1" opacity="0.65"/>
            <rect x="52" y="84" width="24" height="6" fill="#462819"/><rect x="54" y="182" width="20" height="5" fill="#462819"/>
            <path d="M60 187 V212 M64 187 V218 M68 187 V212" stroke="#f3be65" stroke-width="1.5"/>

            <ellipse cx="212" cy="96" rx="18" ry="26" fill="#3a9b96"/>
            <ellipse cx="274" cy="196" rx="26" ry="38" fill="#df7a3b"/>
            <ellipse cx="380" cy="144" rx="20" ry="29" fill="#d16c84"/>
            <ellipse cx="550" cy="142" rx="22" ry="31" fill="#d4563d"/>
            <ellipse cx="716" cy="158" rx="18" ry="26" fill="#df823c"/>
            <ellipse cx="716" cy="236" rx="30" ry="44" fill="#ebc04d"/>
            <ellipse cx="716" cy="236" rx="14" ry="44" stroke="#a6681e" stroke-width="1" opacity="0.5"/>
            <ellipse cx="888" cy="144" rx="22" ry="31" fill="#8265a8"/>
            <ellipse cx="1054" cy="142" rx="21" ry="30" fill="#d4563d"/>
            <ellipse cx="1224" cy="100" rx="18" ry="27" fill="#df8a3c"/>
            <ellipse cx="1364" cy="136" rx="34" ry="48" fill="#c93c32"/>
            <ellipse cx="1364" cy="136" rx="18" ry="48" stroke="#f3be65" stroke-width="1" opacity="0.65"/>
            <rect x="1352" y="84" width="24" height="6" fill="#462819"/><rect x="1354" y="182" width="20" height="5" fill="#462819"/>
            <path d="M1360 187 V212 M1364 187 V218 M1368 187 V212" stroke="#f3be65" stroke-width="1.5"/>
        </g>
    </svg>

    <div class="container hoian-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-hoian-grid">
            <div class="hoian-photo-col">
                <div class="hoian-wood-frame">
                    <span class="hoian-lintel hoian-lintel-top" aria-hidden="true"></span>
                    <div class="hoian-teal-mat">
                        <div class="hoian-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                    <span class="hoian-lintel hoian-lintel-bottom" aria-hidden="true"></span>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="hoian-plaque-card">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block hoian-date-ruled">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#b83b28" stroke-width="1.2" aria-hidden="true">
                    <path d="M12 6 Q90 22 168 6"/>
                    <circle cx="56" cy="12" r="3" fill="#b83b28"/>
                    <rect x="86" y="10" width="8" height="7" rx="1" fill="#b83b28"/>
                    <circle cx="124" cy="12" r="3" fill="#b83b28"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'ceramic'): ?>
    <svg class="ceramic-vase ceramic-vase-left" viewBox="0 0 90 160" fill="none" stroke="#234785" stroke-width="1.6" aria-hidden="true">
        <path d="M32 10 H58 L54 24 C74 42, 82 78, 74 114 C68 136, 60 148, 56 154 H34 C30 148, 22 136, 16 114 C8 78, 16 42, 36 24 Z" fill="#ffffff"/>
        <path d="M24 38 H66 M26 142 H64" stroke-width="1.2"/>
        <path d="M40 112 C42 90, 48 76, 56 58 M46 86 C36 80, 30 82, 24 88 M50 72 C58 70, 62 76, 66 84" stroke-width="1.4"/>
        <circle cx="56" cy="56" r="3" fill="#234785"/><circle cx="24" cy="88" r="2.5" fill="#234785"/><circle cx="64" cy="88" r="2.2" fill="#234785"/>
    </svg>
    <svg class="ceramic-vase ceramic-vase-right" viewBox="0 0 90 160" fill="none" stroke="#234785" stroke-width="1.6" aria-hidden="true">
        <path d="M32 10 H58 L54 24 C74 42, 82 78, 74 114 C68 136, 60 148, 56 154 H34 C30 148, 22 136, 16 114 C8 78, 16 42, 36 24 Z" fill="#ffffff"/>
        <path d="M24 38 H66 M26 142 H64" stroke-width="1.2"/>
        <path d="M40 112 C42 90, 48 76, 56 58 M46 86 C36 80, 30 82, 24 88" stroke-width="1.4"/>
        <circle cx="56" cy="56" r="3" fill="#234785"/><circle cx="24" cy="88" r="2.5" fill="#234785"/>
    </svg>

    <div class="container ceramic-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-ceramic-grid">
            <div class="ceramic-plate-col">
                <div class="ceramic-plate-frame">
                    <svg class="ceramic-plate-rim" viewBox="0 0 420 420" fill="none" aria-hidden="true">
                        <circle cx="210" cy="210" r="204" fill="#ffffff" stroke="#234785" stroke-width="4"/>
                        <circle cx="210" cy="210" r="194" stroke="#234785" stroke-width="1.4"/>
                        <circle cx="210" cy="210" r="168" stroke="#234785" stroke-width="1.5"/>
                        <circle cx="210" cy="210" r="160" stroke="#234785" stroke-width="2.6"/>
                        <circle cx="210" cy="210" r="181" stroke="#234785" stroke-width="11" stroke-dasharray="6 18 14 18" stroke-linecap="round"/>
                        <circle cx="210" cy="210" r="181" stroke="#ffffff" stroke-width="4" stroke-dasharray="2 22 2 30"/>
                    </svg>
                    <div class="ceramic-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="152" height="18" fill="none" stroke="#234785" stroke-width="1.2" aria-hidden="true">
                    <path d="M12 5 H168 M12 17 H168" opacity="0.65"/>
                    <path d="M16 11 Q24 6 32 11 T48 11 T64 11 T78 11"/>
                    <path d="M102 11 Q110 6 118 11 T134 11 T150 11 T164 11"/>
                    <circle cx="90" cy="11" r="4.5" fill="#c2362a" stroke="none"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>
    <div class="ceramic-wave-strip" aria-hidden="true"></div>

<?php elseif ($heroVariant === 'countryside'): ?>
    <div class="country-sky-art" aria-hidden="true">
        <span class="country-sun"></span>
        <svg class="country-birds" viewBox="0 0 640 80" fill="none" stroke="#5b6d4a" stroke-width="1.6" stroke-linecap="round">
            <path d="M24 46 Q34 38 44 46 Q54 38 64 46"/>
            <path d="M460 28 Q474 18 488 28 Q502 18 516 28"/>
            <path d="M532 16 Q550 4 568 16 Q586 4 604 16"/>
        </svg>
    </div>

    <svg class="country-bamboo country-bamboo-left" viewBox="0 0 190 480" fill="none" aria-hidden="true">
        <g stroke="#4f7c33" stroke-width="7" stroke-linecap="round">
            <line x1="22" y1="480" x2="36" y2="24"/><line x1="68" y1="480" x2="72" y2="8"/><line x1="116" y1="480" x2="108" y2="54"/>
        </g>
        <g fill="#5e903c">
            <path d="M36 96 C64 84, 90 92, 114 108 C86 110, 58 106, 36 96 Z"/>
            <path d="M72 150 C104 134, 134 146, 162 166 C130 166, 98 160, 72 150 Z"/>
            <path d="M108 220 C138 202, 164 214, 184 234 C156 234, 128 228, 108 220 Z"/>
            <path d="M72 288 C102 274, 130 284, 152 302 C122 302, 94 298, 72 288 Z"/>
            <path d="M32 238 C6 226, -8 238, -2 254 C14 252, 24 246, 32 238 Z"/>
        </g>
    </svg>
    <svg class="country-bamboo country-bamboo-right" viewBox="0 0 190 480" fill="none" aria-hidden="true">
        <g stroke="#4f7c33" stroke-width="7" stroke-linecap="round">
            <line x1="168" y1="480" x2="154" y2="24"/><line x1="122" y1="480" x2="118" y2="8"/><line x1="74" y1="480" x2="82" y2="54"/>
        </g>
        <g fill="#5e903c">
            <path d="M154 96 C126 84, 100 92, 76 108 C104 110, 132 106, 154 96 Z"/>
            <path d="M118 150 C86 134, 56 146, 28 166 C60 166, 92 160, 118 150 Z"/>
            <path d="M82 220 C52 202, 26 214, 6 234 C34 234, 62 228, 82 220 Z"/>
            <path d="M118 288 C88 274, 60 284, 38 302 C68 302, 96 298, 118 288 Z"/>
        </g>
    </svg>

    <div class="container country-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-country-grid">
            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#c99a44" stroke-width="1.2" aria-hidden="true">
                    <path d="M12 12 H66 M114 12 H168" opacity="0.65"/>
                    <path d="M74 16 C82 8, 96 6, 108 12" stroke-width="1.6"/>
                    <ellipse cx="86" cy="8" rx="4" ry="2" transform="rotate(-24 86 8)" fill="#c99a44"/>
                    <ellipse cx="95" cy="7" rx="4" ry="2" transform="rotate(-12 95 7)" fill="#c99a44"/>
                    <ellipse cx="103" cy="9" rx="4" ry="2" transform="rotate(14 103 9)" fill="#c99a44"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>

            <div class="country-photo-col">
                <div class="country-rattan-frame">
                    <div class="country-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>
        </div>
    </div>

    <svg class="country-hills" viewBox="0 0 1440 200" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M0 44 Q360 -6 720 44 T1440 34 V200 H0 Z" fill="#c9cb93"/>
        <path d="M0 86 Q360 44 720 88 T1440 78 V200 H0 Z" fill="#e2b752"/>
        <path d="M0 124 Q360 88 720 128 T1440 116 V200 H0 Z" fill="#82ab4e"/>
        <path d="M0 162 Q360 132 720 166 T1440 156 V200 H0 Z" fill="#5e8b36"/>
    </svg>

<?php elseif ($heroVariant === 'hanoi-window'): ?>
    <svg class="hanoi-bicycle" viewBox="0 0 130 76" fill="none" stroke="#3c372f" stroke-width="1.4" aria-hidden="true">
        <circle cx="28" cy="52" r="18"/><circle cx="102" cy="52" r="18"/>
        <path d="M28 52 L58 52 L82 24 L42 24 Z M58 52 L42 18 H34 M82 24 L86 14 H96 M82 24 L102 52"/>
        <rect x="10" y="24" width="22" height="14" rx="2" fill="#e5d7b8" stroke="#6b5c47"/>
        <circle cx="16" cy="21" r="4" fill="#d97b4a" stroke="none"/><circle cx="24" cy="20" r="4.5" fill="#e6be58" stroke="none"/><circle cx="20" cy="18" r="3" fill="#ffffff" stroke="none"/>
    </svg>

    <div class="container hanoi-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-hanoi-grid">
            <div class="hanoi-window-col">
                <div class="hanoi-window-stage">
                    <svg class="hanoi-milk-flower" viewBox="0 0 360 160" fill="none" aria-hidden="true">
                        <path d="M12 22 C110 26, 200 58, 304 118" stroke="#5c4330" stroke-width="4" stroke-linecap="round"/>
                        <path d="M144 44 C132 74, 130 104, 134 134" stroke="#5c4330" stroke-width="2.5" stroke-linecap="round"/>
                        <g fill="#2e6045">
                            <ellipse cx="64" cy="36" rx="18" ry="6" transform="rotate(-24 64 36)"/>
                            <ellipse cx="88" cy="42" rx="18" ry="6" transform="rotate(34 88 42)"/>
                            <ellipse cx="176" cy="58" rx="18" ry="6" transform="rotate(-18 176 58)"/>
                            <ellipse cx="198" cy="70" rx="18" ry="6" transform="rotate(38 198 70)"/>
                            <ellipse cx="260" cy="96" rx="18" ry="6" transform="rotate(-20 260 96)"/>
                            <ellipse cx="134" cy="116" rx="16" ry="5.5" transform="rotate(24 134 116)"/>
                        </g>
                        <g fill="#fffdf6" stroke="#c8c4a8" stroke-width="0.9">
                            <circle cx="76" cy="26" r="5"/><circle cx="84" cy="20" r="4.5"/><circle cx="68" cy="20" r="4.2"/>
                            <circle cx="172" cy="40" r="5"/><circle cx="182" cy="36" r="4.5"/><circle cx="176" cy="48" r="4.2"/>
                            <circle cx="268" cy="82" r="5"/><circle cx="278" cy="78" r="4.6"/><circle cx="272" cy="90" r="4.2"/>
                            <circle cx="144" cy="134" r="5"/><circle cx="152" cy="128" r="4.5"/><circle cx="136" cy="130" r="4.2"/>
                        </g>
                    </svg>

                    <div class="hanoi-shutter-box">
                        <div class="hanoi-shutter hanoi-shutter-left" aria-hidden="true"></div>
                        <div class="hanoi-window-center">
                            <div class="hanoi-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                            </div>
                        </div>
                        <div class="hanoi-shutter hanoi-shutter-right" aria-hidden="true"></div>
                        <div class="hanoi-balcony-rail" aria-hidden="true"></div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 20" width="144" height="16" fill="none" stroke="#a65b37" stroke-width="1" aria-hidden="true">
                    <path d="M12 10 H74 M106 10 H168" opacity="0.6"/>
                    <circle cx="90" cy="10" r="3" fill="#a65b37"/>
                    <circle cx="84" cy="10" r="1.5" fill="#a65b37"/><circle cx="96" cy="10" r="1.5" fill="#a65b37"/>
                    <circle cx="90" cy="5" r="1.5" fill="#a65b37"/><circle cx="90" cy="15" r="1.5" fill="#a65b37"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'coastal'): ?>
    <div class="coastal-backdrop" aria-hidden="true">
        <svg class="coastal-seagulls" viewBox="0 0 260 70" fill="none" stroke="#364c56" stroke-width="1.5" stroke-linecap="round">
            <path d="M18 26 Q28 16 38 26 Q48 16 58 26"/>
            <path d="M174 44 Q182 36 190 44 Q198 36 206 44"/>
        </svg>
        <div class="coastal-sea-band">
            <svg class="coastal-waves-svg" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="none">
                <rect width="1440" height="240" fill="url(#icSeaGrad)"/>
                <defs>
                    <linearGradient id="icSeaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#22979d"/>
                        <stop offset="68%" stop-color="#6ac4be"/>
                        <stop offset="100%" stop-color="#f4f8f5"/>
                    </linearGradient>
                </defs>
                <path d="M0 32 Q60 18 120 32 T240 32 T360 32 T480 32 T600 32 T720 32 T840 32 T960 32 T1080 32 T1200 32 T1320 32 T1440 32 V48 H0 Z" fill="#ffffff" opacity="0.28"/>
                <path d="M0 84 Q75 68 150 84 T300 84 T450 84 T600 84 T750 84 T900 84 T1050 84 T1200 84 T1350 84 T1440 84 V102 H0 Z" fill="#ffffff" opacity="0.2"/>
                <path d="M120 56 Q164 80 212 56 Z" fill="#7c5636"/>
                <line x1="176" y1="58" x2="168" y2="38" stroke="#5b3d24" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
        </div>
    </div>

    <div class="container coastal-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-coastal-grid">
            <div class="coastal-sun-col">
                <div class="coastal-sun-ring">
                    <div class="coastal-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="coastal-card">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#186b78" stroke-width="1.4" aria-hidden="true">
                    <path d="M16 11 Q34 3 52 11 T76 11"/>
                    <path d="M104 11 Q122 3 140 11 T164 11"/>
                    <circle cx="90" cy="11" r="4" fill="#186b78" stroke="none"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'hue-bridge'): ?>
    <div class="hue-sky-art" aria-hidden="true">
        <span class="hue-moon-glow"></span>
        <svg class="hue-bridge-bg" viewBox="0 0 820 200" fill="none" stroke="#a088b8" stroke-width="1.3" opacity="0.48">
            <line x1="0" y1="112" x2="820" y2="112" stroke-width="2"/>
            <path d="M10 112 Q82 32 154 112 M176 112 Q248 32 320 112 M500 112 Q572 32 644 112 M666 112 Q738 32 810 112" stroke-width="1.6"/>
            <path d="M36 112 L52 74 L68 112 L84 68 L100 112 L116 74 L132 112 M202 112 L218 74 L234 112 L250 68 L266 112 L282 74 L298 112"/>
            <path d="M526 112 L542 74 L558 112 L574 68 L590 112 L606 74 L622 112 M692 112 L708 74 L724 112 L740 68 L756 112 L772 74 L788 112"/>
            <path d="M10 144 Q82 184 154 144 M666 144 Q738 184 810 144" stroke-dasharray="4 4" opacity="0.5"/>
        </svg>
    </div>

    <div class="container hue-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-hue-grid">
            <div class="vn-copy-col">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#9e82b5" stroke-width="1.2" aria-hidden="true">
                    <path d="M12 15 H56 M124 15 H168" opacity="0.6"/>
                    <path d="M58 15 Q68 4 78 15 M78 15 Q90 3 102 15 M102 15 Q112 4 122 15"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>

            <div class="hue-arch-col">
                <div class="hue-arch-stage">
                    <span class="hue-rain hue-rain-left" aria-hidden="true"></span>
                    <span class="hue-rain hue-rain-right" aria-hidden="true"></span>
                    <div class="hue-arch-frame">
                        <span class="hue-crown-diamond" aria-hidden="true"></span>
                        <div class="hue-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'pure-minimal'): ?>
    <div class="container pure-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-pure-grid">
            <div class="vn-copy-col">
                <div class="pure-top-mark" aria-hidden="true">
                    <i></i>
                    <svg viewBox="0 0 16 14" width="14" height="12" fill="none" stroke="#cfa19b" stroke-width="1.1">
                        <path d="M8 12.6 C8 12.6 1.5 8.4 1.5 4.4 C1.5 2.4 3.1 1.1 5 1.1 C6.3 1.1 7.4 1.8 8 2.9 C8.6 1.8 9.7 1.1 11 1.1 C12.9 1.1 14.5 2.4 14.5 4.4 C14.5 8.4 8 12.6 8 12.6 Z"/>
                    </svg>
                </div>
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main pure-date-pill" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <span class="pure-bottom-rule" aria-hidden="true"></span>
                <?= $renderHeroCta() ?>
            </div>

            <div class="pure-photo-col">
                <div class="pure-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                    <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>
        </div>
    </div>

<?php elseif ($heroVariant === 'folk-woodblock'): ?>
    <svg class="folk-cloud folk-cloud-tl" viewBox="0 0 110 48" fill="none" stroke="#1f1a15" stroke-width="2.4" aria-hidden="true">
        <path d="M16 40 H94 C102 40 106 32 100 26 C96 22 88 22 84 25 C84 13 70 6 58 14 C50 6 34 8 32 22 C20 20 10 28 16 40 Z" fill="#fbf5e4"/>
        <path d="M32 32 C36 26, 44 26, 46 32 M56 28 C60 22, 68 22, 70 28" stroke-width="2"/>
    </svg>
    <svg class="folk-cloud folk-cloud-tr" viewBox="0 0 110 48" fill="none" stroke="#1f1a15" stroke-width="2.4" aria-hidden="true">
        <path d="M16 40 H94 C102 40 106 32 100 26 C96 22 88 22 84 25 C84 13 70 6 58 14 C50 6 34 8 32 22 C20 20 10 28 16 40 Z" fill="#fbf5e4"/>
        <path d="M36 30 C40 24, 48 24, 50 30 M62 32 C66 26, 74 26, 76 32" stroke-width="2"/>
    </svg>
    <svg class="folk-lotus-bl" viewBox="0 0 80 110" fill="none" stroke="#1f1a15" stroke-width="2.2" aria-hidden="true">
        <path d="M40 62 V106"/>
        <path d="M40 82 C20 76, 12 84, 16 92 C24 94, 34 90, 40 82 Z" fill="#528258"/>
        <path d="M40 14 C50 34, 50 52, 40 66 C30 52, 30 34, 40 14 Z" fill="#c74338"/>
        <path d="M40 66 C22 56, 16 40, 20 28 C30 36, 36 50, 40 66 Z" fill="#df6e5d"/>
        <path d="M40 66 C58 56, 64 40, 60 28 C50 36, 44 50, 40 66 Z" fill="#df6e5d"/>
    </svg>
    <svg class="folk-carp" viewBox="0 0 160 88" fill="none" stroke="#1f1a15" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
        <path d="M18 76 Q44 66 70 76 T122 76 T148 76" stroke="#487c4b" stroke-width="2.6"/>
        <path d="M30 84 Q56 76 82 84 T134 84" stroke="#487c4b" stroke-width="2"/>
        <path d="M114 40 C128 24, 144 20, 148 24 C140 34, 138 44, 144 54 C132 54, 122 48, 114 40 Z" fill="#a82c25"/>
        <path d="M24 44 C36 20, 86 16, 118 38 C98 62, 46 66, 24 44 Z" fill="#eab83b"/>
        <circle cx="42" cy="40" r="3" fill="#1f1a15" stroke="none"/>
        <path d="M24 44 C18 42, 14 44, 10 48 M56 32 C60 40, 58 48, 52 54 M70 30 C74 38, 72 48, 66 54 M84 30 C88 38, 86 48, 80 54 M96 32 C100 38, 98 46, 94 52"/>
    </svg>

    <div class="container folk-inner">
        <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
        <div class="vn-split-grid vn-folk-grid">
            <div class="folk-photo-col">
                <div class="folk-sun-stage">
                    <div class="folk-sun-disc" aria-hidden="true"></div>
                    <div class="folk-red-frame">
                        <div class="folk-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                </div>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
            </div>

            <div class="folk-card">
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                <h1 class="hero-names hero-names--stacked">
                    <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                    <span class="name-amp" aria-hidden="true">&amp;</span>
                    <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                </h1>
                <div class="hero-date-block">
                    <span class="hero-date-main folk-date-bar" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="vn-motif-divider" viewBox="0 0 180 22" width="150" height="18" fill="none" stroke="#a62b22" stroke-width="1.6" aria-hidden="true">
                    <path d="M14 11 H70 M110 11 H166"/>
                    <polygon points="90,3 99,11 90,19 81,11" fill="#a62b22"/>
                    <circle cx="76" cy="11" r="2.2" fill="#a62b22"/><circle cx="104" cy="11" r="2.2" fill="#a62b22"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>
        </div>
    </div>
<?php endif; ?>
