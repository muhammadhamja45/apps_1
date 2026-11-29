<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class Setting extends Model
{
    public static function all(): array
    {
        $key = Database::isMysql() ? '`key`' : 'key';
        return self::rows("SELECT {$key}, value FROM settings");
    }

    public static function scoreRangeRows(?bool $exclusive): array
    {
        $key = Database::isMysql() ? '`key`' : 'key';
        $lock = match ($exclusive) {
            true => 'FOR UPDATE',
            false => 'FOR SHARE',
            null => '',
        };
        return self::rows(
            "SELECT {$key}, value FROM settings WHERE {$key} IN ('score_min', 'score_max') ORDER BY {$key} {$lock}"
        );
    }

    public static function set(string $key, string $value, ?string $description = null): void
    {
        $sql = Database::isMysql()
            ? 'INSERT INTO settings (`key`, value, description) VALUES (:key, :value, :description) AS incoming
               ON DUPLICATE KEY UPDATE
                  value = incoming.value,
                  description = COALESCE(incoming.description, settings.description)'
            : 'INSERT INTO settings (key, value, description) VALUES (:key, :value, :description)
               ON CONFLICT (key) DO UPDATE SET
                value = EXCLUDED.value,
                description = COALESCE(EXCLUDED.description, settings.description)';
        self::run($sql, ['key' => $key, 'value' => $value, 'description' => $description]);
    }
}
