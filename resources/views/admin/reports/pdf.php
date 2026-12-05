<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <style>
        @page { margin: 30pt 34pt 45pt; }
        body { font: 9pt "DejaVu Sans", sans-serif; color: #243247; }
        .letterhead { width: 100%; border-collapse: collapse; border-bottom: 3pt double #173352; margin-bottom: 16pt; }
        .letterhead td { padding: 0 0 10pt; vertical-align: middle; }
        .letterhead .logo { width: 78pt; }
        .letterhead img { width: 54pt; height: auto; }
        .institution { font-size: 15pt; font-weight: bold; text-transform: uppercase; color: #173352; }
        .application { margin-top: 3pt; font-size: 10pt; }
        h1 { margin: 0 0 5pt; text-align: center; color: #173352; font-size: 16pt; }
        h2 { margin: 14pt 0 6pt; color: #173352; font-size: 11pt; page-break-after: avoid; }
        p { margin: 0 0 8pt; }
        .report-data { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 12pt; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        .report-data th, .report-data td { padding: 5pt 6pt; border: 0.5pt solid #cad4e0; vertical-align: top; overflow-wrap: break-word; }
        .report-data th { text-align: left; color: #fff; background: #173352; }
        .report-data tbody tr:nth-child(even) { background: #f3f6fa; }
        .signature { width: 100%; margin-top: 18pt; table-layout: fixed; }
        .signature td { vertical-align: top; }
        .signature .signer { width: 34%; overflow-wrap: break-word; }
        .signature .space { height: 42pt; }
    </style>
</head>
<body>
<table class="letterhead" role="presentation">
    <tr>
        <td class="logo"><img src="<?= e($logo) ?>" alt="Lambang DPR RI"></td>
        <td>
            <div class="institution">Dewan Perwakilan Rakyat Republik Indonesia</div>
            <p class="application">Pustaka DPR · Sistem Pendukung Keputusan Rekomendasi E-Book</p>
        </td>
    </tr>
</table>
<h1><?= e($title) ?></h1>
<p>Dibuat <?= e($createdAt) ?></p>
<p><?= e($note) ?></p>
<?php foreach ($sections as $section): ?>
    <?php if (isset($section['title'])): ?>
        <h2><?= e($section['title']) ?></h2>
    <?php endif; ?>
    <table class="report-data">
        <thead>
            <tr>
                <?php foreach ($section['headers'] as $column => $header): ?>
                    <th style="width: <?= (float) $section['widths'][$column] ?>%"><?= e($header) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($section['rows'] as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): ?>
                        <td><?= e($cell === null || $cell === '' ? '—' : $cell) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endforeach; ?>
<table id="report-signature" class="signature" role="presentation">
    <tr>
        <td></td>
        <td class="signer">
            <p><?= e($city . ', ' . $signatureDate) ?></p>
            <div><?= e($signerPosition) ?></div>
            <div class="space"></div>
            <strong><?= e($signerName) ?></strong>
        </td>
    </tr>
</table>
</body>
</html>
