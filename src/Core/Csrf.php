<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Sinh và xác thực mã chống giả mạo yêu cầu (CSRF Token).
 */
final class Csrf
{
    private const KEY = '_csrf_token';

    public static function token(): string
    {
        $session = App::get()->session();
        $token = $session->get(self::KEY);
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            $session->set(self::KEY, $token);
        }

        return $token;
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(Request $request): bool
    {
        $expected = self::token();
        $provided = $request->input('csrf_token');
        if ($provided === '') {
            $provided = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        }

        return $provided !== '' && hash_equals($expected, $provided);
    }
}
