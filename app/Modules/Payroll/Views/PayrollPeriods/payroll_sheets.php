<?php $this->extend('master') ?>

<?php
    $canPayrollView = auth()->user()->can('payroll.view');
    $canPayrollCreate = auth()->user()->can('payroll.create');
    $canPayrollEdit = auth()->user()->can('payroll.edit');
    $canPayrollDelete = auth()->user()->can('payroll.delete');

    $canPayrollGenerate = auth()->user()->can('payroll.generate');
    $canPayrollRegenerate = auth()->user()->can('payroll.regenerate');
    $canPayrollExport = auth()->user()->can('payroll.export');
    $canPayrollVerify = auth()->user()->can('payroll.verify');
    $canPayrollApprove = auth()->user()->can('payroll.approve');
    $canPayrollMarkPaid = auth()->user()->can('payroll.mark_paid');
    $canPayrollBulkActions = auth()->user()->can('payroll.bulk_actions');
?>

<?php $this->section('styles') ?>

<style>
    /* Base tab styling: small but readable */
    .payroll-tabs .nav-link.tab-xs {
        font-size: 0.8rem;
        padding: 0.8rem 0.8rem;
        line-height: 1.1;
    }

    .payroll-tabs .tab-xs i {
        width: 14px;
        height: 14px;
    }

    /* Dynamic benefit/deduction tabs: slightly smaller and handle long labels nicely */
    .payroll-tabs .nav-link.tab-xs.tab-dynamic {
        font-size: 0.8rem;
        max-width: 170px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tab-content h5 {
        font-size: 0.95rem;
    }

    .tab-content table thead th {
        font-size: 0.9rem;
    }
</style>

<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
       <div>
            <h1 class="h3 mb-1"><?= lang('Payroll.payrollReportsAndSheets') ?></h1>
                    <p class="text-muted mb-0 small"><?= $period->getFormattedPeriodName() ?> - <?= $period->getDateRange() ?></p>
        </div>
        
        <div class="d-flex gap-2">
            <?php 
                $allApproved = !empty($sheets);
                if ($allApproved) {
                    foreach ($sheets as $s) {
                        if ($s->status !== 'Approved' && $s->status !== 'Paid') {
                            $allApproved = false;
                            break;
                        }
                    }
                }
            ?>
            <?php /* if (($canPayrollCreate || $canPayrollGenerate) && !$allApproved): ?>
            <div class="dropdown">
                <button type="button"
                        class="btn btn-outline-primary rounded-pill dropdown-toggle"
                        data-bs-toggle="dropdown">
                    <i data-lucide="plus-circle" class="me-1" style="width: 16px; height: 16px;"></i>Generate
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <button type="button"
                                class="dropdown-item"
                                hx-get="<?= $adminLink ?>generate-for-branch-modal/<?= $period->hash_id ?>"
                                hx-target="#generateBranchModalContainer"
                                hx-swap="innerHTML">
                            <i data-lucide="plus-circle" class="me-2" style="width: 14px; height: 14px;"></i><?= lang('Payroll.generateForBranch') ?>
                        </button>
                    </li>
                </ul>
            </div>
            <?php endif; */ ?>

            <?php if (!$allApproved && $period->status !== 'Locked' && $period->status !== 'Paid'): ?>
            <button type="button"
                    class="btn btn-outline-primary rounded-pill btn-sm"
                    hx-get="<?= $adminLink ?>generate-missing-payroll-modal/<?= $period->hash_id ?>"
                    hx-target="#modals-container"
                    hx-swap="innerHTML">
                <i data-lucide="refresh-cw" class="me-1" style="width: 14px; height: 14px;"></i>Regenerate
            </button>
            <?php endif; ?>
       

            <?php if ($canPayrollView || $canPayrollExport): ?>
            <div class="dropdown">
                <button type="button"
                        class="btn btn-outline-secondary rounded-pill dropdown-toggle btn-sm"
                        data-bs-toggle="dropdown">
                    <i data-lucide="file-text" class="me-1" style="width: 14px; height: 14px;"></i>Reports
                </button>
                <ul class="dropdown-menu">
                              <?php if ($canPayrollExport): ?>
                    <li>
                        <button type="button"
                                class="dropdown-item"
                                hx-get="<?= $adminLink ?>export-modal/<?= $period->hash_id ?>"
                                hx-target="#modals-container"
                                hx-swap="innerHTML">
                            <i data-lucide="download" class="me-2" style="width: 14px; height: 14px;"></i><?= lang('Payroll.exportToExcel') ?>
                        </button>
                    </li>
                    <?php endif; ?>
                    <?php if ($canPayrollView): ?>
                    <li>
                        <a class="dropdown-item" href="<?= site_url('payroll-sheet/' . $period->hash_id) ?>" target="_blank" rel="noopener noreferrer">
                            <i data-lucide="file-text" class="me-2" style="width: 14px; height: 14px;"></i>Payroll sheet
                        </a>
                    </li>
                    <?php endif; ?>
          
                </ul>
            </div>
            <?php endif; ?>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary rounded-pill btn-sm">
                <i data-lucide="arrow-left" class="me-1" style="width: 14px; height: 14px;"></i><?= lang('PayrollPeriods.back') ?>
            </a>
        </div>
    </div>
</x-page-head>
    <!-- Statistics Cards --> 
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-2" style="width: 44px; height: 44px;">
                        <i data-lucide="users" class="text-primary" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div class="fw-semibold fs-5"><?= number_format($stats['total_employees']) ?></div>
                    <div class="text-muted small"><?= lang('Payroll.totalEmployees') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-2" style="width: 44px; height: 44px;">
                        <i data-lucide="dollar-sign" class="text-primary" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div class="fw-semibold fs-5"><?= number_format($stats['total_gross_pay'], 2) ?></div>
                    <div class="text-muted small"><?= lang('Payroll.totalGrossPay') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-2" style="width: 44px; height: 44px;">
                        <i data-lucide="minus-circle" class="text-primary" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div class="fw-semibold fs-5"><?= number_format($stats['total_deductions'], 2) ?></div>
                    <div class="text-muted small"><?= lang('Payroll.totalDeductions') ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-2" style="width: 44px; height: 44px;">
                        <i data-lucide="check-circle" class="text-primary" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div class="fw-semibold fs-5"><?= number_format($stats['total_net_pay'], 2) ?></div>
                    <div class="text-muted small"><?= lang('Payroll.totalNetPay') ?></div>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($skippedCount) && $skippedCount > 0): ?>
        <div id="skippedEmployeesAlert" class="alert alert-danger border-danger border-opacity-25 rounded-3 d-flex align-items-center justify-content-between mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i data-lucide="alert-triangle" class="text-danger" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h6 class="alert-heading mb-1 fw-bold text-danger">Action required: Skipped Employees</h6>
                    <p class="mb-0 text-danger text-opacity-75 small">
                        <strong><?= number_format($skippedCount) ?></strong> issues found during payroll generation that need to be resolved.
                    </p>
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm rounded-pill px-4 fw-medium shadow-sm" onclick="loadSkippedModal('<?= $period->hash_id ?>')">
                See details
            </button>
        </div>
    <?php endif; ?>

    <!-- Tabbed Reports -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <ul class="nav nav-tabs card-header-tabs payroll-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link small active tab-xs" data-bs-toggle="tab" data-bs-target="#payroll-sheet" type="button">
                        <i data-lucide="file-text" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.payrollSheet')) ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#bank-summary" type="button">
                        <i data-lucide="building-2" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.bankSummary')) ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#branch-summary" type="button">
                        <i data-lucide="git-branch" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.branchSummary')) ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#income-tax" type="button">
                        <i data-lucide="receipt" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.incomeTax')) ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#pension" type="button">
                        <i data-lucide="piggy-bank" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.pension')) ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#provident-fund" type="button">
                        <i data-lucide="wallet" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.providentFund')) ?>
                    </button>
                </li>
                <?php foreach ($benefitGroups ?? [] as $benefitGroup): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs tab-dynamic" data-bs-toggle="tab" data-bs-target="#benefit-group-<?= esc($benefitGroup['slug'] ?? '') ?>" type="button">
                        <i data-lucide="plus-circle" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(esc($benefitGroup['label'] ?? '')) ?>
                    </button>
                </li>
                <?php endforeach; ?>
                <?php foreach ($deductionTypes ?? [] as $deductionType): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs tab-dynamic" data-bs-toggle="tab" data-bs-target="#deduction-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType)) ?>" type="button">
                        <i data-lucide="minus-circle" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(esc($deductionType)) ?>
                    </button>
                </li>
                <?php endforeach; ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link small tab-xs" data-bs-toggle="tab" data-bs-target="#reconciliation" type="button">
                        <i data-lucide="check-square" class="me-1" style="width: 14px; height: 14px;"></i><?= strtoupper(lang('Payroll.reconciliation')) ?>
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                <!-- Payroll Sheet Tab -->
                <div class="tab-pane fade show active" id="payroll-sheet" role="tabpanel">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="mb-0"><?= lang('Payroll.payrollSheetTitle') ?> (<?= count($sheets) ?>)</h5>
                                <div style="min-width: 260px;">
                                    <input
                                        type="search"
                                        id="payrollSheetSearch"
                                        class="form-control form-control-sm"
                                        placeholder="Search employee name or code"
                                        autocomplete="off">
                                </div>
                            </div>

                            <?php if (($period->status === 'Draft' || $period->status === 'Processing' || $period->status === 'Completed') && $canPayrollBulkActions): ?>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary btn-sm" onclick="selectAll()">
                                        <i data-lucide="check-square" class="me-1" style="width: 14px; height: 14px;"></i>
                                        <?= lang('Payroll.selectAll') ?>
                                    </button>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <?= lang('Payroll.bulkActions') ?>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li id="bulk-action-verified"><a class="dropdown-item" href="#" onclick="openBulkModal('Verified')">
                                                <i data-lucide="check" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsVerified') ?>
                                            </a></li>
                                            <?php if ($canPayrollApprove || $canPayrollMarkPaid || $canPayrollVerify): ?>
                                                <li id="bulk-divider-verified"><hr class="dropdown-divider"></li>
                                            <?php endif; ?>

                                            <?php if ($canPayrollApprove): ?>
                                                <li id="bulk-action-approved"><a class="dropdown-item" href="#" onclick="openBulkModal('Approved')">
                                                    <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsApproved') ?>
                                                </a></li>

                                                <?php if (auth()->user()->inGroup('superadmin')): ?>
                                                    <li id="bulk-divider-approved-to-verify"><hr class="dropdown-divider"></li>

                                                    <li id="bulk-action-back-to-verify"><a class="dropdown-item" href="#" onclick="openBulkModal('BackToVerify')">
                                                        <i data-lucide="corner-left-up" class="me-2" style="width: 16px; height: 16px;"></i>Back to Verify
                                                    </a></li>
                                                <?php endif; ?>

                                                <?php if ($canPayrollMarkPaid): ?>
                                                    <li id="bulk-divider-approved"><hr class="dropdown-divider"></li>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if ($canPayrollMarkPaid): ?>
                                                <li id="bulk-action-paid"><a class="dropdown-item" href="#" onclick="openBulkModal('Paid')">
                                                    <i data-lucide="dollar-sign" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsPaid') ?>
                                                </a></li>
                                            <?php endif; ?>

                                            <?php if ($canPayrollVerify): ?>
                                                <li id="bulk-divider-paid-to-draft"><hr class="dropdown-divider"></li>

                                                <li id="bulk-action-return-to-draft"><a class="dropdown-item" href="#" onclick="openBulkModal('Draft')">
                                                    <i data-lucide="corner-left-down" class="me-2" style="width: 16px; height: 16px;"></i>Return to Draft
                                                </a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php elseif ($period->status === 'Locked'): ?>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($sheets)): ?>
                            <?php
                                $taxableBenefitTotalsByEmployee = [];
                                $nonTaxableBenefitTotalsByEmployee = [];
                                foreach (($benefits ?? []) as $benefitRow) {
                                    $employeeId = $benefitRow->employee_id ?? null;
                                    if ($employeeId === null) {
                                        continue;
                                    }

                                    $amount = (float) ($benefitRow->amount ?? 0);
                                    $isTaxable = (bool) ($benefitRow->is_taxable ?? false);

                                    if ($isTaxable) {
                                        if (! isset($taxableBenefitTotalsByEmployee[$employeeId])) {
                                            $taxableBenefitTotalsByEmployee[$employeeId] = 0.0;
                                        }
                                        $taxableBenefitTotalsByEmployee[$employeeId] += $amount;
                                    } else {
                                        if (! isset($nonTaxableBenefitTotalsByEmployee[$employeeId])) {
                                            $nonTaxableBenefitTotalsByEmployee[$employeeId] = 0.0;
                                        }
                                        $nonTaxableBenefitTotalsByEmployee[$employeeId] += $amount;
                                    }
                                }

                                usort($sheets, static function ($a, $b) {
                                    $aFather = trim((string) ($a->last_name ?? ''));
                                    if ($aFather === '') {
                                        $aFather = trim((string) ($a->grand_father_name ?? ''));
                                    }
                                    $aName = trim((string) (($a->first_name ?? '') . ' ' . $aFather));

                                    $bFather = trim((string) ($b->last_name ?? ''));
                                    if ($bFather === '') {
                                        $bFather = trim((string) ($b->grand_father_name ?? ''));
                                    }
                                    $bName = trim((string) (($b->first_name ?? '') . ' ' . $bFather));

                                    return strcasecmp($aName, $bName);
                                });
                            ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <?php if (($period->status === 'Draft' || $period->status === 'Processing' || $period->status === 'Completed') && $canPayrollBulkActions): ?>
                                                <th width="50">
                                                    <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                                </th>
                                            <?php elseif ($period->status === 'Locked'): ?>
                                                <!-- No checkbox when Locked -->
                                            <?php endif; ?>
                                            <th><?= lang('Payroll.employeeName') ?></th>
                                            <th class="text-center"><?= lang('Payroll.basicSalary') ?></th>
                                            <th class="text-center"><?= lang('Payroll.overtime') ?></th>
                                            <th class="text-center"><?= lang('Payroll.benefitsAllowances') ?> <br>(Taxable)</th>
                                            <th class="text-center"><?= lang('Payroll.benefitsAllowances') ?> <br>(Non-taxable)</th>
                                            <th class="text-center"><?= lang('Payroll.grossPay') ?></th>
                                            <th class="text-center"><?= lang('Payroll.totalDeductions') ?></th>
                                            <th class="text-center"><?= lang('Payroll.netPay') ?></th>
                                            <th class="text-center"><?= lang('Payroll.status') ?></th>
                                            <th class="text-center"><?= lang('Payroll.actions') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sheets as $sheet): ?>
                                            <tr>
                                                <?php if (($period->status === 'Draft' || $period->status === 'Processing' || $period->status === 'Completed') && $canPayrollBulkActions): ?>
                                                    <td>
                                                        <input type="checkbox" class="sheet-checkbox" value="<?= $sheet->id ?>" data-status="<?= esc($sheet->status) ?>">
                                                    </td>
                                                <?php elseif ($period->status === 'Locked'): ?>
                                                    <!-- No checkbox when Locked -->
                                                <?php endif; ?>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="<?= ($sheet->status === 'Onhold') ? 'bg-warning bg-opacity-10' : 'bg-primary bg-opacity-10' ?> rounded-circle d-flex align-items-center justify-content-center me-3 position-relative" style="width: 40px; height: 40px;">
                                                            <i data-lucide="user" class="<?= ($sheet->status === 'Onhold') ? 'text-warning' : 'text-primary' ?>" style="width: 20px; height: 20px;"></i>
                                                            <?php if ($sheet->status === 'Onhold'): ?>
                                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.8rem; line-height: 1; padding: 0.15rem 0.35rem;">
                                                                    !
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-medium">
                                                                <?php
                                                                    $fatherPart = trim((string) ($sheet->last_name ?? ''));
                                                                    $grandPart  = trim((string) ($sheet->grand_father_name ?? ''));

                                                                    $nameParts = [trim((string) ($sheet->first_name ?? ''))];
                                                                    if ($fatherPart !== '') {
                                                                        $nameParts[] = $fatherPart;
                                                                    }
                                                                    if ($grandPart !== '') {
                                                                        $nameParts[] = $grandPart;
                                                                    }

                                                                    $employeeName = trim(implode(' ', array_filter($nameParts, static fn ($p) => $p !== '')));
                                                                ?>
                                                                <a href="<?= $adminLink . 'payroll-sheet-details/' . $sheet->hash_id ?>" class="text-decoration-none <?= ($sheet->status === 'Onhold') ? 'text-warning fw-semibold' : '' ?>">
                                                                    <?= esc(mb_strtoupper((string) $employeeName, 'UTF-8')) ?>
                                                                </a>
                                                            </div>
                                                            <div class="text-muted small">
                                                                <?= esc($sheet->employee_code) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center"><?= number_format($sheet->basic_salary, 2) ?></td>
                                                <td class="text-center"><?= number_format($sheet->overtime_pay, 2) ?></td>
                                                <td class="text-center"><?= number_format((float) ($taxableBenefitTotalsByEmployee[$sheet->employee_id] ?? 0), 2) ?></td>
                                                <td class="text-center"><?= number_format((float) ($nonTaxableBenefitTotalsByEmployee[$sheet->employee_id] ?? 0), 2) ?></td>
                                                <td class="text-center fw-medium"><?= number_format($sheet->gross_pay, 2) ?></td>
                                                <td class="text-center text-danger"><?= number_format($sheet->total_deductions, 2) ?></td>
                                                <td class="text-center fw-bold text-success"><?= number_format($sheet->net_pay, 2) ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $sheet->getStatusBadgeClass() ?> rounded-pill">
                                                        <?= esc($sheet->status) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <button
                                                            type="button"
                                                            class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                                            id="actionsDropdown<?= $sheet->id ?>"
                                                            data-bs-toggle="dropdown"
                                                            aria-expanded="false"></button>
                                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $sheet->id ?>">
                                                            <?php if ($canPayrollView): ?>
                                                                <li>
                                                                    <a class="dropdown-item" href="#" onclick="viewPayrollSheet('<?= $sheet->hash_id ?>')">
                                                                        <i data-lucide="eye" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.viewDetails') ?>
                                                                    </a>
                                                                </li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canEdit() && ($period->status === 'Draft' || $period->status === 'Processing') && $canPayrollEdit): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>edit-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="pencil" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Bonfire.edit') ?>
                                                                    </a>
                                                                </li>
                                                            <?php elseif ($period->status === 'Locked'): ?>
                                                            <?php endif; ?>
                                                            <?php if (($sheet->status !== 'Approved' && $sheet->status !== 'Paid') && $canPayrollRegenerate): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>regenerate-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="refresh-cw" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.regenerate') ?>
                                                                    </a>
                                                                </li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canVerify() && ($period->status !== 'Locked') && $canPayrollVerify): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>verify-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="check" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsVerified') ?>
                                                                    </a>
                                                                </li>
                                                            <?php elseif ($period->status === 'Locked'): ?>
                                                                <!-- No verify when Locked -->
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canApprove() && ($period->status !== 'Locked') && $canPayrollApprove): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>approve-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsApproved') ?>
                                                                    </a>
                                                                </li>
                                                            <?php elseif ($period->status === 'Locked'): ?>
                                                                <!-- No approve when Locked -->
                                                            <?php endif; ?>

                                                            <?php if (method_exists($sheet, 'canReturnToDraft') && $sheet->canReturnToDraft() && ($period->status !== 'Locked') && $canPayrollVerify): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>return-to-draft-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="corner-left-down" class="me-2" style="width: 16px; height: 16px;"></i>Return to Draft
                                                                    </a>
                                                                </li>
                                                            <?php endif; ?>

                                                            <?php if (method_exists($sheet, 'canBackToVerify') && $sheet->canBackToVerify() && ($period->status !== 'Locked') && $canPayrollApprove && auth()->user()->inGroup('superadmin')): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>back-to-verify-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="corner-left-up" class="me-2" style="width: 16px; height: 16px;"></i>Back to Verify
                                                                    </a>
                                                                </li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canMarkPaid() && ($period->status !== 'Locked') && $canPayrollMarkPaid): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        hx-get="<?= $adminLink ?>paid-sheet-modal/<?= $sheet->hash_id ?>"
                                                                        hx-target="#modals-container"
                                                                        hx-trigger="click"
                                                                        hx-swap="innerHTML"
                                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                        <i data-lucide="dollar-sign" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Payroll.markAsPaid') ?>
                                                                    </a>
                                                                </li>
                                                            <?php elseif ($period->status === 'Locked'): ?>
                                                            <?php endif; ?>
                                                            <?php if (auth()->user()->can('payroll.delete')): ?>
                                                                <?php if (!in_array($sheet->status, ['Approved', 'Onhold'], true) || auth()->user()->inGroup('superadmin')): ?>
                                                                    <li><hr class="dropdown-divider"></li>
                                                                    <?php if ($sheet->canEdit() && ($period->status === 'Draft' || $period->status === 'Processing')): ?>
                                                                        <li>
                                                                            <a class="dropdown-item text-danger" href="#"
                                                                                hx-get="<?= $adminLink ?>delete-payroll-sheet-modal/<?= $sheet->hash_id ?>"
                                                                                hx-target="#modals-container"
                                                                                hx-trigger="click"
                                                                                hx-swap="innerHTML"
                                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                                <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i>Delete
                                                                            </a>
                                                                        </li>
                                                                    <?php elseif ($period->status === 'Locked'): ?>
                                                                        <li>
                                                                            <a class="dropdown-item text-danger disabled" href="#" tabindex="-1" aria-disabled="true">
                                                                                <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i>Delete
                                                                            </a>
                                                                        </li>
                                                                    <?php else: ?>
                                                                        <li>
                                                                            <a class="dropdown-item text-danger disabled" href="#" tabindex="-1" aria-disabled="true">
                                                                                <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i>Delete
                                                                            </a>
                                                                        </li>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i data-lucide="file-x" class="mb-3 text-muted" style="width: 64px; height: 64px;"></i>
                                <h5 class="text-muted"><?= lang('Payroll.noPayrollSheetsFound') ?></h5>
                                <p class="text-muted"><?= lang('Payroll.noPayrollSheetsGenerated') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Bank Summary Tab -->
                <div class="tab-pane fade" id="bank-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_bank_summary', [
                        'sheets' => $sheets,
                        'employeeBanks' => $employeeBanks ?? [],
                        'companyPaymentBank' => $companyPaymentBank ?? null,
                        'periodHashId' => $period->hash_id,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/bank-summary'),
                    ]) ?>
                </div>
                <!-- Branch Summary Tab -->
                <div class="tab-pane fade" id="branch-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_branch_summary', [
                        'sheets' => $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/branch-summary'),
                    ]) ?>
                </div>
                <!-- Income Tax Tab -->
                <div class="tab-pane fade" id="income-tax" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_income_tax', [
                        'sheets' => $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/income-tax'),
                    ]) ?>
                </div>
                <!-- Pension Tab -->
                <div class="tab-pane fade" id="pension" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_pension', [
                        'sheets' => $pensionSheets ?? $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/pension'),
                    ]) ?>
                </div>
                <!-- Provident Fund Tab -->
                <div class="tab-pane fade" id="provident-fund" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_provident_fund', [
                        'sheets' => $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/provident-fund'),
                    ]) ?>
                </div>
                <?php foreach ($benefitGroups ?? [] as $benefitGroup):
                    $groupSlug = (string) ($benefitGroup['slug'] ?? '');
                    $groupLabel = (string) ($benefitGroup['label'] ?? '');
                    $groupBenefits = $benefitsByGroupSlug[$groupSlug] ?? [];

                    $benefitsByEmployee = [];
                    foreach (($groupBenefits ?? []) as $b) {
                        $employeeId = (int) ($b->employee_id ?? 0);
                        if ($employeeId < 1) {
                            continue;
                        }
                        if (! isset($benefitsByEmployee[$employeeId])) {
                            $benefitsByEmployee[$employeeId] = clone $b;
                            $benefitsByEmployee[$employeeId]->amount = 0;
                            $benefitsByEmployee[$employeeId]->is_taxable = null;
                        }
                        $benefitsByEmployee[$employeeId]->amount += (float) ($b->amount ?? 0);
                    }

                    $aggregatedBenefits = array_values($benefitsByEmployee);
                ?>
                <!-- Dynamic Benefit Group Tab -->
                <div class="tab-pane fade" id="benefit-group-<?= esc($groupSlug) ?>" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_dynamic_benefit', [
                        'benefitName' => $groupLabel,
                        'benefits' => $aggregatedBenefits,
                        'sheets' => $sheets,
                        'printUrl' => '',
                    ]) ?>
                </div>
                <?php endforeach; ?>
                <?php foreach ($deductionTypes ?? [] as $deductionType): 
                    $deductionSlug = preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType));
                    $filteredDeductions = array_filter($deductions ?? [], fn($d) => $d->deduction_name === $deductionType);
                ?>
                <!-- Dynamic Deduction Tab -->
                <div class="tab-pane fade" id="deduction-<?= $deductionSlug ?>" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_dynamic_deduction', [
                        'deductionName' => $deductionType,
                        'deductions' => $filteredDeductions,
                        'sheets' => $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/deduction-' . $deductionSlug),
                    ]) ?>
                </div>
                <?php endforeach; ?>
                <!-- Reconciliation Tab -->
                <div class="tab-pane fade" id="reconciliation" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_reconciliation', [
                        'sheets' => $sheets,
                        'printUrl' => site_url(ADMIN_AREA . '/payroll/reports/print/' . $period->hash_id . '/reconciliation'),
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

<!-- Container for dynamically loaded modals -->
<div id="modals-container"></div>

<!-- Generate for Branch Modal Container -->
<div class="modal fade"  id="generateBranchModal" tabindex="-1" aria-labelledby="generateBranchModalLabel" aria-hidden="true">
    <div id="generateBranchModalContainer" class="h-100 d-flex align-items-center justify-content-center">></div>
</div>

<?= view('App\\Modules\\Payroll\\Views\\PayrollPeriods\\_payroll_generation_loader') ?>

<script>
function initExportModalHandlers() {
    const exportForm = document.getElementById('exportForm');
    if (!exportForm) {
        return;
    }

    if (exportForm.dataset.handlersBound === '1') {
        return;
    }
    exportForm.dataset.handlersBound = '1';

    const selectAllBranches = document.getElementById('selectAllBranches');
    const branchCheckboxes = document.querySelectorAll('.branch-checkbox');

    if (selectAllBranches) {
        selectAllBranches.addEventListener('change', function() {
            branchCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
                checkbox.disabled = this.checked;
            });
        });
    }

    branchCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked && selectAllBranches) {
                selectAllBranches.checked = false;
            }
        });
    });

    exportForm.addEventListener('submit', function() {
        let iframe = document.getElementById('exportDownloadFrame');
        if (!iframe) {
            iframe = document.createElement('iframe');
            iframe.id = 'exportDownloadFrame';
            iframe.name = 'exportDownloadFrame';
            iframe.style.display = 'none';
            document.body.appendChild(iframe);
        }

        const exportModalEl = document.getElementById('exportModal');
        const hideAndCleanup = function() {
            if (!exportModalEl) {
                return;
            }

            exportModalEl.addEventListener('hidden.bs.modal', function() {
                const container = document.getElementById('modals-container');
                if (container && container.contains(exportModalEl)) {
                    container.innerHTML = '';
                }
            }, { once: true });

            if (window.bootstrap && bootstrap.Modal) {
                const exportModal = bootstrap.Modal.getOrCreateInstance(exportModalEl);
                exportModal.hide();
            }
        };

        if (iframe.dataset.exportLoadBound !== '1') {
            iframe.addEventListener('load', function() {
                hideAndCleanup();
            });
            iframe.dataset.exportLoadBound = '1';
        }

        exportForm.setAttribute('target', 'exportDownloadFrame');

        const submitBtn = exportForm.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
        }

        if (selectAllBranches && selectAllBranches.checked) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'branches[]';
            input.value = 'all';
            this.appendChild(input);
        }

        setTimeout(() => {
            hideAndCleanup();
        }, 800);
    });
}

function filterPayrollSheetRows() {
    const input = document.getElementById('payrollSheetSearch');
    const q = (input ? input.value : '').trim().toLowerCase();

    const payrollSheetTab = document.getElementById('payroll-sheet');
    if (!payrollSheetTab) {
        return;
    }

    const rows = payrollSheetTab.querySelectorAll('table tbody tr');
    rows.forEach(row => {
        const nameEl = row.querySelector('a[href*="payroll-sheet-details"]');
        const codeEl = row.querySelector('.text-muted.small');

        const haystack = ((nameEl ? nameEl.textContent : '') + ' ' + (codeEl ? codeEl.textContent : '')).toLowerCase();
        const match = q === '' || haystack.indexOf(q) !== -1;

        row.style.display = match ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    initExportModalHandlers();

    const payrollSheetSearch = document.getElementById('payrollSheetSearch');
    if (payrollSheetSearch) {
        payrollSheetSearch.addEventListener('input', filterPayrollSheetRows);
    }
});

if (window.htmx) {
    document.body.addEventListener('htmx:afterRequest', function(event) {
        if (event.detail && event.detail.xhr && typeof event.detail.xhr.getResponseHeader === 'function') {
            var redirectUrl = event.detail.xhr.getResponseHeader('HX-Redirect');
            if (redirectUrl) {
                window.location.href = redirectUrl;
                return;
            }
        }

        var info = event.detail && event.detail.pathInfo;
        if (info && info.path && info.path.indexOf('generate-payroll') !== -1) {
            location.reload();
        }
    });

    document.body.addEventListener('htmx:afterSwap', function(event) {
        if (event.target && event.target.id === 'generateBranchModalContainer') {
            const modalElement = document.getElementById('generateBranchModal');
            if (modalElement && window.bootstrap && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                modal.show();
            }
        }

        if (event.target && event.target.id === 'modals-container') {
            setTimeout(() => {
                const modal = document.getElementById('modal');
                const backdrop = document.getElementById('modal-backdrop');
                if (modal) modal.classList.add('show');
                if (backdrop) backdrop.classList.add('show');

                const form = document.querySelector('#modals-container form');
                if (form && form.id === 'regenerateForm') {
                    form.addEventListener('submit', handleRegenerateFormSubmit);
                }
            }, 5);

            const exportModalEl = document.getElementById('exportModal');
            if (exportModalEl && window.bootstrap && bootstrap.Modal) {
                const exportModal = bootstrap.Modal.getOrCreateInstance(exportModalEl);
                exportModal.show();
                initExportModalHandlers();
            }

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
    });
}

function showGenerateBranchLoader() {
    const modalElement = document.getElementById('generateBranchModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }

    return true;
}

const bulkAllowedCurrentStatuses = {
    'Verified': ['Draft'],
    'Approved': ['Verified'],
    'BackToVerify': ['Approved'],
    'Paid': ['Approved'],
    'Draft': ['Verified'],
};

function selectAll() {
    const checkboxes = document.querySelectorAll('.sheet-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    if (!selectAllCheckbox) {
        return;
    }
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(cb => cb.checked = !allChecked);
    selectAllCheckbox.checked = !allChecked;
    updateBulkActionsVisibility();
}

function updateBulkActionsVisibility() {
    const setVisible = (id, visible) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.toggle('d-none', !visible);
    };

    const selectedCheckboxes = document.querySelectorAll('.sheet-checkbox:checked');
    if (selectedCheckboxes.length === 0) {
        setVisible('bulk-action-verified', false);
        setVisible('bulk-action-approved', false);
        setVisible('bulk-action-back-to-verify', false);
        setVisible('bulk-action-paid', false);
        setVisible('bulk-action-return-to-draft', false);

        setVisible('bulk-divider-verified', false);
        setVisible('bulk-divider-approved-to-verify', false);
        setVisible('bulk-divider-approved', false);
        setVisible('bulk-divider-paid-to-draft', false);
        return;
    }
    const statuses = Array.from(selectedCheckboxes)
        .map(cb => (cb.dataset.status || '').trim());

    const canMarkAll = (targetStatus) => {
        if (statuses.length === 0) {
            return false;
        }

        const allowed = bulkAllowedCurrentStatuses[targetStatus] || [];
 
        return statuses.some(s => allowed.includes(s));
    };

    const showVerified = canMarkAll('Verified');
    const showApproved = canMarkAll('Approved');
    const showBackToVerify = canMarkAll('BackToVerify');
    const showPaid = canMarkAll('Paid');
    const showReturnToDraft = canMarkAll('Draft');

    setVisible('bulk-action-verified', showVerified);
    setVisible('bulk-action-approved', showApproved);
    setVisible('bulk-action-back-to-verify', showBackToVerify);
    setVisible('bulk-action-paid', showPaid);
    setVisible('bulk-action-return-to-draft', showReturnToDraft);

    setVisible('bulk-divider-verified', showVerified && (showApproved || showBackToVerify || showPaid || showReturnToDraft));
    setVisible('bulk-divider-approved-to-verify', showApproved && showBackToVerify);
    setVisible('bulk-divider-approved', (showApproved || showBackToVerify) && showPaid);
    setVisible('bulk-divider-paid-to-draft', (showVerified || showApproved || showBackToVerify || showPaid) && showReturnToDraft);
}

document.addEventListener('change', function (e) {
    if (e.target && e.target.classList && e.target.classList.contains('sheet-checkbox')) {
        updateBulkActionsVisibility();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    updateBulkActionsVisibility();
});

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    if (!selectAllCheckbox) {
        return;
    }
    const checkboxes = document.querySelectorAll('.sheet-checkbox');
    
    checkboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
    updateBulkActionsVisibility();
}

function getSelectedSheetIds() {
    const checkboxes = document.querySelectorAll('.sheet-checkbox:checked');
    return Array.from(checkboxes).map(cb => cb.value);
}

function openBulkModal(status) {
    const selectedCheckboxes = document.querySelectorAll('.sheet-checkbox:checked');
    
    if (selectedCheckboxes.length === 0) {
        alert('Please select at least one payroll sheet.');
        return;
    }

    const eligibleCheckboxes = Array.from(selectedCheckboxes)
        .filter(cb => {
            const statusStr = (cb.dataset.status || '').trim();
            return statusStr !== 'Onhold' || status === 'BackToVerify';
        });

    if (eligibleCheckboxes.length === 0) {
        alert('No eligible payroll sheets selected.');
        return;
    }

    // Send ALL selected IDs (including on-hold) so server can count them
    const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    
     const formData = new URLSearchParams();
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    selectedIds.forEach(id => {
        formData.append('sheet_ids[]', id);
    });
    
    // Determine which modal endpoint to call
    let endpoint = '';
    switch(status) {
        case 'Verified':
            endpoint = '<?= $adminLink ?>bulk-verify-modal/<?= $period->hash_id ?>';
            break;
        case 'Approved':
            endpoint = '<?= $adminLink ?>bulk-approve-modal/<?= $period->hash_id ?>';
            break;
        case 'BackToVerify':
            endpoint = '<?= $adminLink ?>bulk-back-to-verify-modal/<?= $period->hash_id ?>';
            break;
        case 'Paid':
            endpoint = '<?= $adminLink ?>bulk-paid-modal/<?= $period->hash_id ?>';
            break;
        case 'Draft':
            endpoint = '<?= $adminLink ?>bulk-return-to-draft-modal/<?= $period->hash_id ?>';
            break;
    }
    
    // Use fetch to load the modal
    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: formData.toString()
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to load modal: ' + response.statusText);
        }
        return response.text();
    })
    .then(html => {
        document.getElementById('modals-container').innerHTML = html;
        setTimeout(() => {
            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) modal.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            
            const form = document.querySelector('#modals-container form');
            if (form) {
                form.addEventListener('submit', handleBulkFormSubmit);
            }
        }, 5);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading the modal: ' + error.message);
    });
}

function closeModal() {
    const modal = document.getElementById('modal');
    const backdrop = document.getElementById('modal-backdrop');
    
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => {
            document.getElementById('modals-container').innerHTML = '';
        }, 300);
    }
    if (backdrop) {
        backdrop.classList.remove('show');
    }
}

function handleBulkFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            return response.json();
        }
    })
    .then(data => {
        if (data && data.success) {
            closeModal();
            location.reload();
        } else if (data && data.message) {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        location.reload();
    });
}

function updateSheetStatus(sheetHashId, newStatus) {
    if (confirm(`Are you sure you want to mark this payroll sheet as ${newStatus}?`)) {
        const formData = new URLSearchParams();
        formData.append('status', newStatus);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        fetch('<?= $adminLink ?>update-sheet-status/' + sheetHashId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to update payroll sheet status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the payroll sheet');
        });
    }
}

function viewPayrollSheet(sheetHashId) {
    window.location.href = '<?= $adminLink ?>payroll-sheet-details/' + sheetHashId;
}

function handleRegenerateFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            return response.json();
        }
    })
    .then(data => {
        if (data && data.success) {
            closeModal();
            location.reload();
        } else if (data && data.message) {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        location.reload();
    });
}

function loadSkippedModal(periodId) {
    const url = '<?= $adminLink ?>ajax-skipped-employees-modal/' + periodId;
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
            } else if (data.html) {
                let modalContainer = document.getElementById('tempActionModalContainer');
                if (!modalContainer) {
                    modalContainer = document.createElement('div');
                    modalContainer.id = 'tempActionModalContainer';
                    document.body.appendChild(modalContainer);
                }
                modalContainer.innerHTML = '<div class="modal fade" id="tempActionModal" tabindex="-1" aria-hidden="true">' + data.html + '</div>';
                
                const modalElement = document.getElementById('tempActionModal');
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                
                modalElement.addEventListener('hidden.bs.modal', function () {
                    modalContainer.innerHTML = '';
                });

                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while loading the modal.');
        });
}
</script>

<?= $this->endSection() ?>
