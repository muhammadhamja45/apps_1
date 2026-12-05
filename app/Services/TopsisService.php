<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

final class TopsisService
{
    /**
     * Menjalankan seluruh tahapan TOPSIS.
     *
     * @param array $criteria Daftar kriteria: id, code, name, criterion_type, weight.
     * @param array $alternatives Daftar alternatif: ebook_id, title, scores (criterion_id => nilai).
     */
    public function calculate(array $criteria, array $alternatives): array
    {
        if ($criteria === []) {
            throw new InvalidArgumentException('Kriteria TOPSIS belum tersedia.');
        }

        if ($alternatives === []) {
            throw new InvalidArgumentException('Tidak ada alternatif e-book yang dapat dihitung.');
        }

        $totalWeight = 0.0;
        $criteriaById = [];

        foreach ($criteria as $criterion) {
            $id = (int) ($criterion['id'] ?? 0);
            $weight = $criterion['weight'] ?? null;

            if ($id <= 0 || empty($criterion['code'])) {
                throw new InvalidArgumentException('Data kriteria tidak lengkap.');
            }

            if (!in_array($criterion['criterion_type'] ?? null, ['benefit', 'cost'], true)) {
                throw new InvalidArgumentException('Jenis kriteria ' . $criterion['code'] . ' harus benefit atau cost.');
            }

            if ($weight === null || !is_numeric($weight)) {
                throw new InvalidArgumentException('Bobot kriteria ' . $criterion['code'] . ' belum diatur.');
            }

            $weight = (float) $weight;
            if ($weight < 0) {
                throw new InvalidArgumentException('Bobot kriteria ' . $criterion['code'] . ' tidak boleh negatif.');
            }

            $totalWeight += $weight;
            $criteriaById[$id] = $criterion;
        }

        if ($totalWeight <= 0) {
            throw new InvalidArgumentException('Total bobot kriteria harus lebih besar dari nol.');
        }

        foreach ($criteriaById as $id => $criterion) {
            $criteriaById[$id]['weight_normalized'] = (float) $criterion['weight'] / $totalWeight;
        }

        $criteriaIds = array_keys($criteriaById);
        $m = count($alternatives);
        $n = count($criteriaIds);

        if ($n === 0) {
            throw new InvalidArgumentException('Kriteria aktif tidak ditemukan.');
        }

        // Matriks keputusan X
        $matrix = [];
        foreach ($alternatives as $index => $alternative) {
            $scores = $alternative['scores'] ?? [];

            foreach ($criteriaIds as $criterionId) {
                if (!array_key_exists($criterionId, $scores) || !is_numeric($scores[$criterionId])) {
                    throw new InvalidArgumentException(
                        'Nilai kriteria ' . $criteriaById[$criterionId]['code']
                        . ' untuk e-book "' . ($alternative['title'] ?? 'tanpa judul') . '" belum lengkap.'
                    );
                }

                $value = (float) $scores[$criterionId];
                if ($value < 0) {
                    throw new InvalidArgumentException('Nilai kriteria tidak boleh negatif.');
                }

                $matrix[$index][$criterionId] = $value;
            }
        }

        // Normalisasi Euclidean: r_ij = x_ij / sqrt(sum(x_ij^2))
        $sumSquares = array_fill_keys($criteriaIds, 0.0);
        foreach ($matrix as $row) {
            foreach ($criteriaIds as $criterionId) {
                $sumSquares[$criterionId] += $row[$criterionId] ** 2;
            }
        }

        $normalized = [];
        foreach ($matrix as $index => $row) {
            foreach ($criteriaIds as $criterionId) {
                $denominator = sqrt($sumSquares[$criterionId]);
                $normalized[$index][$criterionId] = $denominator > 0 ? $row[$criterionId] / $denominator : 0.0;
            }
        }

        // Matriks ternormalisasi terbobot: y_ij = w_j × r_ij
        $weighted = [];
        foreach ($normalized as $index => $row) {
            foreach ($criteriaIds as $criterionId) {
                $weighted[$index][$criterionId] = $criteriaById[$criterionId]['weight_normalized'] * $row[$criterionId];
            }
        }

        // Solusi ideal positif (A+) dan negatif (A-)
        $idealPositive = [];
        $idealNegative = [];

        foreach ($criteriaIds as $criterionId) {
            $column = array_column($weighted, $criterionId);
            $max = max($column);
            $min = min($column);
            $isBenefit = $criteriaById[$criterionId]['criterion_type'] === 'benefit';

            $idealPositive[$criterionId] = $isBenefit ? $max : $min;
            $idealNegative[$criterionId] = $isBenefit ? $min : $max;
        }

        // Jarak Euclidean terhadap solusi ideal
        $results = [];
        foreach ($alternatives as $index => $alternative) {
            $dPlus = 0.0;
            $dMinus = 0.0;

            foreach ($criteriaIds as $criterionId) {
                $dPlus += ($weighted[$index][$criterionId] - $idealPositive[$criterionId]) ** 2;
                $dMinus += ($weighted[$index][$criterionId] - $idealNegative[$criterionId]) ** 2;
            }

            $dPlus = sqrt($dPlus);
            $dMinus = sqrt($dMinus);
            $denominator = $dPlus + $dMinus;

            // Nilai preferensi V_i = D_i- / (D_i+ + D_i-)
            $preference = $denominator > 0 ? $dMinus / $denominator : 0.0;

            $results[] = [
                'ebook_id' => (int) ($alternative['ebook_id'] ?? 0),
                'title' => (string) ($alternative['title'] ?? ''),
                'raw' => $matrix[$index],
                'normalized' => $normalized[$index],
                'weighted' => $weighted[$index],
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'preference' => $preference,
            ];
        }

        // Ranking: nilai preferensi tertinggi menempati peringkat pertama.
        usort($results, static function (array $a, array $b): int {
            $comparison = $b['preference'] <=> $a['preference'];
            if ($comparison !== 0) {
                return $comparison;
            }

            $titleComparison = strcasecmp($a['title'], $b['title']);
            if ($titleComparison !== 0) {
                return $titleComparison;
            }

            return $a['ebook_id'] <=> $b['ebook_id'];
        });

        $rank = 1;
        foreach ($results as $index => $result) {
            if ($index > 0 && $result['preference'] !== $results[$index - 1]['preference']) {
                $rank = $index + 1;
            }
            $results[$index]['rank'] = $rank;
        }

        return [
            'criteria' => array_values($criteriaById),
            'alternatives' => $results,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
            'total_weight' => $totalWeight,
            'alternative_count' => $m,
            'criterion_count' => $n,
        ];
    }
}
