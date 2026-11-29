<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Config\Database;

if (PHP_SAPI !== 'cli') {
    exit;
}

try {
    $db = Database::connection();
    foreach (glob(__DIR__ . '/migrations/*.sql') ?: [] as $path) {
        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new RuntimeException('Berkas migrasi tidak dapat dibaca: ' . basename($path));
        }
        $db->exec($sql);
        echo 'Migrasi diterapkan: ' . basename($path) . PHP_EOL;
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migrasi gagal: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
