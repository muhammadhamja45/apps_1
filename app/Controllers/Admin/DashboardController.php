<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Ebook;
use App\Models\Subject;
use App\Models\TopsisCalculation;
use App\Models\User;
use App\Services\RecommendationService;

final class DashboardController extends BaseController
{
    public function index(): void
    {
        $readiness = (new RecommendationService())->readiness();

        $this->render('admin/dashboard', [
            'title' => 'Dashboard Administrator',
            'pageDescription' => 'Ringkasan data, aktivitas, dan kesiapan perhitungan TOPSIS.',
            'totalEbooks' => Ebook::countAll(),
            'publishedEbooks' => Ebook::countPublished(),
            'totalStudents' => User::countByRole('student'),
            'activeStudents' => User::countActiveStudents(),
            'totalCategories' => Category::count(),
            'totalSubjects' => Subject::count(),
            'totalCalculations' => TopsisCalculation::countAll(),
            'todayCalculations' => TopsisCalculation::countToday(),
            'todayActivity' => ActivityLog::countToday(),
            'activitySeries' => ActivityLog::dailyCounts(7),
            'categoryDistribution' => Ebook::categoryDistribution(),
            'latestEbooks' => Ebook::latest(5),
            'latestCalculations' => TopsisCalculation::latest(5),
            'recentActivity' => ActivityLog::recent(8),
            'readiness' => $readiness,
            'useCharts' => true,
        ], 'layouts/admin');
    }
}
