<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Truy vấn và kiểm duyệt hình ảnh trong các album cưới.
 */
final class PhotoModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM photos WHERE id = ?', [$id]);
    }

    /** @return array<int, array<string, mixed>> */
    public function byAlbum(int $albumId, bool $onlyApproved = true): array
    {
        $sql = 'SELECT * FROM photos WHERE album_id = ?';
        if ($onlyApproved) {
            $sql .= " AND status = 'approved'";
        }
        $sql .= ' ORDER BY sort_order ASC, id DESC';

        return $this->db->fetchAll($sql, [$albumId]);
    }

    /** @return array<int, array<string, mixed>> */
    public function recentApproved(int $limit = 24): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, a.title AS album_title
             FROM photos p
             INNER JOIN albums a ON a.id = p.album_id
             WHERE p.status = 'approved' AND a.visibility = 'public'
             ORDER BY p.id DESC
             LIMIT ?",
            [$limit]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function pendingList(): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, a.title AS album_title
             FROM photos p
             INNER JOIN albums a ON a.id = p.album_id
             WHERE p.status = 'pending'
             ORDER BY p.id DESC"
        );
    }

    public function countPending(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM photos WHERE status = 'pending'");
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $this->db->execute(
            'INSERT INTO photos (album_id, file_key, ext, orig_name, width, height, size_bytes, caption, status, source, guest_name, uploader_ip, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                (int) $data['album_id'],
                (string) $data['file_key'],
                (string) $data['ext'],
                mb_substr((string) ($data['orig_name'] ?? ''), 0, 140),
                (int) ($data['width'] ?? 0),
                (int) ($data['height'] ?? 0),
                (int) ($data['size_bytes'] ?? 0),
                mb_substr(trim((string) ($data['caption'] ?? '')), 0, 200),
                (string) ($data['status'] ?? 'approved'),
                (string) ($data['source'] ?? 'owner'),
                mb_substr(trim((string) ($data['guest_name'] ?? '')), 0, 80),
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
        $this->db->execute('UPDATE photos SET status = ? WHERE id = ?', [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM photos WHERE id = ?', [$id]);
    }
}
