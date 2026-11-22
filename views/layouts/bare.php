<?php
/** @var string $title */
/** @var string $content */
/** @var callable $e */
/** @var callable $asset */
/** @var callable $csrfToken */
?>
<!doctype html>
<html lang="<?= isset($lang) ? $e($lang->code()) : 'vi' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?= $e($csrfToken()) ?>">
    <title><?= $e($title) ?> - invitationCard</title>
    <link rel="icon" type="image/svg+xml" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="shortcut icon" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/auth.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/slideshow.css')) ?>">
</head>
<body class="bare-body <?= !empty($authMode) ? 'is-auth-page' : '' ?>">
    <?= $content ?>
    <script>window.IC_I18N = <?= isset($lang) ? json_encode($lang->clientMessages(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) : '{}' ?>;</script>
    <script src="<?= $e($asset('assets/js/core.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/dropdown.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/qr.js')) ?>" defer></script>
    <?php if (!empty($authMode)): ?>
        <script src="<?= $e($asset('assets/js/auth.js')) ?>" defer></script>
    <?php endif; ?>
</body>
</html>
