<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Pengguna</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Data Mahasiswa</h1>
        <p class="mt-2 text-sm text-slate-500">Pantau akun mahasiswa, minat, dan aktivitas rekomendasinya.</p>
    </div>
    <span class="badge badge-neutral"><?= (int) $pagination['total'] ?> mahasiswa</span>
</div>

<form method="get" action="<?= url('/admin/mahasiswa') ?>" class="mt-5 flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
    <div class="flex-1">
        <label for="search" class="label">Cari mahasiswa</label>
        <div class="relative">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="search" id="search" name="search" value="<?= e($search) ?>" class="input pl-9" placeholder="Nama, email, atau NIM…">
        </div>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        <?php if ($search !== ''): ?>
            <a href="<?= url('/admin/mahasiswa') ?>" class="btn btn-ghost btn-sm">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="table-base min-w-[900px]">
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th class="w-40">NIM / Prodi</th>
                    <th class="w-40">Bidang minat</th>
                    <th class="w-24 text-center">Favorit</th>
                    <th class="w-28 text-center">Perhitungan</th>
                    <th class="w-24">Status</th>
                    <th class="w-32 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($students === []): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-sm text-slate-500">Tidak ada data mahasiswa.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy-100 text-xs font-semibold text-navy-800">
                                    <?= e(mb_strtoupper(mb_substr((string) $student['name'], 0, 1))) ?>
                                </span>
                                <div class="min-w-0">
                                    <a href="<?= url('/admin/mahasiswa/' . (int) $student['id']) ?>" class="text-xs font-medium text-navy-900 hover:text-accent-700">
                                        <?= e($student['name']) ?>
                                    </a>
                                    <p class="text-[10px] text-slate-400"><?= e($student['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="text-xs text-slate-600"><?= e($student['nim'] ?? '—') ?></p>
                            <p class="text-[10px] text-slate-400"><?= e($student['study_program'] ?? '—') ?></p>
                        </td>
                        <td class="text-xs text-slate-600"><?= e($student['interest_field'] ?? 'Belum diatur') ?></td>
                        <td class="text-center text-xs text-slate-600"><?= (int) $student['favorite_count'] ?></td>
                        <td class="text-center text-xs text-slate-600"><?= (int) $student['calculation_count'] ?></td>
                        <td>
                            <span class="badge <?= $student['is_active'] ? 'badge-emerald' : 'badge-neutral' ?>">
                                <?= $student['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="<?= url('/admin/mahasiswa/' . (int) $student['id']) ?>" class="btn btn-secondary btn-sm" title="Detail">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                                <form method="post" action="<?= url('/admin/mahasiswa/' . (int) $student['id'] . '/toggle') ?>" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-ghost btn-sm <?= $student['is_active'] ? 'text-amber-700 hover:bg-amber-50' : 'text-emerald-700 hover:bg-emerald-50' ?>"
                                            title="<?= $student['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>"
                                            data-confirm="<?= $student['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?> akun <?= e($student['name']) ?>?">
                                        <i data-lucide="<?= $student['is_active'] ? 'user-x' : 'user-check' ?>" class="h-3.5 w-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require base_path('resources/views/partials/pagination.php'); ?>
