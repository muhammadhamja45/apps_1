<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Services\ImportService;

$options = getopt('', ['skip-file', 'file::', 'only-missing']);
$onlyMissing = array_key_exists('only-missing', $options);
$service = new ImportService();

try {
    if (!array_key_exists('skip-file', $options)) {
        $file = $options['file'] ?? (BASE_PATH . '/data_book.sql');

        if (!is_file($file) || filesize($file) === 0) {
            fwrite(STDERR, "Berkas data tidak ditemukan atau kosong: {$file}\n");
            exit(1);
        }

        $count = $service->applyDataFile($file, $onlyMissing);
        $staging = $onlyMissing ? 'Sumber sementara' : 'Data staging';
        echo "{$staging}: {$count} baris dari " . basename($file) . ".\n";
    }

    $result = $service->syncShowcase(onlyMissing: $onlyMissing);

    echo "\nSinkronisasi selesai.\n";
    echo "  Total baris staging : {$result['total']}\n";
    echo "  E-book baru         : {$result['inserted']}\n";
    echo "  E-book diperbarui   : {$result['updated']}\n";
    echo "  Dilewati            : {$result['skipped']}\n";
    echo "  Bidang terhubung    : {$result['subjects_assigned']}\n";

    if ($result['errors'] !== []) {
        echo "\nCatatan:\n";
        foreach ($result['errors'] as $error) {
            echo '  - ' . $error . "\n";
        }
    }

    echo "\nLangkah berikutnya: lengkapi bobot kriteria dan penilaian e-book melalui panel administrator.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Import gagal: ' . $exception->getMessage() . "\n");
    exit(1);
}
