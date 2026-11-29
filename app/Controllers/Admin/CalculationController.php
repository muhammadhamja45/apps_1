<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TopsisCalculation;

final class CalculationController extends BaseController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = $this->currentPage();
        $perPage = 15;
        $pagination = $this->pagination(TopsisCalculation::countAll($search), $perPage, $page);

        $this->render('admin/calculations/index', [
            'title' => 'Riwayat Perhitungan TOPSIS',
            'pageDescription' => 'Seluruh perhitungan rekomendasi yang dilakukan mahasiswa.',
            'calculations' => TopsisCalculation::paginateAll($search, $perPage, $pagination['offset']),
            'search' => $search,
            'pagination' => $pagination,
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        $calculation = TopsisCalculation::find((int) $id);
        if ($calculation === null) {
            abort(404, 'Perhitungan tidak ditemukan.');
        }

        $details = TopsisCalculation::details((int) $calculation['id']);
        foreach ($details as $index => $detail) {
            $details[$index]['raw'] = json_decode_array($detail['raw_scores']);
            $details[$index]['normalized'] = json_decode_array($detail['normalized_scores']);
            $details[$index]['weighted'] = json_decode_array($detail['weighted_scores']);
            $details[$index]['preference'] = (float) $detail['preference'];
            $details[$index]['d_plus'] = (float) $detail['d_plus'];
            $details[$index]['d_minus'] = (float) $detail['d_minus'];
        }

        $this->render('admin/calculations/show', [
            'title' => 'Detail Perhitungan TOPSIS',
            'pageDescription' => 'Transparansi parameter dan tahapan perhitungan yang tersimpan.',
            'calculation' => $calculation,
            'details' => $details,
            'criteria' => json_decode_array($calculation['criteria_snapshot']),
            'weightsRaw' => json_decode_array($calculation['weights_raw']),
            'weightsNormalized' => json_decode_array($calculation['weights_normalized']),
            'idealPositive' => json_decode_array($calculation['ideal_positive']),
            'idealNegative' => json_decode_array($calculation['ideal_negative']),
            'subjectNames' => json_decode_array($calculation['subject_names']),
        ], 'layouts/admin');
    }

    public function export(string $id): void
    {
        $calculation = TopsisCalculation::find((int) $id);
        if ($calculation === null) {
            abort(404, 'Perhitungan tidak ditemukan.');
        }

        $details = TopsisCalculation::details((int) $calculation['id']);
        $criteria = json_decode_array($calculation['criteria_snapshot']);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="topsis-' . (int) $calculation['id'] . '.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            abort(500, 'Berkas ekspor tidak dapat dibuat.');
        }

        fwrite($output, "\xEF\xBB\xBF");

        $header = ['Peringkat', 'Judul E-Book', 'Nilai Preferensi (V)', 'D+', 'D-'];
        foreach ($criteria as $criterion) {
            $header[] = 'X ' . $criterion['code'];
        }
        foreach ($criteria as $criterion) {
            $header[] = 'Y ' . $criterion['code'];
        }
        fputcsv($output, $header, ';', '"', '');

        foreach ($details as $detail) {
            $raw = json_decode_array($detail['raw_scores']);
            $weighted = json_decode_array($detail['weighted_scores']);
            $row = [
                (int) $detail['rank_position'],
                $detail['title'],
                number_format((float) $detail['preference'], 6, ',', ''),
                number_format((float) $detail['d_plus'], 6, ',', ''),
                number_format((float) $detail['d_minus'], 6, ',', ''),
            ];
            foreach ($criteria as $criterion) {
                $row[] = number_format((float) ($raw[$criterion['code']] ?? 0), 6, ',', '');
            }
            foreach ($criteria as $criterion) {
                $row[] = number_format((float) ($weighted[$criterion['code']] ?? 0), 6, ',', '');
            }
            fputcsv($output, $row, ';', '"', '');
        }

        fclose($output);
        exit;
    }
}
