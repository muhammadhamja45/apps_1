<?php $demoScores = setting_is_demo('demo_scores'); ?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Ringkasan sistem</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Dashboard Administrator</h1>
        <p class="mt-2 text-sm text-slate-500">Pantau koleksi, kesiapan data, dan aktivitas rekomendasi mahasiswa.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/ebooks/create') ?>" class="btn btn-primary btn-sm">
            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
            Tambah e-book
        </a>
        <a href="<?= url('/admin/penilaian') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="clipboard-list" class="h-3.5 w-3.5"></i>
            Penilaian
        </a>
    </div>
</div>

<?php if ($demoScores): ?>
    <div class="mt-5 flex flex-col gap-3 rounded-md border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
            <p class="text-sm leading-6 text-amber-900">
                <span class="font-semibold">Data penilaian DEMO sedang aktif.</span>
                Hasil rekomendasi belum menggunakan penilaian akademik final.
            </p>
        </div>
        <a href="<?= url('/admin/kriteria') ?>" class="btn btn-secondary btn-sm shrink-0">Kelola data demo</a>
    </div>
<?php endif; ?>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">E-book</p>
            <i data-lucide="book-open" class="h-4 w-4 text-slate-300"></i>
        </div>
        <p class="stat-value mt-2"><?= (int) $totalEbooks ?></p>
        <p class="mt-1 text-xs text-slate-500"><?= (int) $publishedEbooks ?> berstatus terbit</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Mahasiswa</p>
            <i data-lucide="users-round" class="h-4 w-4 text-slate-300"></i>
        </div>
        <p class="stat-value mt-2"><?= (int) $totalStudents ?></p>
        <p class="mt-1 text-xs text-slate-500"><?= (int) $activeStudents ?> akun aktif</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Kategori</p>
            <i data-lucide="tags" class="h-4 w-4 text-slate-300"></i>
        </div>
        <p class="stat-value mt-2"><?= (int) $totalCategories ?></p>
        <p class="mt-1 text-xs text-slate-500"><?= (int) $totalSubjects ?> bidang kajian</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-400">Rekomendasi</p>
            <i data-lucide="chart-no-axes-combined" class="h-4 w-4 text-slate-300"></i>
        </div>
        <p class="stat-value mt-2"><?= (int) $totalCalculations ?></p>
        <p class="mt-1 text-xs text-slate-500"><?= (int) $todayCalculations ?> dijalankan hari ini</p>
    </div>
</div>

<div class="mt-6 grid gap-5 xl:grid-cols-3">
    <div class="card p-5 xl:col-span-1">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-lg font-medium text-navy-900">Kesiapan TOPSIS</h2>
            <span class="badge <?= $readiness['can_run'] ? 'badge-emerald' : 'badge-amber' ?>">
                <?= $readiness['can_run'] ? 'Siap' : 'Perlu perhatian' ?>
            </span>
        </div>
        <ul class="mt-4 space-y-3">
            <li class="flex items-start gap-3">
                <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full <?= $readiness['weights_configured'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' ?>">
                    <i data-lucide="<?= $readiness['weights_configured'] ? 'check' : 'circle-alert' ?>" class="h-3 w-3"></i>
                </span>
                <div class="text-xs leading-5">
                    <p class="font-medium text-slate-700">Bobot kriteria</p>
                    <p class="text-slate-500"><?= $readiness['weights_configured'] ? 'Seluruh kriteria aktif telah berbobot.' : 'Masih ada bobot yang belum diatur.' ?></p>
                </div>
            </li>
            <li class="flex items-start gap-3">
                <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full <?= $readiness['missing_scores'] === 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' ?>">
                    <i data-lucide="<?= $readiness['missing_scores'] === 0 ? 'check' : 'circle-alert' ?>" class="h-3 w-3"></i>
                </span>
                <div class="text-xs leading-5">
                    <p class="font-medium text-slate-700">Nilai kriteria e-book</p>
                    <p class="text-slate-500"><?= (int) $readiness['scored_count'] ?> dari <?= (int) $readiness['published_count'] ?> e-book memiliki nilai lengkap.</p>
                </div>
            </li>
            <li class="flex items-start gap-3">
                <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                    <i data-lucide="info" class="h-3 w-3"></i>
                </span>
                <div class="text-xs leading-5">
                    <p class="font-medium text-slate-700">E-book dikecualikan</p>
                    <p class="text-slate-500"><?= (int) $readiness['missing_scores'] ?> e-book tanpa nilai lengkap tidak akan masuk peringkat.</p>
                </div>
            </li>
        </ul>
        <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">
            <a href="<?= url('/admin/kriteria') ?>" class="btn btn-secondary btn-sm flex-1">Atur bobot</a>
            <a href="<?= url('/admin/penilaian') ?>" class="btn btn-secondary btn-sm flex-1">Isi nilai</a>
        </div>
    </div>

    <div class="card p-5 xl:col-span-2">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-serif text-lg font-medium text-navy-900">Aktivitas 7 hari terakhir</h2>
                <p class="mt-0.5 text-xs text-slate-500">Jumlah log aktivitas per hari.</p>
            </div>
            <span class="text-xs text-slate-400"><?= (int) $todayActivity ?> aktivitas hari ini</span>
        </div>
        <div class="mt-4 h-56">
            <canvas data-chart="line"
                    data-chart-label="Aktivitas"
                    data-chart-labels="<?= e(json_encode(array_column($activitySeries, 'label'), JSON_UNESCAPED_UNICODE)) ?>"
                    data-chart-values="<?= e(json_encode(array_map('intval', array_column($activitySeries, 'total')))) ?>"></canvas>
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-serif text-lg font-medium text-navy-900">Distribusi e-book berdasarkan kategori</h2>
                <p class="mt-0.5 text-xs text-slate-500">Hanya e-book berstatus terbit.</p>
            </div>
        </div>
        <div class="mt-4 h-64">
            <?php if ($categoryDistribution === []): ?>
                <p class="text-xs text-slate-500">Belum ada data kategori.</p>
            <?php else: ?>
                <canvas data-chart="bar"
                        data-chart-label="E-book"
                        data-chart-labels="<?= e(json_encode(array_column($categoryDistribution, 'category'), JSON_UNESCAPED_UNICODE)) ?>"
                        data-chart-values="<?= e(json_encode(array_map('intval', array_column($categoryDistribution, 'total')))) ?>"></canvas>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center justify-between border-b border-slate-200 p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Aktivitas terbaru</h2>
            <span class="text-[11px] text-slate-400"><?= (int) $todayActivity ?> hari ini</span>
        </div>
        <?php if ($recentActivity === []): ?>
            <p class="p-5 text-xs text-slate-500">Belum ada aktivitas tercatat.</p>
        <?php else: ?>
            <ul class="divide-y divide-slate-100">
                <?php foreach ($recentActivity as $activity): ?>
                    <?php $meta = activity_meta((string) $activity['action']); ?>
                    <li class="flex items-start gap-3 px-5 py-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                            <i data-lucide="<?= e($meta['icon']) ?>" class="h-3.5 w-3.5"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-medium text-slate-700"><?= e($meta['label']) ?></p>
                            <p class="line-clamp-1 text-[11px] text-slate-400"><?= e($activity['description'] ?? '') ?></p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-[10px] text-slate-400"><?= e($activity['user_name'] ?? 'Sistem') ?></p>
                            <p class="text-[10px] text-slate-400"><?= e(format_date_id($activity['created_at'], true)) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-2">
    <div class="card">
        <div class="flex items-center justify-between border-b border-slate-200 p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">E-book terbaru</h2>
            <a href="<?= url('/admin/ebooks') ?>" class="text-[11px] font-medium text-accent-700 hover:text-accent-600">Kelola</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php foreach ($latestEbooks as $ebook): ?>
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="w-8 shrink-0">
                        <div class="cover-frame">
                            <img src="<?= e(!empty($ebook['cover_url']) ? $ebook['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                 alt="" <?= !empty($ebook['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                        </div>
                    </div>
                    <div class="min-w-0 flex-1">
                        <a href="<?= url('/admin/ebooks/' . (int) $ebook['id'] . '/edit') ?>" class="line-clamp-1 text-xs font-medium text-slate-700 hover:text-accent-700">
                            <?= e($ebook['title']) ?>
                        </a>
                        <p class="text-[10px] text-slate-400"><?= e($ebook['category_name'] ?? 'Tanpa kategori') ?> · <?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Tahun belum tercatat' ?></p>
                    </div>
                    <span class="badge <?= $ebook['publication_status'] === 'published' ? 'badge-emerald' : 'badge-neutral' ?>">
                        <?= e(publication_status_label((string) $ebook['publication_status'])) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <div class="flex items-center justify-between border-b border-slate-200 p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Perhitungan terbaru</h2>
            <a href="<?= url('/admin/perhitungan') ?>" class="text-[11px] font-medium text-accent-700 hover:text-accent-600">Lihat semua</a>
        </div>
        <?php if ($latestCalculations === []): ?>
            <p class="p-5 text-xs text-slate-500">Belum ada perhitungan TOPSIS.</p>
        <?php else: ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($latestCalculations as $calculation): ?>
                    <div class="flex items-center gap-3 px-5 py-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-navy-50 text-navy-700">
                            <i data-lucide="sigma" class="h-3.5 w-3.5"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <a href="<?= url('/admin/perhitungan/' . (int) $calculation['id']) ?>" class="line-clamp-1 text-xs font-medium text-slate-700 hover:text-accent-700">
                                <?= e($calculation['user_name']) ?>
                            </a>
                            <p class="line-clamp-1 text-[10px] text-slate-400"><?= e($calculation['top_ebook_title'] ?? 'E-book telah dihapus') ?></p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-[10px] text-slate-400"><?= (int) $calculation['candidate_count'] ?> alternatif</p>
                            <p class="text-[10px] text-slate-400"><?= e(format_date_id($calculation['created_at'], true)) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
