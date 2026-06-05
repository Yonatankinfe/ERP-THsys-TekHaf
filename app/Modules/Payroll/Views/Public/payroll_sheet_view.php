<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<title>Payroll Sheet</title>
<meta name="description" content="TAX+ is designed for handling all tax issues with one-click. With TAX+, you can easily build and print tax related activities from any device that has access to the web.You can handle your Payroll Sheets, Income Tax, Pension Tax, Overtime, VAT Declarations and VAT payments, Withholding Tax, Employee details, Organization details and even can view tax law locally on the web."/>
<link href="assets/images/favicon-v2.png" rel="shortcut icon" type="image/png">

<meta charset="utf-8">
<meta property="og:description" content="Automating an Economy that Works"/>

<!-- http://realfavicongenerator.net -->
<link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
<link rel="icon" type="image/png" href="favicon.ico" sizes="32x32">
<link rel="icon" type="image/png" href="favicon.ico" sizes="16x16">
<link rel="manifest" href="assets/js/manifest.json">
<link rel="mask-icon" href="assets/images/safari-pinned-tab.svg" color="#3bc65c">
<link rel="shortcut icon" href="favicon.ico">
<meta name="apple-mobile-web-app-title" content="TaxPLUS Ethiopia | Automating an Economy that Works">
<meta name="application-name" content="TaxPLUS Ethiopia | Automating an Economy that Works">
<meta name="theme-color" content="#ffffff">

<meta http-equiv="cache-control" content="max-age=2592000"/>
<meta http-equiv="cache-control" content="public"/>
<meta http-equiv="cache-control" content="no-store"/> 
<!--   <meta http-equiv="cache-control" content="must-revalidate"/>-->

<meta http-equiv="expires" content="Tue, 01 Jan 2020 1:00:00 GMT"/>
<!-- <meta http-equiv="pragma" content="no-cache"/> -->

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="">    <meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="msapplication-config" content="none"/>

<link rel="stylesheet" href="<?= base_url('assets/admin/bootstrap/erca/bootstrap.min.css') ?>">
<script src="<?= base_url('assets/admin/js/erca/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/bootstrap/erca/bootstrap.min.js') ?>"></script>

<link rel="stylesheet" type="text/css" href="<?= base_url('assets/admin/css/erca/test.css') ?>" />
<link rel="stylesheet" id="print_css-css" href="<?= base_url('assets/admin/css/erca/employment_tax_print.css') ?>" type="text/css" media="print">

<script type="text/javascript">
$(document).ready(function(){

$("#printButton").button();
});
</script>   

</head>

<style type="text/css" media="print">
.hide{display:none}
#printButton,
#payrollsheet,
#selectGroup,
#ercaforms {
display: none !important;
visibility: hidden !important;
}
</style>

<script type="text/javascript">

function printpage() {

document.getElementById('printButton').style.visibility="hidden";
document.getElementById('payrollsheet').style.visibility="hidden";
document.getElementById('ercaforms').style.visibility="hidden";
window.print();
document.getElementById('printButton').style.visibility="visible"; 
document.getElementById('payrollsheet').style.visibility="visible"; 
document.getElementById('ercaforms').style.visibility="visible"; 
}

</script>

<style type="text/css">
body {
font-size:13.5px;
padding: 0 20px;
background-color: #FFFFFF;
padding-left: 0 20px;
padding-right: 0 20px;
}

.adminlist tr td strong {
font-family: "Bookman Old Style";
font-size: 18px;
}
.bookman {
font-family: "Bookman Old Style";
font-size: 10px;
}
.tableheader {
font-size: 12px;
font-family: "Bookman Old Style";
}
</style>
<body>
    <div class="container-fluid py-3 px-3">
        <div class="mb-3">
            <div class="fw-bold" style="font-size: 1.1rem;">
                Payroll Sheet
            </div>
            <div class="text-muted" style="font-size: 1.9rem;">
                <?php
                $periodLabel = '';
                if (isset($period) && is_object($period)) {
                    if (method_exists($period, 'getFormattedPeriodName')) {
                        $periodLabel = (string) $period->getFormattedPeriodName();
                    } elseif (! empty($period->period_name)) {
                        $periodLabel = (string) $period->period_name;
                    } elseif (! empty($period->start_date) && ! empty($period->end_date)) {
                        $periodLabel = (string) ($period->start_date . ' - ' . $period->end_date);
                    }
                }
                echo esc($periodLabel);
                ?>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-start align-items-end gap-2 mb-3">
            <div>
                <?php
                $branchQuery = ((int) ($selectedBranchId ?? 0) > 0) ? ('?branch_id=' . (int) $selectedBranchId) : '';
                $employeeCount = is_array($sheets ?? null) ? count($sheets) : count((array) ($sheets ?? []));
                ?>

                <button type="button" class="btn btn-danger btn-sm" name="print" id="printButton" onClick="window.print()"><i class="fa fa-print"></i> PRINT</button>
                &nbsp;&nbsp;

                <button id="payrollsheet" type="button" onClick="javascript:location.href='<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id) . $branchQuery : '#' ?>';" class="btn btn-primary btn-sm"><i class="fa fa-pay"></i> PAYROLL SHEET <span class="badge" style="background:#fff; color:#337ab7; margin-left:6px;"><?= (int) $employeeCount ?></span></button>
                &nbsp;&nbsp;

                <div class="btn-group" id='selectGroup'>
                    <button type="button" class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false">
                        SELECT GROUP <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="<?= current_url() ?>">All</a></li>
                        <li class="divider"></li>
                        <?php foreach ((array) ($branches ?? []) as $branch): ?>
                            <?php
                            $id = 0;
                            $label = '';
                            if (is_object($branch)) {
                                $id = (int) ($branch->id ?? 0);
                                $label = (string) ($branch->branch_name ?? '');
                            } elseif (is_array($branch)) {
                                $id = (int) ($branch['id'] ?? 0);
                                $label = (string) ($branch['branch_name'] ?? '');
                            }

                            $label = trim($label);
                            if ($id < 1 || $label === '') {
                                continue;
                            }

                            $isActive = ((int) ($selectedBranchId ?? 0) === (int) $id);
                            ?>
                            <li><a href="<?= current_url() ?>?branch_id=<?= (int) $id ?>"<?= $isActive ? ' style="font-weight: 700;"' : '' ?>><?= esc($label) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                &nbsp;&nbsp;

                <div class="btn-group" id='ercaforms'>
                    <button type="button" class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false">
                        ERCA FORMS <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/income-tax-summary') . $branchQuery : '#' ?>">Income Tax Summary</a></li>
                        <li class="divider"></li>
                        <li><a href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/income-tax-details') . $branchQuery : '#' ?>">Income Tax Details</a></li>
                        <li class="divider"></li>
                        <li><a href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/pension-tax-summary') . $branchQuery : '#' ?>">Pension Tax Summary</a></li>
                        <li class="divider"></li>
                        <li><a href="<?= isset($period) ? site_url('payroll-sheet/' . $period->hash_id . '/erca/pension-tax-details') . $branchQuery : '#' ?>">Pension Tax Details</a></li>
                    </ul>
                </div>
            </div>

            <!-- <div class="payroll-sheet-header">
                <h1>Payroll Sheet</h1>
                <div class="period-label"><?= esc($period->getFormattedPeriodName()) ?></div>
            </div> -->
        </div>

        <div class="table-responsive" style="margin-top: 10px;">
            <table class="table table-bordered payroll-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 40px;">SN</th>
                        <th style="min-width: 180px;">Name of Employee</th>
                        <th class="text-end" style="min-width: 110px;">Basic Salary</th>
                        <th class="text-end" style="min-width: 110px;">Overtime</th>
                        <th class="text-end" style="min-width: 120px;">Benefits/Allowances</th>
                        <th class="text-end" style="min-width: 110px;">Gross Salary</th>
                        <th class="text-end" style="min-width: 100px;">Income Tax</th>
                        <th class="text-end" style="min-width: 120px;">Employee Pension Cont.<br>[7%]</th>
                        <th class="text-end" style="min-width: 120px;">Company Pension Cont.<br>[11%]</th>
                        <th class="text-end" style="min-width: 120px;">Total Pension Cont.<br>[18%]</th>
                        <th class="text-end" style="min-width: 120px;">Total Deductions</th>
                        <th class="text-end" style="min-width: 110px;">NET PAY</th>
                        <th style="min-width: 90px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $totalBasic = 0;
                    $totalOvertime = 0;
                    $totalBenefits = 0;
                    $totalGross = 0;
                    $totalTax = 0;
                    $totalPensionEmployee = 0;
                    $totalPensionEmployer = 0;
                    $totalPensionAll = 0;
                    $totalDeductions = 0;
                    $totalNet = 0;
                    ?>

                    <?php if (! empty($sheets ?? [])): ?>
                        <?php foreach ($sheets as $index => $sheet): ?>
                            <?php
                            $branchId = (int) ($sheet->branch_id ?? 0);
                            $branchName = trim((string) (($branchNameById[$branchId] ?? '') ?: ($sheet->branch_name ?? '')));
                            if ($branchName === '') {
                                $branchName = 'Unassigned';
                            }

                            $pensionEmployee = (float) ($sheet->pension_employee_amount ?? 0);
                            $pensionEmployer = (float) ($sheet->pension_employer_amount ?? 0);
                            $pensionTotal = $pensionEmployer + $pensionEmployee;

                            $basic = (float) ($sheet->basic_salary ?? 0);
                            $overtime = (float) ($sheet->overtime_pay ?? 0);
                            $sheetId = (int) ($sheet->id ?? 0);
                            $benefitTotal = (float) (($benefitTotalsBySheetId[$sheetId] ?? 0) ?: 0);
                            $gross = (float) ($sheet->gross_pay ?? 0);
                            $tax = (float) ($sheet->income_tax ?? 0);
                            $deductions = (float) ($sheet->total_deductions ?? 0);
                            $net = (float) ($sheet->net_pay ?? 0);

                            $totalBasic += $basic;
                            $totalOvertime += $overtime;
                            $totalBenefits += $benefitTotal;
                            $totalGross += $gross;
                            $totalTax += $tax;
                            $totalPensionEmployee += $pensionEmployee;
                            $totalPensionEmployer += $pensionEmployer;
                            $totalPensionAll += $pensionTotal;
                            $totalDeductions += $deductions;
                            $totalNet += $net;
                            ?>
                            <tr>
                                <td><?= (int) $index + 1 ?></td>
                                <td>
                                    <div><?= esc(trim((string) strtoupper(($sheet->first_name ?? '') . ' ' . ($sheet->last_name ?? '') . ' ' . ($sheet->grand_father_name ?? '')))) ?></div>
                                </td>
                                <td class="text-end" data-col="basic"><?= number_format($basic, 2) ?></td>
                                <td class="text-end" data-col="overtime"><?= number_format($overtime, 2) ?></td>
                                <td class="text-end" data-col="benefits"><?= number_format($benefitTotal, 2) ?></td>
                                <td class="text-end" data-col="gross"><?= number_format($gross, 2) ?></td>
                                <td class="text-end" data-col="tax"><?= number_format($tax, 2) ?></td>
                                <td class="text-end" data-col="pensionEmployee"><?= number_format($pensionEmployee, 2) ?></td>
                                <td class="text-end" data-col="pensionEmployer"><?= number_format($pensionEmployer, 2) ?></td>
                                <td class="text-end" data-col="pensionTotal"><?= number_format($pensionTotal, 2) ?></td>
                                <td class="text-end" data-col="deductions"><?= number_format($deductions, 2) ?></td>
                                <td class="text-end" data-col="net"><?= number_format($net, 2) ?></td>
                                <td><?= esc((string) ($sheet->status ?? '')) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="fw-bold" id="totalsRow">
                            <td colspan="2" class="text-end">TOTAL</td>
                            <td class="text-end" data-total="basic"><?= number_format($totalBasic, 2) ?></td>
                            <td class="text-end" data-total="overtime"><?= number_format($totalOvertime, 2) ?></td>
                            <td class="text-end" data-total="benefits"><?= number_format($totalBenefits, 2) ?></td>
                            <td class="text-end" data-total="gross"><?= number_format($totalGross, 2) ?></td>
                            <td class="text-end" data-total="tax"><?= number_format($totalTax, 2) ?></td>
                            <td class="text-end" data-total="pensionEmployee"><?= number_format($totalPensionEmployee, 2) ?></td>
                            <td class="text-end" data-total="pensionEmployer"><?= number_format($totalPensionEmployer, 2) ?></td>
                            <td class="text-end" data-total="pensionTotal"><?= number_format($totalPensionAll, 2) ?></td>
                            <td class="text-end" data-total="deductions"><?= number_format($totalDeductions, 2) ?></td>
                            <td class="text-end" data-total="net"><?= number_format($totalNet, 2) ?></td>
                            <td></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="13" class="text-center text-muted py-4">No payroll sheet data found for this period.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
