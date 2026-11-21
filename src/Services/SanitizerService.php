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
        $patterns = [
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll|query)=(-?\d{1,2}\.\d+)(?:,|%2C)(-?\d{1,3}\.\d+)/i',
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
}
