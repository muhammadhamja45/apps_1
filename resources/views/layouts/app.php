<?php
$role = $user['role'] ?? null;
$initial = $user !== null ? mb_strtoupper(mb_substr((string) $user['name'], 0, 1)) : '';
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription ?? 'Sistem rekomendasi e-book DPR RI berbasis metode TOPSIS.') ?>">
    <meta name="theme-color" content="#0f2744">
    <title><?= e(($title ?? '') !== '' ? $title . ' — ' . app_name() : app_name()) ?></title>
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/lucide.min.js') ?>" defer></script>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="flex min-h-full flex-col bg-white">
<a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-navy-900 focus:px-4 focus:py-2 focus:text-sm focus:text-white">
    Lompat ke konten utama
</a>

<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur no-print">
    <div class="container-page flex h-16 items-center justify-between gap-6">
        <a href="<?= url('/') ?>" class="flex shrink-0 items-center gap-2.5" aria-label="Pustaka DPR — beranda">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-navy-900 text-white">
                <i data-lucide="library-big" class="h-[18px] w-[18px]"></i>
            </span>
            <span class="leading-tight">
                <span class="block font-serif text-[19px] font-semibold tracking-tight text-navy-900">Pustaka DPR</span>
                <span class="hidden text-[10px] font-medium uppercase tracking-[0.14em] text-slate-400 sm:block">Rekomendasi E-Book</span>
            </span>
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Navigasi utama">
            <a href="<?= url('/') ?>" class="nav-link <?= current_path() === '/' ? 'is-active' : '' ?>">Beranda</a>
            <a href="<?= url('/jelajahi') ?>" class="nav-link <?= is_current('/jelajahi') || is_current('/ebook') ? 'is-active' : '' ?>">Jelajahi E-Book</a>
            <?php if ($role === 'student'): ?>
                <a href="<?= url('/rekomendasi') ?>" class="nav-link <?= is_current('/rekomendasi') ? 'is-active' : '' ?>">Rekomendasi</a>
            <?php endif; ?>
            <a href="<?= url('/tentang') ?>" class="nav-link <?= is_current('/tentang') ? 'is-active' : '' ?>">Tentang</a>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <?php if ($role === null): ?>
                <a href="<?= url('/login') ?>" class="btn btn-ghost">Masuk</a>
                <a href="<?= url('/register') ?>" class="btn btn-primary">Daftar</a>
            <?php else: ?>
                <a href="<?= url($role === 'admin' ? '/admin' : '/dashboard') ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="<?= $role === 'admin' ? 'shield-check' : 'layout-dashboard' ?>" class="h-3.5 w-3.5"></i>
                    <?= $role === 'admin' ? 'Panel Admin' : 'Dashboard' ?>
                </a>

                <details class="relative">
                    <summary class="summary-clean flex cursor-pointer items-center gap-2.5 rounded-md px-1.5 py-1.5 transition hover:bg-slate-50">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy-100 text-xs font-semibold text-navy-800"><?= e($initial) ?></span>
                        <span class="hidden text-left sm:block">
                            <span class="block max-w-[150px] truncate text-xs font-semibold text-navy-900"><?= e($user['name']) ?></span>
                            <span class="block text-[10px] uppercase tracking-wide text-slate-400"><?= $role === 'admin' ? 'Administrator' : 'Mahasiswa' ?></span>
                        </span>
                        <i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-400"></i>
                    </summary>

                    <div class="absolute right-0 z-50 mt-2 w-56 rounded-lg border border-slate-200 bg-white p-1.5 shadow-lift">
                        <?php if ($role === 'student'): ?>
                            <a href="<?= url('/dashboard') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Dashboard
                            </a>
                            <a href="<?= url('/profil') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="user-round" class="h-4 w-4"></i> Profil & Minat
                            </a>
                            <a href="<?= url('/favorit') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="bookmark" class="h-4 w-4"></i> Favorit
                            </a>
                            <a href="<?= url('/riwayat') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="history" class="h-4 w-4"></i> Riwayat
                            </a>
                        <?php else: ?>
                            <a href="<?= url('/admin') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i> Dashboard Admin
                            </a>
                            <a href="<?= url('/admin/penilaian') ?>" class="flex items-center gap-2 rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-navy-900">
                                <i data-lucide="clipboard-list" class="h-4 w-4"></i> Penilaian
                            </a>
                        <?php endif; ?>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="post" action="<?= url('/logout') ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                <i data-lucide="log-out" class="h-4 w-4"></i> Keluar
                            </button>
                        </form>
                    </div>
                </details>
            <?php endif; ?>
        </div>

        <button type="button" data-nav-toggle="#mobile-nav" aria-expanded="false" aria-controls="mobile-nav"
                class="btn btn-ghost btn-icon lg:hidden">
            <i data-lucide="menu" class="h-5 w-5"></i>
            <span class="sr-only">Buka navigasi</span>
        </button>
    </div>

    <div id="mobile-nav" class="hidden border-t border-slate-200 bg-white lg:hidden">
        <nav class="container-page flex flex-col py-3" aria-label="Navigasi seluler">
            <a href="<?= url('/') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="<?= url('/jelajahi') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Jelajahi E-Book</a>
            <?php if ($role === 'student'): ?>
                <a href="<?= url('/rekomendasi') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Rekomendasi</a>
                <a href="<?= url('/dashboard') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Dashboard</a>
                <a href="<?= url('/profil') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Profil & Minat</a>
                <a href="<?= url('/favorit') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Favorit</a>
                <a href="<?= url('/riwayat') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Riwayat</a>
            <?php elseif ($role === 'admin'): ?>
                <a href="<?= url('/admin') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Panel Admin</a>
            <?php endif; ?>
            <a href="<?= url('/tentang') ?>" class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">Tentang</a>

            <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3">
                <?php if ($role === null): ?>
                    <a href="<?= url('/login') ?>" class="btn btn-secondary flex-1">Masuk</a>
                    <a href="<?= url('/register') ?>" class="btn btn-primary flex-1">Daftar</a>
                <?php else: ?>
                    <form method="post" action="<?= url('/logout') ?>" class="w-full">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-secondary w-full">
                            <i data-lucide="log-out" class="h-4 w-4"></i> Keluar dari akun
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<div class="pointer-events-none fixed inset-x-0 top-20 z-50 flex justify-center px-4 sm:justify-end sm:px-6">
    <div class="w-full max-w-sm space-y-2">
        <?php require base_path('resources/views/partials/flash.php'); ?>
    </div>
</div>

<main id="main-content" class="flex-1">
    <?= $content ?>
</main>

<footer class="border-t border-slate-200 bg-[#fbfaf7] no-print">
    <div class="container-page py-12">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-navy-900 text-white">
                        <i data-lucide="library-big" class="h-[18px] w-[18px]"></i>
                    </span>
                    <span class="font-serif text-lg font-semibold text-navy-900">Pustaka DPR</span>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-6 text-slate-500">
                    Platform pendukung keputusan yang membantu mahasiswa menemukan publikasi DPR RI
                    berdasarkan penilaian kriteria menggunakan metode TOPSIS.
                </p>
                <p class="mt-4 text-xs leading-5 text-slate-400">
                    Aplikasi penelitian skripsi Teknik Informatika. Bukan situs resmi Dewan Perwakilan Rakyat Republik Indonesia.
                </p>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">Navigasi</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="<?= url('/') ?>" class="text-slate-600 hover:text-navy-900">Beranda</a></li>
                    <li><a href="<?= url('/jelajahi') ?>" class="text-slate-600 hover:text-navy-900">Jelajahi E-Book</a></li>
                    <li><a href="<?= url('/tentang') ?>" class="text-slate-600 hover:text-navy-900">Tentang</a></li>
                    <?php if ($role === 'student'): ?>
                        <li><a href="<?= url('/rekomendasi') ?>" class="text-slate-600 hover:text-navy-900">Rekomendasi</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">Sumber Data</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li>
                        <a href="https://emedia.dpr.go.id/publishing/e-book" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-slate-600 hover:text-navy-900">
                            E-Media DPR RI
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </li>
                    <li class="text-xs leading-5 text-slate-400">
                        Metadata dan tautan publikasi berasal dari portal resmi e-media DPR RI.
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">Metode</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-600">
                    <li>TOPSIS</li>
                    <li>8 kriteria penelitian</li>
                    <li>Skala penilaian <?= format_number(setting('score_min', 1), 0) ?>–<?= format_number(setting('score_max', 5), 0) ?></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-slate-200 pt-6 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= date('Y') ?> Pustaka DPR. Dikembangkan untuk keperluan penelitian akademik.</p>
            <p>Seluruh hak cipta publikasi tetap milik DPR RI.</p>
        </div>
    </div>
</footer>
</body>
</html>
