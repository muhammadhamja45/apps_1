<?php
$activeCriteria = array_values(array_filter($criteria, static fn (array $c): bool => (bool) $c['is_active']));
$oldWeights = old('weights', []);
if (!is_array($oldWeights)) {
    $oldWeights = [];
}
$totalConfigured = 0.0;
foreach ($activeCriteria as $criterion) {
    $value = array_key_exists((string) $criterion['id'], $oldWeights)
        ? $oldWeights[$criterion['id']]
        : $criterion['weight'];
    if ($value !== null && $value !== '') {
        $totalConfigured += (float) $value;
    }
}
?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400">TOPSIS</p>
        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-navy-900">Kriteria & Bobot</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola delapan kriteria penelitian, bobot, jenis, dan skala penilaian.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= url('/admin/penilaian') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="clipboard-list" class="h-3.5 w-3.5"></i>
            Penilaian e-book
        </a>
        <a href="<?= url('/admin/perhitungan') ?>" class="btn btn-secondary btn-sm">
            <i data-lucide="chart-no-axes-combined" class="h-3.5 w-3.5"></i>
            Riwayat
        </a>
    </div>
</div>

<?php if ($demoScores || $demoWeights): ?>
    <div class="mt-5 flex flex-col gap-3 rounded-md border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <i data-lucide="triangle-alert" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700"></i>
            <div class="text-sm leading-6 text-amber-900">
                <p class="font-semibold">Data DEMO</p>
                <p class="text-amber-800">
                    <?= $demoWeights ? 'Bobot kriteria masih berupa bobot awal. ' : '' ?>
                    <?= $demoScores ? 'Nilai kriteria masih berisi data demo.' : '' ?>
                </p>
            </div>
        </div>
        <?php if ($demoScores): ?>
            <form method="post" action="<?= url('/admin/kriteria/hapus-demo') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-secondary btn-sm text-red-700"
                        data-confirm="Hapus seluruh nilai kriteria DEMO? Tindakan ini tidak dapat dibatalkan. E-book tanpa nilai tidak akan masuk perhitungan hingga dinilai kembali.">
                    <i data-lucide="eraser" class="h-3.5 w-3.5"></i>
                    Hapus nilai DEMO
                </button>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="mt-5 grid gap-5 lg:grid-cols-12">
    <div class="space-y-5 lg:col-span-8">
        <form method="post" action="<?= url('/admin/kriteria/bobot') ?>" class="card" novalidate>
            <?= csrf_field() ?>
            <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-lg font-medium text-navy-900">Bobot kriteria aktif</h2>
                    <p class="mt-1 text-xs leading-5 text-slate-500">
                        Bobot dapat berupa angka desimal. Total bobot harus lebih dari nol; sistem akan menormalkan
                        bobot sehingga totalnya 1.
                    </p>
                </div>
                <span class="badge <?= $weightsConfigured ? 'badge-emerald' : 'badge-amber' ?>">
                    <?= $weightsConfigured ? 'Terkonfigurasi' : 'Belum lengkap' ?>
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="w-16">Kode</th>
                            <th>Kriteria</th>
                            <th class="w-36">Metode</th>
                            <th class="w-24">Jenis</th>
                            <th class="w-32">Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($criteria as $criterion): ?>
                            <tr>
                                <td class="font-medium text-navy-900"><?= e($criterion['code']) ?></td>
                                <td>
                                    <p class="text-xs font-medium text-slate-700"><?= e($criterion['name']) ?></p>
                                    <p class="mt-0.5 line-clamp-2 max-w-lg text-[10px] leading-4 text-slate-400"><?= e($criterion['description'] ?: '—') ?></p>
                                </td>
                                <td>
                                    <span class="badge <?= $criterion['scoring_method'] === 'admin' ? 'badge-neutral' : 'badge-blue' ?>">
                                        <?= e(scoring_method_label((string) $criterion['scoring_method'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $criterion['criterion_type'] === 'cost' ? 'badge-amber' : 'badge-blue' ?>">
                                        <?= e(criterion_type_label((string) $criterion['criterion_type'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($criterion['is_active']): ?>
                                        <?php
                                        $weightValue = array_key_exists((string) $criterion['id'], $oldWeights)
                                            ? $oldWeights[$criterion['id']]
                                            : $criterion['weight'];
                                        $displayWeight = ($weightValue === null || $weightValue === '')
                                            ? ''
                                            : rtrim(rtrim(number_format((float) $weightValue, 4, '.', ''), '0'), '.');
                                        ?>
                                        <input type="number" name="weights[<?= (int) $criterion['id'] ?>]"
                                               value="<?= e($displayWeight) ?>" min="0" step="0.0001"
                                               class="input h-9 w-28 text-center text-xs" placeholder="0">
                                    <?php else: ?>
                                        <span class="text-[11px] text-slate-400">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50">
                            <td colspan="4" class="text-right text-xs font-medium text-slate-600">Total bobot</td>
                            <td class="tabular text-xs font-medium text-navy-900"><?= format_number($totalConfigured, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-[11px] text-slate-400">
                    <?= $weightsConfigured ? 'Bobot telah diatur. Perubahan akan dicatat pada riwayat.' : 'Lengkapi bobot seluruh kriteria aktif agar TOPSIS dapat dijalankan.' ?>
                </p>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i data-lucide="save" class="h-3.5 w-3.5"></i>
                    Simpan bobot
                </button>
            </div>
        </form>

        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Detail kriteria</h2>
                <p class="mt-1 text-xs text-slate-500">Ubah nama, deskripsi, jenis benefit/cost, dan status aktif.</p>
            </div>

            <div class="divide-y divide-slate-100">
                <?php foreach ($criteria as $criterion): ?>
                    <details class="group">
                        <summary class="summary-clean flex cursor-pointer items-center gap-3 px-5 py-3.5 hover:bg-slate-50">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded bg-slate-100 text-[10px] font-semibold text-slate-600">
                                <?= e($criterion['code']) ?>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-medium text-slate-700"><?= e($criterion['name']) ?></span>
                                <span class="mt-0.5 block text-[10px] text-slate-400">
                                    <?= e(criterion_type_label((string) $criterion['criterion_type'])) ?>
                                    · <?= e(scoring_method_label((string) $criterion['scoring_method'])) ?>
                                    · <?= $criterion['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </span>
                            <?php if (!$criterion['is_active']): ?>
                                <span class="badge badge-neutral">Nonaktif</span>
                            <?php endif; ?>
                            <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition group-open:rotate-180"></i>
                        </summary>

                        <form method="post" action="<?= url('/admin/kriteria/' . (int) $criterion['id'] . '/update') ?>"
                              class="space-y-4 bg-slate-50 px-5 py-4" novalidate>
                            <?= csrf_field() ?>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="criterion_name_<?= (int) $criterion['id'] ?>" class="label">Nama kriteria</label>
                                    <input type="text" id="criterion_name_<?= (int) $criterion['id'] ?>" name="name"
                                           value="<?= e($criterion['name']) ?>" required maxlength="160" class="input bg-white">
                                </div>
                                <div>
                                    <label for="criterion_type_<?= (int) $criterion['id'] ?>" class="label">Jenis kriteria</label>
                                    <select id="criterion_type_<?= (int) $criterion['id'] ?>" name="criterion_type" class="select bg-white">
                                        <option value="benefit" <?= $criterion['criterion_type'] === 'benefit' ? 'selected' : '' ?>>Benefit</option>
                                        <option value="cost" <?= $criterion['criterion_type'] === 'cost' ? 'selected' : '' ?>>Cost</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="criterion_description_<?= (int) $criterion['id'] ?>" class="label">Deskripsi</label>
                                    <textarea id="criterion_description_<?= (int) $criterion['id'] ?>" name="description"
                                              rows="3" maxlength="2000" class="textarea bg-white"><?= e($criterion['description']) ?></textarea>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <label class="flex cursor-pointer items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="is_active" value="1" class="form-check" <?= $criterion['is_active'] ? 'checked' : '' ?>>
                                    Kriteria aktif
                                </label>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i data-lucide="save" class="h-3.5 w-3.5"></i>
                                    Simpan kriteria
                                </button>
                            </div>
                        </form>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="space-y-5 lg:col-span-4">
        <div class="card p-5">
            <h2 class="font-serif text-lg font-medium text-navy-900">Skala penilaian</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">
                Rentang nilai manual untuk seluruh kriteria aktif, termasuk C1 dan C2.
            </p>

            <form method="post" action="<?= url('/admin/kriteria/pengaturan') ?>" class="mt-4 space-y-4" novalidate>
                <?= csrf_field() ?>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="score_min" class="label">Minimum</label>
                        <input type="number" id="score_min" name="score_min" value="<?= e($scoreMin) ?>" min="0" max="100" step="0.01" class="input" required>
                    </div>
                    <div>
                        <label for="score_max" class="label">Maksimum</label>
                        <input type="number" id="score_max" name="score_max" value="<?= e($scoreMax) ?>" min="0" max="100" step="0.01" class="input" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-secondary btn-sm w-full">
                    <i data-lucide="save" class="h-3.5 w-3.5"></i>
                    Simpan skala
                </button>
            </form>

            <div class="mt-4 border-t border-slate-100 pt-3">
                <p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Status data</p>
                <dl class="mt-2 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-500">Bobot</dt>
                        <dd class="font-medium <?= $weightsConfigured ? 'text-emerald-700' : 'text-amber-700' ?>"><?= $weightsConfigured ? 'Lengkap' : 'Belum lengkap' ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-500">E-book ternilai</dt>
                        <dd class="font-medium text-slate-700"><?= (int) $readiness['scored_count'] ?>/<?= (int) $readiness['published_count'] ?></dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-slate-500">Kriteria manual</dt>
                        <dd class="font-medium text-slate-700"><?= (int) $readiness['manual_criteria_count'] ?></dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg font-medium text-navy-900">Rata-rata nilai</h2>
                <span class="text-[10px] text-slate-400">per kriteria</span>
            </div>
            <table class="table-base table-compact mt-3">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kriteria</th>
                        <th class="w-20 text-right">Rerata</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($averages as $average): ?>
                        <tr>
                            <td class="font-medium text-navy-900"><?= e($average['code']) ?></td>
                            <td class="text-[11px] text-slate-500"><?= e($average['name']) ?></td>
                            <td class="tabular text-right text-xs text-slate-700">
                                <?= $average['average'] !== null ? format_number($average['average'], 2) : '—' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <div class="border-b border-slate-200 p-5">
                <h2 class="font-serif text-lg font-medium text-navy-900">Riwayat bobot</h2>
                <p class="mt-1 text-xs text-slate-500">Perubahan bobot terakhir.</p>
            </div>
            <?php if ($weightHistory === []): ?>
                <p class="p-5 text-xs text-slate-500">Belum ada riwayat perubahan bobot.</p>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($weightHistory as $history): ?>
                        <li class="px-5 py-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-medium text-slate-700"><?= e($history['code']) ?> · <?= format_number($history['weight'], 4) ?></span>
                                <span class="text-[10px] text-slate-400"><?= e(format_date_id($history['created_at'], true)) ?></span>
                            </div>
                            <p class="mt-0.5 text-[10px] text-slate-400">
                                <?= e($history['changed_by_name'] ?? 'Sistem') ?> · <?= e($history['note'] ?: 'Tanpa catatan') ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
