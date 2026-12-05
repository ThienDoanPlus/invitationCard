<?php
/** @var string $title */
/** @var string $content */
/** @var string $activeNav */
/** @var array<string, mixed>|null $adminUser */
/** @var callable $e */
/** @var callable $asset */
/** @var callable $csrf */
/** @var callable $csrfToken */
$navItems = [
    'dashboard' => ['label' => 'Tổng quan', 'url' => '/admin'],
    'onboarding' => ['label' => 'Khởi tạo nhanh', 'url' => '/admin/onboarding'],
    'guests' => ['label' => 'Khách mời & RSVP', 'url' => '/admin/guests'],
    'tables' => ['label' => 'Sơ đồ bàn tiệc', 'url' => '/admin/tables'],
    'albums' => ['label' => 'Album ảnh', 'url' => '/admin/albums'],
    'moderation' => ['label' => 'Kiểm duyệt', 'url' => '/admin/moderation'],
    'checklist' => ['label' => 'Kế hoạch & Ngân sách', 'url' => '/admin/checklist'],
    'print' => ['label' => 'In thiệp & Thẻ QR', 'url' => '/admin/print'],
    'settings' => ['label' => 'Cài đặt hệ thống', 'url' => '/admin/settings'],
];
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?= $e($csrfToken()) ?>">
    <title><?= $e($title) ?> - invitationCard</title>
    <link rel="icon" type="image/svg+xml" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="shortcut icon" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/print.css')) ?>" media="print">
</head>
<body class="admin-body">
    <div class="admin-backdrop no-print" data-admin-backdrop hidden></div>
    <aside class="admin-sidebar no-print" id="admin-sidebar">
        <div class="admin-brand admin-brand-row">
            <div>
                <a href="/admin" class="brand-mark">invitationCard</a>
                <p class="brand-sub"><?= $e(($settings['groom_name'] ?? 'Tuấn Kiệt') . ' & ' . ($settings['bride_name'] ?? 'Thanh Thúy')) ?></p>
            </div>
            <button type="button" class="admin-drawer-close" data-admin-drawer-close aria-label="Đóng thanh điều hướng">&times;</button>
        </div>
        <nav class="admin-nav" aria-label="Điều hướng quản trị">
            <?php foreach ($navItems as $key => $item): ?>
                <a href="<?= $e($item['url']) ?>" class="<?= ($activeNav ?? '') === $key ? 'is-active' : '' ?>">
                    <?= $e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-footer">
            <a href="/thiep-cuoi" target="_blank" class="btn btn-outline btn-sm btn-block">Mở trang sửa trực tiếp</a>
            <?php if (!empty($activeTenant)): ?>
                <a href="<?= $e($publicHomePath ?? '/thiep-cuoi') ?>" target="_blank" class="btn btn-primary btn-sm btn-block">Xem link thiệp công khai</a>
            <?php endif; ?>
            <a href="/" target="_blank" class="btn btn-ghost btn-sm btn-block">Trang giới thiệu (40 mẫu)</a>
            <a href="<?= $e(($tenantPrefix ?? '') . '/trinh-chieu') ?>" target="_blank" class="btn btn-outline btn-sm btn-block">Mở màn trình chiếu</a>
            <form method="post" action="/admin/logout">
                <?= $csrf() ?>
                <button type="submit" class="btn btn-ghost btn-sm btn-block">Đăng xuất</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar no-print">
            <div class="admin-topbar-left">
                <button type="button" class="admin-menu-btn" data-admin-drawer-open aria-controls="admin-sidebar" aria-expanded="false">Menu</button>
                <h1 class="admin-page-title"><?= $e($title) ?></h1>
            </div>
            <div class="admin-topbar-actions">
                <span class="admin-user-label"><?= $e($adminUser['display_name'] ?? 'Quản trị viên') ?></span>
            </div>
        </header>

        <main class="admin-content">
            <?php if (!empty($flash)): ?>
                <div class="alert alert-<?= $e($flash['type']) ?> no-print" role="status">
                    <?= $e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>

    <div id="ic-toast" class="ic-toast no-print" role="status" aria-live="polite" hidden></div>

    <script src="<?= $e($asset('assets/js/core.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/dropdown.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/music.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/qr.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
