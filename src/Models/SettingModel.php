<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Truy vấn và lưu trữ cấu hình, thông tin cặp đôi, sự kiện và câu chuyện tình yêu.
 */
final class SettingModel
{
    private Database $db;
    /** @var array<string, string>|null */
    private ?array $cache = null;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<string, string> */
    public function all(): array
    {
        if ($this->cache === null) {
            $rows = $this->db->fetchAll('SELECT key, value FROM settings');
            $this->cache = [];
            foreach ($rows as $row) {
                $this->cache[(string) $row['key']] = (string) $row['value'];
            }
        }

        return $this->cache;
    }

    public function get(string $key, string $default = ''): string
    {
        $all = $this->all();

        return $all[$key] ?? $default;
    }

    public function set(string $key, string $value): void
    {
        $this->setMany([$key => $value]);
    }

    /** @param array<string, string> $pairs */
    public function setMany(array $pairs): void
    {
        $stmt = $this->db->pdo()->prepare(
            'INSERT INTO settings (key, value) VALUES (?, ?) ON CONFLICT(key) DO UPDATE SET value = excluded.value'
        );
        foreach ($pairs as $k => $v) {
            $stmt->execute([$k, (string) $v]);
        }
        $this->cache = null;
    }

    /** @return array<int, array<string, string>> */
    public function events(): array
    {
        $decoded = json_decode($this->get('events_json', '[]'), true);

        return is_array($decoded) ? $decoded : [];
    }

    /** @return array<int, array<string, string>> */
    public function stories(): array
    {
        $decoded = json_decode($this->get('stories_json', '[]'), true);

        return is_array($decoded) ? $decoded : [];
    }
}
