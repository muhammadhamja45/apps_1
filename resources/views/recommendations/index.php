<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-14">
        <h1 class="display-title text-3xl sm:text-4xl">Rekomendasi E-Book</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">
            TOPSIS menghitung peringkat dari nilai manual dan bobot seluruh kriteria aktif.
            <?= (int) $readiness['scored_count'] ?> dari <?= (int) $readiness['published_count'] ?> e-book terbit memiliki nilai lengkap.
        </p>
        <div class="mt-5 flex flex-wrap items-center gap-2">
            <?php if ($readiness['can_run']): ?>
                <form method="post" action="<?= url('/rekomendasi/jalankan') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-sm">Hitung dan Simpan Hasil</button>
                </form>
            <?php endif; ?>
            <a href="<?= url('/rekomendasi/riwayat') ?>" class="btn btn-secondary btn-sm">Riwayat perhitungan</a>
            <?php if ($latestCalculation !== null): ?>
                <a href="<?= url('/rekomendasi/' . (int) $latestCalculation['id']) ?>" class="btn btn-secondary btn-sm">Hasil terakhir tersimpan</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container-page space-y-6 py-8 lg:py-10">
    <?php if ($readiness['demo_scores'] || $readiness['demo_weights']): ?>
        <p class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Database masih memuat penilaian atau bobot DEMO.</p>
    <?php endif; ?>
    <?php require base_path('resources/views/partials/topsis-top.php'); ?>
</div>
