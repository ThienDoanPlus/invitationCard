<?php
/** @var string $uploadUrl */
/** @var array<string, string> $settings */
/** @var callable $e */
/** @var callable $asset */
use InvitationCard\Services\SanitizerService;

$ssGroom = (string) ($settings['groom_name'] ?? 'Nguyễn Tuấn Kiệt');
$ssBride = (string) ($settings['bride_name'] ?? 'Nguyễn Thị Thanh Thúy');
$ssGroomInit = SanitizerService::extractInitial($ssGroom, 'K');
$ssBrideInit = SanitizerService::extractInitial($ssBride, 'T');
?>
<div class="slideshow-shell" data-slideshow-root data-upload-url="<?= $e($uploadUrl) ?>" data-feed-url="<?= $e($feedUrl ?? '/api/slideshow') ?>">
    <header class="ss-header">
        <div>
            <p class="ss-kicker">Lễ Thành Hôn</p>
            <h1 class="ss-title"><?= $e($ssGroom . ' & ' . $ssBride) ?></h1>
        </div>
        <div class="ss-controls">
            <button type="button" class="btn btn-outline btn-sm" id="ss-toggle-play">Tạm dừng</button>
            <button type="button" class="btn btn-outline btn-sm" id="ss-fullscreen">Toàn màn hình</button>
            <a href="<?= $e($exitUrl ?? '/') ?>" class="btn btn-ghost btn-sm">Thoát</a>
        </div>
    </header>

    <div class="ss-main">
        <div class="ss-stage">
            <img id="ss-photo" src="" alt="Ảnh trình chiếu" hidden>
            <div id="ss-placeholder" class="ss-placeholder">
                <p class="ss-monogram"><?= $e($ssGroomInit . ' & ' . $ssBrideInit) ?></p>
                <p>Chào mừng Quý khách đến dự lễ thành hôn của <?= $e($ssGroom) ?> và <?= $e($ssBride) ?></p>
                <p class="ss-hint">Quét mã QR góc phải để gửi ảnh kỷ niệm trực tiếp lên màn hình.</p>
            </div>
            <div class="ss-caption-bar" id="ss-caption" hidden></div>
        </div>

        <aside class="ss-sidebar">
            <div class="ss-qr-panel">
                <p class="ss-panel-title">Quét QR gửi ảnh lên màn chiếu</p>
                <div class="ss-qr-box" data-qr-value="<?= $e($uploadUrl) ?>"></div>
                <p class="ss-qr-url"><?= $e($uploadUrl) ?></p>
            </div>

            <div class="ss-wish-panel">
                <p class="ss-panel-title">Lời chúc mới nhất</p>
                <div id="ss-wish-box" class="ss-wish-box">
                    <p class="ss-wish-text">Đang tải lời chúc từ khách mời...</p>
                </div>
            </div>
        </aside>
    </div>
</div>
<script src="<?= $e($asset('assets/js/slideshow.js')) ?>" defer></script>
