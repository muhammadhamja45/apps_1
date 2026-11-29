<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">TOPSIS</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Riwayat Perhitungan</h1>
        <p class="mt-2 text-sm text-slate-500">Seluruh perhitungan rekomendasi yang dilakukan mahasiswa.</p>
    </div>
    <span class="badge badge-neutral"><?= (int) $pagination['total'] ?> perhitungan</span>
</div>

<form method="get" action="<?= url('/admin/perhitungan') ?>" class="mt-5 flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
    <div class="flex-1">
        <label for="search" class="label">Cari</label>
        <div class="relative">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="search" id="search" name="search" value="<?= e($search) ?>" class="input pl-9" placeholder="Nama mahasiswa, email, atau judul e-book…">
        </div>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        <?php if ($search !== ''): ?>
            <a href="<?= url('/admin/perhitungan') ?>" class="btn btn-ghost btn-sm">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="table-base min-w-[900px]">
            <thead>
                <tr>
                    <th class="w-14">#</th>
                    <th class="w-52">Mahasiswa</th>
                    <th class="w-44">Tanggal</th>
                    <th class="w-40">Bidang</th>
                    <th>Rekomendasi teratas</th>
                    <th class="w-28 text-center">Alternatif</th>
                    <th class="w-28 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($calculations === []): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada data perhitungan.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($calculations as $calculation): ?>
                    <tr>
                        <td class="text-xs text-slate-400"><?= (int) $calculation['id'] ?></td>
                        <td>
                            <p class="text-xs font-medium text-navy-900"><?= e($calculation['user_name']) ?></p>
                            <p class="text-[10px] text-slate-400"><?= e($calculation['user_email']) ?></p>
                        </td>
                        <td class="text-xs text-slate-500"><?= e(format_date_id($calculation['created_at'], true)) ?></td>
                        <td class="text-xs text-slate-500"><?= e($calculation['interest_field'] ?: '—') ?></td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 shrink-0">
                                    <div class="cover-frame">
                                        <img src="<?= e(!empty($calculation['top_ebook_cover']) ? $calculation['top_ebook_cover'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                             alt="" <?= !empty($calculation['top_ebook_cover']) ? 'data-cover' : '' ?> loading="lazy">
                                    </div>
                                </div>
                                <p class="line-clamp-2 text-xs text-slate-700"><?= e($calculation['top_ebook_title'] ?? 'E-book telah dihapus') ?></p>
                            </div>
                        </td>
                        <td class="text-center text-xs text-slate-600"><?= (int) $calculation['candidate_count'] ?></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="<?= url('/admin/perhitungan/' . (int) $calculation['id']) ?>" class="btn btn-secondary btn-sm" title="Detail">
                                    <i data-lucide="sigma" class="h-3.5 w-3.5"></i>
                                </a>
                                <a href="<?= url('/admin/perhitungan/' . (int) $calculation['id'] . '/ekspor') ?>" class="btn btn-ghost btn-sm" title="Ekspor CSV">
                                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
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
