<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

final class Ebook extends Model
{
    private static function filters(array $filters, bool $includeUnpublished): array
    {
        $conditions = [];
        $params = [];

        if (!$includeUnpublished) {
            $conditions[] = "e.publication_status = 'published'";
        } elseif (!empty($filters['status']) && in_array($filters['status'], ['draft', 'published', 'archived'], true)) {
            $conditions[] = 'e.publication_status = :status';
            $params['status'] = $filters['status'];
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $conditions[] = '(LOWER(e.title) LIKE LOWER(:search_title) OR LOWER(e.author) LIKE LOWER(:search_author) OR LOWER(e.description) LIKE LOWER(:search_description))';
            $pattern = '%' . $search . '%';
            $params += ['search_title' => $pattern, 'search_author' => $pattern, 'search_description' => $pattern];
        }

        if (!empty($filters['category_id'])) {
            $conditions[] = 'e.category_id = :category_id';
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['subject_id'])) {
            $conditions[] = 'EXISTS (SELECT 1 FROM ebook_subjects es WHERE es.ebook_id = e.id AND es.subject_id = :subject_id)';
            $params['subject_id'] = (int) $filters['subject_id'];
        }

        if (!empty($filters['year'])) {
            $conditions[] = 'e.publication_year = :year';
            $params['year'] = (int) $filters['year'];
        }

        $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);

        return [$where, $params];
    }

    private static function orderBy(string $sort): string
    {
        return match ($sort) {
            'oldest' => '(e.publication_year IS NULL), e.publication_year ASC, e.title ASC',
            'title' => 'e.title ASC',
            'title_desc' => 'e.title DESC',
            default => '(e.publication_year IS NULL), e.publication_year DESC, e.created_at DESC, e.id DESC',
        };
    }

    public static function paginate(array $filters, int $limit, int $offset, bool $includeUnpublished = false): array
    {
        [$where, $params] = self::filters($filters, $includeUnpublished);
        $order = self::orderBy((string) ($filters['sort'] ?? 'newest'));
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            "SELECT e.*, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             {$where}
             ORDER BY {$order}
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );
    }

    public static function count(array $filters = [], bool $includeUnpublished = false): int
    {
        [$where, $params] = self::filters($filters, $includeUnpublished);

        return (int) self::value("SELECT COUNT(*) FROM ebooks e {$where}", $params);
    }

    public static function find(int $id): ?array
    {
        return self::row(
            'SELECT e.*, c.name AS category_name, c.slug AS category_slug
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.id = :id',
            ['id' => $id]
        );
    }

    public static function findPublished(int $id): ?array
    {
        return self::row(
            "SELECT e.*, c.name AS category_name, c.slug AS category_slug
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.id = :id AND e.publication_status = 'published'",
            ['id' => $id]
        );
    }

    public static function findByExternalId(string $externalId): ?array
    {
        return self::row('SELECT * FROM ebooks WHERE external_id = :external_id', ['external_id' => $externalId]);
    }

    public static function hasSourceUrl(string $sourceUrl): bool
    {
        return self::value('SELECT 1 FROM ebooks WHERE source_url = :url LIMIT 1', ['url' => $sourceUrl]) !== null;
    }

    public static function findByTitle(string $title, ?int $year = null, ?int $exceptId = null): ?array
    {
        $params = ['title' => $title];
        $sql = 'SELECT * FROM ebooks WHERE LOWER(title) = LOWER(:title)';

        if ($year !== null) {
            $sql .= ' AND publication_year = :year';
            $params['year'] = $year;
        }

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }

        $sql .= ' LIMIT 1';

        return self::row($sql, $params);
    }

    public static function latest(int $limit = 4): array
    {
        return self::rows(
            "SELECT e.*, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
             ORDER BY (e.publication_year IS NULL), e.publication_year DESC, e.created_at DESC, e.id DESC
             LIMIT " . max(1, $limit)
        );
    }

    public static function featured(int $limit = 6): array
    {
        return self::rows(
            "SELECT e.*, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
             ORDER BY e.is_featured DESC, (e.publication_year IS NULL), e.publication_year DESC, e.created_at DESC, e.id DESC
             LIMIT " . max(1, $limit)
        );
    }

    public static function years(): array
    {
        return array_map(
            static fn (array $row): int => (int) $row['publication_year'],
            self::rows(
                "SELECT DISTINCT publication_year
                 FROM ebooks
                 WHERE publication_status = 'published' AND publication_year IS NOT NULL
                 ORDER BY publication_year DESC"
            )
        );
    }

    public static function subjects(int $ebookId): array
    {
        return self::rows(
            'SELECT s.id, s.name, s.slug, s.field
             FROM ebook_subjects es
             JOIN subjects s ON s.id = es.subject_id
             WHERE es.ebook_id = :ebook_id
             ORDER BY s.field, s.name',
            ['ebook_id' => $ebookId]
        );
    }

    public static function subjectMap(array $ebookIds): array
    {
        if ($ebookIds === []) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach (array_values($ebookIds) as $index => $ebookId) {
            $key = 'id_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = (int) $ebookId;
        }

        $rows = self::rows(
            'SELECT es.ebook_id, s.id, s.name, s.field
             FROM ebook_subjects es
             JOIN subjects s ON s.id = es.subject_id
             WHERE es.ebook_id IN (' . implode(', ', $placeholders) . ')
             ORDER BY s.name',
            $params
        );

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['ebook_id']][] = $row;
        }

        return $map;
    }

    public static function setSubjects(int $ebookId, array $subjectIds): void
    {
        $db = self::db();
        $ownsTransaction = !$db->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }
        try {
            self::value('SELECT id FROM ebooks WHERE id = :id FOR UPDATE', ['id' => $ebookId]);
            self::run('DELETE FROM ebook_subjects WHERE ebook_id = :ebook_id', ['ebook_id' => $ebookId]);
            $ids = array_unique(array_map('intval', $subjectIds));
            foreach ($ids as $subjectId) {
                if ($subjectId > 0) {
                    self::run(
                        'INSERT INTO ebook_subjects (ebook_id, subject_id) VALUES (:ebook_id, :subject_id)',
                        ['ebook_id' => $ebookId, 'subject_id' => $subjectId]
                    );
                }
            }
            if ($ownsTransaction) {
                $db->commit();
            }
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function create(array $data): int
    {
        self::run(
            'INSERT INTO ebooks
                (external_id, title, author, publisher, publication_year, category_id, description,
                 cover_url, source_url, page_count, publication_status, is_featured)
             VALUES
                (:external_id, :title, :author, :publisher, :publication_year, :category_id, :description,
                 :cover_url, :source_url, :page_count, :publication_status, :is_featured)',
            [
                'external_id' => $data['external_id'] ?? null,
                'title' => $data['title'],
                'author' => $data['author'] ?? null,
                'publisher' => $data['publisher'] ?? null,
                'publication_year' => $data['publication_year'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'description' => $data['description'] ?? null,
                'cover_url' => $data['cover_url'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'page_count' => $data['page_count'] ?? null,
                'publication_status' => $data['publication_status'] ?? 'published',
                'is_featured' => (int) !empty($data['is_featured']),
            ]
        );

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        self::run(
            'UPDATE ebooks SET
                title = :title,
                author = :author,
                publisher = :publisher,
                publication_year = :publication_year,
                category_id = :category_id,
                description = :description,
                cover_url = :cover_url,
                source_url = :source_url,
                page_count = :page_count,
                publication_status = :publication_status,
                is_featured = :is_featured
             WHERE id = :id',
            [
                'id' => $id,
                'title' => $data['title'],
                'author' => $data['author'] ?? null,
                'publisher' => $data['publisher'] ?? null,
                'publication_year' => $data['publication_year'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'description' => $data['description'] ?? null,
                'cover_url' => $data['cover_url'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'page_count' => $data['page_count'] ?? null,
                'publication_status' => $data['publication_status'] ?? 'published',
                'is_featured' => (int) !empty($data['is_featured']),
            ]
        );
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM ebooks WHERE id = :id', ['id' => $id]);
    }

    public static function updateFromSource(int $id, array $data): void
    {
        self::run(
            'UPDATE ebooks SET
                title = :title,
                description = :description,
                cover_url = :cover_url,
                source_url = :source_url,
                page_count = :page_count,
                category_id = COALESCE(:category_id, category_id),
                publication_year = COALESCE(publication_year, :publication_year),
                author = COALESCE(author, :author),
                publisher = COALESCE(publisher, :publisher)
             WHERE id = :id',
            [
                'id' => $id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'cover_url' => $data['cover_url'] ?? null,
                'source_url' => $data['source_url'] ?? null,
                'page_count' => $data['page_count'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'publication_year' => $data['publication_year'] ?? null,
                'author' => $data['author'] ?? null,
                'publisher' => $data['publisher'] ?? null,
            ]
        );
    }

    public static function allForExport(): array
    {
        $subjectList = Database::isMysql()
            ? "GROUP_CONCAT(s.name ORDER BY s.name SEPARATOR '; ')"
            : "STRING_AGG(s.name, '; ' ORDER BY s.name)";
        return self::rows(
            "SELECT e.id, e.external_id, e.title, e.author, e.publisher, e.publication_year,
                    c.name AS category,
                    COALESCE((
                        SELECT {$subjectList}
                        FROM ebook_subjects es
                        JOIN subjects s ON s.id = es.subject_id
                        WHERE es.ebook_id = e.id
                    ), '') AS subjects,
                    e.description, e.cover_url, e.source_url, e.page_count,
                    e.publication_status, e.is_featured, e.created_at
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             ORDER BY e.id"
        );
    }

    public static function adminPaginate(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = self::filters($filters, true);
        $order = self::orderBy((string) ($filters['sort'] ?? 'newest'));
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            "SELECT e.*, c.name AS category_name,
                    (SELECT COUNT(*)
                     FROM ebook_criterion_scores s
                     JOIN criteria cr ON cr.id = s.criterion_id
                     WHERE s.ebook_id = e.id AND cr.is_active) AS scored_count,
                    (SELECT COUNT(*)
                     FROM criteria cr
                     WHERE cr.is_active) AS required_count
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             {$where}
             ORDER BY {$order}
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );
    }

    public static function forRecommendation(): array
    {
        return self::rows(
            "SELECT e.id, e.title, e.author, e.publication_year, e.cover_url, e.category_id, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
             ORDER BY e.title"
        );
    }

    public static function related(int $ebookId, int $limit = 3): array
    {
        $limit = max(1, $limit);

        return self::rows(
            "SELECT e.id, e.title, e.author, e.publication_year, e.cover_url, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
               AND e.id <> :ebook_id
               AND (
                    e.category_id = (SELECT category_id FROM ebooks WHERE id = :category_ebook_id)
                    OR EXISTS (
                        SELECT 1 FROM ebook_subjects es
                        JOIN ebook_subjects related ON related.subject_id = es.subject_id
                        WHERE es.ebook_id = e.id AND related.ebook_id = :subject_ebook_id
                    )
               )
             ORDER BY (e.publication_year IS NULL), e.publication_year DESC, e.title
             LIMIT " . $limit,
            [
                'ebook_id' => $ebookId,
                'category_ebook_id' => $ebookId,
                'subject_ebook_id' => $ebookId,
            ]
        );
    }

    public static function categoryDistribution(): array
    {
        return self::rows(
            "SELECT COALESCE(c.name, 'Tanpa kategori') AS category,
                    COUNT(e.id) AS total
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
             GROUP BY COALESCE(c.name, 'Tanpa kategori')
             ORDER BY total DESC, category ASC"
        );
    }

    public static function countPublished(): int
    {
        return (int) self::value("SELECT COUNT(*) FROM ebooks WHERE publication_status = 'published'");
    }

    public static function countAll(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM ebooks');
    }

    public static function fullyScored(array $range): array
    {
        return self::rows(
            "SELECT e.id, e.title, e.author, e.publication_year, e.cover_url, c.name AS category_name
             FROM ebooks e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.publication_status = 'published'
               AND NOT EXISTS (
                    SELECT 1
                    FROM criteria cr
                    WHERE cr.is_active
                      AND NOT EXISTS (
                          SELECT 1 FROM ebook_criterion_scores s
                          WHERE s.ebook_id = e.id AND s.criterion_id = cr.id
                            AND s.score BETWEEN :score_min AND :score_max
                      )
               )
             ORDER BY e.title, e.id",
            ['score_min' => $range['min'], 'score_max' => $range['max']]
        );
    }
}
