<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Criterion;
use App\Models\Ebook;
use DateTimeImmutable;
use Dompdf\Dompdf;
use Dompdf\Options;

final class PdfReportService
{
    public const TITLES = [
        'buku' => 'Laporan Data Alternatif E-Book',
        'kriteria' => 'Laporan Data Kriteria',
        'bobot' => 'Laporan Bobot Kriteria',
        'perhitungan' => 'Laporan Perhitungan TOPSIS',
        'ranking' => 'Laporan Ranking E-Book',
    ];

    public function download(string $type): never
    {
        $autoload = base_path('vendor/autoload.php');
        if (!is_file($autoload)) {
            abort(503, 'Laporan PDF belum tersedia. Instal dependensi aplikasi dengan composer install.');
        }
        require_once $autoload;

        $title = self::TITLES[$type];
        [$sections, $note] = $this->report($type);
        $generatedAt = new DateTimeImmutable();
        $createdAt = format_date_id($generatedAt, true);
        $weekdays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $signatureDate = $weekdays[(int) $generatedAt->format('w')] . ' ' . format_date_id($generatedAt);
        $city = setting('report_city') ?: '[Kota]';
        $signerPosition = setting('report_signer_position') ?: '[Jabatan]';
        $signerName = setting('report_signer_name') ?: '[Nama penandatangan]';
        $logo = 'data:image/png;base64,' . base64_encode(file_get_contents(base_path('public/assets/images/logo-dpr.png')));
        ob_start();
        require base_path('resources/views/admin/reports/pdf.php');
        $html = ob_get_clean();

        $options = new Options([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isJavascriptEnabled' => false,
        ]);
        $pdf = new Dompdf($options);
        $pdf->setPaper('A4', 'landscape');
        $pdf->setCallbacks([[
            'event' => 'begin_frame',
            'f' => static function (\Dompdf\FrameDecorator\AbstractFrameDecorator $frame, \Dompdf\Canvas $canvas): void {
                $node = $frame->get_node();
                if (!$node instanceof \DOMElement || $node->getAttribute('id') !== 'report-signature') {
                    return;
                }

                // The table flows as a single row first, reserving its space before alignment at the bottom.
                [, $top, , $height] = $frame->get_border_box();
                $offset = $canvas->get_height() - 45 - $top - $height;
                if ($offset > 0) {
                    $frame->move(0, $offset);
                }
            },
        ]]);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();
        $pdf->getCanvas()->page_script(static function ($page, $pages, $canvas, $fonts) use ($createdAt): void {
            $font = $fonts->getFont('DejaVu Sans', 'normal');
            $footerY = $canvas->get_height() - 36;
            $canvas->line(34, $footerY, $canvas->get_width() - 34, $footerY, [0.77, 0.81, 0.86], 0.6);
            $canvas->text(34, $footerY + 8, 'Pustaka DPR | ' . $createdAt, $font, 8, [0.28, 0.34, 0.42]);
            $label = "Halaman {$page} dari {$pages}";
            $width = $fonts->getTextWidth($label, $font, 8);
            $canvas->text($canvas->get_width() - 34 - $width, $footerY + 8, $label, $font, 8, [0.28, 0.34, 0.42]);
        });

        header('Cache-Control: private, no-store');
        $pdf->stream('laporan-' . $type . '.pdf', ['Attachment' => true]);
        exit;
    }

    private function report(string $type): array
    {
        if ($type === 'buku') {
            $rows = array_map(static fn (array $book): array => [
                $book['id'], $book['title'], $book['author'], $book['publisher'],
                $book['publication_year'], $book['category'],
            ], Ebook::allForExport());
            return [[[
                'headers' => ['ID', 'Judul', 'Penulis', 'Penerbit', 'Tahun', 'Kategori'],
                'widths' => [7, 34, 19, 17, 7, 16],
                'rows' => $rows,
            ]], count($rows) . ' e-book dalam database.'];
        }

        if ($type === 'kriteria' || $type === 'bobot') {
            $weights = $type === 'bobot';
            $rows = [];
            foreach (Criterion::all() as $criterion) {
                $description = (string) $criterion['description'];
                // Keep descriptions within one page per row, including long descriptions from the admin form.
                $values = $weights
                    ? [$criterion['weight'] === null ? 'Belum diatur' : format_number($criterion['weight'], 4)]
                    : (mb_str_split($description, 600) ?: ['']);
                foreach ($values as $value) {
                    $rows[] = [
                        $criterion['code'], $criterion['name'], criterion_type_label($criterion['criterion_type']),
                        $criterion['is_active'] ? 'Aktif' : 'Nonaktif', $value,
                    ];
                }
            }
            return [[[
                'headers' => ['Kode', 'Kriteria', 'Jenis', 'Status', $weights ? 'Bobot' : 'Keterangan'],
                'widths' => $weights ? [9, 44, 18, 12, 17] : [8, 26, 14, 10, 42],
                'rows' => $rows,
            ]], $weights ? 'TOPSIS menggunakan bobot kriteria aktif.' : 'Daftar kriteria dalam database.'];
        }

        $result = (new RecommendationService())->current();
        $readiness = $result['readiness'];
        $details = $result['details'];
        if ($details === []) {
            $reason = $readiness['weights_configured'] ? 'Belum ada e-book terbit dengan nilai lengkap.'
                : 'Bobot seluruh kriteria aktif belum siap untuk perhitungan.';
            return [[], $reason];
        }

        $note = count($details) . ' e-book dihitung. ' . $readiness['missing_scores'] . ' e-book terbit belum memiliki nilai lengkap.';
        if ($readiness['demo_scores'] || $readiness['demo_weights']) {
            $note .= ' Database masih memuat penilaian atau bobot DEMO.';
        }

        if ($type === 'ranking') {
            return [[[
                'headers' => ['Ranking', 'ID', 'Judul', 'Penulis', 'Kategori', 'Nilai TOPSIS'],
                'widths' => [9, 7, 37, 20, 15, 12],
                'rows' => array_map(static fn (array $detail): array => [
                    $detail['rank_position'], $detail['ebook_id'], $detail['title'], $detail['author'],
                    $detail['category_name'], format_number($detail['preference'], 6),
                ], $details),
            ]], $note];
        }

        return [$this->calculationSections($result), $note];
    }

    private function calculationSections(array $result): array
    {
        $details = $result['details'];
        $sections = [[
            'title' => 'Bobot dan Normalisasi Bobot',
            'headers' => ['Kode', 'Kriteria', 'Jenis', 'Bobot', 'Bobot Normalisasi'],
            'widths' => [9, 43, 16, 14, 18],
            'rows' => array_map(static fn (array $criterion): array => [
                $criterion['code'], $criterion['name'], criterion_type_label($criterion['criterion_type']),
                format_number($criterion['weight'], 4), format_number($criterion['weight_normalized'], 6),
            ], $result['criteria']),
        ]];
        $groups = array_chunk(array_column($result['criteria'], 'code'), 8);

        foreach ([
            'raw' => 'Matriks Keputusan (X)',
            'normalized' => 'Matriks Normalisasi (R)',
            'weighted' => 'Matriks Normalisasi Terbobot (Y)',
        ] as $stage => $title) {
            foreach ($groups as $codes) {
                $sections[] = [
                    'title' => $title,
                    'headers' => ['ID', 'Judul', ...$codes],
                    'widths' => [6, 30, ...array_fill(0, count($codes), 64 / count($codes))],
                    'rows' => array_map(static fn (array $detail): array => [
                        $detail['ebook_id'], $detail['title'],
                        ...array_map(static fn (string $code): string => format_number($detail[$stage][$code], 6), $codes),
                    ], $details),
                ];
            }
        }

        foreach ($groups as $codes) {
            $sections[] = [
                'title' => 'Solusi Ideal Positif dan Negatif',
                'headers' => ['Solusi', ...$codes],
                'widths' => [20, ...array_fill(0, count($codes), 80 / count($codes))],
                'rows' => [
                    ['Positif (A+)', ...array_map(static fn (string $code): string => format_number($result['idealPositive'][$code], 6), $codes)],
                    ['Negatif (A-)', ...array_map(static fn (string $code): string => format_number($result['idealNegative'][$code], 6), $codes)],
                ],
            ];
        }

        $sections[] = [
            'title' => 'Jarak Solusi Ideal dan Nilai Preferensi',
            'headers' => ['Ranking', 'ID', 'Judul', 'D+', 'D-', 'Nilai TOPSIS (V)'],
            'widths' => [9, 7, 45, 12, 12, 15],
            'rows' => array_map(static fn (array $detail): array => [
                $detail['rank_position'], $detail['ebook_id'], $detail['title'],
                format_number($detail['d_plus'], 6), format_number($detail['d_minus'], 6),
                format_number($detail['preference'], 6),
            ], $details),
        ];

        return $sections;
    }
}
