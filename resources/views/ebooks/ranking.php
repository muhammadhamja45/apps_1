<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-14">
        <h1 class="display-title text-3xl sm:text-4xl">Ranking E-Book TOPSIS</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">
            <?= (int) $readiness['scored_count'] ?> dari <?= (int) $readiness['published_count'] ?> e-book terbit memiliki nilai lengkap.
        </p>
        <div class="mt-5 flex flex-wrap gap-2">
            <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary btn-sm">Kembali ke katalog</a>
            <?php if ($details !== []): ?>
                <a href="#tahapan" class="btn btn-primary btn-sm">Lihat tahapan perhitungan</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container-page space-y-8 py-8 lg:py-10">
    <?php if ($readiness['demo_scores'] || $readiness['demo_weights']): ?>
        <p class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Database masih memuat penilaian atau bobot DEMO.</p>
    <?php endif; ?>
    <?php $onRankingPage = true; require base_path('resources/views/partials/topsis-top.php'); ?>

    <?php if ($details !== []): ?>
        <section class="card overflow-hidden" aria-labelledby="ranking-lengkap">
            <h2 id="ranking-lengkap" class="p-5 font-serif text-xl font-medium text-navy-900">Ranking Lengkap</h2>
            <div class="overflow-x-auto">
                <table class="table-base min-w-[640px]">
                    <thead>
                        <tr><th scope="col">Ranking</th><th scope="col">Judul</th><th scope="col">Penulis</th><th scope="col">Kategori</th><th scope="col" class="text-right">Nilai TOPSIS</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($details as $detail): ?>
                            <tr>
                                <td><?= (int) $detail['rank_position'] ?></td>
                                <td><a class="font-medium text-navy-900 hover:text-accent-700" href="<?= url('/ebook/' . (int) $detail['ebook_id']) ?>"><?= e($detail['title']) ?></a></td>
                                <td><?= e($detail['author'] ?: '—') ?></td>
                                <td><?= e($detail['category_name'] ?: '—') ?></td>
                                <td class="tabular text-right"><?= format_number($detail['preference'], 6) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <details id="tahapan" class="scroll-mt-24" open>
            <summary class="mb-4 cursor-pointer font-serif text-xl font-medium text-navy-900">Tahapan Perhitungan TOPSIS</summary>
            <?php
            $calculation = [
                'candidate_count' => count($details),
                'excluded_count' => $readiness['missing_scores'],
                'created_at' => date('c'),
            ];
            $subjectNames = [];
            $liveCalculation = true;
            require base_path('resources/views/partials/topsis-calculation-content.php');
            ?>
        </details>
    <?php endif; ?>
</div>
