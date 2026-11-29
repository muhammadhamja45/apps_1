<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use DateTimeImmutable;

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
        $today = new DateTimeImmutable((string) self::value('SELECT CURRENT_DATE'));
        $firstDay = $today->modify('-' . ($days - 1) . ' days');
        $rows = self::rows(
            'SELECT CAST(created_at AS DATE) AS activity_day, COUNT(*) AS total
             FROM activity_logs
             WHERE created_at >= :start_at AND created_at < :end_at
             GROUP BY CAST(created_at AS DATE)',
            ['start_at' => $firstDay->format('Y-m-d'), 'end_at' => $today->modify('+1 day')->format('Y-m-d')]
        );

        $counts = array_column($rows, 'total', 'activity_day');
        $series = [];
        for ($day = $firstDay; $day <= $today; $day = $day->modify('+1 day')) {
            $date = $day->format('Y-m-d');
            $series[] = ['date' => $date, 'label' => format_date_id($date), 'total' => (int) ($counts[$date] ?? 0)];
        }
        return $series;
    }

    public static function countAll(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM activity_logs');
    }

    public static function countToday(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM activity_logs WHERE CAST(created_at AS DATE) = CURRENT_DATE');
    }

    public static function distinctActiveStudents(int $days = 30): int
    {
        $days = max(1, $days);
        $interval = Database::isMysql() ? "INTERVAL {$days} DAY" : "INTERVAL '{$days} days'";

        return (int) self::value(
            "SELECT COUNT(DISTINCT user_id)
             FROM activity_logs
             WHERE user_id IS NOT NULL
               AND created_at > NOW() - {$interval}"
        );
    }
}
