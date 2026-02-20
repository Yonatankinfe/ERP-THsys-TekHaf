<?php
    $employeeName = trim(esc(($employee->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->last_name ?? '')));
    $companyName  = esc($company->company_name ?? '');
    $rangeText    = esc(date('M d, Y', strtotime($startDate))) . ' - ' . esc(date('M d, Y', strtotime($endDate)));
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc(lang('Hr.payslipTitle')) ?></title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            color: #111;
            background: #fff;
        }
        .container { padding: 18mm 12mm; }
        .muted { color: #6c757d; }
        .small { font-size: 12px; }
        h1 { font-size: 18px; margin: 0 0 4px 0; }
        h5 { font-size: 14px; margin: 0 0 4px 0; }
        .card {
            border: 1px solid #000;
            border-radius: 6px;
            padding: 10px 12px;
            margin: 10px 0;
            page-break-inside: avoid;
        }
        .row { display: flex; justify-content: space-between; gap: 12px; }
        .text-end { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px 8px; vertical-align: top; }
        th { font-size: 12px; text-align: left; }
        td { font-size: 12px; }
        .text-center { text-align: center; }
        .text-success { color: #198754; }

        @media print {
            .container { padding: 0 8mm; }
            h1 { font-size: 16px; }
            h5 { font-size: 13px; }
            th, td { padding: 3px 4px; font-size: 10px; }
            .small { font-size: 9px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 10px;">
            <h1><?= lang('Hr.payslipTitle') ?></h1>
            <div class="muted small">
                <?= $employeeName ?>
                <?php if (! empty($employee->employee_code)): ?>
                    (<?= esc($employee->employee_code) ?>)
                <?php endif; ?>
            </div>
            <div class="muted small">
                <?= lang('Hr.payslipPeriodLabel') ?>: <?= $rangeText ?>
            </div>
        </div>

        <div class="card">
            <div class="row">
                <div>
                    <?php if ($companyName): ?>
                        <h5><?= $companyName ?></h5>
                    <?php endif; ?>
                    <div class="muted small">
                        <?= lang('Hr.payslipEmployeeLabel') ?>: <?= $employeeName ?>
                    </div>
                    <?php if (! empty($employee->tin_number)): ?>
                        <div class="muted small"><?= lang('Hr.payslipTinLabel') ?>: <?= esc($employee->tin_number) ?></div>
                    <?php endif; ?>
                </div>
                <div class="text-end muted small">
                    <?= lang('Hr.payslipGeneratedAt') ?>: <?= date('M d, Y H:i') ?>
                </div>
            </div>
        </div>

        <?php if (empty($sheets)): ?>
            <div class="card">
                <?= lang('Hr.payslipNoDataRange') ?>
            </div>
        <?php else: ?>
            <div class="card">
                <div style="font-weight: 600; margin-bottom: 8px;">
                    <?= lang('Hr.payslipSummaryByPeriod') ?>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th class="text-center"><?= lang('Hr.payslipTableNumber') ?></th>
                            <th><?= lang('Hr.payslipTablePeriod') ?></th>
                            <th class="text-end"><?= lang('Hr.payslipTableBasicSalary') ?></th>
                            <th class="text-end"><?= lang('Hr.payslipTableGrossPay') ?></th>
                            <th class="text-end"><?= lang('Hr.payslipTableTotalDeductions') ?></th>
                            <th class="text-end"><?= lang('Hr.payslipTableNetPay') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($sheets as $sheet): ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td>
                                    <div style="font-weight: 600;">
                                        <?= esc($sheet->period_name ?? (date('M Y', strtotime($sheet->start_date)) . ' - ' . date('M Y', strtotime($sheet->end_date)))) ?>
                                    </div>
                                    <div class="muted small">
                                        <?= esc($sheet->start_date) ?> - <?= esc($sheet->end_date) ?>
                                    </div>
                                </td>
                                <td class="text-end"><?= number_format($sheet->basic_salary, 2) ?></td>
                                <td class="text-end"><?= number_format($sheet->gross_pay, 2) ?></td>
                                <td class="text-end"><?= number_format($sheet->total_deductions, 2) ?></td>
                                <td class="text-end" style="font-weight: 600;"><span class="text-success"><?= number_format($sheet->net_pay, 2) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
