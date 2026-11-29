<?php

declare(strict_types=1);

namespace App\Models;

final class Subject extends Model
{
    public static function all(): array
    {
        return self::rows('SELECT * FROM subjects ORDER BY field, name');
    }

    public static function allWithCounts(): array
    {
        return self::rows(
            "SELECT s.id, s.name, s.slug, s.field, s.description,
                    COUNT(CASE WHEN e.publication_status = 'published' THEN e.id END) AS ebook_count
             FROM subjects s
             LEFT JOIN ebook_subjects es ON es.subject_id = s.id
             LEFT JOIN ebooks e ON e.id = es.ebook_id
             GROUP BY s.id
             ORDER BY s.field, s.name"
        );
    }

    public static function groupedByFieldWithCounts(): array
    {
        $grouped = [];
        foreach (self::allWithCounts() as $subject) {
            $grouped[$subject['field']][] = $subject;
        }

        return $grouped;
    }

    public static function find(int $id): ?array
    {
        return self::row('SELECT * FROM subjects WHERE id = :id', ['id' => $id]);
    }

    public static function findByName(string $name): ?array
    {
        return self::row('SELECT * FROM subjects WHERE LOWER(name) = LOWER(:name)', ['name' => $name]);
    }

    public static function findMany(array $ids): array
    {
        $ids = array_values(array_filter(array_unique(array_map('intval', $ids)), static fn (int $id): bool => $id > 0));
        if ($ids === []) {
            return [];
        }

        $placeholders = [];
        $params = [];
        foreach ($ids as $index => $id) {
            $key = 'id_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $id;
        }

        return self::rows(
            'SELECT * FROM subjects WHERE id IN (' . implode(', ', $placeholders) . ') ORDER BY field, name',
            $params
        );
    }

    public static function create(string $name, string $slug, string $field, ?string $description): int
    {
        self::run(
            'INSERT INTO subjects (name, slug, field, description)
             VALUES (:name, :slug, :field, :description)',
            ['name' => $name, 'slug' => $slug, 'field' => $field, 'description' => $description]
        );

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, string $name, string $slug, string $field, ?string $description): void
    {
        self::run(
            'UPDATE subjects SET name = :name, slug = :slug, field = :field, description = :description
             WHERE id = :id',
            ['id' => $id, 'name' => $name, 'slug' => $slug, 'field' => $field, 'description' => $description]
        );
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM subjects WHERE id = :id', ['id' => $id]);
    }

    public static function count(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM subjects');
    }

    public static function fields(): array
    {
        return array_column(
            self::rows('SELECT DISTINCT field FROM subjects ORDER BY field'),
            'field'
        );
    }

    public static function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $params = ['slug' => $slug];
        $sql = 'SELECT COUNT(*) FROM subjects WHERE slug = :slug';

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }

        return (int) self::value($sql, $params) > 0;
    }

    public static function nameExists(string $name, ?int $exceptId = null): bool
    {
        $params = ['name' => $name];
        $sql = 'SELECT COUNT(*) FROM subjects WHERE LOWER(name) = LOWER(:name)';

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }

        return (int) self::value($sql, $params) > 0;
    }
}
