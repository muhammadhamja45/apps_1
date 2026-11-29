<?php
/** @var array $pagination */
$current = (int) $pagination['current_page'];
$last = (int) $pagination['last_page'];
$pages = [];

if ($last <= 7) {
    $pages = range(1, $last);
} else {
    $pages[] = 1;
    $start = max(2, $current - 1);
    $end = min($last - 1, $current + 1);

    if ($start > 2) {
        $pages[] = '...';
    }

    for ($page = $start; $page <= $end; $page++) {
        $pages[] = $page;
    }

    if ($end < $last - 1) {
        $pages[] = '...';
    }

    $pages[] = $last;
}
?>
<div class="mt-8 flex flex-col gap-4 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-xs text-slate-500">
        Menampilkan
        <span class="font-medium text-slate-700"><?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?></span>
        dari <span class="font-medium text-slate-700"><?= (int) $pagination['total'] ?></span> data
    </p>

    <?php if ($last > 1): ?>
        <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
            <a href="?<?= e(query_with(['page' => max(1, $current - 1)])) ?>"
               class="btn btn-secondary btn-sm <?= $current <= 1 ? 'pointer-events-none opacity-40' : '' ?>"
               aria-label="Halaman sebelumnya">
                <i data-lucide="chevron-left" class="h-3.5 w-3.5"></i>
                <span class="hidden sm:inline">Sebelumnya</span>
            </a>

            <?php foreach ($pages as $page): ?>
                <?php if ($page === '...'): ?>
                    <span class="px-1 text-xs text-slate-400">…</span>
                <?php else: ?>
                    <a href="?<?= e(query_with(['page' => (int) $page])) ?>"
                       class="inline-flex h-8 min-w-8 items-center justify-center rounded-md px-2 text-xs font-medium transition <?= (int) $page === $current ? 'bg-navy-900 text-white' : 'text-slate-600 hover:bg-slate-100' ?>"
                       <?= (int) $page === $current ? 'aria-current="page"' : '' ?>>
                        <?= (int) $page ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>

            <a href="?<?= e(query_with(['page' => min($last, $current + 1)])) ?>"
               class="btn btn-secondary btn-sm <?= $current >= $last ? 'pointer-events-none opacity-40' : '' ?>"
               aria-label="Halaman berikutnya">
                <span class="hidden sm:inline">Berikutnya</span>
                <i data-lucide="chevron-right" class="h-3.5 w-3.5"></i>
            </a>
        </nav>
    <?php endif; ?>
</div>
