<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Quản lý bảng ảnh kỷ niệm do khách mời tải lên tại tiệc cưới (tách biệt với album chính của quản trị).
 */
final class GuestPhotoModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM guest_photos WHERE id = ?', [$id]);
    }

    /** @return array<int, array<string, mixed>> */
    public function approved(int $limit = 36): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM guest_photos WHERE status = 'approved' ORDER BY id DESC LIMIT ?",
            [$limit]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function listAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM guest_photos ORDER BY id DESC');
    }

    /** @return array<int, array<string, mixed>> */
    public function pending(): array
    {
        return $this->db->fetchAll("SELECT * FROM guest_photos WHERE status = 'pending' ORDER BY id DESC");
    }

    public function countPending(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM guest_photos WHERE status = 'pending'");
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $this->db->execute(
            'INSERT INTO guest_photos (file_key, ext, orig_name, width, height, size_bytes, guest_name, caption, status, uploader_ip, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                (string) $data['file_key'],
                (string) ($data['ext'] ?? 'jpg'),
                mb_substr((string) ($data['orig_name'] ?? ''), 0, 140),
                (int) ($data['width'] ?? 0),
                (int) ($data['height'] ?? 0),
                (int) ($data['size_bytes'] ?? 0),
                mb_substr(trim((string) ($data['guest_name'] ?? 'Khách mời')), 0, 80),
                mb_substr(trim((string) ($data['caption'] ?? '')), 0, 200),
                (string) ($data['status'] ?? 'approved'),
                (string) ($data['uploader_ip'] ?? ''),
                date('Y-m-d H:i:s'),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function setStatus(int $id, string $status): void
    {
        if (!in_array($status, ['approved', 'pending', 'rejected'], true)) {
            return;
        }
        $this->db->execute('UPDATE guest_photos SET status = ? WHERE id = ?', [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM guest_photos WHERE id = ?', [$id]);
    }
}
