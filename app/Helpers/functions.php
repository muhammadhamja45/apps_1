<?php

declare(strict_types=1);

use App\Config\Database;
use App\Models\User;

/**
 * Path helpers
 */
function base_path(string $path = ''): string
{
    return BASE_PATH . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
}

function storage_path(string $path = ''): string
{
    return base_path('storage' . ($path !== '' ? '/' . ltrim($path, '/\\') : ''));
}

/**
 * Environment
 */
function load_env(string $file): void
{
    if (!is_file($file)) {
        return;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        $value = trim($value);

        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $value = trim($value, "\"'");
        }

        if ($key !== '' && getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);

    if ($value === false || $value === null) {
        return $default;
    }

    return match (strtolower((string) $value)) {
        'true', '(true)' => true,
        'false', '(false)' => false,
        'null', '(null)' => null,
        default => $value,
    };
}

function config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require base_path('app/Config/config.php');
    }

    if ($key === null) {
        return $config;
    }

    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function setting(string $key, mixed $default = null): mixed
{
    static $settings = null;

    if ($settings === null) {
        $settings = [];
        try {
            $rows = Database::connection()->query('SELECT key, value FROM settings')->fetchAll();
            foreach ($rows as $row) {
                $settings[$row['key']] = $row['value'];
            }
        } catch (Throwable) {
            $settings = [];
        }
    }

    return array_key_exists($key, $settings) ? $settings[$key] : $default;
}

function app_name(): string
{
    return (string) config('app.name', 'Pustaka DPR');
}

/**
 * Escaping and URLs
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $base = rtrim((string) config('app.url', ''), '/');

    if ($path === '') {
        return $base . '/';
    }

    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = base_path('public/' . $path);
    $version = is_file($file) ? (string) filemtime($file) : '1';

    return url($path) . '?v=' . $version;
}

function redirect(string $path, int $status = 302): never
{
    header('Location: ' . url($path), true, $status);
    exit;
}

function redirect_back(): never
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $host = parse_url($referer, PHP_URL_HOST);
    $ownHost = parse_url((string) config('app.url', ''), PHP_URL_HOST);
    $requestHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
    $requestHostName = parse_url('http://' . $requestHost, PHP_URL_HOST);

    if ($referer !== '' && ($host === null || $host === $ownHost || $host === $requestHost || $host === $requestHostName)) {
        header('Location: ' . $referer);
        exit;
    }

    redirect(auth_check() ? (is_admin() ? '/admin' : '/dashboard') : '/');
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    return '/' . trim($path, '/');
}

function is_current(string $path): bool
{
    $current = current_path();
    if ($path === '/') {
        return $current === '/';
    }

    return $current === $path || str_starts_with($current, rtrim($path, '/') . '/');
}

function query_with(array $overrides = []): string
{
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        if ($value === null || $value === '') {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
    }

    return http_build_query($params);
}

/**
 * Session, flash, CSRF
 */
function csrf_token(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $token ??= (string) ($_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $sessionToken = $_SESSION['_token'] ?? '';

    return $sessionToken !== '' && $token !== '' && hash_equals($sessionToken, $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);

    return $flashes;
}

function set_old_input(array $input): void
{
    unset($input['password'], $input['password_confirmation'], $input['_token']);
    $_SESSION['_old'] = $input;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function clear_old_input(): void
{
    unset($_SESSION['_old']);
}

/**
 * Authentication
 */
function auth_user(): ?array
{
    static $cached = null;
    static $loaded = false;

    if (!$loaded) {
        $loaded = true;
        $userId = $_SESSION['user_id'] ?? null;

        if ($userId !== null) {
            $cached = User::find((int) $userId);
            if ($cached === null || !(bool) $cached['is_active']) {
                logout_user();
                $cached = null;
            }
        }
    }

    return $cached;
}

function auth_check(): bool
{
    return auth_user() !== null;
}

function is_admin(): bool
{
    return (auth_user()['role'] ?? null) === 'admin';
}

function is_student(): bool
{
    return (auth_user()['role'] ?? null) === 'student';
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['auth_time'] = time();
    $_SESSION['last_activity'] = time();
    $_SESSION['last_regeneration'] = time();
}

function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['auth_time'], $_SESSION['last_regeneration'], $_SESSION['last_activity']);
}

function require_auth(): void
{
    if (!auth_check()) {
        flash('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
        redirect('/login');
    }
}

function require_guest(): void
{
    if (auth_check()) {
        redirect(is_admin() ? '/admin' : '/dashboard');
    }
}

/**
 * Activity logging
 */
function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function log_activity(
    string $action,
    ?string $description = null,
    ?string $entityType = null,
    ?int $entityId = null,
    ?int $userId = null
): void {
    try {
        $statement = Database::connection()->prepare(
            'INSERT INTO activity_logs (user_id, action, description, entity_type, entity_id, ip_address, user_agent)
             VALUES (:user_id, :action, :description, :entity_type, :entity_id, :ip_address, :user_agent)'
        );
        $statement->execute([
            'user_id' => $userId ?? (auth_user()['id'] ?? null),
            'action' => $action,
            'description' => $description,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'ip_address' => client_ip(),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500),
        ]);
    } catch (Throwable) {
        // Log aktivitas tidak boleh menghentikan alur utama aplikasi.
    }
}

/**
 * View rendering
 */
function render_view(string $view, array $data = [], ?string $layout = 'layouts/app'): void
{
    $viewFile = base_path('resources/views/' . $view . '.php');

    if (!is_file($viewFile)) {
        throw new RuntimeException('View tidak ditemukan: ' . $view);
    }

    extract($data, EXTR_SKIP);

    ob_start();
    require $viewFile;
    $content = (string) ob_get_clean();

    if ($layout !== null) {
        $layoutFile = base_path('resources/views/' . $layout . '.php');
        if (!is_file($layoutFile)) {
            throw new RuntimeException('Layout tidak ditemukan: ' . $layout);
        }
        require $layoutFile;
    } else {
        echo $content;
    }
}

function abort(int $status, string $message = ''): never
{
    http_response_code($status);

    $titles = [
        403 => 'Akses ditolak',
        404 => 'Halaman tidak ditemukan',
        419 => 'Sesi formulir telah berakhir',
        429 => 'Terlalu banyak percobaan',
        500 => 'Terjadi kesalahan',
    ];

    $defaults = [
        403 => 'Anda tidak memiliki izin untuk mengakses halaman ini.',
        404 => 'Halaman yang Anda cari tidak tersedia atau sudah dipindahkan.',
        419 => 'Halaman telah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
        429 => 'Silakan tunggu beberapa saat sebelum mencoba kembali.',
        500 => 'Sistem mengalami kendala. Silakan coba kembali beberapa saat lagi.',
    ];

    try {
        render_view('errors/error', [
            'user' => auth_user(),
            'status' => $status,
            'title' => $titles[$status] ?? 'Terjadi kesalahan',
            'message' => $message !== '' ? $message : ($defaults[$status] ?? $defaults[500]),
        ], 'layouts/app');
    } catch (Throwable) {
        echo '<!doctype html><meta charset="utf-8"><title>' . e((string) $status) . '</title>'
            . '<p>' . e($message !== '' ? $message : 'Terjadi kesalahan.') . '</p>';
    }

    exit;
}

/**
 * Formatting helpers
 */
function format_date_id(mixed $value, bool $withTime = false): string
{
    if ($value === null || $value === '') {
        return '—';
    }

    try {
        $date = $value instanceof DateTimeInterface
            ? new DateTimeImmutable($value->format('Y-m-d H:i:s'), new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta')))
            : new DateTimeImmutable((string) $value, new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta')));
    } catch (Throwable) {
        return '—';
    }

    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    $formatted = $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');

    return $withTime ? $formatted . ', ' . $date->format('H:i') . ' WIB' : $formatted;
}

function time_greeting(): string
{
    $hour = (int) (new DateTimeImmutable('now', new DateTimeZone((string) config('app.timezone', 'Asia/Jakarta'))))->format('G');

    if ($hour < 11) {
        return 'Selamat pagi';
    }
    if ($hour < 15) {
        return 'Selamat siang';
    }
    if ($hour < 18) {
        return 'Selamat sore';
    }

    return 'Selamat malam';
}

function excerpt(?string $text, int $limit = 170): string
{
    $clean = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $text)) ?? '');
    if (mb_strlen($clean) <= $limit) {
        return $clean;
    }

    return rtrim(mb_substr($clean, 0, $limit - 1)) . '…';
}

function slugify(string $text): string
{
    $text = mb_strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
    return trim($text, '-') ?: 'item';
}

function format_number(mixed $value, int $decimals = 4): string
{
    if ($value === null || $value === '') {
        return '—';
    }

    return number_format((float) $value, $decimals, ',', '.');
}

function score_relevance(float $value): array
{
    return match (true) {
        $value >= 0.8 => ['label' => 'Sangat direkomendasikan', 'tone' => 'emerald'],
        $value >= 0.6 => ['label' => 'Direkomendasikan', 'tone' => 'blue'],
        $value >= 0.4 => ['label' => 'Cukup relevan', 'tone' => 'amber'],
        default => ['label' => 'Kurang relevan', 'tone' => 'slate'],
    };
}

function criterion_type_label(string $type): string
{
    return $type === 'cost' ? 'Cost' : 'Benefit';
}

function scoring_method_label(string $method): string
{
    return match ($method) {
        'interest_match' => 'Otomatis — minat',
        'field_match' => 'Otomatis — bidang',
        default => 'Penilaian admin',
    };
}

function publication_status_label(string $status): string
{
    return match ($status) {
        'draft' => 'Draf',
        'archived' => 'Diarsipkan',
        default => 'Terbit',
    };
}

function setting_is_demo(string $key): bool
{
    return (string) setting($key, '0') === '1';
}

function safe_int(mixed $value, int $default = 0): int
{
    return filter_var($value, FILTER_VALIDATE_INT) !== false ? (int) $value : $default;
}

function activity_meta(string $action): array
{
    $map = [
        'auth.login' => ['label' => 'Masuk ke aplikasi', 'icon' => 'log-in'],
        'auth.logout' => ['label' => 'Keluar dari aplikasi', 'icon' => 'log-out'],
        'auth.register' => ['label' => 'Registrasi akun', 'icon' => 'user-plus'],
        'auth.login_failed' => ['label' => 'Percobaan masuk gagal', 'icon' => 'shield-alert'],
        'ebook.view' => ['label' => 'Melihat detail e-book', 'icon' => 'eye'],
        'ebook.access' => ['label' => 'Membuka sumber e-book', 'icon' => 'external-link'],
        'ebook.create' => ['label' => 'Menambahkan e-book', 'icon' => 'book-plus'],
        'ebook.update' => ['label' => 'Memperbarui e-book', 'icon' => 'pencil'],
        'ebook.delete' => ['label' => 'Menghapus e-book', 'icon' => 'trash-2'],
        'ebook.import' => ['label' => 'Mengimpor e-book', 'icon' => 'upload'],
        'ebook.sync' => ['label' => 'Sinkronisasi data e-book', 'icon' => 'refresh-cw'],
        'favorite.add' => ['label' => 'Menambahkan favorit', 'icon' => 'bookmark-plus'],
        'favorite.remove' => ['label' => 'Menghapus favorit', 'icon' => 'bookmark-minus'],
        'profile.update' => ['label' => 'Memperbarui profil', 'icon' => 'user-round'],
        'profile.interests' => ['label' => 'Memperbarui minat', 'icon' => 'compass'],
        'profile.password' => ['label' => 'Mengubah kata sandi', 'icon' => 'key-round'],
        'account.update' => ['label' => 'Memperbarui akun admin', 'icon' => 'user-round'],
        'account.password' => ['label' => 'Mengubah kata sandi admin', 'icon' => 'key-round'],
        'topsis.run' => ['label' => 'Menjalankan rekomendasi TOPSIS', 'icon' => 'sparkles'],
        'criteria.weights' => ['label' => 'Memperbarui bobot kriteria', 'icon' => 'scale'],
        'criteria.update' => ['label' => 'Memperbarui kriteria', 'icon' => 'settings-2'],
        'criteria.settings' => ['label' => 'Mengubah skala penilaian', 'icon' => 'sliders-horizontal'],
        'criteria.clear_demo' => ['label' => 'Menghapus data demo', 'icon' => 'eraser'],
        'scores.save' => ['label' => 'Menyimpan nilai kriteria', 'icon' => 'clipboard-check'],
        'scores.save_ebook' => ['label' => 'Menyimpan nilai e-book', 'icon' => 'clipboard-check'],
        'category.create' => ['label' => 'Menambahkan kategori', 'icon' => 'tag'],
        'category.update' => ['label' => 'Memperbarui kategori', 'icon' => 'tag'],
        'category.delete' => ['label' => 'Menghapus kategori', 'icon' => 'tag'],
        'subject.create' => ['label' => 'Menambahkan bidang kajian', 'icon' => 'layers'],
        'subject.update' => ['label' => 'Memperbarui bidang kajian', 'icon' => 'layers'],
        'subject.delete' => ['label' => 'Menghapus bidang kajian', 'icon' => 'layers'],
        'student.toggle' => ['label' => 'Mengubah status mahasiswa', 'icon' => 'user-cog'],
    ];

    return $map[$action] ?? [
        'label' => ucwords(str_replace(['.', '_'], ' ', $action)),
        'icon' => 'activity',
    ];
}

function json_decode_array(mixed $value): array
{
    if (is_array($value)) {
        return $value;
    }

    $decoded = json_decode((string) $value, true);

    return is_array($decoded) ? $decoded : [];
}

function posting(string $key, mixed $default = ''): mixed
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? trim($value) : $value;
}
