<?php
$role = $user['role'] ?? null;
$initial = $user !== null ? mb_strtoupper(mb_substr((string) $user['name'], 0, 1)) : '';
$sections = [
    [
        'label' => 'Ringkasan',
        'items' => [
            ['label' => 'Dashboard', 'path' => '/admin', 'icon' => 'layout-dashboard', 'exact' => true],
        ],
    ],
    [
        'label' => 'Katalog',
        'items' => [
            ['label' => 'E-Book', 'path' => '/admin/ebooks', 'icon' => 'book-open'],
            ['label' => 'Kategori', 'path' => '/admin/kategori', 'icon' => 'tags'],
            ['label' => 'Bidang Kajian', 'path' => '/admin/bidang', 'icon' => 'layers'],
        ],
    ],
    [
        'label' => 'TOPSIS',
        'items' => [
            ['label' => 'Kriteria & Bobot', 'path' => '/admin/kriteria', 'icon' => 'scale'],
            ['label' => 'Penilaian E-Book', 'path' => '/admin/penilaian', 'icon' => 'clipboard-list'],
            ['label' => 'Riwayat Perhitungan', 'path' => '/admin/perhitungan', 'icon' => 'chart-no-axes-combined'],
            ['label' => 'Laporan PDF', 'path' => '/admin/laporan', 'icon' => 'file-down'],
        ],
    ],
    [
        'label' => 'Pengguna',
        'items' => [
            ['label' => 'Mahasiswa', 'path' => '/admin/mahasiswa', 'icon' => 'users-round'],
            ['label' => 'Akun Saya', 'path' => '/admin/akun', 'icon' => 'user-round'],
        ],
    ],
];
?>
<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription ?? 'Panel administrator Pustaka DPR.') ?>">
    <meta name="theme-color" content="#0f2744">
    <title><?= e(($title ?? '') !== '' ? $title . ' — ' . app_name() : app_name()) ?></title>
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/lucide.min.js') ?>" defer></script>
    <?php if (!empty($useCharts)): ?>
        <script src="<?= asset('assets/js/chart.min.js') ?>" defer></script>
    <?php endif; ?>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="min-h-full bg-slate-50">
<a href="#admin-main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-navy-900 focus:px-4 focus:py-2 focus:text-sm focus:text-white">
    Lompat ke konten utama
</a>

<div class="min-h-screen lg:pl-64">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-64 flex-col bg-navy-950 no-print lg:flex">
        <div class="flex h-16 items-center justify-between gap-3 border-b border-white/10 px-5">
            <a href="<?= url('/admin') ?>" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-md border border-white/15 bg-white/10 text-white">
                    <i data-lucide="library-big" class="h-[18px] w-[18px]"></i>
                </span>
                <span class="leading-tight">
                    <span class="block font-serif text-[18px] font-semibold text-white">Pustaka DPR</span>
                    <span class="block text-[9px] font-medium uppercase tracking-[0.16em] text-slate-400">Panel Administrator</span>
                </span>
            </a>
            <button type="button" data-nav-toggle="#admin-sidebar" aria-label="Tutup menu"
                    class="rounded p-1.5 text-slate-400 hover:bg-white/10 hover:text-white lg:hidden">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-6" aria-label="Navigasi administrator">
            <?php foreach ($sections as $section): ?>
                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500"><?= e($section['label']) ?></p>
                    <div class="mt-2 space-y-0.5">
                        <?php foreach ($section['items'] as $item): ?>
                            <?php
                            $active = !empty($item['exact'])
                                ? current_path() === $item['path']
                                : is_current($item['path']);
                            ?>
                            <a href="<?= url($item['path']) ?>" class="sidebar-link <?= $active ? 'is-active' : '' ?>">
                                <i data-lucide="<?= e($item['icon']) ?>"></i>
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="border-t border-white/10 p-3">
            <a href="<?= url('/') ?>" class="sidebar-link">
                <i data-lucide="external-link"></i>
                Lihat situs publik
            </a>
            <form method="post" action="<?= url('/logout') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-link w-full text-left text-red-300 hover:text-red-200">
                    <i data-lucide="log-out" class="!text-red-300"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur no-print">
            <div class="flex h-16 items-center justify-between gap-4 px-5 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" data-nav-toggle="#admin-sidebar" aria-expanded="false" aria-controls="admin-sidebar"
                            class="btn btn-ghost btn-icon lg:hidden">
                        <i data-lucide="menu" class="h-5 w-5"></i>
                        <span class="sr-only">Buka menu</span>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Administrasi</p>
                        <p class="truncate text-sm font-semibold text-navy-900"><?= e($title ?? 'Panel Administrator') ?></p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <a href="<?= url('/jelajahi') ?>" class="hidden items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-navy-900 sm:inline-flex">
                        <i data-lucide="book-open" class="h-3.5 w-3.5"></i>
                        Katalog publik
                    </a>
                    <div class="hidden h-6 w-px bg-slate-200 sm:block"></div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy-100 text-xs font-semibold text-navy-800"><?= e($initial) ?></span>
                        <div class="hidden leading-tight sm:block">
                            <p class="max-w-[160px] truncate text-xs font-semibold text-navy-900"><?= e($user['name'] ?? 'Administrator') ?></p>
                            <p class="text-[10px] uppercase tracking-wide text-slate-400">Administrator</p>
                        </div>
                    </div>
                    <form method="post" action="<?= url('/logout') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-ghost btn-icon" title="Keluar">
                            <i data-lucide="log-out" class="h-4 w-4"></i>
                            <span class="sr-only">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <div class="pointer-events-none fixed inset-x-0 top-20 z-40 flex justify-center px-4 sm:justify-end sm:px-6">
            <div class="w-full max-w-sm space-y-2">
                <?php require base_path('resources/views/partials/flash.php'); ?>
            </div>
        </div>

        <main id="admin-main" class="flex-1 px-5 py-7 lg:px-8 lg:py-9">
            <div class="mx-auto w-full max-w-7xl">
                <?= $content ?>
            </div>
        </main>

        <footer class="border-t border-slate-200 px-5 py-4 text-[11px] text-slate-400 no-print lg:px-8">
            Pustaka DPR — Sistem Pendukung Keputusan Rekomendasi E-Book DPR RI menggunakan metode TOPSIS.
        </footer>
    </div>
</div>
</body>
</html>
