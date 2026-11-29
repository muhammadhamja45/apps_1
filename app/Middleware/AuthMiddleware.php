<?php

declare(strict_types=1);

namespace App\Middleware;

final class AuthMiddleware
{
    public static function handle(?string $middleware): void
    {
        if ($middleware === null || $middleware === '') {
            return;
        }

        match ($middleware) {
            'guest' => self::guest(),
            'auth' => require_auth(),
            'student' => self::student(),
            'admin' => self::admin(),
            default => throw new \RuntimeException('Middleware tidak dikenal: ' . $middleware),
        };
    }

    public static function guest(): void
    {
        require_guest();
    }

    public static function student(): void
    {
        require_auth();

        if (!is_student()) {
            abort(403, 'Halaman ini khusus untuk akun mahasiswa.');
        }
    }

    public static function admin(): void
    {
        require_auth();

        if (!is_admin()) {
            abort(403, 'Halaman ini khusus untuk administrator.');
        }
    }
}
