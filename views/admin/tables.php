<?php
/** @var array<int, array<string, mixed>> $tables */
/** @var array<int, array<int, array<string, mixed>>> $byTable */
/** @var array<int, array<string, mixed>> $unassigned */
/** @var callable $e */
/** @var callable $csrf */
?>

<section class="panel">
    <div class="panel-head">
        <h2>Tạo bàn tiệc mới</h2>
    </div>
    <form method="post" action="/admin/tables/store" class="inline-form">
        <?= $csrf() ?>
        <input type="text" name="name" required maxlength="60" placeholder="Tên bàn (VD: Bàn VIP 01)">
        <input type="text" name="area" maxlength="80" placeholder="Khu vực (VD: Sảnh chính)">
        <input type="number" name="capacity" min="1" max="30" value="10" placeholder="Sức chứa">
        <input type="text" name="note" maxlength="200" placeholder="Ghi chú bàn tiệc">
        <button type="submit" class="btn btn-primary btn-sm">Thêm bàn</button>
    </form>
</section>

<div class="tables-board">
    <?php foreach ($tables as $tb): ?>
        <?php
        $tid = (int) $tb['id'];
        $seated = (int) $tb['seated_guests'];
        $cap = max(1, (int) $tb['capacity']);
        $pct = min(100, (int) round(($seated / $cap) * 100));
        $members = $byTable[$tid] ?? [];
        ?>
        <article class="panel table-card">
            <div class="panel-head">
                <div>
                    <h3><?= $e($tb['name']) ?></h3>
                    <?php if (!empty($tb['area'])): ?>
                        <p class="muted"><?= $e($tb['area']) ?></p>
                    <?php endif; ?>
                </div>
                <form method="post" action="/admin/tables/<?= $tid ?>/delete" onsubmit="return confirm('Xóa bàn tiệc này? Khách trong bàn sẽ chuyển về chưa xếp.')">
                    <?= $csrf() ?>
                    <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                </form>
            </div>

            <div class="seat-meter">
                <div class="seat-meter-track">
                    <span class="seat-meter-fill <?= $seated > $cap ? 'is-over' : '' ?>" style="width: <?= $pct ?>%"></span>
                </div>
                <span><?= $seated ?> / <?= $cap ?> chỗ</span>
            </div>

            <ul class="seat-list">
                <?php foreach ($members as $m): ?>
                    <li>
                        <span>
                            <strong><?= $e(trim((string) $m['salutation'] . ' ' . (string) $m['name'])) ?></strong>
                            <small>(<?= (int) $m['guests'] ?> người<?= $m['dietary'] === 'vegetarian' ? ', ăn chay' : '' ?>)</small>
                        </span>
                        <form method="post" action="/admin/tables/assign">
                            <?= $csrf() ?>
                            <input type="hidden" name="invite_id" value="<?= (int) $m['id'] ?>">
                            <input type="hidden" name="table_id" value="0">
                            <button type="submit" class="btn btn-ghost btn-xs">Gỡ</button>
                        </form>
                    </li>
                <?php endforeach; ?>
                <?php if ($members === []): ?>
                    <li class="muted">Chưa có khách được xếp vào bàn này.</li>
                <?php endif; ?>
            </ul>
        </article>
    <?php endforeach; ?>
</div>

<section class="panel">
    <div class="panel-head">
        <h2>Khách mời chưa xếp bàn (<?= count($unassigned) ?>)</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Khách mời</th>
                    <th>Trạng thái</th>
                    <th>Số người</th>
                    <th>Chuyển vào bàn</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($unassigned as $u): ?>
                    <tr>
                        <td><strong><?= $e(trim((string) $u['salutation'] . ' ' . (string) $u['name'])) ?></strong></td>
                        <td><?= $u['status'] === 'yes' ? 'Đã xác nhận' : 'Chờ phản hồi' ?></td>
                        <td><?= (int) $u['guests'] ?></td>
                        <td>
                            <form method="post" action="/admin/tables/assign" class="inline-assign">
                                <?= $csrf() ?>
                                <input type="hidden" name="invite_id" value="<?= (int) $u['id'] ?>">
                                <select name="table_id">
                                    <?php foreach ($tables as $tb): ?>
                                        <option value="<?= (int) $tb['id'] ?>"><?= $e($tb['name']) ?> (<?= (int) $tb['seated_guests'] ?>/<?= (int) $tb['capacity'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary btn-xs">Xếp bàn</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
