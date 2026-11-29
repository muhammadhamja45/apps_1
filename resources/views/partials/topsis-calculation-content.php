<?php
$isAdminView = $isAdminView ?? false;
$topDetail = $details[0] ?? null;
$totalWeight = array_sum(array_map('floatval', array_values($weightsRaw)));

$renderStepHeader = static function (int $number, string $title, string $description): void {
    ?>
    <div class="flex items-start gap-3 border-b border-slate-200 p-5">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy-900 font-serif text-xs font-semibold text-white"><?= $number ?></span>
        <div>
            <h2 class="font-serif text-lg font-medium text-navy-900"><?= e($title) ?></h2>
            <p class="mt-0.5 text-xs leading-5 text-slate-500"><?= e($description) ?></p>
        </div>
    </div>
    <?php
};
?>
<div class="space-y-6">
    <section class="card">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-serif text-xl font-medium text-navy-900">Parameter perhitungan</h2>
                <p class="mt-1 text-xs text-slate-500">Snapshot parameter yang tersimpan bersama hasil.</p>
            </div>
            <span class="badge badge-navy">Metode TOPSIS</span>
        </div>

        <dl class="grid gap-x-8 gap-y-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php if ($isAdminView): ?>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Mahasiswa</dt>
                    <dd class="mt-1 text-sm text-slate-700"><?= e($calculation['user_name'] ?? '—') ?></dd>
                    <dd class="text-[11px] text-slate-400"><?= e($calculation['user_email'] ?? '') ?></dd>
                </div>
            <?php endif; ?>
            <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Tanggal perhitungan</dt>
                <dd class="mt-1 text-sm text-slate-700"><?= e(format_date_id($calculation['created_at'], true)) ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Bidang minat</dt>
                <dd class="mt-1 text-sm text-slate-700"><?= e($calculation['interest_field'] ?: '—') ?></dd>
            </div>
            <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Subbidang dipilih</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5">
                    <?php if ($subjectNames === []): ?>
                        <span class="text-sm text-slate-500">—</span>
                    <?php else: ?>
                        <?php foreach ($subjectNames as $subjectName): ?>
                            <span class="badge badge-blue"><?= e((string) $subjectName) ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Alternatif & kriteria</dt>
                <dd class="mt-1 text-sm text-slate-700">
                    <?= (int) $calculation['candidate_count'] ?> alternatif · <?= count($criteria) ?> kriteria
                </dd>
                <?php if ((int) $calculation['excluded_count'] > 0): ?>
                    <dd class="text-[11px] text-amber-600"><?= (int) $calculation['excluded_count'] ?> e-book dikecualikan (nilai belum lengkap)</dd>
                <?php endif; ?>
            </div>
            <div>
                <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Total bobot</dt>
                <dd class="mt-1 text-sm text-slate-700"><?= format_number($totalWeight, 4) ?></dd>
            </div>
            <?php if ($topDetail !== null): ?>
                <div>
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.1em] text-slate-400">Rekomendasi utama</dt>
                    <dd class="mt-1 line-clamp-2 text-sm text-slate-700"><?= e($topDetail['title']) ?></dd>
                    <dd class="text-[11px] text-slate-400">V = <?= format_number($topDetail['preference'], 6) ?></dd>
                </div>
            <?php endif; ?>
        </dl>

        <div class="border-t border-slate-100 px-5 py-3">
            <div class="flex flex-wrap gap-x-5 gap-y-1 text-[11px] text-slate-400">
                <a href="#step-bobot" class="hover:text-navy-900">1. Bobot</a>
                <a href="#step-matriks" class="hover:text-navy-900">2. Matriks X</a>
                <a href="#step-normalisasi" class="hover:text-navy-900">3. Normalisasi</a>
                <a href="#step-terbobot" class="hover:text-navy-900">4. Matriks Y</a>
                <a href="#step-ideal" class="hover:text-navy-900">5. Solusi ideal</a>
                <a href="#step-jarak" class="hover:text-navy-900">6. Jarak</a>
                <a href="#step-preferensi" class="hover:text-navy-900">7. Preferensi & ranking</a>
            </div>
        </div>
    </section>

    <section id="step-bobot" class="card scroll-mt-24">
        <?php $renderStepHeader(1, 'Bobot dan normalisasi bobot', 'w_j = bobot_j ÷ total seluruh bobot. Total bobot normalisasi harus bernilai 1.'); ?>
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th class="w-16">Kode</th>
                        <th>Kriteria</th>
                        <th class="w-24">Jenis</th>
                        <th class="w-32 text-right">Bobot (w)</th>
                        <th class="w-40 text-right">Bobot normalisasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($criteria as $criterion): ?>
                        <tr>
                            <td class="font-medium text-navy-900"><?= e($criterion['code']) ?></td>
                            <td>
                                <span class="text-xs text-slate-700"><?= e($criterion['name']) ?></span>
                                <?php if (!empty($criterion['formula'])): ?>
                                    <span class="mt-0.5 block text-[10px] leading-4 text-slate-400"><?= e($criterion['formula']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= ($criterion['criterion_type'] ?? 'benefit') === 'cost' ? 'badge-amber' : 'badge-blue' ?>">
                                    <?= e(criterion_type_label((string) ($criterion['criterion_type'] ?? 'benefit'))) ?>
                                </span>
                            </td>
                            <td class="tabular text-right text-xs"><?= format_number($criterion['weight'] ?? 0, 4) ?></td>
                            <td class="tabular text-right text-xs font-medium text-navy-900">
                                <?= format_number($weightsNormalized[$criterion['code']] ?? ($criterion['weight_normalized'] ?? 0), 6) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50">
                        <td colspan="3" class="px-3 py-2.5 text-right text-xs font-medium text-slate-600">Total</td>
                        <td class="tabular px-3 py-2.5 text-right text-xs font-medium text-slate-700"><?= format_number($totalWeight, 4) ?></td>
                        <td class="tabular px-3 py-2.5 text-right text-xs font-medium text-navy-900">
                            <?= format_number(array_sum(array_map('floatval', array_values($weightsNormalized))), 6) ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section id="step-matriks" class="card scroll-mt-24">
        <?php $renderStepHeader(2, 'Matriks keputusan (X)', 'Nilai setiap alternatif e-book terhadap seluruh kriteria aktif. C1 dan C2 dihitung dari minat mahasiswa; kriteria lainnya berasal dari penilaian administrator.'); ?>
        <div class="matrix-scroll m-5 mt-0">
            <table class="table-base table-compact min-w-[860px]">
                <thead>
                    <tr>
                        <th class="w-14">Rank</th>
                        <th class="min-w-[220px]">Alternatif E-Book</th>
                        <?php foreach ($criteria as $criterion): ?>
                            <th class="w-20 text-right" title="<?= e($criterion['name']) ?>"><?= e($criterion['code']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td class="text-xs text-slate-400"><?= (int) $detail['rank_position'] ?></td>
                            <td>
                                <span class="line-clamp-1 block max-w-[280px] text-xs text-slate-700" title="<?= e($detail['title']) ?>">
                                    <?= e($detail['title']) ?>
                                </span>
                            </td>
                            <?php foreach ($criteria as $criterion): ?>
                                <td class="tabular text-right text-xs text-slate-600">
                                    <?= format_number($detail['raw'][$criterion['code']] ?? 0, 4) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="step-normalisasi" class="card scroll-mt-24">
        <?php $renderStepHeader(3, 'Normalisasi matriks keputusan (r)', 'r_ij = x_ij ÷ √Σ(x_ij²). Nilai dibagi dengan akar jumlah kuadrat setiap kolom kriteria.'); ?>
        <div class="matrix-scroll m-5 mt-0">
            <table class="table-base table-compact min-w-[860px]">
                <thead>
                    <tr>
                        <th class="w-14">Rank</th>
                        <th class="min-w-[220px]">Alternatif E-Book</th>
                        <?php foreach ($criteria as $criterion): ?>
                            <th class="w-24 text-right" title="<?= e($criterion['name']) ?>"><?= e($criterion['code']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td class="text-xs text-slate-400"><?= (int) $detail['rank_position'] ?></td>
                            <td>
                                <span class="line-clamp-1 block max-w-[280px] text-xs text-slate-700" title="<?= e($detail['title']) ?>">
                                    <?= e($detail['title']) ?>
                                </span>
                            </td>
                            <?php foreach ($criteria as $criterion): ?>
                                <td class="tabular text-right text-xs text-slate-600">
                                    <?= format_number($detail['normalized'][$criterion['code']] ?? 0, 6) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="step-terbobot" class="card scroll-mt-24">
        <?php $renderStepHeader(4, 'Matriks ternormalisasi terbobot (Y)', 'y_ij = w_j × r_ij. Bobot normalisasi dikalikan dengan nilai matriks yang telah dinormalisasi.'); ?>
        <div class="matrix-scroll m-5 mt-0">
            <table class="table-base table-compact min-w-[860px]">
                <thead>
                    <tr>
                        <th class="w-14">Rank</th>
                        <th class="min-w-[220px]">Alternatif E-Book</th>
                        <?php foreach ($criteria as $criterion): ?>
                            <th class="w-24 text-right" title="<?= e($criterion['name']) ?>"><?= e($criterion['code']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td class="text-xs text-slate-400"><?= (int) $detail['rank_position'] ?></td>
                            <td>
                                <span class="line-clamp-1 block max-w-[280px] text-xs text-slate-700" title="<?= e($detail['title']) ?>">
                                    <?= e($detail['title']) ?>
                                </span>
                            </td>
                            <?php foreach ($criteria as $criterion): ?>
                                <td class="tabular text-right text-xs text-slate-600">
                                    <?= format_number($detail['weighted'][$criterion['code']] ?? 0, 6) ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="step-ideal" class="card scroll-mt-24">
        <?php $renderStepHeader(5, 'Solusi ideal positif (A⁺) dan negatif (A⁻)', 'Kriteria benefit: A⁺ = nilai maksimum, A⁻ = nilai minimum. Kriteria cost berlaku sebaliknya.'); ?>
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th class="w-16">Kode</th>
                        <th>Kriteria</th>
                        <th class="w-24">Jenis</th>
                        <th class="w-32 text-right">A⁺</th>
                        <th class="w-32 text-right">A⁻</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($criteria as $criterion): ?>
                        <tr>
                            <td class="font-medium text-navy-900"><?= e($criterion['code']) ?></td>
                            <td class="text-xs text-slate-600"><?= e($criterion['name']) ?></td>
                            <td>
                                <span class="badge <?= ($criterion['criterion_type'] ?? 'benefit') === 'cost' ? 'badge-amber' : 'badge-blue' ?>">
                                    <?= e(criterion_type_label((string) ($criterion['criterion_type'] ?? 'benefit'))) ?>
                                </span>
                            </td>
                            <td class="tabular text-right text-xs text-slate-700"><?= format_number($idealPositive[$criterion['code']] ?? 0, 6) ?></td>
                            <td class="tabular text-right text-xs text-slate-700"><?= format_number($idealNegative[$criterion['code']] ?? 0, 6) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="step-jarak" class="card scroll-mt-24">
        <?php $renderStepHeader(6, 'Jarak terhadap solusi ideal', 'D_i⁺ = √Σ(y_ij − A_j⁺)² dan D_i⁻ = √Σ(y_ij − A_j⁻)². Nilai preferensi V_i = D_i⁻ ÷ (D_i⁺ + D_i⁻).'); ?>
        <div class="matrix-scroll m-5 mt-0">
            <table class="table-base table-compact min-w-[760px]">
                <thead>
                    <tr>
                        <th class="w-16">Rank</th>
                        <th>Alternatif E-Book</th>
                        <th class="w-28 text-right">D⁺</th>
                        <th class="w-28 text-right">D⁻</th>
                        <th class="w-32 text-right">Nilai V</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full <?= (int) $detail['rank_position'] <= 3 ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-600' ?> text-[10px] font-semibold">
                                    <?= (int) $detail['rank_position'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="line-clamp-1 block max-w-[360px] text-xs text-slate-700" title="<?= e($detail['title']) ?>">
                                    <?= e($detail['title']) ?>
                                </span>
                            </td>
                            <td class="tabular text-right text-xs text-slate-600"><?= format_number($detail['d_plus'], 6) ?></td>
                            <td class="tabular text-right text-xs text-slate-600"><?= format_number($detail['d_minus'], 6) ?></td>
                            <td class="tabular text-right text-xs font-medium text-navy-900"><?= format_number($detail['preference'], 6) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="step-preferensi" class="card scroll-mt-24">
        <?php $renderStepHeader(7, 'Nilai preferensi dan ranking akhir', 'Alternatif diurutkan berdasarkan nilai preferensi tertinggi. Nilai V yang sama diurutkan berdasarkan judul untuk menjaga determinisme.'); ?>
        <div class="matrix-scroll m-5 mt-0">
            <table class="table-base table-compact min-w-[720px]">
                <thead>
                    <tr>
                        <th class="w-20">Peringkat</th>
                        <th>Alternatif E-Book</th>
                        <th class="w-44">Kategori</th>
                        <th class="w-32 text-right">Nilai V</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr>
                            <td>
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full <?= (int) $detail['rank_position'] <= 3 ? 'bg-navy-900 text-white' : 'bg-slate-100 text-slate-600' ?> text-[10px] font-semibold">
                                    <?= (int) $detail['rank_position'] ?>
                                </span>
                            </td>
                            <td class="text-xs text-slate-700"><?= e($detail['title']) ?></td>
                            <td class="text-xs text-slate-500"><?= !empty($detail['category_name']) ? e($detail['category_name']) : '—' ?></td>
                            <td class="tabular text-right text-xs font-medium text-navy-900"><?= format_number($detail['preference'], 6) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
        <h2 class="font-serif text-base font-medium text-navy-900">Catatan verifikasi</h2>
        <ul class="mt-2 space-y-1.5 text-[11px] leading-5 text-slate-500">
            <li>Nilai ditampilkan hingga enam angka desimal; penyimpanan menggunakan presisi numerik PostgreSQL.</li>
            <li>Pembagian dengan nol ditangani: jika penyebut nol, nilai normalisasi atau preferensi ditetapkan 0.</li>
            <li>Data kriteria yang tidak lengkap tidak diikutsertakan; jumlah e-book yang dikecualikan dicatat pada parameter.</li>
            <li>Seluruh perhitungan dilakukan di PHP Native dan dapat dibandingkan dengan perhitungan manual.</li>
        </ul>
    </div>
</div>
