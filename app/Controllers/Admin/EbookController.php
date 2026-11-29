<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Subject;
use App\Services\ImportService;

final class EbookController extends BaseController
{
    public function index(): void
    {
        $filters = [
            'search' => trim((string) ($_GET['search'] ?? '')),
            'category_id' => safe_int($_GET['category'] ?? 0),
            'status' => (string) ($_GET['status'] ?? ''),
            'sort' => (string) ($_GET['sort'] ?? 'newest'),
        ];

        $page = $this->currentPage();
        $perPage = 15;
        $pagination = $this->pagination(Ebook::count($filters, true), $perPage, $page);

        $this->render('admin/ebooks/index', [
            'title' => 'Kelola E-Book',
            'pageDescription' => 'Tambah, ubah, dan kelola koleksi e-book DPR RI.',
            'ebooks' => Ebook::adminPaginate($filters, $perPage, $pagination['offset']),
            'filters' => $filters,
            'pagination' => $pagination,
            'categories' => Category::allWithCounts(),
        ], 'layouts/admin');
    }

    public function create(): void
    {
        $this->render('admin/ebooks/form', [
            'title' => 'Tambah E-Book',
            'pageDescription' => 'Tambahkan data e-book baru ke katalog.',
            'ebook' => null,
            'categories' => Category::all(),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'selectedSubjects' => [],
        ], 'layouts/admin');
    }

    public function store(): void
    {
        $data = $this->validate([
            'title' => 'required|string|max:300',
            'author' => 'max:200',
            'publisher' => 'max:200',
            'publication_year' => 'integer|min:1900|max:2100',
            'category_id' => 'integer',
            'description' => 'max:10000',
            'cover_url' => 'url',
            'source_url' => 'url',
            'page_count' => 'integer|min:1|max:100000',
            'publication_status' => 'required|in:draft,published,archived',
        ], '/admin/ebooks/create');

        $categoryId = $this->categoryId($data['category_id'] ?? null);
        $existing = Ebook::findByTitle((string) $data['title'], $data['publication_year'] ?? null);
        if ($existing !== null) {
            set_old_input($_POST);
            flash('error', 'E-book dengan judul dan tahun terbit yang sama sudah ada.');
            redirect('/admin/ebooks/create');
        }

        $ebookId = Ebook::create([
            'external_id' => null,
            'title' => $data['title'],
            'author' => $data['author'] ?? null,
            'publisher' => $data['publisher'] ?? null,
            'publication_year' => $data['publication_year'] ?? null,
            'category_id' => $categoryId,
            'description' => $data['description'] ?? null,
            'cover_url' => $data['cover_url'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'page_count' => $data['page_count'] ?? null,
            'publication_status' => $data['publication_status'],
            'is_featured' => isset($_POST['is_featured']),
        ]);

        Ebook::setSubjects($ebookId, $this->subjectIds());
        clear_old_input();
        log_activity('ebook.create', 'Menambahkan e-book: ' . $data['title'], 'ebook', $ebookId);
        flash('success', 'E-book berhasil ditambahkan.');
        redirect('/admin/ebooks');
    }

    public function edit(string $id): void
    {
        $ebook = Ebook::find((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $this->render('admin/ebooks/form', [
            'title' => 'Ubah E-Book',
            'pageDescription' => 'Perbarui data e-book dan bidang kajiannya.',
            'ebook' => $ebook,
            'categories' => Category::all(),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'selectedSubjects' => array_map(
                static fn (array $subject): int => (int) $subject['id'],
                Ebook::subjects((int) $ebook['id'])
            ),
        ], 'layouts/admin');
    }

    public function update(string $id): void
    {
        $ebook = Ebook::find((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $data = $this->validate([
            'title' => 'required|string|max:300',
            'author' => 'max:200',
            'publisher' => 'max:200',
            'publication_year' => 'integer|min:1900|max:2100',
            'category_id' => 'integer',
            'description' => 'max:10000',
            'cover_url' => 'url',
            'source_url' => 'url',
            'page_count' => 'integer|min:1|max:100000',
            'publication_status' => 'required|in:draft,published,archived',
        ], '/admin/ebooks/' . (int) $ebook['id'] . '/edit');

        $existing = Ebook::findByTitle((string) $data['title'], $data['publication_year'] ?? null, (int) $ebook['id']);
        if ($existing !== null) {
            set_old_input($_POST);
            flash('error', 'E-book lain dengan judul dan tahun terbit yang sama sudah ada.');
            redirect('/admin/ebooks/' . (int) $ebook['id'] . '/edit');
        }

        Ebook::update((int) $ebook['id'], [
            'title' => $data['title'],
            'author' => $data['author'] ?? null,
            'publisher' => $data['publisher'] ?? null,
            'publication_year' => $data['publication_year'] ?? null,
            'category_id' => $this->categoryId($data['category_id'] ?? null),
            'description' => $data['description'] ?? null,
            'cover_url' => $data['cover_url'] ?? null,
            'source_url' => $data['source_url'] ?? null,
            'page_count' => $data['page_count'] ?? null,
            'publication_status' => $data['publication_status'],
            'is_featured' => isset($_POST['is_featured']),
        ]);

        Ebook::setSubjects((int) $ebook['id'], $this->subjectIds());
        clear_old_input();
        log_activity('ebook.update', 'Memperbarui e-book: ' . $data['title'], 'ebook', (int) $ebook['id']);
        flash('success', 'Perubahan e-book berhasil disimpan.');
        redirect('/admin/ebooks');
    }

    public function destroy(string $id): void
    {
        $ebook = Ebook::find((int) $id);
        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        Ebook::delete((int) $ebook['id']);
        log_activity('ebook.delete', 'Menghapus e-book: ' . $ebook['title'], 'ebook', (int) $ebook['id']);
        flash('success', 'E-book berhasil dihapus.');
        redirect('/admin/ebooks');
    }

    public function importForm(): void
    {
        $result = $_SESSION['_import_result'] ?? null;
        unset($_SESSION['_import_result']);

        $this->render('admin/ebooks/import', [
            'title' => 'Import & Ekspor Data',
            'pageDescription' => 'Impor data e-book dari CSV atau sinkronkan data staging DPR RI.',
            'result' => is_array($result) ? $result : null,
            'showcaseCount' => (new ImportService())->showcaseCount(),
        ], 'layouts/admin');
    }

    public function import(): void
    {
        $file = $_FILES['csv'] ?? null;

        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'Pilih berkas CSV yang akan diimpor.');
            redirect('/admin/ebooks/import');
        }

        if ((int) $file['size'] <= 0 || (int) $file['size'] > (int) config('uploads.max_size')) {
            flash('error', 'Ukuran berkas melebihi batas 2 MB atau berkas kosong.');
            redirect('/admin/ebooks/import');
        }

        if (!is_uploaded_file((string) $file['tmp_name'])) {
            flash('error', 'Berkas unggahan tidak valid.');
            redirect('/admin/ebooks/import');
        }

        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if ($extension !== 'csv') {
            flash('error', 'Format berkas harus CSV.');
            redirect('/admin/ebooks/import');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file((string) $file['tmp_name']);
        if (!in_array($mime, (array) config('uploads.csv_mime'), true)) {
            flash('error', 'Jenis berkas tidak dikenali sebagai CSV.');
            redirect('/admin/ebooks/import');
        }

        try {
            $result = (new ImportService())->importCsv((string) $file['tmp_name'], (int) $this->user['id']);
            $_SESSION['_import_result'] = $result;
            log_activity('ebook.import', 'Mengimpor e-book dari CSV: ' . $file['name'], 'ebook');
            flash('success', 'Impor selesai. ' . $result['inserted'] . ' e-book ditambahkan.');
        } catch (\Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect('/admin/ebooks/import');
    }

    public function syncShowcase(): void
    {
        try {
            $result = (new ImportService())->syncShowcase((int) $this->user['id']);
            $_SESSION['_import_result'] = $result;
            log_activity('ebook.sync', 'Sinkronisasi data staging ebook_showcase');
            flash('success', 'Sinkronisasi selesai: ' . $result['inserted'] . ' baru, ' . $result['updated'] . ' diperbarui.');
        } catch (\Throwable $exception) {
            flash('error', 'Sinkronisasi gagal: ' . $exception->getMessage());
        }

        redirect('/admin/ebooks/import');
    }

    public function export(): void
    {
        $rows = Ebook::allForExport();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="katalog-ebook-dpr.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            abort(500, 'Berkas ekspor tidak dapat dibuat.');
        }

        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            'id', 'external_id', 'title', 'author', 'publisher', 'publication_year', 'category',
            'subjects', 'description', 'cover_url', 'source_url', 'page_count',
            'publication_status', 'is_featured', 'created_at',
        ], ';', '"', '');

        foreach ($rows as $row) {
            fputcsv($output, [
                $row['id'],
                $row['external_id'],
                $row['title'],
                $row['author'],
                $row['publisher'],
                $row['publication_year'],
                $row['category'],
                $row['subjects'],
                $row['description'],
                $row['cover_url'],
                $row['source_url'],
                $row['page_count'],
                $row['publication_status'],
                $row['is_featured'] ? '1' : '0',
                $row['created_at'],
            ], ';', '"', '');
        }

        fclose($output);
        exit;
    }

    public function downloadTemplate(): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="template-import-ebook.csv"');

        $output = fopen('php://output', 'wb');
        if ($output === false) {
            abort(500, 'Berkas template tidak dapat dibuat.');
        }

        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            'title', 'author', 'publisher', 'publication_year', 'category', 'subjects',
            'description', 'cover_url', 'source_url', 'page_count', 'publication_status',
        ], ';', '"', '');

        fclose($output);
        exit;
    }

    private function categoryId(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        $category = Category::find((int) $value);

        return $category !== null ? (int) $category['id'] : null;
    }

    private function subjectIds(): array
    {
        $requested = array_values(array_unique(array_filter(
            array_map('intval', (array) ($_POST['subjects'] ?? [])),
            static fn (int $id): bool => $id > 0
        )));

        if ($requested === []) {
            return [];
        }

        return array_map(
            static fn (array $subject): int => (int) $subject['id'],
            Subject::findMany($requested)
        );
    }
}
