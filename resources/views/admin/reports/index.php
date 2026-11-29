<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl font-medium text-navy-900">Laporan PDF</h1>
        <p class="mt-2 text-sm text-slate-500">Unduh laporan dari data terbaru di database.</p>
    </div>
    <a href="<?= url('/ranking') ?>" class="btn btn-secondary btn-sm">Lihat ranking lengkap</a>
</div>

<ul class="mt-6 divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white">
    <?php foreach ($reports as $key => $report): ?>
        <li class="flex flex-wrap items-center justify-between gap-3 p-4 sm:px-5">
            <h2 class="font-medium text-navy-900"><?= e($report) ?></h2>
            <a href="<?= url('/admin/laporan/' . $key . '/pdf') ?>" class="btn btn-secondary btn-sm"
               aria-label="Unduh <?= e($report) ?>">
                <i data-lucide="download" class="h-4 w-4"></i> Unduh PDF
            </a>
        </li>
    <?php endforeach; ?>
</ul>
