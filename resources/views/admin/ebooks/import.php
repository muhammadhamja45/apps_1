<?php
$isSyncResult = $result !== null && array_key_exists('updated', $result);
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="<?= url('/admin/ebooks') ?>" class="hover:text-navy-900">E-Book</a>
            <span>/</span>
            <span class="text-slate-600">Import / Ekspor</span>
        </div>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Import & Ekspor Data</h1>
        <p class="mt-2 text-sm text-slate-500">Tambah data melalui CSV atau sinkronkan staging dari portal DPR RI.</p>
    </div>
    <a href="<?= url('/admin/ebooks') ?>" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
        Kembali ke katalog
    </a>
</div>

<?php if ($result !== null): ?>
    <div class="mt-5 rounded-lg border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-lg font-medium text-navy-900">Hasil terakhir</h2>
            <span class="badge <?= empty($result['errors']) ? 'badge-emerald' : 'badge-amber' ?>">
                <?= empty($result['errors']) ? 'Selesai' : 'Selesai dengan catatan' ?>
            </span>
        </div>

        <?php if ($isSyncResult): ?>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Baris staging</p><p class="mt-1 text-lg font-medium text-navy-900"><?= (int) ($result['total'] ?? 0) ?></p></div>
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Baru</p><p class="mt-1 text-lg font-medium text-emerald-700"><?= (int) ($result['inserted'] ?? 0) ?></p></div>
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Diperbarui</p><p class="mt-1 text-lg font-medium text-blue-700"><?= (int) ($result['updated'] ?? 0) ?></p></div>
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Dilewati</p><p class="mt-1 text-lg font-medium text-slate-600"><?= (int) ($result['skipped'] ?? 0) ?></p></div>
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Bidang terhubung</p><p class="mt-1 text-lg font-medium text-navy-900"><?= (int) ($result['subjects_assigned'] ?? 0) ?></p></div>
            </div>
        <?php else: ?>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Ditambahkan</p><p class="mt-1 text-lg font-medium text-emerald-700"><?= (int) ($result['inserted'] ?? 0) ?></p></div>
                <div class="rounded-md bg-slate-50 p-3"><p class="text-[10px] uppercase tracking-wide text-slate-400">Dilewati</p><p class="mt-1 text-lg font-medium text-slate-600"><?= (int) ($result['skipped'] ?? 0) ?></p></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($result['errors'])): ?>
            <div class="mt-4 rounded-md border border-red-200 bg-red-50 p-3">
                <p class="text-xs font-semibold text-red-800">Kesalahan</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11px] leading-5 text-red-700">
                    <?php foreach ($result['errors'] as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($result['warnings'])): ?>
            <div class="mt-3 rounded-md border border-amber-200 bg-amber-50 p-3">
                <p class="text-xs font-semibold text-amber-800">Peringatan</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-4 text-[11px] leading-5 text-amber-800">
                    <?php foreach ($result['warnings'] as $warning): ?>
                        <li><?= e($warning) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <div class="card p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-navy-50 text-navy-700">
                <i data-lucide="upload" class="h-4 w-4"></i>
            </span>
            <div>
                <h2 class="font-serif text-lg font-medium text-navy-900">Import CSV</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">
                    Unggah berkas CSV (maksimal 2 MB). Pemisah koma atau titik koma didukung. Baris dengan judul
                    dan tahun yang sudah ada akan dilewati.
                </p>
            </div>
        </div>

        <form method="post" action="<?= url('/admin/ebooks/import') ?>" enctype="multipart/form-data" class="mt-4 space-y-3">
            <?= csrf_field() ?>
            <div>
                <label for="csv" class="label">Berkas CSV</label>
                <input type="file" id="csv" name="csv" accept=".csv,text/csv" required
                       class="block w-full cursor-pointer rounded-md border border-slate-300 bg-white text-xs text-slate-500 file:mr-3 file:border-0 file:bg-slate-100 file:px-3 file:py-2.5 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200">
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="upload" class="h-3.5 w-3.5"></i>
                    Impor CSV
                </button>
                <a href="<?= url('/admin/ebooks/template') ?>" class="btn btn-secondary btn-sm">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>
                    Template CSV
                </a>
                <a href="<?= url('/admin/ebooks/export') ?>" class="btn btn-ghost btn-sm">
                    <i data-lucide="file-down" class="h-3.5 w-3.5"></i>
                    Ekspor katalog
                </a>
            </div>
        </form>

        <div class="mt-4 rounded-md bg-slate-50 p-3">
            <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Kolom yang didukung</p>
            <p class="mt-1.5 text-[11px] leading-5 text-slate-500">
                <code class="rounded bg-white px-1">title</code> (wajib),
                <code class="rounded bg-white px-1">author</code>,
                <code class="rounded bg-white px-1">publisher</code>,
                <code class="rounded bg-white px-1">publication_year</code>,
                <code class="rounded bg-white px-1">category</code>,
                <code class="rounded bg-white px-1">subjects</code> (pisahkan dengan ;),
                <code class="rounded bg-white px-1">description</code>,
                <code class="rounded bg-white px-1">cover_url</code>,
                <code class="rounded bg-white px-1">source_url</code>,
                <code class="rounded bg-white px-1">page_count</code>,
                <code class="rounded bg-white px-1">publication_status</code>.
            </p>
        </div>
    </div>

    <div class="card p-5">
        <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-navy-50 text-navy-700">
                <i data-lucide="refresh-cw" class="h-4 w-4"></i>
            </span>
            <div>
                <h2 class="font-serif text-lg font-medium text-navy-900">Sinkronisasi staging DPR RI</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">
                    Tabel <code class="rounded bg-slate-100 px-1">ebook_showcase</code> menyimpan data mentah hasil
                    pengambilan dari portal e-media. Sinkronisasi akan menambah e-book baru dan memperbarui metadata
                    sumber tanpa menimpa penulis, kategori, atau bidang kajian yang telah diubah administrator.
                </p>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between rounded-md border border-slate-200 p-3">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Baris staging</p>
                <p class="mt-1 text-lg font-medium text-navy-900"><?= (int) $showcaseCount ?></p>
            </div>
            <span class="badge <?= $showcaseCount > 0 ? 'badge-emerald' : 'badge-neutral' ?>">
                <?= $showcaseCount > 0 ? 'Siap disinkronkan' : 'Belum ada data' ?>
            </span>
        </div>

        <form method="post" action="<?= url('/admin/ebooks/sync') ?>" class="mt-3">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary btn-sm w-full" <?= $showcaseCount > 0 ? '' : 'disabled' ?>>
                <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
                Sinkronkan sekarang
            </button>
        </form>

        <div class="mt-4 space-y-2 text-[11px] leading-5 text-slate-500">
            <p class="font-medium text-slate-700">Menambahkan data baru secara manual:</p>
            <ol class="list-decimal space-y-1 pl-4">
                <li>Tambahkan baris ke berkas <code class="rounded bg-slate-100 px-1">data_book.sql</code> (tabel <code class="rounded bg-slate-100 px-1">ebook_showcase</code>).</li>
                <li>Jalankan <code class="rounded bg-slate-100 px-1">php database/import_showcase.php</code> di terminal untuk memuat ulang staging dan menyinkronkan katalog.</li>
                <li>Alternatif: masukkan data ke tabel staging melalui psql, lalu tekan tombol sinkronisasi di atas.</li>
            </ol>
            <p>
                Klasifikasi bidang kajian otomatis hanya diterapkan pada e-book baru dan dapat diperbaiki
                melalui menu ubah e-book.
            </p>
        </div>
    </div>
</div>
