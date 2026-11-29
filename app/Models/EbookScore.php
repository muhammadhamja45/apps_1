<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class EbookScore extends Model
{
    public const DEMO_NOTE = 'Data DEMO — bukan penilaian akademik final.';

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

    public static function upsert(
        int $ebookId,
        int $criterionId,
        ?float $score,
        ?string $note,
        ?int $userId,
        bool $keepNote = false
    ): void
    {
        if ($score === null) {
            self::run(
                'DELETE FROM ebook_criterion_scores WHERE ebook_id = :ebook_id AND criterion_id = :criterion_id',
                ['ebook_id' => $ebookId, 'criterion_id' => $criterionId]
            );
            return;
        }

        $mysql = Database::isMysql();
        $incoming = $mysql ? 'incoming' : 'EXCLUDED';
        $noteUpdate = $keepNote
            ? "CASE WHEN ebook_criterion_scores.note = :demo_note AND ebook_criterion_scores.score <> {$incoming}.score
                     THEN NULL ELSE ebook_criterion_scores.note END"
            : "{$incoming}.note";
        $conflict = $mysql
            ? 'AS incoming ON DUPLICATE KEY UPDATE'
            : 'ON CONFLICT (ebook_id, criterion_id) DO UPDATE SET';
        $params = [
            'ebook_id' => $ebookId,
            'criterion_id' => $criterionId,
            'score' => $score,
            'note' => $note,
            'updated_by' => $userId,
        ];
        if ($keepNote) {
            $params['demo_note'] = self::DEMO_NOTE;
        }
        self::run(
            "INSERT INTO ebook_criterion_scores (ebook_id, criterion_id, score, note, updated_by)
             VALUES (:ebook_id, :criterion_id, :score, :note, :updated_by)
             {$conflict}
                note = {$noteUpdate},
                score = {$incoming}.score,
                updated_by = {$incoming}.updated_by",
            $params
        );
    }

    public static function saveMatrix(array $scoresByEbook, array $notesByEbook, int $userId, bool $replaceNotes = false): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            $mysql = Database::isMysql();
            if (!$mysql) {
                $db->exec('LOCK TABLE ebook_criterion_scores IN ROW EXCLUSIVE MODE');
            }
            $range = Criterion::scoreRange($mysql ? false : null);
            foreach ($scoresByEbook as $ebookId => $criterionScores) {
                foreach ($criterionScores as $criterionId => $score) {
                    if ($score !== null && ($score < $range['min'] || $score > $range['max'])) {
                        throw new \DomainException('Skala penilaian telah berubah. Periksa rentang nilai dan coba lagi.');
                    }
                    $note = $notesByEbook[$ebookId][$criterionId] ?? '';
                    self::upsert(
                        (int) $ebookId,
                        (int) $criterionId,
                        $score,
                        $note === '' ? null : $note,
                        $userId,
                        !$replaceNotes
                    );
                }
            }

            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }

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

    public static function clearDemo(): void
    {
        self::run('DELETE FROM ebook_criterion_scores WHERE note = :note', ['note' => self::DEMO_NOTE]);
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
