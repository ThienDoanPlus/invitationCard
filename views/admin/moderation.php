<?php
/** @var array<int, array<string, mixed>> $wishes */
/** @var array<int, array<string, mixed>> $pendingPhotos */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;
?>

<section class="panel">
    <div class="panel-head">
        <h2>Ảnh khách mời chờ duyệt (<?= count($pendingPhotos) ?>)</h2>
    </div>
    <?php if ($pendingPhotos !== []): ?>
        <div class="admin-photo-grid">
            <?php foreach ($pendingPhotos as $p): ?>
                <figure class="admin-photo-card">
                    <img src="<?= $e(ImageService::url((string) $p['file_key'], 't', (string) $p['ext'])) ?>" alt="Ảnh chờ duyệt">
                    <figcaption>
                        <div>
                            <strong><?= $e($p['guest_name'] ?: 'Khách mời') ?></strong>
                            <div class="muted"><?= $e($p['caption']) ?></div>
                        </div>
                        <div class="row-actions">
                            <form method="post" action="/admin/moderation/photos/<?= (int) $p['id'] ?>/status">
                                <?= $csrf() ?>
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-primary btn-xs">Duyệt</button>
                            </form>
                            <form method="post" action="/admin/moderation/photos/<?= (int) $p['id'] ?>/status">
                                <?= $csrf() ?>
                                <input type="hidden" name="status" value="delete">
                                <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                            </form>
                        </div>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="muted">Hiện không có ảnh nào đang chờ duyệt.</p>
    <?php endif; ?>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Quản lý sổ lời chúc (<?= count($wishes) ?>)</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Người gửi</th>
                    <th>Nội dung</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($wishes as $w): ?>
                    <tr>
                        <td>
                            <strong><?= $e($w['name']) ?></strong>
                            <?php if (!empty($w['relation'])): ?>
                                <div class="muted"><?= $e($w['relation']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= nl2br($e($w['message'])) ?></td>
                        <td>
                            <span class="status-pill status-<?= $w['status'] === 'approved' ? 'yes' : ($w['status'] === 'pending' ? 'pending' : 'no') ?>">
                                <?= $w['status'] === 'approved' ? 'Hiển thị' : ($w['status'] === 'pending' ? 'Chờ duyệt' : 'Đã ẩn') ?>
                            </span>
                        </td>
                        <td><?= $e(date('d/m/Y H:i', strtotime((string) $w['created_at']))) ?></td>
                        <td>
                            <div class="row-actions">
                                <?php if ($w['status'] !== 'approved'): ?>
                                    <form method="post" action="/admin/moderation/wishes/<?= (int) $w['id'] ?>/status">
                                        <?= $csrf() ?>
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-primary btn-xs">Duyệt</button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" action="/admin/moderation/wishes/<?= (int) $w['id'] ?>/status">
                                        <?= $csrf() ?>
                                        <input type="hidden" name="status" value="hidden">
                                        <button type="submit" class="btn btn-outline btn-xs">Ẩn</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="/admin/moderation/wishes/<?= (int) $w['id'] ?>/delete" onsubmit="return confirm('Xóa lời chúc này?')">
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
