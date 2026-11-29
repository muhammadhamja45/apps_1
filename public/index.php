<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

set_exception_handler(static function (Throwable $exception): void {
    error_log(sprintf(
        "[%s] %s: %s in %s:%d\n%s",
        date('Y-m-d H:i:s'),
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine(),
        $exception->getTraceAsString()
    ));

    abort(500);
});

$secureCookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_name((string) config('session.name', 'pustakadpr_session'));
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self'; font-src 'self'; connect-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header_remove('X-Powered-By');

$sessionLifetime = (int) config('session.lifetime', 120) * 60;

if (isset($_SESSION['user_id'])) {
    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && time() - $lastActivity > $sessionLifetime) {
        logout_user();
        flash('error', 'Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
    } else {
        $_SESSION['last_activity'] = time();
        $lastRegeneration = (int) ($_SESSION['last_regeneration'] ?? 0);
        if ($lastRegeneration > 0 && time() - $lastRegeneration > 1800) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !verify_csrf()) {
    abort(419);
}

$router = new App\Helpers\Router(require BASE_PATH . '/routes/web.php');
$router->dispatch(
    (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'),
    (string) ($_SERVER['REQUEST_URI'] ?? '/')
);
