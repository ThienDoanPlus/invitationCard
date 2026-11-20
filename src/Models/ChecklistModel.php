<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Quản lý danh mục công việc chuẩn bị và theo dõi ngân sách cưới.
 */
final class ChecklistModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function listAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM checklist_items ORDER BY is_done ASC, due_date ASC, id DESC');
    }

    /** @return array{total: int, done: int, planned: int, actual: int} */
    public function summary(): array
    {
        $row = $this->db->fetchOne(
            'SELECT COUNT(*) AS total,
                    SUM(CASE WHEN is_done = 1 THEN 1 ELSE 0 END) AS done,
                    COALESCE(SUM(budget_planned), 0) AS planned,
                    COALESCE(SUM(budget_actual), 0) AS actual
             FROM checklist_items'
        ) ?: [];

        return [
            'total' => (int) ($row['total'] ?? 0),
            'done' => (int) ($row['done'] ?? 0),
            'planned' => (int) ($row['planned'] ?? 0),
            'actual' => (int) ($row['actual'] ?? 0),
        ];
    }

    public function create(string $category, string $title, string $assignee, string $dueDate, int $planned, int $actual): int
    {
        $this->db->execute(
            'INSERT INTO checklist_items (category, title, assignee, due_date, budget_planned, budget_actual, is_done, created_at)
             VALUES (?, ?, ?, ?, ?, ?, 0, ?)',
            [
                mb_substr(trim($category), 0, 50) ?: 'Chung',
                mb_substr(trim($title), 0, 160),
                mb_substr(trim($assignee), 0, 60),
                preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) ? $dueDate : '',
                max(0, $planned),
                max(0, $actual),
                date('Y-m-d H:i:s'),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function toggle(int $id): void
    {
        $this->db->execute('UPDATE checklist_items SET is_done = CASE WHEN is_done = 1 THEN 0 ELSE 1 END WHERE id = ?', [$id]);
    }

    public function updateActualBudget(int $id, int $actual): void
    {
        $this->db->execute('UPDATE checklist_items SET budget_actual = ? WHERE id = ?', [max(0, $actual), $id]);
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM checklist_items WHERE id = ?', [$id]);
    }
}
