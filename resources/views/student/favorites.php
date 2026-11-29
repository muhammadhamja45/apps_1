<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Koleksi pribadi</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">E-Book Favorit</h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">Daftar publikasi yang Anda simpan untuk dibaca kembali.</p>
            </div>
            <a href="<?= url('/jelajahi') ?>" class="btn btn-secondary btn-sm">
                <i data-lucide="search" class="h-3.5 w-3.5"></i>
                Cari e-book lain
            </a>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php if ($ebooks === []): ?>
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                <i data-lucide="bookmark" class="h-5 w-5"></i>
            </span>
            <h2 class="mt-4 font-serif text-xl font-medium text-navy-900">Belum ada e-book favorit</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                Buka detail e-book, lalu tekan tombol simpan untuk menambahkannya ke daftar ini.
            </p>
            <a href="<?= url('/jelajahi') ?>" class="btn btn-primary btn-sm mt-5">Jelajahi koleksi</a>
        </div>
    <?php else: ?>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($ebooks as $ebook): ?>
                <?php $showDescription = true; require base_path('resources/views/partials/ebook-card.php'); ?>
            <?php endforeach; ?>
        </div>

        <?php require base_path('resources/views/partials/pagination.php'); ?>
    <?php endif; ?>
</section>
