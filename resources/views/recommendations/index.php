<?php
$selectedIds = array_map('intval', (array) old('subjects', $interestIds));
$defaultField = old('interest_field', $profile['interest_field'] ?? array_key_first($subjectsByField));
if (!in_array($defaultField, $fields, true) && $fields !== []) {
    $defaultField = $fields[0];
}

$criteria = $readiness['criteria'];
$totalWeight = array_sum(array_map(static fn (array $criterion): float => (float) ($criterion['weight'] ?? 0), $criteria));
$canRun = (bool) $readiness['can_run'];
$demoScores = (bool) $readiness['demo_scores'];
$demoWeights = (bool) $readiness['demo_weights'];
?>
<section class="border-b border-slate-200 bg-paper">
    <div class="container-page py-10 lg:py-12">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <p class="eyebrow">Perhitungan TOPSIS</p>
                <h1 class="display-title mt-2 text-3xl sm:text-4xl">Rekomendasi E-Book</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                    Tentukan bidang dan subbidang minat. Sistem akan menyusun matriks keputusan dari nilai kriteria
                    setiap e-book, lalu menghitung nilai preferensi TOPSIS di server.
                </p>
            </div>
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3 rounded-md border border-slate-200 bg-white p-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-navy-50 text-navy-700">
                        <i data-lucide="list-checks" class="h-4 w-4"></i>
                    </span>
                    <div class="text-xs leading-5 text-slate-500">
                        <?= (int) $readiness['scored_count'] ?> dari <?= (int) $readiness['published_count'] ?>
                        e-book memiliki nilai lengkap
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-page py-8 lg:py-10">
    <?php if ($demoScores || $demoWeights): ?>
        <div class="mb-5 flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-4">
            <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
            <p class="text-sm leading-6 text-amber-900">
                <span class="font-semibold">Data DEMO aktif.</span>
                <?= $demoWeights ? 'Bobot kriteria masih berupa bobot awal.' : '' ?>
                <?= $demoScores ? 'Nilai kriteria masih berisi data demo, bukan penilaian akademik final.' : '' ?>
                Administrator dapat menghapus data demo melalui panel kriteria.
            </p>
        </div>
    <?php endif; ?>

    <?php if (!$readiness['weights_configured']): ?>
        <div class="mb-5 flex items-start gap-3 rounded-md border border-red-200 bg-red-50 p-4">
            <i data-lucide="circle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-red-600"></i>
            <p class="text-sm leading-6 text-red-800">
                <span class="font-semibold">Bobot kriteria belum dikonfigurasi.</span>
                Perhitungan TOPSIS memerlukan bobot seluruh kriteria aktif. Hubungi administrator untuk mengatur
                bobot penelitian terlebih dahulu.
            </p>
        </div>
    <?php endif; ?>

    <?php if ($readiness['missing_scores'] > 0): ?>
        <div class="mb-5 flex items-start gap-3 rounded-md border border-slate-200 bg-slate-50 p-4">
            <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500"></i>
            <p class="text-sm leading-6 text-slate-600">
                <span class="font-medium text-slate-800"><?= (int) $readiness['missing_scores'] ?> e-book belum memiliki nilai lengkap.</span>
                E-book tersebut tidak akan diikutsertakan dalam peringkat. Jumlah e-book yang dikecualikan akan
                dicatat pada hasil perhitungan.
            </p>
        </div>
    <?php endif; ?>

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7">
            <form method="post" action="<?= url('/rekomendasi/jalankan') ?>" class="card" novalidate>
                <?= csrf_field() ?>

                <div class="border-b border-slate-200 p-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-xs font-semibold text-slate-500">1</span>
                        <div>
                            <h2 class="font-serif text-lg font-medium text-navy-900">Pilih bidang minat</h2>
                            <p class="text-xs text-slate-500">Minat menentukan nilai C1 dan C2 pada matriks keputusan.</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="interest_field" class="label">Bidang akademik</label>
                        <select id="interest_field" name="interest_field" class="select" data-field-select required>
                            <?php foreach ($fields as $field): ?>
                                <option value="<?= e($field) ?>" <?= $defaultField === $field ? 'selected' : '' ?>><?= e($field) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="border-b border-slate-200 p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 text-xs font-semibold text-slate-500">2</span>
                            <div>
                                <h2 class="font-serif text-lg font-medium text-navy-900">Pilih subbidang</h2>
                                <p class="text-xs text-slate-500">Pilih satu atau lebih topik yang Anda minati.</p>
                            </div>
                        </div>
                        <span class="badge badge-neutral"><span data-selected-count>0</span> dipilih</span>
                    </div>

                    <div class="mt-4 space-y-4">
                        <?php foreach ($subjectsByField as $field => $subjects): ?>
                            <div data-subject-group="<?= e($field) ?>" class="rounded-md border border-slate-200 p-3.5">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400"><?= e($field) ?></p>
                                <div class="mt-2.5 grid gap-2 sm:grid-cols-2">
                                    <?php foreach ($subjects as $subject): ?>
                                        <label class="flex cursor-pointer items-start gap-2.5 rounded border border-transparent px-2 py-1.5 transition hover:border-slate-200 hover:bg-slate-50">
                                            <input type="checkbox" name="subjects[]" value="<?= (int) $subject['id'] ?>"
                                                   class="form-check mt-0.5" data-subject-checkbox
                                                   <?= in_array((int) $subject['id'], $selectedIds, true) ? 'checked' : '' ?>>
                                            <span class="flex-1">
                                                <span class="block text-sm text-slate-700"><?= e($subject['name']) ?></span>
                                                <span class="block text-[11px] text-slate-400"><?= (int) $subject['ebook_count'] ?> e-book</span>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex items-start gap-2.5 rounded-md bg-slate-50 p-3 text-[11px] leading-5 text-slate-500">
                        <i data-lucide="server" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400"></i>
                        Seluruh perhitungan dilakukan di server menggunakan PHP. Hasil, parameter bobot, dan
                        matriks keputusan disimpan agar dapat diverifikasi kembali.
                    </div>

                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[11px] text-slate-400">
                            <?php if ($canRun): ?>
                                Siap dihitung dengan <?= count($criteria) ?> kriteria aktif.
                            <?php else: ?>
                                Perhitungan belum siap dijalankan.
                            <?php endif; ?>
                        </p>
                        <button type="submit" class="btn btn-primary <?= $canRun ? '' : 'cursor-not-allowed opacity-50' ?>" <?= $canRun ? '' : 'disabled' ?>>
                            <i data-lucide="play" class="h-4 w-4"></i>
                            Jalankan TOPSIS
                        </button>
                    </div>
                </div>
            </form>

            <?php if ($latestCalculation !== null): ?>
                <div class="mt-6 card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-serif text-lg font-medium text-navy-900">Hasil terakhir</h2>
                            <p class="mt-1 text-xs text-slate-500"><?= e(format_date_id($latestCalculation['created_at'], true)) ?> · <?= e($latestCalculation['interest_field'] ?: '—') ?></p>
                        </div>
                        <a href="<?= url('/rekomendasi/' . (int) $latestCalculation['id']) ?>" class="btn btn-secondary btn-sm">Lihat hasil</a>
                    </div>
                    <div class="mt-4 space-y-2">
                        <?php foreach ($topDetails as $detail): ?>
                            <div class="flex items-center gap-3 rounded-md border border-slate-100 p-2.5">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-navy-900 text-[10px] font-semibold text-white"><?= (int) $detail['rank_position'] ?></span>
                                <p class="min-w-0 flex-1 truncate text-xs font-medium text-slate-700"><?= e($detail['title']) ?></p>
                                <span class="tabular text-xs font-medium text-navy-900"><?= format_number($detail['preference'], 4) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <aside class="space-y-5 lg:col-span-5">
            <div class="card">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-serif text-lg font-medium text-navy-900">Kriteria & bobot aktif</h2>
                    <p class="mt-1 text-xs text-slate-500">Bobot ditetapkan administrator sesuai dasar penelitian.</p>
                </div>
                <div class="overflow-hidden">
                    <table class="table-base table-compact">
                        <thead>
                            <tr>
                                <th class="w-12">Kode</th>
                                <th>Kriteria</th>
                                <th class="w-20 text-right">Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($criteria as $criterion): ?>
                                <tr>
                                    <td class="font-medium text-navy-900"><?= e($criterion['code']) ?></td>
                                    <td>
                                        <span class="block text-xs text-slate-700"><?= e($criterion['name']) ?></span>
                                        <span class="mt-0.5 block text-[10px] text-slate-400"><?= e(scoring_method_label((string) $criterion['scoring_method'])) ?></span>
                                    </td>
                                    <td class="tabular text-right text-xs">
                                        <?= $criterion['weight'] !== null ? format_number($criterion['weight'], 2) : '—' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 px-4 py-3 text-[11px] text-slate-500">
                    <span>Total bobot</span>
                    <span class="font-medium text-navy-900"><?= format_number($totalWeight, 2) ?></span>
                </div>
            </div>

            <div class="card p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Cara nilai C1 dan C2 dihitung</h2>
                <div class="mt-3 space-y-3 text-xs leading-5 text-slate-500">
                    <p>
                        <span class="font-semibold text-slate-700">C1 — Kesesuaian minat.</span>
                        Skor = <?= format_number($readiness['score_min'], 0) ?> + (<?= format_number($readiness['score_max'] - $readiness['score_min'], 0) ?> × proporsi subbidang pilihan yang tercakup e-book).
                    </p>
                    <p>
                        <span class="font-semibold text-slate-700">C2 — Relevansi bidang.</span>
                        Skor = <?= format_number($readiness['score_min'], 0) ?> + (<?= format_number($readiness['score_max'] - $readiness['score_min'], 0) ?> × proporsi bidang kajian e-book yang sesuai bidang minat).
                    </p>
                    <p>
                        Kriteria lain dinilai administrator melalui form penilaian dan dapat disertai catatan dasar penilaian.
                    </p>
                </div>
                <div class="mt-4 border-t border-slate-100 pt-3">
                    <a href="<?= url('/tentang') ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-accent-700 hover:text-accent-600">
                        Baca metode lengkap
                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                    </a>
                </div>
            </div>
        </aside>
    </div>
</section>
