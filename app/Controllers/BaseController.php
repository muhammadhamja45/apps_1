<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Validators\Validator;

abstract class BaseController
{
    protected ?array $user;

    public function __construct()
    {
        $this->user = auth_user();
    }

    protected function render(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        render_view($view, array_merge([
            'user' => $this->user,
        ], $data), $layout);
    }

    protected function redirect(string $path): never
    {
        redirect($path);
    }

    protected function back(): never
    {
        redirect_back();
    }

    protected function flash(string $type, string $message): void
    {
        flash($type, $message);
    }

    protected function log(string $action, ?string $description = null, ?string $entityType = null, ?int $entityId = null): void
    {
        log_activity($action, $description, $entityType, $entityId);
    }

    /**
     * Validasi input POST. Jika gagal, kembali ke halaman asal dengan pesan error.
     */
    protected function validate(array $rules, ?string $backTo = null): array
    {
        $validator = new Validator($_POST);
        $validator->validate($rules);

        if ($validator->fails()) {
            set_old_input($_POST);
            flash('error', $validator->firstError() ?? 'Data yang dikirim tidak valid.');
            if ($backTo !== null) {
                redirect($backTo);
            }
            redirect_back();
        }

        return $validator->validated();
    }

    protected function currentPage(): int
    {
        return max(1, safe_int($_GET['page'] ?? 1, 1));
    }

    protected function pagination(int $total, int $perPage, int $page): array
    {
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $lastPage);

        return [
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => $lastPage,
            'offset' => ($page - 1) * $perPage,
            'from' => $total === 0 ? 0 : (($page - 1) * $perPage) + 1,
            'to' => min($total, $page * $perPage),
        ];
    }
}
