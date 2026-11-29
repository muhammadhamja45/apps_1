<?php
$activeFilterCount = 0;
foreach (['search', 'subject_id', 'category_id', 'year'] as $key) {
    if (!empty($filters[$key])) {
        $activeFilterCount++;
    }
}
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-14">
        <nav class="text-xs text-slate-400" aria-label="Breadcrumb">
            <a href="<?= url('/') ?>" class="hover:text-navy-900">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600">Jelajahi E-Book</span>
        </nav>

        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow">Katalog publikasi</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Jelajahi E-Book DPR RI</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Telusuri publikasi berdasarkan judul, bidang kajian, kategori, dan tahun terbit.
                </p>
            </div>
            <p class="text-sm text-slate-500">
                <span class="font-medium text-navy-900"><?= (int) $pagination['total'] ?></span> e-book ditemukan
            </p>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <div class="mb-8">
        <?php require base_path('resources/views/partials/topsis-top.php'); ?>
    </div>
    <form method="get" action="<?= url('/jelajahi') ?>" class="rounded-lg border border-slate-200 bg-white p-4 shadow-card">
        <input type="hidden" name="view" value="<?= e($filters['view']) ?>">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <label for="search" class="label">Cari judul atau penulis</label>
                <div class="relative">
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" id="search" name="search" value="<?= e($filters['search']) ?>"
                           class="input pl-9" placeholder="Masukkan kata kunci…">
                </div>
            </div>

            <div class="lg:col-span-3">
                <label for="subject" class="label">Bidang kajian</label>
                <select id="subject" name="subject" class="select">
                    <option value="">Semua bidang</option>
                    <?php foreach ($subjectsByField as $field => $subjects): ?>
                        <optgroup label="<?= e($field) ?>">
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= (int) $subject['id'] ?>" <?= (int) $filters['subject_id'] === (int) $subject['id'] ? 'selected' : '' ?>>
                                    <?= e($subject['name']) ?> (<?= (int) $subject['ebook_count'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="lg:col-span-2">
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

            <div class="lg:col-span-1">
                <label for="year" class="label">Tahun</label>
                <select id="year" name="year" class="select">
                    <option value="">Semua</option>
                    <?php foreach ($years as $year): ?>
                        <option value="<?= (int) $year ?>" <?= (int) $filters['year'] === (int) $year ? 'selected' : '' ?>>
                            <?= (int) $year ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="sort" class="label">Urutkan</label>
                <select id="sort" name="sort" class="select">
                    <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Terlama</option>
                    <option value="title" <?= $filters['sort'] === 'title' ? 'selected' : '' ?>>Judul A–Z</option>
                    <option value="title_desc" <?= $filters['sort'] === 'title_desc' ? 'selected' : '' ?>>Judul Z–A</option>
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
            <p class="text-xs text-slate-400">
                <?= $activeFilterCount > 0 ? $activeFilterCount . ' filter aktif' : 'Belum ada filter aktif' ?>
            </p>
            <div class="flex items-center gap-2">
                <?php if ($activeFilterCount > 0): ?>
                    <a href="<?= url('/jelajahi?view=' . $filters['view']) ?>" class="btn btn-ghost btn-sm">Reset filter</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
                    Terapkan
                </button>
            </div>
        </div>
    </form>

    <div class="mt-6 flex items-center justify-between gap-4">
        <p class="text-xs text-slate-500">
            <?php if ($pagination['total'] > 0): ?>
                Menampilkan <?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?> dari <?= (int) $pagination['total'] ?> e-book
            <?php else: ?>
                Tidak ada e-book yang sesuai
            <?php endif; ?>
        </p>

        <div class="flex items-center rounded-md border border-slate-200 bg-white p-0.5" role="group" aria-label="Tampilan katalog">
            <a href="?<?= e(query_with(['view' => 'grid', 'page' => 1])) ?>"
               class="inline-flex h-8 w-8 items-center justify-center rounded <?= $filters['view'] === 'grid' ? 'bg-navy-900 text-white' : 'text-slate-400 hover:text-navy-900' ?>"
               title="Tampilan grid">
                <i data-lucide="layout-grid" class="h-4 w-4"></i>
            </a>
            <a href="?<?= e(query_with(['view' => 'list', 'page' => 1])) ?>"
               class="inline-flex h-8 w-8 items-center justify-center rounded <?= $filters['view'] === 'list' ? 'bg-navy-900 text-white' : 'text-slate-400 hover:text-navy-900' ?>"
               title="Tampilan daftar">
                <i data-lucide="list" class="h-4 w-4"></i>
            </a>
        </div>
    </div>

    <?php if ($ebooks === []): ?>
        <div class="mt-8 rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <i data-lucide="search-x" class="h-5 w-5"></i>
            </span>
            <h2 class="mt-4 font-serif text-xl font-medium text-navy-900">E-book tidak ditemukan</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                Coba gunakan kata kunci yang lebih umum atau kosongkan beberapa filter.
            </p>
            <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary btn-sm mt-5">Tampilkan semua koleksi</a>
        </div>
    <?php elseif ($filters['view'] === 'list'): ?>
        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-white">
            <?php foreach ($ebooks as $ebook): ?>
                <?php
                $cover = trim((string) ($ebook['cover_url'] ?? ''));
                $author = trim((string) ($ebook['author'] ?? ''));
                ?>
                <article class="group border-b border-slate-100 last:border-b-0">
                    <a href="<?= url('/ebook/' . (int) $ebook['id']) ?>" class="flex gap-4 p-4 transition hover:bg-slate-50/70 sm:gap-5 sm:p-5">
                        <div class="w-20 shrink-0 sm:w-24">
                            <div class="cover-frame">
                                <img src="<?= e($cover !== '' ? $cover : asset('assets/images/cover-placeholder.svg')) ?>"
                                     alt="Sampul <?= e($ebook['title']) ?>" <?= $cover !== '' ? 'data-cover' : '' ?> loading="lazy">
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                <?php if (!empty($ebook['category_name'])): ?>
                                    <span class="badge badge-neutral"><?= e($ebook['category_name']) ?></span>
                                <?php endif; ?>
                                <span><?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Tahun belum tercatat' ?></span>
                                <?php if (!empty($ebook['page_count'])): ?>
                                    <span aria-hidden="true">·</span>
                                    <span><?= (int) $ebook['page_count'] ?> halaman</span>
                                <?php endif; ?>
                            </div>
                            <h2 class="mt-2 line-clamp-2 font-serif text-lg font-medium leading-snug text-navy-900 group-hover:text-accent-700 sm:text-xl">
                                <?= e($ebook['title']) ?>
                            </h2>
                            <p class="mt-1 text-xs text-slate-500"><?= $author !== '' ? e($author) : 'Penulis belum tercatat' ?></p>
                            <?php require base_path('resources/views/partials/topsis-score.php'); ?>
                            <p class="mt-2 hidden line-clamp-2 text-xs leading-5 text-slate-500 sm:block">
                                <?= e(excerpt($ebook['description'] ?? '', 180)) ?>
                            </p>
                        </div>
                        <div class="hidden shrink-0 items-center self-center sm:flex">
                            <span class="btn btn-secondary btn-sm">Lihat detail <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i></span>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <?php foreach ($ebooks as $ebook): ?>
                <?php $showDescription = true; require base_path('resources/views/partials/ebook-card.php'); ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php require base_path('resources/views/partials/pagination.php'); ?>
</section>
