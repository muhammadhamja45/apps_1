<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Config\Database;
use App\Services\ImportService;

$config = config('db');
$databaseName = (string) $config['database'];

echo "== Pustaka DPR — Setup Database ==\n\n";

try {
    $mysql = Database::isMysql();
    $maintenance = Database::connect($mysql ? null : 'postgres');
    $statement = $maintenance->prepare($mysql
        ? 'SELECT 1 FROM information_schema.schemata WHERE schema_name = :name'
        : 'SELECT 1 FROM pg_database WHERE datname = :name');
    $statement->execute(['name' => $databaseName]);

    if ($statement->fetchColumn() === false) {
        if ($mysql) {
            $maintenance->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', $databaseName)
                . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_as_ci');
        } else {
            $maintenance->exec('CREATE DATABASE "' . str_replace('"', '""', $databaseName) . '"');
        }
        echo "✓ Database \"{$databaseName}\" dibuat.\n";
    } else {
        echo "• Database \"{$databaseName}\" sudah ada.\n";
    }

    $database = Database::connection();
    echo "✓ Koneksi database berhasil.\n";

    $schema = file_get_contents(__DIR__ . ($mysql ? '/mysql/schema.sql' : '/schema.sql'));
    if ($schema === false) {
        throw new RuntimeException('Berkas schema.sql tidak dapat dibaca.');
    }
    $database->exec($schema);
    echo "✓ Skema tabel diterapkan.\n";

    $seed = file_get_contents(__DIR__ . ($mysql ? '/mysql/seed.sql' : '/seeds/seed.sql'));
    if ($seed === false) {
        throw new RuntimeException('Berkas seed.sql tidak dapat dibaca.');
    }
    $database->exec($seed);
    echo "✓ Data awal (kriteria, bidang, kategori, admin) diterapkan.\n";
    require __DIR__ . '/migrate.php';

    $importService = new ImportService();
    $dataFile = BASE_PATH . '/data_book.sql';

    if (is_file($dataFile) && filesize($dataFile) > 0) {
        $stagingCount = $importService->applyDataFile($dataFile);
        echo "✓ Data staging dimuat: {$stagingCount} baris dari data_book.sql.\n";

        $result = $importService->syncShowcase();
        echo "✓ Sinkronisasi katalog: {$result['inserted']} baru, {$result['updated']} diperbarui, {$result['skipped']} dilewati.\n";
        echo "  Bidang kajian terhubung otomatis: {$result['subjects_assigned']} relasi.\n";

        if ($result['errors'] !== []) {
            echo "  Catatan:\n";
            foreach (array_slice($result['errors'], 0, 10) as $error) {
                echo '   - ' . $error . "\n";
            }
        }
    } else {
        echo "• data_book.sql kosong atau tidak ditemukan; staging dilewati.\n";
    }

    echo "\nSelesai. Akun administrator awal:\n";
    echo "  Email    : admin@pustakadpr.test\n";
    echo "  Password : Admin123!\n";
    echo "Ubah kata sandi setelah masuk pertama kali.\n\n";
    echo "Opsional — muat data penilaian DEMO untuk mencoba TOPSIS:\n";
    echo "  php database/seeds/demo_scores.php\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Setup gagal: " . $exception->getMessage() . "\n");
    fwrite(STDERR, $exception->getFile() . ':' . $exception->getLine() . "\n");
    exit(1);
}
