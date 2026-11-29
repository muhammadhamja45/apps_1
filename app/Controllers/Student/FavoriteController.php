<?php

declare(strict_types=1);

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\Ebook;
use App\Models\Favorite;

final class FavoriteController extends BaseController
{
    public function index(): void
    {
        $userId = (int) $this->user['id'];
        $page = $this->currentPage();
        $perPage = 9;
        $pagination = $this->pagination(Favorite::countForUser($userId), $perPage, $page);

        $this->render('student/favorites', [
            'title' => 'E-Book Favorit',
            'pageDescription' => 'Daftar e-book DPR RI yang Anda simpan.',
            'ebooks' => Favorite::paginateForUser($userId, $perPage, $pagination['offset']),
            'pagination' => $pagination,
        ]);
    }

    public function toggle(string $ebookId): void
    {
        $userId = (int) $this->user['id'];
        $ebook = Ebook::findPublished((int) $ebookId);

        if ($ebook === null) {
            abort(404, 'E-book tidak ditemukan.');
        }

        $added = Favorite::toggle($userId, (int) $ebook['id']);
        log_activity(
            $added ? 'favorite.add' : 'favorite.remove',
            ($added ? 'Menambahkan' : 'Menghapus') . ' e-book favorit: ' . $ebook['title'],
            'ebook',
            (int) $ebook['id']
        );

        flash('success', $added ? 'E-book ditambahkan ke daftar favorit.' : 'E-book dihapus dari daftar favorit.');
        redirect_back();
    }
}
