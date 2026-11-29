<?php
$firstName = explode(' ', trim((string) ($user['name'] ?? 'Mahasiswa')))[0];
$interestCount = count($interests);
$demoScores = !empty($readiness['demo_scores']);
$canRun = !empty($readiness['can_run']);
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Dashboard mahasiswa</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl"><?= e(time_greeting()) ?>, <?= e($firstName) ?>.</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                    Ringkasan koleksi, rekomendasi terakhir, dan aktivitas akademik Anda di Pustaka DPR.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="<?= url('/rekomendasi') ?>" class="btn btn-primary">
                    <i data-lucide="sparkles" class="h-4 w-4"></i>
                    Rekomendasi baru
                </a>
                <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary">
                    <i data-lucide="book-open" class="h-4 w-4"></i>
                    Jelajahi
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php if ($interestCount === 0): ?>
        <div class="mb-6 flex flex-col gap-4 rounded-md border border-amber-200 bg-amber-50 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <i data-lucide="compass" class="mt-0.5 h-5 w-5 shrink-0 text-amber-700"></i>
                <div>
                    <p class="text-sm font-semibold text-amber-900">Lengkapi bidang minat akademik</p>
                    <p class="mt-1 text-sm leading-6 text-amber-800">
                        Pilih bidang dan subbidang agar sistem dapat menghitung kesesuaian minat pada rekomendasi TOPSIS.
                    </p>
                </div>
            </div>
            <a href="<?= url('/profil') ?>" class="btn btn-secondary btn-sm shrink-0">Atur minat</a>
        </div>
    <?php endif; ?>

    <?php if ($demoScores): ?>
        <div class="mb-6 flex items-start gap-3 rounded-md border border-slate-200 bg-slate-50 p-4">
            <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500"></i>
            <p class="text-xs leading-5 text-slate-500">
                Sebagian data penilaian kriteria saat ini berstatus <span class="font-semibold text-slate-700">DEMO</span>.
                Hasil rekomendasi tetap dapat ditelusuri, tetapi belum merepresentasikan penilaian akademik final.
            </p>
        </div>
    <?php endif; ?>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Koleksi e-book</p>
                <i data-lucide="library" class="h-4 w-4 text-slate-300"></i>
            </div>
            <p class="stat-value mt-3"><?= (int) $totalEbooks ?></p>
            <p class="mt-2 text-xs text-slate-500">Publikasi DPR RI terdaftar</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Favorit</p>
                <i data-lucide="bookmark" class="h-4 w-4 text-slate-300"></i>
            </div>
            <p class="stat-value mt-3"><?= (int) $favoriteCount ?></p>
            <p class="mt-2 text-xs text-slate-500">E-book yang Anda simpan</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Perhitungan</p>
                <i data-lucide="chart-no-axes-combined" class="h-4 w-4 text-slate-300"></i>
            </div>
            <p class="stat-value mt-3"><?= (int) $calculationCount ?></p>
            <p class="mt-2 text-xs text-slate-500">Rekomendasi TOPSIS tersimpan</p>
        </div>
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Minat</p>
                <i data-lucide="compass" class="h-4 w-4 text-slate-300"></i>
            </div>
            <p class="stat-value mt-3"><?= $interestCount ?></p>
            <p class="mt-2 text-xs text-slate-500">Subbidang kajian dipilih</p>
        </div>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="space-y-8 lg:col-span-8">
            <div class="card">
                <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-serif text-xl font-medium text-navy-900">Rekomendasi terakhir</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            <?php if ($latestCalculation !== null): ?>
                                <?= e(format_date_id($latestCalculation['created_at'], true)) ?>
                                · <?= (int) $latestCalculation['candidate_count'] ?> alternatif
                            <?php else: ?>
                                Belum ada perhitungan yang dijalankan
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php if ($latestCalculation !== null): ?>
                        <a href="<?= url('/rekomendasi/' . (int) $latestCalculation['id']) ?>" class="btn btn-secondary btn-sm">
                            Lihat hasil lengkap
                            <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ($latestCalculation === null): ?>
                    <div class="p-8 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <i data-lucide="sparkles" class="h-5 w-5"></i>
                        </span>
                        <p class="mt-4 text-sm font-medium text-navy-900">Belum ada rekomendasi</p>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                            Tentukan bidang minat Anda, lalu jalankan perhitungan TOPSIS untuk memperoleh urutan e-book yang relevan.
                        </p>
                        <a href="<?= url('/rekomendasi') ?>" class="btn btn-primary btn-sm mt-5">Mulai rekomendasi</a>
                    </div>
                <?php else: ?>
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($topDetails as $detail): ?>
                            <?php $relevance = score_relevance((float) $detail['preference']); ?>
                            <div class="flex items-center gap-4 p-4 sm:p-5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy-900 font-serif text-sm font-medium text-white">
                                    <?= (int) $detail['rank_position'] ?>
                                </span>
                                <div class="w-12 shrink-0 sm:w-14">
                                    <div class="cover-frame">
                                        <img src="<?= e(!empty($detail['cover_url']) ? $detail['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                             alt="Sampul <?= e($detail['title']) ?>" <?= !empty($detail['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"
                                       class="line-clamp-2 font-serif text-base font-medium leading-snug text-navy-900 hover:text-accent-700">
                                        <?= e($detail['title']) ?>
                                    </a>
                                    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                        <span><?= !empty($detail['category_name']) ? e($detail['category_name']) : 'Tanpa kategori' ?></span>
                                        <span aria-hidden="true">·</span>
                                        <span><?= $detail['publication_year'] ? (int) $detail['publication_year'] : 'Tahun belum tercatat' ?></span>
                                    </div>
                                </div>
                                <div class="w-24 shrink-0 text-right">
                                    <p class="tabular font-serif text-lg font-medium text-navy-900"><?= format_number($detail['preference'], 4) ?></p>
                                    <p class="mt-0.5 text-[10px] uppercase tracking-wide text-slate-400">Nilai V</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-200 px-5 py-3">
                        <span class="text-xs text-slate-400">Bidang: <?= e($latestCalculation['interest_field'] ?: '—') ?></span>
                        <a href="<?= url('/rekomendasi/riwayat') ?>" class="text-xs font-medium text-accent-700 hover:text-accent-600">Riwayat rekomendasi</a>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-xl font-medium text-navy-900">E-book terbaru</h2>
                    <a href="<?= url('/jelajahi') ?>" class="text-xs font-medium text-accent-700 hover:text-accent-600">Lihat semua</a>
                </div>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <?php foreach ($latestEbooks as $ebook): ?>
                        <?php $showDescription = false; require base_path('resources/views/partials/ebook-card.php'); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <aside class="space-y-5 lg:col-span-4">
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy-100 font-serif text-base font-semibold text-navy-800">
                            <?= e(mb_strtoupper(mb_substr((string) $user['name'], 0, 1))) ?>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-navy-900"><?= e($user['name']) ?></p>
                            <p class="text-xs text-slate-500"><?= e($profile['study_program'] ?? 'Program studi belum diisi') ?></p>
                        </div>
                    </div>
                    <a href="<?= url('/profil') ?>" class="text-slate-400 hover:text-navy-900" title="Ubah profil">
                        <i data-lucide="pencil" class="h-4 w-4"></i>
                    </a>
                </div>

                <dl class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">NIM</dt>
                        <dd class="font-medium text-slate-700"><?= e($profile['nim'] ?? '—') ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Semester</dt>
                        <dd class="font-medium text-slate-700"><?= !empty($profile['semester']) ? (int) $profile['semester'] : '—' ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Bidang minat</dt>
                        <dd class="font-medium text-slate-700"><?= e($profile['interest_field'] ?? 'Belum diatur') ?></dd>
                    </div>
                </dl>

                <?php if ($interests !== []): ?>
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Subbidang dipilih</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <?php foreach ($interests as $interest): ?>
                                <span class="badge badge-blue"><?= e($interest['name']) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-medium text-navy-900">Kategori populer</h2>
                    <a href="<?= url('/jelajahi') ?>" class="text-[11px] text-slate-400 hover:text-navy-900">Semua</a>
                </div>
                <div class="mt-3 space-y-2.5">
                    <?php foreach ($popularCategories as $category): ?>
                        <a href="<?= url('/jelajahi?category=' . (int) $category['id']) ?>"
                           class="flex items-center justify-between gap-3 rounded-md px-2 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-navy-900">
                            <span class="flex items-center gap-2">
                                <i data-lucide="tags" class="h-3.5 w-3.5 text-slate-400"></i>
                                <?= e($category['name']) ?>
                            </span>
                            <span class="text-xs text-slate-400"><?= (int) $category['ebook_count'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-lg font-medium text-navy-900">Aktivitas terakhir</h2>
                    <a href="<?= url('/riwayat') ?>" class="text-[11px] text-slate-400 hover:text-navy-900">Riwayat</a>
                </div>
                <?php if ($recentActivity === []): ?>
                    <p class="mt-3 text-xs leading-5 text-slate-500">Belum ada aktivitas tercatat.</p>
                <?php else: ?>
                    <ul class="mt-4 space-y-3">
                        <?php foreach ($recentActivity as $activity): ?>
                            <?php $meta = activity_meta((string) $activity['action']); ?>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                    <i data-lucide="<?= e($meta['icon']) ?>" class="h-3.5 w-3.5"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium leading-5 text-slate-700"><?= e($meta['label']) ?></p>
                                    <p class="line-clamp-2 text-[11px] leading-4 text-slate-400"><?= e($activity['description'] ?? '') ?></p>
                                    <p class="mt-0.5 text-[10px] text-slate-400"><?= e(format_date_id($activity['created_at'], true)) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</section>
