<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class Criterion extends Model
{
    public static function all(): array
    {
        return self::rows('SELECT * FROM criteria ORDER BY sort_order, code');
    }

    public static function active(): array
    {
        return self::rows('SELECT * FROM criteria WHERE is_active = TRUE ORDER BY sort_order, code');
    }

    public static function find(int $id): ?array
    {
        return self::row('SELECT * FROM criteria WHERE id = :id', ['id' => $id]);
    }

    public static function countActive(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM criteria WHERE is_active = TRUE');
    }

    public static function weightSummary(): array
    {
        return self::row(
            "SELECT COUNT(*) AS total,
                    COUNT(*) - COUNT(weight) AS missing,
                    COALESCE(SUM(weight), 0) AS total_weight
             FROM criteria
             WHERE is_active = TRUE"
        ) ?? ['total' => 0, 'missing' => 0, 'total_weight' => 0];
    }

    public static function weightsConfigured(): bool
    {
        $summary = self::weightSummary();

        return (int) $summary['total'] > 0
            && (int) $summary['missing'] === 0
            && (float) $summary['total_weight'] > 0;
    }

    public static function updateWeights(array $weights, ?int $changedBy = null): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            foreach (self::active() as $criterion) {
                $id = (int) $criterion['id'];
                if (!array_key_exists($id, $weights)) {
                    continue;
                }

                $newWeight = round((float) $weights[$id], 4);
                if ($newWeight < 0) {
                    continue;
                }

                $oldWeight = $criterion['weight'] !== null ? (float) $criterion['weight'] : null;

                self::run(
                    'UPDATE criteria SET weight = :weight WHERE id = :id',
                    ['id' => $id, 'weight' => $newWeight]
                );

                if ($oldWeight === null || abs($oldWeight - $newWeight) > 0.00001) {
                    self::run(
                        'INSERT INTO criterion_weights (criterion_id, weight, note, changed_by)
                         VALUES (:criterion_id, :weight, :note, :changed_by)',
                        [
                            'criterion_id' => $id,
                            'weight' => $newWeight,
                            'note' => 'Pembaruan bobot melalui panel administrator',
                            'changed_by' => $changedBy,
                        ]
                    );
                }
            }

            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }

    public static function update(int $id, string $name, ?string $description, string $type, bool $isActive): void
    {
        self::run(
            'UPDATE criteria
             SET name = :name, description = :description, criterion_type = :type, is_active = :is_active
             WHERE id = :id',
            [
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'type' => $type,
                'is_active' => (int) $isActive,
            ]
        );
    }

    public static function weightHistory(int $limit = 20): array
    {
        return self::rows(
            "SELECT cw.id, c.code, c.name, cw.weight, cw.note, cw.created_at, u.name AS changed_by_name
             FROM criterion_weights cw
             JOIN criteria c ON c.id = cw.criterion_id
             LEFT JOIN users u ON u.id = cw.changed_by
             ORDER BY cw.created_at DESC
             LIMIT " . max(1, $limit)
        );
    }

    public static function scoreRange(?bool $exclusive = null): array
    {
        $values = array_column(
            Setting::scoreRangeRows($exclusive),
            'value',
            'key'
        );

        return ['min' => (float) ($values['score_min'] ?? 1), 'max' => (float) ($values['score_max'] ?? 5)];
    }

    public static function updateScoreRange(float $min, float $max): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            if (Database::isMysql()) {
                self::scoreRange(true);
            } else {
                $db->exec('LOCK TABLE ebook_criterion_scores IN SHARE MODE');
            }
            $bounds = EbookScore::bounds();
            if ($bounds !== null && ($bounds['min'] < $min || $bounds['max'] > $max)) {
                throw new \DomainException(
                    'Nilai yang tersimpan berada pada rentang ' . $bounds['min'] . '–' . $bounds['max']
                    . '. Sesuaikan nilai e-book sebelum mengubah skala.'
                );
            }

            Setting::set('score_min', (string) $min);
            Setting::set('score_max', (string) $max);
            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }
}
