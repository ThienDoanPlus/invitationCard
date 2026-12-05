<?php
/** @var array<int, array<string, mixed>> $invites */
/** @var array<string, string> $filters */
/** @var array<string, int|float> $stats */
/** @var array<string, array<string, string>> $roles */
/** @var array<int, array<string, mixed>> $tables */
/** @var string $baseUrl */
/** @var array<string, string> $settings */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Models\InviteModel;

$couple = ($settings['groom_name'] ?? 'Nguyễn Tuấn Kiệt') . ' & ' . ($settings['bride_name'] ?? 'Nguyễn Thị Thanh Thúy');
$weddingDate = !empty($settings['wedding_date']) ? date('d/m/Y', strtotime((string) $settings['wedding_date'])) : '20/12/2026';
$defaultTemplate = 'Trân trọng kính mời {xung_ho} {ten} đến chung vui trong lễ thành hôn của {cap_doi} vào ngày {ngay}.';
?>

<div class="admin-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2>Thêm khách mời cá nhân hóa (18 nhóm xưng hô)</h2>
        </div>
        <form method="post" action="/admin/guests/store" class="stack-form">
            <?= $csrf() ?>
            <div class="form-row-2">
                <label class="field">
                    <span>Vai xưng hô</span>
                    <select name="role_key">
                        <?php foreach ($roles as $rKey => $rInfo): ?>
                            <option value="<?= $e($rKey) ?>"><?= $e($rInfo['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Tên hiển thị trên thiệp</span>
                    <input type="text" name="name" required maxlength="80" placeholder="Ví dụ: Minh Anh">
                </label>
            </div>
            <div class="form-row-3">
                <label class="field">
                    <span>Xưng hô tùy chỉnh</span>
                    <input type="text" name="salutation" maxlength="40" placeholder="Để trống lấy theo vai">
                </label>
                <label class="field">
                    <span>Phía gia đình</span>
                    <select name="side">
                        <option value="groom">Nhà trai</option>
                        <option value="bride">Nhà gái</option>
                    </select>
                </label>
                <label class="field">
                    <span>Số người tối đa (RSVP)</span>
                    <input type="number" name="max_guests" min="1" max="10" value="4">
                </label>
            </div>
            <div class="form-row-3">
                <label class="field">
                    <span>Xếp bàn tiệc</span>
                    <select name="table_id">
                        <option value="0">Chưa xếp bàn</option>
                        <?php foreach ($tables as $tb): ?>
                            <option value="<?= (int) $tb['id'] ?>"><?= $e($tb['name']) ?> (<?= (int) $tb['seated_guests'] ?>/<?= (int) $tb['capacity'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Số điện thoại</span>
                    <input type="tel" name="phone" maxlength="24">
                </label>
                <label class="field">
                    <span>Đường dẫn riêng (tùy chọn)</span>
                    <input type="text" name="slug" maxlength="48" placeholder="Tự động: minh-anh">
                </label>
            </div>
            <label class="field">
                <span>Lời mời riêng (hỗ trợ biến {xung_ho}, {ten}, {cap_doi}, {ngay})</span>
                <textarea name="custom_message" rows="2" maxlength="500" placeholder="<?= $e($defaultTemplate) ?>"></textarea>
            </label>
            <button type="submit" class="btn btn-primary">Thêm khách mời</button>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Nhập hàng loạt khách mời</h2>
        </div>
        <form method="post" action="/admin/guests/import" class="stack-form">
            <?= $csrf() ?>
            <div class="form-row-2">
                <label class="field">
                    <span>Vai mặc định</span>
                    <select name="default_role">
                        <?php foreach ($roles as $rKey => $rInfo): ?>
                            <option value="<?= $e($rKey) ?>"><?= $e($rInfo['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Phía mặc định</span>
                    <select name="default_side">
                        <option value="groom">Nhà trai</option>
                        <option value="bride">Nhà gái</option>
                    </select>
                </label>
            </div>
            <label class="field">
                <span>Danh sách (mỗi dòng một khách theo mẫu: Tên | Xưng hô | Số điện thoại)</span>
                <textarea name="bulk_lines" rows="6" placeholder="Nguyễn Minh Anh | Anh | 0905111222&#10;Trần Thị Hoa | Chị&#10;Lê Minh Quân"></textarea>
            </label>
            <button type="submit" class="btn btn-outline">Nhập danh sách</button>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Danh sách khách mời (<?= count($invites) ?>)</h2>
        <div class="row-actions">
            <a href="/admin/guests/export-xlsx" class="btn btn-primary btn-sm">Xuất Excel (.xlsx)</a>
            <a href="/admin/guests/export" class="btn btn-outline btn-sm">Xuất CSV</a>
        </div>
    </div>

    <form method="get" action="/admin/guests" class="filter-bar">
        <input type="search" name="q" value="<?= $e($filters['q']) ?>" placeholder="Tìm theo tên, slug, số điện thoại...">
        <select name="side">
            <option value="">Tất cả hai họ</option>
            <option value="groom" <?= $filters['side'] === 'groom' ? 'selected' : '' ?>>Nhà trai</option>
            <option value="bride" <?= $filters['side'] === 'bride' ? 'selected' : '' ?>>Nhà gái</option>
        </select>
        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="yes" <?= $filters['status'] === 'yes' ? 'selected' : '' ?>>Sẽ tham dự</option>
            <option value="pending" <?= $filters['status'] === 'pending' ? 'selected' : '' ?>>Chờ phản hồi</option>
            <option value="no" <?= $filters['status'] === 'no' ? 'selected' : '' ?>>Từ chối</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Lọc</button>
        <a href="/admin/guests" class="btn btn-ghost btn-sm">Đặt lại</a>
    </form>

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
                    <th>Liên kết &amp; Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $tPrefix = (string) ($tenantPrefix ?? ''); ?>
                <?php foreach ($invites as $inv): ?>
                    <?php
                    $fullName = trim((string) $inv['salutation'] . ' ' . (string) $inv['name']);
                    $link = !empty($inv['slug'])
                        ? $baseUrl . ($tPrefix !== '' ? $tPrefix . '/' . (string) $inv['slug'] : '/' . (string) $inv['slug'])
                        : ($publicWeddingUrl ?? ($baseUrl . '/'));
                    $tpl = !empty($inv['custom_message']) ? (string) $inv['custom_message'] : $defaultTemplate;
                    $inviteMsg = InviteModel::renderInviteTemplate($tpl, $inv, $couple, $weddingDate) . ' Thiệp mời riêng: ' . $link;
                    $maxG = max(1, (int) ($inv['max_guests'] ?? 4));
                    ?>
                    <tr>
                        <td>
                            <strong><?= $e($fullName) ?></strong>
                            <?php if (!empty($inv['slug'])): ?>
                                <div class="muted">/<?= $e($inv['slug']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($inv['phone'])): ?>
                                <div class="muted"><?= $e($inv['phone']) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($inv['opened_at'])): ?>
                                <div class="muted">Đã mở: <?= $e(date('d/m H:i', strtotime((string) $inv['opened_at']))) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= $inv['side'] === 'bride' ? 'Nhà gái' : 'Nhà trai' ?></td>
                        <td>
                            <span class="status-pill status-<?= $e($inv['status']) ?>">
                                <?= $inv['status'] === 'yes' ? 'Tham dự' : ($inv['status'] === 'no' ? 'Từ chối' : 'Chờ') ?>
                            </span>
                        </td>
                        <td><?= (int) $inv['guests'] ?> / tối đa <?= $maxG ?></td>
                        <td><?= $inv['dietary'] === 'vegetarian' ? 'Ăn chay' : ($inv['dietary'] === 'allergy' ? 'Dị ứng' : 'Tiêu chuẩn') ?></td>
                        <td><?= $e($inv['table_name'] ?: 'Chưa xếp') ?></td>
                        <td>
                            <div class="row-actions">
                                <a href="<?= $e($link) ?>" target="_blank" class="btn btn-ghost btn-xs">Mở thiệp</a>
                                <button type="button" class="btn btn-outline btn-xs" data-copy-text="<?= $e($inviteMsg) ?>">Chép tin mời</button>
                                <form method="post" action="/admin/guests/<?= (int) $inv['id'] ?>/delete" onsubmit="return confirm('Xác nhận xóa khách mời này?')">
                                    <?= $csrf() ?>
                                    <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>


<?php if (!empty($cardStyles)): ?>
<section class="panel" style="margin-top:20px">
    <div class="panel-head">
        <h2>Chọn nhanh 20 phong cách phong bì thiệp mở đầu</h2>
        <a href="/thiep-cuoi?xem=khach" target="_blank" class="btn btn-outline btn-sm">Xem thử thiệp hiện tại</a>
    </div>
    <form method="post" action="/admin/content/appearance">
        <?= $csrf() ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px;margin-bottom:16px">
            <?php $curCard = (string) ($settings['card_style'] ?? 'wax-seal'); ?>
            <?php foreach ($cardStyles as $cKey => $cLabel): ?>
                <label style="display:flex;flex-direction:column;gap:8px;padding:12px;border:1px solid <?= $curCard === $cKey ? 'var(--accent)' : 'var(--border)' ?>;border-radius:10px;background:var(--surface-soft);cursor:pointer">
                    <span style="display:flex;align-items:center;gap:8px;font-weight:600;font-size:0.86rem">
                        <input type="radio" name="card_style" value="<?= $e($cKey) ?>" <?= $curCard === $cKey ? 'checked' : '' ?>>
                        <span><?= $e($cLabel) ?></span>
                    </span>
                    <a href="/thiep-cuoi?mau=<?= $e(rawurlencode($cKey)) ?>&amp;xem=khach" target="_blank" class="btn btn-ghost btn-xs" style="align-self:flex-start">Xem thử mẫu này</a>
                </label>
            <?php endforeach; ?>
        </div>
        <input type="hidden" name="is_published" value="1">
        <button type="submit" class="btn btn-primary btn-sm">Áp dụng mẫu thiệp đã chọn</button>
    </form>
</section>
<?php endif; ?>
