<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Category;
use App\Models\Criterion;
use App\Models\Ebook;
use App\Models\EbookScore;
use App\Models\Setting;
use App\Services\RecommendationService;

final class CriteriaController extends BaseController
{
    public function index(): void
    {
        $this->render('admin/criteria/index', [
            'title' => 'Kriteria & Bobot TOPSIS',
            'pageDescription' => 'Atur delapan kriteria penelitian, bobot, jenis, dan skala penilaian.',
            'criteria' => Criterion::all(),
            'weightSummary' => Criterion::weightSummary(),
            'weightsConfigured' => Criterion::weightsConfigured(),
            'weightHistory' => Criterion::weightHistory(12),
            'readiness' => (new RecommendationService())->readiness(),
            'averages' => EbookScore::averageByCriterion(),
            'scoreMin' => (float) setting('score_min', 1),
            'scoreMax' => (float) setting('score_max', 5),
            'demoScores' => setting_is_demo('demo_scores'),
            'demoWeights' => setting_is_demo('demo_weights'),
        ], 'layouts/admin');
    }

    public function updateWeights(): void
    {
        $criteria = Criterion::active();
        $inputs = (array) ($_POST['weights'] ?? []);
        $weights = [];
        $errors = [];
        $total = 0.0;

        foreach ($criteria as $criterion) {
            $id = (int) $criterion['id'];
            $raw = trim((string) ($inputs[$id] ?? ''));

            if ($raw === '' || !is_numeric($raw)) {
                $errors[] = 'Bobot ' . $criterion['code'] . ' belum diisi dengan angka.';
                continue;
            }

            $weight = round((float) $raw, 4);
            if ((float) $raw < 0 || $weight > 9999.9999) {
                $errors[] = 'Bobot ' . $criterion['code'] . ' harus berada pada rentang 0–9999,9999.';
                continue;
            }

            $weights[$id] = $weight;
            $total += $weight;
        }

        if ($errors !== []) {
            set_old_input($_POST);
            flash('error', $errors[0]);
            redirect('/admin/kriteria');
        }

        if ($total <= 0) {
            flash('error', 'Total bobot seluruh kriteria harus lebih besar dari nol.');
            redirect('/admin/kriteria');
        }

        Criterion::updateWeights($weights, (int) $this->user['id']);
        Setting::set('demo_weights', '0');
        clear_old_input();
        log_activity('criteria.weights', 'Memperbarui bobot seluruh kriteria TOPSIS');
        flash('success', 'Bobot kriteria berhasil disimpan. Total bobot: ' . format_number($total, 2) . '.');
        redirect('/admin/kriteria');
    }

    public function update(string $id): void
    {
        $criterion = Criterion::find((int) $id);
        if ($criterion === null) {
            abort(404, 'Kriteria tidak ditemukan.');
        }

        $data = $this->validate([
            'name' => 'required|string|max:160',
            'description' => 'max:2000',
            'criterion_type' => 'required|in:benefit,cost',
        ], '/admin/kriteria');

        Criterion::update(
            (int) $criterion['id'],
            (string) $data['name'],
            $data['description'] ?? null,
            (string) $data['criterion_type'],
            isset($_POST['is_active'])
        );

        clear_old_input();
        log_activity('criteria.update', 'Memperbarui kriteria ' . $criterion['code'], 'criterion', (int) $criterion['id']);
        flash('success', 'Kriteria ' . $criterion['code'] . ' berhasil diperbarui.');
        redirect('/admin/kriteria');
    }

    public function updateSettings(): void
    {
        $minRaw = trim((string) ($_POST['score_min'] ?? ''));
        $maxRaw = trim((string) ($_POST['score_max'] ?? ''));

        if (!is_numeric($minRaw) || !is_numeric($maxRaw)) {
            flash('error', 'Skala penilaian harus berupa angka.');
            redirect('/admin/kriteria');
        }

        $min = round((float) $minRaw, 2);
        $max = round((float) $maxRaw, 2);

        if ($min < 0 || $max > 100 || $min >= $max) {
            flash('error', 'Rentang skala tidak valid. Nilai minimum harus lebih kecil dari maksimum (0–100).');
            redirect('/admin/kriteria');
        }

        try {
            Criterion::updateScoreRange($min, $max);
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
            redirect('/admin/kriteria');
        }

        log_activity('criteria.settings', 'Mengubah skala penilaian menjadi ' . $min . '–' . $max);
        flash('success', 'Skala penilaian berhasil diperbarui.');
        redirect('/admin/kriteria');
    }

    public function clearDemo(): void
    {
        if (!setting_is_demo('demo_scores')) {
            flash('error', 'Tidak ada data penilaian DEMO yang perlu dihapus.');
            redirect('/admin/kriteria');
        }

        EbookScore::clearDemo();
        Setting::set('demo_scores', '0');
        Setting::set('demo_weights', '0');
        log_activity('criteria.clear_demo', 'Menghapus seluruh data penilaian DEMO');
        flash('success', 'Seluruh nilai kriteria DEMO telah dihapus. Silakan isi penilaian akademik yang sebenarnya.');
        redirect('/admin/kriteria');
    }

    public function scores(): void
    {
        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'category_id' => safe_int($_GET['category'] ?? 0),
        ];

        $page = $this->currentPage();
        $perPage = 10;
        $manualCriteria = Criterion::active();
        $pagination = $this->pagination(Ebook::count($filters), $perPage, $page);
        $ebooks = Ebook::paginate($filters, $perPage, $pagination['offset']);
        $ebookIds = array_map(static fn (array $ebook): int => (int) $ebook['id'], $ebooks);

        $this->render('admin/criteria/scores', [
            'title' => 'Penilaian E-Book',
            'pageDescription' => 'Isi nilai setiap e-book terhadap kriteria yang dinilai administrator.',
            'ebooks' => $ebooks,
            'pagination' => $pagination,
            'filters' => $filters,
            'categories' => Category::allWithCounts(),
            'manualCriteria' => $manualCriteria,
            'scoreMatrix' => EbookScore::matrix($ebookIds),
            'scoreMin' => (float) setting('score_min', 1),
            'scoreMax' => (float) setting('score_max', 5),
            'demoScores' => setting_is_demo('demo_scores'),
            'readiness' => (new RecommendationService())->readiness(),
        ], 'layouts/admin');
    }

    public function saveScores(): void
    {
        $posted = (array) ($_POST['scores'] ?? []);
        $range = Criterion::scoreRange();
        $manualIds = array_map(
            static fn (array $criterion): int => (int) $criterion['id'],
            Criterion::active()
        );

        $scoresByEbook = [];
        $error = null;

        foreach ($posted as $ebookId => $criterionScores) {
            $ebookId = (int) $ebookId;
            if (!is_array($criterionScores) || Ebook::findPublished($ebookId) === null) {
                continue;
            }

            foreach ($criterionScores as $criterionId => $rawValue) {
                $criterionId = (int) $criterionId;
                if (!in_array($criterionId, $manualIds, true)) {
                    continue;
                }

                if (is_string($rawValue) && trim($rawValue) === '') {
                    continue;
                }

                $score = $this->validatedScore($rawValue, $range);
                if ($score === null) {
                    $error = $this->scoreError($range);
                    break 2;
                }

                $scoresByEbook[$ebookId][$criterionId] = $score;
            }
        }

        if ($error !== null) {
            flash('error', $error);
            redirect_back();
        }

        if ($scoresByEbook === []) {
            flash('error', 'Tidak ada nilai yang diisi.');
            redirect_back();
        }

        try {
            EbookScore::saveMatrix($scoresByEbook, [], (int) $this->user['id']);
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
            redirect_back();
        }
        log_activity('scores.save', 'Menyimpan nilai kriteria untuk ' . count($scoresByEbook) . ' e-book');
        flash('success', count($scoresByEbook) . ' e-book berhasil diperbarui nilainya.');
        redirect_back();
    }

    public function scoreEbook(string $id): void
    {
        $ebook = Ebook::find((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $this->render('admin/criteria/score-ebook', [
            'title' => 'Penilaian E-Book',
            'pageDescription' => 'Isi nilai dan catatan dasar penilaian untuk setiap kriteria.',
            'ebook' => $ebook,
            'subjects' => Ebook::subjects((int) $ebook['id']),
            'manualCriteria' => Criterion::active(),
            'scores' => EbookScore::forEbook((int) $ebook['id']),
            'scoreMin' => (float) setting('score_min', 1),
            'scoreMax' => (float) setting('score_max', 5),
            'demoScores' => setting_is_demo('demo_scores'),
        ], 'layouts/admin');
    }

    public function saveEbookScores(string $id): void
    {
        $ebook = Ebook::find((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $range = Criterion::scoreRange();
        $postedScores = (array) ($_POST['scores'] ?? []);
        $postedNotes = (array) ($_POST['notes'] ?? []);
        $scores = [];
        $notes = [];

        foreach (Criterion::active() as $criterion) {
            $criterionId = (int) $criterion['id'];
            if (!array_key_exists($criterionId, $postedScores)) {
                continue;
            }
            $rawValue = $postedScores[$criterionId];
            $blank = is_string($rawValue) && trim($rawValue) === '';
            $score = $blank ? null : $this->validatedScore($rawValue, $range);
            if (!$blank && $score === null) {
                flash('error', $criterion['code'] . ' — ' . $this->scoreError($range));
                redirect('/admin/penilaian/' . (int) $ebook['id']);
            }
            $scores[$criterionId] = $score;
            $note = $postedNotes[$criterionId] ?? '';
            $notes[$criterionId] = is_string($note) ? mb_substr(trim($note), 0, 1000) : '';
        }

        $ebookId = (int) $ebook['id'];
        try {
            EbookScore::saveMatrix([$ebookId => $scores], [$ebookId => $notes], (int) $this->user['id'], true);
        } catch (\DomainException $exception) {
            flash('error', $exception->getMessage());
            redirect('/admin/penilaian/' . $ebookId);
        }

        log_activity('scores.save_ebook', 'Menyimpan nilai kriteria e-book: ' . $ebook['title'], 'ebook', (int) $ebook['id']);
        flash('success', 'Nilai kriteria berhasil disimpan.');
        redirect('/admin/penilaian/' . (int) $ebook['id']);
    }

    private function validatedScore(mixed $value, array $range): ?float
    {
        if (!is_numeric($value)) {
            return null;
        }

        $score = (float) $value;
        $stored = round($score, 2);
        if ($score < $range['min'] || $score > $range['max'] || $stored < $range['min'] || $stored > $range['max']) {
            return null;
        }

        return $stored;
    }

    private function scoreError(array $range): string
    {
        return 'Masukkan nilai angka dalam skala ' . $range['min'] . '–' . $range['max'] . '.';
    }
}
