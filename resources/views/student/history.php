<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Jejak akademik</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Riwayat Aktivitas</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">Riwayat bacaan dan aktivitas akun Anda di Pustaka DPR.</p>
            </div>
            <a href="<?= url('/rekomendasi/riwayat') ?>" class="btn btn-secondary btn-sm">
                <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
                Riwayat rekomendasi
            </a>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-xl font-medium text-navy-900">Riwayat bacaan</h2>
                <span class="text-[11px] text-slate-400"><?= (int) $pagination['total'] ?> entri</span>
            </div>

            <?php if ($histories === []): ?>
                <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <i data-lucide="history" class="mx-auto h-8 w-8 text-slate-300"></i>
                    <p class="mt-3 text-sm text-slate-500">Belum ada riwayat bacaan.</p>
                    <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary btn-sm mt-4">Mulai jelajahi</a>
                </div>
            <?php else: ?>
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <?php foreach ($histories as $history): ?>
                        <?php
                        $typeLabels = [
                            'view' => ['label' => 'Melihat detail', 'icon' => 'eye'],
                            'open_source' => ['label' => 'Membuka sumber', 'icon' => 'external-link'],
                            'recommendation' => ['label' => 'Rekomendasi', 'icon' => 'sparkles'],
                        ];
                        $type = $typeLabels[$history['activity_type']] ?? $typeLabels['view'];
                        ?>
                        <div class="flex items-center gap-4 border-b border-slate-100 p-4 last:border-b-0">
                            <div class="w-12 shrink-0">
                                <div class="cover-frame">
                                    <img src="<?= e(!empty($history['cover_url']) ? $history['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                                         alt="Sampul <?= e($history['title']) ?>" <?= !empty($history['cover_url']) ? 'data-cover' : '' ?> loading="lazy">
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="<?= url('/ebook/' . (int) $history['ebook_id']) ?>"
                                   class="line-clamp-2 text-sm font-medium text-navy-900 hover:text-accent-700">
                                    <?= e($history['title']) ?>
                                </a>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                    <span class="inline-flex items-center gap-1">
                                        <i data-lucide="<?= e($type['icon']) ?>" class="h-3 w-3"></i>
                                        <?= e($type['label']) ?>
                                    </span>
                                    <span aria-hidden="true">·</span>
                                    <span><?= e(format_date_id($history['created_at'], true)) ?></span>
                                </div>
                            </div>
                            <a href="<?= url('/ebook/' . (int) $history['ebook_id']) ?>" class="text-slate-300 hover:text-navy-900" title="Buka e-book">
                                <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php require base_path('resources/views/partials/pagination.php'); ?>
            <?php endif; ?>
        </div>

        <aside class="lg:col-span-4">
            <div class="card p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Log aktivitas</h2>
                <p class="mt-1 text-xs text-slate-500">Sepuluh aktivitas terakhir pada akun Anda.</p>

                <?php if ($activities === []): ?>
                    <p class="mt-4 text-xs text-slate-500">Belum ada aktivitas.</p>
                <?php else: ?>
                    <ul class="mt-4 space-y-4">
                        <?php foreach ($activities as $activity): ?>
                            <?php $meta = activity_meta((string) $activity['action']); ?>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                    <i data-lucide="<?= e($meta['icon']) ?>" class="h-3.5 w-3.5"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium leading-5 text-slate-700"><?= e($meta['label']) ?></p>
                                    <p class="line-clamp-2 text-[11px] leading-4 text-slate-400"><?= e($activity['description'] ?? '') ?></p>
                                    <p class="mt-0.5 text-[10px] text-slate-400"><?= e(format_date_id($activity['created_at'], true)) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</section>
