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
use InvitationCard\Services\SanitizerService;
use InvitationCard\Services\ThemeIconService;
use InvitationCard\Services\ThemeSectionMotifService;

$sc = $siteContent ?? [];
$groom = (string) ($sc['groom_name'] ?? $settings['groom_name'] ?? 'Nguyễn Tuấn Kiệt');
$bride = (string) ($sc['bride_name'] ?? $settings['bride_name'] ?? 'Nguyễn Thị Thanh Thúy');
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
$customTextColor = trim((string) ($sc['custom_text_color'] ?? ''));
$cardSize = max(14, min(32, (int) ($sc['card_font_size'] ?? 18)));
$userFontScale = round($cardSize / 18, 4);

$ceremonyTitle = trim((string) ($sc['ceremony_title'] ?? '')) ?: $lang->t('ceremony.title');
$ceremonyAnnounce = trim((string) ($sc['ceremony_announce'] ?? '')) ?: $lang->t('ceremony.announce');
$ceremonySub = trim((string) ($sc['ceremony_sub'] ?? '')) ?: $lang->t('ceremony.countdown_sub');
$ceremonyMonthPrefix = trim((string) ($sc['ceremony_month_prefix'] ?? '')) ?: $lang->t('ceremony.month_prefix');
$cdLabelDays = trim((string) ($sc['cd_label_days'] ?? '')) ?: $lang->t('ceremony.days');
$cdLabelHours = trim((string) ($sc['cd_label_hours'] ?? '')) ?: $lang->t('ceremony.hours');
$cdLabelMinutes = trim((string) ($sc['cd_label_minutes'] ?? '')) ?: $lang->t('ceremony.minutes');
$cdLabelSeconds = trim((string) ($sc['cd_label_seconds'] ?? '')) ?: $lang->t('ceremony.seconds');

$musicPresetsList = $musicPresets ?? \InvitationCard\Services\MusicCatalogService::presetLabels();
$localTracksList = $localTracks ?? \InvitationCard\Services\MusicCatalogService::localTracks();
$builtinTracksList = $builtinTracks ?? \InvitationCard\Services\MusicCatalogService::BUILTIN_TRACKS;
$popularTracksList = $popularTracks ?? \InvitationCard\Services\MusicCatalogService::popularTracks();
$uploadedTracksList = $uploadedTracks ?? [];
$activeTrackInfo = $activeTrack ?? [
    'mode' => $localTracksList !== [] ? 'local' : 'builtin',
    'key' => \InvitationCard\Services\MusicCatalogService::normalizeKey((string) ($musicPreset ?? '')),
    'title' => $localTracksList !== [] ? $localTracksList[0]['title'] : 'Canon in D — Pachelbel',
    'url' => $localTracksList !== [] ? $localTracksList[0]['url'] : '',
    'upload_id' => '',
];
$activeMusicPreset = $activeTrackInfo['key'];
$customMusicUrl = $activeTrackInfo['url'];
$activeMusicTitle = $activeTrackInfo['title'];

$dateTs = $weddingDate !== '' ? strtotime($weddingDate) : false;
$dayNum = $dateTs ? date('d', $dateTs) : '20';
$monthNum = $dateTs ? date('m', $dateTs) : '12';
$yearNum = $dateTs ? date('Y', $dateTs) : '2026';
$weekdayLabel = $lang->weekdayName($dateTs ? (int) date('w', $dateTs) : 0);

$formattedDate = $culturalDate['primary'] ?? ($weddingDate !== '' ? date('d . m . Y', strtotime($weddingDate)) : '');
$autoSecondaryDate = $culturalDate['secondary'] ?? ($weddingLunar !== null ? 'Nhằm ' . $weddingLunar['formatted'] . ' (Âm lịch)' : '');
$customLunarText = trim((string) ($sc['wedding_lunar_text'] ?? ''));
$secondaryDate = $customLunarText !== '' ? $customLunarText : $autoSecondaryDate;

$isBlockOn = static fn (string $k): bool => (bool) ($blocks[$k] ?? true);
$activeBlockCount = 0;
foreach ($blockLabels as $bKey => $_bLbl) {
    if ($isBlockOn((string) $bKey)) {
        $activeBlockCount++;
    }
}
$editableAttr = static fn (string $field): string => $editMode
    ? ' data-inline-field="' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . '" contenteditable="true" spellcheck="false"'
    : '';
$dtPickAttr = $editMode
    ? ' data-open-datetime-picker role="button" tabindex="0" title="Bấm để đổi ngày và giờ cưới"'
    : '';
$lunarEditAttr = $editableAttr('wedding_lunar_text') . ' data-wedding-lunar-display';
$showCard = ($settings['invite_card_enabled'] ?? '1') === '1';
$autoOpenCard = (!$editMode || $invite !== null) && ($autoOpenCard ?? true);

$effectLabels = [
    'petals' => $lang->t('fx.effect_petals'),
    'lotus' => $lang->t('fx.effect_lotus'),
    'lanterns' => $lang->t('fx.effect_lanterns'),
    'gold' => $lang->t('fx.effect_gold'),
    'snow' => $lang->t('fx.effect_snow'),
    'stars' => $lang->t('fx.effect_stars'),
    'leaves' => $lang->t('fx.effect_leaves'),
    'bubbles' => $lang->t('fx.effect_bubbles'),
    'none' => $lang->t('fx.effect_none'),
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
    $uploadLabel = $hasImage ? 'Đổi ảnh' : 'Thêm ảnh';
    $posBtn = '<button type="button" class="slot-ctrl-btn" data-slot-reposition="' . $e($slot) . '"' . ($hasImage ? '' : ' hidden') . '>Căn chỉnh</button>';
    $zoomWrap = '<label class="slot-zoom-wrap" data-slot-zoom-wrap="' . $e($slot) . '" hidden>'
        . '<span>Phóng</span>'
        . '<input type="range" min="1" max="3" step="0.05" value="' . sprintf('%.2f', $zoom) . '" data-slot-zoom="' . $e($slot) . '">'
        . '</label>';
    $cls = 'slot-controls' . ($centered ? ' slot-controls--outside' : '');
    return '<div class="' . $cls . '" data-slot-controls="' . $e($slot) . '">'
        . '<button type="button" class="slot-ctrl-btn" data-slot-upload="' . $e($slot) . '">' . $uploadLabel . '</button>'
        . $posBtn
        . $zoomWrap
        . '</div>';
};

// Thanh bật/tắt khối đã được gom gọn vào nút "Khối hiển thị" trên thanh công cụ đáy màn hình
$renderBlockBar = static fn (string $blockKey, string $label): string => '';

$themeFamily = ThemeSectionMotifService::family((string) $theme);
$themeOrnamentSvg = ThemeSectionMotifService::ornament((string) $theme);
$themeCornerSvg = ThemeSectionMotifService::cornerFiligree((string) $theme);
$renderOrnament = static fn (): string => $themeOrnamentSvg;

$renderCornerBrackets = static fn (): string => '<span class="corner-bracket corner-bracket--svg cb-tl" aria-hidden="true">' . $themeCornerSvg . '</span>'
    . '<span class="corner-bracket corner-bracket--svg cb-tr" aria-hidden="true">' . $themeCornerSvg . '</span>'
    . '<span class="corner-bracket corner-bracket--svg cb-bl" aria-hidden="true">' . $themeCornerSvg . '</span>'
    . '<span class="corner-bracket corner-bracket--svg cb-br" aria-hidden="true">' . $themeCornerSvg . '</span>';

$heroSlot = $slotImages['hero'] ?? null;
$heroLeftSlot = $slotImages['hero_left'] ?? null;
$heroRightSlot = $slotImages['hero_right'] ?? null;
$groomSlot = $slotImages['groom'] ?? null;
$brideSlot = $slotImages['bride'] ?? null;
$eventSlot = $slotImages['event'] ?? null;
$quoteSlot = $slotImages['quote'] ?? null;
$tPrefix = (string) ($tenantPrefix ?? '');
$tHome = (string) ($publicHomePath ?? '/thiep-cuoi');
$shareUrl = $baseUrl . ($invite && !empty($invite['slug'])
    ? ($tPrefix !== '' ? $tPrefix . '/' . (string) $invite['slug'] : '/' . (string) $invite['slug'])
    : $tHome);
$uploadQrUrl = $baseUrl . $tPrefix . '/gui-anh';
$shareText = 'Trân trọng kính mời đến chung vui trong lễ thành hôn của ' . $groom . ' và ' . $bride . ' (' . $formattedDate . '). Xem thiệp cưới trực tuyến: ' . $shareUrl;
$guestPhotosList = $guestPhotos ?? [];
$primaryEvent = $events[0] ?? null;

$groomInit = SanitizerService::extractInitial($groom, 'K');
$brideInit = SanitizerService::extractInitial($bride, 'T');

$slashDate = $dayNum . '/' . $monthNum . '/' . $yearNum;
$dotDate = $dayNum . '.' . $monthNum . '.' . $yearNum;
$hasHeroUpload = !empty($heroSlot['url']);
$hasHeroLeftUpload = !empty($heroLeftSlot['url']);
$hasHeroRightUpload = !empty($heroRightSlot['url']);
$hasGroomUpload = !empty($groomSlot['url']);
$hasBrideUpload = !empty($brideSlot['url']);
$hasEventUpload = !empty($eventSlot['url']);
$hasQuoteUpload = !empty($quoteSlot['url']);

$heroDisplayUrl = $hasHeroUpload ? (string) $heroSlot['url'] : '/assets/img/demo-wedding-main.jpg';
$sideLeftUrl = $hasHeroLeftUpload ? (string) $heroLeftSlot['url'] : '/assets/img/demo-wedding-left.jpg';
$sideRightUrl = $hasHeroRightUpload ? (string) $heroRightSlot['url'] : '/assets/img/demo-wedding-right.jpg';
$groomDisplayUrl = $hasGroomUpload ? (string) $groomSlot['url'] : '/assets/img/demo-wedding-left.jpg';
$brideDisplayUrl = $hasBrideUpload ? (string) $brideSlot['url'] : '/assets/img/demo-wedding-right.jpg';
$eventDisplayUrl = $hasEventUpload ? (string) $eventSlot['url'] : '/assets/img/demo-wedding-main.jpg';
$quoteDisplayUrl = $hasQuoteUpload ? (string) $quoteSlot['url'] : '/assets/img/demo-wedding-right.jpg';
$demoAlbumPhotos = [
    ['url' => '/assets/img/demo-wedding-main.jpg', 'caption' => 'Khoảnh khắc tay trong tay tại nhà kính ngập tràn hoa trắng'],
    ['url' => '/assets/img/demo-wedding-left.jpg', 'caption' => 'Nắng sớm dịu dàng giữa khu vườn hoa hồng'],
    ['url' => '/assets/img/demo-wedding-right.jpg', 'caption' => 'Hoàng hôn rực rỡ cùng voan cưới bay trong gió'],
];

$heroVariant = match ($theme) {
    'bac-ha', 'oai-huong', 'hoang-hon' => 'scrapbook',
    'hoai-co' => 'cinematic',
    'hoang-kim' => 'gold-split',
    'song-hy' => 'song-hy',
    'tap-chi' => 'magazine',
    'vuon-hoa' => 'botanical',
    'dem-sao' => 'celestial',
    'dat-nung' => 'boho',
    // 11-20: Di sản & Phong cảnh Việt Nam
    'sen-hong' => 'lotus',
    'mai-dao' => 'spring-scroll',
    'pho-hoi' => 'hoian',
    'men-lam' => 'ceramic',
    'dong-que' => 'countryside',
    'hoa-sua' => 'hanoi-window',
    'bien-xanh' => 'coastal',
    'tim-hue' => 'hue-bridge',
    'tinh-khoi' => 'pure-minimal',
    'dong-ho' => 'folk-woodblock',
    // 21-30: Cao cấp Bản online
    'gatsby' => 'gatsby',
    'cung-dinh' => 'imperial',
    'ngoc-trai' => 'pearl',
    'dien-anh' => 'cinema',
    'provence' => 'provence',
    'thien' => 'zen',
    'hong-nhung' => 'velvet-rose',
    'pha-le' => 'crystal',
    'santorini' => 'santorini',
    'luc-bao' => 'emerald',
    default => 'framed',
};

$heritageVariants = [
    'lotus', 'spring-scroll', 'hoian', 'ceramic', 'countryside',
    'hanoi-window', 'coastal', 'hue-bridge', 'pure-minimal', 'folk-woodblock',
];
$luxuryVariants = [
    'gatsby', 'imperial', 'pearl', 'cinema', 'provence',
    'zen', 'velvet-rose', 'crystal', 'santorini', 'emerald',
];

$renderHeroCta = static function () use ($isBlockOn, $settings, $giftAccounts, $showCard, $lang, $e): string {
    $html = '<div class="hero-cta-row">';
    if ($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1') {
        $html .= '<a href="#xac-nhan" class="btn btn-primary">' . $e($lang->t('hero.rsvp_cta')) . '</a>';
    }
    if ($isBlockOn('gift') && $giftAccounts !== []) {
        $html .= '<a href="#mung-cuoi" class="btn btn-outline">' . $e($lang->t('hero.gift_cta')) . '</a>';
    }
    if ($showCard) {
        $html .= '<button type="button" class="btn btn-ghost" data-reopen-card>' . $e($lang->t('hero.open_card')) . '</button>';
    }
    $html .= '</div>';
    return $html;
};
?>

<canvas id="ic-fx-canvas" class="fx-canvas" data-effect="<?= $e($effect) ?>" aria-hidden="true"></canvas>

<?php if ($showCard): ?>
    <?php require __DIR__ . '/invite_card.php'; ?>
<?php endif; ?>

<header class="site-header site-header--editorial <?= in_array($heroVariant, ['cinematic', 'crystal'], true) ? 'site-header--overlay' : '' ?>">
    <?php if ($editMode): ?>
    <div class="editor-top-draft-bar" id="editor-top-draft-bar" role="status" aria-live="polite" <?= empty($hasUnpublishedChanges) ? 'hidden' : '' ?>>
        <span class="top-draft-dot" aria-hidden="true"></span>
        <span class="top-draft-text" id="editor-draft-status">Đang có thay đổi chưa xuất bản — khách mời chưa thấy bản cập nhật mới nhất</span>
        <button type="button" class="top-draft-publish-btn" data-editor-publish-trigger>Xuất bản ngay</button>
    </div>
    <?php endif; ?>
    <div class="container header-editorial-grid">
        <nav class="site-nav site-nav-left" aria-label="Điều hướng trái">
            <?php if ($isBlockOn('couple') || $editMode): ?>
                <a href="#cap-doi" data-nav-block="couple" class="<?= !$isBlockOn('couple') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.couple')) ?></a>
            <?php endif; ?>
            <?php if ($isBlockOn('events') || $editMode): ?>
                <a href="#le-cuoi" data-nav-block="events" class="<?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.ceremony')) ?></a>
                <a href="#lich-trinh" data-nav-block="events" class="<?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.location')) ?></a>
            <?php endif; ?>
        </nav>

        <a href="#dau-trang" class="monogram-crest" aria-label="<?= $e($lang->t('nav.home')) ?>">
            <span class="monogram-crest-inner">
                <em data-mono-groom><?= $e($groomInit) ?></em>
                <svg class="mono-sep-heart" viewBox="0 0 14 13" width="11" height="10" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M7 11.4 C7 11.4 1.4 7.7 1.4 4.2 C1.4 2.3 2.9 1.1 4.5 1.1 C5.6 1.1 6.5 1.7 7 2.6 C7.5 1.7 8.4 1.1 9.5 1.1 C11.1 1.1 12.6 2.3 12.6 4.2 C12.6 7.7 7 11.4 7 11.4 Z"/></svg>
                <em data-mono-bride><?= $e($brideInit) ?></em>
            </span>
        </a>

        <div class="header-right-cluster">
            <nav class="site-nav site-nav-right" aria-label="Điều hướng phải">
                <?php if ($isBlockOn('gallery') || $editMode): ?>
                    <a href="#album" data-nav-block="gallery" class="<?= !$isBlockOn('gallery') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.album')) ?></a>
                <?php endif; ?>
                <?php if (($isBlockOn('guest_photos') && ($settings['guest_upload_enabled'] ?? '1') === '1') || $editMode): ?>
                    <a href="#anh-khach" data-nav-block="guest_photos" class="<?= !$isBlockOn('guest_photos') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.upload')) ?></a>
                <?php endif; ?>
                <?php if (($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1') || $editMode): ?>
                    <a href="#xac-nhan" data-nav-block="rsvp_wishes" class="<?= !$isBlockOn('rsvp_wishes') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.rsvp')) ?></a>
                    <a href="#loi-chuc" data-nav-block="rsvp_wishes" class="<?= !$isBlockOn('rsvp_wishes') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.wishes')) ?></a>
                <?php endif; ?>
            </nav>

            <div class="header-actions">
                <select class="lang-select" data-dropdown data-lang-select aria-label="Language">
                    <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                        <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e($lLabel) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($isTenantOwner)): ?>
                    <a href="/admin" class="nav-admin-link"><?= $e($lang->t('nav.admin')) ?></a>
                <?php endif; ?>
                <button type="button" class="wd-menu-toggle" data-wd-menu-toggle aria-expanded="false" aria-controls="wd-mobile-nav"><?= $e($lang->t('nav.menu')) ?></button>
            </div>
        </div>
    </div>
    <nav class="wd-mobile-nav" id="wd-mobile-nav" hidden aria-label="Mục lục di động">
        <?php if ($isBlockOn('couple') || $editMode): ?><a href="#cap-doi" data-nav-block="couple" class="<?= !$isBlockOn('couple') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.couple')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('story') || $editMode): ?><a href="#cau-chuyen" data-nav-block="story" class="<?= !$isBlockOn('story') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.story')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('events') || $editMode): ?><a href="#le-cuoi" data-nav-block="events" class="<?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.ceremony')) ?></a><a href="#lich-trinh" data-nav-block="events" class="<?= !$isBlockOn('events') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.location')) ?></a><?php endif; ?>
        <?php if ($isBlockOn('gallery') || $editMode): ?><a href="#album" data-nav-block="gallery" class="<?= !$isBlockOn('gallery') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.album')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('guest_photos') && ($settings['guest_upload_enabled'] ?? '1') === '1') || $editMode): ?><a href="#anh-khach" data-nav-block="guest_photos" class="<?= !$isBlockOn('guest_photos') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.upload')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('rsvp_wishes') && ($settings['rsvp_enabled'] ?? '1') === '1') || $editMode): ?><a href="#xac-nhan" data-nav-block="rsvp_wishes" class="<?= !$isBlockOn('rsvp_wishes') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.rsvp')) ?></a><a href="#loi-chuc" data-nav-block="rsvp_wishes" class="<?= !$isBlockOn('rsvp_wishes') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.wishes')) ?></a><?php endif; ?>
        <?php if (($isBlockOn('gift') && $giftAccounts !== []) || $editMode): ?><a href="#mung-cuoi" data-nav-block="gift" class="<?= !$isBlockOn('gift') ? 'is-section-hidden-guest' : '' ?>"><?= $e($lang->t('nav.gift')) ?></a><?php endif; ?>
    </nav>
</header>

<main id="dau-trang"
      data-theme-family="<?= $e($themeFamily) ?>"
      class="theme-sections--<?= $e($themeFamily) ?> <?= $customTextColor !== '' ? 'has-custom-text-color' : '' ?> <?= $cardSize !== 18 ? 'has-custom-font-size' : '' ?>"
      style="--user-font-scale: <?= $userFontScale ?>; <?= $customTextColor !== '' ? '--user-text-color: ' . $e($customTextColor) . ';' : '' ?>">
    <?php if ($isBlockOn('hero') || $editMode): ?>
    <section class="hero-section hero-section--<?= $e($heroVariant) ?> <?= !$isBlockOn('hero') ? 'is-section-hidden-guest' : '' ?>" data-block-section="hero">
        <?php if ($heroVariant === 'scrapbook'): ?>
            <div class="container">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
            </div>
            <div class="hero-scrapbook-stage">
                <figure class="scrapbook-side is-left">
                    <div class="scrapbook-side-slot media-slot has-image" data-slot-box="hero_left" data-zoom="<?= sprintf('%.2f', (float) ($heroLeftSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($sideLeftUrl) ?>" alt="Ảnh phụ bên trái" style="<?= $imgStyle($heroLeftSlot) ?>" data-slot-img="hero_left" loading="eager">
                    </div>
                    <?= $renderSlotControls('hero_left', $hasHeroLeftUpload, $heroLeftSlot, false) ?>
                </figure>

                <div class="scrapbook-main-wrap">
                    <div class="scrapbook-main">
                        <div class="scrapbook-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                        <svg class="scrapbook-sprig" viewBox="0 0 110 220" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 214 C36 160, 48 110, 74 30"/>
                            <path d="M35 170 C20 164, 12 152, 8 142 C22 142, 34 152, 35 170 Z"/>
                            <path d="M47 132 C34 114, 34 94, 41 80 C53 94, 56 114, 47 132 Z"/>
                            <path d="M52 124 C66 112, 74 96, 76 80 C62 88, 52 104, 52 124 Z"/>
                            <path d="M62 82 C52 66, 54 48, 63 36 C71 50, 71 68, 62 82 Z"/>
                            <circle cx="80" cy="24" r="7" fill="currentColor" opacity="0.22"/>
                            <circle cx="80" cy="24" r="3" fill="#ffffff"/>
                        </svg>
                    </div>
                    <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                </div>

                <figure class="scrapbook-side is-right">
                    <div class="scrapbook-side-slot media-slot has-image" data-slot-box="hero_right" data-zoom="<?= sprintf('%.2f', (float) ($heroRightSlot['zoom'] ?? 1.0)) ?>">
                        <img src="<?= $e($sideRightUrl) ?>" alt="Ảnh phụ bên phải" style="<?= $imgStyle($heroRightSlot) ?>" data-slot-img="hero_right" loading="eager">
                    </div>
                    <?= $renderSlotControls('hero_right', $hasHeroRightUpload, $heroRightSlot, false) ?>
                </figure>
            </div>

            <div class="scrapbook-paper-card">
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
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <?= $renderHeroCta() ?>
            </div>

        <?php elseif ($heroVariant === 'cinematic'): ?>
            <div class="hero-cinematic-bg media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
            </div>
            <div class="hero-cinematic-scrim" aria-hidden="true"></div>
            <div class="container hero-cinematic-inner">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
                <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                <?php if ($invite !== null): ?>
                    <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                <?php endif; ?>
                <p class="hero-eyebrow hero-eyebrow--lined">
                    <i aria-hidden="true"></i>
                    <span<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></span>
                    <i aria-hidden="true"></i>
                </p>
                <h1 class="hero-names">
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
                <?= $renderHeroCta() ?>
            </div>

        <?php elseif ($heroVariant === 'gold-split'): ?>
            <div class="gold-outer-frame">
                <div class="container">
                    <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
                    <div class="gold-split-grid">
                        <div class="gold-photo-col">
                            <div class="gold-photo-frame">
                                <div class="gold-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                    <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                                </div>
                                <span class="gold-frame-diamond" aria-hidden="true"></span>
                            </div>
                            <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                        </div>

                        <div class="gold-card-col">
                            <div class="gold-invite-card">
                                <div class="gold-laurel-badge" aria-hidden="true">
                                    <svg viewBox="0 0 140 54" width="132" height="50" fill="none" stroke="currentColor" stroke-width="1.1">
                                        <path d="M36 48 C18 40, 14 22, 22 6"/>
                                        <path d="M26 38 C16 36, 12 30, 14 24 M22 28 C14 24, 12 18, 16 12 M26 18 C20 14, 20 8, 25 4 M32 42 C26 36, 26 28, 30 22"/>
                                        <path d="M104 48 C122 40, 126 22, 118 6"/>
                                        <path d="M114 38 C124 36, 128 30, 126 24 M118 28 C126 24, 128 18, 124 12 M114 18 C120 14, 120 8, 115 4 M108 42 C114 36, 114 28, 110 22"/>
                                    </svg>
                                    <span><span data-mono-groom><?= $e($groomInit) ?></span> <em>&amp;</em> <span data-mono-bride><?= $e($brideInit) ?></span></span>
                                </div>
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
                                <?= $renderHeroCta() ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($heroVariant === 'song-hy'): ?>
            <div class="sh-hero-frame">
                <svg class="sh-corner sh-corner-tl" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 44 V4 H44 M12 36 V12 H36 M20 28 V20 H28"/></svg>
                <svg class="sh-corner sh-corner-tr" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M44 44 V4 H4 M36 36 V12 H12 M28 28 V20 H20"/></svg>
                <svg class="sh-corner sh-corner-bl" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4 V44 H44 M12 12 V36 H36 M20 20 V28 H28"/></svg>
                <svg class="sh-corner sh-corner-br" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M44 4 V44 H4 M36 12 V36 H12 M28 20 V28 H20"/></svg>

                <svg class="sh-lantern sh-lantern-left" viewBox="0 0 64 128" fill="none" aria-hidden="true">
                    <line x1="32" y1="0" x2="32" y2="12" stroke="#e5be6a" stroke-width="2"/>
                    <rect x="22" y="10" width="20" height="5" rx="2" fill="#e5be6a"/>
                    <ellipse cx="32" cy="46" rx="22" ry="32" fill="#cf2c22" stroke="#e5be6a" stroke-width="1.4"/>
                    <ellipse cx="32" cy="46" rx="12" ry="32" stroke="#e5be6a" stroke-width="0.9" opacity="0.7"/>
                    <line x1="12" y1="36" x2="52" y2="36" stroke="#e5be6a" stroke-width="0.7" opacity="0.5"/>
                    <line x1="12" y1="56" x2="52" y2="56" stroke="#e5be6a" stroke-width="0.7" opacity="0.5"/>
                    <rect x="23" y="77" width="18" height="5" rx="2" fill="#e5be6a"/>
                    <path d="M28 82 V114 M32 82 V122 M36 82 V114" stroke="#e5be6a" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <svg class="sh-lantern sh-lantern-right" viewBox="0 0 64 128" fill="none" aria-hidden="true">
                    <line x1="32" y1="0" x2="32" y2="12" stroke="#e5be6a" stroke-width="2"/>
                    <rect x="22" y="10" width="20" height="5" rx="2" fill="#e5be6a"/>
                    <ellipse cx="32" cy="46" rx="22" ry="32" fill="#cf2c22" stroke="#e5be6a" stroke-width="1.4"/>
                    <ellipse cx="32" cy="46" rx="12" ry="32" stroke="#e5be6a" stroke-width="0.9" opacity="0.7"/>
                    <line x1="12" y1="36" x2="52" y2="36" stroke="#e5be6a" stroke-width="0.7" opacity="0.5"/>
                    <line x1="12" y1="56" x2="52" y2="56" stroke="#e5be6a" stroke-width="0.7" opacity="0.5"/>
                    <rect x="23" y="77" width="18" height="5" rx="2" fill="#e5be6a"/>
                    <path d="M28 82 V114 M32 82 V122 M36 82 V114" stroke="#e5be6a" stroke-width="1.6" stroke-linecap="round"/>
                </svg>

                <div class="container">
                    <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
                    <div class="sh-emblem" aria-hidden="true">&#22221;</div>

                    <div class="slot-frame-wrap hero-portrait-wrap">
                        <div class="hero-portrait-ring sh-portrait-ring">
                            <div class="hero-portrait-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                            </div>
                        </div>
                        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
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
                        <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                        <?php if ($secondaryDate !== ''): ?>
                            <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                        <?php endif; ?>
                    </div>
                    <svg class="sh-coin-divider" viewBox="0 0 180 22" width="150" height="20" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                        <path d="M8 11 H72 M108 11 H172" opacity="0.65"/>
                        <circle cx="90" cy="11" r="7" fill="currentColor"/>
                        <rect x="87" y="8" width="6" height="6" fill="#9c1a14"/>
                    </svg>
                    <?= $renderHeroCta() ?>
                </div>
            </div>

        <?php elseif ($heroVariant === 'magazine'): ?>
            <div class="mag-masthead">
                <div class="container mag-masthead-inner">
                    <span class="mag-issue">SỐ ĐẶC BIỆT</span>
                    <span class="mag-monogram"><span data-mono-groom><?= $e($groomInit) ?></span> &amp; <span data-mono-bride><?= $e($brideInit) ?></span></span>
                    <span class="mag-date-code"><?= $e($dotDate) ?></span>
                </div>
            </div>
            <div class="container">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
                <div class="mag-grid">
                    <div class="mag-copy-col">
                        <div class="mag-kicker-row">
                            <span class="mag-kicker-rule" aria-hidden="true"></span>
                            <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                        </div>

                        <div class="mag-bottom-copy">
                            <?php if ($invite !== null): ?>
                                <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                            <?php endif; ?>
                            <h1 class="hero-names hero-names--editorial-left">
                                <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                                <span class="name-amp" aria-hidden="true">&amp;</span>
                                <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                            </h1>
                            <div class="hero-date-block hero-date-block--left">
                                <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                                <?php if ($secondaryDate !== ''): ?>
                                    <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                                <?php endif; ?>
                            </div>
                            <?= $renderHeroCta() ?>
                        </div>
                    </div>

                    <div class="mag-photo-col">
                        <div class="mag-photo-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                    </div>
                </div>
            </div>

        <?php elseif ($heroVariant === 'botanical'): ?>
            <div class="container">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

                <div class="botanical-arch-stage">
                    <svg class="botanical-branch botanical-branch-left" viewBox="0 0 110 230" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M98 224 C66 178, 52 126, 62 32"/>
                        <path d="M75 184 C54 188, 36 180, 26 168 C46 164, 64 170, 75 184 Z"/>
                        <path d="M62 140 C42 134, 30 118, 28 100 C46 106, 58 120, 62 140 Z"/>
                        <path d="M58 96 C44 82, 42 64, 48 48 C60 60, 64 78, 58 96 Z"/>
                        <path d="M62 108 C76 96, 86 80, 88 64 C74 72, 64 88, 62 108 Z"/>
                        <circle cx="38" cy="144" r="6"/>
                        <path d="M32 136 C26 132, 24 140, 30 144 M44 138 C50 134, 52 142, 46 146 M38 152 C34 158, 42 160, 44 154"/>
                        <circle cx="30" cy="70" r="2" fill="currentColor"/>
                        <circle cx="88" cy="128" r="2" fill="currentColor"/>
                    </svg>

                    <div class="botanical-arch-wrap">
                        <div class="botanical-arch-frame">
                            <div class="botanical-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                            </div>
                        </div>
                        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                    </div>

                    <svg class="botanical-branch botanical-branch-right" viewBox="0 0 110 230" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 224 C44 178, 58 126, 48 32"/>
                        <path d="M35 184 C56 188, 74 180, 84 168 C64 164, 46 170, 35 184 Z"/>
                        <path d="M48 140 C68 134, 80 118, 82 100 C64 106, 52 120, 48 140 Z"/>
                        <path d="M52 96 C66 82, 68 64, 62 48 C50 60, 46 78, 52 96 Z"/>
                        <path d="M48 108 C34 96, 24 80, 22 64 C36 72, 46 88, 48 108 Z"/>
                        <circle cx="72" cy="144" r="6"/>
                        <path d="M78 136 C84 132, 86 140, 80 144 M66 138 C60 134, 58 142, 64 146 M72 152 C76 158, 68 160, 66 154"/>
                        <circle cx="80" cy="70" r="2" fill="currentColor"/>
                        <circle cx="22" cy="128" r="2" fill="currentColor"/>
                    </svg>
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
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="botanical-divider" viewBox="0 0 180 20" width="144" height="16" fill="none" stroke="currentColor" stroke-width="1.1" aria-hidden="true">
                    <path d="M10 10 H72 M108 10 H170" opacity="0.45"/>
                    <path d="M90 10 C84 4, 76 6, 74 10 C80 12, 86 12, 90 10 Z" fill="currentColor"/>
                    <path d="M90 10 C96 4, 104 6, 106 10 C100 12, 94 12, 90 10 Z" fill="currentColor"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>

        <?php elseif ($heroVariant === 'celestial'): ?>
            <div class="celestial-sky" aria-hidden="true">
                <svg class="celestial-moon" viewBox="0 0 80 80" width="68" height="68" fill="none">
                    <path d="M52 14 C34 16, 22 30, 24 48 C26 64, 42 74, 58 68 C42 66, 34 52, 36 38 C38 26, 44 18, 52 14 Z" fill="#f7e7aa"/>
                </svg>
                <svg class="celestial-meteor" viewBox="0 0 140 80" width="130" height="74" fill="none">
                    <defs>
                        <linearGradient id="icMeteorGrad" x1="0" y1="1" x2="1" y2="0">
                            <stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/>
                            <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <line x1="12" y1="68" x2="128" y2="10" stroke="url(#icMeteorGrad)" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="12" cy="68" r="2.2" fill="#ffffff"/>
                </svg>
            </div>
            <div class="container celestial-inner">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

                <div class="slot-frame-wrap hero-portrait-wrap">
                    <div class="celestial-orbit-ring">
                        <span class="celestial-orbit-star" aria-hidden="true"></span>
                        <div class="hero-portrait-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                        </div>
                    </div>
                    <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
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
                    <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                    <?php if ($secondaryDate !== ''): ?>
                        <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                    <?php endif; ?>
                </div>
                <svg class="celestial-star-divider" viewBox="0 0 180 24" width="150" height="20" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                    <path d="M12 12 H74 M106 12 H168" opacity="0.55"/>
                    <path d="M90 3 L92.4 9.6 L99 12 L92.4 14.4 L90 21 L87.6 14.4 L81 12 L87.6 9.6 Z" fill="currentColor"/>
                </svg>
                <?= $renderHeroCta() ?>
            </div>

        <?php elseif ($heroVariant === 'boho'): ?>
            <div class="container">
                <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>
                <div class="boho-grid">
                    <div class="boho-copy-col">
                        <?php if ($invite !== null): ?>
                            <p class="hero-personalized-tag"><?= $e($displayGreeting ?? $voice['greeting']) ?></p>
                        <?php endif; ?>
                        <p class="hero-eyebrow"<?= $editableAttr('hero_subtitle') ?>><?= $e($heroSubtitle) ?></p>
                        <h1 class="hero-names hero-names--editorial-left">
                            <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
                            <span class="name-amp" aria-hidden="true">&amp;</span>
                            <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
                        </h1>
                        <div class="hero-date-block hero-date-block--left">
                            <span class="hero-date-main boho-date-pill" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                            <?php if ($secondaryDate !== ''): ?>
                                <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                            <?php endif; ?>
                        </div>
                        <?= $renderHeroCta() ?>
                    </div>

                    <div class="boho-visual-col">
                        <div class="boho-arch-stage">
                            <svg class="boho-sun" viewBox="0 0 240 240" fill="none" aria-hidden="true">
                                <circle cx="120" cy="120" r="64" fill="#d99546"/>
                                <g stroke="#d99546" stroke-width="6" stroke-linecap="round" opacity="0.72">
                                    <line x1="120" y1="12" x2="120" y2="38"/>
                                    <line x1="120" y1="202" x2="120" y2="228"/>
                                    <line x1="12" y1="120" x2="38" y2="120"/>
                                    <line x1="202" y1="120" x2="228" y2="120"/>
                                    <line x1="44" y1="44" x2="62" y2="62"/>
                                    <line x1="178" y1="178" x2="196" y2="196"/>
                                    <line x1="196" y1="44" x2="178" y2="62"/>
                                    <line x1="62" y1="178" x2="44" y2="196"/>
                                    <line x1="78" y1="20" x2="88" y2="44"/>
                                    <line x1="152" y1="196" x2="162" y2="220"/>
                                    <line x1="162" y1="20" x2="152" y2="44"/>
                                    <line x1="88" y1="196" x2="78" y2="220"/>
                                    <line x1="20" y1="78" x2="44" y2="88"/>
                                    <line x1="196" y1="152" x2="220" y2="162"/>
                                    <line x1="220" y1="78" x2="196" y2="88"/>
                                    <line x1="44" y1="152" x2="20" y2="162"/>
                                </g>
                            </svg>

                            <div class="boho-arch-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>" alt="Ảnh bìa lễ cưới" style="<?= $imgStyle($heroSlot) ?>" data-slot-img="hero">
                            </div>

                            <svg class="boho-rainbow" viewBox="0 0 180 100" fill="none" aria-hidden="true">
                                <path d="M14 96 A76 76 0 0 1 166 96" stroke="#b84f32" stroke-width="14" stroke-linecap="butt"/>
                                <path d="M36 96 A54 54 0 0 1 144 96" stroke="#d89346" stroke-width="14" stroke-linecap="butt"/>
                                <path d="M58 96 A32 32 0 0 1 122 96" stroke="#e6b99c" stroke-width="14" stroke-linecap="butt"/>
                            </svg>
                        </div>
                        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
                    </div>
                </div>
            </div>

        <?php elseif (in_array($heroVariant, $heritageVariants, true)): ?>
            <?php require __DIR__ . '/partials/hero_heritage.php'; ?>

        <?php elseif (in_array($heroVariant, $luxuryVariants, true)): ?>
            <?php require __DIR__ . '/partials/hero_luxury.php'; ?>

        <?php else: ?>
            <div class="hero-luxury-frame">
                <?= $renderCornerBrackets() ?>

                <div class="container">
                    <?= $renderBlockBar('hero', $blockLabels['hero'] ?? 'Ảnh bìa & Đếm ngược') ?>

                    <div class="slot-frame-wrap hero-portrait-wrap">
                        <div class="hero-portrait-ring">
                            <div class="hero-portrait-slot media-slot has-image" data-slot-box="hero" data-zoom="<?= sprintf('%.2f', (float) ($heroSlot['zoom'] ?? 1.0)) ?>">
                                <img src="<?= $e($heroDisplayUrl) ?>"
                                     alt="Ảnh bìa lễ cưới"
                                     style="<?= $imgStyle($heroSlot) ?>"
                                     data-slot-img="hero">
                            </div>
                        </div>
                        <?= $renderSlotControls('hero', $hasHeroUpload, $heroSlot, true) ?>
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
                        <span class="hero-date-main" data-wedding-datetime-display<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?>, <?= $e($slashDate) ?> &middot; <?= $e($weddingTime) ?></span>
                        <?php if ($secondaryDate !== ''): ?>
                            <span class="hero-date-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></span>
                        <?php endif; ?>
                    </div>

                    <?= $renderOrnament() ?>
                    <?= $renderHeroCta() ?>
                </div>
            </div>
        <?php endif; ?>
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
                    <?= $renderCornerBrackets() ?>
                    <div class="ribbon-badge"><span><?= $e($lang->t('couple.groom_side')) ?></span></div>
                    <div class="slot-frame-wrap person-photo-wrap">
                        <div class="person-photo-slot media-slot has-image" data-slot-box="groom" data-zoom="<?= sprintf('%.2f', (float) ($groomSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($groomDisplayUrl) ?>"
                                 alt="Ảnh chú rể"
                                 style="<?= $hasGroomUpload ? $imgStyle($groomSlot) : 'object-position: 42% 28%; transform: scale(1.00); transform-origin: 42% 28%;' ?>"
                                 data-slot-img="groom">
                        </div>
                        <?= $renderSlotControls('groom', $hasGroomUpload, $groomSlot, true) ?>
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
                    <span class="couple-center-crest"><span data-mono-groom><?= $e($groomInit) ?></span> &amp; <span data-mono-bride><?= $e($brideInit) ?></span></span>
                    <span class="couple-center-line"></span>
                </div>

                <article class="person-card person-card--editorial">
                    <?= $renderCornerBrackets() ?>
                    <div class="ribbon-badge"><span><?= $e($lang->t('couple.bride_side')) ?></span></div>
                    <div class="slot-frame-wrap person-photo-wrap">
                        <div class="person-photo-slot media-slot has-image" data-slot-box="bride" data-zoom="<?= sprintf('%.2f', (float) ($brideSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($brideDisplayUrl) ?>"
                                 alt="Ảnh cô dâu"
                                 style="<?= $hasBrideUpload ? $imgStyle($brideSlot) : 'object-position: 56% 26%; transform: scale(1.00); transform-origin: 56% 26%;' ?>"
                                 data-slot-img="bride">
                        </div>
                        <?= $renderSlotControls('bride', $hasBrideUpload, $brideSlot, true) ?>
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
                                            <div class="story-photo-empty" data-slot-placeholder="<?= $e($stSlot) ?>">
                                                <svg class="empty-photo-icon" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                                    <circle cx="8.5" cy="10" r="1.5"/>
                                                    <path d="M21 15.5 L16 10.5 L6.5 19"/>
                                                </svg>
                                                <span>Chưa có ảnh</span>
                                            </div>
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
                <h2<?= $editableAttr('ceremony_title') ?>><?= $e($ceremonyTitle) ?></h2>
                <?= $renderOrnament() ?>
            </div>
            <?= $renderBlockBar('events', $blockLabels['events'] ?? 'Lễ cưới & Địa điểm') ?>

            <div class="ceremony-showcase-card">
                <div class="ceremony-arch-col">
                    <div class="slot-frame-wrap" style="width:100%;display:flex;flex-direction:column;align-items:center">
                        <div class="ceremony-arch-window media-slot has-image" data-slot-box="event" data-zoom="<?= sprintf('%.2f', (float) ($eventSlot['zoom'] ?? 1.0)) ?>">
                            <img src="<?= $e($eventDisplayUrl) ?>"
                                 alt="Ảnh lễ thành hôn"
                                 style="<?= $hasEventUpload ? $imgStyle($eventSlot) : 'object-position: 50% 35%; transform: scale(1.00); transform-origin: 50% 35%;' ?>"
                                 data-slot-img="event">
                        </div>
                        <?= $renderSlotControls('event', $hasEventUpload, $eventSlot, true) ?>
                    </div>
                </div>

                <div class="ceremony-info-col">
                    <?= $renderCornerBrackets() ?>
                    <p class="ceremony-kicker"<?= $editableAttr('ceremony_announce') ?>><?= $e($ceremonyAnnounce) ?></p>
                    <h3 class="ceremony-couple"><b style="font-weight:inherit"<?= $editableAttr('groom_name') ?> data-mirror-field="groom_name"><?= $e($groom) ?></b> <span>&amp;</span> <b style="font-weight:inherit"<?= $editableAttr('bride_name') ?> data-mirror-field="bride_name"><?= $e($bride) ?></b></h3>
                    <p class="ceremony-sub"<?= $editableAttr('ceremony_sub') ?>><?= $e($ceremonySub) ?></p>
                    <p class="ceremony-weekday" data-ceremony-weekday<?= $dtPickAttr ?>><?= $e($weekdayLabel) ?> &middot; <?= $e($weddingTime) ?></p>

                    <div class="date-editorial-lockup" aria-label="<?= $e($formattedDate) ?>"<?= $dtPickAttr ?>>
                        <span class="date-col-side"><em style="font-style:normal"<?= $editableAttr('ceremony_month_prefix') ?>><?= $e($ceremonyMonthPrefix) ?></em> <b style="font-weight:inherit" data-cal-month><?= $e($monthNum) ?></b></span>
                        <i aria-hidden="true"></i>
                        <strong class="date-col-day" data-cal-day><?= $e($dayNum) ?></strong>
                        <i aria-hidden="true"></i>
                        <span class="date-col-side" data-cal-year><?= $e($yearNum) ?></span>
                    </div>

                    <?php if ($secondaryDate !== '' || $editMode): ?>
                        <p class="ceremony-lunar"<?= $lunarEditAttr ?>><?= $e($secondaryDate) ?></p>
                    <?php endif; ?>

                    <div class="countdown-envelopes" data-countdown="<?= $e($weddingDate . 'T' . $weddingTime . ':00+07:00') ?>" aria-label="Đếm ngược ngày cưới">
                        <div class="cd-env-tile"><strong data-cd="days"<?= $dtPickAttr ?>>00</strong><span<?= $editableAttr('cd_label_days') ?>><?= $e($cdLabelDays) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="hours"<?= $dtPickAttr ?>>00</strong><span<?= $editableAttr('cd_label_hours') ?>><?= $e($cdLabelHours) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="minutes"<?= $dtPickAttr ?>>00</strong><span<?= $editableAttr('cd_label_minutes') ?>><?= $e($cdLabelMinutes) ?></span></div>
                        <div class="cd-env-tile"><strong data-cd="seconds"<?= $dtPickAttr ?>>00</strong><span<?= $editableAttr('cd_label_seconds') ?>><?= $e($cdLabelSeconds) ?></span></div>
                    </div>

                    <div class="ceremony-actions">
                        <?php if ($primaryEvent !== null): ?>
                            <a href="<?= $e($tPrefix) ?>/calendar/<?= $e(rawurlencode((string) ($primaryEvent['id'] ?? 'su-kien-1'))) ?>" class="btn btn-primary btn-sm">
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
                             data-ev-map="<?= $e($ev['map_url'] ?? '') ?>"
                             data-ev-coords="<?= $e($ev['coords'] ?? '') ?>">
                        <div class="venue-card-top">
                            <?= $renderCornerBrackets() ?>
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
                                    <a href="<?= $e($tPrefix) ?>/calendar/<?= $e(rawurlencode((string) ($ev['id'] ?? 'su-kien-1'))) ?>" class="btn btn-outline btn-sm">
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

    <section class="quote-fullbleed reveal has-bg-image" data-slot-box="quote" data-zoom="<?= sprintf('%.2f', (float) ($quoteSlot['zoom'] ?? 1.0)) ?>">
        <img class="quote-bg-img"
             src="<?= $e($quoteDisplayUrl) ?>"
             alt="Ảnh trích dẫn"
             style="<?= $hasQuoteUpload ? $imgStyle($quoteSlot) : 'object-position: 50% 35%; transform: scale(1.00); transform-origin: 50% 35%;' ?>"
             data-slot-img="quote">
        <div class="quote-fullbleed-scrim" aria-hidden="true"></div>
        <div class="container quote-fullbleed-inner">
            <span class="quote-rule" aria-hidden="true"></span>
            <blockquote class="quote-fullbleed-text"<?= $editableAttr('opening_quote') ?>>
                <?= $e($openingQuote) ?>
            </blockquote>
            <span class="quote-rule" aria-hidden="true"></span>
        </div>
        <?= $renderSlotControls('quote', $hasQuoteUpload, $quoteSlot, false) ?>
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
                        <a href="<?= $e($tPrefix) ?>/album/<?= $e(rawurlencode((string) $al['slug'])) ?>" class="album-pill">
                            <span><?= $e($al['title']) ?></span>
                            <small><?= (int) $al['photo_count'] ?> <?= $e($lang->t('gallery.photos_unit')) ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="photo-grid" id="wedding-photo-grid" data-lightbox-gallery>
                <?php if ($photos !== []): ?>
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
                <?php else: ?>
                    <?php foreach ($demoAlbumPhotos as $demoItem): ?>
                        <figure class="photo-item photo-item--demo">
                            <a href="<?= $e($demoItem['url']) ?>" data-lightbox-item data-caption="<?= $e($demoItem['caption']) ?>">
                                <img src="<?= $e($demoItem['url']) ?>" alt="<?= $e($demoItem['caption']) ?>" loading="lazy" decoding="async">
                            </a>
                        </figure>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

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

                <form method="post" action="<?= $e($tPrefix) ?>/xac-nhan" class="card-panel framed-panel rsvp-form" data-ajax-form="rsvp">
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
                    <form method="post" action="<?= $e($tPrefix) ?>/loi-chuc" class="card-panel framed-panel wish-form" data-ajax-form="wish">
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
                        <a href="<?= $e($tPrefix) ?>/gui-anh" class="btn btn-primary btn-sm"><?= $e($lang->t('guest_photo.upload_now')) ?></a>
                        <a href="<?= $e($tPrefix) ?>/trinh-chieu" target="_blank" class="btn btn-outline btn-sm"><?= $e($lang->t('guest_photo.slideshow')) ?></a>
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
</main>

<footer class="site-footer site-footer--editorial <?= $editMode ? 'has-editor-dock' : '' ?>">
    <div class="container">
        <div class="footer-crest" aria-hidden="true"><span><span data-mono-groom><?= $e($groomInit) ?></span> &amp; <span data-mono-bride><?= $e($brideInit) ?></span></span></div>
        <p class="footer-names"><span data-mirror-field="groom_name"><?= $e($groom) ?></span> &amp; <span data-mirror-field="bride_name"><?= $e($bride) ?></span></p>
        <p class="footer-date" data-formatted-date><?= $e($formattedDate) ?></p>
        <p class="footer-closing"<?= $editableAttr('closing_note') ?>><?= $e($closingNote) ?></p>
        <p class="footer-music-credit"><?= $e($lang->t('music.credit')) ?>: <?= $e($activeMusicTitle) ?></p>
        <div class="footer-links">
            <a href="<?= $e($tHome) ?>"><?= $e($lang->t('nav.home')) ?></a>
            <?php if (($settings['slideshow_enabled'] ?? '1') === '1'): ?>
                <a href="<?= $e($tPrefix) ?>/trinh-chieu"><?= $e($lang->t('guest_photo.slideshow')) ?></a>
            <?php endif; ?>
            <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                <a href="<?= $e($tPrefix) ?>/gui-anh"><?= $e($lang->t('nav.upload')) ?></a>
            <?php endif; ?>
            <a href="/admin"><?= $e($lang->t('nav.admin')) ?></a>
        </div>
    </div>
</footer>

<?php if ($showCard && !$editMode): ?>
<button type="button" class="reopen-card-fab" data-reopen-card>
    <?= $e($lang->t('card.reopen_fab')) ?>
</button>
<?php endif; ?>

<audio id="wedding-audio" data-music-player data-music-preset="<?= $e($activeMusicPreset) ?>" loop preload="none" <?= $customMusicUrl !== '' ? 'src="' . $e($customMusicUrl) . '" data-custom-src="' . $e($customMusicUrl) . '"' : '' ?>></audio>

<?php if ($editMode): ?>
<!-- Cụm 3 nút công cụ dạng icon tinh gọn nằm cố định bên phải màn hình (chỉ hiển thị ở chế độ chỉnh sửa) -->
<div class="floating-right-stack has-editor-dock" role="toolbar" aria-label="Công cụ trang cưới">
    <?php if ($editMode && !empty($onboardingChecklist)): ?>
    <div class="fab-icon-anchor" data-right-tool="todo">
        <button type="button"
                class="fab-icon-btn"
                id="onboarding-float-toggle"
                data-right-popover-toggle="todo"
                aria-expanded="false"
                aria-label="Việc cần làm (<?= (int) $onboardingChecklist['completed'] ?>/<?= (int) $onboardingChecklist['total'] ?>)"
                data-tooltip="Việc cần làm (<?= (int) $onboardingChecklist['completed'] ?>/<?= (int) $onboardingChecklist['total'] ?>)">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 11 L11.2 13.2 L15.5 8.8"/>
                <rect x="4" y="4" width="16" height="16" rx="3.5"/>
            </svg>
            <span class="fab-icon-badge"><?= (int) $onboardingChecklist['completed'] ?>/<?= (int) $onboardingChecklist['total'] ?></span>
        </button>
        <div class="right-tool-popover right-tool-popover--todo" id="onboarding-float-body" data-right-popover="todo" hidden role="dialog" aria-label="Tiến độ khởi tạo trang cưới">
            <div class="rtp-head">
                <strong>Việc cần làm</strong>
                <span class="rtp-meta"><?= (int) $onboardingChecklist['completed'] ?>/<?= (int) $onboardingChecklist['total'] ?> hoàn thành</span>
            </div>
            <ul class="rtp-todo-list">
                <?php foreach ($onboardingChecklist['steps'] as $step): ?>
                    <li class="<?= $step['done'] ? 'is-done' : '' ?>">
                        <span class="rtp-todo-label">
                            <?php if ($step['done']): ?>
                                <span class="rtp-todo-ic rtp-todo-ic--done" aria-label="Đã hoàn thành">
                                    <svg viewBox="0 0 16 16" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.2 8.4 L6.4 11.4 L12.8 4.8"/></svg>
                                </span>
                            <?php else: ?>
                                <span class="rtp-todo-ic rtp-todo-ic--pending" aria-label="Chưa hoàn thành"></span>
                            <?php endif; ?>
                            <span><?= $e($step['label']) ?></span>
                        </span>
                        <a href="<?= $e($step['target']) ?>">Mở</a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="/admin/onboarding" class="btn btn-outline btn-xs btn-block">Mở Wizard khởi tạo nhanh</a>
        </div>
    </div>
    <?php endif; ?>

    <div class="fab-icon-anchor fx-popover-anchor" data-right-tool="fx">
        <button type="button"
                class="fab-icon-btn <?= $effect !== 'none' ? 'is-active' : '' ?>"
                data-fx-popover-toggle
                data-right-popover-toggle="fx"
                aria-expanded="false"
                aria-label="<?= $e($lang->t('fx.button')) ?>"
                data-tooltip="<?= $e($lang->t('fx.button')) ?>">
            <!-- Biểu tượng cánh hoa bay theo làn gió riêng biệt cho hiệu ứng trang cưới -->
            <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M13.6 4.2 C16.8 5.2, 18.8 8.2, 17.5 11.4 C14.5 12.2, 11.5 10.2, 11.2 6.8 C11.1 5.6, 12.2 4.6, 13.6 4.2 Z"/>
                <path d="M12.2 6.6 C14.2 7.8, 15.8 9.2, 17.1 10.8" opacity="0.65"/>
                <path d="M6.4 12.8 C8.8 12.2, 11.2 13.8, 11.5 16.4 C9.1 17.6, 6.4 16.4, 5.6 14.2 C5.4 13.5, 5.8 13, 6.4 12.8 Z"/>
                <path d="M4.2 8.2 C6.4 7.4, 8.6 8.2, 9.8 9.6"/>
                <path d="M13.2 17.6 C15.2 16.8, 17.6 17.2, 19.6 15.8"/>
                <circle cx="19.2" cy="19.2" r="1.2" fill="currentColor" stroke="none"/>
                <circle cx="6.2" cy="5.4" r="1" fill="currentColor" stroke="none"/>
            </svg>
            <span class="fab-status-dot" data-fx-status-dot <?= $effect === 'none' ? 'hidden' : '' ?>></span>
        </button>
        <div class="right-tool-popover fx-popover" data-fx-popover data-right-popover="fx" hidden role="menu" aria-label="<?= $e($lang->t('fx.button')) ?>">
            <div class="rtp-head rtp-head--full">
                <strong><?= $e($lang->t('fx.button')) ?></strong>
            </div>
            <?php foreach ($effectLabels as $efKey => $efLabel): ?>
                <button type="button" class="fx-chip <?= $effect === $efKey ? 'is-active' : '' ?>" data-fx-chip="<?= $e($efKey) ?>">
                    <?= $e($efLabel) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="fab-icon-anchor" data-right-tool="music">
        <button type="button"
                id="music-toggle"
                class="fab-icon-btn fab-music-icon"
                data-right-popover-toggle="music"
                aria-expanded="false"
                aria-label="<?= $e($lang->t('music.credit')) ?>"
                data-tooltip="<?= $e($lang->t('music.credit')) ?>: <?= $e($activeMusicTitle) ?>">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 18 V6.5 L20 4.5 V16"/>
                <circle cx="6.5" cy="18" r="2.5"/>
                <circle cx="17.5" cy="16" r="2.5"/>
            </svg>
            <span class="fab-music-pulse" data-music-fab-pulse aria-hidden="true"></span>
        </button>
        <div class="right-tool-popover right-tool-popover--music" data-right-popover="music" data-music-player data-music-preset="<?= $e($activeMusicPreset) ?>" hidden role="dialog" aria-label="<?= $e($lang->t('music.section_title')) ?>">
            <div class="rtp-music-bar">
                <div class="rtp-music-meta">
                    <span class="rtp-music-state" data-music-state><?= $e($lang->t('music.paused_state')) ?></span>
                    <strong class="rtp-music-title" data-music-track-title><?= $e($activeMusicTitle) ?></strong>
                </div>
                <div class="rtp-music-ctrls">
                    <button type="button" class="btn btn-primary btn-xs" data-music-toggle aria-pressed="false">
                        <span data-music-label><?= $e($lang->t('music.play')) ?></span>
                    </button>
                </div>
            </div>
            <label class="rtp-music-vol">
                <span><?= $e($lang->t('music.volume')) ?></span>
                <input type="range" min="0" max="1" step="0.05" value="0.65" data-music-volume>
            </label>
            <div class="rtp-music-scroll">
                <?php
                $localTracks = $localTracksList;
                $builtinTracks = $builtinTracksList;
                $popularTracks = $popularTracksList;
                $uploadedTracks = $uploadedTracksList;
                $activeTrack = $activeTrackInfo;
                $canManageMusic = $editMode;
                require __DIR__ . '/partials/music_library.php';
                ?>
            </div>
        </div>
    </div>
</div>
<input type="file" id="editor-slot-input" class="sr-file-input" accept="image/jpeg,image/png,image/webp,image/gif">
<input type="file" id="editor-music-input" class="sr-file-input" accept=".mp3,.m4a,.ogg,audio/*">

<div class="editor-dock" id="ic-editor-dock" role="region" aria-label="Thanh tùy chỉnh trực tiếp trang cưới">
    <button type="button" class="dock-collapse-handle" data-dock-collapse aria-expanded="true" aria-label="Thu gọn hoặc mở rộng thanh chỉnh sửa">
        <svg class="dock-collapse-chevron" viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3.5 6 L8 10.5 L12.5 6"/>
        </svg>
        <span data-dock-collapse-label>Thu gọn</span>
    </button>
    <div class="editor-dock-top">
        <div class="dock-status">
            <button type="button" class="dock-pub-btn <?= empty($hasUnpublishedChanges) ? 'is-live' : 'has-draft' ?>" id="editor-publish-now" data-editor-publish-trigger>
                <?= empty($hasUnpublishedChanges) ? 'Khách đang xem bản này' : 'Xuất bản bản nháp ngay' ?>
            </button>
            <span class="dock-tip">Chạm vào chữ hoặc ngày giờ để sửa trực tiếp — tự lưu sau 800ms</span>
        </div>
        <div class="dock-actions">
            <label class="dock-select">
                <span>Kiểu thiệp</span>
                <select id="editor-card-select" data-dropdown>
                    <?php foreach ($cardStyles as $cKey => $cLabel): ?>
                        <option value="<?= $e($cKey) ?>" <?= $cardStyle === $cKey ? 'selected' : '' ?>><?= $e($cLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="button" class="dock-pill-link" data-reopen-card style="background:transparent;cursor:pointer">Xem thiệp</button>
            <div class="dock-blocks-anchor">
                <button type="button" class="dock-pill-link" data-blocks-popover-toggle aria-expanded="false" style="background:transparent;cursor:pointer">
                    Khối hiển thị (<span data-blocks-count><?= $activeBlockCount ?>/<?= count($blockLabels) ?></span>)
                </button>
                <div class="dock-blocks-popover" data-blocks-popover hidden role="menu" aria-label="Bật hoặc tắt các khối trên trang cưới">
                    <?php foreach ($blockLabels as $bKey => $bLabel): ?>
                        <label class="dock-block-opt">
                            <input type="checkbox" data-block-toggle="<?= $e($bKey) ?>" <?= $isBlockOn((string) $bKey) ? 'checked' : '' ?>>
                            <span><?= $e($bLabel) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <label class="dock-select dock-color-ctrl">
                <span>Màu chữ</span>
                <input type="color" id="editor-card-color" value="<?= $e($customTextColor !== '' ? $customTextColor : $cardColor) ?>">
                <button type="button" id="editor-color-reset" class="dock-mini-reset" title="Khôi phục màu chữ mặc định theo giao diện" <?= $customTextColor === '' ? 'hidden' : '' ?>>&times;</button>
            </label>
            <label class="dock-select">
                <span>Cỡ chữ</span>
                <input type="number" id="editor-card-size" min="14" max="32" value="<?= $cardSize ?>" style="width:56px">
            </label>
            <a href="<?= !empty($activeTenant) ? $e($tHome) : $e($currentPath) . '?xem=khach' ?>" target="<?= !empty($activeTenant) ? '_blank' : '_self' ?>" class="dock-pill-link">Xem như khách</a>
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
                    data-default-effect="<?= $e($tInfo['default_effect'] ?? 'none') ?>"
                    data-default-effect-label="<?= $e($effectLabels[$tInfo['default_effect'] ?? 'none'] ?? ($tInfo['default_effect'] ?? 'Tắt hiệu ứng')) ?>">
                <?php if (!empty($tInfo['badge'])): ?>
                    <span class="theme-badge <?= $tInfo['badge'] === 'Bản online' ? 'theme-badge--online' : '' ?>"><?= $e($tInfo['badge']) ?></span>
                <?php endif; ?>
                <span class="theme-swatch theme-swatch--lg" style="background: <?= $e($tInfo['accent']) ?>; color: <?= $e(ThemeIconService::iconColor((string) $tKey)) ?>"><?= ThemeIconService::svg((string) $tKey) ?></span>
                <span class="theme-chip-name"><?= $e($tInfo['name']) ?></span>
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

<div class="share-modal" id="ic-datetime-modal" hidden role="dialog" aria-modal="true" aria-label="Chỉnh sửa ngày giờ lễ cưới và đếm ngược">
    <div class="share-modal-box datetime-modal-box">
        <div class="share-modal-head">
            <h3>Chỉnh sửa ngày giờ lễ cưới</h3>
            <button type="button" class="share-modal-close" data-dt-close aria-label="Đóng">&times;</button>
        </div>
        <form id="editor-datetime-form" class="datetime-editor-form">
            <div class="form-row-2">
                <label class="field">
                    <span>Ngày cưới (Dương lịch)</span>
                    <input type="date" name="wedding_date" id="editor-wedding-date" value="<?= $e($weddingDate) ?>" required>
                </label>
                <label class="field">
                    <span>Giờ cử hành lễ</span>
                    <input type="time" name="wedding_time" id="editor-wedding-time" value="<?= $e($weddingTime) ?>" required>
                </label>
            </div>
            <label class="field">
                <span>Dòng Âm lịch (để trống để tự động tính theo ngày cưới)</span>
                <input type="text" name="wedding_lunar_text" id="editor-wedding-lunar" value="<?= $e($customLunarText) ?>" placeholder="<?= $e($autoSecondaryDate) ?>" maxlength="160">
            </label>
            <p class="datetime-editor-note">Khi lưu, ngày cưới trên Ảnh bìa, Lịch Lễ Thành Hôn, Thiệp mở đầu, Âm lịch và Đồng hồ đếm ngược sẽ tự động cập nhật đồng bộ.</p>
            <div class="share-modal-actions">
                <button type="submit" class="btn btn-primary btn-sm">Lưu ngày giờ vào bản nháp</button>
                <button type="button" class="btn btn-outline btn-sm" data-dt-close>Đóng</button>
            </div>
        </form>
    </div>
</div>

<div class="share-modal theme-fx-modal" id="ic-theme-fx-modal" hidden role="dialog" aria-modal="true" aria-labelledby="theme-fx-modal-title">
    <div class="share-modal-box theme-fx-modal-box">
        <button type="button" class="share-modal-close theme-fx-modal-close" data-theme-fx-cancel aria-label="Đóng">&times;</button>
        <div class="theme-fx-modal-badge" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13.6 4.2 C16.8 5.2, 18.8 8.2, 17.5 11.4 C14.5 12.2, 11.5 10.2, 11.2 6.8 C11.1 5.6, 12.2 4.6, 13.6 4.2 Z"/>
                <path d="M6.4 12.8 C8.8 12.2, 11.2 13.8, 11.5 16.4 C9.1 17.6, 6.4 16.4, 5.6 14.2 C5.4 13.5, 5.8 13, 6.4 12.8 Z"/>
                <path d="M4.2 8.2 C6.4 7.4, 8.6 8.2, 9.8 9.6"/>
                <path d="M13.2 17.6 C15.2 16.8, 17.6 17.2, 19.6 15.8"/>
            </svg>
        </div>
        <h3 id="theme-fx-modal-title" class="theme-fx-modal-title">Chuyển sang giao diện mới</h3>
        <p class="theme-fx-modal-desc" data-theme-fx-desc></p>
        <div class="theme-fx-suggest-pill" data-theme-fx-pill>
            <span>Hiệu ứng gợi ý:</span>
            <strong data-theme-fx-effect-name></strong>
        </div>
        <div class="theme-fx-modal-actions">
            <button type="button" class="btn btn-primary btn-sm" data-theme-fx-accept>Dùng hiệu ứng gợi ý</button>
            <button type="button" class="btn btn-outline btn-sm" data-theme-fx-keep>Giữ hiệu ứng hiện tại</button>
        </div>
    </div>
</div>

<div class="share-modal" id="ic-map-link-modal" hidden role="dialog" aria-modal="true" aria-labelledby="map-link-modal-title">
    <div class="share-modal-box map-modal-box">
        <div class="share-modal-head">
            <h3 id="map-link-modal-title">Gắn liên kết Google Maps</h3>
            <button type="button" class="share-modal-close" data-map-modal-close aria-label="Đóng">&times;</button>
        </div>
        <form id="editor-map-link-form" class="datetime-editor-form">
            <label class="field">
                <span>Đường dẫn Google Maps (hỗ trợ link đầy đủ, link rút gọn maps.app.goo.gl hoặc mã nhúng)</span>
                <input type="text"
                       id="editor-map-url-input"
                       name="map_url"
                       required
                       placeholder="https://maps.app.goo.gl/... hoặc https://www.google.com/maps/place/...">
            </label>
            <label class="map-modal-sync-opt">
                <input type="checkbox" id="editor-map-sync-all" checked>
                <span>Cập nhật đồng bộ địa chỉ và bản đồ cho tất cả các mục địa điểm</span>
            </label>
            <p class="map-modal-status" data-map-modal-status>Hệ thống sẽ tự đọc địa chỉ từ liên kết Google Maps, điền vào mục địa chỉ và cập nhật bản đồ hiển thị.</p>
            <div class="share-modal-actions">
                <button type="submit" class="btn btn-primary btn-sm" data-map-modal-submit>Đọc địa chỉ &amp; Cập nhật bản đồ</button>
                <button type="button" class="btn btn-outline btn-sm" data-map-modal-close>Đóng</button>
            </div>
        </form>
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
