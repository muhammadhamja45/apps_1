<?php
$formAction = $editing !== null ? url('/admin/bidang/' . (int) $editing['id'] . '/update') : url('/admin/bidang');
$nameValue = old('name', $editing['name'] ?? '');
$fieldValue = old('field', $editing['field'] ?? ($fields[0] ?? ''));
$descriptionValue = old('description', $editing['description'] ?? '');
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">Katalog</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Bidang Kajian</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola subbidang untuk memetakan minat mahasiswa dan isi e-book.</p>
    </div>
    <?php if ($editing !== null): ?>
        <a href="<?= url('/admin/bidang') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="x" class="h-3.5 w-3.5"></i>
            Batal mengubah
        </a>
    <?php endif; ?>
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-12">
    <div class="space-y-6 lg:col-span-8">
        <?php foreach ($subjectsByField as $field => $subjects): ?>
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                    <h2 class="font-serif text-lg font-medium text-navy-900"><?= e($field) ?></h2>
                    <span class="text-[11px] text-slate-400"><?= count($subjects) ?> subbidang</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-base min-w-[560px]">
                        <thead>
                            <tr>
                                <th>Subbidang</th>
                                <th class="w-64">Deskripsi</th>
                                <th class="w-24 text-center">E-book</th>
                                <th class="w-24 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject): ?>
                                <tr>
                                    <td>
                                        <p class="text-sm font-medium text-navy-900"><?= e($subject['name']) ?></p>
                                        <p class="mt-0.5 text-[10px] text-slate-400"><?= e($subject['slug']) ?></p>
                                    </td>
                                    <td class="text-xs text-slate-500"><?= e($subject['description'] ?: '—') ?></td>
                                    <td class="text-center text-xs text-slate-600"><?= (int) $subject['ebook_count'] ?></td>
                                    <td>
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="<?= url('/admin/bidang?edit=' . (int) $subject['id']) ?>" class="btn btn-secondary btn-sm" title="Ubah">
                                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                            </a>
                                            <form method="post" action="<?= url('/admin/bidang/' . (int) $subject['id'] . '/delete') ?>" class="inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-ghost btn-sm text-red-600 hover:bg-red-50" title="Hapus"
                                                        data-confirm="Hapus bidang kajian &quot;<?= e($subject['name']) ?>&quot;? Relasi ke e-book dan minat mahasiswa akan terhapus.">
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
        <?php endforeach; ?>
    </div>

    <div class="lg:col-span-4">
        <div class="card p-5 lg:sticky lg:top-24">
            <h2 class="font-serif text-lg font-medium text-navy-900"><?= $editing !== null ? 'Ubah bidang kajian' : 'Tambah bidang kajian' ?></h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Subbidang harus berada di bawah salah satu bidang minat yang tersedia.
            </p>

            <form method="post" action="<?= $formAction ?>" class="mt-4 space-y-4" novalidate>
                <?= csrf_field() ?>

                <div>
                    <label for="name" class="label">Nama subbidang <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="<?= e($nameValue) ?>" required maxlength="120"
                           class="input" placeholder="Contoh: Hukum Tata Negara">
                </div>

                <div>
                    <label for="field" class="label">Bidang minat <span class="text-red-500">*</span></label>
                    <select id="field" name="field" class="select" required>
                        <?php foreach ($fields as $field): ?>
                            <option value="<?= e($field) ?>" <?= $fieldValue === $field ? 'selected' : '' ?>><?= e($field) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" maxlength="500" class="textarea"
                              placeholder="Cakupan kajian subbidang…"><?= e($descriptionValue) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <?= $editing !== null ? 'Simpan perubahan' : 'Tambah bidang' ?>
                </button>
            </form>
        </div>
    </div>
</div>
