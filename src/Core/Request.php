<?php

declare(strict_types=1);

namespace InvitationCard\Core;

/**
 * Đóng gói dữ liệu yêu cầu HTTP đến ứng dụng.
 */
final class Request
{
    private string $method;
    private string $path;
    /** @var array<string, mixed> */
    private array $query;
    /** @var array<string, mixed> */
    private array $post;
    /** @var array<string, mixed> */
    private array $files;

    public function __construct()
    {
        $this->method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $rawUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = rawurldecode(substr($rawUri, 0, strcspn($rawUri, '?#')));
        $path = '/' . trim($path, '/');
        $this->path = $path === '/' ? '/' : rtrim($path, '/');
        $this->query = $_GET;
        $this->post = $_POST;
        $this->files = $_FILES;

        $contentType = (string) ($_SERVER['CONTENT_TYPE'] ?? '');
        if ($this->method === 'POST' && stripos($contentType, 'application/json') !== false) {
            $rawBody = (string) file_get_contents('php://input');
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $this->post = array_merge($this->post, $decoded);
            }
        }
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function isAjax(): bool
    {
        $requested = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));

        return $requested === 'xmlhttprequest' || str_contains($accept, 'application/json');
    }

    public function query(string $key, string $default = ''): string
    {
        return isset($this->query[$key]) && is_scalar($this->query[$key]) ? trim((string) $this->query[$key]) : $default;
    }

    public function input(string $key, string $default = ''): string
    {
        return isset($this->post[$key]) && is_scalar($this->post[$key]) ? trim((string) $this->post[$key]) : $default;
    }

    public function rawInput(string $key, string $default = ''): string
    {
        return isset($this->post[$key]) && is_scalar($this->post[$key]) ? (string) $this->post[$key] : $default;
    }

    /** @return array<string, mixed> */
    public function allPost(): array
    {
        return $this->post;
    }

    /** @return array<string, mixed>|null */
    public function file(string $key): ?array
    {
        return isset($this->files[$key]) && is_array($this->files[$key]) ? $this->files[$key] : null;
    }

    public function ip(): string
    {
        $remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        if (in_array($remote, ['127.0.0.1', '::1'], true)) {
            $cf = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
            if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
                return $cf;
            }
        }

        return $remote;
    }

    public function baseUrl(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost:8686');
        if (!preg_match('/^[A-Za-z0-9.\-:\[\]]+$/', $host)) {
            $host = 'localhost:8686';
        }

        return ($https ? 'https' : 'http') . '://' . $host;
    }
}
