<?php
/** @var array<string, mixed> $draft */
/** @var array{completed: int, total: int, steps: array<int, array{key: string, label: string, done: bool, target: string}>} $checklist */
/** @var callable $e */
/** @var callable $csrf */
?>

<div class="admin-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2>Khởi tạo nhanh trang cưới (3 thông tin cốt lõi)</h2>
        </div>
        <p class="muted" style="margin-top:0">
            Nhập tên Chú rể, tên Cô dâu và ngày cưới Dương lịch. Hệ thống sẽ tự động quy đổi ngày Âm lịch, khởi tạo bản nháp hoàn chỉnh và tạm ẩn Hộp mừng cưới cho tới khi bạn sẵn sàng cấu hình tài khoản ngân hàng.
        </p>

        <form method="post" action="/admin/onboarding" class="stack-form">
            <?= $csrf() ?>
            <label class="field">
                <span>Tên Chú rể (bắt buộc)</span>
                <input type="text" name="groom_name" required maxlength="80" value="<?= $e((string) ($draft['groom_name'] ?? 'Nguyễn Tuấn Kiệt')) ?>" placeholder="Ví dụ: Nguyễn Tuấn Kiệt">
            </label>
            <label class="field">
                <span>Tên Cô dâu (bắt buộc)</span>
                <input type="text" name="bride_name" required maxlength="80" value="<?= $e((string) ($draft['bride_name'] ?? 'Nguyễn Thị Thanh Thúy')) ?>" placeholder="Ví dụ: Nguyễn Thị Thanh Thúy">
            </label>
            <label class="field">
                <span>Ngày cưới Dương lịch (bắt buộc)</span>
                <input type="date" name="wedding_date" required value="<?= $e((string) ($draft['wedding_date'] ?? '2026-12-20')) ?>">
            </label>
            <div class="row-actions">
                <button type="submit" class="btn btn-primary">Khởi tạo bản nháp &amp; Vào chỉnh sửa trực tiếp</button>
                <a href="/thiep-cuoi" class="btn btn-outline">Mở trang sửa ngay</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Tiến độ hoàn thiện trang cưới (<?= (int) $checklist['completed'] ?>/<?= (int) $checklist['total'] ?>)</h2>
        </div>
        <p class="muted" style="margin-top:0">
            Danh sách kiểm tra tự động cập nhật theo dữ liệu thực tế trên bản nháp của bạn.
        </p>
        <ul class="onboarding-list" style="list-style:none;padding:0;margin:16px 0 0;display:grid;gap:10px">
            <?php foreach ($checklist['steps'] as $step): ?>
                <li style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 14px;border:1px solid var(--border);border-radius:10px;background:var(--surface-soft)">
                    <span>
                        <strong><?= $step['done'] ? '[Hoàn tất]' : '[Chưa xong]' ?></strong>
                        <?= $e($step['label']) ?>
                    </span>
                    <a href="<?= str_starts_with($step['target'], '#') ? '/' . $e($step['target']) : $e($step['target']) ?>" class="btn btn-ghost btn-xs">
                        <?= $step['done'] ? 'Xem lại' : 'Thực hiện' ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
