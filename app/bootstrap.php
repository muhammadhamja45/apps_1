<?php

declare(strict_types=1);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require BASE_PATH . '/app/Helpers/functions.php';
load_env(BASE_PATH . '/.env');

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }

    $path = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

date_default_timezone_set((string) config('app.timezone', 'Asia/Jakarta'));
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', storage_path('logs/app.log'));

if (!is_dir(storage_path('logs'))) {
    @mkdir(storage_path('logs'), 0775, true);
}
