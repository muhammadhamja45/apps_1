<?php
$isDemo = $demoScores;
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="<?= url('/admin/penilaian') ?>" class="hover:text-navy-900">Penilaian</a>
            <span>/</span>
            <span class="text-slate-600">E-Book #<?= (int) $ebook['id'] ?></span>
        </div>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Penilaian E-Book</h1>
        <p class="mt-2 text-sm text-slate-500">Isi nilai dan catatan dasar penilaian untuk setiap kriteria.</p>
    </div>
    <a href="<?= url('/admin/penilaian') ?>" class="btn btn-secondary btn-sm">
        <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
        Kembali ke daftar
    </a>
</div>

<?php if ($isDemo): ?>
    <div class="mt-5 flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-4">
        <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
        <p class="text-sm leading-6 text-amber-900">
            Nilai yang tersimpan saat ini bagian dari dataset DEMO. Perubahan Anda akan disimpan, tetapi label
            DEMO tetap aktif sampai data demo dihapus dari halaman kriteria.
        </p>
    </div>
<?php endif; ?>

<div class="mt-5 grid gap-5 lg:grid-cols-12">
    <div class="space-y-5 lg:col-span-8">
        <div class="card p-5">
            <div class="flex items-start gap-4">
                <div class="w-16 shrink-0">
                    <div class="cover-frame">
                        <img src="<?= e(!empty($ebook['cover_url']) ? $ebook['cover_url'] : asset('assets/images/cover-placeholder.svg')) ?>"
                             alt="Sampul <?= e($ebook['title']) ?>" <?= !empty($ebook['cover_url']) ? 'data-cover' : '' ?>>
                    </div>
                </div>
                <div class="min-w-0">
                    <h2 class="font-serif text-lg font-medium leading-snug text-navy-900"><?= e($ebook['title']) ?></h2>
                    <p class="mt-1 text-xs text-slate-500"><?= e($ebook['author'] ?: 'Penulis belum tercatat') ?></p>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <span class="badge badge-neutral"><?= e($ebook['category_name'] ?? 'Tanpa kategori') ?></span>
                        <span class="badge badge-neutral"><?= $ebook['publication_year'] ? (int) $ebook['publication_year'] : 'Tahun belum tercatat' ?></span>
                        <?php foreach ($subjects as $subject): ?>
                            <span class="badge badge-blue"><?= e($subject['name']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <form method="post" action="<?= url('/admin/penilaian/' . (int) $ebook['id']) ?>" class="card" novalidate>
            <?= csrf_field() ?>
            <div class="flex items-center justify-between border-b border-slate-200 p-5">
                <div>
                    <h2 class="font-serif text-lg font-medium text-navy-900">Nilai kriteria manual</h2>
                    <p class="mt-1 text-xs text-slate-500">Skala <?= format_number($scoreMin, 0) ?>–<?= format_number($scoreMax, 0) ?>. Kosongkan nilai untuk menghapusnya.</p>
                </div>
                <span class="badge badge-neutral"><?= count($manualCriteria) ?> kriteria</span>
            </div>

            <div class="divide-y divide-slate-100">
                <?php foreach ($manualCriteria as $criterion): ?>
                    <?php
                    $criterionId = (int) $criterion['id'];
                    $saved = $scores[$criterionId] ?? null;
                    $scoreValue = $saved !== null ? (string) $saved['score'] : '';
                    $noteValue = $saved['note'] ?? '';
                    ?>
                    <div class="grid gap-4 p-5 lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <div class="flex items-center gap-2">
                                <span class="flex h-6 min-w-6 items-center justify-center rounded bg-slate-100 px-1.5 text-[10px] font-semibold text-slate-600"><?= e($criterion['code']) ?></span>
                                <p class="text-sm font-medium text-slate-700"><?= e($criterion['name']) ?></p>
                                <span class="badge <?= $criterion['criterion_type'] === 'cost' ? 'badge-amber' : 'badge-blue' ?>">
                                    <?= e(criterion_type_label((string) $criterion['criterion_type'])) ?>
                                </span>
                            </div>
                            <p class="mt-2 text-[11px] leading-5 text-slate-500"><?= e($criterion['description'] ?: 'Tidak ada deskripsi.') ?></p>
                        </div>

                        <div class="lg:col-span-2">
                            <label for="score_<?= $criterionId ?>" class="label">Nilai</label>
                            <input type="number" id="score_<?= $criterionId ?>" name="scores[<?= $criterionId ?>]"
                                   value="<?= e($scoreValue) ?>" min="<?= e($scoreMin) ?>" max="<?= e($scoreMax) ?>" step="0.01"
                                   class="input text-center" placeholder="—">
                            <?php if ($saved !== null): ?>
                                <p class="mt-1 text-[10px] text-slate-400">Diperbarui <?= e(format_date_id($saved['updated_at'])) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="lg:col-span-4">
                            <label for="note_<?= $criterionId ?>" class="label">Dasar / catatan penilaian</label>
                            <textarea id="note_<?= $criterionId ?>" name="notes[<?= $criterionId ?>]" rows="2" maxlength="1000"
                                      class="textarea min-h-[64px] text-xs" placeholder="Contoh: cakupan bab, kedalaman analisis, sumber penilaian…"><?= e($noteValue) ?></textarea>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center justify-between border-t border-slate-200 p-5">
                <p class="text-[11px] text-slate-400">Perubahan dicatat atas nama akun administrator Anda.</p>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="save" class="h-3.5 w-3.5"></i>
                    Simpan penilaian
                </button>
            </div>
        </form>

        <?php if ($computedCriteria !== []): ?>
            <div class="card p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Kriteria otomatis</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">
                    Kriteria berikut tidak diisi manual karena nilainya bergantung pada preferensi mahasiswa saat
                    rekomendasi dijalankan.
                </p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <?php foreach ($computedCriteria as $criterion): ?>
                        <div class="rounded-md border border-slate-200 p-3">
                            <div class="flex items-center gap-2">
                                <span class="flex h-6 min-w-6 items-center justify-center rounded bg-slate-100 px-1.5 text-[10px] font-semibold text-slate-600"><?= e($criterion['code']) ?></span>
                                <p class="text-xs font-medium text-slate-700"><?= e($criterion['name']) ?></p>
                            </div>
                            <p class="mt-1.5 text-[11px] leading-5 text-slate-500"><?= e($criterion['description'] ?: '') ?></p>
                            <p class="mt-1 text-[10px] text-slate-400">
                                <?= $criterion['scoring_method'] === 'interest_match'
                                    ? 'Dihitung dari irisan subbidang minat dengan bidang kajian e-book.'
                                    : 'Dihitung dari proporsi bidang kajian e-book yang sesuai bidang minat.' ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <aside class="space-y-5 lg:col-span-4">
        <div class="card p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Panduan skala</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Gunakan skala yang sama untuk seluruh e-book agar perbandingan TOPSIS konsisten.
            </p>
            <ul class="mt-4 space-y-2.5 text-xs text-slate-600">
                <?php
                $min = (int) round($scoreMin);
                $max = (int) round($scoreMax);
                $levelLabels = [
                    1 => 'Sangat rendah — hampir tidak memenuhi kriteria',
                    2 => 'Rendah — memenuhi sebagian kecil kriteria',
                    3 => 'Cukup — memenuhi kriteria secara wajar',
                    4 => 'Tinggi — memenuhi sebagian besar kriteria',
                    5 => 'Sangat tinggi — memenuhi seluruh kriteria dengan sangat baik',
                ];
                ?>
                <?php for ($score = $max; $score >= $min; $score--): ?>
                    <li class="flex items-start gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[10px] font-semibold text-navy-700"><?= $score ?></span>
                        <span class="leading-5"><?= e($levelLabels[$score] ?? 'Nilai ' . $score) ?></span>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>

        <div class="card p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Sumber nilai</h2>
            <p class="mt-2 text-xs leading-5 text-slate-500">
                Nilai merupakan penilaian akademik administrator terhadap isi publikasi. Cantumkan dasar penilaian
                pada kolom catatan, misalnya cakupan bab, kedalaman analisis, atau kemutakhiran data.
            </p>
            <p class="mt-3 text-[11px] leading-5 text-slate-400">
                Aplikasi tidak menggunakan data log pembacaan DPR RI karena data tersebut tidak tersedia secara resmi
                pada sumber yang digunakan.
            </p>
        </div>

        <a href="<?= url('/ebook/' . (int) $ebook['id']) ?>" class="btn btn-secondary w-full">
            <i data-lucide="eye" class="h-4 w-4"></i>
            Lihat halaman publik
        </a>
    </aside>
</div>
