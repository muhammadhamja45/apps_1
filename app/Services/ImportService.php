<?php

declare(strict_types=1);

namespace App\Services;

use App\Config\Database;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Subject;
use RuntimeException;
use Throwable;

final class ImportService
{
    private string $showcaseTable = 'ebook_showcase';

    public function showcaseCount(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM ebook_showcase')->fetchColumn();
    }

    /**
     * Memuat ulang tabel staging ebook_showcase dari berkas SQL sumber.
     */
    public function applyDataFile(string $path, bool $temporary = false): int
    {
        if (!is_file($path)) {
            throw new RuntimeException('Berkas data tidak ditemukan: ' . $path);
        }

        $sql = file_get_contents($path);
        if ($sql === false || trim($sql) === '') {
            throw new RuntimeException('Berkas data kosong atau tidak dapat dibaca.');
        }

        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql) ?? $sql;
        $mysql = Database::isMysql();
        $table = $mysql && $temporary ? 'ebook_showcase_import' : 'ebook_showcase';
        if ($mysql) {
            $sql = preg_replace_callback(
                "/'(\d{4}-\d{2}-\d{2})[ T](\d{2}:\d{2}:\d{2}(?:\.\d{1,6})?)'::timestamp\b/i",
                static fn (array $parts): string => "'{$parts[1]} {$parts[2]}'",
                $sql
            ) ?? $sql;
            if ($temporary) {
                $sql = preg_replace('/^([ \t]*INSERT\s+INTO\s+)ebook_showcase\b/im', '$1' . $table, $sql) ?? $sql;
            }
        }
        $database = Database::connection();
        $database->beginTransaction();
        try {
            if ($temporary) {
                if ($mysql) {
                    $database->exec('CREATE TEMPORARY TABLE IF NOT EXISTS ebook_showcase_import LIKE ebook_showcase');
                    $database->exec('DELETE FROM ebook_showcase_import');
                } else {
                    $database->exec('CREATE TEMP TABLE ebook_showcase (LIKE ebook_showcase INCLUDING DEFAULTS)');
                }
            } else {
                $database->exec($mysql ? 'DELETE FROM ebook_showcase' : 'TRUNCATE TABLE ebook_showcase');
            }
            $database->exec($sql);
            $database->commit();
        } catch (Throwable $exception) {
            $database->rollBack();
            throw $exception;
        }

        $this->showcaseTable = $table;
        return (int) $database->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    }

    /**
     * Menyelaraskan data staging ke tabel katalog ebooks.
     */
    public function syncShowcase(?int $userId = null, bool $onlyMissing = false): array
    {
        $database = Database::connection();
        $rows = $database->query("SELECT * FROM {$this->showcaseTable} ORDER BY id")->fetchAll();

        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $subjectsAssigned = 0;
        $errors = [];

        foreach ($rows as $row) {
            $externalId = trim((string) ($row['external_id'] ?? ''));
            if ($externalId === '') {
                $skipped++;
                $errors[] = 'Baris staging #' . $row['id'] . ' tidak memiliki external_id.';
                continue;
            }

            try {
                $title = trim(html_entity_decode((string) $row['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($title === '') {
                    $skipped++;
                    continue;
                }

                $title = mb_substr($title, 0, 300);
                $sourceUrl = trim((string) ($row['source_url'] ?? '')) ?: null;
                $existing = Ebook::findByExternalId($externalId);
                if ($onlyMissing && ($existing !== null || Ebook::findByTitle($title) !== null
                    || ($sourceUrl !== null && Ebook::hasSourceUrl($sourceUrl)))) {
                    $skipped++;
                    continue;
                }

                $description = $this->cleanDescription($row['description'] ?? null);
                $database->beginTransaction();
                $categoryId = $this->ensureCategory($row['category'] ?? null);
                // FlipBuilder's upload date and the date ranges in document titles may describe different years.
                $inferYear = parse_url($sourceUrl ?? '', PHP_URL_HOST) !== 'online.flipbuilder.com';
                $year = $this->extractYear($title, $description, $inferYear);
                $author = $this->extractAuthor($description ?? '');
                $publisher = $this->extractCredit('Penerbit', $description ?? '');
                $coverUrl = trim((string) ($row['cover_image_url'] ?? '')) ?: null;
                $pageCount = $row['page_count'] !== null ? max(0, (int) $row['page_count']) : null;

                if ($existing !== null) {
                    Ebook::updateFromSource((int) $existing['id'], [
                        'title' => $title,
                        'description' => $description,
                        'cover_url' => $coverUrl,
                        'source_url' => $sourceUrl,
                        'page_count' => $pageCount > 0 ? $pageCount : null,
                        'category_id' => $categoryId,
                        'publication_year' => $year,
                        'author' => $author,
                        'publisher' => $publisher,
                    ]);
                    $database->commit();
                    $updated++;
                    continue;
                }

                $ebookId = Ebook::create([
                    'external_id' => $externalId,
                    'title' => $title,
                    'author' => $author,
                    'publisher' => $publisher,
                    'publication_year' => $year,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'cover_url' => $coverUrl,
                    'source_url' => $sourceUrl,
                    'page_count' => $pageCount > 0 ? $pageCount : null,
                    'publication_status' => 'published',
                    'is_featured' => false,
                ]);

                $subjectIds = $this->classifySubjects($title, $description ?? '');
                if ($subjectIds !== []) {
                    Ebook::setSubjects($ebookId, $subjectIds);
                }

                $database->commit();
                $subjectsAssigned += count($subjectIds);
                $inserted++;
            } catch (Throwable $exception) {
                if ($database->inTransaction()) {
                    $database->rollBack();
                }
                $errors[] = 'Baris staging #' . $row['id'] . ': ' . $exception->getMessage();
            }
        }

        return [
            'total' => count($rows),
            'inserted' => $inserted,
            'updated' => $updated,
            'skipped' => $skipped,
            'subjects_assigned' => $subjectsAssigned,
            'errors' => $errors,
        ];
    }

    /**
     * Impor e-book dari berkas CSV.
     */
    public function importCsv(string $path, int $userId): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Berkas CSV tidak dapat dibuka.');
        }

        $firstLine = (string) fgets($handle);
        rewind($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rawHeader = fgetcsv($handle, 0, $delimiter, '"', '');
        if ($rawHeader === false || $rawHeader === [null]) {
            fclose($handle);
            throw new RuntimeException('Header CSV tidak ditemukan.');
        }

        $aliases = [
            'judul' => 'title',
            'penulis' => 'author',
            'penerbit' => 'publisher',
            'tahun' => 'publication_year',
            'tahun_terbit' => 'publication_year',
            'year' => 'publication_year',
            'kategori' => 'category',
            'bidang_kajian' => 'subjects',
            'subjek' => 'subjects',
            'deskripsi' => 'description',
            'sampul' => 'cover_url',
            'cover' => 'cover_url',
            'sumber' => 'source_url',
            'url_sumber' => 'source_url',
            'jumlah_halaman' => 'page_count',
            'halaman' => 'page_count',
            'status_publikasi' => 'publication_status',
            'status' => 'publication_status',
            'featured' => 'is_featured',
            'unggulan' => 'is_featured',
        ];

        $map = [];
        foreach ($rawHeader as $index => $name) {
            $normalized = strtolower(trim((string) $name));
            $normalized = preg_replace('/[\s\-]+/u', '_', $normalized) ?? $normalized;
            $normalized = preg_replace('/^\xEF\xBB\xBF/', '', $normalized) ?? $normalized;
            $map[$aliases[$normalized] ?? $normalized] = $index;
        }

        if (!isset($map['title'])) {
            fclose($handle);
            throw new RuntimeException('Kolom "title" atau "judul" wajib ada pada header CSV.');
        }

        $inserted = 0;
        $skipped = 0;
        $errors = [];
        $warnings = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $rowNumber++;
            if ($row === [null]) {
                continue;
            }

            $joined = trim(implode('', array_map(static fn ($value): string => (string) $value, $row)));
            if ($joined === '') {
                continue;
            }

            if ($rowNumber > 2002) {
                $errors[] = 'Impor dihentikan: maksimal 2000 baris per berkas.';
                break;
            }

            $get = static function (string $key) use ($map, $row): string {
                if (!isset($map[$key])) {
                    return '';
                }
                return trim((string) ($row[$map[$key]] ?? ''));
            };

            try {
                $title = trim($get('title'));
                if ($title === '') {
                    $skipped++;
                    $errors[] = 'Baris ' . $rowNumber . ': judul kosong, baris dilewati.';
                    continue;
                }

                $yearRaw = $get('publication_year');
                $year = null;
                if ($yearRaw !== '') {
                    if (!ctype_digit($yearRaw) || (int) $yearRaw < 1900 || (int) $yearRaw > 2100) {
                        $skipped++;
                        $errors[] = 'Baris ' . $rowNumber . ': tahun terbit tidak valid.';
                        continue;
                    }
                    $year = (int) $yearRaw;
                }

                $pageRaw = $get('page_count');
                $pageCount = null;
                if ($pageRaw !== '') {
                    if (!ctype_digit($pageRaw) || (int) $pageRaw <= 0) {
                        $skipped++;
                        $errors[] = 'Baris ' . $rowNumber . ': jumlah halaman tidak valid.';
                        continue;
                    }
                    $pageCount = (int) $pageRaw;
                }

                $coverUrl = $get('cover_url') ?: null;
                $sourceUrl = $get('source_url') ?: null;
                foreach (['cover_url' => $coverUrl, 'source_url' => $sourceUrl] as $label => $candidate) {
                    if ($candidate !== null && filter_var($candidate, FILTER_VALIDATE_URL) === false) {
                        $skipped++;
                        $errors[] = 'Baris ' . $rowNumber . ': URL ' . $label . ' tidak valid.';
                        continue 2;
                    }
                }

                $externalId = $get('external_id') ?: null;
                if ($externalId !== null && Ebook::findByExternalId($externalId) !== null) {
                    $skipped++;
                    $warnings[] = 'Baris ' . $rowNumber . ': external_id sudah ada, dilewati.';
                    continue;
                }

                if (Ebook::findByTitle($title, $year) !== null) {
                    $skipped++;
                    $warnings[] = 'Baris ' . $rowNumber . ': e-book dengan judul dan tahun yang sama sudah ada, dilewati.';
                    continue;
                }

                $status = $get('publication_status') ?: 'published';
                if (!in_array($status, ['draft', 'published', 'archived'], true)) {
                    $status = 'published';
                }

                $categoryId = $this->ensureCategory($get('category') ?: null);

                $ebookId = Ebook::create([
                    'external_id' => $externalId,
                    'title' => mb_substr($title, 0, 300),
                    'author' => $get('author') ?: null,
                    'publisher' => $get('publisher') ?: null,
                    'publication_year' => $year,
                    'category_id' => $categoryId,
                    'description' => $get('description') ?: null,
                    'cover_url' => $coverUrl,
                    'source_url' => $sourceUrl,
                    'page_count' => $pageCount,
                    'publication_status' => $status,
                    'is_featured' => in_array(strtolower($get('is_featured')), ['1', 'true', 'ya', 'yes'], true),
                ]);

                $subjectNames = preg_split('/[;|]/', $get('subjects')) ?: [];
                $subjectIds = [];
                foreach ($subjectNames as $subjectName) {
                    $subjectName = trim($subjectName);
                    if ($subjectName === '') {
                        continue;
                    }
                    $subject = Subject::findByName($subjectName);
                    if ($subject === null) {
                        $warnings[] = 'Baris ' . $rowNumber . ': bidang kajian "' . $subjectName . '" tidak ditemukan.';
                        continue;
                    }
                    $subjectIds[] = (int) $subject['id'];
                }
                if ($subjectIds !== []) {
                    Ebook::setSubjects($ebookId, $subjectIds);
                }

                $inserted++;
            } catch (Throwable $exception) {
                $skipped++;
                $errors[] = 'Baris ' . $rowNumber . ': ' . $exception->getMessage();
            }
        }

        fclose($handle);

        return [
            'inserted' => $inserted,
            'skipped' => $skipped,
            'errors' => array_slice($errors, 0, 25),
            'warnings' => array_slice($warnings, 0, 25),
        ];
    }

    public function ensureCategory(?string $rawName): ?int
    {
        $rawName = trim((string) $rawName);
        if ($rawName === '') {
            return null;
        }

        $name = mb_convert_case($rawName, MB_CASE_TITLE, 'UTF-8');
        $existing = Category::findByName($name);
        if ($existing !== null) {
            return (int) $existing['id'];
        }

        $baseSlug = slugify($name);
        $slug = $baseSlug;
        $counter = 2;
        while (Category::slugExists($slug)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return Category::create($name, $slug, null);
    }

    public function cleanDescription(?string $raw): ?string
    {
        $raw = (string) $raw;
        if (trim($raw) === '') {
            return null;
        }

        $text = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('#<br\s*/?>#i', "\n", $text) ?? $text;
        $text = strip_tags($text);
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\r", "\n", $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;
        $text = trim($text);

        return $text === '' ? null : $text;
    }

    public function extractYear(string $title, ?string $description, bool $inferFromTitle = true): ?int
    {
        $haystack = $title . ' ' . (string) $description;
        $year = null;

        if (preg_match('/^Tahun terbit:\h*(\d{4})\h*$/miu', (string) $description, $matches) === 1) {
            $year = (int) $matches[1];
        } elseif (!$inferFromTitle) {
            return null;
        } elseif (preg_match('/\((\d{4})\)/u', $haystack, $matches) === 1) {
            $year = (int) $matches[1];
        } elseif (preg_match('/\bTahun\s+(\d{4})\b/ui', $haystack, $matches) === 1) {
            $year = (int) $matches[1];
        } elseif (preg_match('/\b(19\d{2}|20\d{2})\s*$/u', trim($title), $matches) === 1) {
            $year = (int) $matches[1];
        }

        $latestYear = (int) date('Y') + 1;
        if ($year === null || $year < 2000 || $year > $latestYear) {
            return null;
        }

        return $year;
    }

    public function extractAuthor(string $description): ?string
    {
        return $this->extractCredit('Penulis', $description);
    }

    private function extractCredit(string $label, string $description): ?string
    {
        if (preg_match('/^' . preg_quote($label, '/') . '\h*:\h*([^\r\n]+)/miu', $description, $matches) === 1) {
            $credit = trim($matches[1]);
            return $credit === '' ? null : mb_substr($credit, 0, 200);
        }

        return null;
    }

    /**
     * Klasifikasi bidang kajian otomatis berbasis kata kunci.
     * Hasil klasifikasi dapat diubah administrator melalui CRUD e-book.
     */
    public function classifySubjects(string $title, string $description): array
    {
        $text = mb_strtolower($title . ' ' . $description, 'UTF-8');
        $keywords = [
            'Hukum' => [
                'hukum', 'undang-undang', 'perundang-undangan', 'kuhp', 'kuhap', 'pidana',
                'peradilan', 'ham', 'korupsi', 'legislasi', 'anotasi', 'konstitusi',
                'penegakan hukum', 'yudisial', 'peraturan',
            ],
            'Politik' => [
                'politik', 'demokrasi', 'pemilu', 'partai', 'diplomasi', 'parlemen',
                'fraksi', 'legislatif', 'senayan', 'pemilihan umum', 'koalisi', 'politik luar negeri',
            ],
            'Pemerintahan' => [
                'pemerintahan', 'governansi', 'tata kelola', 'birokrasi', 'organisasi',
                'kelembagaan', 'aparatur', 'reformasi', 'desentralisasi', 'otonomi',
                'kementerian', 'lembaga negara', 'arsip',
            ],
            'Kebijakan Publik' => [
                'kebijakan', 'anggaran', 'layanan publik', 'pelayanan publik', 'subsidi',
                'public policy', 'regulasi', 'perencanaan pembangunan', 'pro rakyat',
            ],
            'Sosial' => [
                'sosial', 'masyarakat', 'pendidikan', 'budaya', 'lingkungan',
                'pemberdayaan', 'kesejahteraan', 'dakwah', 'perempuan', 'pemuda',
                'kemanusiaan', 'gotong royong',
            ],
            'Ekonomi' => [
                'ekonomi', 'fiskal', 'keuangan', 'umkm', 'koperasi', 'industri',
                'investasi', 'pajak', 'pembangunan ekonomi', 'kendaraan listrik',
                'energi', 'niaga',
            ],
        ];

        $subjects = Subject::all();
        $matched = [];

        foreach ($subjects as $subject) {
            $subjectKeywords = $keywords[$subject['name']] ?? [];
            foreach ($subjectKeywords as $keyword) {
                $pattern = '/(?<![a-z0-9])' . preg_quote(mb_strtolower($keyword, 'UTF-8'), '/') . '(?![a-z0-9])/iu';
                if (preg_match($pattern, $text) === 1) {
                    $matched[] = (int) $subject['id'];
                    break;
                }
            }
        }

        return $matched;
    }
}
