<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="<?= url('/admin/mahasiswa') ?>" class="hover:text-navy-900">Mahasiswa</a>
            <span>/</span>
            <span class="text-slate-600">Detail</span>
        </div>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900"><?= e($student['name']) ?></h1>
        <p class="mt-2 text-sm text-slate-500"><?= e($student['email']) ?></p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/mahasiswa') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Kembali
        </a>
        <form method="post" action="<?= url('/admin/mahasiswa/' . (int) $student['id'] . '/toggle') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm <?= $student['is_active'] ? 'btn-secondary text-amber-700' : 'btn-primary' ?>"
                    data-confirm="<?= $student['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?> akun ini?">
                <i data-lucide="<?= $student['is_active'] ? 'user-x' : 'user-check' ?>" class="h-3.5 w-3.5"></i>
                <?= $student['is_active'] ? 'Nonaktifkan akun' : 'Aktifkan akun' ?>
            </button>
        </form>
    </div>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-12">
    <div class="space-y-5 lg:col-span-4">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-navy-100 font-serif text-lg font-semibold text-navy-800">
                    <?= e(mb_strtoupper(mb_substr((string) $student['name'], 0, 1))) ?>
                </span>
                <div>
                    <p class="text-sm font-semibold text-navy-900"><?= e($student['name']) ?></p>
                    <span class="badge <?= $student['is_active'] ? 'badge-emerald' : 'badge-neutral' ?> mt-1">
                        <?= $student['is_active'] ? 'Akun aktif' : 'Akun nonaktif' ?>
                    </span>
                </div>
            </div>

            <dl class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-xs">
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">NIM</dt>
                    <dd class="font-medium text-slate-700"><?= e($profile['nim'] ?? '—') ?></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Program studi</dt>
                    <dd class="text-right font-medium text-slate-700"><?= e($profile['study_program'] ?? '—') ?></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Fakultas</dt>
                    <dd class="text-right font-medium text-slate-700"><?= e($profile['faculty'] ?? '—') ?></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Semester</dt>
                    <dd class="font-medium text-slate-700"><?= !empty($profile['semester']) ? (int) $profile['semester'] : '—' ?></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Terdaftar</dt>
                    <dd class="font-medium text-slate-700"><?= e(format_date_id($student['created_at'])) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Terakhir masuk</dt>
                    <dd class="font-medium text-slate-700"><?= e(format_date_id($student['last_login_at'], true)) ?></dd>
                </div>
            </dl>
        </div>

        <div class="card p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Bidang minat</h2>
            <p class="mt-1 text-xs text-slate-500"><?= e($profile['interest_field'] ?? 'Belum diatur') ?></p>
            <div class="mt-3 flex flex-wrap gap-1.5">
                <?php if ($interests === []): ?>
                    <span class="text-xs text-slate-400">Belum memilih subbidang.</span>
                <?php else: ?>
                    <?php foreach ($interests as $interest): ?>
                        <span class="badge badge-blue"><?= e($interest['name']) ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php if (!empty($profile['bio'])): ?>
                <div class="mt-4 border-t border-slate-100 pt-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Catatan</p>
                    <p class="mt-1 whitespace-pre-line text-xs leading-5 text-slate-500"><?= e($profile['bio']) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="card p-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Favorit</p>
                <p class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= (int) $favoriteCount ?></p>
            </div>
            <div class="card p-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Perhitungan</p>
                <p class="mt-1 font-serif text-2xl font-medium text-navy-900"><?= (int) $calculationCount ?></p>
            </div>
        </div>
    </div>

    <div class="space-y-5 lg:col-span-8">
        <div class="card">
            <div class="flex items-center justify-between border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Riwayat rekomendasi</h2>
                <a href="<?= url('/admin/perhitungan?search=' . urlencode((string) $student['email'])) ?>" class="text-[11px] font-medium text-accent-700 hover:text-accent-600">Lihat semua</a>
            </div>
            <?php if ($calculations === []): ?>
                <p class="p-5 text-xs text-slate-500">Mahasiswa ini belum menjalankan rekomendasi.</p>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($calculations as $calculation): ?>
                        <div class="flex items-center gap-3 px-5 py-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-navy-50 text-navy-700">
                                <i data-lucide="sigma" class="h-3.5 w-3.5"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <a href="<?= url('/admin/perhitungan/' . (int) $calculation['id']) ?>" class="line-clamp-1 text-xs font-medium text-slate-700 hover:text-accent-700">
                                    <?= e($calculation['top_ebook_title'] ?? 'E-book telah dihapus') ?>
                                </a>
                                <p class="text-[10px] text-slate-400"><?= e($calculation['interest_field'] ?: '—') ?> · <?= (int) $calculation['candidate_count'] ?> alternatif</p>
                            </div>
                            <span class="shrink-0 text-[10px] text-slate-400"><?= e(format_date_id($calculation['created_at'], true)) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Aktivitas terakhir</h2>
            </div>
            <?php if ($activities === []): ?>
                <p class="p-5 text-xs text-slate-500">Belum ada aktivitas.</p>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($activities as $activity): ?>
                        <?php $meta = activity_meta((string) $activity['action']); ?>
                        <li class="flex items-start gap-3 px-5 py-3">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                <i data-lucide="<?= e($meta['icon']) ?>" class="h-3.5 w-3.5"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-slate-700"><?= e($meta['label']) ?></p>
                                <p class="line-clamp-1 text-[11px] text-slate-400"><?= e($activity['description'] ?? '') ?></p>
                            </div>
                            <span class="shrink-0 text-[10px] text-slate-400"><?= e(format_date_id($activity['created_at'], true)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
