<?php

declare(strict_types=1);

namespace InvitationCard\Models;

use InvitationCard\Core\Database;
use InvitationCard\Services\SlugService;

/**
 * Quản lý danh mục album ảnh cưới và quyền hiển thị.
 */
final class AlbumModel
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /** @return array<int, array<string, mixed>> */
    public function listAll(bool $onlyPublic = false): array
    {
        $sql = "SELECT a.*,
                       COUNT(CASE WHEN p.status = 'approved' THEN 1 END) AS photo_count
                FROM albums a
                LEFT JOIN photos p ON p.album_id = a.id";
        if ($onlyPublic) {
            $sql .= " WHERE a.visibility != 'hidden'";
        }
        $sql .= ' GROUP BY a.id ORDER BY a.sort_order ASC, a.id ASC';

        return $this->db->fetchAll($sql);
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne('SELECT * FROM albums WHERE id = ?', [$id]);
    }

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetchOne('SELECT * FROM albums WHERE slug = ?', [$slug]);
    }

    /** @return array<string, mixed>|null */
    public function guestUploadAlbum(): ?array
    {
        $row = $this->db->fetchOne('SELECT * FROM albums WHERE allow_guest_upload = 1 ORDER BY id ASC LIMIT 1');

        return $row ?? $this->db->fetchOne('SELECT * FROM albums ORDER BY id ASC LIMIT 1');
    }

    public function create(string $title, string $description, string $visibility, string $password, bool $allowGuestUpload): int
    {
        $baseSlug = SlugService::slugify($title, 48, 'album');
        $slug = $baseSlug;
        $idx = 2;
        while ($this->findBySlug($slug) !== null) {
            $slug = $baseSlug . '-' . $idx;
            $idx++;
        }

        $vis = in_array($visibility, ['public', 'password', 'hidden'], true) ? $visibility : 'public';
        $hash = ($vis === 'password' && $password !== '') ? password_hash($password, PASSWORD_DEFAULT) : '';

        $this->db->execute(
            'INSERT INTO albums (title, slug, description, visibility, password_hash, allow_guest_upload, sort_order, created_at)
             VALUES (?, ?, ?, ?, ?, ?, 0, ?)',
            [
                mb_substr(trim($title), 0, 80),
                $slug,
                mb_substr(trim($description), 0, 300),
                $vis,
                $hash,
                $allowGuestUpload ? 1 : 0,
                date('Y-m-d H:i:s'),
            ]
        );

        return $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $this->db->execute('DELETE FROM albums WHERE id = ?', [$id]);
    }
}
