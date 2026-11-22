<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Models\SettingModel;

/**
 * Danh mục 12 bản nhạc nền bản quyền tự do có sẵn, 17 bài hát cưới phổ biến gợi ý tải MP3 và quản lý tệp nhạc người dùng tải lên.
 */
final class MusicCatalogService
{
    /** @var array<string, array{title: string, credit: string, badge: string}> */
    public const BUILTIN_TRACKS = [
        'canon-in-d' => [
            'title' => 'Canon in D — Pachelbel',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 3.0',
            'badge' => 'Có sẵn',
        ],
        'bridal-chorus' => [
            'title' => 'Bridal Chorus (Here Comes the Bride) — Wagner',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 3.0',
            'badge' => 'Có sẵn',
        ],
        'wedding-march' => [
            'title' => 'Wedding March — Mendelssohn',
            'credit' => 'Có sẵn',
            'badge' => 'Có sẵn',
        ],
        'air-on-g-string' => [
            'title' => 'Air on the G String — Bach',
            'credit' => 'Có sẵn',
            'badge' => 'Có sẵn',
        ],
        'ave-maria' => [
            'title' => 'Ave Maria — Schubert / Gounod',
            'credit' => 'Có sẵn',
            'badge' => 'Có sẵn',
        ],
        'reawakening' => [
            'title' => 'Reawakening — piano & cello',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'there-is-romance' => [
            'title' => 'There is Romance — piano',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'gymnopedie-no-1' => [
            'title' => 'Gymnopédie No. 1 — Satie',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'prelude-in-c' => [
            'title' => 'Prelude in C — Bach',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'canon-in-d-harps' => [
            'title' => 'Canon in D (hai đàn hạc) — Pachelbel',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'crinoline-dreams' => [
            'title' => 'Crinoline Dreams — piano & dây',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
        'procession-of-the-king' => [
            'title' => 'Procession of the King — dàn dây',
            'credit' => 'Kevin MacLeod (incompetech.com) · CC BY 4.0',
            'badge' => 'Có sẵn',
        ],
    ];

    /** @var array<int, array{slug: string, title: string, artist: string, query: string}> */
    public const POPULAR_TRACKS = [
        ['slug' => 'cham-em-mot-doi', 'title' => 'Chăm Em Một Đời', 'artist' => 'Đức Phúc', 'query' => 'Chăm Em Một Đời Đức Phúc'],
        ['slug' => 'du-cho-tan-the', 'title' => 'Dù Cho Tận Thế', 'artist' => 'Erik', 'query' => 'Dù Cho Tận Thế Erik'],
        ['slug' => 'em-dong-y-i-do', 'title' => 'Em Đồng Ý (I Do)', 'artist' => 'Đức Phúc x 911', 'query' => 'Em Đồng Ý (I Do) Đức Phúc x 911'],
        ['slug' => 'i-do-911', 'title' => 'I Do', 'artist' => '911', 'query' => 'I Do 911'],
        ['slug' => 'is-it-you', 'title' => 'Is It You (I Have Loved)', 'artist' => 'Dana Winner', 'query' => 'Is It You (I Have Loved) Dana Winner'],
        ['slug' => 'ngay-nay-nguoi-con-gai-nay', 'title' => 'Ngày Này, Người Con Gái Này', 'artist' => 'Vũ Cát Tường', 'query' => 'Ngày Này, Người Con Gái Này Vũ Cát Tường'],
        ['slug' => 'tonight-i-celebrate-my-love', 'title' => 'Tonight I Celebrate My Love', 'artist' => 'Peabo Bryson & Roberta Flack', 'query' => 'Tonight I Celebrate My Love Peabo Bryson & Roberta Flack'],
        ['slug' => 'when-you-tell-me-that-you-love-me', 'title' => 'When You Tell Me That You Love Me', 'artist' => 'Westlife ft. Diana Ross', 'query' => 'When You Tell Me That You Love Me Westlife ft. Diana Ross'],
        ['slug' => 'hon-ca-yeu', 'title' => 'Hơn Cả Yêu', 'artist' => 'Đức Phúc', 'query' => 'Hơn Cả Yêu Đức Phúc'],
        ['slug' => 'cuoi-nhau-di', 'title' => 'Cưới Nhau Đi (Yes I Do)', 'artist' => 'Bùi Anh Tuấn & Hiền Hồ', 'query' => 'Cưới Nhau Đi (Yes I Do) Bùi Anh Tuấn & Hiền Hồ'],
        ['slug' => 'ngay-dau-tien', 'title' => 'Ngày Đầu Tiên', 'artist' => 'Đức Phúc', 'query' => 'Ngày Đầu Tiên Đức Phúc'],
        ['slug' => 'noi-nay-co-anh', 'title' => 'Nơi Này Có Anh', 'artist' => 'Sơn Tùng M-TP', 'query' => 'Nơi Này Có Anh Sơn Tùng M-TP'],
        ['slug' => 'mot-nha', 'title' => 'Một Nhà', 'artist' => 'Da LAB', 'query' => 'Một Nhà Da LAB'],
        ['slug' => 'sugar-maroon-5', 'title' => 'Sugar', 'artist' => 'Maroon 5', 'query' => 'Sugar Maroon 5'],
        ['slug' => 'marry-you-bruno-mars', 'title' => 'Marry You', 'artist' => 'Bruno Mars', 'query' => 'Marry You Bruno Mars'],
        ['slug' => 'thuyen-hoa', 'title' => 'Thuyền Hoa', 'artist' => 'Quang Linh', 'query' => 'Thuyền Hoa Quang Linh'],
        ['slug' => 'dam-cuoi-tren-duong-que', 'title' => 'Đám Cưới Trên Đường Quê', 'artist' => 'Hoàng Thi Thơ', 'query' => 'Đám Cưới Trên Đường Quê Hoàng Thi Thơ'],
    ];

    /** Ánh xạ tương thích ngược cho 4 khóa nhạc cũ */
    private const LEGACY_ALIASES = [
        'piano-canon' => 'canon-in-d',
        'musicbox-romance' => 'there-is-romance',
        'harp-garden' => 'canon-in-d-harps',
        'guitar-sunset' => 'crinoline-dreams',
    ];

    public static function normalizeKey(string $key): string
    {
        $clean = trim($key);
        if ($clean === 'off') {
            return 'off';
        }
        if (isset(self::LEGACY_ALIASES[$clean])) {
            return self::LEGACY_ALIASES[$clean];
        }
        if (isset(self::BUILTIN_TRACKS[$clean])) {
            return $clean;
        }
        if (str_starts_with($clean, 'upload:')) {
            return $clean;
        }

        return 'canon-in-d';
    }

    /** @return array<string, string> */
    public static function presetLabels(): array
    {
        $out = [];
        foreach (self::BUILTIN_TRACKS as $key => $meta) {
            $out[$key] = $meta['title'];
        }
        $out['off'] = 'Tắt nhạc nền mặc định';

        return $out;
    }

    /** @return array<int, array{slug: string, title: string, artist: string, youtube_url: string}> */
    public static function popularTracks(): array
    {
        $list = [];
        foreach (self::POPULAR_TRACKS as $item) {
            $list[] = [
                'slug' => $item['slug'],
                'title' => $item['title'],
                'artist' => $item['artist'],
                'youtube_url' => 'https://www.youtube.com/results?search_query=' . rawurlencode($item['query']),
            ];
        }

        return $list;
    }

    /** @return array<int, array{id: string, file: string, title: string, popular_slug: string, url: string}> */
    public static function uploadedTracks(SettingModel $settings): array
    {
        $raw = $settings->get('music_uploads_json');
        $decoded = $raw !== '' ? json_decode($raw, true) : null;
        $tracks = [];

        if (is_array($decoded)) {
            foreach ($decoded as $item) {
                if (!is_array($item) || empty($item['file'])) {
                    continue;
                }
                $file = basename((string) $item['file']);
                if (!preg_match('/^[0-9a-f]{32}\.(mp3|m4a|ogg)$/', $file)) {
                    continue;
                }
                $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($item['id'] ?? '')) ?: substr($file, 0, 12);
                $tracks[] = [
                    'id' => $id,
                    'file' => $file,
                    'title' => (string) ($item['title'] ?? 'Bài hát đã tải lên'),
                    'popular_slug' => (string) ($item['popular_slug'] ?? ''),
                    'url' => '/media/audio/' . rawurlencode($file),
                ];
            }
        }

        // Tương thích ngược nếu trước đây đã tải 1 tệp nhạc lẻ trong music_file
        $legacyFile = basename($settings->get('music_file'));
        if ($legacyFile !== '' && preg_match('/^[0-9a-f]{32}\.(mp3|m4a|ogg)$/', $legacyFile)) {
            $exists = false;
            foreach ($tracks as $t) {
                if ($t['file'] === $legacyFile) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $tracks[] = [
                    'id' => substr($legacyFile, 0, 12),
                    'file' => $legacyFile,
                    'title' => $settings->get('music_title') ?: 'Bài hát đã tải lên',
                    'popular_slug' => '',
                    'url' => '/media/audio/' . rawurlencode($legacyFile),
                ];
            }
        }

        return $tracks;
    }

    /**
     * @param array<int, array{id: string, file: string, title: string, popular_slug: string, url?: string}> $tracks
     */
    public static function saveUploadedTracks(SettingModel $settings, array $tracks): void
    {
        $clean = [];
        foreach ($tracks as $t) {
            $clean[] = [
                'id' => (string) $t['id'],
                'file' => basename((string) $t['file']),
                'title' => (string) $t['title'],
                'popular_slug' => (string) ($t['popular_slug'] ?? ''),
            ];
        }
        $settings->set('music_uploads_json', json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]');
    }

    /**
     * Xác định thông tin bản nhạc đang kích hoạt (tệp tải lên hoặc bản có sẵn).
     *
     * @param array<int, array{id: string, file: string, title: string, popular_slug: string, url: string}> $uploadedTracks
     * @return array{mode: string, key: string, title: string, url: string, upload_id: string}
     */
    public static function resolveActive(string $presetKey, string $activeMusicFile, string $activeMusicTitle, array $uploadedTracks): array
    {
        if (str_starts_with($presetKey, 'upload:')) {
            $targetId = substr($presetKey, 7);
            foreach ($uploadedTracks as $up) {
                if ($up['id'] === $targetId) {
                    return [
                        'mode' => 'upload',
                        'key' => 'upload:' . $up['id'],
                        'title' => $up['title'],
                        'url' => $up['url'],
                        'upload_id' => $up['id'],
                    ];
                }
            }
        }

        $cleanFile = basename($activeMusicFile);
        if ($cleanFile !== '') {
            foreach ($uploadedTracks as $up) {
                if ($up['file'] === $cleanFile) {
                    return [
                        'mode' => 'upload',
                        'key' => 'upload:' . $up['id'],
                        'title' => $up['title'],
                        'url' => $up['url'],
                        'upload_id' => $up['id'],
                    ];
                }
            }
            return [
                'mode' => 'upload',
                'key' => 'upload:' . substr($cleanFile, 0, 12),
                'title' => $activeMusicTitle !== '' ? $activeMusicTitle : 'Bài hát đã tải lên',
                'url' => '/media/audio/' . rawurlencode($cleanFile),
                'upload_id' => substr($cleanFile, 0, 12),
            ];
        }

        $norm = self::normalizeKey($presetKey);
        if ($norm === 'off') {
            return [
                'mode' => 'off',
                'key' => 'off',
                'title' => 'Tắt nhạc nền mặc định',
                'url' => '',
                'upload_id' => '',
            ];
        }
        $meta = self::BUILTIN_TRACKS[$norm] ?? self::BUILTIN_TRACKS['canon-in-d'];

        return [
            'mode' => 'builtin',
            'key' => $norm,
            'title' => $meta['title'],
            'url' => '',
            'upload_id' => '',
        ];
    }
}
