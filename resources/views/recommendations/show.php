<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-9 lg:py-12">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-400 no-print" aria-label="Breadcrumb">
            <a href="<?= url('/dashboard') ?>" class="hover:text-navy-900">Dashboard</a>
            <span>/</span>
            <a href="<?= url('/rekomendasi') ?>" class="hover:text-navy-900">Rekomendasi</a>
            <span>/</span>
            <a href="<?= url('/rekomendasi/' . (int) $calculation['id']) ?>" class="hover:text-navy-900">Hasil #<?= (int) $calculation['id'] ?></a>
            <span>/</span>
            <span class="text-slate-600">Perhitungan</span>
        </nav>

        <div class="mt-5 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="eyebrow">Transparansi perhitungan</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Detail Perhitungan TOPSIS</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Seluruh tahapan di bawah dihitung di server dan disimpan sebagai bagian dari riwayat penelitian.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 no-print">
                <a href="<?= url('/rekomendasi/' . (int) $calculation['id']) ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Hasil ranking
                </a>
                <a href="<?= url('/rekomendasi/' . (int) $calculation['id'] . '/ekspor') ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    Ekspor CSV
                </a>
                <button type="button" data-print class="btn btn-primary btn-sm">
                    <i data-lucide="printer" class="h-3.5 w-3.5"></i>
                    Cetak
                </button>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php $isAdminView = false; require base_path('resources/views/partials/topsis-calculation-content.php'); ?>
</section>
