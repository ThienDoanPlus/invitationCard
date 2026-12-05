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

<?php if (!empty($activeTenant)): ?>
<section class="panel stack-form" id="duong-dan-rieng">
    <div class="panel-head">
        <div>
            <h2>Đường dẫn thiệp cưới riêng (Multi-Tenant)</h2>
            <p class="muted">Mỗi cặp đôi sở hữu một không gian cơ sở dữ liệu tách biệt và bộ đường dẫn chia sẻ riêng cho khách mời.</p>
        </div>
        <a href="<?= $e($publicHomePath ?? '/thiep-cuoi') ?>" target="_blank" class="btn btn-outline btn-sm">Mở trang khách xem</a>
    </div>

    <div class="form-row-2">
        <div class="field">
            <span>Link thiệp chính thức gửi khách</span>
            <div class="copy-row">
                <input type="text" readonly value="<?= $e($publicWeddingUrl ?? '') ?>">
                <button type="button" class="btn btn-outline btn-sm" data-copy-text="<?= $e($publicWeddingUrl ?? '') ?>">Sao chép</button>
            </div>
        </div>
        <div class="field">
            <span>Link khách gửi ảnh kỷ niệm (QR bàn tiệc)</span>
            <div class="copy-row">
                <input type="text" readonly value="<?= $e(($baseUrl ?? '') . ($tenantPrefix ?? '') . '/gui-anh') ?>">
                <button type="button" class="btn btn-outline btn-sm" data-copy-text="<?= $e(($baseUrl ?? '') . ($tenantPrefix ?? '') . '/gui-anh') ?>">Sao chép</button>
            </div>
        </div>
    </div>

    <form method="post" action="/admin/settings/slug" class="inline-form" style="margin-top:8px">
        <?= $csrf() ?>
        <label class="field" style="flex:1;min-width:240px">
            <span>Tùy chỉnh tên đường dẫn (slug: chữ thường không dấu, số và dấu gạch ngang)</span>
            <input type="text"
                   name="wedding_slug"
                   required
                   minlength="3"
                   maxlength="48"
                   pattern="[a-zA-Z0-9-]{3,48}"
                   value="<?= $e((string) ($activeTenant['slug'] ?? '')) ?>"
                   placeholder="minh-hoang-thu-ha">
        </label>
        <button type="submit" class="btn btn-primary btn-sm" style="align-self:flex-end">Cập nhật đường dẫn</button>
    </form>
</section>
<?php endif; ?>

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

<section id="luu-tru-anh" class="panel">
    <?php
    $gd = $gdrive ?? [
        'enabled' => false,
        'webhook_url' => '',
        'secret' => '',
        'folder_id' => '',
        'scope_guest' => true,
        'scope_album' => true,
        'fallback_local' => false,
    ];
    ?>
    <div class="panel-head">
        <div>
            <h2>Lưu trữ ảnh trên Google Drive của cặp đôi</h2>
            <p class="muted" style="margin:4px 0 0">Khách và quản trị vẫn tải ảnh ngay trên web — ảnh được nén nhẹ trên trình duyệt rồi đẩy thẳng vào Google Drive cá nhân (15 GB miễn phí), máy chủ không tốn dung lượng.</p>
        </div>
        <span class="gdrive-status-badge <?= !empty($gd['enabled']) ? 'is-on' : 'is-off' ?>">
            <?= !empty($gd['enabled']) ? 'Đang đẩy sang Google Drive' : 'Đang lưu trên máy chủ' ?>
        </span>
    </div>

    <form method="post" action="/admin/settings/gdrive" class="stack-form" id="gdrive-settings-form">
        <?= $csrf() ?>
        <div class="check-grid">
            <label class="check-field">
                <input type="checkbox" name="gdrive_enabled" value="1" <?= !empty($gd['enabled']) ? 'checked' : '' ?>>
                <span><strong>Bật đẩy ảnh trực tiếp lên Google Drive</strong></span>
            </label>
            <label class="check-field">
                <input type="checkbox" name="gdrive_scope_guest" value="1" <?= !empty($gd['scope_guest']) ? 'checked' : '' ?>>
                <span>Áp dụng cho Gửi ảnh kỷ niệm khách mời (/gui-anh)</span>
            </label>
            <label class="check-field">
                <input type="checkbox" name="gdrive_scope_album" value="1" <?= !empty($gd['scope_album']) ? 'checked' : '' ?>>
                <span>Áp dụng cho Album Ảnh Cưới &amp; ảnh trên thiệp</span>
            </label>
            <label class="check-field">
                <input type="checkbox" name="gdrive_fallback_local" value="1" <?= !empty($gd['fallback_local']) ? 'checked' : '' ?>>
                <span>Tự lưu dự phòng vào máy chủ nếu Drive tạm gián đoạn</span>
            </label>
        </div>

        <label class="field">
            <span>URL Google Apps Script Web App</span>
            <input type="url"
                   name="gdrive_webhook_url"
                   id="gdrive-webhook-url"
                   value="<?= $e((string) ($gd['webhook_url'] ?? '')) ?>"
                   placeholder="https://script.google.com/macros/s/AKfycb.../exec">
        </label>

        <div class="form-row-2">
            <label class="field">
                <span>ID hoặc liên kết thư mục Google Drive gốc (tùy chọn)</span>
                <input type="text"
                       name="gdrive_folder_id"
                       id="gdrive-folder-id"
                       value="<?= $e((string) ($gd['folder_id'] ?? '')) ?>"
                       placeholder="Để trống để tự tạo thư mục InvitationCard - Kho Anh Cuoi">
            </label>
            <label class="field">
                <span>Mã bảo mật (Secret Token)</span>
                <input type="text"
                       name="gdrive_secret"
                       id="gdrive-secret"
                       value="<?= $e((string) ($gd['secret'] ?? '')) ?>"
                       required>
            </label>
        </div>

        <div class="row-actions">
            <button type="submit" class="btn btn-primary btn-sm">Lưu cấu hình Google Drive</button>
            <button type="button" class="btn btn-outline btn-sm" data-gdrive-test>Kiểm tra kết nối</button>
            <span class="gdrive-test-result" data-gdrive-test-result role="status" aria-live="polite"></span>
        </div>
    </form>

    <details class="gdrive-script-details">
        <summary>Hướng dẫn thiết lập Google Drive miễn phí trong 2 phút &amp; Mã Google Apps Script (Code.gs)</summary>
        <div class="gdrive-guide-body">
            <ol class="gdrive-steps">
                <li>Truy cập <a href="https://script.google.com/" target="_blank" rel="noopener noreferrer">script.google.com</a> bằng tài khoản Gmail cá nhân của cặp đôi, bấm <strong>Dự án mới</strong>.</li>
                <li>Xóa mã mẫu và dán toàn bộ đoạn mã bên dưới vào tệp <code>Code.gs</code>, sau đó bấm <strong>Lưu</strong>.</li>
                <li>Bấm <strong>Triển khai (Deploy)</strong> &rarr; <strong>Tùy chọn triển khai mới</strong> &rarr; chọn loại <strong>Ứng dụng web (Web app)</strong>. Chọn Thực thi dưới tên: <strong>Tôi (Me)</strong> và Ai có quyền truy cập: <strong>Bất kỳ ai (Anyone)</strong> &rarr; bấm <strong>Triển khai</strong> và cấp quyền truy cập Drive.</li>
                <li>Sao chép <strong>URL ứng dụng web</strong> (dạng <code>https://script.google.com/macros/s/.../exec</code>), dán vào ô phía trên, bấm <strong>Kiểm tra kết nối</strong> rồi tick bật lưu trữ và bấm <strong>Lưu cấu hình</strong>.</li>
            </ol>

            <div class="gdrive-notes-box">
                <h4>Lưu ý xử lý nhanh nếu gặp cảnh báo hoặc lỗi kết nối</h4>
                <ul>
                    <li><strong>Hiện màn hình "Google hasn't verified this app" khi ủy quyền:</strong> Đây là cảnh báo mặc định của Google cho mọi script cá nhân bạn tự tạo (tài khoản nhà phát triển chính là Gmail của bạn). Bấm <strong>Advanced (Nâng cao)</strong> &rarr; <strong>Go to &lt;Tên dự án&gt; (unsafe)</strong> &rarr; <strong>Allow (Cho phép)</strong>. Chỉ cần làm 1 lần duy nhất, khách mời sẽ không bao giờ thấy màn hình này.</li>
                    <li><strong>Báo lỗi chưa bật quyền "Bất kỳ ai (Anyone)":</strong> Kiểm tra lại mục <em>Ai có quyền truy cập</em> phải chọn dòng cuối cùng là <strong>Bất kỳ ai (Anyone)</strong>, không chọn nhầm <em>Bất kỳ ai có Tài khoản Google</em>. Khi sửa lại quyền, vào <strong>Triển khai &rarr; Quản lý các tệp triển khai &rarr; biểu tượng cây bút Sửa &rarr; chọn Phiên bản: Phiên bản mới (New version) &rarr; Triển khai</strong>.</li>
                    <li><strong>Dán nhầm link chạy thử <code>/dev</code> hoặc link nhiều tài khoản <code>/u/0/</code>:</strong> Bắt buộc dùng URL triển khai chính thức kết thúc bằng <code>/exec</code> (hệ thống tự bỏ <code>/u/0/</code> nếu có).</li>
                    <li><strong>Tài khoản công ty / trường học (Google Workspace):</strong> Một số tổ chức khóa quyền <em>Bất kỳ ai</em> — hãy dùng tài khoản <code>@gmail.com</code> cá nhân để thiết lập nhanh nhất.</li>
                    <li><strong>Lỗi "Sai mã bảo mật (Secret Token)":</strong> Chuỗi <code>SECRET_TOKEN</code> trong tệp <code>Code.gs</code> phải khớp hoàn toàn với ô <em>Mã bảo mật</em> phía trên (bấm <strong>Sao chép mã Apps Script</strong> để lấy mã đã điền sẵn).</li>
                </ul>
            </div>

            <div class="row-actions" style="margin-bottom:8px">
                <button type="button" class="btn btn-outline btn-xs" data-gdrive-copy-script>Sao chép mã Apps Script</button>
            </div>
            <pre class="gdrive-code-box"><code id="gdrive-apps-script-code"><?= $e((string) ($gdriveScript ?? '')) ?></code></pre>
        </div>
    </details>
</section>

<div class="admin-grid-2">
    <section id="nhac-nen" class="panel">
        <div class="panel-head">
            <h2>Nhạc nền trang cưới</h2>
            <span class="badge-soft" data-music-track-title><?= $e($activeTrack['title'] ?? 'Canon in D — Pachelbel') ?></span>
        </div>
        <audio id="wedding-audio" loop preload="none" <?= !empty($activeTrack['url']) ? 'src="' . $e($activeTrack['url']) . '" data-custom-src="' . $e($activeTrack['url']) . '"' : '' ?>></audio>
        <div data-music-player data-music-preset="<?= $e($activeTrack['key'] ?? 'canon-in-d') ?>">
            <?php
            $canManageMusic = true;
            require dirname(__DIR__) . '/public/partials/music_library.php';
            ?>
        </div>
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
