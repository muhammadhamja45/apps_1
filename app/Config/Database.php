<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        try {
            self::$connection = self::connect((string) config('db.database'));
        } catch (PDOException $exception) {
            throw new RuntimeException('Koneksi database gagal. Periksa konfigurasi .env.', 0, $exception);
        }

        return self::$connection;
    }

    public static function isMysql(): bool
    {
        return config('db.driver') === 'mysql';
    }

    public static function connect(?string $database): PDO
    {
        $config = config('db');
        $driver = $config['driver'];
        if (!in_array($driver, ['mysql', 'pgsql'], true)) {
            throw new RuntimeException('DB_DRIVER harus mysql atau pgsql.');
        }
        if (!in_array($driver, PDO::getAvailableDrivers(), true)) {
            throw new RuntimeException('Ekstensi PHP pdo_' . $driver . ' belum aktif.');
        }

        $dsn = sprintf('%s:host=%s;port=%d', $driver, $config['host'], $config['port']);
        $dsn .= $database === null ? '' : ';dbname=' . $database;
        $dsn .= self::isMysql() ? ';charset=utf8mb4' : '';
        $connection = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);

        if (self::isMysql()) {
            $connection->exec('SET SESSION time_zone = ' . $connection->quote(date('P')));
        } else {
            $connection->exec("SET client_encoding = 'UTF8'");
        }
        return $connection;
    }

    public static function reset(): void
    {
        self::$connection = null;
    }
}
