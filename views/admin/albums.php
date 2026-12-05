<?php
/** @var array<int, array<string, mixed>> $albums */
/** @var array<string, mixed>|null $selectedAlbum */
/** @var array<int, array<string, mixed>> $photos */
/** @var callable $e */
/** @var callable $csrf */

use InvitationCard\Services\ImageService;
?>

<div class="admin-grid-2">
    <section class="panel">
        <div class="panel-head">
            <h2>Danh sách album</h2>
        </div>
        <ul class="album-admin-list">
            <?php foreach ($albums as $al): ?>
                <li class="<?= $selectedAlbum && (int) $selectedAlbum['id'] === (int) $al['id'] ? 'is-active' : '' ?>">
                    <a href="/admin/albums?album=<?= (int) $al['id'] ?>">
                        <strong><?= $e($al['title']) ?></strong>
                        <small><?= (int) $al['photo_count'] ?> ảnh | <?= $e($al['visibility']) ?></small>
                    </a>
                    <form method="post" action="/admin/albums/<?= (int) $al['id'] ?>/delete" onsubmit="return confirm('Xóa album và toàn bộ ảnh bên trong?')">
                        <?= $csrf() ?>
                        <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Tạo album mới</h2>
        </div>
        <form method="post" action="/admin/albums/store" class="stack-form">
            <?= $csrf() ?>
            <label class="field">
                <span>Tên album</span>
                <input type="text" name="title" required maxlength="80" placeholder="Ví dụ: Lễ Ăn Hỏi">
            </label>
            <label class="field">
                <span>Mô tả ngắn</span>
                <input type="text" name="description" maxlength="300">
            </label>
            <div class="form-row-2">
                <label class="field">
                    <span>Quyền xem</span>
                    <select name="visibility">
                        <option value="public">Công khai</option>
                        <option value="password">Bảo vệ bằng mật khẩu</option>
                        <option value="hidden">Chỉ quản trị xem</option>
                    </select>
                </label>
                <label class="field">
                    <span>Mật khẩu album (nếu chọn bảo vệ)</span>
                    <input type="text" name="password" placeholder="Tùy chọn">
                </label>
            </div>
            <label class="check-field">
                <input type="checkbox" name="allow_guest_upload" value="1">
                <span>Cho phép khách mời tải ảnh vào album này</span>
            </label>
            <button type="submit" class="btn btn-primary">Tạo album</button>
        </form>
    </section>
</div>

<?php if ($selectedAlbum !== null): ?>
<section class="panel">
    <div class="panel-head">
        <h2>Tải ảnh vào: <?= $e($selectedAlbum['title']) ?></h2>
        <a href="<?= $e(($tenantPrefix ?? '') . '/album/' . rawurlencode((string) $selectedAlbum['slug'])) ?>" target="_blank" class="btn btn-outline btn-sm">Xem trang album</a>
    </div>

    <form method="post" action="/admin/albums/upload" enctype="multipart/form-data" class="inline-form">
        <?= $csrf() ?>
        <input type="hidden" name="album_id" value="<?= (int) $selectedAlbum['id'] ?>">
        <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
        <input type="text" name="caption" maxlength="200" placeholder="Chú thích chung (tùy chọn)">
        <button type="submit" class="btn btn-primary btn-sm">Tải ảnh lên</button>
    </form>

    <div class="admin-photo-grid">
        <?php foreach ($photos as $p): ?>
            <figure class="admin-photo-card">
                <img src="<?= $e(ImageService::url((string) $p['file_key'], 't', (string) $p['ext'])) ?>" alt="Ảnh album" loading="lazy">
                <figcaption>
                    <span><?= $e($p['caption'] ?: $p['guest_name'] ?: $p['orig_name']) ?></span>
                    <form method="post" action="/admin/photos/<?= (int) $p['id'] ?>/delete" onsubmit="return confirm('Xóa ảnh này?')">
                        <?= $csrf() ?>
                        <button type="submit" class="btn btn-danger btn-xs">Xóa</button>
                    </form>
                </figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
