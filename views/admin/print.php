<?php
/** @var array<string, string> $settings */
/** @var array<int, array<string, string>> $events */
/** @var array<string, mixed>|null $weddingLunar */
/** @var string $guestUploadUrl */
/** @var string $homeUrl */
/** @var callable $e */
$groom = $settings['groom_name'] ?? 'Nguyễn Thiện Đoan';
$bride = $settings['bride_name'] ?? 'Nguyễn Thị Tuyết Anh';
$date = !empty($settings['wedding_date']) ? date('d . m . Y', strtotime((string) $settings['wedding_date'])) : '';
?>

<section class="panel no-print">
    <div class="panel-head">
        <div>
            <h2>Bản in thiệp mời &amp; Thẻ QR bàn tiệc</h2>
            <p class="muted">Bấm nút In / Xuất PDF bên phải để lưu tệp in chất lượng cao (hỗ trợ khổ A4/A5).</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="window.print()">In / Xuất PDF</button>
    </div>
</section>

<div class="print-workspace">
    <article class="print-card-a5">
        <div class="print-card-border">
            <p class="print-kicker">TRÂN TRỌNG KÍNH MỜI</p>
            <h2 class="print-couple"><?= $e($groom) ?> <span>&amp;</span> <?= $e($bride) ?></h2>
            <p class="print-date"><?= $e($date) ?></p>
            <?php if ($weddingLunar !== null): ?>
                <p class="print-lunar">Âm lịch: <?= $e($weddingLunar['formatted']) ?></p>
            <?php endif; ?>

            <div class="print-events">
                <?php foreach ($events as $ev): ?>
                    <div class="print-event-row">
                        <strong><?= $e($ev['title'] ?? '') ?></strong>
                        <span><?= $e($ev['time'] ?? '') ?> - <?= $e($ev['venue'] ?? '') ?></span>
                        <small><?= $e($ev['address'] ?? '') ?></small>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="print-qr-footer">
                <div class="print-qr-box" data-qr-value="<?= $e($homeUrl) ?>"></div>
                <div>
                    <strong>Thiệp điện tử &amp; Bản đồ chỉ đường</strong>
                    <p><?= $e($homeUrl) ?></p>
                </div>
            </div>
        </div>
    </article>

    <article class="print-table-tent">
        <div class="print-card-border">
            <p class="print-kicker">CHIA SẺ KHOẢNH KHẮC NGÀY CƯỚI</p>
            <h3><?= $e($groom) ?> &amp; <?= $e($bride) ?></h3>
            <p class="print-tent-note">Quét mã QR bên dưới bằng camera điện thoại để gửi trực tiếp những bức ảnh kỷ niệm của bạn lên màn hình sảnh tiệc.</p>
            <div class="print-qr-large" data-qr-value="<?= $e($guestUploadUrl) ?>"></div>
            <p class="print-url"><?= $e($guestUploadUrl) ?></p>
        </div>
    </article>
</div>
