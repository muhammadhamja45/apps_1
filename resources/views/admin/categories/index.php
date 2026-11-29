<?php
$formAction = $editing !== null ? url('/admin/kategori/' . (int) $editing['id'] . '/update') : url('/admin/kategori');
$nameValue = old('name', $editing['name'] ?? '');
$descriptionValue = old('description', $editing['description'] ?? '');
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Katalog</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Kategori E-Book</h1>
        <p class="mt-2 text-sm text-slate-500">Kelompokkan publikasi untuk memudahkan penelusuran.</p>
    </div>
    <?php if ($editing !== null): ?>
        <a href="<?= url('/admin/kategori') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="x" class="h-3.5 w-3.5"></i>
            Batal mengubah
        </a>
    <?php endif; ?>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-8">
        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="table-base min-w-[640px]">
                    <thead>
                        <tr>
                            <th>Nama kategori</th>
                            <th class="w-64">Deskripsi</th>
                            <th class="w-28 text-center">E-book</th>
                            <th class="w-28 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($categories === []): ?>
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada kategori.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <p class="text-sm font-medium text-navy-900"><?= e($category['name']) ?></p>
                                    <p class="mt-0.5 text-[10px] text-slate-400"><?= e($category['slug']) ?></p>
                                </td>
                                <td class="text-xs text-slate-500"><?= e($category['description'] ?: '—') ?></td>
                                <td class="text-center text-xs text-slate-600"><?= (int) $category['ebook_count'] ?></td>
                                <td>
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="<?= url('/admin/kategori?edit=' . (int) $category['id']) ?>" class="btn btn-secondary btn-sm" title="Ubah">
                                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                        </a>
                                        <form method="post" action="<?= url('/admin/kategori/' . (int) $category['id'] . '/delete') ?>" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50" title="Hapus"
                                                    data-confirm="Hapus kategori &quot;<?= e($category['name']) ?>&quot;? E-book terkait akan menjadi tanpa kategori.">
                                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="lg:col-span-4">
        <div class="card p-5 lg:sticky lg:top-24">
            <h2 class="font-serif text-lg font-medium text-navy-900"><?= $editing !== null ? 'Ubah kategori' : 'Tambah kategori' ?></h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Nama kategori harus unik. Slug dibuat otomatis dari nama.
            </p>

            <form method="post" action="<?= $formAction ?>" class="mt-4 space-y-4" novalidate>
                <?= csrf_field() ?>

                <div>
                    <label for="name" class="label">Nama kategori <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="<?= e($nameValue) ?>" required maxlength="120"
                           class="input" placeholder="Contoh: Buku Penerbitan">
                </div>

                <div>
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" maxlength="500" class="textarea"
                              placeholder="Keterangan singkat kategori…"><?= e($descriptionValue) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <?= $editing !== null ? 'Simpan perubahan' : 'Tambah kategori' ?>
                </button>
            </form>
        </div>
    </div>
</div>
