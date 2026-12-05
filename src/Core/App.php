<?php

declare(strict_types=1);

namespace InvitationCard\Core;

use InvitationCard\Services\TenantService;

/**
 * Bộ điều phối trung tâm: quản lý cấu hình, kết nối cơ sở dữ liệu (trung tâm + Multi-Tenant) và tài nguyên dùng chung.
 */
final class App
{
    private static ?self $instance = null;

    private string $basePath;
    /** @var array<string, mixed> */
    private array $config;
    private Database $masterDb;
    private Database $db;
    /** @var array<string, Database> */
    private array $tenantDbs = [];
    /** @var array<string, mixed>|null */
    private ?array $activeTenant = null;
    private bool $tenantViaSubdomain = false;
    private Session $session;

    private function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, '/\\');
        $this->loadEnv();
        $this->config = require $this->basePath . '/config/app.php';

        date_default_timezone_set((string) ($this->config['app']['timezone'] ?? 'Asia/Ho_Chi_Minh'));

        $this->masterDb = new Database($this->basePath, $this->config['db']);
        $this->masterDb->migrateAndSeed();
        $this->db = $this->masterDb;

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

    public function masterDb(): Database
    {
        return $this->masterDb;
    }

    public function db(): Database
    {
        return $this->db;
    }

    /** @return array<string, mixed>|null */
    public function activeTenant(): ?array
    {
        return $this->activeTenant;
    }

    public function tenantSlug(): string
    {
        return (string) ($this->activeTenant['slug'] ?? '');
    }

    public function tenantViaSubdomain(): bool
    {
        return $this->tenantViaSubdomain;
    }

    public function publicPrefix(): string
    {
        if ($this->activeTenant === null || $this->tenantViaSubdomain) {
            return '';
        }

        return '/w/' . rawurlencode((string) $this->activeTenant['slug']);
    }

    public function publicHomePath(): string
    {
        if ($this->activeTenant !== null) {
            return $this->tenantViaSubdomain ? '/' : '/w/' . rawurlencode((string) $this->activeTenant['slug']);
        }

        return '/thiep-cuoi';
    }

    /** @param array<string, mixed> $wedding */
    public function activateTenant(array $wedding, bool $viaSubdomain = false): void
    {
        $slug = (string) ($wedding['slug'] ?? '');
        if ($slug === '' || (int) ($wedding['is_master'] ?? 0) === 1) {
            $this->resetToMaster();
            return;
        }

        if (!isset($this->tenantDbs[$slug])) {
            $this->tenantDbs[$slug] = TenantService::ensureDatabaseReady(
                $this,
                $slug,
                (string) ($wedding['title'] ?? '')
            );
        }

        $this->db = $this->tenantDbs[$slug];
        $this->activeTenant = $wedding;
        $this->tenantViaSubdomain = $viaSubdomain;
    }

    public function resetToMaster(): void
    {
        $this->db = $this->masterDb;
        $this->activeTenant = null;
        $this->tenantViaSubdomain = false;
    }

    public function releaseTenantDb(string $slug): void
    {
        if (isset($this->tenantDbs[$slug])) {
            $this->tenantDbs[$slug]->checkpointWal();
            if ($this->db === $this->tenantDbs[$slug]) {
                $this->resetToMaster();
            }
            unset($this->tenantDbs[$slug]);
        }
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
