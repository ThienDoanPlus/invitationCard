<?php
/** @var array<string, string> $settings */
/** @var array<string, mixed> $siteContent */
/** @var array<string, bool> $blocks */
/** @var array<string, string> $blockLabels */
/** @var array<string, mixed>|null $invite */
/** @var array<string, string> $voice */
/** @var string $displayGreeting */
/** @var array<string, mixed>|null $weddingLunar */
/** @var array{primary: string, secondary: string} $culturalDate */
/** @var array<string, string> $supportedLangs */
/** @var array<string, string> $musicPresets */
/** @var string $musicPreset */
/** @var array<int, array<string, mixed>> $events */
/** @var array<int, array<string, mixed>> $stories */
/** @var array<int, array<string, mixed>> $albums */
/** @var array<int, array<string, mixed>> $photos */
/** @var array<int, array<string, mixed>> $guestPhotos */
/** @var array<int, array<string, mixed>> $wishes */
/** @var array<int, array<string, string>> $giftAccounts */
/** @var array<string, array<string, string>> $themes */
/** @var array<string, string> $cardStyles */
/** @var string $theme */
/** @var string $cardStyle */
/** @var string $effect */
/** @var bool $storyEnabled */
/** @var array<string, array<string, mixed>> $slotImages */
/** @var array{total: int, done: int, planned: int, actual: int}|null $checklistSummary */
/** @var array{completed: int, total: int, steps: array<int, array{key: string, label: string, done: bool, target: string}>}|null $onboardingChecklist */
/** @var bool $hasUnpublishedChanges */
/** @var bool $editMode */
/** @var string $baseUrl */
/** @var \InvitationCard\Services\Localization $lang */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;

$sc = $siteContent ?? [];
$groom = (string) ($sc['groom_name'] ?? $settings['groom_name'] ?? 'Nguyễn Thiện Đoan');
$bride = (string) ($sc['bride_name'] ?? $settings['bride_name'] ?? 'Nguyễn Thị Tuyết Anh');
$groomParents = (string) ($sc['groom_parents'] ?? $settings['groom_parents'] ?? '');
$brideParents = (string) ($sc['bride_parents'] ?? $settings['bride_parents'] ?? '');
$groomBio = (string) ($sc['groom_bio'] ?? $settings['groom_bio'] ?? '');
$brideBio = (string) ($sc['bride_bio'] ?? $settings['bride_bio'] ?? '');
$heroSubtitle = (string) ($sc['hero_subtitle'] ?? $settings['hero_subtitle'] ?? 'Chúng mình về chung một nhà');
$openingQuote = (string) ($sc['opening_quote'] ?? $settings['opening_quote'] ?? '');
$closingNote = (string) ($sc['closing_note'] ?? $settings['closing_note'] ?? '');
$giftTitle = (string) ($sc['gift_title'] ?? $settings['gift_title'] ?? $lang->t('gift.title'));
$giftNote = (string) ($sc['gift_note'] ?? $settings['gift_note'] ?? '');
$weddingDate = (string) ($sc['wedding_date'] ?? $settings['wedding_date'] ?? '2026-12-20');
$weddingTime = (string) ($sc['wedding_time'] ?? $settings['wedding_time'] ?? '11:00');
$cardColor = (string) ($sc['card_text_color'] ?? '#2A241B');
$cardSize = (int) ($sc['card_font_size'] ?? 18);

$musicPresetsList = $musicPresets ?? [
    'piano-canon' => 'Canon in D (Piano dịu nhẹ)',
    'musicbox-romance' => 'Hộp nhạc lãng mạn (Music Box)',
    'harp-garden' => 'Đàn hạc vườn hoa (Harp)',
    'guitar-sunset' => 'Guitar hoàng hôn (Acoustic)',
    'off' => 'Tắt nhạc nền mặc định',
];
$activeMusicPreset = $musicPreset ?? 'piano-canon';
$customMusicFile = (string) ($settings['music_file'] ?? '');
$customMusicUrl = $customMusicFile !== '' ? '/media/audio/' . rawurlencode($customMusicFile) : '';
$activeMusicTitle = $customMusicFile !== ''
    ? (string) ($settings['music_title'] ?: 'Nhạc nền tùy chỉnh')
    : (string) ($musicPresetsList[$activeMusicPreset] ?? 'Canon in D (Piano dịu nhẹ)');

$dateTs = $weddingDate !== '' ? strtotime($weddingDate) : false;
$dayNum = $dateTs ? date('d', $dateTs) : '20';
$monthNum = $dateTs ? date('m', $dateTs) : '12';
$yearNum = $dateTs ? date('Y', $dateTs) : '2026';
$weekdaysVi = ['Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy'];
$weekdayLabel = $dateTs ? $weekdaysVi[(int) date('w', $dateTs)] : 'Chủ nhật';

$formattedDate = $culturalDate['primary'] ?? ($weddingDate !== '' ? date('d . m . Y', strtotime($weddingDate)) : '');
$secondaryDate = $culturalDate['secondary'] ?? ($weddingLunar !== null ? 'Nhằm ' . $weddingLunar['formatted'] . ' (Âm lịch)' : '');

$isBlockOn = static fn (string $k): bool => (bool) ($blocks[$k] ?? true);
$editableAttr = static fn (string $field): string => $editMode
    ? ' data-inline-field="' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . '" contenteditable="true" spellcheck="false"'
    : '';
$showCard = ($settings['invite_card_enabled'] ?? '1') === '1' && (!$editMode || $invite !== null);

$effectLabels = [
    'petals' => 'Cánh hoa đào',
    'lotus' => 'Cánh sen hồng',
    'lanterns' => 'Đèn lồng ấm áp',
    'gold' => 'Ánh kim tuyến',
    'snow' => 'Tuyết tinh khôi',
    'stars' => 'Sao đêm lấp lánh',
    'leaves' => 'Lá vàng mùa thu',
    'bubbles' => 'Bọt sóng biển',
    'none' => 'Tắt hiệu ứng',
];

$imgStyle = static function (?array $slot): string {
    $x = (int) ($slot['x'] ?? $slot['pos_x'] ?? 50);
    $y = (int) ($slot['y'] ?? $slot['pos_y'] ?? 50);
    $z = (float) ($slot['zoom'] ?? 1.0);
    return sprintf('object-position: %d%% %d%%; transform: scale(%.2f); transform-origin: %d%% %d%%;', $x, $y, $z, $x, $y);
};

$renderSlotControls = static function (string $slot, bool $hasImage, ?array $meta = null, bool $centered = false) use ($editMode, $e): string {
    if (!$editMode) {
        return '';
    }
    $zoom = (float) ($meta['zoom'] ?? 1.0);
    $posBtn = '<button type="button" class="slot-ctrl-btn" data-slot-reposition="' . $e($slot) . '"' . ($hasImage ? '' : ' hidden') . '>Căn chỉnh</button>';
    $zoomWrap = '<label class="slot-zoom-wrap" data-slot-zoom-wrap="' . $e($slot) . '" hidden>'
        . '<span>Phóng</span>'
        . '<input type="range" min="1" max="3" step="0.05" value="' . sprintf('%.2f', $zoom) . '" data-slot-zoom="' . $e($slot) . '">'
        . '</label>';
    $cls = 'slot-controls' . ($centered ? ' slot-controls--outside' : '');
    return '<div class="' . $cls . '" data-slot-controls="' . $e($slot) . '">'
        . '<button type="button" class="slot-ctrl-btn" data-slot-upload="' . $e($slot) . '">Đổi ảnh</button>'
        . $posBtn
        . $zoomWrap
        . '</div>';
};

$renderBlockBar = static function (string $blockKey, string $label) use ($editMode, $isBlockOn, $e): string {
    if (!$editMode) {
        return '';
    }
    $on = $isBlockOn($blockKey);
    return '<div class="inline-section-bar">'
        . '<label class="inline-toggle-label">'
        . '<input type="checkbox" data-block-toggle="' . $e($blockKey) . '"' . ($on ? ' checked' : '') . '>'
        . '<span>Hiển thị khối: ' . $e($label) . '</span>'
        . '</label>'
        . '<span class="inline-toggle-hint" data-block-hint="' . $e($blockKey) . '">'
        . ($on ? 'Khối đang bật trong bản nháp.' : 'Khối đang tắt — khách mời sẽ không thấy sau khi xuất bản.')
        . '</span>'
        . '</div>';
};

$renderOrnament = static fn (): string => '<svg class="section-ornament" viewBox="0 0 180 22" width="148" height="18" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">'
    . '<path d="M4 11 H66 M114 11 H176" opacity="0.45"/>'
    . '<polygon points="90,3 98,11 90,19 82,11"/>'
    . '<circle cx="90" cy="11" r="2.2" fill="currentColor"/>'
    . '<circle cx="72" cy="11" r="1.6" fill="currentColor" opacity="0.65"/>'
    . '<circle cx="108" cy="11" r="1.6" fill="currentColor" opacity="0.65"/>'
    . '</svg>';

$renderCornerBrackets = static fn (): string => '<span class="corner-bracket cb-tl" aria-hidden="true"></span>'
    . '<span class="corner-bracket cb-tr" aria-hidden="true"></span>'
    . '<span class="corner-bracket cb-bl" aria-hidden="true"></span>'
    . '<span class="corner-bracket cb-br" aria-hidden="true"></span>';

$heroSlot = $slotImages['hero'] ?? null;
$groomSlot = $slotImages['groom'] ?? null;
$brideSlot = $slotImages['bride'] ?? null;
$eventSlot = $slotImages['event'] ?? null;
$quoteSlot = $slotImages['quote'] ?? null;
$shareUrl = $baseUrl . ($invite && !empty($invite['slug']) ? '/' . (string) $invite['slug'] : '/thiep-cuoi');
$uploadQrUrl = $baseUrl . '/gui-anh';
$shareText = 'Trân trọng kính mời đến chung vui trong lễ thành hôn của ' . $groom . ' và ' . $bride . ' (' . $formattedDate . '). Xem thiệp cưới trực tuyến: ' . $shareUrl;
$guestPhotosList = $guestPhotos ?? [];
$primaryEvent = $events[0] ?? null;
?>

<canvas id="ic-fx-canvas" class="fx-canvas" data-effect="<?= $e($effect) ?>" aria-hidden="true"></canvas>

<?php if ($showCard): ?>
    <?php require __DIR__ . '/invite_card.php'; ?>
<?php endif; ?>

<header class="site-header site-header--editorial">
    <div class="container header-editorial-grid">
        <nav class="site-nav site-nav-left" aria-label="Điều hướng trái">
            <?php if ($isBlockOn('couple') || $editMode): ?>
                <a href="#cap-doi"><?= $e($lang->t('nav.couple')) ?></a>
            <?php endif; ?>
            <?php if ($isBlockOn('events') || $editMode): ?>
                <a href="#le-cuoi"><?= $e($lang->t('nav.ceremony')) ?></a>
                <a href="#lich-trinh"><?= $e($lang->t('nav.location')) ?></a>
            <?php endif; ?>
        </nav>

        <a href="#dau-trang" class="monogram-crest" aria-label="<?= $e($lang->t('nav.home')) ?>">
            <span>Đ &amp; A</span>
        </a>

        <div class="header-right-cluster">
            <nav class="site-nav site-nav-right" aria-label="Điều hướng phải">
                <?php if ($isBlockOn('gallery') || $editMode): ?>
                    <a href="#album"><?= $e($lang->t('nav.album')) ?></a>
                <?php endif; ?>
                <?php if (($isBlockOn('guest_photos') && ($settings['guest_upload_enabled'] ?? '1') === '1') || $editMode): ?>
                    <a href="#anh-khach"><?= $e($lang->t('nav.upload')) ?></a>
                <?php endif; ?>
                <?php if (($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1') || $editMode): ?>
                    <a href="#xac-nhan"><?= $e($lang->t('nav.rsvp')) ?></a>
                    <a href="#loi-chuc"><?= $e($lang->t('nav.wishes')) ?></a>
                <?php endif; ?>
                <a href="#am-nhac"><?= $e($lang->t('music.credit')) ?></a>
            </nav>

            <div class="header-actions">
                <select class="lang-select" data-dropdown aria-label="Language" onchange="if(this.value) window.location.search='?lang='+this.value">
                    <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                        <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e(strtoupper($lCode) . ' - ' . $lLabel) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($adminUser)): ?>
                    <a href="/admin" class="nav-admin-link"><?= $e($lang->t('nav.admin')) ?></a>
                <?php endif; ?>
                <button type="button" class="wd-menu-toggle" data-wd-menu-toggle aria-expanded="false" aria-controls="wd-mobile-nav"><?= $e($lang->t('nav.menu')) ?></button>
            </div>
        </div>
    </div>
    <nav class="wd-mobile-nav" id="wd-mobile-nav" hidden aria-label="Mục lục di động">
        <?php if ($isBlockOn('couple') || $editMode): ?><a href="#cap-doi"><?= $e($lang->t('nav.couple')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('story') || $editMode): ?><a href="#cau-chuyen"><?= $e($lang->t('nav.story')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('events') || $editMode): ?><a href="#le-cuoi"><?= $e($lang->t('nav.ceremony')) ?></a><a href="#lich-trinh"><?= $e($lang->t('nav.location')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('gallery') || $editMode): ?><a href="#album"><?= $e($lang->t('nav.album')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('guest_photos') && ($settings['guest_upload_enabled'] ?? '1') === '1') || $editMode): ?><a href="#anh-khach"><?= $e($lang->t('nav.upload')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1') || $editMode): ?><a href="#xac-nhan"><?= $e($lang->t('nav.rsvp')) ?></a><a href="#loi-chuc"><?= $e($lang->t('nav.wishes')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('gift') && $giftAccounts !== []) || $editMode): ?><a href="#mung-cuoi"><?= $e($lang->t('nav.gift')) ?></a><?php endif; ?>
        <a href="#am-nhac"><?= $e($lang->t('music.credit')) ?></a>
    </nav>
</header>

<main id="dau-trang">
    <?php if ($isBlockOn('hero') || $editMode): ?>
    <section class="hero-section hero-section--framed <?= !$isBlockOn('hero') ? 'is-section-hidden-guest' : '' ?>" data-block-section="hero">
        <div class="hero-luxury-frame">
            <?= $renderCornerBrackets() ?>

            <div class="container">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

                <div class="slot-frame-wrap hero-portrait-wrap">
                    <div class="hero-portrait-ring">
                        <div class="hero-portrait-slot media-slot <?= !empty($heroSlot['url']) ? 'has-image' : '' ?>" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <?php if (!empty($heroSlot['url'])): ?>
                                <img src="<?= $e($heroSlot['url']) ?>"
                                     alt="Ảnh bìa lễ cưới"
                                     style="<?= $imgStyle($heroSlot) ?>"
                                     data-slot-img="hero">
                            <?php else: ?>
                                <div class="hero-portrait-placeholder" data-slot-placeholder="hero">
                                    <span class="hero-monogram-big">Đ &amp; A</span>
                                    <?php if ($editMode): ?>
                                        <span class="slot-hint">Bấm "Đổi ảnh" bên dưới</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?= $renderSlotControls('hero', !empty($heroSlot['url']), $heroSlot, true) ?>
                </div>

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
                    <span class="hero-date-main"><?= $e($weekdayLabel) ?>, <?= $e($formattedDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>

                <?= $renderOrnament() ?>

                <div class="hero-cta-row">
                    <?php if ($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1'): ?>
                        <a href="#xac-nhan" class="btn btn-primary"><?= $e($lang->t('hero.rsvp_cta')) ?></a>
                    <?php endif; ?>
                    <?php if ($isBlockOn('gift') && $giftAccounts !== []): ?>
                        <a href="#mung-cuoi" class="btn btn-outline"><?= $e($lang->t('hero.gift_cta')) ?></a>
                    <?php endif; ?>
                    <?php if ($showCard): ?>
                        <button type="button" class="btn btn-ghost" data-reopen-card><?= $e($lang->t('hero.open_card')) ?></button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($isBlockOn('couple') || $editMode): ?>
    <section id="cap-doi" class="section couple-section reveal <?= !$isBlockOn('couple') ? 'is-section-hidden-guest' : '' ?>" data-block-section="couple">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('couple.kicker')) ?></p>
                <h2><?= $e($lang->t('couple.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('couple', $blockLabels['couple'] ?? 'Cô dâu, Chú rể & Gia đình') ?>

            <div class="couple-split-layout">
                <article class="person-card person-card--editorial">
                    <div class="ribbon-badge"><span><?= $e($lang->t('couple.groom_side')) ?></span></div>
                    <div class="slot-frame-wrap person-photo-wrap">
                        <div class="person-photo-slot media-slot <?= !empty($groomSlot['url']) ? 'has-image' : '' ?>" data-slot-box="groom" data-zoom="<?= sprintf('%.2f', (float) ($groomSlot['zoom'] ?? 1.0)) ?>">
                            <?php if (!empty($groomSlot['url'])): ?>
                                <img src="<?= $e($groomSlot['url']) ?>"
                                     alt="Ảnh chú rể"
                                     style="<?= $imgStyle($groomSlot) ?>"
                                     data-slot-img="groom">
                            <?php else: ?>
                                <div class="person-monogram" data-slot-placeholder="groom" aria-hidden="true">Đ</div>
                            <?php endif; ?>
                        </div>
                        <?= $renderSlotControls('groom', !empty($groomSlot['url']), $groomSlot, true) ?>
                    </div>
                    <p class="person-role"><?= $e($lang->t('couple.groom_role')) ?></p>
                    <h3 class="person-name"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></h3>
                    <?php if ($groomParents !== '' || $editMode): ?>
                        <p class="person-parents"<?= $editableAttr('groom_parents') ?>><?= $e($groomParents) ?></p>
                    <?php endif; ?>
                    <?php if ($groomBio !== '' || $editMode): ?>
                        <p class="person-bio"<?= $editableAttr('groom_bio') ?>><?= $e($groomBio) ?></p>
                    <?php endif; ?>
                </article>

                <div class="couple-center-divider" aria-hidden="true">
                    <span class="couple-center-line"></span>
                    <span class="couple-center-crest">Đ &amp; A</span>
                    <span class="couple-center-line"></span>
                </div>

                <article class="person-card person-card--editorial">
                    <div class="ribbon-badge"><span><?= $e($lang->t('couple.bride_side')) ?></span></div>
                    <div class="slot-frame-wrap person-photo-wrap">
                        <div class="person-photo-slot media-slot <?= !empty($brideSlot['url']) ? 'has-image' : '' ?>" data-slot-box="bride" data-zoom="<?= sprintf('%.2f', (float) ($brideSlot['zoom'] ?? 1.0)) ?>">
                            <?php if (!empty($brideSlot['url'])): ?>
                                <img src="<?= $e($brideSlot['url']) ?>"
                                     alt="Ảnh cô dâu"
                                     style="<?= $imgStyle($brideSlot) ?>"
                                     data-slot-img="bride">
                            <?php else: ?>
                                <div class="person-monogram" data-slot-placeholder="bride" aria-hidden="true">A</div>
                            <?php endif; ?>
                        </div>
                        <?= $renderSlotControls('bride', !empty($brideSlot['url']), $brideSlot, true) ?>
                    </div>
                    <p class="person-role"><?= $e($lang->t('couple.bride_role')) ?></p>
                    <h3 class="person-name"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></h3>
                    <?php if ($brideParents !== '' || $editMode): ?>
                        <p class="person-parents"<?= $editableAttr('bride_parents') ?>><?= $e($brideParents) ?></p>
                    <?php endif; ?>
                    <?php if ($brideBio !== '' || $editMode): ?>
                        <p class="person-bio"<?= $editableAttr('bride_bio') ?>><?= $e($brideBio) ?></p>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($isBlockOn('story') || $editMode): ?>
    <section id="cau-chuyen" class="section story-section reveal <?= !$isBlockOn('story') ? 'is-section-hidden-guest' : '' ?>" data-block-section="story">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('story.kicker')) ?></p>
                <h2><?= $e($lang->t('story.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('story', $blockLabels['story'] ?? 'Chuyện tình yêu') ?>

            <div class="timeline" id="story-timeline">
                <?php foreach ($stories as $idx => $story): ?>
                    <?php $stSlot = 'story:' . $idx; ?>
                    <article class="timeline-item"
                             data-story-item
                             data-file-key="<?= $e($story['file_key'] ?? '') ?>"
                             data-ext="<?= $e($story['ext'] ?? 'jpg') ?>"
                             data-pos-x="<?= (int) ($story['x'] ?? $story['pos_x'] ?? 50) ?>"
                             data-pos-y="<?= (int) ($story['y'] ?? $story['pos_y'] ?? 50) ?>"
                             data-zoom="<?= sprintf('%.2f', (float) ($story['zoom'] ?? 1.0)) ?>">
                        <div class="timeline-left">
                            <div class="timeline-year" <?= $editMode ? 'contenteditable="true" data-story-field="year"' : '' ?>><?= $e($story['year'] ?? '') ?></div>
                            <?php if (!empty($story['url']) || $editMode): ?>
                                <div class="slot-frame-wrap">
                                    <div class="story-photo-slot media-slot <?= !empty($story['url']) ? 'has-image' : '' ?>" data-slot-box="<?= $e($stSlot) ?>" data-zoom="<?= sprintf('%.2f', (float) ($story['zoom'] ?? 1.0)) ?>">
                                        <?php if (!empty($story['url'])): ?>
                                            <img src="<?= $e($story['url']) ?>"
                                                 alt="Ảnh cột mốc"
                                                 style="<?= $imgStyle($story) ?>"
                                                 data-slot-img="<?= $e($stSlot) ?>">
                                        <?php else: ?>
                                            <div class="story-photo-empty" data-slot-placeholder="<?= $e($stSlot) ?>">Chưa có ảnh</div>
                                        <?php endif; ?>
                                    </div>
                                    <?= $renderSlotControls($stSlot, !empty($story['url']), $story, true) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-body">
                            <h3 <?= $editMode ? 'contenteditable="true" data-story-field="title"' : '' ?>><?= $e($story['title'] ?? '') ?></h3>
                            <p <?= $editMode ? 'contenteditable="true" data-story-field="content"' : '' ?>><?= $e($story['content'] ?? '') ?></p>
                            <?php if ($editMode): ?>
                                <div class="item-inline-actions">
                                    <button type="button" class="btn btn-ghost btn-xs" data-story-move="up">Đưa lên</button>
                                    <button type="button" class="btn btn-ghost btn-xs" data-story-move="down">Đưa xuống</button>
                                    <button type="button" class="btn btn-danger btn-xs" data-story-delete>Xóa cột mốc</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($editMode): ?>
                <div class="inline-add-wrap">
                    <button type="button" class="btn btn-outline btn-sm" id="editor-add-story">+ Thêm cột mốc (tối đa 6)</button>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($isBlockOn('events') || $editMode): ?>
    <section id="le-cuoi" class="section ceremony-section reveal <?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>" data-block-section="events">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('ceremony.kicker')) ?></p>
                <h2><?= $e($lang->t('ceremony.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('events', $blockLabels['events'] ?? 'Lễ cưới & Địa điểm') ?>

            <div class="ceremony-showcase-card">
                <div class="ceremony-arch-col">
                    <div class="slot-frame-wrap" style="width:100%;display:flex;flex-direction:column;align-items:center">
                        <div class="ceremony-arch-window media-slot <?= !empty($eventSlot['url']) ? 'has-image' : '' ?>" data-slot-box="event" data-zoom="<?= sprintf('%.2f', (float) ($eventSlot['zoom'] ?? 1.0)) ?>">
                            <?php if (!empty($eventSlot['url'])): ?>
                                <img src="<?= $e($eventSlot['url']) ?>"
                                     alt="Ảnh lễ thành hôn"
                                     style="<?= $imgStyle($eventSlot) ?>"
                                     data-slot-img="event">
                            <?php else: ?>
                                <div class="ceremony-arch-placeholder" data-slot-placeholder="event">
                                    <span class="arch-crest">Đ &amp; A</span>
                                    <p><?= $editMode ? 'Bấm "Đổi ảnh" bên dưới' : 'Trăm năm hạnh phúc' ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?= $renderSlotControls('event', !empty($eventSlot['url']), $eventSlot, true) ?>
                    </div>
                </div>

                <div class="ceremony-info-col">
                    <?= $renderCornerBrackets() ?>
                    <p class="ceremony-kicker"><?= $e($lang->t('ceremony.announce')) ?></p>
                    <h3 class="ceremony-couple"><?= $e($groom) ?> <span>&amp;</span> <?= $e($bride) ?></h3>
                    <p class="ceremony-sub"><?= $e($lang->t('ceremony.countdown_sub')) ?></p>
                    <p class="ceremony-weekday"><?= $e($weekdayLabel) ?> &middot; <?= $e($weddingTime) ?></p>

                    <div class="date-editorial-lockup" aria-label="<?= $e($formattedDate) ?>">
                        <span class="date-col-side"><?= $e($lang->t('ceremony.month_prefix')) ?> <?= $e($monthNum) ?></span>
                        <i aria-hidden="true"></i>
                        <strong class="date-col-day"><?= $e($dayNum) ?></strong>
                        <i aria-hidden="true"></i>
                        <span class="date-col-side"><?= $e($yearNum) ?></span>
                    </div>

                    <?php if ($secondaryDate !== ''): ?>
                        <p class="ceremony-lunar"><?= $e($secondaryDate) ?></p>
                    <?php endif; ?>

                    <div class="countdown-envelopes" data-countdown="<?= $e($weddingDate . 'T' . $weddingTime . ':00+07:00') ?>" aria-label="Đếm ngược ngày cưới">
                        <div class="cd-env-tile"><strong data-cd="days">00</strong><span><?= $e($lang->t('ceremony.days')) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="hours">00</strong><span><?= $e($lang->t('ceremony.hours')) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="minutes">00</strong><span><?= $e($lang->t('ceremony.minutes')) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="seconds">00</strong><span><?= $e($lang->t('ceremony.seconds')) ?></span></div>
                    </div>

                    <div class="ceremony-actions">
                        <?php if ($primaryEvent !== null): ?>
                            <a href="/calendar/<?= $e(rawurlencode((string) ($primaryEvent['id'] ?? 'su-kien-1'))) ?>" class="btn btn-primary btn-sm">
                                <?= $e($lang->t('ceremony.add_calendar')) ?>
                            </a>
                        <?php endif; ?>
                        <a href="#lich-trinh" class="btn btn-outline btn-sm"><?= $e($lang->t('ceremony.view_location')) ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="lich-trinh" class="section events-section reveal <?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>" data-block-section="events">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('venue.kicker')) ?></p>
                <h2><?= $e($lang->t('venue.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>

            <div class="events-grid" id="events-grid">
                <?php foreach ($events as $ev): ?>
                    <?php
                    $addrQuery = trim((string) ($ev['venue'] ?? '') . ', ' . (string) ($ev['address'] ?? ''), ', ');
                    $embedQuery = !empty($ev['coords']) ? (string) $ev['coords'] : $addrQuery;
                    $fallbackMap = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($embedQuery);
                    $mapLink = !empty($ev['map_url']) ? (string) $ev['map_url'] : $fallbackMap;
                    ?>
                    <article class="venue-bundle"
                             data-event-item
                             data-ev-date="<?= $e($ev['date'] ?? '') ?>"
                             data-ev-time="<?= $e($ev['time'] ?? '') ?>"
                             data-ev-end="<?= $e($ev['end_time'] ?? '') ?>"
                             data-ev-map="<?= $e($ev['map_url'] ?? '') ?>">
                        <div class="venue-card-top">
                            <div class="venue-card-inner">
                                <p class="event-time">
                                    <span <?= $editMode ? 'contenteditable="true" data-ev-field="time"' : '' ?>><?= $e($ev['time'] ?? '') ?></span>
                                    <?php if (!empty($ev['date'])): ?>
                                        &middot; <span <?= $editMode ? 'contenteditable="true" data-ev-field="date"' : '' ?>><?= $e($ev['date']) ?></span>
                                    <?php endif; ?>
                                </p>
                                <h3 <?= $editMode ? 'contenteditable="true" data-ev-field="title"' : '' ?>><?= $e($ev['title'] ?? '') ?></h3>
                                <?php if (!empty($ev['lunar']['formatted'])): ?>
                                    <p class="event-lunar"><?= $e($lang->t('venue.lunar_prefix')) ?>: <?= $e($ev['lunar']['formatted']) ?></p>
                                <?php endif; ?>
                                <p class="event-venue" <?= $editMode ? 'contenteditable="true" data-ev-field="venue"' : '' ?>><?= $e($ev['venue'] ?? '') ?></p>
                                <p class="event-address" <?= $editMode ? 'contenteditable="true" data-ev-field="address"' : '' ?>><?= $e($ev['address'] ?? '') ?></p>
                                <?php if (!empty($ev['dress_code']) || $editMode): ?>
                                    <p class="event-dress">
                                        <?= $e($lang->t('venue.dress_code')) ?>: <span <?= $editMode ? 'contenteditable="true" data-ev-field="dress_code"' : '' ?>><?= $e($ev['dress_code'] ?? 'Trang phục lịch sự') ?></span>
                                    </p>
                                <?php endif; ?>

                                <div class="event-actions">
                                    <a href="<?= $e($mapLink) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" data-ev-map-link>
                                        <?= $e($lang->t('venue.directions')) ?>
                                    </a>
                                    <a href="/calendar/<?= $e(rawurlencode((string) ($ev['id'] ?? 'su-kien-1'))) ?>" class="btn btn-outline btn-sm">
                                        <?= $e($lang->t('ceremony.add_calendar')) ?>
                                    </a>
                                </div>

                                <?php if ($editMode): ?>
                                    <div class="item-inline-actions">
                                        <button type="button" class="btn btn-outline btn-xs" data-ev-edit-map>Link bản đồ riêng</button>
                                        <button type="button" class="btn btn-danger btn-xs" data-ev-delete>Xóa địa điểm</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($embedQuery !== ''): ?>
                        <div class="venue-map-strip" data-map-box data-map-query="<?= $e($embedQuery) ?>">
                            <button type="button" class="venue-map-btn" data-load-map><?= $e($lang->t('venue.load_map')) ?></button>
                            <p class="venue-map-caption"><?= $e($ev['address'] ?? $ev['venue'] ?? '') ?></p>
                        </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($editMode): ?>
                <div class="inline-add-wrap">
                    <button type="button" class="btn btn-outline btn-sm" id="editor-add-event">+ Thêm địa điểm</button>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <section class="quote-fullbleed reveal <?= !empty($quoteSlot['url']) ? 'has-bg-image' : '' ?>" data-slot-box="quote" data-zoom="<?= sprintf('%.2f', (float) ($quoteSlot['zoom'] ?? 1.0)) ?>">
        <?php if (!empty($quoteSlot['url'])): ?>
            <img class="quote-bg-img"
                 src="<?= $e($quoteSlot['url']) ?>"
                 alt="Ảnh trích dẫn"
                 style="<?= $imgStyle($quoteSlot) ?>"
                 data-slot-img="quote">
        <?php endif; ?>
        <div class="quote-fullbleed-scrim" aria-hidden="true"></div>
        <div class="container quote-fullbleed-inner">
            <span class="quote-rule" aria-hidden="true"></span>
            <blockquote class="quote-fullbleed-text"<?= $editableAttr('opening_quote') ?>>
                <?= $e($openingQuote) ?>
            </blockquote>
            <span class="quote-rule" aria-hidden="true"></span>
        </div>
        <?= $renderSlotControls('quote', !empty($quoteSlot['url']), $quoteSlot, false) ?>
    </section>

    <?php if ($isBlockOn('gallery') || $editMode): ?>
    <section id="album" class="section gallery-section reveal <?= !$isBlockOn('gallery') ? 'is-section-hidden-guest' : '' ?>" data-block-section="gallery">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('gallery.kicker')) ?></p>
                <h2><?= $e($lang->t('gallery.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('gallery', $blockLabels['gallery'] ?? 'Album ảnh cưới') ?>

            <?php if ($albums !== []): ?>
                <div class="album-pills">
                    <?php foreach ($albums as $al): ?>
                        <a href="/album/<?= $e(rawurlencode((string) $al['slug'])) ?>" class="album-pill">
                            <span><?= $e($al['title']) ?></span>
                            <small><?= (int) $al['photo_count'] ?> <?= $e($lang->t('gallery.photos_unit')) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="photo-grid" id="wedding-photo-grid" data-lightbox-gallery>
                <?php foreach ($photos as $photo): ?>
                    <?php
                    $thumbUrl = ImageService::url((string) $photo['file_key'], 't', (string) $photo['ext']);
                    $medUrl = ImageService::url((string) $photo['file_key'], 'm', (string) $photo['ext']);
                    ?>
                    <figure class="photo-item" data-photo-id="<?= (int) $photo['id'] ?>">
                        <a href="<?= $e($medUrl) ?>" data-lightbox-item data-caption="<?= $e($photo['caption'] ?: $photo['guest_name']) ?>">
                            <img src="<?= $e($thumbUrl) ?>" alt="<?= $e($photo['caption'] ?: 'Ảnh cưới') ?>" loading="lazy" decoding="async">
                        </a>
                        <?php if ($editMode): ?>
                            <button type="button" class="photo-delete-btn" data-album-delete="<?= (int) $photo['id'] ?>" title="Xóa ảnh khỏi album">Xóa</button>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            </div>

            <?php if ($photos === [] && !$editMode): ?>
                <div class="empty-gallery-card">
                    <p><?= $e($lang->t('gallery.empty')) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($editMode): ?>
                <div class="inline-add-wrap">
                    <input type="file" id="editor-album-input" class="sr-file-input" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <button type="button" class="btn btn-outline btn-sm" id="editor-album-add">+ Thêm ảnh vào album</button>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($isBlockOn('rsvp_wishes') || $editMode): ?>
    <div data-block-section="rsvp_wishes" class="<?= !$isBlockOn('rsvp_wishes') ? 'is-section-hidden-guest' : '' ?>">
        <?php if ($editMode): ?>
            <div class="container" style="padding-top:24px">
                <?= $renderBlockBar('rsvp_wishes', $blockLabels['rsvp_wishes'] ?? 'Xác nhận tham dự & Sổ lời chúc') ?>
            </div>
        <?php endif; ?>

        <?php if (($settings['rsvp_enabled'] ?? '1') === '1'): ?>
        <section id="xac-nhan" class="section rsvp-section reveal">
            <div class="container container-narrow">
                <div class="section-head">
                    <p class="section-kicker"><?= $e($lang->t('rsvp.kicker')) ?></p>
                    <h2><?= $e($lang->t('rsvp.title')) ?></h2>
                    <p class="section-desc"><?= $e($lang->t('rsvp.desc')) ?></p>
                    <?= $renderOrnament() ?>
                </div>

                <?php if ($invite !== null && in_array($invite['status'] ?? '', ['yes', 'no'], true)): ?>
                    <div class="rsvp-status-banner">
                        <strong>
                            <?= $invite['status'] === 'yes'
                                ? $e($voice['display_name']) . ' — ' . $e($lang->t('rsvp.yes')) . ' (' . max(1, (int) $invite['guests']) . ')'
                                : $e($voice['display_name']) . ' — ' . $e($lang->t('rsvp.no')) ?>
                        </strong>
                    </div>
                <?php endif; ?>

                <form method="post" action="/xac-nhan" class="card-panel framed-panel rsvp-form" data-ajax-form="rsvp">
                    <?= $renderCornerBrackets() ?>
                    <?= $csrf() ?>
                    <input type="hidden" name="invite_id" value="<?= $invite ? (int) $invite['id'] : 0 ?>">
                    <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">

                    <?php if ($invite !== null): ?>
                        <div class="invite-identity-box">
                            <span><?= $e($lang->t('rsvp.dedicated_to')) ?></span>
                            <strong><?= $e($voice['display_name']) ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="form-row-2">
                            <label class="field">
                                <span><?= $e($lang->t('rsvp.full_name')) ?></span>
                                <input type="text" name="name" required maxlength="80" placeholder="<?= $e($lang->t('rsvp.full_name_ph')) ?>">
                            </label>
                            <label class="field">
                                <span><?= $e($lang->t('rsvp.phone')) ?></span>
                                <input type="tel" name="phone" maxlength="24" placeholder="09xx xxx xxx">
                            </label>
                        </div>
                        <label class="field">
                            <span><?= $e($lang->t('rsvp.side')) ?></span>
                            <select name="side">
                                <option value="groom"><?= $e($lang->t('rsvp.side_groom')) ?> (<?= $e($groom) ?>)</option>
                                <option value="bride"><?= $e($lang->t('rsvp.side_bride')) ?> (<?= $e($bride) ?>)</option>
                            </select>
                        </label>
                    <?php endif; ?>

                    <div class="rsvp-choice-group" role="radiogroup" aria-label="<?= $e($lang->t('rsvp.title')) ?>">
                        <label class="choice-pill">
                            <input type="radio" name="status" value="yes" <?= ($invite['status'] ?? 'yes') !== 'no' ? 'checked' : '' ?>>
                            <span><?= $e($lang->t('rsvp.yes')) ?></span>
                        </label>
                        <label class="choice-pill">
                            <input type="radio" name="status" value="no" <?= ($invite['status'] ?? '') === 'no' ? 'checked' : '' ?>>
                            <span><?= $e($lang->t('rsvp.no')) ?></span>
                        </label>
                    </div>

                    <div class="form-row-3" data-rsvp-attend-fields>
                        <label class="field">
                            <span><?= $e($lang->t('rsvp.guests')) ?></span>
                            <select name="guests">
                                <?php
                                $maxAllowed = $invite !== null ? max(1, min(10, (int) ($invite['max_guests'] ?? 4))) : 10;
                                $curGuests = max(1, min($maxAllowed, (int) ($invite['guests'] ?? 1)));
                                ?>
                                <?php for ($g = 1; $g <= $maxAllowed; $g++): ?>
                                    <option value="<?= $g ?>" <?= $curGuests === $g ? 'selected' : '' ?>><?= $g ?> <?= $e($lang->t('rsvp.person_unit')) ?></option>
                                <?php endfor; ?>
                            </select>
                        </label>
                        <label class="field">
                            <span><?= $e($lang->t('rsvp.event_choice')) ?></span>
                            <select name="event_choice">
                                <option value="both" <?= ($invite['event_choice'] ?? 'both') === 'both' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.event_both')) ?></option>
                                <option value="groom" <?= ($invite['event_choice'] ?? '') === 'groom' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.event_groom')) ?></option>
                                <option value="bride" <?= ($invite['event_choice'] ?? '') === 'bride' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.event_bride')) ?></option>
                            </select>
                        </label>
                        <label class="field">
                            <span><?= $e($lang->t('rsvp.dietary')) ?></span>
                            <select name="dietary">
                                <option value="normal" <?= ($invite['dietary'] ?? 'normal') === 'normal' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.diet_normal')) ?></option>
                                <option value="vegetarian" <?= ($invite['dietary'] ?? '') === 'vegetarian' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.diet_veg')) ?></option>
                                <option value="allergy" <?= ($invite['dietary'] ?? '') === 'allergy' ? 'selected' : '' ?>><?= $e($lang->t('rsvp.diet_allergy')) ?></option>
                            </select>
                        </label>
                    </div>

                    <label class="field">
                        <span><?= $e($lang->t('rsvp.note_label')) ?></span>
                        <textarea name="message" rows="3" maxlength="400"><?= $e($invite['rsvp_message'] ?? '') ?></textarea>
                    </label>

                    <button type="submit" class="btn btn-primary btn-block"><?= $e($lang->t('rsvp.submit')) ?></button>
                    <p class="form-feedback" data-form-feedback hidden></p>
                </form>
            </div>
        </section>
        <?php endif; ?>

        <?php if (($settings['wishes_enabled'] ?? '1') === '1'): ?>
        <section id="loi-chuc" class="section wishes-section reveal">
            <div class="container">
                <div class="section-head">
                    <p class="section-kicker"><?= $e($lang->t('wishes.kicker')) ?></p>
                    <h2><?= $e($lang->t('wishes.title')) ?></h2>
                    <?= $renderOrnament() ?>
                </div>

                <div class="wishes-layout">
                    <form method="post" action="/loi-chuc" class="card-panel framed-panel wish-form" data-ajax-form="wish">
                        <?= $renderCornerBrackets() ?>
                        <?= $csrf() ?>
                        <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">
                        <label class="field">
                            <span><?= $e($lang->t('wishes.your_name')) ?></span>
                            <input type="text" name="name" required maxlength="80" value="<?= $invite ? $e($voice['display_name']) : '' ?>" placeholder="<?= $e($lang->t('rsvp.full_name_ph')) ?>">
                        </label>
                        <label class="field">
                            <span><?= $e($lang->t('wishes.relation')) ?></span>
                            <input type="text" name="relation" maxlength="60" placeholder="<?= $e($lang->t('wishes.relation_ph')) ?>">
                        </label>
                        <label class="field">
                            <span><?= $e($lang->t('wishes.message')) ?></span>
                            <textarea name="message" required rows="4" maxlength="600"></textarea>
                        </label>
                        <button type="submit" class="btn btn-primary btn-block"><?= $e($lang->t('wishes.submit')) ?></button>
                        <p class="form-feedback" data-form-feedback hidden></p>
                    </form>

                    <div class="wishes-grid-wrap">
                        <div class="wishes-grid" id="wishes-list">
                            <?php foreach ($wishes as $wIdx => $w): ?>
                                <article class="wish-card wish-card--editorial <?= $wIdx >= 6 ? 'is-wish-collapsed' : '' ?>" <?= $wIdx >= 6 ? 'hidden' : '' ?>>
                                    <p class="wish-body"><?= nl2br($e($w['message'])) ?></p>
                                    <div class="wish-footer-meta">
                                        <strong>&mdash; <?= $e($w['name']) ?></strong>
                                        <?php if (!empty($w['relation'])): ?>
                                            <span class="wish-relation"><?= $e($w['relation']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <time class="wish-time"><?= $e(date('d/m/Y H:i', strtotime((string) $w['created_at']))) ?></time>
                                </article>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($wishes) > 6): ?>
                            <div class="inline-add-wrap">
                                <button type="button" class="btn btn-outline btn-sm" data-wishes-more>
                                    <?= $e($lang->t('wishes.load_more')) ?> (<?= count($wishes) - 6 ?>)
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if (($isBlockOn('guest_photos') && ($settings['guest_upload_enabled'] ?? '1') === '1') || $editMode): ?>
    <section id="anh-khach" class="section guest-photos-section reveal <?= !$isBlockOn('guest_photos') ? 'is-section-hidden-guest' : '' ?>" data-block-section="guest_photos">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('guest_photo.kicker')) ?></p>
                <h2><?= $e($lang->t('guest_photo.title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('guest_photos', $blockLabels['guest_photos'] ?? 'Ảnh kỷ niệm từ khách mời') ?>

            <div class="guest-upload-cta-box card-panel framed-panel">
                <?= $renderCornerBrackets() ?>
                <div class="guest-upload-qr" data-qr-value="<?= $e($uploadQrUrl) ?>"></div>
                <div class="guest-upload-copy">
                    <h3><?= $e($lang->t('guest_photo.heading')) ?></h3>
                    <p><?= $e($lang->t('guest_photo.desc')) ?></p>
                    <div class="row-actions">
                        <a href="/gui-anh" class="btn btn-primary btn-sm"><?= $e($lang->t('guest_photo.upload_now')) ?></a>
                        <a href="/trinh-chieu" target="_blank" class="btn btn-outline btn-sm"><?= $e($lang->t('guest_photo.slideshow')) ?></a>
                    </div>
                </div>
            </div>

            <?php if ($guestPhotosList !== []): ?>
                <div class="photo-grid" style="margin-top:28px" data-lightbox-gallery>
                    <?php foreach ($guestPhotosList as $gp): ?>
                        <?php
                        $gThumb = ImageService::url((string) $gp['file_key'], 't', (string) $gp['ext'], 'guest_photos');
                        $gMed = ImageService::url((string) $gp['file_key'], 'm', (string) $gp['ext'], 'guest_photos');
                        ?>
                        <figure class="photo-item">
                            <a href="<?= $e($gMed) ?>" data-lightbox-item data-caption="<?= $e($gp['guest_name'] . (!empty($gp['caption']) ? ' - ' . $gp['caption'] : '')) ?>">
                                <img src="<?= $e($gThumb) ?>" alt="Ảnh khách mời" loading="lazy" decoding="async">
                            </a>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (($isBlockOn('gift') && $giftAccounts !== []) || $editMode): ?>
    <section id="mung-cuoi" class="section gift-section reveal <?= !$isBlockOn('gift') ? 'is-section-hidden-guest' : '' ?>" data-block-section="gift">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('gift.kicker')) ?></p>
                <h2<?= $editableAttr('gift_title') ?>><?= $e($giftTitle) ?></h2>
                <p class="section-desc"<?= $editableAttr('gift_note') ?>><?= $e($giftNote) ?></p>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('gift', $blockLabels['gift'] ?? 'Hộp mừng cưới VietQR') ?>

            <div class="gift-grid <?= count($giftAccounts) === 1 ? 'is-single' : '' ?>">
                <?php foreach ($giftAccounts as $acc): ?>
                    <article class="gift-card" data-gift-card data-side="<?= $e($acc['side']) ?>" data-base-payload="<?= $e($acc['payload']) ?>">
                        <p class="gift-side-label"><?= $e($acc['label']) ?></p>

                        <div class="gift-qr-stage">
                            <?php if ($acc['qr_image'] !== ''): ?>
                                <img src="<?= $e($acc['qr_image']) ?>" alt="Mã VietQR <?= $e($acc['bank_name']) ?> - <?= $e($acc['holder']) ?>" class="gift-qr-img" data-static-qr>
                            <?php endif; ?>
                            <div class="gift-qr-dynamic" data-dynamic-qr <?= $acc['qr_image'] !== '' ? 'hidden' : '' ?>></div>
                        </div>

                        <div class="gift-meta">
                            <p class="gift-holder"><?= $e($acc['holder']) ?></p>
                            <p class="gift-bank">
                                <?= $e($acc['bank_name']) ?>
                                <?= $acc['branch'] !== '' ? ' - ' . $e($acc['branch']) : '' ?>
                            </p>
                            <p class="gift-account-number"><?= $e($acc['account']) ?></p>
                        </div>

                        <div class="gift-quick-actions">
                            <button type="button" class="btn btn-primary btn-sm" data-copy-text="<?= $e($acc['account']) ?>">
                                <?= $e($lang->t('gift.copy_account')) ?>
                            </button>
                            <?php if ($acc['qr_image'] !== ''): ?>
                                <a href="<?= $e($acc['qr_image']) ?>" download="VietQR-<?= $e($acc['account']) ?>.jpg" class="btn btn-outline btn-sm">
                                    <?= $e($lang->t('gift.download_qr')) ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <details class="gift-customizer">
                            <summary><?= $e($lang->t('gift.customize_qr')) ?></summary>
                            <div class="gift-customizer-body">
                                <div class="amount-chips">
                                    <button type="button" data-amount-chip="500000">500.000 đ</button>
                                    <button type="button" data-amount-chip="1000000">1.000.000 đ</button>
                                    <button type="button" data-amount-chip="2000000">2.000.000 đ</button>
                                    <button type="button" data-amount-chip="0">Tự nhập</button>
                                </div>
                                <div class="form-row-2">
                                    <label class="field">
                                        <span><?= $e($lang->t('gift.amount')) ?></span>
                                        <input type="number" min="0" step="50000" placeholder="0" data-qr-amount>
                                    </label>
                                    <label class="field">
                                        <span><?= $e($lang->t('gift.transfer_note')) ?></span>
                                        <input type="text" maxlength="50" placeholder="Chuc mung hanh phuc Doan Anh" data-qr-note>
                                    </label>
                                </div>
                                <button type="button" class="btn btn-outline btn-sm btn-block" data-generate-qr><?= $e($lang->t('gift.generate_qr')) ?></button>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section id="am-nhac" class="section music-section reveal">
        <div class="container container-narrow">
            <div class="section-head">
                <p class="section-kicker"><?= $e($lang->t('music.section_kicker')) ?></p>
                <h2><?= $e($lang->t('music.section_title')) ?></h2>
                <?= $renderOrnament() ?>
            </div>

            <div class="card-panel framed-panel music-showcase-card" data-music-player data-music-preset="<?= $e($activeMusicPreset) ?>">
                <?= $renderCornerBrackets() ?>
                <div class="music-showcase-top">
                    <div class="music-eq" data-music-eq aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <div class="music-meta">
                        <p class="music-state-tag" data-music-state><?= $e($lang->t('music.paused_state')) ?></p>
                        <h3 class="music-track-name" data-music-track-title><?= $e($activeMusicTitle) ?></h3>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-music-toggle aria-pressed="false">
                        <span data-music-label><?= $e($lang->t('music.play')) ?></span>
                    </button>
                </div>

                <div class="music-controls-row">
                    <label class="field music-track-field">
                        <span><?= $e($lang->t('music.choose_track')) ?></span>
                        <select data-music-track-select data-dropdown>
                            <?php if ($customMusicUrl !== ''): ?>
                                <option value="custom" selected><?= $e($settings['music_title'] ?: 'Nhạc nền đã tải lên') ?></option>
                            <?php endif; ?>
                            <?php foreach ($musicPresetsList as $mKey => $mLabel): ?>
                                <option value="<?= $e($mKey) ?>" <?= ($customMusicUrl === '' && $activeMusicPreset === $mKey) ? 'selected' : '' ?>><?= $e($mLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="field music-vol-field">
                        <span><?= $e($lang->t('music.volume')) ?></span>
                        <input type="range" min="0" max="1" step="0.05" value="0.65" data-music-volume>
                    </label>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer site-footer--editorial <?= $editMode ? 'has-editor-dock' : '' ?>">
    <div class="container">
        <div class="footer-crest" aria-hidden="true"><span>Đ &amp; A</span></div>
        <p class="footer-names"><?= $e($groom) ?> &amp; <?= $e($bride) ?></p>
        <p class="footer-date"><?= $e($formattedDate) ?></p>
        <p class="footer-closing"<?= $editableAttr('closing_note') ?>><?= $e($closingNote) ?></p>
        <p class="footer-music-credit"><?= $e($lang->t('music.credit')) ?>: <?= $e($activeMusicTitle) ?></p>
        <div class="footer-links">
            <a href="/"><?= $e($lang->t('nav.home')) ?></a>
            <?php if (($settings['slideshow_enabled'] ?? '1') === '1'): ?>
                <a href="/trinh-chieu"><?= $e($lang->t('guest_photo.slideshow')) ?></a>
            <?php endif; ?>
            <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                <a href="/gui-anh"><?= $e($lang->t('nav.upload')) ?></a>
            <?php endif; ?>
            <a href="/admin"><?= $e($lang->t('nav.admin')) ?></a>
        </div>
    </div>
</footer>

<?php if ($showCard): ?>
<button type="button" class="reopen-card-fab <?= $editMode ? 'has-editor-dock' : '' ?>" data-reopen-card>
    <?= $e($lang->t('card.reopen_fab')) ?>
</button>
<?php endif; ?>

<audio id="wedding-audio" loop preload="none" <?= $customMusicUrl !== '' ? 'src="' . $e($customMusicUrl) . '" data-custom-src="' . $e($customMusicUrl) . '"' : '' ?>></audio>

<div class="floating-right-stack <?= $editMode ? 'has-editor-dock' : '' ?>">
    <div class="fx-popover-anchor">
        <button type="button" class="fab-pill" data-fx-popover-toggle aria-expanded="false"><?= $e($lang->t('fx.button')) ?></button>
        <div class="fx-popover" data-fx-popover hidden role="menu" aria-label="<?= $e($lang->t('fx.button')) ?>">
            <?php foreach ($effectLabels as $efKey => $efLabel): ?>
                <button type="button" class="fx-chip <?= $effect === $efKey ? 'is-active' : '' ?>" data-fx-chip="<?= $e($efKey) ?>">
                    <?= $e($efLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="button" id="music-toggle" class="music-btn" data-music-toggle aria-pressed="false" title="<?= $e($activeMusicTitle) ?>">
        <span data-music-label><?= $e($lang->t('music.play')) ?></span>
    </button>
</div>

<?php if ($editMode): ?>
<input type="file" id="editor-slot-input" class="sr-file-input" accept="image/jpeg,image/png,image/webp,image/gif">
<input type="file" id="editor-music-input" class="sr-file-input" accept=".mp3,.m4a,.ogg,audio/*">

<?php if (!empty($onboardingChecklist)): ?>
<aside class="onboarding-float" id="onboarding-float" aria-label="Tiến độ khởi tạo trang cưới">
    <button type="button" class="onboarding-float-toggle" id="onboarding-float-toggle">
        Việc cần làm (<?= (int) $onboardingChecklist['completed'] ?>/<?= (int) $onboardingChecklist['total'] ?>)
    </button>
    <div class="onboarding-float-body" id="onboarding-float-body" hidden>
        <ul>
            <?php foreach ($onboardingChecklist['steps'] as $step): ?>
                <li class="<?= $step['done'] ? 'is-done' : '' ?>">
                    <span><?= $step['done'] ? '[Xong]' : '[Chờ]' ?> <?= $e($step['label']) ?></span>
                    <a href="<?= $e($step['target']) ?>">Mở</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <a href="/admin/onboarding" class="btn btn-outline btn-xs btn-block">Mở Wizard khởi tạo nhanh</a>
    </div>
</aside>
<?php endif; ?>

<div class="editor-dock" id="ic-editor-dock" role="region" aria-label="Thanh tùy chỉnh trực tiếp trang cưới">
    <div class="editor-dock-top">
        <div class="dock-status">
            <button type="button" class="dock-collapse-btn" data-dock-collapse aria-expanded="true">Thu gọn</button>
            <button type="button" class="dock-pub-btn <?= empty($hasUnpublishedChanges) ? 'is-live' : 'has-draft' ?>" id="editor-publish-now">
                <?= empty($hasUnpublishedChanges) ? 'Khách đang xem bản này' : 'Xuất bản bản nháp ngay' ?>
            </button>
            <span class="dock-tip" id="editor-draft-status">
                <?= empty($hasUnpublishedChanges) ? 'Chạm vào chữ hoặc nút Đổi ảnh để sửa trực tiếp — tự lưu sau 800ms' : 'Đang có thay đổi chưa xuất bản' ?>
            </span>
        </div>
        <div class="dock-actions">
            <label class="dock-select">
                <span>Hiệu ứng</span>
                <select id="editor-effect-select" data-dropdown>
                    <?php foreach ($effectLabels as $efKey => $efLabel): ?>
                        <option value="<?= $e($efKey) ?>" <?= $effect === $efKey ? 'selected' : '' ?>><?= $e($efLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="dock-select">
                <span>Kiểu thiệp</span>
                <select id="editor-card-select" data-dropdown>
                    <?php foreach ($cardStyles as $cKey => $cLabel): ?>
                        <option value="<?= $e($cKey) ?>" <?= $cardStyle === $cKey ? 'selected' : '' ?>><?= $e($cLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="dock-select">
                <span>Nhạc nền</span>
                <select id="editor-music-select" data-dropdown>
                    <?php foreach ($musicPresetsList as $mKey => $mLabel): ?>
                        <option value="<?= $e($mKey) ?>" <?= $activeMusicPreset === $mKey ? 'selected' : '' ?>><?= $e($mLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="button" class="dock-pill-link" id="editor-music-upload-btn" style="background:transparent;cursor:pointer">Tải MP3</button>
            <label class="dock-select">
                <span>Màu chữ</span>
                <input type="color" id="editor-card-color" value="<?= $e($cardColor) ?>">
            </label>
            <label class="dock-select">
                <span>Cỡ chữ</span>
                <input type="number" id="editor-card-size" min="14" max="32" value="<?= $cardSize ?>" style="width:52px">
            </label>
            <a href="<?= $e($currentPath) ?>?xem=khach" class="dock-pill-link">Xem như khách</a>
            <a href="/admin" class="dock-pill-link">Quản trị</a>
            <button type="button" class="btn btn-primary btn-xs" id="editor-open-share">Gửi cho khách</button>
        </div>
    </div>

    <div class="editor-theme-strip" role="listbox" aria-label="Chọn giao diện trang cưới">
        <?php foreach ($themes as $tKey => $tInfo): ?>
            <button type="button"
                    class="theme-chip theme-chip--circle <?= $theme === $tKey ? 'is-active' : '' ?>"
                    data-theme-pick="<?= $e($tKey) ?>"
                    data-theme-name="<?= $e($tInfo['name']) ?>"
                    data-default-effect="<?= $e($tInfo['default_effect'] ?? 'none') ?>">
                <?php if (!empty($tInfo['badge'])): ?>
                    <span class="theme-badge"><?= $e($tInfo['badge']) ?></span>
                <?php endif; ?>
                <span class="theme-swatch theme-swatch--lg" style="background: <?= $e($tInfo['accent']) ?>"></span>
                <span><?= $e($tInfo['name']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</div>

<div class="share-modal" id="ic-share-modal" hidden role="dialog" aria-modal="true" aria-label="Gửi thiệp cưới cho khách">
    <div class="share-modal-box">
        <div class="share-modal-head">
            <h3>Gửi thiệp cưới cho khách mời</h3>
            <button type="button" class="share-modal-close" data-share-close aria-label="Đóng">&times;</button>
        </div>
        <div class="share-modal-qr" data-qr-value="<?= $e($shareUrl) ?>"></div>
        <label class="field">
            <span>Tin nhắn mời kèm liên kết</span>
            <textarea readonly rows="4" id="share-message-text"><?= $e($shareText) ?></textarea>
        </label>
        <div class="share-modal-actions">
            <button type="button" class="btn btn-primary btn-sm" data-copy-text="<?= $e($shareText) ?>">Sao chép tin nhắn</button>
            <button type="button" class="btn btn-outline btn-sm" data-copy-text="<?= $e($shareUrl) ?>">Sao chép đường dẫn</button>
            <a href="https://zalo.me/" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Mở Zalo</a>
            <a href="/admin/guests" class="btn btn-ghost btn-sm">Tạo thiệp riêng theo tên khách</a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="lightbox" id="ic-lightbox" hidden role="dialog" aria-modal="true" aria-label="Xem ảnh lớn">
    <button type="button" class="lb-close" data-lb-close aria-label="Đóng">&times;</button>
    <button type="button" class="lb-nav lb-prev" data-lb-prev aria-label="Ảnh trước">&lsaquo;</button>
    <figure class="lb-figure">
        <img src="" alt="" id="lb-img">
        <figcaption id="lb-caption"></figcaption>
    </figure>
    <button type="button" class="lb-nav lb-next" data-lb-next aria-label="Ảnh tiếp theo">&rsaquo;</button>
</div>
