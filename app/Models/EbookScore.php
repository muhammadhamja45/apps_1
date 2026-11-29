<?php

declare(strict_types=1);

namespace App\Models;

final class EbookScore extends Model
{
    public static function forEbook(int $ebookId): array
    {
        $rows = self::rows(
            'SELECT s.*, c.code, c.name AS criterion_name, c.weight, c.criterion_type
             FROM ebook_criterion_scores s
             JOIN criteria c ON c.id = s.criterion_id
             WHERE s.ebook_id = :ebook_id
             ORDER BY c.sort_order',
            ['ebook_id' => $ebookId]
        );

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['criterion_id']] = $row;
        }

        return $map;
    }

    public static function matrix(array $ebookIds): array
    {
        if ($ebookIds === []) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach (array_values($ebookIds) as $index => $ebookId) {
            $key = 'id_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = (int) $ebookId;
        }

        $rows = self::rows(
            'SELECT ebook_id, criterion_id, score, note
             FROM ebook_criterion_scores
             WHERE ebook_id IN (' . implode(', ', $placeholders) . ')',
            $params
        );

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['ebook_id']][(int) $row['criterion_id']] = (float) $row['score'];
        }

        return $map;
    }

    public static function upsert(int $ebookId, int $criterionId, ?float $score, ?string $note, ?int $userId): void
    {
        if ($score === null) {
            self::run(
                'DELETE FROM ebook_criterion_scores WHERE ebook_id = :ebook_id AND criterion_id = :criterion_id',
                ['ebook_id' => $ebookId, 'criterion_id' => $criterionId]
            );
            return;
        }

        self::run(
            'INSERT INTO ebook_criterion_scores (ebook_id, criterion_id, score, note, updated_by)
             VALUES (:ebook_id, :criterion_id, :score, :note, :updated_by)
             ON CONFLICT (ebook_id, criterion_id) DO UPDATE SET
                score = EXCLUDED.score,
                note = EXCLUDED.note,
                updated_by = EXCLUDED.updated_by',
            [
                'ebook_id' => $ebookId,
                'criterion_id' => $criterionId,
                'score' => $score,
                'note' => $note,
                'updated_by' => $userId,
            ]
        );
    }

    public static function saveMatrix(array $scoresByEbook, array $notesByEbook, int $userId): int
    {
        $saved = 0;
        $db = self::db();
        $db->beginTransaction();

        try {
            foreach ($scoresByEbook as $ebookId => $criterionScores) {
                foreach ($criterionScores as $criterionId => $score) {
                    if ($score === '' || $score === null) {
                        continue;
                    }
                    self::upsert(
                        (int) $ebookId,
                        (int) $criterionId,
                        (float) $score,
                        $notesByEbook[$ebookId][$criterionId] ?? null,
                        $userId
                    );
                    $saved++;
                }
            }

            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }

        return $saved;
    }

    public static function countScoredEbooks(int $manualCriteriaCount): int
    {
        if ($manualCriteriaCount === 0) {
            return 0;
        }

        return (int) self::value(
            "SELECT COUNT(*) FROM (
                SELECT s.ebook_id
                FROM ebook_criterion_scores s
                JOIN criteria cr ON cr.id = s.criterion_id
                JOIN ebooks e ON e.id = s.ebook_id
                WHERE cr.scoring_method = 'admin' AND cr.is_active
                  AND e.publication_status = 'published'
                GROUP BY s.ebook_id
                HAVING COUNT(DISTINCT s.criterion_id) >= :required
             ) scored",
            ['required' => $manualCriteriaCount]
        );
    }

    public static function countRows(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM ebook_criterion_scores');
    }

    public static function bounds(): ?array
    {
        $row = self::row('SELECT MIN(score) AS minimum, MAX(score) AS maximum FROM ebook_criterion_scores');

        if ($row === null || $row['minimum'] === null) {
            return null;
        }

        return ['min' => (float) $row['minimum'], 'max' => (float) $row['maximum']];
    }

    public static function deleteAll(): void
    {
        self::run('DELETE FROM ebook_criterion_scores');
    }

    public static function averageByCriterion(): array
    {
        return self::rows(
            'SELECT c.code, c.name, ROUND(AVG(s.score), 2) AS average, COUNT(s.id) AS total
             FROM criteria c
             LEFT JOIN ebook_criterion_scores s ON s.criterion_id = c.id
             WHERE c.is_active = TRUE
             GROUP BY c.id
             ORDER BY c.sort_order'
        );
    }
}
