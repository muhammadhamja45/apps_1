<?php

declare(strict_types=1);

namespace App\Models;

final class User extends Model
{
    public static function find(int $id): ?array
    {
        return self::row(
            'SELECT id, name, email, role, is_active, last_login_at, created_at
             FROM users WHERE id = :id',
            ['id' => $id]
        );
    }

    public static function findByEmail(string $email): ?array
    {
        return self::row(
            'SELECT id, name, email, password_hash, role, is_active
             FROM users WHERE LOWER(email) = LOWER(:email)',
            ['email' => $email]
        );
    }

    public static function create(string $name, string $email, string $passwordHash, string $role = 'student'): int
    {
        self::run(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)',
            [
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
                'role' => $role,
            ]
        );

        return (int) self::db()->lastInsertId();
    }

    public static function updateLastLogin(int $id): void
    {
        self::run('UPDATE users SET last_login_at = NOW() WHERE id = :id', ['id' => $id]);
    }

    public static function countByRole(string $role): int
    {
        return (int) self::value('SELECT COUNT(*) FROM users WHERE role = :role', ['role' => $role]);
    }

    public static function countActiveStudents(): int
    {
        return (int) self::value(
            "SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = TRUE"
        );
    }

    public static function paginateStudents(string $search, int $limit, int $offset): array
    {
        $params = [];
        $where = "WHERE u.role = 'student'";

        if ($search !== '') {
            $where .= ' AND (LOWER(u.name) LIKE LOWER(:search_name) OR LOWER(u.email) LIKE LOWER(:search_email) OR LOWER(p.nim) LIKE LOWER(:search_nim))';
            $pattern = '%' . $search . '%';
            $params += ['search_name' => $pattern, 'search_email' => $pattern, 'search_nim' => $pattern];
        }

        $limit = max(1, $limit);
        $offset = max(0, $offset);

        return self::rows(
            "SELECT u.id, u.name, u.email, u.is_active, u.last_login_at, u.created_at,
                    p.nim, p.study_program, p.faculty, p.semester, p.interest_field,
                    (SELECT COUNT(*) FROM favorites f WHERE f.user_id = u.id) AS favorite_count,
                    (SELECT COUNT(*) FROM topsis_calculations tc WHERE tc.user_id = u.id) AS calculation_count
             FROM users u
             LEFT JOIN student_profiles p ON p.user_id = u.id
             {$where}
             ORDER BY u.created_at DESC, u.id DESC
             LIMIT {$limit} OFFSET {$offset}",
            $params
        );
    }

    public static function countStudents(string $search): int
    {
        $params = [];
        $where = "WHERE u.role = 'student'";

        if ($search !== '') {
            $where .= ' AND (LOWER(u.name) LIKE LOWER(:search_name) OR LOWER(u.email) LIKE LOWER(:search_email) OR LOWER(p.nim) LIKE LOWER(:search_nim))';
            $pattern = '%' . $search . '%';
            $params += ['search_name' => $pattern, 'search_email' => $pattern, 'search_nim' => $pattern];
        }

        return (int) self::value(
            "SELECT COUNT(*) FROM users u LEFT JOIN student_profiles p ON p.user_id = u.id {$where}",
            $params
        );
    }

    public static function updateAccount(int $id, string $name, string $email): void
    {
        self::run(
            'UPDATE users SET name = :name, email = :email WHERE id = :id',
            ['id' => $id, 'name' => $name, 'email' => $email]
        );
    }

    public static function passwordHash(int $id): ?string
    {
        $hash = self::value('SELECT password_hash FROM users WHERE id = :id', ['id' => $id]);

        return $hash !== null ? (string) $hash : null;
    }

    public static function updatePasswordHash(int $id, string $passwordHash): void
    {
        self::run(
            'UPDATE users SET password_hash = :password_hash WHERE id = :id',
            ['id' => $id, 'password_hash' => $passwordHash]
        );
    }

    public static function emailExistsExcept(string $email, int $exceptId): bool
    {
        return (int) self::value(
            'SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(:email) AND id <> :id',
            ['email' => $email, 'id' => $exceptId]
        ) > 0;
    }

    public static function setActive(int $id, bool $active): void
    {
        self::run('UPDATE users SET is_active = :active WHERE id = :id AND role = :role', [
            'active' => (int) $active,
            'id' => $id,
            'role' => 'student',
        ]);
    }

    public static function emailExists(string $email): bool
    {
        return (int) self::value('SELECT COUNT(*) FROM users WHERE LOWER(email) = LOWER(:email)', ['email' => $email]) > 0;
    }
}
