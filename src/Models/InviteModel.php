<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\App;
use InvitationCard\Core\Database;
use InvitationCard\Services\SanitizerService;
use InvitationCard\Services\SlugService;

/**
 * Quản lý khách mời, thiệp cá nhân hóa, xác nhận tham dự (RSVP) và thống kê.
 */
final class InviteModel
{
    private const RESERVED_SLUGS = [
        'admin', 'moi', 'album', 'gui-anh', 'loi-chuc', 'xac-nhan',
        'trinh-chieu', 'unlock', 'calendar', 'media', 'api', 'assets', 'health',
    ];

    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM invites WHERE id = ?', [$id]);
    }

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetchOne('SELECT * FROM invites WHERE LOWER(slug) = LOWER(?)', [$slug]);
    }

    /** @return array<string, mixed>|null */
    public function findByOldSlug(string $slug): ?array
    {
        $row = $this->db->fetchOne('SELECT invite_id FROM invite_old_slugs WHERE LOWER(slug) = LOWER(?)', [$slug]);
        if ($row === null) {
            return null;
        }

        return $this->find((int) $row['invite_id']);
    }

    /** @return array<string, mixed>|null */
    public function findByCode(string $code): ?array
    {
        return $this->db->fetchOne('SELECT * FROM invites WHERE code = ?', [$code]);
    }

    /**
     * @param array<string, string> $filters
     * @return array<int, array<string, mixed>>
     */
    public function listAll(array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(i.name LIKE ? OR i.slug LIKE ? OR i.phone LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }
        if (!empty($filters['side']) && in_array($filters['side'], ['groom', 'bride'], true)) {
            $where[] = 'i.side = ?';
            $params[] = $filters['side'];
        }
        if (!empty($filters['status']) && in_array($filters['status'], ['pending', 'yes', 'no'], true)) {
            $where[] = 'i.status = ?';
            $params[] = $filters['status'];
        }

        $sql = 'SELECT i.*, t.name AS table_name FROM invites i
                LEFT JOIN wedding_tables t ON t.id = i.table_id';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY i.id DESC';

        return $this->db->fetchAll($sql, $params);
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $roles = App::get()->config('roles', []);
        $roleKey = isset($roles[(string) ($data['role_key'] ?? '')]) ? (string) $data['role_key'] : 'ban';
        $salutation = trim((string) ($data['salutation'] ?? ''));
        if ($salutation === '') {
            $salutation = (string) ($roles[$roleKey]['label'] ?? 'Bạn');
        }

        $name = SanitizerService::cleanText((string) ($data['name'] ?? ''), 80);
        $rawSlug = trim((string) ($data['slug'] ?? ''));
        $slug = $this->uniqueSlug($rawSlug !== '' ? $rawSlug : $name);
        $code = 'inv_' . bin2hex(random_bytes(6));

        $sideInput = (string) ($data['side'] ?? 'groom');
        $side = in_array($sideInput, ['groom', 'bride'], true) ? $sideInput : 'groom';
        $tableId = !empty($data['table_id']) ? (int) $data['table_id'] : null;
        $maxComp = max(1, min(20, (int) ($data['max_guests'] ?? $data['max_companions'] ?? 6)));

        $this->db->execute(
            'INSERT INTO invites (code, slug, role_key, salutation, name, phone, side, custom_message, note, source, status, guests, max_guests, event_choice, dietary, table_id, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $code,
                $slug,
                $roleKey,
                SanitizerService::cleanText($salutation, 40),
                $name,
                SanitizerService::cleanText((string) ($data['phone'] ?? ''), 24),
                $side,
                SanitizerService::cleanText((string) ($data['custom_message'] ?? ''), 500),
                SanitizerService::cleanText((string) ($data['note'] ?? ''), 250),
                'invite',
                'pending',
                max(1, min($maxComp, (int) ($data['guests'] ?? 1))),
                $maxComp,
                'both',
                'normal',
                $tableId,
                $now,
                $now,
            ]
        );

        return $this->db->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): void
    {
        $existing = $this->find($id);
        if ($existing === null) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $roles = App::get()->config('roles', []);
        $roleKey = isset($roles[(string) ($data['role_key'] ?? '')]) ? (string) $data['role_key'] : (string) $existing['role_key'];
        $salutation = trim((string) ($data['salutation'] ?? $existing['salutation']));
        $name = mb_substr(trim((string) ($data['name'] ?? $existing['name'])), 0, 80);
        $sideInput = (string) ($data['side'] ?? $existing['side']);
        $side = in_array($sideInput, ['groom', 'bride'], true) ? $sideInput : 'groom';
        $status = in_array((string) ($data['status'] ?? $existing['status']), ['pending', 'yes', 'no'], true)
            ? (string) $data['status']
            : (string) $existing['status'];
        $tableId = array_key_exists('table_id', $data) && (int) $data['table_id'] > 0 ? (int) $data['table_id'] : null;

        $newSlug = trim((string) ($data['slug'] ?? ''));
        $slug = (string) $existing['slug'];
        if ($newSlug !== '' && strtolower($newSlug) !== strtolower($slug)) {
            $slug = $this->uniqueSlug($newSlug, $id);
            if ($existing['slug'] !== null && $existing['slug'] !== '') {
                $this->db->execute(
                    'INSERT OR IGNORE INTO invite_old_slugs (slug, invite_id, created_at) VALUES (?, ?, ?)',
                    [(string) $existing['slug'], $id, $now]
                );
            }
        }

        $this->db->execute(
            'UPDATE invites
             SET slug = ?, role_key = ?, salutation = ?, name = ?, phone = ?, side = ?,
                 custom_message = ?, note = ?, status = ?, guests = ?, table_id = ?, updated_at = ?
             WHERE id = ?',
            [
                $slug,
                $roleKey,
                mb_substr($salutation, 0, 40),
                $name,
                mb_substr(trim((string) ($data['phone'] ?? $existing['phone'])), 0, 24),
                $side,
                mb_substr(trim((string) ($data['custom_message'] ?? $existing['custom_message'])), 0, 500),
                mb_substr(trim((string) ($data['note'] ?? $existing['note'])), 0, 250),
                $status,
                max(1, min(20, (int) ($data['guests'] ?? $existing['guests']))),
                $tableId,
                $now,
                $id,
            ]
        );
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM invites WHERE id = ?', [$id]);
    }

    public function markOpened(int $id): void
    {
        $this->db->execute(
            'UPDATE invites SET opened_at = COALESCE(opened_at, ?) WHERE id = ?',
            [date('Y-m-d H:i:s'), $id]
        );
    }

    /** @param array<string, mixed> $payload */
    public function recordRsvp(array $payload): int
    {
        $now = date('Y-m-d H:i:s');
        $status = $payload['status'] === 'no' ? 'no' : 'yes';
        $eventInput = (string) ($payload['event_choice'] ?? 'both');
        $eventChoice = in_array($eventInput, ['groom', 'bride', 'both'], true) ? $eventInput : 'both';
        $dietaryInput = (string) ($payload['dietary'] ?? 'normal');
        $dietary = in_array($dietaryInput, ['normal', 'vegetarian', 'allergy'], true) ? $dietaryInput : 'normal';
        $dietaryNote = SanitizerService::cleanText((string) ($payload['dietary_note'] ?? ''), 160);
        $message = SanitizerService::cleanText((string) ($payload['message'] ?? ''), 400);

        $inviteId = (int) ($payload['invite_id'] ?? 0);
        $existing = $inviteId > 0 ? $this->find($inviteId) : null;
        if ($existing !== null) {
            $maxAllowed = max(1, (int) ($existing['max_guests'] ?? 6));
            $guests = $status === 'yes' ? max(1, min($maxAllowed, (int) ($payload['guests'] ?? 1))) : 0;
            $this->db->execute(
                'UPDATE invites
                 SET status = ?, guests = ?, event_choice = ?, dietary = ?, dietary_note = ?,
                     rsvp_message = ?, responded_at = ?, updated_at = ?
                 WHERE id = ?',
                [$status, $guests, $eventChoice, $dietary, $dietaryNote, $message, $now, $now, $inviteId]
            );
            return $inviteId;
        }

        $guests = $status === 'yes' ? max(1, min(20, (int) ($payload['guests'] ?? 1))) : 0;
        $name = SanitizerService::cleanText((string) ($payload['name'] ?? ''), 80);
        $phone = SanitizerService::cleanText((string) ($payload['phone'] ?? ''), 24);
        $sideInput = (string) ($payload['side'] ?? 'groom');
        $side = in_array($sideInput, ['groom', 'bride'], true) ? $sideInput : 'groom';
        $code = 'web_' . bin2hex(random_bytes(6));

        $this->db->execute(
            'INSERT INTO invites (code, slug, role_key, salutation, name, phone, side, source, status, guests, event_choice, dietary, dietary_note, rsvp_message, opened_at, responded_at, created_at, updated_at)
             VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$code, 'khach_quy', 'Quý khách', $name, $phone, $side, 'web', $status, $guests, $eventChoice, $dietary, $dietaryNote, $message, $now, $now, $now, $now]
        );

        return $this->db->lastInsertId();
    }

    /**
     * Ghép các biến động {xung_ho}, {ten}, {cap_doi}, {ngay} vào mẫu tin nhắn mời (FR-03).
     *
     * @param array<string, mixed> $invite
     */
    public static function renderInviteTemplate(string $template, array $invite, string $couple, string $weddingDate): string
    {
        return strtr($template, [
            '{xung_ho}' => (string) ($invite['salutation'] ?? 'Quý khách'),
            '{ten}' => (string) ($invite['name'] ?? ''),
            '{cap_doi}' => $couple,
            '{ngay}' => $weddingDate,
        ]);
    }

    /** @return array<string, int|float> */
    public function summary(): array
    {
        $row = $this->db->fetchOne(
            "SELECT
                COUNT(*) AS total_records,
                SUM(CASE WHEN source = 'invite' THEN 1 ELSE 0 END) AS invited,
                SUM(CASE WHEN source = 'invite' AND opened_at IS NOT NULL THEN 1 ELSE 0 END) AS opened,
                SUM(CASE WHEN status = 'yes' THEN 1 ELSE 0 END) AS rsvp_yes,
                SUM(CASE WHEN status = 'no' THEN 1 ELSE 0 END) AS rsvp_no,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS rsvp_pending,
                COALESCE(SUM(CASE WHEN status = 'yes' THEN guests ELSE 0 END), 0) AS expected_guests,
                COALESCE(SUM(CASE WHEN status = 'yes' AND side = 'groom' THEN guests ELSE 0 END), 0) AS groom_guests,
                COALESCE(SUM(CASE WHEN status = 'yes' AND side = 'bride' THEN guests ELSE 0 END), 0) AS bride_guests,
                COALESCE(SUM(CASE WHEN status = 'yes' AND dietary = 'vegetarian' THEN guests ELSE 0 END), 0) AS vegetarian_guests
             FROM invites"
        ) ?: [];

        $invited = (int) ($row['invited'] ?? 0);
        $opened = (int) ($row['opened'] ?? 0);
        $responded = (int) ($row['rsvp_yes'] ?? 0) + (int) ($row['rsvp_no'] ?? 0);

        return [
            'total_records' => (int) ($row['total_records'] ?? 0),
            'invited' => $invited,
            'opened' => $opened,
            'open_rate' => $invited > 0 ? round(($opened / $invited) * 100, 1) : 0.0,
            'rsvp_yes' => (int) ($row['rsvp_yes'] ?? 0),
            'rsvp_no' => (int) ($row['rsvp_no'] ?? 0),
            'rsvp_pending' => (int) ($row['rsvp_pending'] ?? 0),
            'response_rate' => $invited > 0 ? round(($responded / max(1, (int) ($row['total_records'] ?? 1))) * 100, 1) : 0.0,
            'expected_guests' => (int) ($row['expected_guests'] ?? 0),
            'groom_guests' => (int) ($row['groom_guests'] ?? 0),
            'bride_guests' => (int) ($row['bride_guests'] ?? 0),
            'vegetarian_guests' => (int) ($row['vegetarian_guests'] ?? 0),
        ];
    }

    /**
     * Xây dựng ngữ cảnh xưng hô cá nhân hóa cho thiệp và trang cưới.
     *
     * @param array<string, mixed>|null $invite
     * @return array<string, string>
     */
    public static function buildVoice(?array $invite): array
    {
        $roles = App::get()->config('roles', []);
        if ($invite === null) {
            return [
                'greeting' => 'Trân trọng kính mời Quý vị',
                'body' => 'Trong niềm hạnh phúc của ngày trọng đại, gia đình chúng tôi trân trọng kính mời Quý vị đến dự buổi tiệc chung vui cùng hai gia đình.',
                'we' => 'chúng mình',
                'display_name' => 'Quý khách',
            ];
        }

        $roleKey = (string) ($invite['role_key'] ?? 'ban');
        $role = $roles[$roleKey] ?? $roles['ban'];
        $salutation = trim((string) ($invite['salutation'] ?? $role['label']));
        $name = trim((string) ($invite['name'] ?? ''));
        $replace = [
            '{salutation}' => $salutation,
            '{name}' => $name,
            '{self}' => (string) ($role['self'] ?? 'mình'),
            '{we}' => (string) ($role['we'] ?? 'chúng mình'),
        ];

        $greeting = trim(strtr((string) $role['greeting'], $replace));
        $custom = trim((string) ($invite['custom_message'] ?? ''));
        $body = $custom !== '' ? $custom : trim(strtr((string) $role['body'], $replace));

        return [
            'greeting' => $greeting,
            'body' => $body,
            'we' => (string) ($role['we'] ?? 'chúng mình'),
            'display_name' => trim($salutation . ' ' . $name),
        ];
    }

    private function uniqueSlug(string $source, int $excludeId = 0): string
    {
        $base = SlugService::slugify($source, 40, 'khach-moi');
        if (in_array($base, self::RESERVED_SLUGS, true)) {
            $base = 'moi-' . $base;
        }

        $candidate = $base;
        $i = 2;
        while ($this->slugExists($candidate, $excludeId)) {
            $candidate = $base . '-' . $i;
            $i++;
        }

        return $candidate;
    }

    private function slugExists(string $slug, int $excludeId): bool
    {
        $found = $this->db->fetchOne(
            'SELECT id FROM invites WHERE LOWER(slug) = LOWER(?) AND id != ?',
            [$slug, $excludeId]
        );
        if ($found !== null) {
            return true;
        }
        $old = $this->db->fetchOne(
            'SELECT invite_id FROM invite_old_slugs WHERE LOWER(slug) = LOWER(?) AND invite_id != ?',
            [$slug, $excludeId]
        );

        return $old !== null;
    }
}
