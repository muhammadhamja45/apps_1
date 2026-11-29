<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\Favorite;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\TopsisCalculation;
use App\Models\User;

final class UserController extends BaseController
{
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $page = $this->currentPage();
        $perPage = 15;
        $pagination = $this->pagination(User::countStudents($search), $perPage, $page);

        $this->render('admin/users/index', [
            'title' => 'Data Mahasiswa',
            'pageDescription' => 'Kelola akun mahasiswa dan pantau aktivitas rekomendasi mereka.',
            'students' => User::paginateStudents($search, $perPage, $pagination['offset']),
            'search' => $search,
            'pagination' => $pagination,
        ], 'layouts/admin');
    }

    public function show(string $id): void
    {
        $student = User::find((int) $id);
        if ($student === null || $student['role'] !== 'student') {
            abort(404, 'Mahasiswa tidak ditemukan.');
        }

        $userId = (int) $student['id'];

        $this->render('admin/users/show', [
            'title' => 'Detail Mahasiswa',
            'pageDescription' => 'Profil, minat, dan aktivitas mahasiswa.',
            'student' => $student,
            'profile' => StudentProfile::forUser($userId),
            'interests' => StudentInterest::subjectsForUser($userId),
            'favoriteCount' => Favorite::countForUser($userId),
            'calculationCount' => TopsisCalculation::countForUser($userId),
            'calculations' => TopsisCalculation::paginateForUser($userId, 5, 0),
            'activities' => ActivityLog::recentForUser($userId, 10),
        ], 'layouts/admin');
    }

    public function toggle(string $id): void
    {
        $student = User::find((int) $id);
        if ($student === null || $student['role'] !== 'student') {
            abort(404, 'Mahasiswa tidak ditemukan.');
        }

        $active = !(bool) $student['is_active'];
        User::setActive((int) $student['id'], $active);
        log_activity(
            'student.toggle',
            ($active ? 'Mengaktifkan' : 'Menonaktifkan') . ' akun mahasiswa: ' . $student['name'],
            'user',
            (int) $student['id']
        );
        flash('success', 'Akun mahasiswa ' . ($active ? 'diaktifkan' : 'dinonaktifkan') . '.');
        redirect_back();
    }
}
