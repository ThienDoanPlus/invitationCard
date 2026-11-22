<?php
/** @var string $title */
/** @var string $content */
/** @var callable $e */
/** @var callable $asset */
/** @var callable $csrfToken */
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= $e($csrfToken()) ?>">
    <title><?= $e($title) ?> - invitationCard</title>
    <link rel="icon" type="image/svg+xml" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="shortcut icon" href="<?= $e($asset('favicon.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/admin.css')) ?>">
    <link rel="stylesheet" href="<?= $e($asset('assets/css/slideshow.css')) ?>">
</head>
<body class="bare-body">
    <?= $content ?>
    <script src="<?= $e($asset('assets/js/core.js')) ?>" defer></script>
    <script src="<?= $e($asset('assets/js/qr.js')) ?>" defer></script>
</body>
</html>
