<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400 no-print">
            <a href="<?= url('/admin/perhitungan') ?>" class="hover:text-navy-900">Riwayat Perhitungan</a>
            <span>/</span>
            <span class="text-slate-600">#<?= (int) $calculation['id'] ?></span>
        </div>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Detail Perhitungan TOPSIS</h1>
        <p class="mt-2 text-sm text-slate-500">
            <?= e($calculation['user_name']) ?> · <?= e(format_date_id($calculation['created_at'], true)) ?>
        </p>
    </div>
    <div class="flex flex-wrap gap-2 no-print">
        <a href="<?= url('/admin/perhitungan') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Kembali
        </a>
        <a href="<?= url('/admin/perhitungan/' . (int) $calculation['id'] . '/ekspor') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="download" class="h-3.5 w-3.5"></i>
            Ekspor CSV
        </a>
        <button type="button" data-print class="btn btn-primary btn-sm">
            <i data-lucide="printer" class="h-3.5 w-3.5"></i>
            Cetak
        </button>
    </div>
</div>

<div class="mt-6">
    <?php $isAdminView = true; require base_path('resources/views/partials/topsis-calculation-content.php'); ?>
</div>
