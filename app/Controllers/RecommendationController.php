<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\Subject;
use App\Models\TopsisCalculation;
use App\Services\RecommendationService;
use DomainException;
use InvalidArgumentException;

final class RecommendationController extends BaseController
{
    public function index(): void
    {
        $userId = (int) $this->user['id'];
        $service = new RecommendationService();

        $readiness = $service->readiness();
        $latestCalculation = TopsisCalculation::latestForUser($userId);
        $topDetails = $latestCalculation !== null
            ? TopsisCalculation::topDetails((int) $latestCalculation['id'], 3)
            : [];

        $this->render('recommendations/index', [
            'title' => 'Rekomendasi E-Book',
            'pageDescription' => 'Dapatkan rekomendasi e-book DPR RI berdasarkan minat akademik Anda dengan metode TOPSIS.',
            'readiness' => $readiness,
            'profile' => StudentProfile::forUser($userId),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'fields' => Subject::fields(),
            'interestIds' => StudentInterest::idsForUser($userId),
            'latestCalculation' => $latestCalculation,
            'topDetails' => $topDetails,
        ]);
    }

    public function run(): void
    {
        $userId = (int) $this->user['id'];
        $field = trim((string) ($_POST['interest_field'] ?? ''));
        $subjectIds = array_values(array_unique(array_filter(
            array_map('intval', (array) ($_POST['subjects'] ?? [])),
            static fn (int $id): bool => $id > 0
        )));

        if ($field === '' || $subjectIds === []) {
            set_old_input($_POST);
            flash('error', 'Pilih bidang dan minimal satu subbidang minat sebelum menjalankan rekomendasi.');
            redirect('/rekomendasi');
        }

        try {
            $calculationId = (new RecommendationService())->run($userId, $field, $subjectIds);
        } catch (DomainException | InvalidArgumentException $exception) {
            set_old_input($_POST);
            flash('error', $exception->getMessage());
            redirect('/rekomendasi');
        } catch (\Throwable $exception) {
            error_log('Rekomendasi gagal: ' . $exception->getMessage());
            flash('error', 'Perhitungan rekomendasi belum dapat diproses. Silakan coba kembali.');
            redirect('/rekomendasi');
        }

        clear_old_input();
        log_activity(
            'topsis.run',
            'Menjalankan perhitungan TOPSIS untuk bidang ' . $field,
            'topsis_calculation',
            $calculationId
        );

        flash('success', 'Perhitungan TOPSIS berhasil diselesaikan.');
        redirect('/rekomendasi/' . $calculationId);
    }

    public function show(string $id): void
    {
        $calculation = TopsisCalculation::findForUser((int) $id, (int) $this->user['id']);
        if ($calculation === null) {
            abort(404, 'Hasil perhitungan tidak ditemukan.');
        }

        $context = $this->calculationContext($calculation);

        $this->render('recommendations/result', array_merge($context, [
            'title' => 'Hasil Rekomendasi',
            'pageDescription' => 'Peringkat rekomendasi e-book berdasarkan perhitungan TOPSIS.',
        ]));
    }

    public function detail(string $id): void
    {
        $calculation = TopsisCalculation::findForUser((int) $id, (int) $this->user['id']);
        if ($calculation === null) {
            abort(404, 'Hasil perhitungan tidak ditemukan.');
        }

        $context = $this->calculationContext($calculation);

        $this->render('recommendations/show', array_merge($context, [
            'title' => 'Detail Perhitungan TOPSIS',
            'pageDescription' => 'Transparansi seluruh tahapan perhitungan TOPSIS yang digunakan.',
        ]));
    }

    public function history(): void
    {
        $userId = (int) $this->user['id'];
        $page = $this->currentPage();
        $perPage = 10;
        $pagination = $this->pagination(TopsisCalculation::countForUser($userId), $perPage, $page);

        $this->render('recommendations/history', [
            'title' => 'Riwayat Rekomendasi',
            'pageDescription' => 'Daftar perhitungan rekomendasi TOPSIS yang pernah Anda jalankan.',
            'calculations' => TopsisCalculation::paginateForUser($userId, $perPage, $pagination['offset']),
            'pagination' => $pagination,
        ]);
    }

    public function export(string $id): void
    {
        $calculation = TopsisCalculation::findForUser((int) $id, (int) $this->user['id']);
        if ($calculation === null) {
            abort(404, 'Hasil perhitungan tidak ditemukan.');
        }

        $details = TopsisCalculation::details((int) $calculation['id']);
        $criteria = json_decode_array($calculation['criteria_snapshot']);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="hasil-topsis-' . (int) $calculation['id'] . '.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            abort(500, 'Berkas ekspor tidak dapat dibuat.');
        }

        fwrite($output, "\xEF\xBB\xBF");

        $header = ['Peringkat', 'Judul E-Book', 'Nilai Preferensi (V)', 'D+', 'D-'];
        foreach ($criteria as $criterion) {
            $header[] = 'Nilai X ' . $criterion['code'];
        }
        foreach ($criteria as $criterion) {
            $header[] = 'Nilai Y ' . $criterion['code'];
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

    private function calculationContext(array $calculation): array
    {
        $details = TopsisCalculation::details((int) $calculation['id']);

        foreach ($details as $index => $detail) {
            $details[$index]['raw'] = json_decode_array($detail['raw_scores']);
            $details[$index]['normalized'] = json_decode_array($detail['normalized_scores']);
            $details[$index]['weighted'] = json_decode_array($detail['weighted_scores']);
            $details[$index]['preference'] = (float) $detail['preference'];
            $details[$index]['d_plus'] = (float) $detail['d_plus'];
            $details[$index]['d_minus'] = (float) $detail['d_minus'];
        }

        return [
            'calculation' => $calculation,
            'details' => $details,
            'criteria' => json_decode_array($calculation['criteria_snapshot']),
            'weightsRaw' => json_decode_array($calculation['weights_raw']),
            'weightsNormalized' => json_decode_array($calculation['weights_normalized']),
            'idealPositive' => json_decode_array($calculation['ideal_positive']),
            'idealNegative' => json_decode_array($calculation['ideal_negative']),
            'subjectNames' => json_decode_array($calculation['subject_names']),
        ];
    }
}
