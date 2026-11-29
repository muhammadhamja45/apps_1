<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Arsip perhitungan</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Riwayat Rekomendasi</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                    Seluruh perhitungan TOPSIS yang pernah Anda jalankan, beserta parameter bidang minat dan hasil teratasnya.
                </p>
            </div>
            <a href="<?= url('/rekomendasi') ?>" class="btn btn-primary btn-sm">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                Rekomendasi baru
            </a>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php if ($calculations === []): ?>
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <i data-lucide="history" class="h-5 w-5"></i>
            </span>
            <h2 class="mt-4 font-serif text-xl font-medium text-navy-900">Belum ada riwayat perhitungan</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                Jalankan rekomendasi TOPSIS pertama Anda untuk mulai membangun riwayat penelitian.
            </p>
            <a href="<?= url('/rekomendasi') ?>" class="btn btn-primary btn-sm mt-5">Mulai rekomendasi</a>
        </div>
    <?php else: ?>
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="table-base min-w-[720px]">
                    <thead>
                        <tr>
                            <th class="w-14">#</th>
                            <th class="w-44">Tanggal</th>
                            <th class="w-48">Bidang minat</th>
                            <th>Rekomendasi teratas</th>
                            <th class="w-28 text-center">Alternatif</th>
                            <th class="w-36 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($calculations as $calculation): ?>
                            <tr>
                                <td class="text-xs text-slate-400"><?= (int) $calculation['id'] ?></td>
                                <td class="text-xs text-slate-600"><?= e(format_date_id($calculation['created_at'], true)) ?></td>
                                <td class="text-xs text-slate-600"><?= e($calculation['interest_field'] ?: '—') ?></td>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 shrink-0">
                                            <div class="cover-frame">
                                                <img src="<?= e(!empty($calculation['top_ebook_cover']) ? $calculation['top_ebook_cover'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                                     alt="" <?= !empty($calculation['top_ebook_cover']) ? 'data-cover' : '' ?> loading="lazy">
                                            </div>
                                        </div>
                                        <p class="line-clamp-2 text-xs font-medium text-navy-900"><?= e($calculation['top_ebook_title'] ?? 'E-book telah dihapus') ?></p>
                                    </div>
                                </td>
                                <td class="text-center text-xs text-slate-600"><?= (int) $calculation['candidate_count'] ?></td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="<?= url('/rekomendasi/' . (int) $calculation['id']) ?>" class="btn btn-secondary btn-sm">Hasil</a>
                                        <a href="<?= url('/rekomendasi/' . (int) $calculation['id'] . '/perhitungan') ?>" class="btn btn-ghost btn-sm" title="Detail perhitungan">
                                            <i data-lucide="sigma" class="h-3.5 w-3.5"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php require base_path('resources/views/partials/pagination.php'); ?>
    <?php endif; ?>
</section>
