<?php

declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use App\Models\Criterion;
use App\Models\Ebook;
use App\Models\EbookScore;
use App\Models\TopsisCalculation;
use DomainException;
use Throwable;

final class RecommendationService
{
    public function readiness(): array
    {
        return $this->current(false)['readiness'];
    }

    public function current(bool $calculate = true): array
    {
        $db = Database::connection();
        $mysql = Database::isMysql();
        if ($mysql) {
            $db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
        }
        $db->beginTransaction();

        try {
            // Scores and weights must reflect the same committed database state.
            if (!$mysql) {
                $db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ READ ONLY');
            }
            $criteria = Criterion::active();
            $range = Criterion::scoreRange();
            $books = $criteria === [] ? [] : Ebook::fullyScored($range);
            $published = Ebook::countPublished();
            $weightSummary = Criterion::weightSummary();
            $weightsConfigured = $criteria !== [] && (int) $weightSummary['missing'] === 0
                && (float) $weightSummary['total_weight'] > 0;
            $readiness = [
                'criteria' => $criteria,
                'manual_criteria_count' => count($criteria),
                'published_count' => $published,
                'scored_count' => count($books),
                'missing_scores' => $published - count($books),
                'weights_configured' => $weightsConfigured,
                'missing_weights' => (int) $weightSummary['missing'],
                'can_run' => $weightsConfigured && $books !== [],
                'demo_scores' => setting_is_demo('demo_scores'),
                'demo_weights' => setting_is_demo('demo_weights'),
                'score_min' => $range['min'],
                'score_max' => $range['max'],
            ];

            $matrix = $calculate && $readiness['can_run']
                ? EbookScore::matrix(array_column($books, 'id'))
                : [];
            $db->commit();
        } catch (Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }

        $context = [
            'readiness' => $readiness,
            'criteria' => $criteria,
            'details' => [],
            'weightsRaw' => [],
            'weightsNormalized' => [],
            'idealPositive' => [],
            'idealNegative' => [],
        ];
        if ($matrix === []) {
            return $context;
        }

        $booksById = array_column($books, null, 'id');
        $alternatives = [];
        foreach ($books as $book) {
            $alternatives[] = [
                'ebook_id' => (int) $book['id'],
                'title' => $book['title'],
                'scores' => $matrix[$book['id']],
            ];
        }

        $result = (new TopsisService())->calculate($criteria, $alternatives);
        $context['criteria'] = $result['criteria'];
        $codes = array_column($result['criteria'], 'code', 'id');
        foreach ($result['criteria'] as $criterion) {
            $id = $criterion['id'];
            $code = $criterion['code'];
            $context['weightsRaw'][$code] = (float) $criterion['weight'];
            $context['weightsNormalized'][$code] = $criterion['weight_normalized'];
            $context['idealPositive'][$code] = $result['ideal_positive'][$id];
            $context['idealNegative'][$code] = $result['ideal_negative'][$id];
        }

        foreach ($result['alternatives'] as $alternative) {
            $detail = $booksById[$alternative['ebook_id']];
            $detail['ebook_id'] = $alternative['ebook_id'];
            $detail['rank_position'] = $alternative['rank'];
            $detail['d_plus'] = $alternative['d_plus'];
            $detail['d_minus'] = $alternative['d_minus'];
            $detail['preference'] = $alternative['preference'];
            foreach (['raw', 'normalized', 'weighted'] as $stage) {
                $detail[$stage] = array_combine($codes, $alternative[$stage]);
            }
            $context['details'][] = $detail;
        }

        return $context;
    }

    public function run(int $userId): int
    {
        $result = $this->current();
        $readiness = $result['readiness'];
        if ($result['criteria'] === []) {
            throw new DomainException('Kriteria TOPSIS belum tersedia. Hubungi administrator.');
        }

        if (!$readiness['weights_configured']) {
            throw new DomainException('Bobot kriteria belum dikonfigurasi lengkap oleh administrator.');
        }

        if ($result['details'] === []) {
            throw new DomainException('Belum ada e-book dengan penilaian lengkap pada seluruh kriteria aktif.');
        }

        $details = $result['details'];
        $criteria = array_map(static fn (array $criterion): array => [
            'id' => (int) $criterion['id'],
            'code' => $criterion['code'],
            'name' => $criterion['name'],
            'description' => $criterion['description'],
            'criterion_type' => $criterion['criterion_type'],
            'scoring_method' => 'admin',
            'weight' => (float) $criterion['weight'],
            'weight_normalized' => $criterion['weight_normalized'],
        ], $result['criteria']);

        return TopsisCalculation::create([
            'user_id' => $userId,
            'criteria_snapshot' => $criteria,
            'weights_raw' => $result['weightsRaw'],
            'weights_normalized' => $result['weightsNormalized'],
            'ideal_positive' => $result['idealPositive'],
            'ideal_negative' => $result['idealNegative'],
            'candidate_count' => count($details),
            'excluded_count' => $readiness['missing_scores'],
            'top_ebook_id' => $details[0]['ebook_id'],
        ], $details);
    }
}
