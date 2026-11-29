<?php
$isEdit = $ebook !== null;
$action = $isEdit ? url('/admin/ebooks/' . (int) $ebook['id'] . '/update') : url('/admin/ebooks');
$checkedSubjects = old('subjects', $selectedSubjects);
if (!is_array($checkedSubjects)) {
    $checkedSubjects = [];
}
$checkedSubjects = array_map('intval', $checkedSubjects);

$value = static function (string $key, mixed $default = '') use ($ebook): mixed {
    return old($key, $ebook[$key] ?? $default);
};

$featuredChecked = (bool) old('is_featured', $ebook['is_featured'] ?? false);
$status = (string) $value('publication_status', 'published');
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="<?= url('/admin/ebooks') ?>" class="hover:text-navy-900">E-Book</a>
            <span>/</span>
            <span class="text-slate-600"><?= $isEdit ? 'Ubah' : 'Tambah' ?></span>
        </div>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900"><?= $isEdit ? 'Ubah E-Book' : 'Tambah E-Book' ?></h1>
        <p class="mt-2 text-sm text-slate-500">
            <?= $isEdit ? 'Perbarui metadata, bidang kajian, dan status publikasi.' : 'Masukkan data e-book baru ke katalog.' ?>
        </p>
    </div>
    <a href="<?= url('/admin/ebooks') ?>" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
        Kembali
    </a>
</div>

<form method="post" action="<?= $action ?>" class="mt-6 grid gap-6 lg:grid-cols-12" novalidate>
    <?= csrf_field() ?>

    <div class="space-y-5 lg:col-span-8">
        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Metadata publikasi</h2>
                <p class="mt-1 text-xs text-slate-500">Data ini ditampilkan pada katalog dan detail e-book.</p>
            </div>

            <div class="space-y-5 p-5">
                <div>
                    <label for="title" class="label">Judul e-book <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="<?= e($value('title')) ?>" required maxlength="300" class="input" placeholder="Judul lengkap publikasi">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="author" class="label">Penulis</label>
                        <input type="text" id="author" name="author" value="<?= e($value('author')) ?>" maxlength="200" class="input" placeholder="Nama penulis (opsional)">
                    </div>
                    <div>
                        <label for="publisher" class="label">Penerbit</label>
                        <input type="text" id="publisher" name="publisher" value="<?= e($value('publisher')) ?>" maxlength="200" class="input" placeholder="Nama penerbit (opsional)">
                    </div>
                    <div>
                        <label for="publication_year" class="label">Tahun terbit</label>
                        <input type="number" id="publication_year" name="publication_year" value="<?= e($value('publication_year')) ?>"
                               min="1900" max="2100" class="input" placeholder="Contoh: 2025">
                    </div>
                    <div>
                        <label for="page_count" class="label">Jumlah halaman</label>
                        <input type="number" id="page_count" name="page_count" value="<?= e($value('page_count')) ?>"
                               min="1" max="100000" class="input" placeholder="Contoh: 120">
                    </div>
                    <div>
                        <label for="category_id" class="label">Kategori</label>
                        <select id="category_id" name="category_id" class="select">
                            <option value="">Tanpa kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id'] ?>" <?= (int) $value('category_id') === (int) $category['id'] ? 'selected' : '' ?>>
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="publication_status" class="label">Status publikasi</label>
                        <select id="publication_status" name="publication_status" class="select" required>
                            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
                            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draf</option>
                            <option value="archived" <?= $status === 'archived' ? 'selected' : '' ?>>Diarsipkan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" maxlength="10000" class="textarea"
                              placeholder="Ringkasan isi publikasi…"><?= e($value('description')) ?></textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Tautan & sumber</h2>
                <p class="mt-1 text-xs text-slate-500">Gunakan URL sumber resmi apabila tersedia.</p>
            </div>
            <div class="grid gap-5 p-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="cover_url" class="label">URL sampul</label>
                    <input type="url" id="cover_url" name="cover_url" value="<?= e($value('cover_url')) ?>" class="input" placeholder="https://…">
                </div>
                <div class="sm:col-span-2">
                    <label for="source_url" class="label">URL dokumen resmi</label>
                    <input type="url" id="source_url" name="source_url" value="<?= e($value('source_url')) ?>" class="input" placeholder="https://…">
                </div>
                <div class="sm:col-span-2">
                    <label class="flex cursor-pointer items-start gap-2.5 rounded-md border border-slate-200 p-3 hover:bg-slate-50">
                        <input type="checkbox" name="is_featured" value="1" class="form-check mt-0.5" <?= $featuredChecked ? 'checked' : '' ?>>
                        <span>
                            <span class="block text-sm text-slate-700">Tampilkan sebagai unggulan</span>
                            <span class="block text-[11px] text-slate-400">E-book unggulan diprioritaskan pada bagian publikasi pilihan di beranda.</span>
                        </span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-5 lg:col-span-4">
        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Bidang kajian</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">
                    Bidang kajian memengaruhi kriteria C1 dan C2 saat mahasiswa menjalankan rekomendasi.
                </p>
            </div>
            <div class="space-y-4 p-5">
                <?php foreach ($subjectsByField as $field => $subjects): ?>
                    <div class="rounded-md border border-slate-200 p-3">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400"><?= e($field) ?></p>
                        <div class="mt-2 space-y-2">
                            <?php foreach ($subjects as $subject): ?>
                                <label class="flex cursor-pointer items-start gap-2.5 rounded px-1 py-1 hover:bg-slate-50">
                                    <input type="checkbox" name="subjects[]" value="<?= (int) $subject['id'] ?>"
                                           class="form-check mt-0.5" <?= in_array((int) $subject['id'], $checkedSubjects, true) ? 'checked' : '' ?>>
                                    <span class="text-sm text-slate-600"><?= e($subject['name']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start gap-2.5 text-[11px] leading-5 text-slate-500">
                <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                <p>
                    Hindari memasukkan data publikasi yang tidak dapat diverifikasi. Untuk data dari portal DPR RI,
                    gunakan fitur sinkronisasi staging agar metadata tetap konsisten.
                </p>
            </div>
            <div class="mt-4 flex flex-col gap-2">
                <button type="submit" class="btn btn-primary w-full">
                    <i data-lucide="save" class="h-4 w-4"></i>
                    <?= $isEdit ? 'Simpan perubahan' : 'Tambahkan e-book' ?>
                </button>
                <a href="<?= url('/admin/ebooks') ?>" class="btn btn-secondary w-full">Batal</a>
            </div>
        </div>
    </div>
</form>
