<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Làm sạch dữ liệu đầu vào chống XSS, loại bỏ thẻ nguy hiểm và chuẩn hóa chuỗi URL.
 */
final class SanitizerService
{
    public static function cleanText(string $input, int $maxLength = 600): string
    {
        $stripped = preg_replace('#<\s*(script|style|iframe|object|embed)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $input) ?? $input;
        $stripped = strip_tags($stripped);
        $stripped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $stripped) ?? $stripped;
        $stripped = trim($stripped);

        return mb_substr($stripped, 0, $maxLength, 'UTF-8');
    }

    public static function cleanUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (preg_match('/^(javascript|data|vbscript):/i', $url) === 1) {
            return '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . ltrim($url, '/');
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : '';
    }

    public static function cleanColor(string $color, string $fallback = '#2A241B'): string
    {
        $color = trim($color);

        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1 ? strtoupper($color) : $fallback;
    }

    /**
     * Phân tích tọa độ địa lý từ liên kết Google Maps (nếu có).
     */
    public static function extractMapCoords(string $mapUrl): string
    {
        // Ưu tiên !3d<lat>!4d<lng> (tọa độ ghim chính xác) trước @lat,lng (tâm khung nhìn)
        $patterns = [
            '/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll|query)=(-?\d{1,2}\.\d+)(?:,|%2C)(-?\d{1,3}\.\d+)/i',
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $mapUrl, $m) === 1) {
                $lat = (float) $m[1];
                $lng = (float) $m[2];
                if (abs($lat) <= 90.0 && abs($lng) <= 180.0) {
                    return $m[1] . ',' . $m[2];
                }
            }
        }

        return '';
    }

    /**
     * Lấy chữ cái đầu in hoa của tên gọi (từ cuối cùng trong họ tên tiếng Việt), hỗ trợ đầy đủ Unicode.
     */
    public static function extractInitial(string $fullName, string $fallback = 'A'): string
    {
        $clean = trim($fullName);
        if ($clean === '') {
            return $fallback;
        }
        $parts = preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $word = $parts !== [] ? (string) end($parts) : $clean;
        if (preg_match('/\p{L}/u', $word, $m) === 1) {
            $ch = $m[0];
        } else {
            $ch = function_exists('mb_substr') ? mb_substr($word, 0, 1, 'UTF-8') : substr($word, 0, 1);
        }
        if ($ch === '') {
            return $fallback;
        }

        return function_exists('mb_strtoupper') ? mb_strtoupper($ch, 'UTF-8') : strtoupper($ch);
    }
}
