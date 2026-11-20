<?php

declare(strict_types=1);

/**
 * Router cho PHP built-in server: chỉ cho phép phục vụ tệp tĩnh hợp lệ trong public/assets/.
 */
$uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
$path = rawurldecode(substr($uri, 0, strcspn($uri, '?#')));

if (str_contains($path, "\0") || str_contains($path, '..')) {
    http_response_code(404);
    exit('Not Found');
}

if (str_starts_with($path, '/assets/')) {
    $file = realpath(__DIR__ . $path);
    $assetsRoot = realpath(__DIR__ . '/assets');
    if ($file !== false && $assetsRoot !== false && str_starts_with($file, $assetsRoot . DIRECTORY_SEPARATOR) && is_file($file)) {
        if (preg_match('/\.(css|js|jpg|jpeg|png|webp|gif|svg|ico|woff2?|ttf|otf|mp3|m4a|ogg)$/i', $file)) {
            return false;
        }
    }
    http_response_code(404);
    exit('Not Found');
}

require __DIR__ . '/index.php';
