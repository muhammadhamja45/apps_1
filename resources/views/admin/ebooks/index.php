<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Katalog</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Kelola E-Book</h1>
        <p class="mt-2 text-sm text-slate-500">Tambah, ubah, dan tinjau koleksi publikasi DPR RI.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/ebooks/import') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="upload" class="h-3.5 w-3.5"></i>
            Import / Ekspor
        </a>
        <a href="<?= url('/admin/ebooks/create') ?>" class="btn btn-primary btn-sm">
            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
            Tambah e-book
        </a>
    </div>
</div>

<form method="get" action="<?= url('/admin/ebooks') ?>" class="mt-6 rounded-lg border border-slate-200 bg-white p-4">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <label for="search" class="label">Cari</label>
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>" class="input pl-9" placeholder="Judul atau penulis…">
            </div>
        </div>
        <div class="lg:col-span-3">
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
        <div class="lg:col-span-2">
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="select">
                <option value="">Semua status</option>
                <option value="published" <?= $filters['status'] === 'published' ? 'selected' : '' ?>>Terbit</option>
                <option value="draft" <?= $filters['status'] === 'draft' ? 'selected' : '' ?>>Draf</option>
                <option value="archived" <?= $filters['status'] === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
            </select>
        </div>
        <div class="flex items-end gap-2 lg:col-span-2">
            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
            <a href="<?= url('/admin/ebooks') ?>" class="btn btn-ghost btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="table-base min-w-[960px]">
            <thead>
                <tr>
                    <th class="w-12">#</th>
                    <th>E-Book</th>
                    <th class="w-36">Kategori</th>
                    <th class="w-20">Tahun</th>
                    <th class="w-28">Status</th>
                    <th class="w-32">Penilaian</th>
                    <th class="w-28 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($ebooks === []): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <i data-lucide="book-open" class="mx-auto h-7 w-7 text-slate-300"></i>
                            <p class="mt-3 text-sm text-slate-500">Belum ada e-book yang cocok dengan filter.</p>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($ebooks as $ebook): ?>
                    <?php
                    $required = (int) $ebook['required_count'];
                    $scored = (int) $ebook['scored_count'];
                    $complete = $required === 0 || $scored >= $required;
                    ?>
                    <tr>
                        <td class="text-xs text-slate-400"><?= (int) $ebook['id'] ?></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 shrink-0">
                                    <div class="cover-frame">
                                        <img src="<?= e(!empty($ebook['cover_url']) ? $ebook['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                             alt="" <?= !empty($ebook['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <a href="<?= url('/admin/ebooks/' . (int) $ebook['id'] . '/edit') ?>"
                                       class="line-clamp-2 max-w-md text-xs font-medium text-navy-900 hover:text-accent-700">
                                        <?= e($ebook['title']) ?>
                                    </a>
                                    <p class="mt-0.5 text-[10px] text-slate-400"><?= e($ebook['author'] ?: 'Penulis belum tercatat') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="text-xs text-slate-500"><?= e($ebook['category_name'] ?? '—') ?></td>
                        <td class="text-xs text-slate-500"><?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : '—' ?></td>
                        <td>
                            <span class="badge <?= $ebook['publication_status'] === 'published' ? 'badge-emerald' : ($ebook['publication_status'] === 'draft' ? 'badge-amber' : 'badge-neutral') ?>">
                                <?= e(publication_status_label((string) $ebook['publication_status'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($required === 0): ?>
                                <span class="text-[11px] text-slate-400">Tidak ada kriteria manual</span>
                            <?php else: ?>
                                <a href="<?= url('/admin/penilaian/' . (int) $ebook['id']) ?>" class="inline-flex items-center gap-1.5 text-xs <?= $complete ? 'text-emerald-700' : 'text-amber-700' ?> hover:underline">
                                    <i data-lucide="<?= $complete ? 'circle-check' : 'circle-alert' ?>" class="h-3.5 w-3.5"></i>
                                    <?= $scored ?>/<?= $required ?> kriteria
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="<?= url('/ebook/' . (int) $ebook['id']) ?>" class="btn btn-ghost btn-sm" title="Lihat publik">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                                <a href="<?= url('/admin/ebooks/' . (int) $ebook['id'] . '/edit') ?>" class="btn btn-secondary btn-sm" title="Ubah">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <form method="post" action="<?= url('/admin/ebooks/' . (int) $ebook['id'] . '/delete') ?>" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50" title="Hapus"
                                            data-confirm="Hapus e-book &quot;<?= e($ebook['title']) ?>&quot;? Nilai kriteria dan detail riwayat yang terkait juga akan terhapus.">
                                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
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
