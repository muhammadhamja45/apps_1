<?php

declare(strict_types=1);

namespace App\Models;

final class Setting extends Model
{
    public static function set(string $key, string $value, ?string $description = null): void
    {
        self::run(
            'INSERT INTO settings (key, value, description) VALUES (:key, :value, :description)
             ON CONFLICT (key) DO UPDATE SET
                value = EXCLUDED.value,
                description = COALESCE(EXCLUDED.description, settings.description)',
            ['key' => $key, 'value' => $value, 'description' => $description]
        );
    }
}
