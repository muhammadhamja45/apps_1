<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/bootstrap.php';

use App\Config\Database;

if (PHP_SAPI !== 'cli') {
    exit;
}

try {
    $db = Database::connection();
    foreach (glob(__DIR__ . '/migrations/*') ?: [] as $path) {
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        if ($extension === 'php') {
            $migration = require $path;
            $migration($db);
        } elseif ($extension === 'sql') {
            $sql = file_get_contents($path);
            if ($sql === false) {
                throw new RuntimeException('Berkas migrasi tidak dapat dibaca: ' . basename($path));
            }
            $db->exec($sql);
        } else {
            continue;
        }
        echo 'Migrasi diterapkan: ' . basename($path) . PHP_EOL;
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migrasi gagal: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
