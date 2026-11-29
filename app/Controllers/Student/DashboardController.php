<?php

declare(strict_types=1);

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Favorite;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\TopsisCalculation;
use App\Services\RecommendationService;

final class DashboardController extends BaseController
{
    public function index(): void
    {
        $userId = (int) $this->user['id'];
        $profile = StudentProfile::forUser($userId);
        $interests = StudentInterest::subjectsForUser($userId);
        $ranking = (new RecommendationService())->current();

        $categories = Category::allWithCounts();
        usort($categories, static fn (array $a, array $b): int => (int) $b['ebook_count'] <=> (int) $a['ebook_count']);

        $this->render('student/dashboard', [
            'title' => 'Dashboard Mahasiswa',
            'pageDescription' => 'Ringkasan koleksi, rekomendasi, dan aktivitas akademik Anda.',
            'profile' => $profile,
            'interests' => $interests,
            'topDetails' => array_slice($ranking['details'], 0, 3),
            'latestEbooks' => Ebook::latest(4),
            'popularCategories' => array_slice($categories, 0, 4),
            'favoriteCount' => Favorite::countForUser($userId),
            'calculationCount' => TopsisCalculation::countForUser($userId),
            'recentActivity' => ActivityLog::recentForUser($userId, 6),
            'totalEbooks' => Ebook::countPublished(),
            'readiness' => $ranking['readiness'],
        ]);
    }
}
