<?php
/** @var array<string, string> $settings */
/** @var array<string, array<string, string>> $themes */
/** @var array<string, string> $cardStyles */
/** @var array<string, string> $banks */
/** @var array<int, array<string, string>> $events */
/** @var array<int, array<string, string>> $stories */
/** @var callable $e */
/** @var callable $csrf */
?>

<form method="post" action="/admin/settings/save" class="panel stack-form">
    <?= $csrf() ?>
    <div class="panel-head">
        <h2>Thông tin lễ cưới &amp; Cài đặt chung</h2>
        <button type="submit" class="btn btn-primary">Lưu cài đặt</button>
    </div>

    <div class="form-row-2">
        <label class="field">
            <span>Tên chú rể</span>
            <input type="text" name="groom_name" required value="<?= $e($settings['groom_name'] ?? '') ?>">
        </label>
        <label class="field">
            <span>Tên cô dâu</span>
            <input type="text" name="bride_name" required value="<?= $e($settings['bride_name'] ?? '') ?>">
        </label>
    </div>

    <div class="form-row-2">
        <label class="field">
            <span>Phụ huynh nhà trai</span>
            <input type="text" name="groom_parents" value="<?= $e($settings['groom_parents'] ?? '') ?>">
        </label>
        <label class="field">
            <span>Phụ huynh nhà gái</span>
            <input type="text" name="bride_parents" value="<?= $e($settings['bride_parents'] ?? '') ?>">
        </label>
    </div>

    <div class="form-row-2">
        <label class="field">
            <span>Giới thiệu chú rể</span>
            <textarea name="groom_bio" rows="2"><?= $e($settings['groom_bio'] ?? '') ?></textarea>
        </label>
        <label class="field">
            <span>Giới thiệu cô dâu</span>
            <textarea name="bride_bio" rows="2"><?= $e($settings['bride_bio'] ?? '') ?></textarea>
        </label>
    </div>

    <div class="form-row-3">
        <label class="field">
            <span>Ngày cưới chính</span>
            <input type="date" name="wedding_date" value="<?= $e($settings['wedding_date'] ?? '') ?>">
        </label>
        <label class="field">
            <span>Giờ lễ chính</span>
            <input type="time" name="wedding_time" value="<?= $e($settings['wedding_time'] ?? '') ?>">
        </label>
        <label class="field">
            <span>Ngôn ngữ mặc định</span>
            <select name="default_lang">
                <?php
                $langs = $supportedLangs ?? [
                    'vi' => 'Tiếng Việt', 'en' => 'English', 'zh' => '中文',
                    'th' => 'ไทย', 'lo' => 'ລາວ', 'fr' => 'Français',
                ];
                foreach ($langs as $lCode => $lName):
                ?>
                    <option value="<?= $e($lCode) ?>" <?= ($settings['default_lang'] ?? 'vi') === $lCode ? 'selected' : '' ?>><?= $e($lName) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <div class="form-row-2">
        <label class="field">
            <span>Giao diện trang cưới</span>
            <select name="theme">
                <?php foreach ($themes as $key => $info): ?>
                    <option value="<?= $e($key) ?>" <?= ($settings['theme'] ?? 'hoang-kim') === $key ? 'selected' : '' ?>>
                        <?= $e($info['name']) ?> (<?= $e($info['category']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">
            <span>Phong cách thiệp mở đầu</span>
            <select name="card_style">
                <?php foreach ($cardStyles as $key => $label): ?>
                    <option value="<?= $e($key) ?>" <?= ($settings['card_style'] ?? 'wax-seal') === $key ? 'selected' : '' ?>>
                        <?= $e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>

    <label class="field">
        <span>Lời dẫn đầu trang</span>
        <input type="text" name="hero_subtitle" value="<?= $e($settings['hero_subtitle'] ?? '') ?>">
    </label>
    <label class="field">
        <span>Trích dẫn mở đầu</span>
        <input type="text" name="opening_quote" value="<?= $e($settings['opening_quote'] ?? '') ?>">
    </label>
    <label class="field">
        <span>Lời cảm ơn chân trang</span>
        <input type="text" name="closing_note" value="<?= $e($settings['closing_note'] ?? '') ?>">
    </label>

    <div class="check-grid">
        <label class="check-field"><input type="checkbox" name="is_published" value="1" <?= ($settings['is_published'] ?? '1') === '1' ? 'checked' : '' ?>><span>Mở công khai trang cưới</span></label>
        <label class="check-field"><input type="checkbox" name="invite_card_enabled" value="1" <?= ($settings['invite_card_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Hiện phong bì thiệp mở đầu</span></label>
        <label class="check-field"><input type="checkbox" name="rsvp_enabled" value="1" <?= ($settings['rsvp_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Bật xác nhận tham dự (RSVP)</span></label>
        <label class="check-field"><input type="checkbox" name="wishes_enabled" value="1" <?= ($settings['wishes_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Bật sổ lời chúc</span></label>
        <label class="check-field"><input type="checkbox" name="wishes_approval" value="1" <?= ($settings['wishes_approval'] ?? '0') === '1' ? 'checked' : '' ?>><span>Duyệt lời chúc trước khi hiện</span></label>
        <label class="check-field"><input type="checkbox" name="guest_upload_enabled" value="1" <?= ($settings['guest_upload_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Cho khách gửi ảnh qua QR</span></label>
        <label class="check-field"><input type="checkbox" name="guest_upload_approval" value="1" <?= ($settings['guest_upload_approval'] ?? '0') === '1' ? 'checked' : '' ?>><span>Duyệt ảnh khách trước khi hiện</span></label>
        <label class="check-field"><input type="checkbox" name="album_download_enabled" value="1" <?= ($settings['album_download_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Cho tải cả album (.zip)</span></label>
        <label class="check-field"><input type="checkbox" name="slideshow_enabled" value="1" <?= ($settings['slideshow_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Bật màn hình trình chiếu</span></label>
        <label class="check-field"><input type="checkbox" name="gift_enabled" value="1" <?= ($settings['gift_enabled'] ?? '1') === '1' ? 'checked' : '' ?>><span>Hiển thị mục Mừng cưới VietQR</span></label>
    </div>

    <hr class="divider-line">
    <h3>Thông tin Hộp Mừng Cưới (VietQR)</h3>
    <div class="form-row-2">
        <label class="field">
            <span>Tiêu đề mục mừng cưới</span>
            <input type="text" name="gift_title" value="<?= $e($settings['gift_title'] ?? 'Hộp Mừng Cưới') ?>">
        </label>
        <label class="field">
            <span>Lời nhắn mục mừng cưới</span>
            <input type="text" name="gift_note" value="<?= $e($settings['gift_note'] ?? '') ?>">
        </label>
    </div>

    <div class="form-row-2">
        <fieldset class="sub-box">
            <legend>Tài khoản Nhà Trai (Mặc định đã tích hợp VietQR)</legend>
            <label class="field">
                <span>Ngân hàng</span>
                <select name="gift_groom_bank_bin">
                    <option value="">-- Không hiển thị --</option>
                    <?php foreach ($banks as $bin => $bName): ?>
                        <option value="<?= $e($bin) ?>" <?= ($settings['gift_groom_bank_bin'] ?? '') === $bin ? 'selected' : '' ?>><?= $e($bName) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Số tài khoản</span>
                <input type="text" name="gift_groom_account" value="<?= $e($settings['gift_groom_account'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Chủ tài khoản</span>
                <input type="text" name="gift_groom_holder" value="<?= $e($settings['gift_groom_holder'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Chi nhánh / Phòng giao dịch</span>
                <input type="text" name="gift_groom_branch" value="<?= $e($settings['gift_groom_branch'] ?? '') ?>">
            </label>
        </fieldset>

        <fieldset class="sub-box">
            <legend>Tài khoản Nhà Gái (Tùy chọn)</legend>
            <label class="field">
                <span>Ngân hàng</span>
                <select name="gift_bride_bank_bin">
                    <option value="">-- Không hiển thị --</option>
                    <?php foreach ($banks as $bin => $bName): ?>
                        <option value="<?= $e($bin) ?>" <?= ($settings['gift_bride_bank_bin'] ?? '') === $bin ? 'selected' : '' ?>><?= $e($bName) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Số tài khoản</span>
                <input type="text" name="gift_bride_account" value="<?= $e($settings['gift_bride_account'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Chủ tài khoản</span>
                <input type="text" name="gift_bride_holder" value="<?= $e($settings['gift_bride_holder'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Chi nhánh / Phòng giao dịch</span>
                <input type="text" name="gift_bride_branch" value="<?= $e($settings['gift_bride_branch'] ?? '') ?>">
            </label>
        </fieldset>
    </div>

    <hr class="divider-line">
    <h3>Khóa riêng tư trang cưới</h3>
    <div class="form-row-2">
        <label class="field">
            <span>Chế độ mật khẩu xem trang</span>
            <select name="site_password_mode">
                <option value="keep">Giữ nguyên hiện tại (<?= !empty($settings['site_password_hash']) ? 'Đang bật' : 'Đang tắt' ?>)</option>
                <option value="set">Đặt mật khẩu mới</option>
                <option value="off">Tắt mật khẩu (ai có link đều xem được)</option>
            </select>
        </label>
        <label class="field">
            <span>Mật khẩu xem trang mới (tối thiểu 4 ký tự)</span>
            <input type="text" name="site_password" placeholder="Chỉ nhập khi chọn Đặt mật khẩu mới">
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Lưu toàn bộ cài đặt</button>
</form>

<section id="su-kien" class="panel">
    <div class="panel-head">
        <h2>Lịch trình sự kiện cưới</h2>
    </div>
    <form method="post" action="/admin/content/events" class="stack-form">
        <?= $csrf() ?>
        <?php for ($i = 0; $i < max(2, count($events)); $i++): ?>
            <?php $ev = $events[$i] ?? []; ?>
            <div class="sub-box">
                <div class="form-row-3">
                    <label class="field"><span>Tên buổi lễ</span><input type="text" name="ev_title[]" value="<?= $e($ev['title'] ?? '') ?>"></label>
                    <label class="field"><span>Ngày</span><input type="date" name="ev_date[]" value="<?= $e($ev['date'] ?? '') ?>"></label>
                    <label class="field"><span>Giờ bắt đầu</span><input type="time" name="ev_time[]" value="<?= $e($ev['time'] ?? '') ?>"></label>
                </div>
                <div class="form-row-3">
                    <label class="field"><span>Giờ kết thúc</span><input type="time" name="ev_end_time[]" value="<?= $e($ev['end_time'] ?? '') ?>"></label>
                    <label class="field"><span>Địa điểm</span><input type="text" name="ev_venue[]" value="<?= $e($ev['venue'] ?? '') ?>"></label>
                    <label class="field"><span>Trang phục gợi ý</span><input type="text" name="ev_dress[]" value="<?= $e($ev['dress_code'] ?? '') ?>"></label>
                </div>
                <div class="form-row-2">
                    <label class="field"><span>Địa chỉ chi tiết</span><input type="text" name="ev_address[]" value="<?= $e($ev['address'] ?? '') ?>"></label>
                    <label class="field"><span>Liên kết Google Maps</span><input type="url" name="ev_map[]" value="<?= $e($ev['map_url'] ?? '') ?>"></label>
                </div>
            </div>
        <?php endfor; ?>
        <button type="submit" class="btn btn-primary">Lưu lịch trình sự kiện</button>
    </form>
</section>

<section id="cau-chuyen" class="panel">
    <div class="panel-head">
        <h2>Câu chuyện tình yêu</h2>
    </div>
    <form method="post" action="/admin/content/stories" class="stack-form">
        <?= $csrf() ?>
        <?php for ($i = 0; $i < max(3, count($stories)); $i++): ?>
            <?php $st = $stories[$i] ?? []; ?>
            <div class="form-row-3">
                <label class="field"><span>Mốc thời gian</span><input type="text" name="st_year[]" value="<?= $e($st['year'] ?? '') ?>"></label>
                <label class="field"><span>Tiêu đề</span><input type="text" name="st_title[]" value="<?= $e($st['title'] ?? '') ?>"></label>
                <label class="field"><span>Nội dung</span><input type="text" name="st_content[]" value="<?= $e($st['content'] ?? '') ?>"></label>
            </div>
        <?php endfor; ?>
        <button type="submit" class="btn btn-primary">Lưu câu chuyện</button>
    </form>
</section>

<div class="admin-grid-2">
    <section id="nhac-nen" class="panel">
        <div class="panel-head">
            <h2>Nhạc nền trang cưới</h2>
        </div>
        <form method="post" action="/admin/settings/music" enctype="multipart/form-data" class="stack-form">
            <?= $csrf() ?>
            <label class="field">
                <span>Tên bài hát hiển thị</span>
                <input type="text" name="music_title" value="<?= $e($settings['music_title'] ?? '') ?>">
            </label>
            <label class="field">
                <span>Tải tệp nhạc (MP3, M4A, OGG - tối đa 20 MB)</span>
                <input type="file" name="music" accept=".mp3,.m4a,.ogg,audio/*">
            </label>
            <div class="row-actions">
                <button type="submit" class="btn btn-primary btn-sm">Tải nhạc lên</button>
                <?php if (!empty($settings['music_file'])): ?>
                    <button type="submit" name="remove_music" value="1" class="btn btn-danger btn-sm">Gỡ nhạc hiện tại</button>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section id="bao-mat" class="panel">
        <div class="panel-head">
            <h2>Đổi mật khẩu &amp; Sao lưu dữ liệu</h2>
        </div>
        <form method="post" action="/admin/settings/password" class="stack-form">
            <?= $csrf() ?>
            <label class="field"><span>Mật khẩu hiện tại</span><input type="password" name="current_password" required></label>
            <label class="field"><span>Mật khẩu mới (tối thiểu 8 ký tự)</span><input type="password" name="new_password" required minlength="8"></label>
            <label class="field"><span>Nhập lại mật khẩu mới</span><input type="password" name="confirm_password" required minlength="8"></label>
            <div class="row-actions">
                <button type="submit" class="btn btn-primary btn-sm">Cập nhật mật khẩu</button>
                <a id="sao-luu" href="/admin/settings/backup" class="btn btn-outline btn-sm">Tải bản sao cơ sở dữ liệu (.db)</a>
            </div>
        </form>
    </section>
</div>
