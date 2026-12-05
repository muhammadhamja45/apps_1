<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Services\TopsisService;

/**
 * Pengujian perhitungan TOPSIS terhadap dataset kecil yang dapat dihitung manual.
 * Jalankan: php database/topsis_test.php
 */

$criteria = [
    ['id' => 1, 'code' => 'C1', 'name' => 'Kesesuaian minat', 'criterion_type' => 'benefit', 'weight' => 5],
    ['id' => 2, 'code' => 'C2', 'name' => 'Relevansi bidang', 'criterion_type' => 'benefit', 'weight' => 4],
    ['id' => 3, 'code' => 'C3', 'name' => 'Kedalaman materi', 'criterion_type' => 'benefit', 'weight' => 3],
    ['id' => 4, 'code' => 'C4', 'name' => 'Kemutakhiran', 'criterion_type' => 'cost', 'weight' => 4],
    ['id' => 5, 'code' => 'C5', 'name' => 'Relevansi akademik', 'criterion_type' => 'benefit', 'weight' => 3],
    ['id' => 6, 'code' => 'C6', 'name' => 'Kelengkapan materi', 'criterion_type' => 'benefit', 'weight' => 3],
    ['id' => 7, 'code' => 'C7', 'name' => 'Kemudahan dipahami', 'criterion_type' => 'benefit', 'weight' => 2],
    ['id' => 8, 'code' => 'C8', 'name' => 'Aksesibilitas', 'criterion_type' => 'benefit', 'weight' => 2],
];

$alternatives = [
    ['ebook_id' => 1, 'title' => 'Alpha', 'scores' => [1 => 5, 2 => 4, 3 => 4, 4 => 5, 5 => 4, 6 => 5, 7 => 4, 8 => 5]],
    ['ebook_id' => 2, 'title' => 'Beta', 'scores' => [1 => 4, 2 => 3, 3 => 3, 4 => 3, 5 => 3, 6 => 3, 7 => 4, 8 => 4]],
    ['ebook_id' => 3, 'title' => 'Gamma', 'scores' => [1 => 3, 2 => 5, 3 => 5, 4 => 2, 5 => 5, 6 => 4, 7 => 3, 8 => 3]],
    ['ebook_id' => 4, 'title' => 'Delta', 'scores' => [1 => 2, 2 => 2, 3 => 3, 4 => 4, 5 => 2, 6 => 2, 7 => 5, 8 => 2]],
];

$expected = [
    ['title' => 'Gamma', 'rank' => 1, 'd_plus' => 0.06150527, 'd_minus' => 0.11310051, 'preference' => 0.64774781],
    ['title' => 'Alpha', 'rank' => 2, 'd_plus' => 0.07032025, 'd_minus' => 0.11146107, 'preference' => 0.61316019],
    ['title' => 'Beta', 'rank' => 3, 'd_plus' => 0.07714034, 'd_minus' => 0.07714937, 'preference' => 0.50002926],
    ['title' => 'Delta', 'rank' => 4, 'd_plus' => 0.13486436, 'd_minus' => 0.02822984, 'preference' => 0.17308918],
];

$expectedWeights = [
    'C1' => 0.19230769, 'C2' => 0.15384615, 'C3' => 0.11538462, 'C4' => 0.15384615,
    'C5' => 0.11538462, 'C6' => 0.11538462, 'C7' => 0.07692308, 'C8' => 0.07692308,
];

$expectedIdealPositive = [
    'C1' => 0.13084881, 'C2' => 0.10467905, 'C3' => 0.07510899, 'C4' => 0.04187162,
    'C5' => 0.07850929, 'C6' => 0.07850929, 'C7' => 0.04734288, 'C8' => 0.05233952,
];

$expectedIdealNegative = [
    'C1' => 0.05233952, 'C2' => 0.04187162, 'C3' => 0.04506539, 'C4' => 0.10467905,
    'C5' => 0.03140371, 'C6' => 0.03140371, 'C7' => 0.02840573, 'C8' => 0.02093581,
];

$failures = [];

$assertNear = static function (string $label, float $actual, float $expectedValue, float $tolerance = 0.0000005) use (&$failures): void {
    if (abs($actual - $expectedValue) > $tolerance) {
        $failures[] = sprintf('%s: diharapkan %.8f, diperoleh %.8f', $label, $expectedValue, $actual);
    }
};

try {
    $result = (new TopsisService())->calculate($criteria, $alternatives);
} catch (Throwable $exception) {
    fwrite(STDERR, 'Perhitungan gagal: ' . $exception->getMessage() . "\n");
    exit(1);
}

if (count($result['alternatives']) !== 4) {
    $failures[] = 'Jumlah alternatif hasil tidak sesuai.';
}

$weightMap = [];
foreach ($result['criteria'] as $criterion) {
    $weightMap[$criterion['code']] = (float) $criterion['weight_normalized'];
}
foreach ($expectedWeights as $code => $value) {
    $assertNear('Bobot normalisasi ' . $code, $weightMap[$code] ?? 0, $value);
}

$criterionCodeById = [];
foreach ($criteria as $criterion) {
    $criterionCodeById[(int) $criterion['id']] = $criterion['code'];
}
foreach ($result['ideal_positive'] as $criterionId => $value) {
    $assertNear('A+ ' . $criterionCodeById[$criterionId], (float) $value, $expectedIdealPositive[$criterionCodeById[$criterionId]]);
}
foreach ($result['ideal_negative'] as $criterionId => $value) {
    $assertNear('A- ' . $criterionCodeById[$criterionId], (float) $value, $expectedIdealNegative[$criterionCodeById[$criterionId]]);
}

foreach ($expected as $index => $row) {
    $actual = $result['alternatives'][$index] ?? null;
    if ($actual === null) {
        $failures[] = 'Alternatif peringkat ' . ($index + 1) . ' tidak ditemukan.';
        continue;
    }

    if ($actual['title'] !== $row['title']) {
        $failures[] = 'Peringkat ' . ($index + 1) . ': diharapkan ' . $row['title'] . ', diperoleh ' . $actual['title'];
        continue;
    }

    $assertNear($row['title'] . ' D+', (float) $actual['d_plus'], $row['d_plus']);
    $assertNear($row['title'] . ' D-', (float) $actual['d_minus'], $row['d_minus']);
    $assertNear($row['title'] . ' V', (float) $actual['preference'], $row['preference']);
    $assertNear($row['title'] . ' rank', (float) $actual['rank'], (float) $row['rank'], 0.0001);
}

// Penanganan pembagian dengan nol: seluruh nilai nol.
$zeroCriteria = [
    ['id' => 1, 'code' => 'C1', 'name' => 'Zero 1', 'criterion_type' => 'benefit', 'weight' => 1],
    ['id' => 2, 'code' => 'C2', 'name' => 'Zero 2', 'criterion_type' => 'benefit', 'weight' => 1],
];
$zeroAlternatives = [
    ['ebook_id' => 3, 'title' => 'Nol A', 'scores' => [1 => 0, 2 => 0]],
    ['ebook_id' => 2, 'title' => 'Nol B', 'scores' => [1 => 0, 2 => 0]],
    ['ebook_id' => 1, 'title' => 'Nol A', 'scores' => [1 => 0, 2 => 0]],
];

try {
    $zeroResult = (new TopsisService())->calculate($zeroCriteria, $zeroAlternatives);
    if (array_column($zeroResult['alternatives'], 'ebook_id') !== [1, 3, 2]) {
        $failures[] = 'Preferensi yang sama harus diurutkan berdasarkan judul, kemudian ID e-book.';
    }
    if (array_column($zeroResult['alternatives'], 'rank') !== [1, 1, 1]) {
        $failures[] = 'Preferensi yang sama harus memperoleh peringkat yang sama.';
    }
    foreach ($zeroResult['alternatives'] as $alternative) {
        if (abs((float) $alternative['preference']) > 0.0000001) {
            $failures[] = 'Kasus nol: nilai preferensi seharusnya 0.';
        }
    }
} catch (Throwable $exception) {
    $failures[] = 'Kasus nol gagal dihitung: ' . $exception->getMessage();
}

$invalidCriteria = $zeroCriteria;
$invalidCriteria[0]['criterion_type'] = 'unknown';
try {
    (new TopsisService())->calculate($invalidCriteria, $zeroAlternatives);
    $failures[] = 'Jenis kriteria selain benefit atau cost harus ditolak.';
} catch (InvalidArgumentException $exception) {
    if (!str_contains($exception->getMessage(), 'Jenis kriteria')) {
        $failures[] = 'Validasi jenis kriteria menghasilkan pesan yang tidak sesuai.';
    }
}

echo "== Pengujian TOPSIS ==\n\n";
echo "Dataset  : 4 alternatif × 8 kriteria (C4 = cost)\n";
echo "Hasil    :\n";
foreach ($result['alternatives'] as $alternative) {
    printf(
        "  #%d %-6s V=%.8f  D+=%.8f  D-=%.8f\n",
        (int) $alternative['rank'],
        $alternative['title'],
        (float) $alternative['preference'],
        (float) $alternative['d_plus'],
        (float) $alternative['d_minus']
    );
}
echo "\n";

if ($failures === []) {
    echo "✓ Seluruh pengujian lulus. Hasil PHP sesuai dengan perhitungan pembanding.\n";
    exit(0);
}

echo "✗ Pengujian gagal:\n";
foreach ($failures as $failure) {
    echo '  - ' . $failure . "\n";
}
exit(1);
