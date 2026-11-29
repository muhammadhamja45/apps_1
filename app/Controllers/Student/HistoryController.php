<?php

declare(strict_types=1);

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\ReadingHistory;

final class HistoryController extends BaseController
{
    public function index(): void
    {
        $userId = (int) $this->user['id'];
        $page = $this->currentPage();
        $perPage = 15;
        $pagination = $this->pagination(ReadingHistory::countForUser($userId), $perPage, $page);

        $this->render('student/history', [
            'title' => 'Riwayat Aktivitas',
            'pageDescription' => 'Riwayat bacaan dan aktivitas akun Anda di Pustaka DPR.',
            'histories' => ReadingHistory::paginateForUser($userId, $perPage, $pagination['offset']),
            'pagination' => $pagination,
            'activities' => ActivityLog::recentForUser($userId, 12),
        ]);
    }
}
