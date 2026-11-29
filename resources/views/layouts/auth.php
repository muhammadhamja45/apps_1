<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription ?? 'Masuk ke Pustaka DPR.') ?>">
    <meta name="theme-color" content="#0f2744">
    <title><?= e(($title ?? '') !== '' ? $title . ' — ' . app_name() : app_name()) ?></title>
    <link rel="icon" href="<?= asset('assets/images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <script src="<?= asset('assets/js/lucide.min.js') ?>" defer></script>
    <script src="<?= asset('assets/js/app.js') ?>" defer></script>
</head>
<body class="min-h-full bg-white">
<div class="grid min-h-screen lg:grid-cols-[0.92fr_1.08fr]">
    <aside class="relative hidden flex-col justify-between overflow-hidden bg-navy-900 p-10 text-white lg:flex xl:p-14">
        <div class="relative z-10">
            <a href="<?= url('/') ?>" class="inline-flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-md border border-white/20 bg-white/10">
                    <i data-lucide="library-big" class="h-5 w-5"></i>
                </span>
                <span class="leading-tight">
                    <span class="block font-serif text-xl font-semibold tracking-tight">Pustaka DPR</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.16em] text-slate-400">Rekomendasi E-Book</span>
                </span>
            </a>

            <div class="mt-20 max-w-md">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Sistem Pendukung Keputusan</p>
                <h2 class="mt-5 font-serif text-[34px] font-medium leading-[1.18] tracking-tight text-white xl:text-[40px]">
                    Referensi yang tepat dimulai dari pencarian yang terarah.
                </h2>
                <p class="mt-6 text-sm leading-7 text-slate-300">
                    Telusuri publikasi resmi DPR RI dan temukan e-book yang paling relevan
                    dengan bidang minat akademik Anda melalui perhitungan TOPSIS.
                </p>
            </div>

            <ul class="mt-12 space-y-4 text-sm text-slate-300">
                <li class="flex items-start gap-3">
                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"></i>
                    <span>Delapan kriteria penilaian akademik yang transparan.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"></i>
                    <span>Peringkat rekomendasi disertai nilai preferensi.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"></i>
                    <span>Riwayat perhitungan tersimpan untuk keperluan penelitian.</span>
                </li>
            </ul>
        </div>

        <div class="relative z-10 border-t border-white/10 pt-6 text-xs leading-5 text-slate-400">
            Sumber publikasi: portal e-media resmi DPR RI. Platform ini digunakan untuk keperluan penelitian akademik.
        </div>

        <div aria-hidden="true" class="absolute -right-24 top-24 h-80 w-80 rounded-full border border-white/5"></div>
        <div aria-hidden="true" class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full border border-white/5"></div>
    </aside>

    <main class="flex min-h-screen flex-col">
        <div class="flex items-center justify-between px-5 py-5 lg:hidden">
            <a href="<?= url('/') ?>" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-navy-900 text-white">
                    <i data-lucide="library-big" class="h-[18px] w-[18px]"></i>
                </span>
                <span class="font-serif text-lg font-semibold text-navy-900">Pustaka DPR</span>
            </a>
            <a href="<?= url('/') ?>" class="text-xs font-medium text-slate-500 hover:text-navy-900">Beranda</a>
        </div>

        <div class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-[420px]">
                <?php $authFlashes = pull_flashes(); ?>
                <?php if ($authFlashes !== []): ?>
                    <div class="mb-6 space-y-2">
                        <?php foreach ($authFlashes as $flash): ?>
                            <?php
                            $type = $flash['type'] ?? 'info';
                            $styles = [
                                'success' => ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'circle-check'],
                                'error' => ['border-red-200', 'bg-red-50', 'text-red-800', 'circle-alert'],
                                'warning' => ['border-amber-200', 'bg-amber-50', 'text-amber-900', 'triangle-alert'],
                                'info' => ['border-blue-200', 'bg-blue-50', 'text-blue-800', 'info'],
                            ];
                            [$border, $background, $text, $icon] = $styles[$type] ?? $styles['info'];
                            ?>
                            <div class="flex items-start gap-3 rounded-md border <?= $border ?> <?= $background ?> px-4 py-3">
                                <i data-lucide="<?= e($icon) ?>" class="mt-0.5 h-4 w-4 shrink-0 <?= $text ?>"></i>
                                <p class="text-sm <?= $text ?>"><?= e($flash['message'] ?? '') ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?= $content ?>
            </div>
        </div>
    </main>
</div>
</body>
</html>
