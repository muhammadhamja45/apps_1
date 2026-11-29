<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\User;

final class AccountController extends BaseController
{
    public function show(): void
    {
        $this->render('admin/account', [
            'title' => 'Akun Saya',
            'pageDescription' => 'Kelola data akun administrator dan kata sandi.',
            'account' => User::find((int) $this->user['id']),
        ], 'layouts/admin');
    }

    public function updateProfile(): void
    {
        $userId = (int) $this->user['id'];

        $data = $this->validate([
            'name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:160',
        ], '/admin/akun');

        if (User::emailExistsExcept((string) $data['email'], $userId)) {
            flash('error', 'Email tersebut sudah digunakan akun lain.');
            redirect('/admin/akun');
        }

        User::updateAccount($userId, (string) $data['name'], (string) $data['email']);
        log_activity('account.update', 'Memperbarui data akun administrator', 'user', $userId);
        flash('success', 'Data akun berhasil diperbarui.');
        redirect('/admin/akun');
    }

    public function updatePassword(): void
    {
        $userId = (int) $this->user['id'];

        $data = $this->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], '/admin/akun');

        $currentHash = User::passwordHash($userId);
        if ($currentHash === null || !password_verify((string) $data['current_password'], $currentHash)) {
            flash('error', 'Kata sandi saat ini tidak sesuai.');
            redirect('/admin/akun');
        }

        User::updatePasswordHash($userId, password_hash((string) $data['password'], PASSWORD_DEFAULT));
        log_activity('account.password', 'Mengubah kata sandi administrator', 'user', $userId);
        flash('success', 'Kata sandi berhasil diperbarui.');
        redirect('/admin/akun');
    }
}
