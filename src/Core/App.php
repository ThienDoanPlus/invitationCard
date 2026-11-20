<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Bộ điều phối trung tâm: quản lý cấu hình, kết nối cơ sở dữ liệu và tài nguyên dùng chung.
 */
final class App
{
    private static ?self $instance = null;

    private string $basePath;
    /** @var array<string, mixed> */
    private array $config;
    private Database $db;
    private Session $session;

    private function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, '/\\');
        $this->loadEnv();
        $this->config = require $this->basePath . '/config/app.php';

        date_default_timezone_set((string) ($this->config['app']['timezone'] ?? 'Asia/Ho_Chi_Minh'));

        $this->db = new Database($this->basePath, $this->config['db']);
        $this->db->migrateAndSeed();

        $this->session = new Session($this->basePath, $this->config['app']);
    }

    public static function boot(string $basePath): self
    {
        if (self::$instance === null) {
            self::$instance = new self($basePath);
        }

        return self::$instance;
    }

    public static function get(): self
    {
        if (self::$instance === null) {
            throw new \RuntimeException('Ứng dụng chưa được khởi tạo.');
        }

        return self::$instance;
    }

    public function basePath(string $relative = ''): string
    {
        return $relative === '' ? $this->basePath : $this->basePath . '/' . ltrim($relative, '/');
    }

    /** @return mixed */
    public function config(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->config;
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public function db(): Database
    {
        return $this->db;
    }

    public function session(): Session
    {
        return $this->session;
    }

    private function loadEnv(): void
    {
        $envFile = $this->basePath . '/.env';
        if (!is_file($envFile) || !is_readable($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines)) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$name, $val] = explode('=', $trimmed, 2);
            $name = trim($name);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            if ($name !== '' && getenv($name) === false) {
                putenv($name . '=' . $val);
                $_ENV[$name] = $val;
            }
        }
    }
}
