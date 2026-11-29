<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/bootstrap.php';

use App\Config\Database;
use App\Models\Criterion;
use App\Models\Ebook;
use App\Models\EbookScore;
use App\Models\Setting;
use App\Models\User;

$clear = in_array('--clear', $argv, true);
$force = in_array('--force', $argv, true);

if ($clear) {
    if (!setting_is_demo('demo_scores') && !$force) {
        fwrite(STDERR, "Tidak ada data DEMO aktif. Gunakan --force untuk memeriksa catatan nilai DEMO.\n");
        exit(1);
    }

    EbookScore::clearDemo();
    Setting::set('demo_scores', '0');
    Setting::set('demo_weights', '0');
    echo "Nilai bertanda DEMO dihapus. Penanda DEMO dinonaktifkan.\n";
    exit(0);
}

echo "== Pustaka DPR — Seeder Data DEMO ==\n\n";
echo "PERINGATAN: nilai yang dihasilkan adalah data DEMO untuk pengujian alur TOPSIS,\n";
echo "bukan penilaian akademik. Jangan gunakan untuk hasil penelitian final.\n\n";

$manualCriteria = array_filter(
    Criterion::active(),
    static fn (array $criterion): bool => !in_array($criterion['code'], ['C1', 'C2'], true)
);
if ($manualCriteria === []) {
    fwrite(STDERR, "Tidak ada kriteria manual aktif.\n");
    exit(1);
}

$hasScores = EbookScore::countRows() > 0;
if ($hasScores && !setting_is_demo('demo_scores') && !$force) {
    fwrite(STDERR, "Database sudah memiliki nilai kriteria non-DEMO. Gunakan --force untuk menimpanya.\n");
    exit(1);
}

$admin = User::findByEmail('admin@pustakadpr.test');
$adminId = $admin !== null ? (int) $admin['id'] : null;

$weightsConfigured = Criterion::weightsConfigured();

if (!$weightsConfigured || $force) {
    $weights = [];
    foreach (Criterion::active() as $criterion) {
        $weights[(int) $criterion['id']] = 1.0;
    }
    Criterion::updateWeights($weights, $adminId);
    Setting::set('demo_weights', '1');
    echo "• Bobot kriteria diisi bobot awal yang sama (1.0 per kriteria, ditandai DEMO).\n";
} else {
    Setting::set('demo_weights', '0');
    echo "• Bobot kriteria sudah dikonfigurasi; bobot tidak diubah.\n";
}

$ebooks = Ebook::forRecommendation();
if ($ebooks === []) {
    fwrite(STDERR, "Belum ada e-book berstatus terbit.\n");
    exit(1);
}

$range = Criterion::scoreRange();
$min = (float) $range['min'];
$max = (float) $range['max'];
$levels = (int) round($max - $min);

if ($levels <= 0) {
    fwrite(STDERR, "Skala penilaian tidak valid.\n");
    exit(1);
}

$database = Database::connection();
$database->beginTransaction();
$saved = 0;

try {
    foreach ($ebooks as $ebook) {
        $ebookId = (int) $ebook['id'];

        foreach ($manualCriteria as $criterion) {
            $criterionId = (int) $criterion['id'];
            $score = $min + (crc32($ebookId . '-' . $criterionId) % ($levels + 1));

            EbookScore::upsert(
                $ebookId,
                $criterionId,
                $score,
                EbookScore::DEMO_NOTE,
                $adminId
            );
            $saved++;
        }
    }

    $database->commit();
} catch (Throwable $exception) {
    $database->rollBack();
    fwrite(STDERR, 'Seeder gagal: ' . $exception->getMessage() . "\n");
    exit(1);
}

Setting::set('demo_scores', '1');

echo "• Nilai DEMO disimpan: {$saved} nilai untuk " . count($ebooks) . " e-book.\n";
echo "• Penanda demo_scores diaktifkan; banner DEMO akan tampil di aplikasi.\n\n";
echo "Untuk menghapus data DEMO:\n";
echo "  php database/seeds/demo_scores.php --clear\n";
