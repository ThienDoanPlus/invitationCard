<?php
/** @var array<string, string> $settings */
/** @var array<string, mixed>|null $invite */
/** @var array<string, string> $voice */
/** @var array<string, mixed>|null $weddingLunar */
/** @var array<int, array<string, mixed>> $events */
/** @var array<int, array<string, mixed>> $stories */
/** @var array<int, array<string, mixed>> $albums */
/** @var array<int, array<string, mixed>> $photos */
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
/** @var bool $editMode */
/** @var string $baseUrl */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;

$groom = $settings['groom_name'] ?? 'Nguyễn Thiện Đoan';
$bride = $settings['bride_name'] ?? 'Nguyễn Thị Tuyết Anh';
$weddingDate = $settings['wedding_date'] ?? '2026-12-20';
$weddingTime = $settings['wedding_time'] ?? '11:00';
$formattedDate = $weddingDate !== '' ? date('d . m . Y', strtotime($weddingDate)) : '';
$editableAttr = static fn (string $field): string => $editMode
    ? ' data-inline-field="' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . '" contenteditable="true" spellcheck="false"'
    : '';
$showCard = ($settings['invite_card_enabled'] ?? '1') === '1' && (!$editMode || $invite !== null);

$effectLabels = [
    'none' => 'Tắt hiệu ứng',
    'petals' => 'Cánh hoa đào',
    'lotus' => 'Cánh sen hồng',
    'lanterns' => 'Đèn lồng ấm áp',
    'gold' => 'Ánh kim tuyến',
    'snow' => 'Bông tuyết tinh khôi',
    'stars' => 'Sao đêm & sao băng',
    'leaves' => 'Lá vàng mùa thu',
    'bubbles' => 'Bọt sóng biển',
];

$renderSlotControls = static function (string $slot, bool $hasImage) use ($editMode, $e): string {
    if (!$editMode) {
        return '';
    }
    $posBtn = '<button type="button" class="slot-ctrl-btn" data-slot-reposition="' . $e($slot) . '"' . ($hasImage ? '' : ' hidden') . '>Căn chỉnh</button>';
    return '<div class="slot-controls" data-slot-controls="' . $e($slot) . '">'
        . '<button type="button" class="slot-ctrl-btn" data-slot-upload="' . $e($slot) . '">Đổi ảnh</button>'
        . $posBtn
        . '</div>';
};

$heroSlot = $slotImages['hero'] ?? null;
$groomSlot = $slotImages['groom'] ?? null;
$brideSlot = $slotImages['bride'] ?? null;
$eventSlot = $slotImages['event'] ?? null;
$quoteSlot = $slotImages['quote'] ?? null;
$shareUrl = $baseUrl . ($invite && !empty($invite['slug']) ? '/moi/' . (string) $invite['slug'] : '/');
$shareText = 'Trân trọng kính mời đến chung vui trong lễ thành hôn của ' . $groom . ' và ' . $bride . ' (' . $formattedDate . '). Xem thiệp cưới trực tuyến: ' . $shareUrl;
?>

<canvas id="ic-fx-canvas" class="fx-canvas" data-effect="<?= $e($effect) ?>" aria-hidden="true"></canvas>

<?php if ($showCard): ?>
    <?php require __DIR__ . '/invite_card.php'; ?>
<?php endif; ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="#dau-trang" class="monogram-link" aria-label="Đầu trang">
            <span class="monogram-text">Đ &amp; A</span>
        </a>
        <nav class="site-nav" aria-label="Điều hướng chính">
            <a href="#cap-doi">Cặp đôi</a>
            <?php if ($storyEnabled || $editMode): ?>
                <a href="#cau-chuyen"><?= $e($lang->t('Câu Chuyện Tình Yêu')) ?></a>
            <?php endif; ?>
            <a href="#lich-trinh"><?= $e($lang->t('Lịch Trình Sự Kiện')) ?></a>
            <a href="#album"><?= $e($lang->t('Album Ảnh Cưới')) ?></a>
            <?php if (($settings['rsvp_enabled'] ?? '1') === '1'): ?>
                <a href="#xac-nhan"><?= $e($lang->t('Xác Nhận Tham Dự')) ?></a>
            <?php endif; ?>
            <?php if (($settings['gift_enabled'] ?? '1') === '1' && $giftAccounts !== []): ?>
                <a href="#mung-cuoi"><?= $e($lang->t('Hộp Mừng Cưới')) ?></a>
            <?php endif; ?>
        </nav>
        <div class="header-actions">
            <button type="button" class="fx-toggle-btn" id="fx-quick-toggle" title="Bật hoặc tắt hiệu ứng rơi">Hiệu ứng</button>
            <div class="lang-switch" aria-label="Ngôn ngữ">
                <a href="?lang=vi" class="<?= $lang->code() === 'vi' ? 'is-active' : '' ?>">VI</a>
                <a href="?lang=en" class="<?= $lang->code() === 'en' ? 'is-active' : '' ?>">EN</a>
            </div>
            <?php if (!empty($adminUser)): ?>
                <a href="/admin" class="nav-admin-link"><?= $e($lang->t('Quản trị')) ?></a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main id="dau-trang">
    <section class="hero-section">
        <div class="container">
            <div class="hero-banner-slot media-slot <?= !empty($heroSlot['url']) ? 'has-image' : '' ?>" data-slot-box="hero">
                <?php if (!empty($heroSlot['url'])): ?>
                    <img src="<?= $e($heroSlot['url']) ?>"
                         alt="Ảnh bìa lễ cưới"
                         style="object-position: <?= (int) ($heroSlot['pos_x'] ?? 50) ?>% <?= (int) ($heroSlot['pos_y'] ?? 50) ?>%"
                         data-slot-img="hero">
                <?php else: ?>
                    <div class="slot-placeholder-hero" data-slot-placeholder="hero">
                        <svg viewBox="0 0 240 40" width="220" height="36" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                            <line x1="0" y1="20" x2="90" y2="20" opacity="0.5"/>
                            <polygon points="120,6 134,20 120,34 106,20"/>
                            <circle cx="120" cy="20" r="4" fill="currentColor"/>
                            <line x1="150" y1="20" x2="240" y2="20" opacity="0.5"/>
                        </svg>
                        <?php if ($editMode): ?>
                            <p class="slot-hint">Bấm "Đổi ảnh" để tải ảnh bìa lễ cưới lên khung này</p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?= $renderSlotControls('hero', !empty($heroSlot['url'])) ?>
            </div>
        </div>

        <p class="hero-eyebrow"><?= $e($lang->t('Lễ Thành Hôn')) ?></p>

        <?php if ($invite !== null): ?>
            <p class="hero-personalized-tag"><?= $e($voice['greeting']) ?></p>
        <?php endif; ?>

        <h1 class="hero-names">
            <span class="name-groom"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></span>
            <span class="name-amp" aria-hidden="true">&amp;</span>
            <span class="name-bride"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></span>
        </h1>

        <p class="hero-subtitle"<?= $editableAttr('hero_subtitle') ?>><?= $e($settings['hero_subtitle'] ?? '') ?></p>

        <div class="hero-date-block">
            <span class="hero-date-main"><?= $e($formattedDate) ?> | <?= $e($weddingTime) ?></span>
            <?php if ($weddingLunar !== null): ?>
                <span class="hero-date-lunar">Nhằm <?= $e($weddingLunar['formatted']) ?> (Âm lịch)</span>
            <?php endif; ?>
        </div>

        <div class="countdown-grid" data-countdown="<?= $e($weddingDate . 'T' . $weddingTime . ':00+07:00') ?>" aria-label="Đếm ngược ngày cưới">
            <div class="cd-box"><strong data-cd="days">00</strong><span><?= $e($lang->t('Ngày')) ?></span></div>
            <div class="cd-box"><strong data-cd="hours">00</strong><span><?= $e($lang->t('Giờ')) ?></span></div>
            <div class="cd-box"><strong data-cd="minutes">00</strong><span><?= $e($lang->t('Phút')) ?></span></div>
            <div class="cd-box"><strong data-cd="seconds">00</strong><span><?= $e($lang->t('Giây')) ?></span></div>
        </div>

        <div class="hero-cta-row">
            <?php if (($settings['rsvp_enabled'] ?? '1') === '1'): ?>
                <a href="#xac-nhan" class="btn btn-primary"><?= $e($lang->t('Xác Nhận Tham Dự')) ?></a>
            <?php endif; ?>
            <?php if (($settings['gift_enabled'] ?? '1') === '1' && $giftAccounts !== []): ?>
                <a href="#mung-cuoi" class="btn btn-outline"><?= $e($lang->t('Hộp Mừng Cưới')) ?></a>
            <?php endif; ?>
            <?php if ($showCard): ?>
                <button type="button" class="btn btn-ghost" data-reopen-card><?= $e($lang->t('Mở Thiệp Mời')) ?></button>
            <?php endif; ?>
        </div>
    </section>

    <section id="cap-doi" class="section couple-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Nhân vật chính</p>
                <h2>Cô dâu &amp; Chú rể</h2>
            </div>

            <div class="couple-grid">
                <article class="person-card">
                    <div class="person-photo-slot media-slot <?= !empty($groomSlot['url']) ? 'has-image' : '' ?>" data-slot-box="groom">
                        <?php if (!empty($groomSlot['url'])): ?>
                            <img src="<?= $e($groomSlot['url']) ?>"
                                 alt="Ảnh chú rể"
                                 style="object-position: <?= (int) ($groomSlot['pos_x'] ?? 50) ?>% <?= (int) ($groomSlot['pos_y'] ?? 50) ?>%"
                                 data-slot-img="groom">
                        <?php else: ?>
                            <div class="person-monogram" data-slot-placeholder="groom" aria-hidden="true">Đ</div>
                        <?php endif; ?>
                        <?= $renderSlotControls('groom', !empty($groomSlot['url'])) ?>
                    </div>
                    <p class="person-role">Nhà trai | Chú rể</p>
                    <h3 class="person-name"<?= $editableAttr('groom_name') ?>><?= $e($groom) ?></h3>
                    <p class="person-parents"<?= $editableAttr('groom_parents') ?>><?= $e($settings['groom_parents'] ?? '') ?></p>
                    <p class="person-bio"<?= $editableAttr('groom_bio') ?>><?= $e($settings['groom_bio'] ?? '') ?></p>
                </article>

                <article class="person-card">
                    <div class="person-photo-slot media-slot <?= !empty($brideSlot['url']) ? 'has-image' : '' ?>" data-slot-box="bride">
                        <?php if (!empty($brideSlot['url'])): ?>
                            <img src="<?= $e($brideSlot['url']) ?>"
                                 alt="Ảnh cô dâu"
                                 style="object-position: <?= (int) ($brideSlot['pos_x'] ?? 50) ?>% <?= (int) ($brideSlot['pos_y'] ?? 50) ?>%"
                                 data-slot-img="bride">
                        <?php else: ?>
                            <div class="person-monogram" data-slot-placeholder="bride" aria-hidden="true">A</div>
                        <?php endif; ?>
                        <?= $renderSlotControls('bride', !empty($brideSlot['url'])) ?>
                    </div>
                    <p class="person-role">Nhà gái | Cô dâu</p>
                    <h3 class="person-name"<?= $editableAttr('bride_name') ?>><?= $e($bride) ?></h3>
                    <p class="person-parents"<?= $editableAttr('bride_parents') ?>><?= $e($settings['bride_parents'] ?? '') ?></p>
                    <p class="person-bio"<?= $editableAttr('bride_bio') ?>><?= $e($settings['bride_bio'] ?? '') ?></p>
                </article>
            </div>
        </div>
    </section>

    <?php if ($storyEnabled || $editMode): ?>
    <section id="cau-chuyen" class="section story-section reveal <?= !$storyEnabled ? 'is-section-hidden-guest' : '' ?>">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Hành trình đồng hành</p>
                <h2><?= $e($lang->t('Câu Chuyện Tình Yêu')) ?></h2>
            </div>

            <?php if ($editMode): ?>
                <div class="inline-section-bar">
                    <label class="inline-toggle-label">
                        <input type="checkbox" id="editor-story-toggle" <?= $storyEnabled ? 'checked' : '' ?>>
                        <span>Hiện mục Chuyện tình yêu cho khách</span>
                    </label>
                    <span class="inline-toggle-hint" id="editor-story-hint">
                        <?= $storyEnabled ? 'Mục đang hiển thị công khai.' : 'Mục đang ẩn — khách sẽ không thấy.' ?>
                    </span>
                </div>
            <?php endif; ?>

            <div class="timeline" id="story-timeline">
                <?php foreach ($stories as $idx => $story): ?>
                    <?php $stSlot = 'story:' . $idx; ?>
                    <article class="timeline-item"
                             data-story-item
                             data-file-key="<?= $e($story['file_key'] ?? '') ?>"
                             data-ext="<?= $e($story['ext'] ?? 'jpg') ?>"
                             data-pos-x="<?= (int) ($story['pos_x'] ?? 50) ?>"
                             data-pos-y="<?= (int) ($story['pos_y'] ?? 50) ?>">
                        <div class="timeline-left">
                            <div class="timeline-year" <?= $editMode ? 'contenteditable="true" data-story-field="year"' : '' ?>><?= $e($story['year'] ?? '') ?></div>
                            <?php if (!empty($story['url']) || $editMode): ?>
                                <div class="story-photo-slot media-slot <?= !empty($story['url']) ? 'has-image' : '' ?>" data-slot-box="<?= $e($stSlot) ?>">
                                    <?php if (!empty($story['url'])): ?>
                                        <img src="<?= $e($story['url']) ?>"
                                             alt="Ảnh cột mốc"
                                             style="object-position: <?= (int) ($story['pos_x'] ?? 50) ?>% <?= (int) ($story['pos_y'] ?? 50) ?>%"
                                             data-slot-img="<?= $e($stSlot) ?>">
                                    <?php else: ?>
                                        <div class="story-photo-empty" data-slot-placeholder="<?= $e($stSlot) ?>">Chưa có ảnh</div>
                                    <?php endif; ?>
                                    <?= $renderSlotControls($stSlot, !empty($story['url'])) ?>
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
                    <button type="button" class="btn btn-outline btn-sm" id="editor-add-story">+ Thêm cột mốc</button>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>

    <section id="lich-trinh" class="section events-section reveal">
        <div class="container">
            <?php if (!empty($eventSlot['url']) || $editMode): ?>
                <div class="feature-banner-slot media-slot <?= !empty($eventSlot['url']) ? 'has-image' : '' ?>" data-slot-box="event">
                    <?php if (!empty($eventSlot['url'])): ?>
                        <img src="<?= $e($eventSlot['url']) ?>"
                             alt="Ảnh lễ thành hôn"
                             style="object-position: <?= (int) ($eventSlot['pos_x'] ?? 50) ?>% <?= (int) ($eventSlot['pos_y'] ?? 50) ?>%"
                             data-slot-img="event">
                    <?php else: ?>
                        <div class="slot-placeholder-banner" data-slot-placeholder="event">
                            Ảnh trang trí khu vực Lễ thành hôn (bấm "Đổi ảnh" để tải lên)
                        </div>
                    <?php endif; ?>
                    <?= $renderSlotControls('event', !empty($eventSlot['url'])) ?>
                </div>
            <?php endif; ?>

            <div class="section-head">
                <p class="section-kicker">Thời gian và địa điểm</p>
                <h2><?= $e($lang->t('Lịch Trình Sự Kiện')) ?></h2>
            </div>

            <div class="events-grid" id="events-grid">
                <?php foreach ($events as $ev): ?>
                    <article class="event-card"
                             data-event-item
                             data-ev-date="<?= $e($ev['date'] ?? '') ?>"
                             data-ev-time="<?= $e($ev['time'] ?? '') ?>"
                             data-ev-end="<?= $e($ev['end_time'] ?? '') ?>"
                             data-ev-map="<?= $e($ev['map_url'] ?? '') ?>">
                        <p class="event-time">
                            <span <?= $editMode ? 'contenteditable="true" data-ev-field="time"' : '' ?>><?= $e($ev['time'] ?? '') ?></span>
                            <?php if (!empty($ev['date'])): ?>
                                | <span <?= $editMode ? 'contenteditable="true" data-ev-field="date"' : '' ?>><?= $e($ev['date']) ?></span>
                            <?php endif; ?>
                        </p>
                        <h3 <?= $editMode ? 'contenteditable="true" data-ev-field="title"' : '' ?>><?= $e($ev['title'] ?? '') ?></h3>
                        <?php if (!empty($ev['lunar']['formatted'])): ?>
                            <p class="event-lunar">Âm lịch: <?= $e($ev['lunar']['formatted']) ?></p>
                        <?php endif; ?>
                        <p class="event-venue" <?= $editMode ? 'contenteditable="true" data-ev-field="venue"' : '' ?>><?= $e($ev['venue'] ?? '') ?></p>
                        <p class="event-address" <?= $editMode ? 'contenteditable="true" data-ev-field="address"' : '' ?>><?= $e($ev['address'] ?? '') ?></p>
                        <?php if (!empty($ev['dress_code']) || $editMode): ?>
                            <p class="event-dress">
                                Trang phục gợi ý:
                                <span <?= $editMode ? 'contenteditable="true" data-ev-field="dress_code"' : '' ?>><?= $e($ev['dress_code'] ?? 'Trang phục lịch sự') ?></span>
                            </p>
                        <?php endif; ?>

                        <div class="event-actions">
                            <?php if (!empty($ev['map_url'])): ?>
                                <a href="<?= $e($ev['map_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" data-ev-map-link>
                                    <?= $e($lang->t('Chỉ đường bản đồ')) ?>
                                </a>
                            <?php endif; ?>
                            <a href="/calendar/<?= $e(rawurlencode((string) ($ev['id'] ?? 'su-kien-1'))) ?>" class="btn btn-ghost btn-sm">
                                Tải lịch (.ics)
                            </a>
                            <a href="<?= $e($ev['google_cal']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-sm">
                                Google Calendar
                            </a>
                        </div>

                        <?php if ($editMode): ?>
                            <div class="item-inline-actions">
                                <button type="button" class="btn btn-outline btn-xs" data-ev-edit-map>Link bản đồ riêng</button>
                                <button type="button" class="btn btn-danger btn-xs" data-ev-delete>Xóa địa điểm</button>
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

    <section class="section quote-banner-section reveal">
        <div class="container">
            <?php if (!empty($quoteSlot['url']) || $editMode): ?>
                <div class="feature-banner-slot media-slot <?= !empty($quoteSlot['url']) ? 'has-image' : '' ?>" data-slot-box="quote">
                    <?php if (!empty($quoteSlot['url'])): ?>
                        <img src="<?= $e($quoteSlot['url']) ?>"
                             alt="Ảnh trích dẫn"
                             style="object-position: <?= (int) ($quoteSlot['pos_x'] ?? 50) ?>% <?= (int) ($quoteSlot['pos_y'] ?? 50) ?>%"
                             data-slot-img="quote">
                    <?php else: ?>
                        <div class="slot-placeholder-banner" data-slot-placeholder="quote">
                            Ảnh kỷ niệm nổi bật (bấm "Đổi ảnh" để tải lên)
                        </div>
                    <?php endif; ?>
                    <?= $renderSlotControls('quote', !empty($quoteSlot['url'])) ?>
                </div>
            <?php endif; ?>

            <blockquote class="opening-quote"<?= $editableAttr('opening_quote') ?>>
                <?= $e($settings['opening_quote'] ?? '') ?>
            </blockquote>
        </div>
    </section>

    <section id="album" class="section gallery-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Lưu giữ khoảnh khắc</p>
                <h2><?= $e($lang->t('Album Ảnh Cưới')) ?></h2>
            </div>

            <?php if ($albums !== []): ?>
                <div class="album-pills">
                    <?php foreach ($albums as $al): ?>
                        <a href="/album/<?= $e(rawurlencode((string) $al['slug'])) ?>" class="album-pill">
                            <span><?= $e($al['title']) ?></span>
                            <small><?= (int) $al['photo_count'] ?> ảnh</small>
                        </a>
                    <?php endforeach; ?>
                    <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                        <a href="/gui-anh" class="album-pill album-pill-accent"><?= $e($lang->t('Gửi Ảnh Kỷ Niệm')) ?></a>
                    <?php endif; ?>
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
                    <p>Bộ ảnh cưới đang được cập nhật. Khách mời có thể chia sẻ những bức ảnh kỷ niệm đẹp trong ngày lễ.</p>
                    <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                        <a href="/gui-anh" class="btn btn-outline btn-sm"><?= $e($lang->t('Gửi Ảnh Kỷ Niệm')) ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($editMode): ?>
                <div class="inline-add-wrap">
                    <input type="file" id="editor-album-input" accept="image/jpeg,image/png,image/webp,image/gif" multiple hidden>
                    <button type="button" class="btn btn-outline btn-sm" id="editor-album-add">+ Thêm ảnh vào album</button>
                    <p class="inline-hint-note">Ảnh tải lên sẽ hiển thị ngay cho khách mời.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (($settings['rsvp_enabled'] ?? '1') === '1'): ?>
    <section id="xac-nhan" class="section rsvp-section reveal">
        <div class="container container-narrow">
            <div class="section-head">
                <p class="section-kicker">Phản hồi tham dự</p>
                <h2><?= $e($lang->t('Xác Nhận Tham Dự')) ?></h2>
                <p class="section-desc">Phản hồi sớm giúp gia đình chuẩn bị vị trí bàn tiệc và thực đơn chu đáo nhất.</p>
            </div>

            <form method="post" action="/xac-nhan" class="card-panel rsvp-form" data-ajax-form="rsvp">
                <?= $csrf() ?>
                <input type="hidden" name="invite_id" value="<?= $invite ? (int) $invite['id'] : 0 ?>">
                <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">

                <?php if ($invite !== null): ?>
                    <div class="invite-identity-box">
                        <span>Thiệp mời dành riêng cho:</span>
                        <strong><?= $e($voice['display_name']) ?></strong>
                    </div>
                <?php else: ?>
                    <div class="form-row-2">
                        <label class="field">
                            <span>Họ và tên</span>
                            <input type="text" name="name" required maxlength="80" placeholder="Nhập họ tên của bạn">
                        </label>
                        <label class="field">
                            <span>Số điện thoại (tùy chọn)</span>
                            <input type="tel" name="phone" maxlength="24" placeholder="Ví dụ: 09xx xxx xxx">
                        </label>
                    </div>
                    <label class="field">
                        <span>Bạn là khách mời phía</span>
                        <select name="side">
                            <option value="groom">Nhà Trai (<?= $e($groom) ?>)</option>
                            <option value="bride">Nhà Gái (<?= $e($bride) ?>)</option>
                        </select>
                    </label>
                <?php endif; ?>

                <div class="rsvp-choice-group" role="radiogroup" aria-label="Trạng thái tham dự">
                    <label class="choice-pill">
                        <input type="radio" name="status" value="yes" <?= ($invite['status'] ?? 'yes') !== 'no' ? 'checked' : '' ?>>
                        <span><?= $e($lang->t('Sẽ tham dự')) ?></span>
                    </label>
                    <label class="choice-pill">
                        <input type="radio" name="status" value="no" <?= ($invite['status'] ?? '') === 'no' ? 'checked' : '' ?>>
                        <span><?= $e($lang->t('Rất tiếc không thể tham dự')) ?></span>
                    </label>
                </div>

                <div class="form-row-3" data-rsvp-attend-fields>
                    <label class="field">
                        <span><?= $e($lang->t('Số lượng khách')) ?></span>
                        <select name="guests">
                            <?php $curGuests = (int) ($invite['guests'] ?? 1); ?>
                            <?php for ($g = 1; $g <= 10; $g++): ?>
                                <option value="<?= $g ?>" <?= $curGuests === $g ? 'selected' : '' ?>><?= $g ?> người</option>
                            <?php endfor; ?>
                        </select>
                    </label>
                    <label class="field">
                        <span><?= $e($lang->t('Buổi lễ tham dự')) ?></span>
                        <select name="event_choice">
                            <option value="both" <?= ($invite['event_choice'] ?? 'both') === 'both' ? 'selected' : '' ?>><?= $e($lang->t('Cả hai buổi lễ')) ?></option>
                            <option value="groom" <?= ($invite['event_choice'] ?? '') === 'groom' ? 'selected' : '' ?>><?= $e($lang->t('Tiệc Nhà Trai')) ?></option>
                            <option value="bride" <?= ($invite['event_choice'] ?? '') === 'bride' ? 'selected' : '' ?>><?= $e($lang->t('Tiệc Nhà Gái')) ?></option>
                        </select>
                    </label>
                    <label class="field">
                        <span><?= $e($lang->t('Yêu cầu ẩm thực')) ?></span>
                        <select name="dietary">
                            <option value="normal" <?= ($invite['dietary'] ?? 'normal') === 'normal' ? 'selected' : '' ?>><?= $e($lang->t('Thực đơn tiêu chuẩn')) ?></option>
                            <option value="vegetarian" <?= ($invite['dietary'] ?? '') === 'vegetarian' ? 'selected' : '' ?>><?= $e($lang->t('Thực đơn ăn chay')) ?></option>
                            <option value="allergy" <?= ($invite['dietary'] ?? '') === 'allergy' ? 'selected' : '' ?>><?= $e($lang->t('Có ghi chú dị ứng')) ?></option>
                        </select>
                    </label>
                </div>

                <label class="field">
                    <span>Ghi chú thêm hoặc lời nhắn gửi cô dâu, chú rể</span>
                    <textarea name="message" rows="3" maxlength="400" placeholder="Ví dụ: Chúc hai bạn trăm năm hạnh phúc..."><?= $e($invite['rsvp_message'] ?? '') ?></textarea>
                </label>

                <button type="submit" class="btn btn-primary btn-block"><?= $e($lang->t('Gửi Xác Nhận')) ?></button>
                <p class="form-feedback" data-form-feedback hidden></p>
            </form>
        </div>
    </section>
    <?php endif; ?>

    <?php if (($settings['gift_enabled'] ?? '1') === '1' && $giftAccounts !== []): ?>
    <section id="mung-cuoi" class="section gift-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Gửi trao yêu thương</p>
                <h2<?= $editableAttr('gift_title') ?>><?= $e($settings['gift_title'] ?? 'Hộp Mừng Cưới') ?></h2>
                <p class="section-desc"<?= $editableAttr('gift_note') ?>><?= $e($settings['gift_note'] ?? '') ?></p>
            </div>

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
                                <?= $e($lang->t('Sao chép số tài khoản')) ?>
                            </button>
                            <?php if ($acc['qr_image'] !== ''): ?>
                                <a href="<?= $e($acc['qr_image']) ?>" download="VietQR-<?= $e($acc['account']) ?>.jpg" class="btn btn-outline btn-sm">
                                    <?= $e($lang->t('Tải ảnh mã QR')) ?>
                                </a>
                            <?php endif; ?>
                        </div>

                        <details class="gift-customizer">
                            <summary>Tùy chỉnh số tiền và lời chúc vào mã VietQR</summary>
                            <div class="gift-customizer-body">
                                <div class="amount-chips">
                                    <button type="button" data-amount-chip="500000">500.000 đ</button>
                                    <button type="button" data-amount-chip="1000000">1.000.000 đ</button>
                                    <button type="button" data-amount-chip="2000000">2.000.000 đ</button>
                                    <button type="button" data-amount-chip="0">Tự nhập trên app</button>
                                </div>
                                <div class="form-row-2">
                                    <label class="field">
                                        <span>Số tiền (VNĐ)</span>
                                        <input type="number" min="0" step="50000" placeholder="0" data-qr-amount>
                                    </label>
                                    <label class="field">
                                        <span>Nội dung chuyển khoản</span>
                                        <input type="text" maxlength="50" placeholder="Chuc mung hanh phuc Doan Anh" data-qr-note>
                                    </label>
                                </div>
                                <button type="button" class="btn btn-outline btn-sm btn-block" data-generate-qr>Tạo mã VietQR động</button>
                            </div>
                        </details>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if (($settings['wishes_enabled'] ?? '1') === '1'): ?>
    <section id="loi-chuc" class="section wishes-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Lưu bút ngày vui</p>
                <h2><?= $e($lang->t('Sổ Lời Chúc')) ?></h2>
            </div>

            <div class="wishes-layout">
                <form method="post" action="/loi-chuc" class="card-panel wish-form" data-ajax-form="wish">
                    <?= $csrf() ?>
                    <input type="text" name="website_hp" value="" class="hp-field" tabindex="-1" autocomplete="off">
                    <label class="field">
                        <span>Tên của bạn</span>
                        <input type="text" name="name" required maxlength="80" value="<?= $invite ? $e($voice['display_name']) : '' ?>" placeholder="Nhập tên của bạn">
                    </label>
                    <label class="field">
                        <span>Mối quan hệ (tùy chọn)</span>
                        <input type="text" name="relation" maxlength="60" placeholder="Ví dụ: Bạn đại học, Đồng nghiệp, Người thân">
                    </label>
                    <label class="field">
                        <span>Lời chúc phúc</span>
                        <textarea name="message" required rows="4" maxlength="600" placeholder="Gửi lời chúc tới Nguyễn Thiện Đoan và Nguyễn Thị Tuyết Anh..."></textarea>
                    </label>
                    <button type="submit" class="btn btn-primary btn-block"><?= $e($lang->t('Gửi Lời Chúc')) ?></button>
                    <p class="form-feedback" data-form-feedback hidden></p>
                </form>

                <div class="wishes-list" id="wishes-list">
                    <?php foreach ($wishes as $w): ?>
                        <article class="wish-card">
                            <div class="wish-header">
                                <strong><?= $e($w['name']) ?></strong>
                                <?php if (!empty($w['relation'])): ?>
                                    <span class="wish-relation"><?= $e($w['relation']) ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="wish-body"><?= nl2br($e($w['message'])) ?></p>
                            <time class="wish-time"><?= $e(date('d/m/Y H:i', strtotime((string) $w['created_at']))) ?></time>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<footer class="site-footer <?= $editMode ? 'has-editor-dock' : '' ?>">
    <div class="container">
        <p class="footer-names"><?= $e($groom) ?> &amp; <?= $e($bride) ?></p>
        <p class="footer-closing"<?= $editableAttr('closing_note') ?>><?= $e($settings['closing_note'] ?? '') ?></p>
        <div class="footer-links">
            <?php if (($settings['slideshow_enabled'] ?? '1') === '1'): ?>
                <a href="/trinh-chieu"><?= $e($lang->t('Trình chiếu')) ?></a>
            <?php endif; ?>
            <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                <a href="/gui-anh"><?= $e($lang->t('Gửi Ảnh Kỷ Niệm')) ?></a>
            <?php endif; ?>
            <a href="/admin"><?= $e($lang->t('Quản trị')) ?></a>
        </div>
    </div>
</footer>

<?php if ($editMode): ?>
<input type="file" id="editor-slot-input" accept="image/jpeg,image/png,image/webp,image/gif" hidden>

<div class="editor-dock" role="region" aria-label="Thanh tùy chỉnh trực tiếp trang cưới">
    <div class="editor-dock-top">
        <div class="dock-status">
            <?php $isPub = ($settings['is_published'] ?? '1') === '1'; ?>
            <button type="button" class="dock-pub-btn <?= $isPub ? 'is-live' : '' ?>" id="editor-publish-toggle" data-published="<?= $isPub ? '1' : '0' ?>">
                <?= $isPub ? 'Khách đang xem bản này' : 'Cho khách xem' ?>
            </button>
            <span class="dock-tip">Chạm vào chữ hoặc ảnh có khung viền để sửa trực tiếp — tự động lưu</span>
        </div>
        <div class="dock-actions">
            <?php if ($checklistSummary !== null): ?>
                <a href="/admin/checklist" class="dock-pill-link">Việc cần làm (<?= $checklistSummary['done'] ?>/<?= $checklistSummary['total'] ?>)</a>
            <?php endif; ?>
            <label class="dock-select">
                <span>Hiệu ứng</span>
                <select id="editor-effect-select">
                    <?php foreach ($effectLabels as $efKey => $efLabel): ?>
                        <option value="<?= $e($efKey) ?>" <?= $effect === $efKey ? 'selected' : '' ?>><?= $e($efLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="dock-select">
                <span>Kiểu thiệp</span>
                <select id="editor-card-select">
                    <?php foreach ($cardStyles as $cKey => $cLabel): ?>
                        <option value="<?= $e($cKey) ?>" <?= $cardStyle === $cKey ? 'selected' : '' ?>><?= $e($cLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <a href="<?= $e($currentPath) ?>?preview=guest" class="dock-pill-link">Xem như khách</a>
            <a href="/admin" class="dock-pill-link">Quản trị</a>
            <button type="button" class="btn btn-primary btn-xs" id="editor-open-share">Gửi cho khách</button>
        </div>
    </div>

    <div class="editor-theme-strip" role="listbox" aria-label="Chọn giao diện trang cưới">
        <?php foreach ($themes as $tKey => $tInfo): ?>
            <button type="button"
                    class="theme-chip <?= $theme === $tKey ? 'is-active' : '' ?>"
                    data-theme-pick="<?= $e($tKey) ?>"
                    data-default-effect="<?= $e($tInfo['default_effect'] ?? 'none') ?>">
                <?php if (!empty($tInfo['badge'])): ?>
                    <span class="theme-badge"><?= $e($tInfo['badge']) ?></span>
                <?php endif; ?>
                <span class="theme-swatch" style="background: <?= $e($tInfo['accent']) ?>"></span>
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

<?php if (!empty($settings['music_file'])): ?>
<div class="music-fab <?= $editMode ? 'has-editor-dock' : '' ?>">
    <audio id="wedding-audio" loop preload="none" src="/media/audio/<?= $e(rawurlencode((string) $settings['music_file'])) ?>"></audio>
    <button type="button" id="music-toggle" class="music-btn" aria-pressed="false" title="<?= $e($settings['music_title'] ?? 'Nhạc nền') ?>">
        <span data-music-label><?= $e($lang->t('Bật nhạc nền')) ?></span>
    </button>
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
