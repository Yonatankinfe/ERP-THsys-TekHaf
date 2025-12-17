<?php 
/**
 * DEPRECATED: This view is no longer used.
 * All functionality has been migrated to PayrollPeriods/payroll_sheets.php
 * This file can be safely deleted.
 * 
 * Migration Date: November 7, 2025
 */
$this->extend('master') ?>

<?php $this->section('main') ?>
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none"><?= lang('Payroll.payrollReports') ?></a></li>
                    <li class="breadcrumb-item active text-muted"><?= $period->getFormattedPeriodName() ?></li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i data-lucide="file-bar-chart" class="text-info" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h1 class="h3 mb-1"><?= lang('Payroll.payrollReport') ?></h1>
                    <p class="text-muted mb-0"><?= $period->getFormattedPeriodName() ?> - <?= $period->getDateRange() ?></p>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i data-lucide="download" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.exportToExcel') ?>
            </button>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.backToReports') ?>
            </a>
        </div>
    </div>

    <!-- Dynamic Tabbed Reports -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#payroll-sheet" type="button"><?= lang('Payroll.payrollSheet') ?></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bank-summary" type="button"><?= lang('Payroll.bankSummary') ?></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#branch-summary" type="button"><?= lang('Payroll.branchSummary') ?></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#income-tax" type="button"><?= lang('Payroll.incomeTax') ?></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pension" type="button"><?= lang('Payroll.pension') ?></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#provident-fund" type="button"><?= lang('Payroll.providentFund') ?></button>
                </li>
                <?php foreach ($benefitTypes as $benefitType): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#benefit-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType)) ?>" type="button"><?= esc($benefitType) ?></button>
                </li>
                <?php endforeach; ?>
                <?php foreach ($deductionTypes as $deductionType): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#deduction-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType)) ?>" type="button"><?= esc($deductionType) ?></button>
                </li>
                <?php endforeach; ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reconciliation" type="button"><?= lang('Payroll.reconciliation') ?></button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="payroll-sheet" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_payroll_sheet', ['sheets' => $sheets]) ?>
                </div>
                <div class="tab-pane fade" id="bank-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_bank_summary', [
                        'sheets' => $sheets,
                        'employeeBanks' => $employeeBanks,
                        'companyPaymentBank' => $companyPaymentBank
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="branch-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_branch_summary', ['sheets' => $sheets]) ?>
                </div>
                <div class="tab-pane fade" id="income-tax" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_income_tax', ['sheets' => $sheets]) ?>
                </div>
                <div class="tab-pane fade" id="pension" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_pension', ['sheets' => $sheets]) ?>
                </div>
                <div class="tab-pane fade" id="provident-fund" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_provident_fund', ['sheets' => $sheets]) ?>
                </div>
                <?php foreach ($benefitTypes as $benefitType): 
                    $benefitSlug = preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType));
                    $filteredBenefits = array_filter($benefits, fn($b) => $b->benefit_name === $benefitType);
                ?>
                <div class="tab-pane fade" id="benefit-<?= $benefitSlug ?>" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_dynamic_benefit', [
                        'benefitName' => $benefitType,
                        'benefits' => $filteredBenefits,
                        'sheets' => $sheets
                    ]) ?>
                </div>
                <?php endforeach; ?>
                <?php foreach ($deductionTypes as $deductionType): 
                    $deductionSlug = preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType));
                    $filteredDeductions = array_filter($deductions, fn($d) => $d->deduction_name === $deductionType);
                ?>
                <div class="tab-pane fade" id="deduction-<?= $deductionSlug ?>" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_dynamic_deduction', [
                        'deductionName' => $deductionType,
                        'deductions' => $filteredDeductions,
                        'sheets' => $sheets
                    ]) ?>
                </div>
                <?php endforeach; ?>
                <div class="tab-pane fade" id="reconciliation" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_reconciliation', ['sheets' => $sheets]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel"><?= lang('Payroll.exportModalTitle') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="exportForm" method="GET" action="<?= site_url(ADMIN_AREA . '/payroll/reports/export/' . $period->hash_id) ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reportType" class="form-label"><?= lang('Payroll.reportType') ?></label>
                        <select class="form-select" id="reportType" name="type" required>
                            <option value="payroll-sheet"><?= lang('Payroll.payrollSheet') ?></option>
                            <option value="bank-summary"><?= lang('Payroll.bankSummary') ?></option>
                            <option value="branch-summary"><?= lang('Payroll.branchSummary') ?></option>
                            <option value="income-tax"><?= lang('Payroll.incomeTax') ?></option>
                            <option value="pension"><?= lang('Payroll.pension') ?></option>
                            <option value="provident-fund"><?= lang('Payroll.providentFund') ?></option>
                            <?php foreach ($benefitTypes as $benefitType): ?>
                                <option value="benefit-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType)) ?>"><?= esc($benefitType) ?></option>
                            <?php endforeach; ?>
                            <?php foreach ($deductionTypes as $deductionType): ?>
                                <option value="deduction-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType)) ?>"><?= esc($deductionType) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Payroll.selectBranches') ?></label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAllBranches" checked>
                            <label class="form-check-label fw-bold" for="selectAllBranches">
                                <?= lang('Payroll.allBranches') ?>
                            </label>
                        </div>
                        <hr class="my-2">
                        <div id="branchCheckboxes" class="" style="max-height: 200px; overflow-y: auto;">
                            <?php foreach ($branches as $branch): ?>
                                <div class="form-check">
                                    <input class="form-check-input branch-checkbox" type="checkbox" name="branches[]" value="<?= $branch->id ?>" id="branch-<?= $branch->id ?>">
                                    <label class="form-check-label" for="branch-<?= $branch->id ?>">
                                        <?= esc($branch->branch_name) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= lang('Payroll.cancel') ?></button>
                    <button type="submit" class="btn btn-success">
                        <i data-lucide="download" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.export') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Handle "All Branches" checkbox
    const selectAllBranches = document.getElementById('selectAllBranches');
    const branchCheckboxes = document.querySelectorAll('.branch-checkbox');
    
    selectAllBranches.addEventListener('change', function() {
        branchCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
            checkbox.disabled = this.checked;
        });
    });
    
    // Uncheck "All Branches" when individual branch is selected
    branchCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                selectAllBranches.checked = false;
            }
        });
    });
    
    document.getElementById('exportForm').addEventListener('submit', function(e) {
        if (selectAllBranches.checked) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'branches[]';
            input.value = 'all';
            this.appendChild(input);
        }
    });
});
</script>

<?= $this->endSection() ?>