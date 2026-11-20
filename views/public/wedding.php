<?php
/** @var array<string, string> $settings */
/** @var array<string, mixed>|null $invite */
/** @var array<string, string> $voice */
/** @var array<string, mixed>|null $weddingLunar */
/** @var array<int, array<string, mixed>> $events */
/** @var array<int, array<string, string>> $stories */
/** @var array<int, array<string, mixed>> $albums */
/** @var array<int, array<string, mixed>> $photos */
/** @var array<int, array<string, mixed>> $wishes */
/** @var array<int, array<string, string>> $giftAccounts */
/** @var array<string, array<string, string>> $themes */
/** @var array<string, string> $cardStyles */
/** @var string $theme */
/** @var string $cardStyle */
/** @var bool $editMode */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;

$groom = $settings['groom_name'] ?? 'Nguyễn Thiện Đoan';
$bride = $settings['bride_name'] ?? 'Nguyễn Thị Tuyết Anh';
$weddingDate = $settings['wedding_date'] ?? '2026-12-20';
$weddingTime = $settings['wedding_time'] ?? '11:00';
$formattedDate = $weddingDate !== '' ? date('d . m . Y', strtotime($weddingDate)) : '';
$editableAttr = static fn (string $field): string => $editMode ? ' data-inline-field="' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . '" contenteditable="true" spellcheck="false"' : '';
$showCard = ($settings['invite_card_enabled'] ?? '1') === '1' && (!$editMode || $invite !== null);
?>

<?php if ($showCard): ?>
    <?php require __DIR__ . '/invite_card.php'; ?>
<?php endif; ?>

<?php if ($editMode): ?>
<div class="editor-bar" role="region" aria-label="Thanh chỉnh sửa nhanh">
    <div class="editor-bar-inner">
        <span class="editor-badge">Chế độ chỉnh sửa trực tiếp (Bấm vào chữ có viền đứt để sửa)</span>
        <div class="editor-controls">
            <label class="editor-select-wrap">
                <span>Giao diện</span>
                <select id="editor-theme-select">
                    <?php foreach ($themes as $tKey => $tInfo): ?>
                        <option value="<?= $e($tKey) ?>" <?= $theme === $tKey ? 'selected' : '' ?>>
                            <?= $e($tInfo['name']) ?> (<?= $e($tInfo['category']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="editor-select-wrap">
                <span>Kiểu thiệp</span>
                <select id="editor-card-select">
                    <?php foreach ($cardStyles as $cKey => $cLabel): ?>
                        <option value="<?= $e($cKey) ?>" <?= $cardStyle === $cKey ? 'selected' : '' ?>>
                            <?= $e($cLabel) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="button" class="btn btn-primary btn-sm" id="editor-save-appearance">Lưu giao diện</button>
            <a href="<?= $e($currentPath) ?>?preview=guest" class="btn btn-outline btn-sm">Xem như khách</a>
            <a href="/admin" class="btn btn-outline btn-sm">Vào quản trị</a>
        </div>
    </div>
</div>
<?php endif; ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="#dau-trang" class="monogram-link" aria-label="Đầu trang">
            <span class="monogram-text">Đ &amp; A</span>
        </a>
        <nav class="site-nav" aria-label="Điều hướng chính">
            <a href="#cau-chuyen"><?= $e($lang->t('Câu Chuyện Tình Yêu')) ?></a>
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
        <div class="hero-ornament" aria-hidden="true">
            <svg viewBox="0 0 240 40" width="220" height="36" fill="none" stroke="currentColor" stroke-width="1">
                <line x1="0" y1="20" x2="90" y2="20" opacity="0.5"/>
                <polygon points="120,6 134,20 120,34 106,20"/>
                <circle cx="120" cy="20" r="4" fill="currentColor"/>
                <line x1="150" y1="20" x2="240" y2="20" opacity="0.5"/>
            </svg>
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
            <span class="hero-date-main"><?= $e($formattedDate) ?></span>
            <?php if ($weddingLunar !== null): ?>
                <span class="hero-date-lunar">Âm lịch: <?= $e($weddingLunar['formatted']) ?></span>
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

    <section class="section couple-section reveal">
        <div class="container">
            <blockquote class="opening-quote"<?= $editableAttr('opening_quote') ?>>
                <?= $e($settings['opening_quote'] ?? '') ?>
            </blockquote>

            <div class="couple-grid">
                <article class="person-card">
                    <div class="person-monogram" aria-hidden="true">Đ</div>
                    <p class="person-role">Chú rể</p>
                    <h2 class="person-name"><?= $e($groom) ?></h2>
                    <p class="person-parents"<?= $editableAttr('groom_parents') ?>><?= $e($settings['groom_parents'] ?? '') ?></p>
                    <p class="person-bio"<?= $editableAttr('groom_bio') ?>><?= $e($settings['groom_bio'] ?? '') ?></p>
                </article>

                <article class="person-card">
                    <div class="person-monogram" aria-hidden="true">A</div>
                    <p class="person-role">Cô dâu</p>
                    <h2 class="person-name"><?= $e($bride) ?></h2>
                    <p class="person-parents"<?= $editableAttr('bride_parents') ?>><?= $e($settings['bride_parents'] ?? '') ?></p>
                    <p class="person-bio"<?= $editableAttr('bride_bio') ?>><?= $e($settings['bride_bio'] ?? '') ?></p>
                </article>
            </div>
        </div>
    </section>

    <?php if ($stories !== []): ?>
    <section id="cau-chuyen" class="section story-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Hành trình đồng hành</p>
                <h2><?= $e($lang->t('Câu Chuyện Tình Yêu')) ?></h2>
            </div>

            <div class="timeline">
                <?php foreach ($stories as $story): ?>
                    <article class="timeline-item">
                        <div class="timeline-year"><?= $e($story['year'] ?? '') ?></div>
                        <div class="timeline-body">
                            <h3><?= $e($story['title'] ?? '') ?></h3>
                            <p><?= $e($story['content'] ?? '') ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($events !== []): ?>
    <section id="lich-trinh" class="section events-section reveal">
        <div class="container">
            <div class="section-head">
                <p class="section-kicker">Thời gian và địa điểm</p>
                <h2><?= $e($lang->t('Lịch Trình Sự Kiện')) ?></h2>
            </div>

            <div class="events-grid">
                <?php foreach ($events as $ev): ?>
                    <article class="event-card">
                        <p class="event-time">
                            <?= $e($ev['time'] ?? '') ?><?= !empty($ev['end_time']) ? ' - ' . $e($ev['end_time']) : '' ?>
                            <?php if (!empty($ev['date'])): ?>
                                | <?= $e(date('d/m/Y', strtotime((string) $ev['date']))) ?>
                            <?php endif; ?>
                        </p>
                        <h3><?= $e($ev['title'] ?? '') ?></h3>
                        <?php if (!empty($ev['lunar']['formatted'])): ?>
                            <p class="event-lunar">Âm lịch: <?= $e($ev['lunar']['formatted']) ?></p>
                        <?php endif; ?>
                        <p class="event-venue"><?= $e($ev['venue'] ?? '') ?></p>
                        <p class="event-address"><?= $e($ev['address'] ?? '') ?></p>
                        <?php if (!empty($ev['dress_code'])): ?>
                            <p class="event-dress">Trang phục gợi ý: <?= $e($ev['dress_code']) ?></p>
                        <?php endif; ?>

                        <div class="event-actions">
                            <?php if (!empty($ev['map_url'])): ?>
                                <a href="<?= $e($ev['map_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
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
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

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

            <?php if ($photos !== []): ?>
                <div class="photo-grid" data-lightbox-gallery>
                    <?php foreach ($photos as $photo): ?>
                        <?php
                        $thumbUrl = ImageService::url((string) $photo['file_key'], 't', (string) $photo['ext']);
                        $medUrl = ImageService::url((string) $photo['file_key'], 'm', (string) $photo['ext']);
                        ?>
                        <figure class="photo-item">
                            <a href="<?= $e($medUrl) ?>" data-lightbox-item data-caption="<?= $e($photo['caption'] ?: $photo['guest_name']) ?>">
                                <img src="<?= $e($thumbUrl) ?>" alt="<?= $e($photo['caption'] ?: 'Ảnh cưới') ?>" loading="lazy" decoding="async">
                            </a>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-gallery-card">
                    <p>Bộ ảnh cưới đang được cập nhật. Khách mời có thể chia sẻ những bức ảnh kỷ niệm đẹp trong ngày lễ.</p>
                    <?php if (($settings['guest_upload_enabled'] ?? '1') === '1'): ?>
                        <a href="/gui-anh" class="btn btn-outline btn-sm"><?= $e($lang->t('Gửi Ảnh Kỷ Niệm')) ?></a>
                    <?php endif; ?>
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
                            <option value="groom">Nhà Trai (Nguyễn Thiện Đoan)</option>
                            <option value="bride">Nhà Gái (Nguyễn Thị Tuyết Anh)</option>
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

<footer class="site-footer">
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

<?php if (!empty($settings['music_file'])): ?>
<div class="music-fab">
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
