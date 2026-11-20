<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Chuyển đổi văn bản tiếng Việt sang định dạng không dấu và đường dẫn (slug) chuẩn.
 */
final class SlugService
{
    private const MAP = [
        'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a',
        'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a',
        'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
        'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e',
        'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
        'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o',
        'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o',
        'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u',
        'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
        'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
        'đ' => 'd',
    ];

    public static function toAsciiWords(string $input): string
    {
        $lower = mb_strtolower(trim($input), 'UTF-8');
        $ascii = strtr($lower, self::MAP);
        $clean = preg_replace('/[^a-z0-9 ]+/', ' ', $ascii) ?? '';

        return trim(preg_replace('/\s+/', ' ', $clean) ?? '');
    }

    public static function slugify(string $input, int $maxLength = 48, string $fallback = 'khach-moi'): string
    {
        $words = self::toAsciiWords($input);
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $words) ?? '', '-');
        if (strlen($slug) > $maxLength) {
            $slug = rtrim(substr($slug, 0, $maxLength), '-');
        }

        return $slug !== '' ? $slug : $fallback;
    }
}
