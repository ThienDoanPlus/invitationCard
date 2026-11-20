<?php
/** @var array<string, int|float> $stats */
/** @var int $tablesCount */
/** @var int $totalSeats */
/** @var int $seatedGuests */
/** @var int $pendingPhotos */
/** @var int $pendingWishes */
/** @var array{total: int, done: int, planned: int, actual: int} $checklistSummary */
/** @var int $albumsCount */
/** @var array<int, array<string, mixed>> $recentInvites */
/** @var array<string, array<string, string>> $themes */
/** @var array<string, string> $cardStyles */
/** @var array<string, string> $settings */
/** @var string $baseUrl */
/** @var callable $e */
/** @var callable $csrf */

$rsvpTotal = max(1, (int) $stats['rsvp_yes'] + (int) $stats['rsvp_no'] + (int) $stats['rsvp_pending']);
$yesPct = round(((int) $stats['rsvp_yes'] / $rsvpTotal) * 100);
$noPct = round(((int) $stats['rsvp_no'] / $rsvpTotal) * 100);
$pendPct = max(0, 100 - $yesPct - $noPct);
?>

<section class="kpi-grid">
    <article class="kpi-card">
        <p class="kpi-label">Khách dự kiến tham dự</p>
        <p class="kpi-value"><?= (int) $stats['expected_guests'] ?></p>
        <p class="kpi-sub">Nhà trai: <?= (int) $stats['groom_guests'] ?> | Nhà gái: <?= (int) $stats['bride_guests'] ?> | Ăn chay: <?= (int) $stats['vegetarian_guests'] ?></p>
    </article>

    <article class="kpi-card">
        <p class="kpi-label">Tỷ lệ mở thiệp</p>
        <p class="kpi-value"><?= $e((string) $stats['open_rate']) ?>%</p>
        <p class="kpi-sub"><?= (int) $stats['opened'] ?> / <?= (int) $stats['invited'] ?> khách đã mở thiệp riêng</p>
    </article>

    <article class="kpi-card">
        <p class="kpi-label">Phân bổ bàn tiệc</p>
        <p class="kpi-value"><?= $seatedGuests ?> / <?= $totalSeats ?></p>
        <p class="kpi-sub">Tổng cộng <?= $tablesCount ?> bàn tiệc đang hoạt động</p>
    </article>

    <article class="kpi-card">
        <p class="kpi-label">Tiến độ chuẩn bị</p>
        <p class="kpi-value"><?= $checklistSummary['done'] ?> / <?= $checklistSummary['total'] ?></p>
        <p class="kpi-sub">Chờ duyệt: <?= $pendingWishes ?> lời chúc, <?= $pendingPhotos ?> ảnh</p>
    </article>
</section>

<div class="admin-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2>Trạng thái xác nhận tham dự</h2>
            <a href="/admin/guests" class="btn btn-outline btn-sm">Quản lý khách mời</a>
        </div>

        <div class="stacked-bar" role="img" aria-label="Biểu đồ tỷ lệ xác nhận tham dự">
            <span class="bar-yes" style="width: <?= $yesPct ?>%"></span>
            <span class="bar-pending" style="width: <?= $pendPct ?>%"></span>
            <span class="bar-no" style="width: <?= $noPct ?>%"></span>
        </div>
        <div class="bar-legend">
            <span><i class="dot dot-yes"></i> Tham dự: <?= (int) $stats['rsvp_yes'] ?></span>
            <span><i class="dot dot-pending"></i> Chưa phản hồi: <?= (int) $stats['rsvp_pending'] ?></span>
            <span><i class="dot dot-no"></i> Từ chối: <?= (int) $stats['rsvp_no'] ?></span>
        </div>

        <div class="quick-link-box">
            <p class="field-label">Đường dẫn trang cưới chính thức</p>
            <div class="copy-row">
                <input type="text" readonly value="<?= $e($baseUrl . '/') ?>">
                <button type="button" class="btn btn-outline btn-sm" data-copy-text="<?= $e($baseUrl . '/') ?>">Sao chép</button>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Giao diện &amp; Xuất bản nhanh</h2>
        </div>

        <form method="post" action="/admin/content/appearance" class="stack-form">
            <?= $csrf() ?>
            <label class="field">
                <span>Chủ đề giao diện (12 phong cách)</span>
                <select name="theme">
                    <?php foreach ($themes as $key => $info): ?>
                        <option value="<?= $e($key) ?>" <?= ($settings['theme'] ?? 'ivory-gold') === $key ? 'selected' : '' ?>>
                            <?= $e($info['name']) ?> - <?= $e($info['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Kiểu thiệp mở đầu</span>
                <select name="card_style">
                    <?php foreach ($cardStyles as $key => $label): ?>
                        <option value="<?= $e($key) ?>" <?= ($settings['card_style'] ?? 'wax-seal') === $key ? 'selected' : '' ?>>
                            <?= $e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Trạng thái trang cưới</span>
                <select name="is_published">
                    <option value="1" <?= ($settings['is_published'] ?? '1') === '1' ? 'selected' : '' ?>>Đang mở công khai cho khách xem</option>
                    <option value="0" <?= ($settings['is_published'] ?? '1') === '0' ? 'selected' : '' ?>>Tạm đóng (chế độ bảo trì/nháp)</option>
                </select>
            </label>
            <button type="submit" class="btn btn-primary">Lưu thay đổi giao diện</button>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Khách mời cập nhật gần đây</h2>
        <a href="/admin/guests/export" class="btn btn-outline btn-sm">Xuất báo cáo Excel (CSV)</a>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Khách mời</th>
                    <th>Phía</th>
                    <th>Trạng thái</th>
                    <th>Số người</th>
                    <th>Thực đơn</th>
                    <th>Bàn tiệc</th>
                    <th>Thiệp riêng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentInvites as $inv): ?>
                    <?php $link = !empty($inv['slug']) ? $baseUrl . '/moi/' . (string) $inv['slug'] : ''; ?>
                    <tr>
                        <td><strong><?= $e(trim((string) $inv['salutation'] . ' ' . (string) $inv['name'])) ?></strong></td>
                        <td><?= $inv['side'] === 'bride' ? 'Nhà gái' : 'Nhà trai' ?></td>
                        <td>
                            <span class="status-pill status-<?= $e($inv['status']) ?>">
                                <?= $inv['status'] === 'yes' ? 'Tham dự' : ($inv['status'] === 'no' ? 'Từ chối' : 'Chờ phản hồi') ?>
                            </span>
                        </td>
                        <td><?= (int) $inv['guests'] ?></td>
                        <td><?= $inv['dietary'] === 'vegetarian' ? 'Ăn chay' : ($inv['dietary'] === 'allergy' ? 'Dị ứng' : 'Tiêu chuẩn') ?></td>
                        <td><?= $e($inv['table_name'] ?: 'Chưa xếp') ?></td>
                        <td>
                            <?php if ($link !== ''): ?>
                                <button type="button" class="btn btn-ghost btn-xs" data-copy-text="<?= $e($link) ?>">Sao chép link</button>
                            <?php else: ?>
                                <span class="muted">Web RSVP</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
