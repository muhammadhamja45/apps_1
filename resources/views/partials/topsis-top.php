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
            <?php foreach ($topDetails as $detail): ?>
                <li class="card p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="badge badge-navy">Top <?= (int) $detail['rank_position'] ?></span>
                        <span class="tabular text-sm font-semibold text-navy-900"><?= format_number($detail['preference'], 6) ?></span>
                    </div>
                    <a href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"
                       class="mt-3 block font-serif text-lg font-medium text-navy-900 hover:text-accent-700"><?= e($detail['title']) ?></a>
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        <?= e($detail['author'] ?: 'Penulis belum tercatat') ?>
                        · <?= e($detail['category_name'] ?: 'Tanpa kategori') ?>
                    </p>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
