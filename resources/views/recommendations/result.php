<?php
$top = array_slice($details, 0, 3);
$topPreference = $details !== [] ? (float) $details[0]['preference'] : 0.0;
$demoScores = setting_is_demo('demo_scores');
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-9 lg:py-12">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-400" aria-label="Breadcrumb">
            <a href="<?= url('/dashboard') ?>" class="hover:text-navy-900">Dashboard</a>
            <span>/</span>
            <a href="<?= url('/rekomendasi') ?>" class="hover:text-navy-900">Rekomendasi</a>
            <span>/</span>
            <span class="text-slate-600">Hasil #<?= (int) $calculation['id'] ?></span>
        </nav>

        <div class="mt-5 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow">Hasil perhitungan TOPSIS</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Hasil Ranking Tersimpan</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Peringkat berikut dihitung dari <?= count($criteria) ?> kriteria aktif dan
                    <?= (int) $calculation['candidate_count'] ?> alternatif e-book.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="<?= url('/rekomendasi/' . (int) $calculation['id'] . '/perhitungan') ?>" class="btn btn-primary btn-sm">
                    <i data-lucide="sigma" class="h-3.5 w-3.5"></i>
                    Detail perhitungan
                </a>
                <a href="<?= url('/rekomendasi/' . (int) $calculation['id'] . '/ekspor') ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    Ekspor CSV
                </a>
                <a href="<?= url('/rekomendasi') ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
                    Hitung ulang
                </a>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5">
                <i data-lucide="calendar" class="h-3.5 w-3.5 text-slate-400"></i>
                <?= e(format_date_id($calculation['created_at'], true)) ?>
            </span>
            <?php if (!empty($calculation['interest_field'])): ?>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="compass" class="h-3.5 w-3.5 text-slate-400"></i>
                    Bidang <?= e($calculation['interest_field']) ?>
                </span>
            <?php endif; ?>
            <?php if ($subjectNames !== []): ?>
                <span class="inline-flex flex-wrap items-center gap-1.5">
                    <i data-lucide="layers" class="h-3.5 w-3.5 text-slate-400"></i>
                    Subbidang: <?= e(implode(', ', array_map('strval', $subjectNames))) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php if ($demoScores): ?>
        <div class="mb-5 flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-4">
            <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
            <p class="text-sm leading-6 text-amber-900">
                <span class="font-semibold">Hasil ini menggunakan data penilaian DEMO.</span>
                Gunakan hasil sebagai demonstrasi alur TOPSIS. Untuk penelitian, ganti nilai kriteria dengan
                penilaian akademik yang sebenarnya.
            </p>
        </div>
    <?php endif; ?>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card p-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Nilai preferensi tertinggi</p>
            <p class="stat-value mt-2"><?= format_number($topPreference, 4) ?></p>
            <p class="mt-2 text-xs text-slate-500">V = D⁻ / (D⁺ + D⁻)</p>
        </div>
        <div class="card p-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Alternatif dinilai</p>
            <p class="stat-value mt-2"><?= (int) $calculation['candidate_count'] ?></p>
            <p class="mt-2 text-xs text-slate-500">E-book dengan nilai lengkap</p>
        </div>
        <div class="card p-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Dikecualikan</p>
            <p class="stat-value mt-2"><?= (int) $calculation['excluded_count'] ?></p>
            <p class="mt-2 text-xs text-slate-500">Belum memiliki nilai lengkap</p>
        </div>
        <div class="card p-5">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Kriteria aktif</p>
            <p class="stat-value mt-2"><?= count($criteria) ?></p>
            <p class="mt-2 text-xs text-slate-500">Bobot dan jenis tercatat</p>
        </div>
    </div>

    <?php if ($top !== []): ?>
        <div class="mt-8">
            <div class="flex items-end justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-medium text-navy-900">Rekomendasi teratas</h2>
                    <p class="mt-1 text-xs text-slate-500">Alternatif dengan nilai preferensi tertinggi.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-5 md:grid-cols-3">
                <?php foreach ($top as $index => $detail): ?>
                    <?php
                    $relevance = score_relevance((float) $detail['preference']);
                    $barWidth = max(0, min(100, (float) $detail['preference'] * 100));
                    $badgeClass = match ($relevance['tone']) {
                        'emerald' => 'badge-emerald',
                        'blue' => 'badge-blue',
                        'amber' => 'badge-amber',
                        default => 'badge-neutral',
                    };
                    ?>
                    <article class="card relative overflow-hidden <?= $index === 0 ? 'border-navy-900/30 shadow-card' : '' ?>">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                            <span class="inline-flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full <?= $index === 0 ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-600' ?> font-serif text-xs font-semibold">
                                    <?= (int) $detail['rank_position'] ?>
                                </span>
                                <span class="text-[11px] font-medium uppercase tracking-[0.1em] text-slate-400">Peringkat</span>
                            </span>
                            <span class="badge <?= $badgeClass ?>"><?= e($relevance['label']) ?></span>
                        </div>

                        <div class="p-4">
                            <div class="mx-auto w-32">
                                <div class="cover-frame shadow-card">
                                    <img src="<?= e(!empty($detail['cover_url']) ? $detail['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                         alt="Sampul <?= e($detail['title']) ?>" <?= !empty($detail['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                </div>
                            </div>

                            <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"
                               class="mt-4 line-clamp-2 text-center font-serif text-lg font-medium leading-snug text-navy-900 hover:text-accent-700">
                                <?= e($detail['title']) ?>
                            </a>
                            <p class="mt-1 text-center text-[11px] text-slate-500">
                                <?= !empty($detail['category_name']) ? e($detail['category_name']) : 'Tanpa kategori' ?>
                                <?= $detail['publication_year'] ? ' · ' . (int) $detail['publication_year'] : '' ?>
                            </p>

                            <div class="mt-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Nilai preferensi</span>
                                    <span class="tabular font-serif text-lg font-medium text-navy-900"><?= format_number($detail['preference'], 4) ?></span>
                                </div>
                                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-accent-600" style="width: <?= number_format($barWidth, 2, '.', '') ?>%"></div>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-[10px] text-slate-400">
                                    <span>D⁺ <?= format_number($detail['d_plus'], 4) ?></span>
                                    <span>D⁻ <?= format_number($detail['d_minus'], 4) ?></span>
                                </div>
                            </div>

                            <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>" class="btn btn-secondary btn-sm mt-4 w-full">
                                Lihat e-book
                                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="mt-10">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-serif text-2xl font-medium text-navy-900">Peringkat lengkap</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Diurutkan berdasarkan nilai preferensi (V) tertinggi. Nilai ditampilkan hingga empat desimal.
                </p>
            </div>
            <a href="<?= url('/rekomendasi/' . (int) $calculation['id'] . '/perhitungan') ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-accent-700 hover:text-accent-600">
                Lihat seluruh tahapan perhitungan
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>

        <div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="table-base min-w-[760px]">
                    <thead>
                        <tr>
                            <th class="w-16">Rank</th>
                            <th>E-Book</th>
                            <th class="w-36">Kategori</th>
                            <th class="w-32 text-right">Nilai V</th>
                            <th class="w-24 text-right">D⁺</th>
                            <th class="w-24 text-right">D⁻</th>
                            <th class="w-48">Keterangan</th>
                            <th class="w-20 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($details as $detail): ?>
                            <?php
                            $relevance = score_relevance((float) $detail['preference']);
                            $badgeClass = match ($relevance['tone']) {
                                'emerald' => 'badge-emerald',
                                'blue' => 'badge-blue',
                                'amber' => 'badge-amber',
                                default => 'badge-neutral',
                            };
                            $barWidth = max(0, min(100, (float) $detail['preference'] * 100));
                            ?>
                            <tr>
                                <td>
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full <?= (int) $detail['rank_position'] <= 3 ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-600' ?> text-[11px] font-semibold">
                                        <?= (int) $detail['rank_position'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 shrink-0">
                                            <div class="cover-frame">
                                                <img src="<?= e(!empty($detail['cover_url']) ? $detail['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                                     alt="Sampul <?= e($detail['title']) ?>" <?= !empty($detail['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                            </div>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"
                                               class="line-clamp-2 text-xs font-medium text-navy-900 hover:text-accent-700">
                                                <?= e($detail['title']) ?>
                                            </a>
                                            <p class="mt-0.5 text-[10px] text-slate-400"><?= $detail['publication_year'] ? (int) $detail['publication_year'] : 'Tahun belum tercatat' ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-xs text-slate-500"><?= !empty($detail['category_name']) ? e($detail['category_name']) : '—' ?></td>
                                <td class="text-right">
                                    <p class="tabular text-sm font-medium text-navy-900"><?= format_number($detail['preference'], 4) ?></p>
                                    <div class="ml-auto mt-1.5 h-1 w-20 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-accent-600" style="width: <?= number_format($barWidth, 2, '.', '') ?>%"></div>
                                    </div>
                                </td>
                                <td class="tabular text-right text-xs text-slate-500"><?= format_number($detail['d_plus'], 4) ?></td>
                                <td class="tabular text-right text-xs text-slate-500"><?= format_number($detail['d_minus'], 4) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= e($relevance['label']) ?></span></td>
                                <td class="text-right">
                                    <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>" class="btn btn-ghost btn-sm" title="Buka e-book">
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 space-y-2 text-[11px] leading-5 text-slate-400">
            <p>
                Keterangan relevansi merupakan interpretasi presentasional dari nilai preferensi
                (≥ 0,80 sangat direkomendasikan; ≥ 0,60 direkomendasikan; ≥ 0,40 cukup relevan; di bawah 0,40 kurang relevan).
                Keterangan ini bukan bagian dari perhitungan TOPSIS.
            </p>
            <?php if ((int) $calculation['excluded_count'] > 0): ?>
                <p>
                    <?= (int) $calculation['excluded_count'] ?> e-book tidak diikutsertakan karena belum memiliki nilai lengkap
                    pada seluruh kriteria yang dinilai administrator.
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>
