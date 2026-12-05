<?php
/** @var string $title */
/** @var string $content */
/** @var string $theme */
/** @var array<string, string> $settings */
/** @var \InvitationCard\Services\Localization $lang */
/** @var callable $e */
/** @var callable $asset */
/** @var callable $csrfToken */
$activeTheme = $theme ?? ($settings['theme'] ?? 'hoang-kim');
?>
<!doctype html>
<html lang="<?= $e($lang->code()) ?>" data-theme="<?= $e($activeTheme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?= $e($csrfToken()) ?>">
    <title><?= $e($title) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="shortcut icon" href="<?= $e($asset('favicon.svg')) ?>">
    <meta name="description" content="<?= $e($metaDescription ?? ('Thiệp cưới trực tuyến - ' . ($settings['groom_name'] ?? '') . ' & ' . ($settings['bride_name'] ?? ''))) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Dancing+Script:wght@500;600;700&family=Great+Vibes&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600;1,700&family=Prata&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/wedding.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/themes.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/theme-sections.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/invite-card.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/landing.css')) ?>">
</head>
<body class="<?= !empty($editMode) ? 'is-edit-mode' : '' ?>">
    <?php if (!empty($flash)): ?>
        <div class="flash-banner flash-<?= $e($flash['type']) ?>" role="status">
            <span><?= $e($flash['message']) ?></span>
            <button type="button" class="flash-close" aria-label="Đóng thông báo">&times;</button>
        </div>
    <?php endif; ?>

    <?= $content ?>

    <div id="ic-toast" class="ic-toast" role="status" aria-live="polite" hidden></div>

    <script>window.IC_I18N = <?= json_encode($lang->clientMessages(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;window.IC_TENANT_PREFIX = <?= json_encode((string) ($tenantPrefix ?? ''), JSON_UNESCAPED_SLASHES) ?>;</script>
    <script src="<?= $e($asset('assets/js/core.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/dropdown.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/qr.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/music.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/invite-card.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/wedding.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/landing.js')) ?>" defer></script>
    <?php if (!empty($editMode)): ?>
        <script src="<?= $e($asset('assets/js/editor.js')) ?>" defer></script>
    <?php endif; ?>
</body>
</html>
