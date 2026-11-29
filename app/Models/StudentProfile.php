<?php

declare(strict_types=1);

namespace App\Models;

final class StudentProfile extends Model
{
    public static function forUser(int $userId): ?array
    {
        return self::row('SELECT * FROM student_profiles WHERE user_id = :user_id', ['user_id' => $userId]);
    }

    public static function upsert(int $userId, array $data): void
    {
        self::run(
            'INSERT INTO student_profiles (user_id, nim, study_program, faculty, semester, interest_field, bio)
             VALUES (:user_id, :nim, :study_program, :faculty, :semester, :interest_field, :bio)
             ON CONFLICT (user_id) DO UPDATE SET
                nim = EXCLUDED.nim,
                study_program = EXCLUDED.study_program,
                faculty = EXCLUDED.faculty,
                semester = EXCLUDED.semester,
                interest_field = EXCLUDED.interest_field,
                bio = EXCLUDED.bio',
            [
                'user_id' => $userId,
                'nim' => $data['nim'] ?? null,
                'study_program' => $data['study_program'] ?? null,
                'faculty' => $data['faculty'] ?? null,
                'semester' => $data['semester'] ?? null,
                'interest_field' => $data['interest_field'] ?? null,
                'bio' => $data['bio'] ?? null,
            ]
        );
    }

    public static function updateInterestField(int $userId, ?string $field): void
    {
        self::run(
            'UPDATE student_profiles SET interest_field = :field WHERE user_id = :user_id',
            ['field' => $field, 'user_id' => $userId]
        );
    }

    public static function nimExists(string $nim, ?int $exceptUserId = null): bool
    {
        $params = ['nim' => $nim];
        $sql = 'SELECT COUNT(*) FROM student_profiles WHERE LOWER(nim) = LOWER(:nim)';

        if ($exceptUserId !== null) {
            $sql .= ' AND user_id <> :user_id';
            $params['user_id'] = $exceptUserId;
        }

        return (int) self::value($sql, $params) > 0;
    }

    public static function countWithInterests(): int
    {
        return (int) self::value(
            'SELECT COUNT(DISTINCT si.user_id)
             FROM student_interests si
             JOIN users u ON u.id = si.user_id AND u.role = \'student\''
        );
    }
}
