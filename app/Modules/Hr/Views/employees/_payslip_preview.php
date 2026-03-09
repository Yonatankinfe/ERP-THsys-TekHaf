<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
    $employeeName = trim(esc(($employee->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->last_name ?? '')));
    $companyName  = esc($company->company_name ?? '');
    $rangeText    = esc(date('M d, Y', strtotime($startDate))) . ' - ' . esc(date('M d, Y', strtotime($endDate)));
?>
<style>
@media print {
    body * {
        visibility: hidden;
    }

    #payslip-print-root, #payslip-print-root * {
        visibility: visible;
    }

    #payslip-print-root {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .no-print {
        display: none !important;
    }

    /* Make payslip more compact on paper */
    #payslip-print-root .container-fluid {
        padding: 0 8mm;
    }

    #payslip-print-root h1.h4 {
        font-size: 16px;
        margin-bottom: 4px;
    }

    #payslip-print-root h5,
    #payslip-print-root h6 {
        font-size: 13px;
        margin-bottom: 4px;
    }

    #payslip-print-root .card {
        box-shadow: none !important;
        border: 1px solid #000;
        margin-bottom: 6px;
        page-break-inside: avoid;
    }

    #payslip-print-root .card-header,
    #payslip-print-root .card-body {
        padding: 6px 8px !important;
    }

    #payslip-print-root .table td,
    #payslip-print-root .table th {
        padding: 2px 4px !important;
        font-size: 10px;
    }

    #payslip-print-root .fs-5 {
        font-size: 14px !important;
    }

    #payslip-print-root .text-muted.small,
    #payslip-print-root .small {
        font-size: 9px !important;
    }
}
</style>

<div id="payslip-print-root">
    <div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 mb-1"><?= lang('Hr.payslipTitle') ?></h1>
            <div class="text-muted small">
                <?= $employeeName ?>
                <?php if (! empty($employee->employee_code)): ?>
                    (<?= esc($employee->employee_code) ?>)
                <?php endif; ?>
            </div>
            <div class="text-muted small">
                <?= lang('Hr.payslipPeriodLabel') ?>: <?= $rangeText ?>
            </div>
        </div>
        <div class="d-flex gap-2 no-print">
            <button
                type="button"
                class="btn btn-outline-secondary btn-sm"
                onclick="window.location.href='<?= $adminLink . 'show/' . esc($employee->hash_id) ?>'"
            >
                <i data-lucide="arrow-left" class="me-1" style="width:14px;"></i>
                <?= lang('Hr.payslipBackButton') ?>
            </button>
            <button
                type="button"
                class="btn btn-primary btn-sm"
                onclick="window.open('<?= $adminLink . 'payslip-print/' . esc($employee->hash_id) . '?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) ?>', '_blank', 'noopener')"
            >
                <i data-lucide="printer" class="me-1" style="width:14px;"></i>
                <?= lang('Hr.payslipPrintButton') ?>
            </button>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-start">
            <div>
                <?php if ($companyName): ?>
                    <h5 class="mb-1"><?= $companyName ?></h5>
                <?php endif; ?>
                <div class="text-muted small">
                    <?= lang('Hr.payslipEmployeeLabel') ?>: <?= $employeeName ?>
                </div>
                <?php if (! empty($employee->tin_number)): ?>
                    <div class="text-muted small"><?= lang('Hr.payslipTinLabel') ?>: <?= esc($employee->tin_number) ?></div>
                <?php endif; ?>
            </div>
            <div class="text-end small text-muted">
                <?= lang('Hr.payslipGeneratedAt') ?>: <?= date('M d, Y H:i') ?>
            </div>
        </div>
    </div>

    <?php if (empty($sheets)): ?>
        <div class="alert alert-warning">
            <?= lang('Hr.payslipNoDataRange') ?>
        </div>
    <?php else: ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0 fw-semibold"><?= lang('Hr.payslipSummaryByPeriod') ?></h6>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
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
                                    <td class="text-center small"><?= $i++ ?></td>
                                    <td>
                                        <div class="fw-semibold">
                                            <?= esc($sheet->period_name ?? (date('M Y', strtotime($sheet->start_date)) . ' - ' . date('M Y', strtotime($sheet->end_date)))) ?>
                                        </div>
                                        <div class="text-muted small">
                                            <?= esc($sheet->start_date) ?> - <?= esc($sheet->end_date) ?>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format($sheet->basic_salary, 2) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format($sheet->gross_pay, 2) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format($sheet->total_deductions, 2) ?>
                                    </td>
                                    <td class="text-end fw-semibold text-success">
                                        <?= number_format($sheet->net_pay, 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

<?php $this->endSection() ?>
