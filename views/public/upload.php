<?php
/** @var bool $enabled */
/** @var array<int, array<string, mixed>> $recentPhotos */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;
?>
<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="monogram-link"><span class="monogram-text">Đ &amp; A</span></a>
        <a href="/" class="btn btn-outline btn-sm">Quay lại trang cưới</a>
    </div>
</header>

<main class="section">
    <div class="container container-narrow">
        <div class="section-head">
            <p class="section-kicker">Chia sẻ khoảnh khắc</p>
            <h1>Gửi ảnh kỷ niệm ngày cưới</h1>
            <p class="section-desc">Những bức ảnh bạn ghi lại trong buổi tiệc sẽ được lưu vào album chung và hiển thị trên màn hình trình chiếu của gia đình.</p>
        </div>

        <?php if ($enabled): ?>
            <form method="post" action="/gui-anh" enctype="multipart/form-data" class="card-panel">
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
                    <span>Chọn ảnh từ thiết bị (JPG, PNG, WEBP)</span>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif" required>
                </label>
                <button type="submit" class="btn btn-primary btn-block">Tải ảnh lên ngay</button>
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
                        <a href="<?= $e(ImageService::url((string) $photo['file_key'], 'm', (string) $photo['ext'])) ?>" data-lightbox-item data-caption="<?= $e($photo['guest_name']) ?>">
                            <img src="<?= $e(ImageService::url((string) $photo['file_key'], 't', (string) $photo['ext'])) ?>" alt="Ảnh khách mời" loading="lazy">
                        </a>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
