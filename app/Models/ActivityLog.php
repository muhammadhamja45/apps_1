<?php

declare(strict_types=1);

namespace App\Models;

final class ActivityLog extends Model
{
    public static function recentForUser(int $userId, int $limit = 8): array
    {
        $limit = max(1, $limit);

        return self::rows(
            "SELECT *
             FROM activity_logs
             WHERE user_id = :user_id
             ORDER BY created_at DESC
             LIMIT {$limit}",
            ['user_id' => $userId]
        );
    }

    public static function recent(int $limit = 10): array
    {
        $limit = max(1, $limit);

        return self::rows(
            "SELECT a.*, u.name AS user_name, u.role AS user_role
             FROM activity_logs a
             LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.created_at DESC
             LIMIT {$limit}"
        );
    }

    public static function dailyCounts(int $days = 7): array
    {
        $days = max(1, min(90, $days));

        $rows = self::rows(
            "SELECT TO_CHAR(d.day, 'YYYY-MM-DD') AS date, COUNT(a.id) AS total
             FROM generate_series(
                    CURRENT_DATE - INTERVAL '{$days} days' + INTERVAL '1 day',
                    CURRENT_DATE,
                    INTERVAL '1 day'
                  ) AS d(day)
             LEFT JOIN activity_logs a ON a.created_at::date = d.day::date
             GROUP BY d.day
             ORDER BY d.day"
        );

        return array_map(
            static fn (array $row): array => [
                'date' => $row['date'],
                'label' => format_date_id($row['date']),
                'total' => (int) $row['total'],
            ],
            $rows
        );
    }

    public static function countAll(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM activity_logs');
    }

    public static function countToday(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM activity_logs WHERE created_at::date = CURRENT_DATE');
    }

    public static function distinctActiveStudents(int $days = 30): int
    {
        $days = max(1, $days);

        return (int) self::value(
            "SELECT COUNT(DISTINCT user_id)
             FROM activity_logs
             WHERE user_id IS NOT NULL
               AND created_at > NOW() - INTERVAL '{$days} days'"
        );
    }
}
