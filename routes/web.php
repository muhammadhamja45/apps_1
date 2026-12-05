<?php

declare(strict_types=1);

use App\Controllers\Admin\AccountController as AdminAccountController;
use App\Controllers\Admin\CalculationController as AdminCalculationController;
use App\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Controllers\Admin\CriteriaController as AdminCriteriaController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\EbookController as AdminEbookController;
use App\Controllers\Admin\ReportController as AdminReportController;
use App\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\CatalogController;
use App\Controllers\LandingController;
use App\Controllers\RecommendationController;
use App\Controllers\Student\DashboardController as StudentDashboardController;
use App\Controllers\Student\FavoriteController;
use App\Controllers\Student\HistoryController;
use App\Controllers\Student\ProfileController;

return [
    // Publik
    ['GET', '/', [LandingController::class, 'index']],
    ['GET', '/tentang', [LandingController::class, 'about']],
    ['GET', '/jelajahi', [CatalogController::class, 'index']],
    ['GET', '/ranking', [CatalogController::class, 'ranking']],
    ['GET', '/ebook/{id}', [CatalogController::class, 'show']],
    ['GET', '/ebook/{id}/akses', [CatalogController::class, 'accessSource']],

    // Autentikasi
    ['GET', '/login', [AuthController::class, 'showLogin'], 'guest'],
    ['POST', '/login', [AuthController::class, 'login'], 'guest'],
    ['GET', '/register', [AuthController::class, 'showRegister'], 'guest'],
    ['POST', '/register', [AuthController::class, 'register'], 'guest'],
    ['POST', '/logout', [AuthController::class, 'logout'], 'auth'],

    // Mahasiswa
    ['GET', '/dashboard', [StudentDashboardController::class, 'index'], 'student'],
    ['GET', '/profil', [ProfileController::class, 'edit'], 'student'],
    ['POST', '/profil', [ProfileController::class, 'update'], 'student'],
    ['POST', '/profil/minat', [ProfileController::class, 'updateInterests'], 'student'],
    ['POST', '/profil/password', [ProfileController::class, 'updatePassword'], 'student'],
    ['GET', '/favorit', [FavoriteController::class, 'index'], 'student'],
    ['POST', '/favorit/{ebookId}', [FavoriteController::class, 'toggle'], 'student'],
    ['GET', '/riwayat', [HistoryController::class, 'index'], 'student'],
    ['GET', '/rekomendasi', [RecommendationController::class, 'index'], 'student'],
    ['POST', '/rekomendasi/jalankan', [RecommendationController::class, 'run'], 'student'],
    ['GET', '/rekomendasi/riwayat', [RecommendationController::class, 'history'], 'student'],
    ['GET', '/rekomendasi/{id}/perhitungan', [RecommendationController::class, 'detail'], 'student'],
    ['GET', '/rekomendasi/{id}/ekspor', [RecommendationController::class, 'export'], 'student'],
    ['GET', '/rekomendasi/{id}', [RecommendationController::class, 'show'], 'student'],

    // Administrator
    ['GET', '/admin', [AdminDashboardController::class, 'index'], 'admin'],

    ['GET', '/admin/ebooks', [AdminEbookController::class, 'index'], 'admin'],
    ['GET', '/admin/ebooks/create', [AdminEbookController::class, 'create'], 'admin'],
    ['POST', '/admin/ebooks', [AdminEbookController::class, 'store'], 'admin'],
    ['GET', '/admin/ebooks/import', [AdminEbookController::class, 'importForm'], 'admin'],
    ['POST', '/admin/ebooks/import', [AdminEbookController::class, 'import'], 'admin'],
    ['POST', '/admin/ebooks/sync', [AdminEbookController::class, 'syncShowcase'], 'admin'],
    ['GET', '/admin/ebooks/export', [AdminEbookController::class, 'export'], 'admin'],
    ['GET', '/admin/ebooks/template', [AdminEbookController::class, 'downloadTemplate'], 'admin'],
    ['GET', '/admin/ebooks/{id}/edit', [AdminEbookController::class, 'edit'], 'admin'],
    ['POST', '/admin/ebooks/{id}/update', [AdminEbookController::class, 'update'], 'admin'],
    ['POST', '/admin/ebooks/{id}/delete', [AdminEbookController::class, 'destroy'], 'admin'],

    ['GET', '/admin/kategori', [AdminCategoryController::class, 'index'], 'admin'],
    ['POST', '/admin/kategori', [AdminCategoryController::class, 'store'], 'admin'],
    ['POST', '/admin/kategori/{id}/update', [AdminCategoryController::class, 'update'], 'admin'],
    ['POST', '/admin/kategori/{id}/delete', [AdminCategoryController::class, 'destroy'], 'admin'],

    ['GET', '/admin/bidang', [AdminSubjectController::class, 'index'], 'admin'],
    ['POST', '/admin/bidang', [AdminSubjectController::class, 'store'], 'admin'],
    ['POST', '/admin/bidang/{id}/update', [AdminSubjectController::class, 'update'], 'admin'],
    ['POST', '/admin/bidang/{id}/delete', [AdminSubjectController::class, 'destroy'], 'admin'],

    ['GET', '/admin/kriteria', [AdminCriteriaController::class, 'index'], 'admin'],
    ['POST', '/admin/kriteria/bobot', [AdminCriteriaController::class, 'updateWeights'], 'admin'],
    ['POST', '/admin/kriteria/pengaturan', [AdminCriteriaController::class, 'updateSettings'], 'admin'],
    ['POST', '/admin/kriteria/hapus-demo', [AdminCriteriaController::class, 'clearDemo'], 'admin'],
    ['POST', '/admin/kriteria/{id}/update', [AdminCriteriaController::class, 'update'], 'admin'],

    ['GET', '/admin/penilaian', [AdminCriteriaController::class, 'scores'], 'admin'],
    ['POST', '/admin/penilaian', [AdminCriteriaController::class, 'saveScores'], 'admin'],
    ['GET', '/admin/penilaian/{id}', [AdminCriteriaController::class, 'scoreEbook'], 'admin'],
    ['POST', '/admin/penilaian/{id}', [AdminCriteriaController::class, 'saveEbookScores'], 'admin'],

    ['GET', '/admin/akun', [AdminAccountController::class, 'show'], 'admin'],
    ['POST', '/admin/akun/profil', [AdminAccountController::class, 'updateProfile'], 'admin'],
    ['POST', '/admin/akun/password', [AdminAccountController::class, 'updatePassword'], 'admin'],

    ['GET', '/admin/mahasiswa', [AdminUserController::class, 'index'], 'admin'],
    ['GET', '/admin/mahasiswa/{id}', [AdminUserController::class, 'show'], 'admin'],
    ['POST', '/admin/mahasiswa/{id}/toggle', [AdminUserController::class, 'toggle'], 'admin'],

    ['GET', '/admin/perhitungan', [AdminCalculationController::class, 'index'], 'admin'],
    ['GET', '/admin/perhitungan/{id}/ekspor', [AdminCalculationController::class, 'export'], 'admin'],
    ['GET', '/admin/perhitungan/{id}', [AdminCalculationController::class, 'show'], 'admin'],
    ['GET', '/admin/laporan', [AdminReportController::class, 'index'], 'admin'],
    ['POST', '/admin/laporan/tanda-tangan', [AdminReportController::class, 'updateSignature'], 'admin'],
    ['GET', '/admin/laporan/{type}/pdf', [AdminReportController::class, 'download'], 'admin'],
];
