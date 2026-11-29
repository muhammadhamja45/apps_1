<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

abstract class Model
{
    protected static function db(): PDO
    {
        return Database::connection();
    }

    protected static function rows(string $sql, array $params = []): array
    {
        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    protected static function row(string $sql, array $params = []): ?array
    {
        $statement = self::db()->prepare($sql);
        $statement->execute($params);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    protected static function value(string $sql, array $params = []): mixed
    {
        $statement = self::db()->prepare($sql);
        $statement->execute($params);
        $value = $statement->fetchColumn();

        return $value === false ? null : $value;
    }

    protected static function run(string $sql, array $params = []): int
    {
        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount();
    }
}
