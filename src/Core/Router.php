<?php

declare(strict_types=1);

namespace InvitationCard\Core;

use InvitationCard\Services\TenantService;

/**
 * Bộ định tuyến HTTP hỗ trợ tham số biểu thức chính quy, kích hoạt không gian Multi-Tenant theo slug và phân biệt GET/POST.
 */
final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: array{0: class-string, 1: string}}> */
    private array $routes = [];

    /** @param array{0: class-string, 1: string} $handler */
    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /** @param array{0: class-string, 1: string} $handler */
    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /** @param array{0: class-string, 1: string} $handler */
    public function any(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
        $this->add('POST', $path, $handler);
    }

    /** @param array{0: class-string, 1: string} $handler */
    private function add(string $method, string $path, array $handler): void
    {
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[a-zA-Z0-9._-]+)', $path);
        $this->routes[] = [
            'method' => $method,
            'pattern' => '#^' . $regex . '$#u',
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        if ($method === 'HEAD') {
            $method = 'GET';
        }
        $uri = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['pattern'], $uri, $matches) === 1) {
                $params = [];
                foreach ($matches as $key => $val) {
                    if (is_string($key)) {
                        $params[$key] = $val;
                    }
                }
                if (isset($params['tenant'])) {
                    $tenantSlug = strtolower(trim((string) $params['tenant']));
                    $wedding = TenantService::findBySlug(App::get()->masterDb(), $tenantSlug);
                    if ($wedding === null) {
                        Response::notFound();
                    }
                    App::get()->activateTenant($wedding, false);
                }
                [$class, $action] = $route['handler'];
                $controller = new $class($request);
                $controller->$action($params);
                return;
            }
        }

        Response::notFound();
    }
}
