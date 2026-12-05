<?php
/** @var bool $enabled */
/** @var array<int, array<string, mixed>> $recentPhotos */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;
use InvitationCard\Services\SanitizerService;

$upGroomInit = SanitizerService::extractInitial((string) ($settings['groom_name'] ?? 'Nguyễn Tuấn Kiệt'), 'K');
$upBrideInit = SanitizerService::extractInitial((string) ($settings['bride_name'] ?? 'Nguyễn Thị Thanh Thúy'), 'T');
$tPrefix = (string) ($tenantPrefix ?? '');
$tHome = (string) ($publicHomePath ?? '/thiep-cuoi');
?>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= $e($tHome) ?>" class="monogram-link"><span class="monogram-text"><?= $e($upGroomInit . ' & ' . $upBrideInit) ?></span></a>
        <a href="<?= $e($tHome) ?>" class="btn btn-outline btn-sm">Quay lại trang cưới</a>
    </div>
</header>

<main class="section">
    <div class="container container-narrow">
        <div class="section-head">
            <p class="section-kicker">Chia sẻ khoảnh khắc</p>
            <h1>Gửi ảnh kỷ niệm ngày cưới</h1>
            <p class="section-desc">Không cần đăng nhập. Chọn tối đa 5 ảnh mỗi lần (tối đa 10 MB/ảnh, định dạng JPG, PNG, WEBP). Hệ thống tự động loại bỏ thông tin vị trí EXIF để bảo vệ quyền riêng tư của bạn.</p>
        </div>

        <?php if ($enabled): ?>
            <form method="post" action="<?= $e($tPrefix) ?>/gui-anh" enctype="multipart/form-data" class="card-panel" data-guest-upload-form>
                <?= $csrf() ?>
                <label class="field">
                    <span>Tên người gửi</span>
                    <input type="text" name="guest_name" maxlength="80" placeholder="Nhập tên của bạn" required>
                </label>
                <label class="field">
                    <span>Chú thích ảnh (tùy chọn)</span>
                    <input type="text" name="caption" maxlength="200" placeholder="Ví dụ: Khoảnh khắc bàn tiệc số 3">
                </label>
                <label class="field">
                    <span>Chọn từ 1 đến 5 ảnh (JPG, PNG, WEBP — tối đa 10 MB/ảnh, tự nén tối ưu trước khi gửi)</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required data-guest-upload-files>
                </label>
                <p class="form-note" data-guest-upload-status aria-live="polite" style="margin:6px 0 12px"></p>
                <button type="submit" class="btn btn-primary btn-block" data-guest-upload-submit>Tải ảnh lên ngay</button>
            </form>
        <?php else: ?>
            <div class="empty-gallery-card">
                <p>Tính năng tiếp nhận ảnh khách mời hiện đang tạm đóng.</p>
            </div>
        <?php endif; ?>

        <?php if ($recentPhotos !== []): ?>
            <div class="section-subhead">
                <h2>Ảnh khách mời vừa chia sẻ</h2>
            </div>
            <div class="photo-grid" data-lightbox-gallery>
                <?php foreach ($recentPhotos as $photo): ?>
                    <figure class="photo-item">
                        <a href="<?= $e(ImageService::url((string) $photo['file_key'], 'm', (string) $photo['ext'], 'guest_photos')) ?>" data-lightbox-item data-caption="<?= $e($photo['guest_name'] . (!empty($photo['caption']) ? ' - ' . $photo['caption'] : '')) ?>">
                            <img src="<?= $e(ImageService::url((string) $photo['file_key'], 't', (string) $photo['ext'], 'guest_photos')) ?>" alt="Ảnh khách mời" loading="lazy">
                        </a>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
