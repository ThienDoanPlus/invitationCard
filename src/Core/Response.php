<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Chuẩn hóa phản hồi HTTP kèm các tiêu đề bảo mật mặc định.
 */
final class Response
{
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }

    public static function html(string $body, int $status = 200): never
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo $body;
        exit;
    }

    /** @param array<string, mixed> $payload */
    public static function json(array $payload, int $status = 200): never
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function redirect(string $url, int $status = 302): never
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    public static function notFound(): never
    {
        $html = View::render('public/not_found', ['title' => 'Không tìm thấy trang'], 'bare');
        self::html($html, 404);
    }

    public static function downloadContent(string $content, string $filename, string $contentType): never
    {
        self::sendSecurityHeaders();
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $filename) . '"');
        header('Content-Length: ' . strlen($content));
        header('Cache-Control: no-store');
        echo $content;
        exit;
    }
}
