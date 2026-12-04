<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Models\SettingModel;

/**
 * Quản lý kho nhạc nền MP3 có sẵn trong thư mục public/assets/music,
 * 12 bản nhạc không lời cổ điển (Web Audio), bài hát gợi ý và tệp người dùng tự tải lên.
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

    /**
     * Nhận diện metadata chuẩn đẹp cho các tệp MP3 nằm trong public/assets/music.
     *
     * @var array<int, array{match: string, slug: string, title: string, artist: string, popular_slug: string, order: int}>
     */
    private const KNOWN_LOCAL_PATTERNS = [
        ['match' => 'beautiful in white', 'slug' => 'beautiful-in-white', 'title' => 'Beautiful In White — Shane Filan', 'artist' => 'Shane Filan', 'popular_slug' => '', 'order' => 1],
        ['match' => 'em đồng ý', 'slug' => 'em-dong-y-i-do', 'title' => 'Em Đồng Ý (I Do) — Đức Phúc x 911', 'artist' => 'Đức Phúc x 911', 'popular_slug' => 'em-dong-y-i-do', 'order' => 2],
        ['match' => 'chăm em một đời', 'slug' => 'cham-em-mot-doi', 'title' => 'Chăm Em Một Đời — Đức Phúc', 'artist' => 'Đức Phúc', 'popular_slug' => 'cham-em-mot-doi', 'order' => 3],
        ['match' => 'hơn cả yêu', 'slug' => 'hon-ca-yeu', 'title' => 'Hơn Cả Yêu — Đức Phúc', 'artist' => 'Đức Phúc', 'popular_slug' => 'hon-ca-yeu', 'order' => 4],
        ['match' => 'cưới nhau đi', 'slug' => 'cuoi-nhau-di', 'title' => 'Cưới Nhau Đi (Yes I Do) — Bùi Anh Tuấn & Hiền Hồ', 'artist' => 'Bùi Anh Tuấn & Hiền Hồ', 'popular_slug' => 'cuoi-nhau-di', 'order' => 5],
        ['match' => 'ngày đầu tiên', 'slug' => 'ngay-dau-tien', 'title' => 'Ngày Đầu Tiên — Đức Phúc', 'artist' => 'Đức Phúc', 'popular_slug' => 'ngay-dau-tien', 'order' => 6],
        ['match' => 'dù cho tận thế', 'slug' => 'du-cho-tan-the', 'title' => 'Dù Cho Tận Thế (Vẫn Yêu Em) — Erik', 'artist' => 'Erik', 'popular_slug' => 'du-cho-tan-the', 'order' => 7],
        ['match' => 'ngày này, người con gái này', 'slug' => 'ngay-nay-nguoi-con-gai-nay', 'title' => 'Ngày Này, Người Con Gái Này — Vũ Cát Tường', 'artist' => 'Vũ Cát Tường ft. Bí Đỏ', 'popular_slug' => 'ngay-nay-nguoi-con-gai-nay', 'order' => 8],
        ['match' => 'nơi này có anh', 'slug' => 'noi-nay-co-anh', 'title' => 'Nơi Này Có Anh (Lofi Ver.) — Sơn Tùng M-TP', 'artist' => 'Sơn Tùng M-TP', 'popular_slug' => 'noi-nay-co-anh', 'order' => 9],
        ['match' => 'một nhà', 'slug' => 'mot-nha', 'title' => 'Một Nhà — Da LAB', 'artist' => 'Da LAB', 'popular_slug' => 'mot-nha', 'order' => 10],
        ['match' => 'marry you', 'slug' => 'marry-you-bruno-mars', 'title' => 'Marry You — Bruno Mars', 'artist' => 'Bruno Mars', 'popular_slug' => 'marry-you-bruno-mars', 'order' => 11],
        ['match' => 'sugar', 'slug' => 'sugar-maroon-5', 'title' => 'Sugar — Maroon 5', 'artist' => 'Maroon 5', 'popular_slug' => 'sugar-maroon-5', 'order' => 12],
        ['match' => 'everytime we touch', 'slug' => 'everytime-we-touch', 'title' => 'Everytime We Touch (Acoustic) — Cascada', 'artist' => 'Cascada', 'popular_slug' => '', 'order' => 13],
        ['match' => 'tonight i celebrate my love', 'slug' => 'tonight-i-celebrate-my-love', 'title' => 'Tonight I Celebrate My Love — Peabo Bryson & Roberta Flack', 'artist' => 'Peabo Bryson & Roberta Flack', 'popular_slug' => 'tonight-i-celebrate-my-love', 'order' => 14],
        ['match' => 'is it you', 'slug' => 'is-it-you', 'title' => 'Is It You — Stadium Breakbeat', 'artist' => 'Stadium Breakbeat', 'popular_slug' => 'is-it-you', 'order' => 15],
        ['match' => 'thuyền hoa', 'slug' => 'thuyen-hoa', 'title' => 'Thuyền Hoa — Giáng Tiên', 'artist' => 'Giáng Tiên', 'popular_slug' => 'thuyen-hoa', 'order' => 16],
        ['match' => 'đám cưới trên đường quê', 'slug' => 'dam-cuoi-tren-duong-que', 'title' => 'Đám Cưới Trên Đường Quê — Tường Nguyên ft. Như Quỳnh', 'artist' => 'Tường Nguyên ft. Như Quỳnh', 'popular_slug' => 'dam-cuoi-tren-duong-que', 'order' => 17],
    ];

    /** Ánh xạ tương thích ngược cho 4 khóa nhạc cũ */
    private const LEGACY_ALIASES = [
        'piano-canon' => 'canon-in-d',
        'musicbox-romance' => 'there-is-romance',
        'harp-garden' => 'canon-in-d-harps',
        'guitar-sunset' => 'crinoline-dreams',
    ];

    /**
     * Quét tự động toàn bộ tệp âm thanh (MP3, M4A, OGG, WAV) trong public/assets/music.
     *
     * @return array<int, array{key: string, slug: string, file: string, title: string, artist: string, credit: string, url: string, popular_slug: string, order: int}>
     */
    public static function localTracks(?string $musicDir = null): array
    {
        $dir = $musicDir ?? (dirname(__DIR__, 2) . '/public/assets/music');
        if (!is_dir($dir)) {
            return [];
        }

        $entries = @scandir($dir);
        if (!is_array($entries)) {
            return [];
        }

        $tracks = [];
        $usedSlugs = [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || str_starts_with($entry, '.')) {
                continue;
            }
            $fullPath = $dir . '/' . $entry;
            if (!is_file($fullPath)) {
                continue;
            }
            $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
            if (!in_array($ext, ['mp3', 'm4a', 'ogg', 'wav'], true)) {
                continue;
            }

            $baseName = pathinfo($entry, PATHINFO_FILENAME);
            $lower = mb_strtolower($baseName, 'UTF-8');
            $matched = null;
            foreach (self::KNOWN_LOCAL_PATTERNS as $pat) {
                if (str_contains($lower, $pat['match'])) {
                    $matched = $pat;
                    break;
                }
            }

            if ($matched !== null) {
                $slug = $matched['slug'];
                $title = $matched['title'];
                $artist = $matched['artist'];
                $popularSlug = $matched['popular_slug'];
                $order = $matched['order'];
            } else {
                $cleanTitle = trim((string) preg_replace('/\s*-\s*YouTube$/iu', '', $baseName));
                $cleanTitle = trim((string) preg_replace('/\s*[\(\[]\s*(Official[^)\]]*|Lyrics[^)\]]*|MV[^)\]]*|Audio[^)\]]*)\s*[\)\]]/iu', '', $cleanTitle));
                $cleanTitle = $cleanTitle !== '' ? $cleanTitle : $baseName;
                $slug = substr(sha1($entry), 0, 12);
                $title = $cleanTitle;
                $artist = 'Nhạc MP3 có sẵn';
                $popularSlug = '';
                $order = 100;
            }

            if (isset($usedSlugs[$slug])) {
                $slug .= '-' . substr(sha1($entry), 0, 6);
            }
            $usedSlugs[$slug] = true;

            $tracks[] = [
                'key' => 'local:' . $slug,
                'slug' => $slug,
                'file' => $entry,
                'title' => $title,
                'artist' => $artist,
                'credit' => $artist . ' · MP3 có sẵn',
                'url' => '/assets/music/' . rawurlencode($entry),
                'popular_slug' => $popularSlug,
                'order' => $order,
            ];
        }

        usort($tracks, static function (array $a, array $b): int {
            if ($a['order'] !== $b['order']) {
                return $a['order'] <=> $b['order'];
            }
            return strcmp($a['title'], $b['title']);
        });

        return $tracks;
    }

    /**
     * Tìm một bản nhạc cụ thể trong thư mục public/assets/music theo khóa `local:...`.
     *
     * @return array{key: string, slug: string, file: string, title: string, artist: string, credit: string, url: string, popular_slug: string, order: int}|null
     */
    public static function findLocalTrack(string $key, ?string $musicDir = null): ?array
    {
        foreach (self::localTracks($musicDir) as $track) {
            if ($track['key'] === $key) {
                return $track;
            }
        }

        return null;
    }

    /**
     * Khóa nhạc mặc định: ưu tiên bài đầu tiên trong thư mục public/assets/music.
     */
    public static function defaultKey(?string $musicDir = null): string
    {
        $locals = self::localTracks($musicDir);
        if ($locals !== []) {
            return $locals[0]['key'];
        }

        return 'canon-in-d';
    }

    public static function normalizeKey(string $key): string
    {
        $clean = trim($key);
        if ($clean === 'off') {
            return 'off';
        }
        if (str_starts_with($clean, 'local:')) {
            return self::findLocalTrack($clean) !== null ? $clean : self::defaultKey();
        }
        if (str_starts_with($clean, 'upload:')) {
            return $clean;
        }
        if (isset(self::LEGACY_ALIASES[$clean])) {
            return self::LEGACY_ALIASES[$clean];
        }
        if (isset(self::BUILTIN_TRACKS[$clean])) {
            return $clean;
        }

        return self::defaultKey();
    }

    /** @return array<string, string> */
    public static function presetLabels(): array
    {
        $out = [];
        foreach (self::localTracks() as $track) {
            $out[$track['key']] = $track['title'];
        }
        foreach (self::BUILTIN_TRACKS as $key => $meta) {
            $out[$key] = $meta['title'];
        }
        $out['off'] = 'Tắt nhạc nền mặc định';

        return $out;
    }

    /**
     * Danh sách bài hát cưới gợi ý tải thêm (tự động loại trừ các bài đã có sẵn MP3 trong public/assets/music).
     *
     * @return array<int, array{slug: string, title: string, artist: string, youtube_url: string}>
     */
    public static function popularTracks(?string $musicDir = null): array
    {
        $covered = [];
        foreach (self::localTracks($musicDir) as $local) {
            if ($local['popular_slug'] !== '') {
                $covered[$local['popular_slug']] = true;
            }
        }

        $list = [];
        foreach (self::POPULAR_TRACKS as $item) {
            if (isset($covered[$item['slug']])) {
                continue;
            }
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
     * Xác định thông tin bản nhạc đang kích hoạt (tệp tải lên, nhạc MP3 trong public/assets/music, hoặc bản cổ điển).
     *
     * @param array<int, array{id: string, file: string, title: string, popular_slug: string, url: string}> $uploadedTracks
     * @return array{mode: string, key: string, title: string, url: string, upload_id: string}
     */
    public static function resolveActive(string $presetKey, string $activeMusicFile, string $activeMusicTitle, array $uploadedTracks): array
    {
        // 1. Tệp người dùng tự tải lên theo khóa upload:...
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

        // 2. Bài hát MP3 có sẵn trong thư mục public/assets/music
        if (str_starts_with($presetKey, 'local:')) {
            $local = self::findLocalTrack($presetKey);
            if ($local !== null) {
                return [
                    'mode' => 'local',
                    'key' => $local['key'],
                    'title' => $local['title'],
                    'url' => $local['url'],
                    'upload_id' => '',
                ];
            }
        }

        // 3. Tương thích ngược với tệp tải lên cũ lưu trong music_file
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

        // 4. Khi chưa chọn rõ bài nào hoặc đang giữ mặc định cũ (piano-canon / canon-in-d rỗng), ưu tiên phát nhạc MP3 thật trong public/assets/music
        $trimmed = trim($presetKey);
        if ($trimmed === '' || $trimmed === 'piano-canon') {
            $locals = self::localTracks();
            if ($locals !== []) {
                $first = $locals[0];
                return [
                    'mode' => 'local',
                    'key' => $first['key'],
                    'title' => $first['title'],
                    'url' => $first['url'],
                    'upload_id' => '',
                ];
            }
        }

        $norm = self::normalizeKey($presetKey);
        if (str_starts_with($norm, 'local:')) {
            $local = self::findLocalTrack($norm);
            if ($local !== null) {
                return [
                    'mode' => 'local',
                    'key' => $local['key'],
                    'title' => $local['title'],
                    'url' => $local['url'],
                    'upload_id' => '',
                ];
            }
        }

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
