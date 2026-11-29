<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class Favorite extends Model
{
    public static function isFavorite(int $userId, int $ebookId): bool
    {
        return (int) self::value(
            'SELECT COUNT(*) FROM favorites WHERE user_id = :user_id AND ebook_id = :ebook_id',
            ['user_id' => $userId, 'ebook_id' => $ebookId]
        ) > 0;
    }

    public static function toggle(int $userId, int $ebookId): bool
    {
        if (self::isFavorite($userId, $ebookId)) {
            self::run(
                'DELETE FROM favorites WHERE user_id = :user_id AND ebook_id = :ebook_id',
                ['user_id' => $userId, 'ebook_id' => $ebookId]
            );
            return false;
        }

        $conflict = Database::isMysql() ? 'ON DUPLICATE KEY UPDATE id = id' : 'ON CONFLICT DO NOTHING';
        self::run(
            "INSERT INTO favorites (user_id, ebook_id) VALUES (:user_id, :ebook_id) {$conflict}",
            ['user_id' => $userId, 'ebook_id' => $ebookId]
        );

        return true;
    }

    public static function paginateForUser(int $userId, int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            "SELECT e.*, c.name AS category_name, f.created_at AS favorited_at
             FROM favorites f
             JOIN ebooks e ON e.id = f.ebook_id
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE f.user_id = :user_id AND e.publication_status = 'published'
             ORDER BY f.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            ['user_id' => $userId]
        );
    }

    public static function countForUser(int $userId): int
    {
        return (int) self::value(
            "SELECT COUNT(*)
             FROM favorites f
             JOIN ebooks e ON e.id = f.ebook_id
             WHERE f.user_id = :user_id AND e.publication_status = 'published'",
            ['user_id' => $userId]
        );
    }
}
