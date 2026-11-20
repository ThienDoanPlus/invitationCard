<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Quản lý sổ lời chúc từ khách mời và quy trình kiểm duyệt.
 */
final class WishModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function approved(int $limit = 60): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM wishes WHERE status = 'approved' ORDER BY id DESC LIMIT ?",
            [$limit]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function listAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM wishes ORDER BY id DESC');
    }

    public function countPending(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM wishes WHERE status = 'pending'");
    }

    public function create(string $name, string $relation, string $message, string $status, string $ip, ?int $inviteId = null): int
    {
        $this->db->execute(
            'INSERT INTO wishes (invite_id, name, relation, message, status, ip, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $inviteId,
                mb_substr(trim($name), 0, 80),
                mb_substr(trim($relation), 0, 60),
                mb_substr(trim($message), 0, 600),
                in_array($status, ['approved', 'pending', 'hidden'], true) ? $status : 'approved',
                $ip,
                date('Y-m-d H:i:s'),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function setStatus(int $id, string $status): void
    {
        if (!in_array($status, ['approved', 'pending', 'hidden'], true)) {
            return;
        }
        $this->db->execute('UPDATE wishes SET status = ?, updated_at = ? WHERE id = ?', [$status, date('Y-m-d H:i:s'), $id]);
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM wishes WHERE id = ?', [$id]);
    }
}
