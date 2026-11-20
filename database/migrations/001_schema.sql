-- Lược đồ cơ sở dữ liệu khởi tạo cho hệ thống invitationCard

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    display_name TEXT NOT NULL DEFAULT '',
    session_version INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL,
    last_login_at TEXT
);

CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS wedding_tables (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    area TEXT NOT NULL DEFAULT '',
    capacity INTEGER NOT NULL DEFAULT 10,
    note TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS invites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    slug TEXT UNIQUE,
    role_key TEXT NOT NULL DEFAULT 'ban',
    salutation TEXT NOT NULL DEFAULT 'Bạn',
    name TEXT NOT NULL,
    phone TEXT NOT NULL DEFAULT '',
    side TEXT NOT NULL DEFAULT 'groom',
    custom_message TEXT NOT NULL DEFAULT '',
    note TEXT NOT NULL DEFAULT '',
    source TEXT NOT NULL DEFAULT 'invite',
    status TEXT NOT NULL DEFAULT 'pending',
    guests INTEGER NOT NULL DEFAULT 1,
    max_guests INTEGER NOT NULL DEFAULT 6,
    event_choice TEXT NOT NULL DEFAULT 'both',
    dietary TEXT NOT NULL DEFAULT 'normal',
    dietary_note TEXT NOT NULL DEFAULT '',
    table_id INTEGER,
    rsvp_message TEXT NOT NULL DEFAULT '',
    opened_at TEXT,
    responded_at TEXT,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (table_id) REFERENCES wedding_tables(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_invites_status ON invites(status);
CREATE INDEX IF NOT EXISTS idx_invites_side ON invites(side);
CREATE INDEX IF NOT EXISTS idx_invites_table ON invites(table_id);

CREATE TABLE IF NOT EXISTS invite_old_slugs (
    slug TEXT PRIMARY KEY,
    invite_id INTEGER NOT NULL,
    created_at TEXT NOT NULL,
    FOREIGN KEY (invite_id) REFERENCES invites(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS albums (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL DEFAULT '',
    visibility TEXT NOT NULL DEFAULT 'public',
    password_hash TEXT NOT NULL DEFAULT '',
    allow_guest_upload INTEGER NOT NULL DEFAULT 0,
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS photos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    album_id INTEGER NOT NULL,
    file_key TEXT NOT NULL UNIQUE,
    ext TEXT NOT NULL DEFAULT 'jpg',
    orig_name TEXT NOT NULL DEFAULT '',
    width INTEGER NOT NULL DEFAULT 0,
    height INTEGER NOT NULL DEFAULT 0,
    size_bytes INTEGER NOT NULL DEFAULT 0,
    caption TEXT NOT NULL DEFAULT '',
    status TEXT NOT NULL DEFAULT 'approved',
    source TEXT NOT NULL DEFAULT 'owner',
    guest_name TEXT NOT NULL DEFAULT '',
    uploader_ip TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL,
    FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_photos_album_status ON photos(album_id, status, sort_order, id);

CREATE TABLE IF NOT EXISTS wishes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    invite_id INTEGER,
    name TEXT NOT NULL,
    relation TEXT NOT NULL DEFAULT '',
    message TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'approved',
    ip TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL,
    updated_at TEXT,
    FOREIGN KEY (invite_id) REFERENCES invites(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_wishes_status ON wishes(status, id);

CREATE TABLE IF NOT EXISTS checklist_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category TEXT NOT NULL DEFAULT 'Chung',
    title TEXT NOT NULL,
    assignee TEXT NOT NULL DEFAULT '',
    due_date TEXT NOT NULL DEFAULT '',
    budget_planned INTEGER NOT NULL DEFAULT 0,
    budget_actual INTEGER NOT NULL DEFAULT 0,
    is_done INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS rate_events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    scope TEXT NOT NULL,
    identity TEXT NOT NULL,
    created_at INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_rate_events ON rate_events(scope, identity, created_at);
