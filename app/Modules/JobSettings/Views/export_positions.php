<?php

$positions = $positions ?? [];
$grades    = $grades ?? [];
$levels    = $levels ?? [];

$levelMap = [];
$maxLevel = 0;

foreach ($levels as $lvl) {
    $gradeCode = (string) ($lvl->grade_code ?? '');
    $ln        = (int) ($lvl->level_number ?? 0);
    if ($gradeCode === '' || $ln <= 0) {
        continue;
    }

    if (! isset($levelMap[$gradeCode])) {
        $levelMap[$gradeCode] = [];
    }

    $levelMap[$gradeCode][$ln] = (float) ($lvl->salary ?? 0);

    if ($ln > $maxLevel) {
        $maxLevel = $ln;
    }
}

ksort($levelMap);

$positionsGrouped = [];
foreach ($positions as $p) {
    $gradeCode = trim((string) ($p->grade_code ?? ''));
    if ($gradeCode === '') {
        $gradeCode = 'N/A';
    }

    if (! isset($positionsGrouped[$gradeCode])) {
        $positionsGrouped[$gradeCode] = [];
    }

    $positionsGrouped[$gradeCode][] = $p;
}

uksort($positionsGrouped, function ($a, $b) {
    return strcmp((string) $a, (string) $b);
});

function exportMoney($n): string
{
    if ($n === null || $n === '') {
        return '';
    }

    if (! is_numeric($n)) {
        return (string) $n;
    }

    return number_format((float) $n, 2, '.', '');
}

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Positions Export</title>
    <style>
        html, body { width: 100%; }
        body { margin: 0; padding: 16px; }
        .table-wrap { width: 100%; overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; min-width: 100%; }
        th, td { border: 1px solid #000; padding: 4px 6px; font-size: 12px; }
        th { background: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .group-row td { background: #d9edf7; font-weight: bold; }
        .section-title { font-weight: bold; font-size: 14px; margin: 10px 0; }

        @page { size: landscape; margin: 10mm; }
        @media print {
            body { padding: 0; }
            .table-wrap { overflow: visible; }
            table { width: 100%; }
        }
    </style>
</head>
<body>

<div class="section-title">Positions</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:60px;" class="text-center">S.No.</th>
                <th>Position</th>
                <th style="width:90px;" class="text-center">Grade</th>
                <th style="width:140px;" class="text-right">Proposed Salary</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php if (empty($positions)): ?>
                <tr>
                    <td colspan="4" class="text-center">No positions found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($positionsGrouped as $gradeCode => $rows): ?>
                    <tr class="group-row">
                        <td class="text-center"></td>
                        <td colspan="3">Grade: <?= esc($gradeCode) ?></td>
                    </tr>
                    <?php foreach ($rows as $p): ?>
                        <?php $salary = $p->salary ?? null; ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><?= esc($p->title ?? '') ?></td>
                            <td class="text-center"><?= esc($p->grade_code ?? '') ?></td>
                            <td class="text-right"><?= exportMoney($salary) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<br>
<div class="section-title">Grade Level Salary Structure</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th style="width:90px;" class="text-center">Grade</th>
                <th style="width:120px;" class="text-right">Base</th>
                <?php for ($col = 2; $col <= $maxLevel; $col++): ?>
                    <th class="text-right"><?= $col - 1 ?></th>
                <?php endfor; ?>
                <th style="width:120px;" class="text-right">Ceiling</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($levelMap)): ?>
                <tr>
                    <td colspan="<?= max(3, $maxLevel + 2) ?>" class="text-center">No salary levels found</td>
                </tr>
            <?php else: ?>
                <?php foreach ($levelMap as $gradeCode => $row): ?>
                    <?php
                        $base = $row[1] ?? null;
                        $ceiling = null;
                        if (! empty($row)) {
                            $ceiling = max($row);
                        }
                    ?>
                    <tr>
                        <td class="text-center"><?= esc($gradeCode) ?></td>
                        <td class="text-right"><?= exportMoney($base) ?></td>
                        <?php for ($col = 2; $col <= $maxLevel; $col++): ?>
                            <?php $val = $row[$col] ?? ''; ?>
                            <td class="text-right"><?= exportMoney($val) ?></td>
                        <?php endfor; ?>
                        <td class="text-right"><?= exportMoney($ceiling) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
