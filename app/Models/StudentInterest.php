<?php

declare(strict_types=1);

namespace App\Models;

final class StudentInterest extends Model
{
    public static function idsForUser(int $userId): array
    {
        return array_map(
            static fn (array $row): int => (int) $row['subject_id'],
            self::rows('SELECT subject_id FROM student_interests WHERE user_id = :user_id', ['user_id' => $userId])
        );
    }

    public static function subjectsForUser(int $userId): array
    {
        return self::rows(
            'SELECT s.id, s.name, s.slug, s.field
             FROM student_interests si
             JOIN subjects s ON s.id = si.subject_id
             WHERE si.user_id = :user_id
             ORDER BY s.field, s.name',
            ['user_id' => $userId]
        );
    }

    public static function setForUser(int $userId, array $subjectIds): void
    {
        $db = self::db();
        $db->beginTransaction();

        try {
            self::value('SELECT id FROM users WHERE id = :id FOR UPDATE', ['id' => $userId]);
            self::run('DELETE FROM student_interests WHERE user_id = :user_id', ['user_id' => $userId]);

            $subjectIds = array_values(array_unique(array_map('intval', $subjectIds)));
            foreach ($subjectIds as $subjectId) {
                if ($subjectId <= 0) {
                    continue;
                }
                self::run(
                    'INSERT INTO student_interests (user_id, subject_id) VALUES (:user_id, :subject_id)',
                    ['user_id' => $userId, 'subject_id' => $subjectId]
                );
            }

            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }

    public static function fieldsForUser(int $userId): array
    {
        return array_values(array_unique(array_column(self::subjectsForUser($userId), 'field')));
    }
}
