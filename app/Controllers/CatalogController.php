<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Ebook;
use App\Models\Favorite;
use App\Models\ReadingHistory;
use App\Models\Subject;
use App\Services\RecommendationService;

final class CatalogController extends BaseController
{
    public function index(): void
    {
        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'subject_id' => safe_int($_GET['subject'] ?? 0),
            'category_id' => safe_int($_GET['category'] ?? 0),
            'year' => safe_int($_GET['year'] ?? 0),
            'sort' => (string) ($_GET['sort'] ?? 'newest'),
            'view' => ($_GET['view'] ?? 'grid') === 'list' ? 'list' : 'grid',
        ];

        $page = $this->currentPage();
        $perPage = 12;
        $pagination = $this->pagination(Ebook::count($filters), $perPage, $page);
        $ebooks = Ebook::paginate($filters, $perPage, $pagination['offset']);
        $ranking = (new RecommendationService())->current();
        $ranksByEbook = array_column($ranking['details'], null, 'ebook_id');
        foreach ($ebooks as &$ebook) {
            $ebook['topsis'] = $ranksByEbook[$ebook['id']] ?? null;
        }
        unset($ebook);

        $this->render('ebooks/index', [
            'title' => 'Jelajahi E-Book',
            'pageDescription' => 'Telusuri koleksi publikasi DPR RI berdasarkan judul, bidang kajian, kategori, dan tahun terbit.',
            'ebooks' => $ebooks,
            'filters' => $filters,
            'pagination' => $pagination,
            'categories' => Category::allWithCounts(),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'years' => Ebook::years(),
            'topDetails' => array_slice($ranking['details'], 0, 3),
        ]);
    }

    public function ranking(): void
    {
        $ranking = (new RecommendationService())->current();
        $this->render('ebooks/ranking', $ranking + [
            'title' => 'Ranking E-Book TOPSIS',
            'topDetails' => array_slice($ranking['details'], 0, 3),
        ]);
    }

    public function show(string $id): void
    {
        $ebook = Ebook::findPublished((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan atau belum dipublikasikan.');
        }

        $ebookId = (int) $ebook['id'];
        $ranking = (new RecommendationService())->current();
        $ranksByEbook = array_column($ranking['details'], null, 'ebook_id');
        $ebook['topsis'] = $ranksByEbook[$ebookId] ?? null;
        $isFavorite = false;

        if (auth_check() && is_student()) {
            ReadingHistory::log((int) $this->user['id'], $ebookId, 'view');
            log_activity('ebook.view', 'Membuka detail e-book: ' . $ebook['title'], 'ebook', $ebookId);
            $isFavorite = Favorite::isFavorite((int) $this->user['id'], $ebookId);
        }

        $this->render('ebooks/show', [
            'title' => $ebook['title'],
            'pageDescription' => excerpt($ebook['description'] ?? $ebook['title'], 160),
            'ebook' => $ebook,
            'subjects' => Ebook::subjects($ebookId),
            'isFavorite' => $isFavorite,
            'related' => Ebook::related($ebookId, 3),
        ]);
    }

    public function accessSource(string $id): void
    {
        $ebook = Ebook::findPublished((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $sourceUrl = trim((string) ($ebook['source_url'] ?? ''));
        if ($sourceUrl === '') {
            flash('error', 'Tautan sumber resmi untuk e-book ini belum tersedia.');
            redirect('/ebook/' . $ebook['id']);
        }

        if (auth_check() && is_student()) {
            ReadingHistory::log((int) $this->user['id'], (int) $ebook['id'], 'open_source');
            log_activity('ebook.access', 'Membuka sumber resmi e-book: ' . $ebook['title'], 'ebook', (int) $ebook['id']);
        }

        redirect($sourceUrl);
    }
}
