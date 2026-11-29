<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">TOPSIS</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Penilaian E-Book</h1>
        <p class="mt-2 text-sm text-slate-500">
            Isi nilai manual untuk seluruh kriteria aktif, termasuk C1 dan C2. Skala
            <?= e($scoreMin) ?>–<?= e($scoreMax) ?>.
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/kriteria') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="scale" class="h-3.5 w-3.5"></i>
            Kriteria & bobot
        </a>
    </div>
</div>

<?php if ($demoScores): ?>
    <div class="mt-5 flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-4">
        <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
        <p class="text-sm leading-6 text-amber-900">
            <span class="font-semibold">Nilai saat ini berisi data DEMO.</span>
            Perubahan yang Anda simpan akan menimpa nilai demo pada sel yang diisi, tetapi penanda DEMO tetap
            aktif sampai seluruh data demo dihapus melalui halaman kriteria.
        </p>
    </div>
<?php endif; ?>

<div class="mt-5 grid gap-4 sm:grid-cols-2">
    <div class="card p-4">
        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">E-book ternilai</p>
        <p class="mt-1 font-serif text-xl font-medium text-navy-900"><?= (int) $readiness['scored_count'] ?>/<?= (int) $readiness['published_count'] ?></p>
    </div>
    <div class="card p-4">
        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Kriteria manual</p>
        <p class="mt-1 font-serif text-xl font-medium text-navy-900"><?= count($manualCriteria) ?></p>
    </div>
</div>

<form method="get" action="<?= url('/admin/penilaian') ?>" class="mt-5 flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end">
    <div class="flex-1">
        <label for="search" class="label">Cari e-book</label>
        <div class="relative">
            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
            <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>" class="input pl-9" placeholder="Judul atau penulis…">
        </div>
    </div>
    <div class="sm:w-64">
        <label for="category" class="label">Kategori</label>
        <select id="category" name="category" class="select">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (int) $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
        <a href="<?= url('/admin/penilaian') ?>" class="btn btn-ghost btn-sm">Reset</a>
    </div>
</form>

<form method="post" action="<?= url('/admin/penilaian') ?>" class="mt-5" novalidate>
    <?= csrf_field() ?>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="table-base min-w-[960px]">
                <thead>
                    <tr>
                        <th class="min-w-[280px]">E-Book</th>
                        <?php foreach ($manualCriteria as $criterion): ?>
                            <th class="w-28 text-center" title="<?= e($criterion['name']) ?>">
                                <span class="block text-[11px]"><?= e($criterion['code']) ?></span>
                                <span class="mt-0.5 block max-w-[90px] truncate text-[9px] font-normal normal-case tracking-normal text-slate-400"><?= e($criterion['name']) ?></span>
                            </th>
                        <?php endforeach; ?>
                        <th class="w-24 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ebooks === []): ?>
                        <tr>
                            <td colspan="<?= count($manualCriteria) + 2 ?>" class="px-4 py-12 text-center text-sm text-slate-500">
                                Tidak ada e-book yang cocok dengan filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($ebooks as $ebook): ?>
                        <?php
                        $ebookId = (int) $ebook['id'];
                        $savedScores = $scoreMatrix[$ebookId] ?? [];
                        $validCount = count(array_filter($manualCriteria, static function (array $criterion) use ($savedScores, $scoreMin, $scoreMax): bool {
                            $value = $savedScores[$criterion['id']] ?? null;
                            return $value !== null && $value >= $scoreMin && $value <= $scoreMax;
                        }));
                        ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 shrink-0">
                                        <div class="cover-frame">
                                            <img src="<?= e(!empty($ebook['cover_url']) ? $ebook['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                                 alt="" <?= !empty($ebook['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <a href="<?= url('/admin/penilaian/' . $ebookId) ?>" class="line-clamp-2 max-w-sm text-xs font-medium text-navy-900 hover:text-accent-700">
                                            <?= e($ebook['title']) ?>
                                        </a>
                                        <p class="mt-0.5 text-[10px] text-slate-400">
                                            <?= e($ebook['category_name'] ?? 'Tanpa kategori') ?>
                                            · <?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Tahun belum tercatat' ?>
                                        </p>
                                        <p class="mt-1 text-[11px] text-slate-500"><?= $validCount ?>/<?= count($manualCriteria) ?> kriteria terisi</p>
                                    </div>
                                </div>
                            </td>
                            <?php foreach ($manualCriteria as $criterion): ?>
                                <?php
                                $criterionId = (int) $criterion['id'];
                                $value = $savedScores[$criterionId] ?? '';
                                ?>
                                <td class="text-center">
                                    <input type="number"
                                           name="scores[<?= $ebookId ?>][<?= $criterionId ?>]"
                                           value="<?= $value !== '' ? e(rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.')) : '' ?>"
                                           min="<?= e($scoreMin) ?>" max="<?= e($scoreMax) ?>" step="0.01"
                                           class="input h-9 w-20 px-2 text-center text-xs"
                                           aria-label="Nilai <?= e($criterion['code']) ?> untuk <?= e($ebook['title']) ?>">
                                </td>
                            <?php endforeach; ?>
                            <td class="text-right">
                                <a href="<?= url('/admin/penilaian/' . $ebookId) ?>" class="btn btn-ghost btn-sm" title="Catatan penilaian">
                                    <i data-lucide="notebook-pen" class="h-3.5 w-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-[11px] leading-5 text-slate-400">
                <p>Kosongkan sel untuk mempertahankan nilai lama. Untuk menghapus satu nilai dan menambahkan catatan, buka halaman detail.</p>
            </div>
            <?php if ($ebooks !== [] && $manualCriteria !== []): ?>
                <button type="submit" class="btn btn-primary btn-sm shrink-0">
                    <i data-lucide="save" class="h-3.5 w-3.5"></i>
                    Simpan nilai halaman ini
                </button>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php require base_path('resources/views/partials/pagination.php'); ?>
