<?php $flashes = pull_flashes(); ?>
<?php foreach ($flashes as $flash): ?>
    <?php
    $type = $flash['type'] ?? 'info';
    $styles = [
        'success' => ['border-emerald-200', 'bg-emerald-50', 'text-emerald-800', 'circle-check'],
        'error' => ['border-red-200', 'bg-red-50', 'text-red-800', 'circle-alert'],
        'warning' => ['border-amber-200', 'bg-amber-50', 'text-amber-900', 'triangle-alert'],
        'info' => ['border-blue-200', 'bg-blue-50', 'text-blue-800', 'info'],
    ];
    [$border, $background, $text, $icon] = $styles[$type] ?? $styles['info'];
    ?>
    <div data-flash class="pointer-events-auto flex items-start gap-3 rounded-md border <?= $border ?> <?= $background ?> px-4 py-3 shadow-card">
        <i data-lucide="<?= e($icon) ?>" class="mt-0.5 h-4 w-4 shrink-0 <?= $text ?>"></i>
        <p class="flex-1 text-sm <?= $text ?>"><?= e($flash['message'] ?? '') ?></p>
        <button type="button" data-flash-close class="rounded p-0.5 <?= $text ?> opacity-60 transition hover:opacity-100" aria-label="Tutup pemberitahuan">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
<?php endforeach; ?>
