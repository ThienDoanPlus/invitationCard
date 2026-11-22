<?php
/** @var array<int, array<string, string>> $showcaseItems */
/** @var array<string, array<string, mixed>> $guides */
/** @var array<int, array{q: string, a: string}> $faqs */
/** @var callable $e */

$defaultItem = $showcaseItems[4] ?? $showcaseItems[0];
?>
<header class="lp-header">
    <div class="container lp-header-inner">
        <a href="/" class="lp-brand">
            <span class="lp-brand-mark">IC</span>
            <span class="lp-brand-text">invitationCard</span>
        </a>
        <nav class="lp-nav" aria-label="Điều hướng trang giới thiệu">
            <a href="#mau-thiep">Mẫu thiệp</a>
            <a href="#tinh-nang">Tính năng</a>
            <a href="#cach-dung">Cách dùng</a>
            <a href="#tai-ve">Triển khai</a>
            <a href="#cam-nang">Cẩm nang</a>
            <a href="#hoi-dap">Hỏi đáp</a>
        </nav>
        <div class="lp-header-actions">
            <select class="lang-select" data-dropdown data-lang-select aria-label="Chọn ngôn ngữ" onchange="if(this.value){var u=new URL(window.location.href);u.searchParams.set('lang',this.value);window.location.href=u.toString();}">
                <?php foreach ($supportedLangs as $lCode => $lLabel): ?>
                    <option value="<?= $e($lCode) ?>" <?= $lang->code() === $lCode ? 'selected' : '' ?>><?= $e($lLabel) ?></option>
                <?php endforeach; ?>
            </select>
            <a href="/thiep-cuoi" class="btn btn-outline btn-sm lp-hide-xs">Xem thiệp mẫu</a>
            <a href="/admin/login" class="btn btn-primary btn-sm">Đăng nhập</a>
            <button type="button" class="lp-menu-toggle" data-lp-menu-toggle aria-expanded="false" aria-controls="lp-mobile-nav">Menu</button>
        </div>
    </div>
    <nav class="lp-mobile-nav" id="lp-mobile-nav" hidden aria-label="Điều hướng di động">
        <a href="#mau-thiep">Mẫu thiệp</a>
        <a href="#tinh-nang">Tính năng</a>
        <a href="#cach-dung">Cách dùng</a>
        <a href="#tai-ve">Triển khai</a>
        <a href="#cam-nang">Cẩm nang</a>
        <a href="#hoi-dap">Hỏi đáp</a>
        <a href="/thiep-cuoi">Xem thiệp mẫu</a>
    </nav>
</header>

<main class="lp-main">
    <section id="mau-thiep" class="lp-hero">
        <div class="container">
            <p class="lp-eyebrow">NỀN TẢNG THIỆP CƯỚI TRỰC TUYẾN MÃ NGUỒN MỞ</p>
            <h1 class="lp-hero-title">Thiệp cưới online miễn phí — website cưới của riêng hai bạn</h1>
            <p class="lp-hero-sub">
                30 mẫu giao diện đẹp &middot; 10 mẫu thiệp mở đầu 3D VIP &middot; thiệp mời riêng từng khách có xác nhận tham dự &middot; QR mừng cưới VietQR &middot; khách gửi ảnh qua QR. Chọn mẫu bên dưới để xem demo thật.
            </p>

            <div class="lp-showcase-split">
                <aside class="lp-showcase-sidebar" aria-label="Danh sách 40 mẫu giao diện và thiệp VIP">
                    <div class="lp-sidebar-head">
                        <select id="lp-filter-select" class="lp-sidebar-filter" data-dropdown aria-label="Lọc danh mục mẫu thiệp">
                            <option value="all">Tất cả (40 mẫu)</option>
                            <option value="classic">Cổ điển &amp; Hiện đại (01–10)</option>
                            <option value="vn">Di sản Việt Nam (11–20)</option>
                            <option value="online">Cao cấp Bản online (21–30)</option>
                            <option value="vip-card">Thiệp mở đầu VIP (31–40)</option>
                        </select>
                        <div class="lp-mobile-picker-wrap">
                            <select id="lp-mobile-sample-select" data-dropdown aria-label="Chọn mẫu thiệp xem demo">
                                <?php foreach ($showcaseItems as $item): ?>
                                    <option value="<?= $e($item['key']) ?>" <?= $item['key'] === $defaultItem['key'] ? 'selected' : '' ?>>
                                        <?= $e($item['num'] . ' — ' . $item['name'] . ($item['badge'] !== '' ? ' (' . $item['badge'] . ')' : '')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="lp-sample-listbox" id="lp-showcase-grid" role="listbox" aria-label="Chọn mẫu thiệp">
                        <?php foreach ($showcaseItems as $item): ?>
                            <?php
                            $numInt = (int) $item['num'];
                            $group = $numInt <= 10 ? 'classic' : ($numInt <= 20 ? 'vn' : ($numInt <= 30 ? 'online' : 'vip-card'));
                            $isDefault = $item['key'] === $defaultItem['key'];
                            ?>
                            <button type="button"
                                    role="option"
                                    aria-selected="<?= $isDefault ? 'true' : 'false' ?>"
                                    class="lp-sample-row <?= $isDefault ? 'is-active' : '' ?>"
                                    style="--item-accent: <?= $e($item['accent']) ?>"
                                    data-lp-item
                                    data-lp-key="<?= $e($item['key']) ?>"
                                    data-lp-group="<?= $e($group) ?>"
                                    data-lp-name="<?= $e($item['name']) ?>"
                                    data-lp-slug="<?= $e($item['demo_slug']) ?>"
                                    data-lp-preview="<?= $e($item['preview_url']) ?>"
                                    data-lp-open="<?= $e($item['open_url']) ?>"
                                    data-lp-desc="<?= $e($item['description']) ?>">
                                <span class="lp-row-num"><?= $e($item['num']) ?></span>
                                <span class="lp-row-main">
                                    <span class="lp-row-name"><?= $e($item['name']) ?></span>
                                    <?php if ($item['badge'] !== ''): ?>
                                        <span class="lp-row-badge <?= $item['badge'] === 'Mới' ? 'is-new' : '' ?>"><?= $e($item['badge']) ?></span>
                                    <?php endif; ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <div class="lp-preview-shell" id="lp-preview-shell">
                    <div class="lp-preview-bar">
                        <div class="lp-browser-dots" aria-hidden="true">
                            <span></span><span></span><span></span>
                        </div>
                        <div class="lp-browser-url" id="lp-preview-url"><?= $e($defaultItem['demo_slug']) ?>.invitationcard</div>
                        <div class="lp-preview-tools">
                            <div class="lp-viewport-toggle" role="group" aria-label="Chế độ xem khung hình">
                                <button type="button" class="is-active" data-lp-viewport="desktop" title="Xem theo tỉ lệ Desktop (1440×900)">Desktop</button>
                                <button type="button" data-lp-viewport="mobile" title="Xem mô phỏng iPhone 14 Pro Max (430×932)">Mobile</button>
                            </div>
                            <a href="<?= $e($defaultItem['open_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-xs" id="lp-open-demo-btn">
                                Mở demo <?= $e($defaultItem['name']) ?>
                            </a>
                        </div>
                    </div>
                    <div class="lp-preview-stage is-desktop" id="lp-preview-stage">
                        <div class="lp-device-frame" id="lp-device-frame">
                            <span class="iphone-btn iphone-btn-mute" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-vol-up" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-vol-down" aria-hidden="true"></span>
                            <span class="iphone-btn iphone-btn-power" aria-hidden="true"></span>
                            <div class="lp-device-screen">
                                <div class="iphone-status-bar" aria-hidden="true">
                                    <span class="iphone-time">09:41</span>
                                    <span class="iphone-dynamic-island"></span>
                                    <span class="iphone-signal">5G &middot; 100%</span>
                                </div>
                                <iframe id="lp-preview-iframe"
                                        src="<?= $e($defaultItem['preview_url']) ?>"
                                        title="Xem trước giao diện thiệp cưới trực tiếp"
                                        loading="lazy"></iframe>
                                <div class="iphone-home-indicator" aria-hidden="true"><span></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="lp-preview-foot">
                        <p id="lp-preview-desc"><?= $e($defaultItem['description']) ?></p>
                        <p class="lp-preview-note">
                            Mỗi giao diện và thiệp VIP ở trên đều chạy trên trang cưới thật, dữ liệu thật. Trải nghiệm chỉnh sửa trực tiếp tại <a href="/admin">Trang quản trị</a> hoặc mở <a href="/thiep-cuoi">Thiệp cưới mẫu</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="tinh-nang" class="lp-section lp-section--alt">
        <div class="container">
            <div class="lp-feature-row">
                <div class="lp-feature-copy">
                    <p class="lp-kicker">Ai cũng làm được</p>
                    <h2>Sửa trang cưới như sửa tin nhắn</h2>
                    <ul class="lp-check-list">
                        <li>Trỏ chuột vào chữ hoặc ảnh — viền nét đứt hiện ra, chạm vào là sửa trực tiếp, tự động lưu nháp sau 800ms.</li>
                        <li>Thay ảnh từng vị trí bằng nút Đổi ảnh, kéo thả vùng lấy nét và thanh phóng to (1.0x–3.0x) để khuôn mặt vào đúng khung.</li>
                        <li>Hướng dẫn 7 bước: tên cặp đôi, ngày cưới, ảnh bìa, địa điểm, album, khách mời đầu tiên và xuất bản — làm tới đâu tự đánh dấu tới đó.</li>
                        <li>Tách biệt hoàn toàn Bản nháp và Bản xuất bản: sửa thoải mái, khách chỉ thấy khi bạn bấm Xuất bản.</li>
                    </ul>
                    <a href="/admin/onboarding" class="btn btn-outline btn-sm">Thử trình khởi tạo 3 bước</a>
                </div>
                <div class="lp-feature-visual lp-card">
                    <p class="lp-mock-tag">Chế độ chỉnh sửa trực tiếp</p>
                    <div class="lp-mock-editable">Tên Chú Rể &amp; Tên Cô Dâu</div>
                    <div class="lp-mock-steps">
                        <span>[Xong] Tên cặp đôi</span>
                        <span>[Xong] Ngày cưới &amp; Âm lịch</span>
                        <span>[Xong] Địa điểm &amp; Bản đồ</span>
                        <span>[Xong] Xuất bản công khai</span>
                    </div>
                </div>
            </div>

            <div class="lp-feature-row lp-feature-row--reverse">
                <div class="lp-feature-copy">
                    <p class="lp-kicker">Khách mời</p>
                    <h2>Biết trước ai sẽ đến</h2>
                    <ul class="lp-check-list">
                        <li>Dán danh sách tên hàng loạt — mỗi khách mời nhận một thiệp 3D cá nhân hóa, một đường dẫn riêng ngắn gọn và một mã QR.</li>
                        <li>18 nhóm xưng hô chuẩn văn hóa Việt Nam tự động biến đổi đại từ và lời mời phù hợp từng mối quan hệ.</li>
                        <li>Khách bấm Sẽ tham dự hoặc Từ chối ngay trên tờ thiệp, báo số người đi cùng (có giới hạn tối đa), chọn thực đơn ăn chay và gửi lời chúc.</li>
                        <li>Trang Tổng quan thống kê tỷ lệ mở thiệp, số khách Nhà trai / Nhà gái, sơ đồ bàn tiệc và xuất danh sách ra tệp Excel (.xlsx) chuẩn tiếng Việt.</li>
                    </ul>
                    <a href="/admin/guests" class="btn btn-outline btn-sm">Quản lý danh sách khách mời</a>
                </div>
                <div class="lp-feature-visual lp-card">
                    <p class="lp-mock-tag">Thống kê RSVP trực tiếp</p>
                    <div class="lp-mock-kpi-grid">
                        <div><strong>18</strong><span>Nhóm xưng hô</span></div>
                        <div><strong>20</strong><span>Kiểu phong bì 3D</span></div>
                        <div><strong>6</strong><span>Ngôn ngữ tự động</span></div>
                        <div><strong>.xlsx</strong><span>Xuất Excel chuẩn</span></div>
                    </div>
                </div>
            </div>

            <div class="lp-feature-row">
                <div class="lp-feature-copy">
                    <p class="lp-kicker">Link riêng &amp; Tên miền riêng</p>
                    <h2>Đường dẫn gọn đẹp, toàn quyền làm chủ dữ liệu</h2>
                    <p class="lp-lead">
                        Mỗi khách mời có đường dẫn riêng gọn gàng dạng <code>/ten-khach</code> để gửi qua Zalo hoặc in mã QR lên thiệp giấy. Bạn có thể chạy trực tiếp trên máy tính cá nhân, NAS hoặc trỏ bất kỳ tên miền riêng nào về máy chủ của bạn.
                    </p>
                    <div class="lp-step-mini-list">
                        <div><strong>Bước 1:</strong> Khởi chạy trên máy tính cục bộ hoặc triển khai Docker lên VPS / máy chủ PHP 8.</div>
                        <div><strong>Bước 2:</strong> Trỏ tên miền riêng (A record / CNAME) về địa chỉ máy chủ bằng tệp cấu hình Nginx đi kèm sẵn.</div>
                        <div><strong>Bước 3:</strong> Toàn bộ cơ sở dữ liệu SQLite và ảnh cưới nằm gọn trong thư mục <code>storage/</code>, dễ dàng sao lưu chỉ với 1 lần bấm.</div>
                    </div>
                </div>
                <div class="lp-feature-visual lp-card lp-notice-box">
                    <p class="lp-mock-tag">Lưu ý khi chạy web trên máy cá nhân (Local)</p>
                    <p>
                        Trang chạy trên máy tính cá nhân sẽ chỉ mở được khi máy đang bật và có kết nối Internet — máy ngủ, tắt nguồn hoặc mất mạng thì khách mời sẽ không truy cập được. Hãy cắm sạc và tắt chế độ ngủ trong thời gian gửi thiệp, hoặc triển khai bằng <strong>Docker</strong> lên máy chủ trực tuyến 24/24.
                    </p>
                    <div class="lp-url-preview">https://minh-lan.example.vn/co-chu-lan-hung</div>
                </div>
            </div>
        </div>
    </section>

    <section id="cach-dung" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker">Cách dùng</p>
                <h2>3 bước là xong</h2>
            </div>
            <div class="lp-steps-3">
                <article class="lp-card lp-step-card">
                    <span class="lp-step-num">01</span>
                    <h3>Tải và chạy</h3>
                    <p>Giải nén mã nguồn, chạy <code>scripts/run_mac.sh</code> (macOS/Linux), <code>scripts/run_windows.bat</code> (Windows) hoặc <code>docker compose up -d</code>.</p>
                </article>
                <article class="lp-card lp-step-card">
                    <span class="lp-step-num">02</span>
                    <h3>Điền tên, ngày, ảnh</h3>
                    <p>Đăng nhập trang quản trị, điền tên chú rể, cô dâu và ngày cưới — hệ thống tự tính ngày Âm lịch và mở giao diện sửa trực tiếp.</p>
                </article>
                <article class="lp-card lp-step-card">
                    <span class="lp-step-num">03</span>
                    <h3>Xuất bản &amp; gửi link</h3>
                    <p>Bấm Xuất bản, tạo link riêng từng khách và gửi qua Zalo, Facebook hoặc in thẻ QR đặt trên bàn tiệc để khách gửi ảnh kỷ niệm.</p>
                </article>
            </div>
        </div>
    </section>

    <section id="tai-ve" class="lp-section lp-section--alt">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker">Tải về &amp; Triển khai</p>
                <h2>Miễn phí, mã nguồn mở 100%, chạy trên mọi nền tảng</h2>
                <p class="lp-section-sub">Trang mở trực tiếp trên trình duyệt điện thoại — khách mời không cần cài đặt ứng dụng hay đăng ký tài khoản.</p>
            </div>
            <div class="lp-deploy-grid">
                <article class="lp-card lp-deploy-card">
                    <h3>Windows</h3>
                    <p>Chạy bằng PHP 8 tích hợp hoặc Docker Desktop. Khởi chạy nhanh qua kịch bản <code>scripts/run_windows.bat</code>.</p>
                    <a href="/admin/onboarding" class="btn btn-outline btn-sm">Bắt đầu cấu hình ngay</a>
                </article>
                <article class="lp-card lp-deploy-card">
                    <h3>macOS / Linux</h3>
                    <p>Hỗ trợ PHP 8.2+ thuần không cần framework nặng. Khởi động nhanh qua lệnh <code>bash scripts/run_mac.sh</code>.</p>
                    <a href="/thiep-cuoi" class="btn btn-outline btn-sm">Mở trang cưới trực tiếp</a>
                </article>
                <article class="lp-card lp-deploy-card lp-deploy-card--featured">
                    <h3>Docker &amp; NAS Synology</h3>
                    <p>Đã tích hợp sẵn <code>Dockerfile</code>, <code>docker-compose.yml</code> và cấu hình Nginx đầy đủ GD, EXIF, SQLite, ZipArchive.</p>
                    <a href="/admin" class="btn btn-primary btn-sm">Vào trang quản trị</a>
                </article>
            </div>
        </div>
    </section>

    <section id="cam-nang" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker">Cẩm nang cưới</p>
                <h2>Kinh nghiệm cưới hỏi cho cô dâu chú rể</h2>
            </div>

            <div class="lp-guide-grid">
                <?php foreach ($guides as $gSlug => $guide): ?>
                    <a href="/cam-nang/<?= $e($gSlug) ?>" class="lp-card lp-guide-card">
                        <span class="lp-guide-meta"><?= $e($guide['category']) ?> &middot; <?= $e($guide['read_time']) ?></span>
                        <h3><?= $e($guide['title']) ?></h3>
                        <p><?= $e($guide['excerpt']) ?></p>
                        <span class="lp-guide-more">Đọc bài viết</span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="lp-topics-bar">
                <span>Đang được quan tâm:</span>
                <a href="/cam-nang/danh-sach-khach-moi-dam-cuoi">Xác nhận tham dự đám cưới</a>
                <a href="/cam-nang/kinh-nghiem-cuoi">Thiệp cưới online là gì</a>
                <a href="/cam-nang/kinh-nghiem-cuoi">Cách làm thiệp cưới online</a>
                <a href="/cam-nang/loi-chuc-dam-cuoi-hay">Lời mời đám cưới hay</a>
                <a href="/cam-nang/mung-cuoi-chuyen-khoan">Mừng cưới qua VietQR</a>
                <a href="/cam-nang/xem-ngay-cuoi">Cách xem ngày cưới Âm lịch</a>
            </div>

            <div class="lp-center-cta">
                <a href="/cam-nang" class="btn btn-outline">Xem tất cả bài cẩm nang cưới</a>
            </div>
        </div>
    </section>

    <section id="hoi-dap" class="lp-section lp-section--alt">
        <div class="container container-narrow">
            <div class="lp-section-head">
                <p class="lp-kicker">Hỏi đáp</p>
                <h2>Câu hỏi thường gặp</h2>
            </div>

            <div class="lp-faq-list">
                <?php foreach ($faqs as $fIdx => $faq): ?>
                    <details class="lp-faq-item" <?= $fIdx === 0 ? 'open' : '' ?>>
                        <summary><?= $e($faq['q']) ?></summary>
                        <p><?= $e($faq['a']) ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="ung-ho" class="lp-section">
        <div class="container">
            <div class="lp-section-head">
                <p class="lp-kicker">Ủng hộ &amp; Liên hệ</p>
                <h2>Cần giúp đỡ? Muốn ủng hộ dự án?</h2>
            </div>

            <div class="lp-support-grid">
                <article class="lp-card lp-support-card">
                    <h3>Hộp mừng cưới VietQR</h3>
                    <p>Tích hợp sẵn bộ sinh mã VietQR chuẩn Napas 247 hoàn toàn ngoại tuyến, hỗ trợ cả mã tĩnh lẫn mã động theo số tiền và lời chúc.</p>
                    <a href="/thiep-cuoi#mung-cuoi" class="btn btn-outline btn-sm">Xem mẫu VietQR</a>
                </article>
                <article class="lp-card lp-support-card">
                    <h3>Thử thiệp cá nhân hóa</h3>
                    <p>Trải nghiệm ngay màn hình phong bì 3D mở cổng hai cánh kèm xác nhận tham dự trực tiếp trên tờ thiệp và nhạc nền tự động.</p>
                    <a href="/thiep-cuoi?mau=gatefold&amp;xem=khach" class="btn btn-outline btn-sm">Mở thiệp mẫu 3D</a>
                </article>
                <article class="lp-card lp-support-card">
                    <h3>Quản trị trang cưới</h3>
                    <p>Quản lý khách mời, sơ đồ bàn tiệc, duyệt ảnh khách tải lên, lập ngân sách cưới và xuất danh sách ra tệp Excel (.xlsx).</p>
                    <a href="/admin" class="btn btn-primary btn-sm">Truy cập trang Quản trị</a>
                </article>
            </div>
        </div>
    </section>
</main>

<footer class="lp-footer">
    <div class="container lp-footer-inner">
        <p><strong>invitationCard</strong> &mdash; Nền tảng thiệp cưới trực tuyến mã nguồn mở, miễn phí cho mọi cặp đôi.</p>
        <div class="lp-footer-links">
            <a href="/thiep-cuoi">Thiệp cưới mẫu</a>
            <a href="/gui-anh">Gửi ảnh kỷ niệm</a>
            <a href="/trinh-chieu">Màn hình trình chiếu</a>
            <a href="/cam-nang">Cẩm nang cưới</a>
            <a href="/admin">Quản trị</a>
        </div>
    </div>
</footer>
