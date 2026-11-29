<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Criterion;
use App\Models\Ebook;
use App\Models\Subject;

final class LandingController extends BaseController
{
    public function index(): void
    {
        $this->render('landing/index', [
            'title' => 'Beranda',
            'pageDescription' => 'Jelajahi e-book DPR RI dan lihat rekomendasi berdasarkan penilaian kriteria TOPSIS.',
            'featured' => Ebook::featured(6),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'totalEbooks' => Ebook::countPublished(),
            'totalSubjects' => Subject::count(),
            'totalCriteria' => Criterion::countActive(),
        ]);
    }

    public function about(): void
    {
        $this->render('landing/about', [
            'title' => 'Tentang Platform',
            'pageDescription' => 'Informasi mengenai tujuan penelitian, sumber data, dan metode TOPSIS yang digunakan.',
            'totalEbooks' => Ebook::countPublished(),
            'subjectsByField' => Subject::groupedByFieldWithCounts(),
            'criteria' => Criterion::active(),
        ]);
    }
}
