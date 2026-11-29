<?php

declare(strict_types=1);

namespace App\Models;

final class Category extends Model
{
    public static function all(): array
    {
        return self::rows('SELECT * FROM categories ORDER BY name');
    }

    public static function allWithCounts(): array
    {
        return self::rows(
            "SELECT c.id, c.name, c.slug, c.description,
                    COUNT(CASE WHEN e.publication_status = 'published' THEN e.id END) AS ebook_count
             FROM categories c
             LEFT JOIN ebooks e ON e.category_id = c.id
             GROUP BY c.id
             ORDER BY c.name"
        );
    }

    public static function find(int $id): ?array
    {
        return self::row('SELECT * FROM categories WHERE id = :id', ['id' => $id]);
    }

    public static function findByName(string $name): ?array
    {
        return self::row('SELECT * FROM categories WHERE LOWER(name) = LOWER(:name)', ['name' => $name]);
    }

    public static function create(string $name, string $slug, ?string $description): int
    {
        self::run(
            'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)',
            ['name' => $name, 'slug' => $slug, 'description' => $description]
        );

        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, string $name, string $slug, ?string $description): void
    {
        self::run(
            'UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id',
            ['id' => $id, 'name' => $name, 'slug' => $slug, 'description' => $description]
        );
    }

    public static function delete(int $id): void
    {
        self::run('DELETE FROM categories WHERE id = :id', ['id' => $id]);
    }

    public static function count(): int
    {
        return (int) self::value('SELECT COUNT(*) FROM categories');
    }

    public static function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $params = ['slug' => $slug];
        $sql = 'SELECT COUNT(*) FROM categories WHERE slug = :slug';

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }

        return (int) self::value($sql, $params) > 0;
    }

    public static function nameExists(string $name, ?int $exceptId = null): bool
    {
        $params = ['name' => $name];
        $sql = 'SELECT COUNT(*) FROM categories WHERE LOWER(name) = LOWER(:name)';

        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }

        return (int) self::value($sql, $params) > 0;
    }
}
