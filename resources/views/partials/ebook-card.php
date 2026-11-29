<?php
/** @var array $ebook */
$ebookId = (int) ($ebook['id'] ?? 0);
$cover = trim((string) ($ebook['cover_url'] ?? ''));
$author = trim((string) ($ebook['author'] ?? ''));
$year = $ebook['publication_year'] ?? null;
$category = $ebook['category_name'] ?? null;
$description = trim((string) ($ebook['description'] ?? ''));
?>
<article class="group card card-hover flex flex-col overflow-hidden">
    <a href="<?= url('/ebook/' . $ebookId) ?>" class="flex h-full flex-col p-3">
        <div class="cover-frame bg-slate-100">
            <?php if ($cover !== ''): ?>
                <img src="<?= e($cover) ?>" alt="Sampul <?= e($ebook['title'] ?? '') ?>" data-cover loading="lazy" decoding="async">
            <?php else: ?>
                <img src="<?= asset('assets/images/cover-placeholder.svg') ?>" alt="Sampul belum tersedia" loading="lazy">
            <?php endif; ?>
            <?php if ($category): ?>
                <span class="absolute left-2 top-2 rounded bg-white/95 px-2 py-1 text-[10px] font-medium text-navy-800 shadow-sm">
                    <?= e($category) ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="flex flex-1 flex-col pt-4">
            <div class="flex items-center gap-2 text-[11px] text-slate-500">
                <span><?= $year ? (int) $year : 'Tahun belum tercatat' ?></span>
                <?php if (!empty($ebook['page_count'])): ?>
                    <span aria-hidden="true">·</span>
                    <span><?= (int) $ebook['page_count'] ?> hlm.</span>
                <?php endif; ?>
            </div>

            <h3 class="mt-2 line-clamp-2 font-serif text-[18px] font-medium leading-snug text-navy-900 transition-colors group-hover:text-accent-700">
                <?= e($ebook['title'] ?? '') ?>
            </h3>

            <p class="mt-1 line-clamp-1 text-xs text-slate-500">
                <?= $author !== '' ? e($author) : 'Penulis belum tercatat' ?>
            </p>
            <?php require base_path('resources/views/partials/topsis-score.php'); ?>

            <?php if (!empty($showDescription) && $description !== ''): ?>
                <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500"><?= e(excerpt($description, 120)) ?></p>
            <?php endif; ?>

            <div class="mt-auto flex items-center justify-between pt-4">
                <span class="text-[11px] font-medium text-slate-400">
                    Publikasi DPR RI
                </span>
                <span class="inline-flex items-center gap-1 text-xs font-medium text-accent-700">
                    Lihat detail
                    <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                </span>
            </div>
        </div>
    </a>
</article>
