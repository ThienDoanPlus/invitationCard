<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Quản lý sơ đồ bàn tiệc và phân bổ chỗ ngồi cho khách mời.
 */
final class TableModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function listWithStats(): array
    {
        return $this->db->fetchAll(
            "SELECT t.*,
                    COUNT(i.id) AS invite_count,
                    COALESCE(SUM(CASE WHEN i.status != 'no' THEN i.guests ELSE 0 END), 0) AS seated_guests
             FROM wedding_tables t
             LEFT JOIN invites i ON i.table_id = t.id
             GROUP BY t.id
             ORDER BY t.sort_order ASC, t.id ASC"
        );
    }

    public function create(string $name, string $area, int $capacity, string $note): int
    {
        $this->db->execute(
            'INSERT INTO wedding_tables (name, area, capacity, note, sort_order, created_at) VALUES (?, ?, ?, ?, 0, ?)',
            [
                mb_substr(trim($name), 0, 60),
                mb_substr(trim($area), 0, 80),
                max(1, min(30, $capacity)),
                mb_substr(trim($note), 0, 200),
                date('Y-m-d H:i:s'),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM wedding_tables WHERE id = ?', [$id]);
    }

    public function assignInvite(int $inviteId, ?int $tableId): void
    {
        $this->db->execute(
            'UPDATE invites SET table_id = ?, updated_at = ? WHERE id = ?',
            [$tableId, date('Y-m-d H:i:s'), $inviteId]
        );
    }
}
