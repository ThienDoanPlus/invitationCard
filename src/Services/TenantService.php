<?php

declare(strict_types=1);

namespace InvitationCard\Services;

use InvitationCard\Core\App;
use InvitationCard\Core\Database;
use InvitationCard\Models\SettingModel;

/**
 * Quản lý không gian cưới tách biệt (Multi-Tenant SQLite Database-per-Tenant) cho từng cặp đôi.
 */
final class TenantService
{
    /** @var array<int, string> */
    private const RESERVED_SLUGS = [
        'admin', 'api', 'assets', 'auth', 'album', 'albums', 'app', 'blog',
        'cam-nang', 'calendar', 'cdn', 'dang-ky', 'dang-nhap', 'demo', 'docs',
        'ftp', 'gui-anh', 'health', 'help', 'home', 'invite', 'login', 'logout',
        'loi-chuc', 'mail', 'media', 'moi', 'public', 'register', 'root',
        'settings', 'slideshow', 'static', 'support', 'system', 'thiep-cuoi',
        'trinh-chieu', 'unlock', 'upload-photo', 'uploads', 'user', 'users',
        'w', 'wedding', 'weddings', 'www', 'xac-nhan',
    ];

    public static function slugify(string $raw): string
    {
        $slug = SlugService::slugify($raw, 48, '');
        $slug = preg_replace('/[^a-z0-9-]+/', '', strtolower($slug)) ?? '';
        $slug = trim((string) preg_replace('/-+/', '-', $slug), '-');

        return substr($slug, 0, 48);
    }

    /**
     * Kiểm tra định dạng slug cặp đôi; trả về thông báo lỗi hoặc null nếu hợp lệ.
     */
    public static function validateSlug(string $slug): ?string
    {
        if ($slug === '' || strlen($slug) < 3 || strlen($slug) > 48) {
            return 'Đường dẫn thiệp riêng cần dài từ 3 đến 48 ký tự (chỉ gồm chữ thường không dấu, số và dấu gạch ngang).';
        }
        if (preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) !== 1) {
            return 'Đường dẫn thiệp riêng chỉ được dùng chữ thường không dấu (a-z), chữ số (0-9) và dấu gạch ngang (-) ở giữa.';
        }
        if (in_array($slug, self::RESERVED_SLUGS, true)) {
            return 'Đường dẫn "' . $slug . '" thuộc hệ thống, vui lòng chọn tên đường dẫn khác.';
        }

        return null;
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(Database $masterDb, string $slug): ?array
    {
        $clean = strtolower(trim($slug));
        if ($clean === '') {
            return null;
        }

        return $masterDb->fetchOne('SELECT * FROM weddings WHERE slug = ? LIMIT 1', [$clean]);
    }

    /** @return array<string, mixed>|null */
    public static function findByUserId(Database $masterDb, int $userId): ?array
    {
        if ($userId <= 0) {
            return null;
        }

        return $masterDb->fetchOne('SELECT * FROM weddings WHERE user_id = ? LIMIT 1', [$userId]);
    }

    public static function tenantDbPath(string $basePath, string $slug): string
    {
        return rtrim($basePath, '/\\') . '/storage/tenants/' . $slug . '.db';
    }

    public static function generateUniqueSlug(Database $masterDb, string $seed): string
    {
        $base = self::slugify($seed);
        if (strlen($base) < 3 || in_array($base, self::RESERVED_SLUGS, true)) {
            $base = 'thiep-' . ($base !== '' ? $base : bin2hex(random_bytes(3)));
        }
        $base = substr($base, 0, 40);

        $candidate = $base;
        $counter = 2;
        while (self::findBySlug($masterDb, $candidate) !== null || in_array($candidate, self::RESERVED_SLUGS, true)) {
            $candidate = $base . '-' . $counter;
            $counter++;
        }

        return $candidate;
    }

    /**
     * Tách tên cặp đôi từ chuỗi hiển thị (ví dụ: "Minh Hoàng & Thu Hà") thành [chú rể, cô dâu].
     *
     * @return array{0: string, 1: string}
     */
    public static function splitCoupleNames(string $displayName): array
    {
        $clean = SanitizerService::cleanText($displayName, 80);
        if ($clean === '') {
            return ['Chú rể', 'Cô dâu'];
        }

        $parts = preg_split('/\s*(?:&|\+|và|va|-|\/)\s*/iu', $clean, 2);
        if (is_array($parts) && count($parts) === 2) {
            $groom = trim($parts[0]);
            $bride = trim($parts[1]);
            if ($groom !== '' && $bride !== '') {
                return [$groom, $bride];
            }
        }

        return [$clean, 'Người thương'];
    }

    /**
     * Tạo bản ghi tenant trong CSDL trung tâm và khởi tạo file SQLite riêng cho cặp đôi.
     *
     * @return array<string, mixed>
     */
    public static function createForUser(App $app, int $userId, string $desiredSlug, string $displayName): array
    {
        $masterDb = $app->masterDb();
        $existing = self::findByUserId($masterDb, $userId);
        if ($existing !== null) {
            self::ensureDatabaseReady($app, (string) $existing['slug'], $displayName);
            return $existing;
        }

        $slug = self::slugify($desiredSlug);
        if ($slug === '' || self::validateSlug($slug) !== null || self::findBySlug($masterDb, $slug) !== null) {
            $slug = self::generateUniqueSlug($masterDb, $desiredSlug !== '' ? $desiredSlug : $displayName);
        }

        $now = date('Y-m-d H:i:s');
        $title = SanitizerService::cleanText($displayName, 100);
        $masterDb->execute(
            'INSERT INTO weddings (user_id, slug, title, is_master, created_at, updated_at) VALUES (?, ?, ?, 0, ?, ?)',
            [$userId, $slug, $title, $now, $now]
        );
        $wedding = self::findByUserId($masterDb, $userId);
        if ($wedding === null) {
            throw new \RuntimeException('Không thể khởi tạo không gian thiệp cưới riêng.');
        }

        self::ensureDatabaseReady($app, $slug, $displayName);

        return $wedding;
    }

    /**
     * Đảm bảo tài khoản đăng nhập (không phải super-admin mặc định) luôn có không gian cưới riêng.
     *
     * @param array<string, mixed> $user
     * @return array<string, mixed>|null
     */
    public static function ensureForUser(App $app, array $user): ?array
    {
        $masterDb = $app->masterDb();
        $userId = (int) ($user['id'] ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $existing = self::findByUserId($masterDb, $userId);
        if ($existing !== null) {
            if ((int) ($existing['is_master'] ?? 0) === 1) {
                return null;
            }
            self::ensureDatabaseReady($app, (string) $existing['slug'], (string) ($user['display_name'] ?? ''));
            return $existing;
        }

        // Tài khoản quản trị mặc định 'admin' tiếp tục quản lý dữ liệu mẫu gốc để tương thích ngược 100%.
        if (strtolower((string) ($user['username'] ?? '')) === 'admin') {
            return null;
        }

        $seed = (string) ($user['display_name'] ?? $user['username'] ?? 'thiep-cuoi');
        return self::createForUser($app, $userId, $seed, (string) ($user['display_name'] ?? ''));
    }

    /**
     * Đổi đường dẫn thiệp riêng (slug) của cặp đôi kèm di chuyển tệp SQLite an toàn.
     *
     * @return array{ok: bool, error?: string, wedding?: array<string, mixed>}
     */
    public static function renameSlug(App $app, int $userId, string $newRawSlug): array
    {
        $masterDb = $app->masterDb();
        $current = self::findByUserId($masterDb, $userId);
        if ($current === null || (int) ($current['is_master'] ?? 0) === 1) {
            return ['ok' => false, 'error' => 'Tài khoản quản trị mẫu gốc không sử dụng đường dẫn cặp đôi riêng.'];
        }

        $newSlug = self::slugify($newRawSlug);
        $err = self::validateSlug($newSlug);
        if ($err !== null) {
            return ['ok' => false, 'error' => $err];
        }

        $oldSlug = (string) $current['slug'];
        if ($newSlug === $oldSlug) {
            return ['ok' => true, 'wedding' => $current];
        }

        if (self::findBySlug($masterDb, $newSlug) !== null) {
            return ['ok' => false, 'error' => 'Đường dẫn "' . $newSlug . '" đã có cặp đôi khác sử dụng. Vui lòng chọn tên khác.'];
        }

        $oldPath = self::tenantDbPath($app->basePath(), $oldSlug);
        $newPath = self::tenantDbPath($app->basePath(), $newSlug);
        if (is_file($newPath)) {
            return ['ok' => false, 'error' => 'Tệp dữ liệu đích đã tồn tại, vui lòng chọn đường dẫn khác.'];
        }

        $app->releaseTenantDb($oldSlug);

        if (is_file($oldPath)) {
            if (!@rename($oldPath, $newPath)) {
                return ['ok' => false, 'error' => 'Không thể đổi tên tệp dữ liệu trên máy chủ. Vui lòng thử lại.'];
            }
            foreach (['-wal', '-shm'] as $suffix) {
                if (is_file($oldPath . $suffix)) {
                    @unlink($oldPath . $suffix);
                }
            }
        }

        $masterDb->execute(
            'UPDATE weddings SET slug = ?, updated_at = ? WHERE id = ?',
            [$newSlug, date('Y-m-d H:i:s'), (int) $current['id']]
        );
        $updated = self::findByUserId($masterDb, $userId);
        if ($updated !== null) {
            $app->activateTenant($updated, $app->tenantViaSubdomain());
        }

        return ['ok' => true, 'wedding' => $updated ?? $current];
    }

    /**
     * Kiểm tra host hiện tại có phải subdomain cặp đôi (vd: minh-hoang.thiepcuoi.vn) hay không.
     */
    public static function resolveSubdomainSlug(string $rawHost, string $rootDomain = ''): string
    {
        $host = strtolower(trim(explode(':', $rawHost)[0] ?? ''));
        if ($host === '' || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return '';
        }

        $root = strtolower(trim($rootDomain, " .\t\n\r"));
        if ($root !== '') {
            if ($host === $root || !str_ends_with($host, '.' . $root)) {
                return '';
            }
            $sub = substr($host, 0, -(strlen($root) + 1));
            if ($sub === '' || str_contains($sub, '.') || in_array($sub, self::RESERVED_SLUGS, true)) {
                return '';
            }
            return $sub;
        }

        $labels = explode('.', $host);
        if (count($labels) < 3) {
            return '';
        }
        $sub = $labels[0];
        if ($sub === '' || in_array($sub, self::RESERVED_SLUGS, true)) {
            return '';
        }

        return $sub;
    }

    /**
     * Tạo và nạp dữ liệu khởi đầu sạch (không dính dữ liệu riêng của mẫu gốc) cho file SQLite tenant.
     */
    public static function ensureDatabaseReady(App $app, string $slug, string $displayName = ''): Database
    {
        $dbPath = self::tenantDbPath($app->basePath(), $slug);
        $isNew = !is_file($dbPath);

        $tenantDb = new Database($app->basePath(), [
            'driver' => 'sqlite',
            'sqlite_path' => $dbPath,
        ]);
        $tenantDb->migrateOnly();

        if ($isNew || (int) $tenantDb->fetchColumn('SELECT COUNT(*) FROM settings') === 0) {
            self::seedTenantDb($tenantDb, $displayName);
        }

        return $tenantDb;
    }

    private static function seedTenantDb(Database $db, string $displayName): void
    {
        $now = date('Y-m-d H:i:s');
        [$groom, $bride] = self::splitCoupleNames($displayName);
        $defaultDate = date('Y-m-d', strtotime('+90 days'));

        $events = [
            [
                'id' => 'vu-quy',
                'title' => 'Lễ Vu Quy (Nhà Gái)',
                'date' => $defaultDate,
                'time' => '09:00',
                'end_time' => '11:30',
                'venue' => 'Tư gia Nhà Gái',
                'address' => 'Vui lòng cập nhật địa chỉ nhà gái',
                'map_url' => '',
                'dress_code' => 'Trang phục lịch sự, tông màu sáng hoặc pastel',
            ],
            [
                'id' => 'thanh-hon',
                'title' => 'Lễ Thành Hôn & Tiệc Mừng (Nhà Trai)',
                'date' => $defaultDate,
                'time' => '11:00',
                'end_time' => '14:30',
                'venue' => 'Nhà hàng / Tư gia Nhà Trai',
                'address' => 'Vui lòng cập nhật địa chỉ tổ chức tiệc',
                'map_url' => '',
                'dress_code' => 'Trang phục dự tiệc trang nhã',
            ],
        ];

        $stories = [
            [
                'year' => (string) ((int) date('Y') - 2),
                'title' => 'Lần đầu gặp gỡ',
                'content' => 'Một cuộc gặp tình cờ nhưng đủ để cả hai nhận ra sự đồng điệu trong từng câu chuyện và cách nhìn cuộc sống.',
            ],
            [
                'year' => (string) ((int) date('Y') - 1),
                'title' => 'Đồng hành qua những cột mốc',
                'content' => 'Cùng nhau sẻ chia những ngày bận rộn, những chuyến đi xa và dần trở thành điểm tựa vững chắc của nhau.',
            ],
            [
                'year' => date('Y'),
                'title' => 'Chung một mái nhà',
                'content' => 'Chúng mình chính thức bước sang hành trình mới và rất trân trọng sự hiện diện của gia đình cùng những người thương yêu.',
            ],
        ];

        $defaults = [
            'setup_done' => '0',
            'is_published' => '1',
            'groom_name' => $groom,
            'bride_name' => $bride,
            'groom_parents' => 'Ông ... & Bà ...',
            'bride_parents' => 'Ông ... & Bà ...',
            'groom_bio' => 'Trưởng thành, điềm đạm và luôn trân trọng từng khoảnh khắc bên gia đình cùng người thương.',
            'bride_bio' => 'Dịu dàng, tinh tế và là nguồn năng lượng ấm áp cho tổ ấm nhỏ của cả hai.',
            'wedding_date' => $defaultDate,
            'wedding_time' => '11:00',
            'hero_subtitle' => 'Trân trọng kính mời bạn cùng gia đình đến chung vui trong ngày hạnh phúc của chúng mình',
            'opening_quote' => 'Hạnh phúc không phải là điểm đến, mà là hành trình hai người cùng nắm tay nhau đi qua mỗi ngày.',
            'closing_note' => 'Sự hiện diện và lời chúc phúc của Quý vị là món quà trân quý nhất đối với gia đình chúng tôi.',
            'theme' => 'hoang-kim',
            'card_style' => 'wax-seal',
            'effect' => 'gold',
            'story_enabled' => '1',
            'slot_images_json' => '{}',
            'invite_card_enabled' => '1',
            'rsvp_enabled' => '1',
            'wishes_enabled' => '1',
            'wishes_approval' => '0',
            'guest_upload_enabled' => '1',
            'guest_upload_approval' => '0',
            'album_download_enabled' => '1',
            'slideshow_enabled' => '1',
            'gift_enabled' => '0',
            'gift_title' => 'Hộp Mừng Cưới',
            'gift_note' => 'Sự hiện diện của bạn là niềm hạnh phúc lớn nhất của chúng mình. Nếu bạn ở xa không thể trực tiếp tham dự, có thể gửi lời chúc qua thông tin bên dưới.',
            'gift_groom_bank_bin' => '',
            'gift_groom_bank_name' => '',
            'gift_groom_account' => '',
            'gift_groom_holder' => strtoupper(str_replace('-', ' ', SlugService::slugify($groom, 80, ''))),
            'gift_groom_branch' => '',
            'gift_groom_qr_image' => '',
            'gift_bride_bank_bin' => '',
            'gift_bride_bank_name' => '',
            'gift_bride_account' => '',
            'gift_bride_holder' => strtoupper(str_replace('-', ' ', SlugService::slugify($bride, 80, ''))),
            'gift_bride_branch' => '',
            'music_file' => '',
            'music_title' => 'Nhạc nền lễ cưới',
            'site_password_hash' => '',
            'default_lang' => 'vi',
            'events_json' => json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'stories_json' => json_encode($stories, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];

        $stmt = $db->pdo()->prepare('INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)');
        foreach ($defaults as $k => $v) {
            $stmt->execute([$k, (string) $v]);
        }

        if ((int) $db->fetchColumn('SELECT COUNT(*) FROM albums') === 0) {
            $db->execute(
                'INSERT INTO albums (title, slug, description, visibility, allow_guest_upload, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Album Ảnh Cưới', 'anh-cuoi', 'Những khoảnh khắc lưu giữ hành trình tình yêu của ' . $groom . ' và ' . $bride . '.', 'public', 0, 1, $now]
            );
            $db->execute(
                'INSERT INTO albums (title, slug, description, visibility, allow_guest_upload, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
                ['Khoảnh Khắc Từ Khách Mời', 'khach-moi', 'Ảnh kỷ niệm do bạn bè và người thân ghi lại trong ngày lễ thành hôn.', 'public', 1, 2, $now]
            );
        }

        if ((int) $db->fetchColumn('SELECT COUNT(*) FROM wedding_tables') === 0) {
            $tables = [
                ['Bàn Gia Đình 01', 'Khu vực sân khấu chính', 10, 'Gia đình hai họ'],
                ['Bàn Gia Đình 02', 'Khu vực sân khấu chính', 10, 'Họ hàng thân thiết'],
                ['Bàn Bạn Bè 01', 'Khu vực trung tâm', 10, 'Nhóm bạn thân'],
                ['Bàn Đồng Nghiệp 01', 'Khu vực trung tâm', 10, 'Đồng nghiệp'],
            ];
            foreach ($tables as $idx => $t) {
                $db->execute(
                    'INSERT INTO wedding_tables (name, area, capacity, note, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?)',
                    [$t[0], $t[1], $t[2], $t[3], $idx + 1, $now]
                );
            }
        }

        if ((int) $db->fetchColumn('SELECT COUNT(*) FROM wishes') === 0) {
            $db->execute(
                'INSERT INTO wishes (name, relation, message, status, created_at) VALUES (?, ?, ?, ?, ?)',
                [
                    'Gia đình & Bạn bè',
                    'Lời chúc khởi đầu',
                    'Chúc ' . $groom . ' và ' . $bride . ' trăm năm hạnh phúc, luôn yêu thương và đồng hành cùng nhau trên mọi chặng đường.',
                    'approved',
                    $now,
                ]
            );
        }

        if ((int) $db->fetchColumn('SELECT COUNT(*) FROM checklist_items') === 0) {
            $items = [
                ['Địa điểm & Tiệc', 'Chốt số lượng bàn tiệc và thực đơn chính thức', 'Chú rể', $defaultDate, 80000000, 0, 0],
                ['Thiệp mời', 'Hoàn thiện danh sách khách mời và gửi link thiệp cá nhân hóa', 'Cô dâu & Chú rể', $defaultDate, 3000000, 0, 0],
                ['Chụp ảnh', 'Tải bộ ảnh cưới lên album và chọn ảnh trình chiếu sảnh tiệc', 'Cô dâu', $defaultDate, 15000000, 0, 0],
                ['Âm thanh & Sảnh tiệc', 'In thẻ QR bàn tiệc đặt tại sảnh đón khách', 'Chú rể', $defaultDate, 1000000, 0, 0],
            ];
            foreach ($items as $item) {
                $db->execute(
                    'INSERT INTO checklist_items (category, title, assignee, due_date, budget_planned, budget_actual, is_done, created_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$item[0], $item[1], $item[2], $item[3], $item[4], $item[5], $item[6], $now]
                );
            }
        }

        // Đồng bộ bản nháp & bản xuất bản khởi đầu
        $settingModel = new SettingModel($db);
        $siteConfig = new SiteConfigService($db, $settingModel);
        $siteConfig->publish();
    }
}
