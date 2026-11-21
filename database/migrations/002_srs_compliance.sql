-- Bổ sung bảng ảnh khách mời tách biệt (GuestPhoto) và nâng cấp tương thích đặc tả SRS v1.0

CREATE TABLE IF NOT EXISTS guest_photos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    file_key TEXT NOT NULL UNIQUE,
    ext TEXT NOT NULL DEFAULT 'jpg',
    orig_name TEXT NOT NULL DEFAULT '',
    width INTEGER NOT NULL DEFAULT 0,
    height INTEGER NOT NULL DEFAULT 0,
    size_bytes INTEGER NOT NULL DEFAULT 0,
    guest_name TEXT NOT NULL DEFAULT '',
    caption TEXT NOT NULL DEFAULT '',
    status TEXT NOT NULL DEFAULT 'approved',
    uploader_ip TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_guest_photos_status ON guest_photos(status, id);
