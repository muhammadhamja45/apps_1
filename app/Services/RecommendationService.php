<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Criterion;
use App\Models\Ebook;
use App\Models\EbookScore;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\Subject;
use App\Models\TopsisCalculation;
use DomainException;

final class RecommendationService
{
    public function readiness(): array
    {
        $criteria = Criterion::active();
        $manualCount = count(array_filter(
            $criteria,
            static fn (array $criterion): bool => $criterion['scoring_method'] === 'admin'
        ));

        $publishedCount = Ebook::countPublished();
        $scoredCount = $manualCount === 0
            ? $publishedCount
            : EbookScore::countScoredEbooks($manualCount);

        $summary = Criterion::weightSummary();
        $weightsConfigured = Criterion::weightsConfigured();

        return [
            'criteria' => $criteria,
            'manual_criteria_count' => $manualCount,
            'published_count' => $publishedCount,
            'scored_count' => $scoredCount,
            'missing_scores' => max(0, $publishedCount - $scoredCount),
            'weights_configured' => $weightsConfigured,
            'missing_weights' => (int) ($summary['missing'] ?? 0),
            'can_run' => $weightsConfigured && $scoredCount > 0 && $criteria !== [],
            'demo_scores' => setting_is_demo('demo_scores'),
            'demo_weights' => setting_is_demo('demo_weights'),
            'score_min' => (float) setting('score_min', 1),
            'score_max' => (float) setting('score_max', 5),
        ];
    }

    public function run(int $userId, string $field, array $subjectIds): int
    {
        $criteria = Criterion::active();

        if ($criteria === []) {
            throw new DomainException('Kriteria TOPSIS belum tersedia. Hubungi administrator.');
        }

        if (!Criterion::weightsConfigured()) {
            throw new DomainException('Bobot kriteria belum dikonfigurasi lengkap oleh administrator.');
        }

        $subjectIds = array_values(array_unique(array_filter(array_map('intval', $subjectIds), static fn (int $id): bool => $id > 0)));
        $subjects = Subject::findMany($subjectIds);

        if ($subjects === []) {
            throw new DomainException('Pilih minimal satu subbidang minat terlebih dahulu.');
        }

        $subjectIds = array_map(static fn (array $subject): int => (int) $subject['id'], $subjects);
        $field = trim($field);

        if ($field === '') {
            $field = (string) $subjects[0]['field'];
        }

        $availableFields = Subject::fields();
        if (!in_array($field, $availableFields, true)) {
            throw new DomainException('Bidang minat yang dipilih tidak valid.');
        }

        foreach ($subjects as $subject) {
            if ($subject['field'] !== $field) {
                throw new DomainException(
                    'Subbidang "' . $subject['name'] . '" tidak termasuk dalam bidang ' . $field . '.'
                );
            }
        }

        $candidates = Ebook::fullyScored();
        if ($candidates === []) {
            throw new DomainException(
                'Belum ada e-book dengan penilaian kriteria yang lengkap. '
                . 'Administrator perlu mengisi nilai kriteria terlebih dahulu.'
            );
        }

        $publishedCount = Ebook::countPublished();
        $ebookIds = array_map(static fn (array $ebook): int => (int) $ebook['id'], $candidates);
        $subjectMap = Ebook::subjectMap($ebookIds);
        $scoreMatrix = EbookScore::matrix($ebookIds);

        $range = Criterion::scoreRange();
        $min = (float) $range['min'];
        $max = (float) $range['max'];
        if ($max <= $min) {
            throw new DomainException('Pengaturan skala penilaian tidak valid (nilai maksimum harus lebih besar dari minimum).');
        }

        $selectedCount = count($subjectIds);
        $alternatives = [];

        foreach ($candidates as $ebook) {
            $ebookId = (int) $ebook['id'];
            $ebookSubjects = $subjectMap[$ebookId] ?? [];
            $ebookSubjectIds = array_map(static fn (array $subject): int => (int) $subject['id'], $ebookSubjects);
            $scores = [];
            $complete = true;

            foreach ($criteria as $criterion) {
                $criterionId = (int) $criterion['id'];
                $method = $criterion['scoring_method'];

                if ($method === 'interest_match') {
                    $matched = count(array_intersect($subjectIds, $ebookSubjectIds));
                    $ratio = $selectedCount > 0 ? $matched / $selectedCount : 0.0;
                    $scores[$criterionId] = round($min + (($max - $min) * $ratio), 6);
                    continue;
                }

                if ($method === 'field_match') {
                    $totalSubjects = count($ebookSubjects);
                    $matchedField = 0;
                    foreach ($ebookSubjects as $ebookSubject) {
                        if ($ebookSubject['field'] === $field) {
                            $matchedField++;
                        }
                    }
                    $ratio = $totalSubjects > 0 ? $matchedField / $totalSubjects : 0.0;
                    $scores[$criterionId] = round($min + (($max - $min) * $ratio), 6);
                    continue;
                }

                if (!isset($scoreMatrix[$ebookId][$criterionId])) {
                    $complete = false;
                    break;
                }

                $scores[$criterionId] = (float) $scoreMatrix[$ebookId][$criterionId];
            }

            if (!$complete) {
                continue;
            }

            $alternatives[] = [
                'ebook_id' => $ebookId,
                'title' => (string) $ebook['title'],
                'scores' => $scores,
            ];
        }

        if ($alternatives === []) {
            throw new DomainException(
                'Tidak ada e-book yang memiliki nilai lengkap pada seluruh kriteria. '
                . 'Lengkapi penilaian e-book di panel administrator.'
            );
        }

        $topsis = (new TopsisService())->calculate($criteria, $alternatives);
        $excludedCount = max(0, $publishedCount - count($alternatives));

        $criterionById = [];
        foreach ($topsis['criteria'] as $criterion) {
            $criterionById[(int) $criterion['id']] = $criterion;
        }

        $criteriaSnapshot = [];
        $weightsRaw = [];
        $weightsNormalized = [];

        foreach ($topsis['criteria'] as $criterion) {
            $code = (string) $criterion['code'];
            $scaleSpan = $max - $min;
            $formula = match ($criterion['scoring_method'] ?? 'admin') {
                'interest_match' => $min . ' + ' . $scaleSpan . ' × (jumlah subbidang minat yang tercakup e-book ÷ jumlah subbidang yang dipilih)',
                'field_match' => $min . ' + ' . $scaleSpan . ' × (jumlah bidang kajian e-book yang sesuai bidang minat ÷ jumlah bidang kajian e-book)',
                default => null,
            };

            $criteriaSnapshot[] = [
                'id' => (int) $criterion['id'],
                'code' => $code,
                'name' => $criterion['name'],
                'description' => $criterion['description'],
                'criterion_type' => $criterion['criterion_type'],
                'scoring_method' => $criterion['scoring_method'],
                'weight' => (float) $criterion['weight'],
                'weight_normalized' => (float) $criterion['weight_normalized'],
                'formula' => $formula,
            ];

            $weightsRaw[$code] = (float) $criterion['weight'];
            $weightsNormalized[$code] = (float) $criterion['weight_normalized'];
        }

        $idealPositive = [];
        $idealNegative = [];
        foreach ($topsis['ideal_positive'] as $criterionId => $value) {
            $code = (string) $criterionById[(int) $criterionId]['code'];
            $idealPositive[$code] = (float) $value;
            $idealNegative[$code] = (float) $topsis['ideal_negative'][$criterionId];
        }

        $details = [];
        foreach ($topsis['alternatives'] as $alternative) {
            $raw = [];
            $normalized = [];
            $weighted = [];
            foreach ($criterionById as $criterionId => $criterion) {
                $code = (string) $criterion['code'];
                $raw[$code] = (float) $alternative['raw'][$criterionId];
                $normalized[$code] = (float) $alternative['normalized'][$criterionId];
                $weighted[$code] = (float) $alternative['weighted'][$criterionId];
            }

            $details[] = [
                'ebook_id' => (int) $alternative['ebook_id'],
                'rank' => (int) $alternative['rank'],
                'd_plus' => (float) $alternative['d_plus'],
                'd_minus' => (float) $alternative['d_minus'],
                'preference' => (float) $alternative['preference'],
                'raw' => $raw,
                'normalized' => $normalized,
                'weighted' => $weighted,
            ];
        }

        $topEbookId = $details[0]['ebook_id'] ?? null;

        $calculationId = TopsisCalculation::create([
            'user_id' => $userId,
            'interest_field' => $field,
            'subject_ids' => $subjectIds,
            'subject_names' => array_map(static fn (array $subject): string => (string) $subject['name'], $subjects),
            'criteria_snapshot' => $criteriaSnapshot,
            'weights_raw' => $weightsRaw,
            'weights_normalized' => $weightsNormalized,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
            'candidate_count' => count($alternatives),
            'excluded_count' => $excludedCount,
            'top_ebook_id' => $topEbookId,
        ], $details);

        StudentInterest::setForUser($userId, $subjectIds);
        if (StudentProfile::forUser($userId) !== null) {
            StudentProfile::updateInterestField($userId, $field);
        }

        return $calculationId;
    }
}
