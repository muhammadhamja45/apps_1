<section aria-labelledby="topsis-top-title">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 id="topsis-top-title" class="font-serif text-2xl font-medium text-navy-900">Rekomendasi Teratas</h2>
        <?php if (empty($onRankingPage)): ?>
            <a href="<?= url('/ranking') ?>" class="btn btn-secondary btn-sm">Lihat ranking lengkap</a>
        <?php endif; ?>
    </div>
    <?php if ($topDetails === []): ?>
        <p class="mt-3 rounded-md border border-slate-200 bg-white p-4 text-sm text-slate-500">
            Ranking tersedia setelah bobot kriteria diatur dan setidaknya satu e-book memiliki nilai lengkap.
        </p>
    <?php else: ?>
        <ol class="mt-4 grid gap-4 md:grid-cols-3">
            <?php foreach ($topDetails as $index => $detail): ?>
                <?php $cover = trim((string) ($detail['cover_url'] ?? '')); ?>
                <li class="card p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="badge badge-navy">Top <?= $index + 1 ?></span>
                        <span class="tabular text-sm font-semibold text-navy-900"><?= format_number($detail['preference'], 6) ?></span>
                    </div>
                    <div class="mt-3 flex items-start gap-3">
                        <div class="cover-frame w-16 shrink-0">
                            <?php if ($cover !== ''): ?>
                                <img src="<?= e($cover) ?>" alt="Sampul <?= e($detail['title']) ?>" data-cover loading="lazy">
                            <?php else: ?>
                                <img src="<?= asset('assets/images/cover-placeholder.svg') ?>" alt="Sampul belum tersedia" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"
                               class="block font-serif text-lg font-medium text-navy-900 hover:text-accent-700"><?= e($detail['title']) ?></a>
                            <p class="mt-2 text-xs leading-5 text-slate-500">
                                <?= e($detail['author'] ?: 'Penulis belum tercatat') ?>
                                · <?= e($detail['category_name'] ?: 'Tanpa kategori') ?>
                            </p>
                            <?php if ($index + 1 !== (int) $detail['rank_position']): ?>
                                <p class="mt-1 text-xs text-slate-500">Peringkat <?= (int) $detail['rank_position'] ?> bersama</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
