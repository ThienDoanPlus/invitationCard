<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Bộ nạp lớp tự động tuân thủ chuẩn PSR-4 cho không gian tên InvitationCard.
 */
final class Autoloader
{
    private const PREFIX = 'InvitationCard\\';

    public static function register(string $baseDir): void
    {
        $srcDir = rtrim($baseDir, '/\\') . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;

        spl_autoload_register(static function (string $class) use ($srcDir): void {
            if (strncmp($class, self::PREFIX, strlen(self::PREFIX)) !== 0) {
                return;
            }

            $relative = substr($class, strlen(self::PREFIX));
            $file = $srcDir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }
}
