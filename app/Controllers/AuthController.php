<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\StudentProfile;
use App\Models\User;

final class AuthController extends BaseController
{
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'title' => 'Masuk',
            'pageDescription' => 'Masuk ke akun Pustaka DPR untuk mengakses rekomendasi e-book.',
        ], 'layouts/auth');
    }

    public function login(): void
    {
        if ($this->loginLocked()) {
            $remaining = (int) ceil((($_SESSION['_login_attempts']['locked_until'] ?? time()) - time()) / 60);
            flash('error', 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam ' . max(1, $remaining) . ' menit.');
            redirect('/login');
        }

        $data = $this->validate([
            'email' => 'required|email|max:160',
            'password' => 'required|string',
        ], '/login');

        $user = User::findByEmail((string) $data['email']);

        if ($user === null || !(bool) $user['is_active'] || !password_verify((string) $data['password'], (string) $user['password_hash'])) {
            $this->registerFailedAttempt();
            log_activity('auth.login_failed', 'Percobaan masuk gagal untuk ' . $data['email']);
            flash('error', 'Email atau kata sandi tidak sesuai.');
            set_old_input(['email' => $data['email']]);
            redirect('/login');
        }

        unset($_SESSION['_login_attempts']);
        clear_old_input();

        login_user($user);
        User::updateLastLogin((int) $user['id']);
        log_activity('auth.login', 'Berhasil masuk ke aplikasi', 'user', (int) $user['id'], (int) $user['id']);

        flash('success', 'Selamat datang kembali, ' . $user['name'] . '.');

        redirect($user['role'] === 'admin' ? '/admin' : '/dashboard');
    }

    public function showRegister(): void
    {
        $this->render('auth/register', [
            'title' => 'Registrasi Mahasiswa',
            'pageDescription' => 'Buat akun mahasiswa untuk memperoleh rekomendasi e-book DPR RI.',
        ], 'layouts/auth');
    }

    public function register(): void
    {
        $data = $this->validate([
            'name' => 'required|string|min:3|max:120',
            'email' => 'required|email|max:160',
            'password' => 'required|string|min:8|confirmed',
            'nim' => 'max:30',
            'study_program' => 'max:120',
            'faculty' => 'max:120',
            'semester' => 'integer|min:1|max:20',
        ], '/register');

        if (User::emailExists((string) $data['email'])) {
            set_old_input($_POST);
            flash('error', 'Email tersebut sudah terdaftar. Silakan masuk atau gunakan email lain.');
            redirect('/register');
        }

        if (!empty($data['nim']) && StudentProfile::nimExists((string) $data['nim'])) {
            set_old_input($_POST);
            flash('error', 'NIM tersebut sudah digunakan oleh akun lain.');
            redirect('/register');
        }

        try {
            $userId = User::create(
                (string) $data['name'],
                (string) $data['email'],
                password_hash((string) $data['password'], PASSWORD_DEFAULT),
                'student'
            );

            StudentProfile::upsert($userId, [
                'nim' => $data['nim'] ?? null,
                'study_program' => $data['study_program'] ?? null,
                'faculty' => $data['faculty'] ?? null,
                'semester' => $data['semester'] ?? null,
                'interest_field' => null,
                'bio' => null,
            ]);

            log_activity('auth.register', 'Mendaftarkan akun mahasiswa baru', 'user', $userId, $userId);
        } catch (\Throwable $exception) {
            error_log('Registrasi gagal: ' . $exception->getMessage());
            set_old_input($_POST);
            flash('error', 'Registrasi belum dapat diproses. Silakan coba kembali.');
            redirect('/register');
        }

        $user = User::find($userId);
        if ($user !== null) {
            login_user($user);
            User::updateLastLogin($userId);
            clear_old_input();
            flash('success', 'Akun berhasil dibuat. Anda dapat melihat rekomendasi dan menyimpan hasil perhitungan.');
            redirect('/dashboard');
        }

        flash('success', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('/login');
    }

    public function logout(): void
    {
        if (auth_check()) {
            log_activity('auth.logout', 'Keluar dari aplikasi');
        }

        logout_user();
        session_regenerate_id(true);
        flash('success', 'Anda telah keluar dari aplikasi.');
        redirect('/');
    }

    private function loginLocked(): bool
    {
        $attempts = $_SESSION['_login_attempts'] ?? null;
        if (!is_array($attempts)) {
            return false;
        }

        if ((int) ($attempts['locked_until'] ?? 0) > time()) {
            return true;
        }

        if ((int) ($attempts['locked_until'] ?? 0) > 0 && (int) $attempts['locked_until'] <= time()) {
            unset($_SESSION['_login_attempts']);
        }

        return false;
    }

    private function registerFailedAttempt(): void
    {
        $attempts = $_SESSION['_login_attempts'] ?? ['count' => 0, 'first_at' => time(), 'locked_until' => 0];

        if (time() - (int) ($attempts['first_at'] ?? time()) > 900) {
            $attempts = ['count' => 0, 'first_at' => time(), 'locked_until' => 0];
        }

        $attempts['count'] = (int) ($attempts['count'] ?? 0) + 1;

        if ($attempts['count'] >= 5) {
            $attempts['locked_until'] = time() + 900;
        }

        $_SESSION['_login_attempts'] = $attempts;
    }
}
