<?php

declare(strict_types=1);

namespace InvitationCard\Core;

use PDO;
use PDOStatement;

/**
 * Lớp bao bọc PDO hỗ trợ SQLite 3 (mặc định) và MySQL, kèm cơ chế tự động áp dụng migration.
 */
final class Database
{
    private PDO $pdo;
    private string $basePath;
    private string $driver;
    private string $sqlitePath = '';

    /** @param array<string, mixed> $config */
    public function __construct(string $basePath, array $config)
    {
        $this->basePath = rtrim($basePath, '/\\');
        $this->driver = strtolower((string) ($config['driver'] ?? 'sqlite'));

        if ($this->driver === 'mysql') {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                (string) ($config['host'] ?? '127.0.0.1'),
                (int) ($config['port'] ?? 3306),
                (string) ($config['name'] ?? 'invitation_card')
            );
            $this->pdo = new PDO($dsn, (string) ($config['user'] ?? ''), (string) ($config['pass'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            return;
        }

        $rel = (string) ($config['sqlite_path'] ?? 'storage/database/invitation_card.db');
        $this->sqlitePath = str_starts_with($rel, '/') ? $rel : $this->basePath . '/' . ltrim($rel, '/');
        $dir = dirname($this->sqlitePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        $this->pdo = new PDO('sqlite:' . $this->sqlitePath, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $this->pdo->exec('PRAGMA journal_mode = WAL');
        $this->pdo->exec('PRAGMA foreign_keys = ON');
        $this->pdo->exec('PRAGMA busy_timeout = 5000');
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function driver(): string
    {
        return $this->driver;
    }

    public function sqlitePath(): string
    {
        return $this->sqlitePath;
    }

    public function migrateAndSeed(): void
    {
        $this->migrateOnly();

        $seedFile = $this->basePath . '/database/seed.php';
        if (is_file($seedFile)) {
            $seeder = require $seedFile;
            if (is_callable($seeder)) {
                $seeder($this);
            }
        }
    }

    public function migrateOnly(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS app_migrations (name TEXT PRIMARY KEY, applied_at TEXT NOT NULL)');
        $applied = $this->pdo->query('SELECT name FROM app_migrations')->fetchAll(PDO::FETCH_COLUMN);
        $done = array_flip(is_array($applied) ? $applied : []);

        $files = glob($this->basePath . '/database/migrations/*.sql') ?: [];
        sort($files, SORT_STRING);

        foreach ($files as $file) {
            $name = basename($file);
            if (isset($done[$name])) {
                continue;
            }

            $sql = (string) file_get_contents($file);
            if ($this->driver === 'mysql') {
                $sql = str_replace('INTEGER PRIMARY KEY AUTOINCREMENT', 'INT PRIMARY KEY AUTO_INCREMENT', $sql);
            }

            $this->pdo->beginTransaction();
            try {
                foreach ($this->splitStatements($sql) as $statement) {
                    $this->pdo->exec($statement);
                }
                $stmt = $this->pdo->prepare('INSERT INTO app_migrations (name, applied_at) VALUES (?, ?)');
                $stmt->execute([$name, date('Y-m-d H:i:s')]);
                $this->pdo->commit();
            } catch (\Throwable $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                throw $e;
            }
        }
    }

    public function checkpointWal(): void
    {
        if ($this->driver === 'sqlite') {
            try {
                $this->pdo->exec('PRAGMA wal_checkpoint(TRUNCATE)');
            } catch (\Throwable) {
                // Bỏ qua nếu đang không ở chế độ WAL
            }
        }
    }

    /** @param array<int, mixed> $params */
    public function execute(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /**
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $row = $this->execute($sql, $params)->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->execute($sql, $params)->fetchAll();
    }

    /** @param array<int, mixed> $params */
    public function fetchColumn(string $sql, array $params = []): mixed
    {
        return $this->execute($sql, $params)->fetchColumn();
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    /** @return array<int, string> */
    private function splitStatements(string $sql): array
    {
        $lines = preg_split('/\R/', $sql) ?: [];
        $clean = [];
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '--')) {
                continue;
            }
            $clean[] = $line;
        }
        $joined = implode("\n", $clean);
        $parts = explode(';', $joined);
        $out = [];
        foreach ($parts as $part) {
            $stmt = trim($part);
            if ($stmt !== '') {
                $out[] = $stmt;
            }
        }

        return $out;
    }
}
