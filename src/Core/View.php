<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Bộ kết xuất giao diện PHP thuần kèm các hàm hỗ trợ định dạng và mã hóa đầu ra an toàn.
 */
final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = [], ?string $layout = 'public'): string
    {
        $viewsDir = App::get()->basePath('views');
        $viewFile = $viewsDir . '/' . ltrim($template, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('Không tìm thấy tệp giao diện: ' . $template);
        }

        $content = self::capture($viewFile, $data);
        if ($layout === null) {
            return $content;
        }

        $layoutFile = $viewsDir . '/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            return $content;
        }

        return self::capture($layoutFile, array_merge($data, ['content' => $content]));
    }

    /** @param array<string, mixed> $data */
    private static function capture(string $file, array $data): string
    {
        $e = static fn (mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $csrf = static fn (): string => Csrf::field();
        $csrfToken = static fn (): string => Csrf::token();
        $asset = static function (string $path): string {
            $clean = '/' . ltrim($path, '/');
            $full = App::get()->basePath('public' . $clean);
            $ver = is_file($full) ? (string) filemtime($full) : '1';
            return $clean . '?v=' . $ver;
        };

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
