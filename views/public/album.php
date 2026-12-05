<?php
/** @var array<string, mixed> $album */
/** @var array<int, array<string, mixed>> $photos */
/** @var array<string, string> $settings */
/** @var callable $e */

use InvitationCard\Services\ImageService;
use InvitationCard\Services\SanitizerService;

$alGroomInit = SanitizerService::extractInitial((string) ($settings['groom_name'] ?? 'Nguyễn Tuấn Kiệt'), 'K');
$alBrideInit = SanitizerService::extractInitial((string) ($settings['bride_name'] ?? 'Nguyễn Thị Thanh Thúy'), 'T');
$tPrefix = (string) ($tenantPrefix ?? '');
$tHome = (string) ($publicHomePath ?? '/thiep-cuoi');
?>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= $e($tHome) ?>" class="monogram-link"><span class="monogram-text"><?= $e($alGroomInit . ' & ' . $alBrideInit) ?></span></a>
        <div class="header-actions">
            <a href="<?= $e($tHome) ?>" class="btn btn-outline btn-sm">Quay lại trang cưới</a>
            <?php if (($settings['album_download_enabled'] ?? '1') === '1' && $photos !== []): ?>
                <a href="<?= $e($tPrefix) ?>/album/<?= $e(rawurlencode((string) $album['slug'])) ?>/zip" class="btn btn-primary btn-sm">Tải cả album (.zip)</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="section">
    <div class="container">
        <div class="section-head">
            <p class="section-kicker">Album ảnh</p>
            <h1><?= $e($album['title']) ?></h1>
            <?php if (!empty($album['description'])): ?>
                <p class="section-desc"><?= $e($album['description']) ?></p>
            <?php endif; ?>
        </div>

        <?php if ($photos !== []): ?>
            <div class="photo-grid" data-lightbox-gallery>
                <?php foreach ($photos as $photo): ?>
                    <?php
                    $thumbUrl = ImageService::url((string) $photo['file_key'], 't', (string) $photo['ext']);
                    $medUrl = ImageService::url((string) $photo['file_key'], 'm', (string) $photo['ext']);
                    ?>
                    <figure class="photo-item">
                        <a href="<?= $e($medUrl) ?>" data-lightbox-item data-caption="<?= $e($photo['caption'] ?: $photo['guest_name']) ?>">
                            <img src="<?= $e($thumbUrl) ?>" alt="<?= $e($photo['caption'] ?: 'Ảnh cưới') ?>" loading="lazy">
                        </a>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-gallery-card">
                <p>Album hiện chưa có hình ảnh nào.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<div class="lightbox" id="ic-lightbox" hidden role="dialog" aria-modal="true">
    <button type="button" class="lb-close" data-lb-close aria-label="Đóng">&times;</button>
    <button type="button" class="lb-nav lb-prev" data-lb-prev aria-label="Ảnh trước">&lsaquo;</button>
    <figure class="lb-figure">
        <img src="" alt="" id="lb-img">
        <figcaption id="lb-caption"></figcaption>
    </figure>
    <button type="button" class="lb-nav lb-next" data-lb-next aria-label="Ảnh tiếp theo">&rsaquo;</button>
</div>
