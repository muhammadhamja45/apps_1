<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\PdfReportService;

final class ReportController extends BaseController
{
    public function index(): void
    {
        $this->render('admin/reports/index', [
            'title' => 'Laporan PDF',
            'reports' => PdfReportService::TITLES,
        ], 'layouts/admin');
    }

    public function download(string $type): never
    {
        if (!isset(PdfReportService::TITLES[$type])) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        (new PdfReportService())->download($type);
    }
}
