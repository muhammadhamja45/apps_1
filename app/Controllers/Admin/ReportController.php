<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Config\Database;
use App\Controllers\BaseController;
use App\Models\Setting;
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

    public function updateSignature(): never
    {
        $fields = ['report_city', 'report_signer_position', 'report_signer_name'];
        foreach ($fields as $field) {
            $value = $_POST[$field] ?? '';
            if (!is_string($value) || mb_strlen(trim($value)) > 100 || preg_match('/[\r\n]/', trim($value))) {
                flash('error', 'Setiap isian tanda tangan harus satu baris dengan maksimal 100 karakter.');
                redirect('/admin/laporan');
            }
        }

        $db = Database::connection();
        $db->beginTransaction();
        try {
            foreach ($fields as $field) {
                Setting::set($field, trim($_POST[$field] ?? ''));
            }
            $db->commit();
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }

        flash('success', 'Pengaturan tanda tangan laporan tersimpan.');
        redirect('/admin/laporan');
    }
}
