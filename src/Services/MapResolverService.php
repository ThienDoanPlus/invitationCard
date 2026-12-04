<?php

declare(strict_types=1);

namespace InvitationCard\Services;

/**
 * Phân tích liên kết Google Maps (link đầy đủ, link rút gọn maps.app.goo.gl, tọa độ)
 * để tự động trích xuất địa chỉ, tên địa điểm, tọa độ và URL bản đồ nhúng.
 */
final class MapResolverService
{
    private const ALLOWED_HOSTS = [
        'maps.app.goo.gl',
        'goo.gl',
        'maps.google.com',
        'maps.google.com.vn',
        'www.google.com',
        'google.com',
        'www.google.com.vn',
        'google.com.vn',
    ];

    /**
     * Phân tích một liên kết Google Maps thành địa chỉ, tọa độ và đường dẫn nhúng iframe.
     *
     * @return array{ok: bool, map_url: string, resolved_url: string, address: string, venue: string, coords: string, embed_query: string, embed_url: string, error?: string}
     */
    public static function resolve(string $rawInput): array
    {
        $raw = trim($rawInput);
        if ($raw === '') {
            return [
                'ok' => false,
                'map_url' => '',
                'resolved_url' => '',
                'address' => '',
                'venue' => '',
                'coords' => '',
                'embed_query' => '',
                'embed_url' => '',
                'error' => 'Vui lòng dán liên kết Google Maps hợp lệ.',
            ];
        }

        // Hỗ trợ người dùng dán nguyên thẻ <iframe> nhúng từ Google Maps
        if (stripos($raw, '<iframe') !== false && preg_match('/src=["\']([^"\']+)["\']/i', $raw, $m) === 1) {
            $raw = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
        }

        // Nếu người dùng dán chuỗi có chứa URL Google Maps lẫn văn bản mô tả (ví dụ copy từ Zalo/Messenger)
        if (preg_match('#https?://[^\s<>"\']+#i', $raw, $urlMatch) === 1) {
            $raw = rtrim($urlMatch[0], '.,;)');
        }

        $cleanUrl = SanitizerService::cleanUrl($raw);
        if ($cleanUrl === '') {
            return [
                'ok' => false,
                'map_url' => '',
                'resolved_url' => '',
                'address' => '',
                'venue' => '',
                'coords' => '',
                'embed_query' => '',
                'embed_url' => '',
                'error' => 'Liên kết bản đồ không đúng định dạng URL.',
            ];
        }

        $resolvedUrl = $cleanUrl;
        $ogTitle = '';
        $ogDesc = '';

        $host = strtolower((string) (parse_url($cleanUrl, PHP_URL_HOST) ?? ''));
        if (self::isShortGoogleHost($host)) {
            $expanded = self::expandGoogleShortUrl($cleanUrl);
            if ($expanded['url'] !== '') {
                $resolvedUrl = $expanded['url'];
            }
            $ogTitle = $expanded['og_title'];
            $ogDesc = $expanded['og_desc'];
        } elseif (self::isAllowedGoogleHost($host)) {
            // Link đầy đủ có sẵn tọa độ/địa chỉ trong URL; chỉ cần phân tích trực tiếp
            $resolvedUrl = $cleanUrl;
        }

        $coords = SanitizerService::extractMapCoords($resolvedUrl);
        if ($coords === '' && $resolvedUrl !== $cleanUrl) {
            $coords = SanitizerService::extractMapCoords($cleanUrl);
        }

        $parsed = self::extractTextFromUrl($resolvedUrl);
        $venue = $parsed['venue'];
        $address = $parsed['address'];

        // Bổ sung thông tin từ thẻ og:title / og:description của Google Maps nếu URL chưa có địa chỉ chi tiết
        if ($ogTitle !== '' || $ogDesc !== '') {
            $fromMeta = self::parseOgMeta($ogTitle, $ogDesc);
            if ($address === '' && $fromMeta['address'] !== '') {
                $address = $fromMeta['address'];
            }
            if ($venue === '' && $fromMeta['venue'] !== '') {
                $venue = $fromMeta['venue'];
            }
        }

        // Nếu chỉ có tọa độ (hoặc chuỗi quá ngắn chưa đủ phường/quận/tỉnh), thử dịch ngược tọa độ sang địa chỉ tiếng Việt
        if ($coords !== '' && ($address === '' || !str_contains($address, ','))) {
            $geo = self::reverseGeocode($coords);
            if ($geo !== '') {
                if ($venue === '' && $address !== '' && !self::looksLikeCoords($address)) {
                    $venue = $address;
                }
                $address = $geo;
            }
        }

        // Trường hợp người dùng dán link rút gọn nhưng không lấy được địa chỉ chi tiết
        if ($address === '' && $venue !== '') {
            $address = $venue;
        }

        $address = SanitizerService::cleanText($address, 220);
        $venue = SanitizerService::cleanText($venue, 120);

        $embedQuery = $coords !== '' ? $coords : ($address !== '' ? $address : $venue);
        $embedUrl = $embedQuery !== ''
            ? 'https://maps.google.com/maps?q=' . rawurlencode($embedQuery) . '&z=16&output=embed'
            : '';

        return [
            'ok' => true,
            'map_url' => $cleanUrl,
            'resolved_url' => $resolvedUrl,
            'address' => $address,
            'venue' => $venue,
            'coords' => $coords,
            'embed_query' => $embedQuery,
            'embed_url' => $embedUrl,
        ];
    }

    private static function isAllowedGoogleHost(string $host): bool
    {
        if (in_array($host, self::ALLOWED_HOSTS, true)) {
            return true;
        }
        return (bool) preg_match('/^(?:www\.|maps\.)?google\.[a-z.]{2,6}$/i', $host);
    }

    private static function isShortGoogleHost(string $host): bool
    {
        return $host === 'maps.app.goo.gl' || $host === 'goo.gl' || $host === 'g.co';
    }

    /**
     * Theo dõi chuyển hướng an toàn (chỉ cho phép tên miền Google) để mở rộng link rút gọn Google Maps.
     *
     * @return array{url: string, og_title: string, og_desc: string}
     */
    private static function expandGoogleShortUrl(string $url): array
    {
        $current = $url;
        $ogTitle = '';
        $ogDesc = '';

        for ($hop = 0; $hop < 6; $hop++) {
            $host = strtolower((string) (parse_url($current, PHP_URL_HOST) ?? ''));
            if (!self::isAllowedGoogleHost($host) && !self::isShortGoogleHost($host)) {
                break;
            }

            $resp = self::httpFetch($current, false);
            if ($resp['location'] !== '') {
                $next = $resp['location'];
                if (str_starts_with($next, '/')) {
                    $scheme = (string) (parse_url($current, PHP_URL_SCHEME) ?: 'https');
                    $next = $scheme . '://' . $host . $next;
                }
                $nextHost = strtolower((string) (parse_url($next, PHP_URL_HOST) ?? ''));
                if (!self::isAllowedGoogleHost($nextHost) && !self::isShortGoogleHost($nextHost)) {
                    break;
                }
                $current = $next;
                // Khi đã tới link đầy đủ có /maps/place/ hoặc tọa độ, đọc thêm meta nếu chưa có địa chỉ
                if (str_contains($current, '/maps/place/') || SanitizerService::extractMapCoords($current) !== '') {
                    break;
                }
                continue;
            }

            if ($resp['body'] !== '') {
                if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']/i', $resp['body'], $m) === 1
                    || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:title["\']/i', $resp['body'], $m) === 1) {
                    $ogTitle = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
                }
                if (preg_match('/<meta[^>]+property=["\']og:description["\'][^>]+content=["\']([^"\']+)["\']/i', $resp['body'], $m) === 1
                    || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:description["\']/i', $resp['body'], $m) === 1) {
                    $ogDesc = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
                }
                if (preg_match('#https://www\.google\.com/maps/[^\s"\'<>]+#i', $resp['body'], $m) === 1) {
                    $current = html_entity_decode($m[0], ENT_QUOTES, 'UTF-8');
                }
            }
            break;
        }

        return [
            'url' => $current,
            'og_title' => trim($ogTitle),
            'og_desc' => trim($ogDesc),
        ];
    }

    /**
     * Trích xuất tên địa điểm và địa chỉ từ cấu trúc URL Google Maps.
     *
     * @return array{venue: string, address: string}
     */
    private static function extractTextFromUrl(string $url): array
    {
        $venue = '';
        $address = '';

        $path = (string) (parse_url($url, PHP_URL_PATH) ?? '');
        $queryStr = (string) (parse_url($url, PHP_URL_QUERY) ?? '');
        parse_str($queryStr, $qParams);

        // 1. Dạng /maps/place/<Tên+và+địa+chỉ>/@lat,lng...
        if (preg_match('#/maps/(?:place|search)/([^/]+)#i', $path, $m) === 1) {
            $decoded = self::decodeMapSegment($m[1]);
            if ($decoded !== '' && !self::looksLikeCoords($decoded)) {
                $parts = array_values(array_filter(array_map('trim', explode(',', $decoded)), static fn (string $s): bool => $s !== ''));
                if (count($parts) >= 3) {
                    $venue = $parts[0];
                    $address = implode(', ', $parts);
                } else {
                    $address = $decoded;
                }
            }
        }

        // 2. Dạng ?q=... hoặc ?query=... hoặc ?destination=...
        foreach (['q', 'query', 'destination', 'daddr'] as $param) {
            if (!empty($qParams[$param]) && is_string($qParams[$param])) {
                $candidate = self::decodeMapSegment($qParams[$param]);
                if ($candidate !== '' && !self::looksLikeCoords($candidate)) {
                    if ($address === '' || mb_strlen($candidate, 'UTF-8') > mb_strlen($address, 'UTF-8')) {
                        $address = $candidate;
                    }
                }
            }
        }

        // 3. Dạng iframe embed ?pb=... chứa !2s<Tên/Địa chỉ>
        if ($address === '' && !empty($qParams['pb']) && is_string($qParams['pb'])) {
            if (preg_match('/!2s([^!]+)/', $qParams['pb'], $pbMatch) === 1) {
                $candidate = self::decodeMapSegment($pbMatch[1]);
                if ($candidate !== '' && !self::looksLikeCoords($candidate) && !preg_match('/^0x[0-9a-f]+:0x[0-9a-f]+$/i', $candidate)) {
                    $address = $candidate;
                }
            }
        }

        return ['venue' => $venue, 'address' => $address];
    }

    /**
     * Tách tên địa điểm và địa chỉ từ thẻ og:title / og:description của Google Maps.
     *
     * @return array{venue: string, address: string}
     */
    private static function parseOgMeta(string $ogTitle, string $ogDesc): array
    {
        $cleanTitle = trim(preg_replace('/\s*[-–|]\s*Google Maps\s*$/iu', '', $ogTitle) ?? $ogTitle);
        $venue = '';
        $address = '';

        if ($cleanTitle !== '' && !preg_match('/^Google Maps$/i', $cleanTitle)) {
            $pieces = preg_split('/\s*[·•]\s*/u', $cleanTitle) ?: [];
            $pieces = array_values(array_filter(array_map('trim', $pieces), static fn (string $s): bool => $s !== ''));
            if (count($pieces) >= 2) {
                $venue = $pieces[0];
                $address = implode(', ', array_slice($pieces, 1));
            } elseif ($pieces !== []) {
                if (str_contains($pieces[0], ',')) {
                    $address = $pieces[0];
                } else {
                    $venue = $pieces[0];
                }
            }
        }

        if ($address === '' && $ogDesc !== '' && !preg_match('/^Find local businesses/i', $ogDesc)) {
            $descPieces = preg_split('/\s*[·•]\s*/u', $ogDesc) ?: [];
            $descPieces = array_values(array_filter(array_map('trim', $descPieces), static fn (string $s): bool => $s !== ''));
            foreach ($descPieces as $dp) {
                if (str_contains($dp, ',') && !preg_match('/^\d+[.,]\d+\s*★/u', $dp)) {
                    $address = $dp;
                    break;
                }
            }
        }

        return ['venue' => $venue, 'address' => $address];
    }

    /**
     * Dịch ngược tọa độ sang địa chỉ tiếng Việt qua OpenStreetMap Nominatim (timeout ngắn, có fallback an toàn).
     */
    private static function reverseGeocode(string $coords): string
    {
        $parts = explode(',', $coords);
        if (count($parts) !== 2) {
            return '';
        }
        $lat = trim($parts[0]);
        $lng = trim($parts[1]);
        if (!is_numeric($lat) || !is_numeric($lng)) {
            return '';
        }

        $url = sprintf(
            'https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=%s&lon=%s&accept-language=vi&addressdetails=1',
            rawurlencode($lat),
            rawurlencode($lng)
        );
        $resp = self::httpFetch($url, true, 4);
        if ($resp['body'] === '') {
            return '';
        }

        $data = json_decode($resp['body'], true);
        if (!is_array($data)) {
            return '';
        }

        $addr = is_array($data['address'] ?? null) ? $data['address'] : [];
        if ($addr !== []) {
            $street = trim(implode(' ', array_filter([
                (string) ($addr['house_number'] ?? ''),
                (string) ($addr['road'] ?? ''),
            ])));
            $ordered = array_filter([
                (string) ($addr['amenity'] ?? $addr['building'] ?? $addr['tourism'] ?? ''),
                $street,
                (string) ($addr['suburb'] ?? $addr['quarter'] ?? $addr['village'] ?? $addr['hamlet'] ?? ''),
                (string) ($addr['city_district'] ?? $addr['district'] ?? $addr['town'] ?? $addr['county'] ?? ''),
                (string) ($addr['city'] ?? $addr['state'] ?? $addr['province'] ?? ''),
            ], static fn (string $v): bool => trim($v) !== '');

            $unique = [];
            foreach ($ordered as $item) {
                $norm = mb_strtolower(trim($item), 'UTF-8');
                if (!isset($unique[$norm])) {
                    $unique[$norm] = trim($item);
                }
            }
            if ($unique !== []) {
                return implode(', ', array_values($unique));
            }
        }

        $display = trim((string) ($data['display_name'] ?? ''));
        if ($display !== '') {
            // Bỏ mã bưu chính và chữ Việt Nam ở cuối cho gọn đẹp trên thiệp
            $display = preg_replace('/,\s*\d{5,6}\s*,/u', ',', $display) ?? $display;
            $display = preg_replace('/,\s*(?:Việt Nam|Vietnam)\s*$/iu', '', $display) ?? $display;
            return trim($display, " ,\t\n\r");
        }

        return '';
    }

    private static function decodeMapSegment(string $segment): string
    {
        $decoded = urldecode(str_replace('+', ' ', $segment));
        $decoded = preg_replace('/\s+/u', ' ', trim($decoded)) ?? trim($decoded);
        return $decoded;
    }

    private static function looksLikeCoords(string $text): bool
    {
        return preg_match('/^-?\d{1,2}\.\d+\s*,\s*-?\d{1,3}\.\d+$/', trim($text)) === 1
            || preg_match('/^\d{1,2}°\d{1,2}\'\d{1,2}(?:\.\d+)?"[NS]\s+\d{1,3}°\d{1,2}\'\d{1,2}(?:\.\d+)?"[EW]$/u', trim($text)) === 1;
    }

    /**
     * Thực hiện yêu cầu HTTP nhẹ (ưu tiên cURL, dự phòng stream context).
     *
     * @return array{status: int, location: string, body: string}
     */
    private static function httpFetch(string $url, bool $followRedirects, int $timeout = 5): array
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch === false) {
                return ['status' => 0, 'location' => '', 'body' => ''];
            }
            $location = '';
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => $followRedirects,
                CURLOPT_MAXREDIRS => $followRedirects ? 3 : 0,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => min(3, $timeout),
                CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; invitationCard/1.0; +https://invitationcard.local)',
                CURLOPT_HTTPHEADER => ['Accept-Language: vi-VN,vi;q=0.9,en;q=0.7'],
                CURLOPT_HEADERFUNCTION => static function ($ch, string $headerLine) use (&$location): int {
                    if (stripos($headerLine, 'Location:') === 0) {
                        $location = trim(substr($headerLine, 9));
                    }
                    return strlen($headerLine);
                },
            ]);
            $body = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);

            return [
                'status' => $status,
                'location' => $location,
                'body' => is_string($body) ? $body : '',
            ];
        }

        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => $timeout,
                'follow_location' => $followRedirects ? 1 : 0,
                'ignore_errors' => true,
                'header' => "User-Agent: Mozilla/5.0 (compatible; invitationCard/1.0)\r\nAccept-Language: vi-VN,vi;q=0.9\r\n",
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        $location = '';
        $status = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $line) {
                if (preg_match('#^HTTP/\S+\s+(\d+)#', $line, $m) === 1) {
                    $status = (int) $m[1];
                } elseif (stripos($line, 'Location:') === 0) {
                    $location = trim(substr($line, 9));
                }
            }
        }

        return [
            'status' => $status,
            'location' => $location,
            'body' => is_string($body) ? $body : '',
        ];
    }
}
