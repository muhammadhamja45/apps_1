<?php

declare(strict_types=1);

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\Subject;
use App\Models\User;

final class ProfileController extends BaseController
{
    public function edit(): void
    {
        $userId = (int) $this->user['id'];

        $this->render('student/profile', [
            'title' => 'Profil & Minat',
            'pageDescription' => 'Kelola data profil dan bidang minat akademik Anda.',
            'profile' => StudentProfile::forUser($userId),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'interestIds' => StudentInterest::idsForUser($userId),
            'fields' => Subject::fields(),
        ]);
    }

    public function update(): void
    {
        $userId = (int) $this->user['id'];

        $data = $this->validate([
            'name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:160',
            'nim' => 'max:30',
            'study_program' => 'max:120',
            'faculty' => 'max:120',
            'semester' => 'integer|min:1|max:20',
            'bio' => 'max:1000',
        ], '/profil');

        if (User::emailExistsExcept((string) $data['email'], $userId)) {
            set_old_input($_POST);
            flash('error', 'Email tersebut sudah digunakan akun lain.');
            redirect('/profil');
        }

        if (!empty($data['nim']) && StudentProfile::nimExists((string) $data['nim'], $userId)) {
            set_old_input($_POST);
            flash('error', 'NIM tersebut sudah digunakan akun lain.');
            redirect('/profil');
        }

        $profile = StudentProfile::forUser($userId);

        User::updateAccount($userId, (string) $data['name'], (string) $data['email']);
        StudentProfile::upsert($userId, [
            'nim' => $data['nim'] ?? null,
            'study_program' => $data['study_program'] ?? null,
            'faculty' => $data['faculty'] ?? null,
            'semester' => $data['semester'] ?? null,
            'interest_field' => $profile['interest_field'] ?? null,
            'bio' => $data['bio'] ?? null,
        ]);

        clear_old_input();
        log_activity('profile.update', 'Memperbarui data profil mahasiswa', 'user', $userId);
        flash('success', 'Profil berhasil diperbarui.');
        redirect('/profil');
    }

    public function updatePassword(): void
    {
        $userId = (int) $this->user['id'];

        $data = $this->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], '/profil');

        $currentHash = User::passwordHash($userId);
        if ($currentHash === null || !password_verify((string) $data['current_password'], $currentHash)) {
            flash('error', 'Kata sandi saat ini tidak sesuai.');
            redirect('/profil');
        }

        User::updatePasswordHash($userId, password_hash((string) $data['password'], PASSWORD_DEFAULT));
        log_activity('profile.password', 'Mengubah kata sandi akun', 'user', $userId);
        flash('success', 'Kata sandi berhasil diperbarui.');
        redirect('/profil');
    }

    public function updateInterests(): void
    {
        $userId = (int) $this->user['id'];
        $fields = Subject::fields();

        $field = trim((string) ($_POST['interest_field'] ?? ''));
        if ($field === '' || !in_array($field, $fields, true)) {
            flash('error', 'Pilih bidang minat akademik terlebih dahulu.');
            redirect('/profil');
        }

        $subjectIds = array_values(array_unique(array_filter(
            array_map('intval', (array) ($_POST['subjects'] ?? [])),
            static fn (int $id): bool => $id > 0
        )));

        if ($subjectIds === []) {
            flash('error', 'Pilih minimal satu subbidang minat.');
            redirect('/profil');
        }

        $subjects = Subject::findMany($subjectIds);
        if (count($subjects) !== count($subjectIds)) {
            flash('error', 'Terdapat subbidang yang tidak valid.');
            redirect('/profil');
        }

        foreach ($subjects as $subject) {
            if ($subject['field'] !== $field) {
                flash('error', 'Subbidang yang dipilih harus berada dalam bidang ' . $field . '.');
                redirect('/profil');
            }
        }

        StudentInterest::setForUser($userId, $subjectIds);
        if (StudentProfile::forUser($userId) === null) {
            StudentProfile::upsert($userId, ['interest_field' => $field]);
        } else {
            StudentProfile::updateInterestField($userId, $field);
        }

        log_activity('profile.interests', 'Memperbarui bidang minat akademik', 'user', $userId);
        flash('success', 'Bidang minat berhasil disimpan.');
        redirect('/profil');
    }
}
