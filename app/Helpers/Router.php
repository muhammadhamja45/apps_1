<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Middleware\AuthMiddleware;

final class Router
{
    public function __construct(private readonly array $routes)
    {
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = '/' . trim(rawurldecode($path), '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if (!is_array($route) || count($route) < 3) {
                continue;
            }

            [$routeMethod, $pattern, $handler] = $route;
            $middleware = $route[3] ?? null;

            if (strtoupper((string) $routeMethod) !== $method) {
                continue;
            }

            $params = $this->match((string) $pattern, $path);
            if ($params === null) {
                continue;
            }

            AuthMiddleware::handle(is_string($middleware) ? $middleware : null);

            if (!is_array($handler) || count($handler) !== 2) {
                throw new \RuntimeException('Handler rute tidak valid.');
            }

            [$class, $action] = $handler;

            if (!class_exists($class) || !method_exists($class, $action)) {
                throw new \RuntimeException('Controller atau aksi tidak ditemukan: ' . $class . '::' . $action);
            }

            $controller = new $class();
            $controller->{$action}(...array_values($params));

            return;
        }

        abort(404, 'Halaman yang Anda cari tidak ditemukan.');
    }

    /**
     * @return array<string, string>|null
     */
    private function match(string $pattern, string $path): ?array
    {
        $pattern = '/' . trim($pattern, '/');
        $regex = preg_replace_callback(
            '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
            static fn (array $matches): string => '(?P<' . $matches[1] . '>[^/]+)',
            $pattern
        );

        if ($regex === null) {
            return null;
        }

        if (preg_match('#^' . $regex . '$#u', $path, $matches) === 1) {
            return array_filter($matches, static fn ($key): bool => is_string($key), ARRAY_FILTER_USE_KEY);
        }

        return null;
    }
}
