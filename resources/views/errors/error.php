<section class="container-page py-20 sm:py-28">
    <div class="mx-auto max-w-lg text-center">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-400">
            <i data-lucide="<?= (int) ($status ?? 500) === 404 ? 'file-question' : ((int) ($status ?? 500) === 403 ? 'shield-x' : 'circle-alert') ?>" class="h-6 w-6"></i>
        </span>
        <p class="eyebrow mt-6">Error <?= (int) ($status ?? 500) ?></p>
        <h1 class="display-title mt-3 text-3xl sm:text-4xl"><?= e($title ?? 'Terjadi kesalahan') ?></h1>
        <p class="mt-4 text-sm leading-7 text-slate-500"><?= e($message ?? 'Silakan coba kembali.') ?></p>

        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="<?= url('/') ?>" class="btn btn-primary w-full sm:w-auto">
                <i data-lucide="home" class="h-4 w-4"></i>
                Kembali ke beranda
            </a>
            <?php if ($user !== null): ?>
                <a href="<?= url(($user['role'] ?? '') === 'admin' ? '/admin' : '/dashboard') ?>" class="btn btn-secondary w-full sm:w-auto">
                    <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                    Buka dashboard
                </a>
            <?php else: ?>
                <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary w-full sm:w-auto">
                    <i data-lucide="book-open" class="h-4 w-4"></i>
                    Jelajahi e-book
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
