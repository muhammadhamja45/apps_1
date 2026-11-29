<?php
$cover = trim((string) ($ebook['cover_url'] ?? ''));
$sourceUrl = trim((string) ($ebook['source_url'] ?? ''));
$sourceHost = $sourceUrl !== '' ? (parse_url($sourceUrl, PHP_URL_HOST) ?: $sourceUrl) : '';
$author = trim((string) ($ebook['author'] ?? ''));
$publisher = trim((string) ($ebook['publisher'] ?? ''));
$description = trim((string) ($ebook['description'] ?? ''));
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-8 lg:py-10">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-400" aria-label="Breadcrumb">
            <a href="<?= url('/') ?>" class="hover:text-navy-900">Beranda</a>
            <span>/</span>
            <a href="<?= url('/jelajahi') ?>" class="hover:text-navy-900">Jelajahi E-Book</a>
            <span>/</span>
            <span class="line-clamp-1 max-w-[18rem] text-slate-600 sm:max-w-md"><?= e($ebook['title']) ?></span>
        </nav>

        <div class="mt-4 flex flex-wrap items-center gap-2">
            <?php if (!empty($ebook['category_name'])): ?>
                <span class="badge badge-navy"><?= e($ebook['category_name']) ?></span>
            <?php endif; ?>
            <span class="badge badge-neutral"><?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Tahun belum tercatat' ?></span>
            <?php if (!empty($ebook['page_count'])): ?>
                <span class="badge badge-neutral"><?= (int) $ebook['page_count'] ?> halaman</span>
            <?php endif; ?>
            <span class="badge badge-emerald">Publikasi DPR RI</span>
        </div>
    </div>
</section>

<section class="container-page py-10 lg:py-14">
    <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
        <div class="lg:col-span-4">
            <div class="lg:sticky lg:top-24">
                <div class="mx-auto max-w-[320px] lg:max-w-none">
                    <div class="cover-frame border-slate-300 shadow-lift">
                        <img src="<?= e($cover !== '' ? $cover : asset('assets/images/cover-placeholder.svg')) ?>"
                             alt="Sampul <?= e($ebook['title']) ?>" <?= $cover !== '' ? 'data-cover' : '' ?>>
                    </div>
                </div>

                <div class="mt-5 space-y-2">
                    <?php if ($user !== null && ($user['role'] ?? '') === 'student'): ?>
                        <form method="post" action="<?= url('/favorit/' . (int) $ebook['id']) ?>">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn <?= $isFavorite ? 'btn-secondary' : 'btn-primary' ?> w-full">
                                <i data-lucide="<?= $isFavorite ? 'bookmark-check' : 'bookmark' ?>" class="h-4 w-4"></i>
                                <?= $isFavorite ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' ?>
                            </button>
                        </form>
                    <?php elseif ($user === null): ?>
                        <a href="<?= url('/login') ?>" class="btn btn-secondary w-full">
                            <i data-lucide="bookmark" class="h-4 w-4"></i>
                            Masuk untuk menyimpan
                        </a>
                    <?php elseif (($user['role'] ?? '') === 'admin'): ?>
                        <a href="<?= url('/admin/ebooks/' . (int) $ebook['id'] . '/edit') ?>" class="btn btn-secondary w-full">
                            <i data-lucide="pencil" class="h-4 w-4"></i>
                            Kelola e-book
                        </a>
                    <?php endif; ?>

                    <?php if ($sourceUrl !== ''): ?>
                        <a href="<?= url('/ebook/' . (int) $ebook['id'] . '/akses') ?>" target="_blank" rel="noopener noreferrer"
                           class="btn btn-accent w-full">
                            <i data-lucide="book-open" class="h-4 w-4"></i>
                            Buka E-Book Resmi
                        </a>
                    <?php else: ?>
                        <button type="button" disabled class="btn btn-secondary w-full">Tautan sumber belum tersedia</button>
                    <?php endif; ?>
                </div>

                <div class="mt-4 rounded-md border border-slate-200 bg-white p-3.5">
                    <p class="flex items-start gap-2 text-[11px] leading-5 text-slate-500">
                        <i data-lucide="shield-check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                        Dokumen dibuka melalui tautan sumber resmi yang tercatat pada portal e-media DPR RI.
                    </p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8">
            <h1 class="display-title text-3xl leading-tight sm:text-4xl"><?= e($ebook['title']) ?></h1>

            <p class="mt-3 text-sm text-slate-500">
                <?= $author !== '' ? e($author) : 'Penulis belum tercatat pada metadata sumber' ?>
            </p>

            <?php if ($subjects !== []): ?>
                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Bidang kajian</span>
                    <?php foreach ($subjects as $subject): ?>
                        <a href="<?= url('/jelajahi?subject=' . (int) $subject['id']) ?>" class="badge badge-blue hover:bg-blue-100">
                            <?= e($subject['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-8 border-t border-slate-200 pt-7">
                <h2 class="font-serif text-xl font-medium text-navy-900">Deskripsi</h2>
                <div class="prose-body mt-3">
                    <?= $description !== '' ? e($description) : 'Deskripsi belum tersedia pada metadata sumber.' ?>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-200 pt-7">
                <h2 class="font-serif text-xl font-medium text-navy-900">Informasi publikasi</h2>
                <?php require base_path('resources/views/partials/topsis-score.php'); ?>
                <dl class="mt-4 grid gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 sm:block sm:border-0 sm:pb-0">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Penulis</dt>
                        <dd class="mt-1 text-slate-700"><?= $author !== '' ? e($author) : 'Belum tercatat' ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 sm:block sm:border-0 sm:pb-0">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Penerbit</dt>
                        <dd class="mt-1 text-slate-700"><?= $publisher !== '' ? e($publisher) : 'Belum tercatat' ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 sm:block sm:border-0 sm:pb-0">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Tahun terbit</dt>
                        <dd class="mt-1 text-slate-700"><?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Belum tercatat' ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 sm:block sm:border-0 sm:pb-0">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Jumlah halaman</dt>
                        <dd class="mt-1 text-slate-700"><?= !empty($ebook['page_count']) ? (int) $ebook['page_count'] . ' halaman' : 'Belum tercatat' ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 sm:block sm:border-0 sm:pb-0">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Kategori</dt>
                        <dd class="mt-1 text-slate-700"><?= !empty($ebook['category_name']) ? e($ebook['category_name']) : 'Belum dikategorikan' ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 sm:block">
                        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Sumber dokumen</dt>
                        <dd class="mt-1">
                            <?php if ($sourceUrl !== ''): ?>
                                <a href="<?= e($sourceUrl) ?>" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 text-accent-700 hover:text-accent-600">
                                    <?= e($sourceHost) ?>
                                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-slate-500">Belum tersedia</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                </dl>
            </div>

            <?php if ($related !== []): ?>
                <div class="mt-10 border-t border-slate-200 pt-8">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif text-xl font-medium text-navy-900">Publikasi terkait</h2>
                        <a href="<?= url('/jelajahi') ?>" class="text-xs font-medium text-accent-700 hover:text-accent-600">Lihat semua</a>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-3">
                        <?php foreach ($related as $relatedBook): ?>
                            <a href="<?= url('/ebook/' . (int) $relatedBook['id']) ?>" class="group">
                                <div class="cover-frame shadow-card">
                                    <img src="<?= e(!empty($relatedBook['cover_url']) ? $relatedBook['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                         alt="Sampul <?= e($relatedBook['title']) ?>" <?= !empty($relatedBook['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                </div>
                                <h3 class="mt-3 line-clamp-2 text-sm font-medium leading-snug text-navy-900 group-hover:text-accent-700">
                                    <?= e($relatedBook['title']) ?>
                                </h3>
                                <p class="mt-1 text-[11px] text-slate-500"><?= $relatedBook['publication_year'] ? (int) $relatedBook['publication_year'] : 'Tahun belum tercatat' ?></p>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
