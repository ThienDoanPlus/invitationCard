<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;

/**
 * Quản lý tài khoản quản trị và xác thực mật khẩu.
 */
final class UserModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users WHERE id = ?', [$id]);
    }

    /** @return array<string, mixed>|null */
    public function findByUsername(string $username): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users WHERE LOWER(username) = LOWER(?)', [trim($username)]);
    }

    /** @return array<string, mixed>|null */
    public function verify(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            return null;
        }

        $now = date('Y-m-d H:i:s');
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $this->db->execute(
                'UPDATE users SET password_hash = ?, last_login_at = ? WHERE id = ?',
                [password_hash($password, PASSWORD_DEFAULT), $now, (int) $user['id']]
            );
        } else {
            $this->db->execute('UPDATE users SET last_login_at = ? WHERE id = ?', [$now, (int) $user['id']]);
        }

        return $this->find((int) $user['id']);
    }

    public function updatePassword(int $id, string $newPassword): void
    {
        $this->db->execute(
            'UPDATE users SET password_hash = ?, session_version = session_version + 1 WHERE id = ?',
            [password_hash($newPassword, PASSWORD_DEFAULT), $id]
        );
    }

    public function firstAdmin(): ?array
    {
        return $this->db->fetchOne('SELECT * FROM users ORDER BY id ASC LIMIT 1');
    }
}
