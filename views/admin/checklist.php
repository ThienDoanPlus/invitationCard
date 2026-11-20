<?php
/** @var array<int, array<string, mixed>> $items */
/** @var array{total: int, done: int, planned: int, actual: int} $summary */
/** @var callable $e */
/** @var callable $csrf */
$fmt = static fn (int $n): string => number_format($n, 0, ',', '.') . ' đ';
?>

<section class="kpi-grid">
    <article class="kpi-card">
        <p class="kpi-label">Công việc hoàn thành</p>
        <p class="kpi-value"><?= $summary['done'] ?> / <?= $summary['total'] ?></p>
    </article>
    <article class="kpi-card">
        <p class="kpi-label">Ngân sách dự kiến</p>
        <p class="kpi-value"><?= $e($fmt($summary['planned'])) ?></p>
    </article>
    <article class="kpi-card">
        <p class="kpi-label">Chi phí thực tế</p>
        <p class="kpi-value"><?= $e($fmt($summary['actual'])) ?></p>
    </article>
    <article class="kpi-card">
        <p class="kpi-label">Chênh lệch còn lại</p>
        <p class="kpi-value"><?= $e($fmt($summary['planned'] - $summary['actual'])) ?></p>
    </article>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Thêm hạng mục chuẩn bị</h2>
    </div>
    <form method="post" action="/admin/checklist/store" class="inline-form">
        <?= $csrf() ?>
        <input type="text" name="category" placeholder="Nhóm (VD: Tiệc cưới)" required>
        <input type="text" name="title" placeholder="Nội dung công việc" required>
        <input type="text" name="assignee" placeholder="Phụ trách">
        <input type="date" name="due_date">
        <input type="number" name="budget_planned" min="0" step="100000" placeholder="Dự chi (VNĐ)">
        <button type="submit" class="btn btn-primary btn-sm">Thêm việc</button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Danh sách hạng mục</h2>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Hoàn thành</th>
                    <th>Hạng mục</th>
                    <th>Phụ trách</th>
                    <th>Hạn chót</th>
                    <th>Dự kiến</th>
                    <th>Thực chi</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr class="<?= (int) $item['is_done'] === 1 ? 'row-done' : '' ?>">
                        <td>
                            <form method="post" action="/admin/checklist/<?= (int) $item['id'] ?>/toggle">
                                <?= $csrf() ?>
                                <button type="submit" class="btn btn-outline btn-xs">
                                    <?= (int) $item['is_done'] === 1 ? 'Đã xong' : 'Đánh dấu xong' ?>
                                </button>
                            </form>
                        </td>
                        <td>
                            <span class="tag-cat"><?= $e($item['category']) ?></span>
                            <strong><?= $e($item['title']) ?></strong>
                        </td>
                        <td><?= $e($item['assignee']) ?></td>
                        <td><?= $e($item['due_date']) ?></td>
                        <td><?= $e($fmt((int) $item['budget_planned'])) ?></td>
                        <td>
                            <form method="post" action="/admin/checklist/<?= (int) $item['id'] ?>/budget" class="inline-assign">
                                <?= $csrf() ?>
                                <input type="number" name="budget_actual" min="0" step="100000" value="<?= (int) $item['budget_actual'] ?>" style="width:120px">
                                <button type="submit" class="btn btn-ghost btn-xs">Lưu</button>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="/admin/checklist/<?= (int) $item['id'] ?>/delete">
                                <?= $csrf() ?>
                                <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
