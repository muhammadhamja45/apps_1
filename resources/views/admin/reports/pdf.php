<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <style>
        @page { margin: 30pt 34pt 45pt; }
        body { font: 9pt "DejaVu Sans", sans-serif; color: #243247; }
        header { border-bottom: 2pt solid #173352; padding-bottom: 9pt; margin-bottom: 13pt; }
        h1 { margin: 0 0 5pt; color: #173352; font-size: 18pt; }
        h2 { margin: 14pt 0 6pt; color: #173352; font-size: 12pt; page-break-after: avoid; }
        p { margin: 0 0 8pt; }
        .meta { color: #47566b; margin: 0; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 12pt; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { padding: 5pt 6pt; border: 0.5pt solid #cad4e0; vertical-align: top; overflow-wrap: break-word; }
        th { text-align: left; color: #fff; background: #173352; }
        tbody tr:nth-child(even) { background: #f3f6fa; }
    </style>
</head>
<body>
<header>
    <h1><?= e($title) ?></h1>
    <p class="meta">Pustaka DPR · Dibuat <?= e($createdAt) ?></p>
</header>
<p><?= e($note) ?></p>
<?php foreach ($sections as $section): ?>
    <?php if (isset($section['title'])): ?>
        <h2><?= e($section['title']) ?></h2>
    <?php endif; ?>
    <table>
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
</body>
</html>
