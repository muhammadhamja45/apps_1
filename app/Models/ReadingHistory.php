<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class ReadingHistory extends Model
{
    public static function log(int $userId, int $ebookId, string $type = 'view'): void
    {
        if ($type === 'view') {
            $interval = Database::isMysql() ? 'INTERVAL 60 MINUTE' : "INTERVAL '60 minutes'";
            self::run(
                "INSERT INTO reading_histories (user_id, ebook_id, activity_type)
                 SELECT :user_id, :ebook_id, 'view'
                 WHERE NOT EXISTS (
                    SELECT 1 FROM reading_histories
                    WHERE user_id = :check_user_id AND ebook_id = :check_ebook_id
                      AND activity_type = 'view'
                      AND created_at > NOW() - {$interval}
                 )",
                [
                    'user_id' => $userId,
                    'ebook_id' => $ebookId,
                    'check_user_id' => $userId,
                    'check_ebook_id' => $ebookId,
                ]
            );
            return;
        }

        self::run(
            'INSERT INTO reading_histories (user_id, ebook_id, activity_type)
             VALUES (:user_id, :ebook_id, :activity_type)',
            ['user_id' => $userId, 'ebook_id' => $ebookId, 'activity_type' => $type]
        );
    }

    public static function paginateForUser(int $userId, int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            "SELECT rh.id, rh.activity_type, rh.created_at,
                    e.id AS ebook_id, e.title, e.cover_url, e.publication_year, e.author,
                    c.name AS category_name
             FROM reading_histories rh
             JOIN ebooks e ON e.id = rh.ebook_id
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE rh.user_id = :user_id
             ORDER BY rh.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            ['user_id' => $userId]
        );
    }

    public static function countForUser(int $userId): int
    {
        return (int) self::value('SELECT COUNT(*) FROM reading_histories WHERE user_id = :user_id', ['user_id' => $userId]);
    }
}
