<?php

declare(strict_types=1);

namespace App\Models;

final class TopsisCalculation extends Model
{
    public static function create(array $header, array $details): int
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            self::run(
                'INSERT INTO topsis_calculations
                    (user_id, status, interest_field, subject_ids, subject_names, criteria_snapshot,
                     weights_raw, weights_normalized, ideal_positive, ideal_negative,
                     candidate_count, excluded_count, top_ebook_id)
                 VALUES
                    (:user_id, :status, :interest_field, :subject_ids, :subject_names, :criteria_snapshot,
                     :weights_raw, :weights_normalized, :ideal_positive, :ideal_negative,
                     :candidate_count, :excluded_count, :top_ebook_id)',
                [
                    'user_id' => (int) $header['user_id'],
                    'status' => $header['status'] ?? 'completed',
                    'interest_field' => $header['interest_field'] ?? null,
                    'subject_ids' => self::json($header['subject_ids'] ?? []),
                    'subject_names' => self::json($header['subject_names'] ?? []),
                    'criteria_snapshot' => self::json($header['criteria_snapshot'] ?? []),
                    'weights_raw' => self::json($header['weights_raw'] ?? []),
                    'weights_normalized' => self::json($header['weights_normalized'] ?? []),
                    'ideal_positive' => self::json($header['ideal_positive'] ?? []),
                    'ideal_negative' => self::json($header['ideal_negative'] ?? []),
                    'candidate_count' => (int) ($header['candidate_count'] ?? 0),
                    'excluded_count' => (int) ($header['excluded_count'] ?? 0),
                    'top_ebook_id' => $header['top_ebook_id'] ?? null,
                ]
            );

            $calculationId = (int) $db->lastInsertId();

            foreach ($details as $detail) {
                self::run(
                    'INSERT INTO topsis_calculation_details
                        (calculation_id, ebook_id, rank_position, d_plus, d_minus, preference,
                         raw_scores, normalized_scores, weighted_scores)
                     VALUES
                        (:calculation_id, :ebook_id, :rank_position, :d_plus, :d_minus, :preference,
                         :raw_scores, :normalized_scores, :weighted_scores)',
                    [
                        'calculation_id' => $calculationId,
                        'ebook_id' => (int) $detail['ebook_id'],
                        'rank_position' => (int) $detail['rank_position'],
                        'd_plus' => round((float) $detail['d_plus'], 8),
                        'd_minus' => round((float) $detail['d_minus'], 8),
                        'preference' => round((float) $detail['preference'], 8),
                        'raw_scores' => self::json($detail['raw']),
                        'normalized_scores' => self::json($detail['normalized']),
                        'weighted_scores' => self::json($detail['weighted']),
                    ]
                );
            }

            $db->commit();

            return $calculationId;
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }

    public static function find(int $id): ?array
    {
        return self::row(
            'SELECT tc.*, u.name AS user_name, u.email AS user_email,
                    e.title AS top_ebook_title, e.cover_url AS top_ebook_cover
             FROM topsis_calculations tc
             JOIN users u ON u.id = tc.user_id
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             WHERE tc.id = :id',
            ['id' => $id]
        );
    }

    public static function findForUser(int $id, int $userId): ?array
    {
        return self::row(
            'SELECT tc.*, u.name AS user_name,
                    e.title AS top_ebook_title, e.cover_url AS top_ebook_cover
             FROM topsis_calculations tc
             JOIN users u ON u.id = tc.user_id
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             WHERE tc.id = :id AND tc.user_id = :user_id',
            ['id' => $id, 'user_id' => $userId]
        );
    }

    public static function details(int $calculationId): array
    {
        return self::rows(
            'SELECT d.*, e.title, e.author, e.cover_url, e.publication_year, e.source_url,
                    e.category_id, c.name AS category_name
             FROM topsis_calculation_details d
             JOIN ebooks e ON e.id = d.ebook_id
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE d.calculation_id = :calculation_id
             ORDER BY d.rank_position, d.id',
            ['calculation_id' => $calculationId]
        );
    }

    public static function topDetails(int $calculationId, int $limit = 3): array
    {
        $limit = max(1, $limit);

        return self::rows(
            'SELECT d.*, e.title, e.author, e.cover_url, e.publication_year,
                    c.name AS category_name
             FROM topsis_calculation_details d
             JOIN ebooks e ON e.id = d.ebook_id
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE d.calculation_id = :calculation_id
             ORDER BY d.rank_position, d.id
             LIMIT ' . $limit,
            ['calculation_id' => $calculationId]
        );
    }

    public static function paginateForUser(int $userId, int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            'SELECT tc.id, tc.created_at, tc.interest_field, tc.candidate_count, tc.excluded_count,
                    e.title AS top_ebook_title, e.cover_url AS top_ebook_cover
             FROM topsis_calculations tc
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             WHERE tc.user_id = :user_id
             ORDER BY tc.created_at DESC
             LIMIT ' . $limit . ' OFFSET ' . $offset,
            ['user_id' => $userId]
        );
    }

    public static function countForUser(int $userId): int
    {
        return (int) self::value(
            'SELECT COUNT(*) FROM topsis_calculations WHERE user_id = :user_id',
            ['user_id' => $userId]
        );
    }

    public static function latestForUser(int $userId): ?array
    {
        return self::row(
            'SELECT tc.*, e.title AS top_ebook_title, e.cover_url AS top_ebook_cover
             FROM topsis_calculations tc
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             WHERE tc.user_id = :user_id
             ORDER BY tc.created_at DESC
             LIMIT 1',
            ['user_id' => $userId]
        );
    }

    public static function paginateAll(string $search, int $limit, int $offset): array
    {
        $limit = max(1, $limit);
        $offset = max(0, $offset);
        $params = [];
        $where = '';

        if ($search !== '') {
            $where = 'WHERE LOWER(u.name) LIKE LOWER(:search_name) OR LOWER(u.email) LIKE LOWER(:search_email) OR LOWER(e.title) LIKE LOWER(:search_title)';
            $pattern = '%' . $search . '%';
            $params = ['search_name' => $pattern, 'search_email' => $pattern, 'search_title' => $pattern];
        }

        return self::rows(
            "SELECT tc.id, tc.created_at, tc.interest_field, tc.candidate_count, tc.excluded_count,
                    tc.user_id, u.name AS user_name, u.email AS user_email,
                    e.title AS top_ebook_title, e.cover_url AS top_ebook_cover
             FROM topsis_calculations tc
             JOIN users u ON u.id = tc.user_id
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             {$where}
             ORDER BY tc.created_at DESC
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );
    }

    public static function countAll(string $search = ''): int
    {
        $params = [];
        $where = '';

        if ($search !== '') {
            $where = 'WHERE LOWER(u.name) LIKE LOWER(:search_name) OR LOWER(u.email) LIKE LOWER(:search_email) OR LOWER(e.title) LIKE LOWER(:search_title)';
            $pattern = '%' . $search . '%';
            $params = ['search_name' => $pattern, 'search_email' => $pattern, 'search_title' => $pattern];
        }

        return (int) self::value(
            "SELECT COUNT(*)
             FROM topsis_calculations tc
             JOIN users u ON u.id = tc.user_id
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             {$where}",
            $params
        );
    }

    public static function latest(int $limit = 5): array
    {
        $limit = max(1, $limit);

        return self::rows(
            "SELECT tc.id, tc.created_at, tc.candidate_count, u.name AS user_name,
                    e.title AS top_ebook_title
             FROM topsis_calculations tc
             JOIN users u ON u.id = tc.user_id
             LEFT JOIN ebooks e ON e.id = tc.top_ebook_id
             ORDER BY tc.created_at DESC
             LIMIT {$limit}"
        );
    }

    public static function countToday(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM topsis_calculations WHERE CAST(created_at AS DATE) = CURRENT_DATE');
    }

    private static function json(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
    }
}
