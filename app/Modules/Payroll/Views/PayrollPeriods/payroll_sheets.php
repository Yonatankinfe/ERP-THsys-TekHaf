<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<div class="container-fluid px-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none">Payroll Periods</a></li>
                    <li class="breadcrumb-item active text-muted"><?= $period->getFormattedPeriodName() ?></li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i data-lucide="file-bar-chart" class="text-success" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h1 class="h3 mb-1">Payroll Reports & Sheets</h1>
                    <p class="text-muted mb-0"><?= $period->getFormattedPeriodName() ?> - <?= $period->getDateRange() ?></p>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="button" 
                    class="btn btn-primary" 
                    hx-get="<?= $adminLink ?>generate-for-branch-modal/<?= $period->hash_id ?>" 
                    hx-target="#generateBranchModalContainer" 
                    hx-swap="innerHTML">
                <i data-lucide="plus-circle" class="me-1" style="width: 16px; height: 16px;"></i>Generate for Branch
            </button>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i data-lucide="download" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('Payroll.exportToExcel') ?>
            </button>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i>Back to Periods
            </a>
        </div>
    </div>

    <!-- Statistics Cards --> 
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i data-lucide="users" class="text-primary mb-2" style="width: 32px; height: 32px;"></i>
                    <div class="fw-bold fs-4 text-primary"><?= number_format($stats['total_employees']) ?></div>
                    <div class="text-muted small">Total Employees</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i data-lucide="dollar-sign" class="text-success mb-2" style="width: 32px; height: 32px;"></i>
                    <div class="fw-bold fs-4 text-success"><?= number_format($stats['total_gross_pay'], 2) ?></div>
                    <div class="text-muted small">Total Gross Pay</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i data-lucide="minus-circle" class="text-warning mb-2" style="width: 32px; height: 32px;"></i>
                    <div class="fw-bold fs-4 text-warning"><?= number_format($stats['total_deductions'], 2) ?></div>
                    <div class="text-muted small">Total Deductions</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i data-lucide="check-circle" class="text-info mb-2" style="width: 32px; height: 32px;"></i>
                    <div class="fw-bold fs-4 text-info"><?= number_format($stats['total_net_pay'], 2) ?></div>
                    <div class="text-muted small">Total Net Pay</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabbed Reports -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#payroll-sheet" type="button">
                        <i data-lucide="file-text" class="me-1" style="width: 16px; height: 16px;"></i>Payroll Sheet
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bank-summary" type="button">
                        <i data-lucide="building-2" class="me-1" style="width: 16px; height: 16px;"></i>Bank Summary
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#branch-summary" type="button">
                        <i data-lucide="git-branch" class="me-1" style="width: 16px; height: 16px;"></i>Branch Summary
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#income-tax" type="button">
                        <i data-lucide="receipt" class="me-1" style="width: 16px; height: 16px;"></i>Income Tax
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pension" type="button">
                        <i data-lucide="piggy-bank" class="me-1" style="width: 16px; height: 16px;"></i>Pension
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#provident-fund" type="button">
                        <i data-lucide="wallet" class="me-1" style="width: 16px; height: 16px;"></i>Provident Fund
                    </button>
                </li>
                <?php foreach ($benefitTypes ?? [] as $benefitType): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#benefit-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType)) ?>" type="button">
                        <i data-lucide="plus-circle" class="me-1" style="width: 16px; height: 16px;"></i><?= esc($benefitType) ?>
                    </button>
                </li>
                <?php endforeach; ?>
                <?php foreach ($deductionTypes ?? [] as $deductionType): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#deduction-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($deductionType)) ?>" type="button">
                        <i data-lucide="minus-circle" class="me-1" style="width: 16px; height: 16px;"></i><?= esc($deductionType) ?>
                    </button>
                </li>
                <?php endforeach; ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reconciliation" type="button">
                        <i data-lucide="check-square" class="me-1" style="width: 16px; height: 16px;"></i>Reconciliation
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
                            <h5 class="mb-0">Payroll Sheets (<?= count($sheets) ?>)</h5>
                            <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary btn-sm" onclick="selectAll()">
                                        <i data-lucide="check-square" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Select All
                                    </button>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Bulk Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#" onclick="openBulkModal('Verified')">
                                                <i data-lucide="check" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Verified
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="openBulkModal('Approved')">
                                                <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Approved
                                            </a></li>
                                            <li><a class="dropdown-item" href="#" onclick="openBulkModal('Paid')">
                                                <i data-lucide="dollar-sign" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Paid
                                            </a></li>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($sheets)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                                <th width="50">
                                                    <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                                </th>
                                            <?php endif; ?>
                                            <th>Employee</th>
                                            <th class="text-end">Basic Salary</th>
                                            <th class="text-end">Overtime</th>
                                            <th class="text-end">Gross Pay</th>
                                            <th class="text-end">Deductions</th>
                                            <th class="text-end">Net Pay</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($sheets as $sheet): ?>
                                            <tr>
                                                <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                                    <td>
                                                        <input type="checkbox" class="sheet-checkbox" value="<?= $sheet->id ?>">
                                                    </td>
                                                <?php endif; ?>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                            <i data-lucide="user" class="text-primary" style="width: 20px; height: 20px;"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-medium"><?= esc($sheet->employee_code) ?></div>
                                                            <div class="text-muted small">
                                                                <?= esc(trim(($sheet->first_name ?? '') . ' ' . ($sheet->father_name ?? '') . ' ' . ($sheet->grand_father_name ?? ''))) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end"><?= number_format($sheet->basic_salary, 2) ?></td>
                                                <td class="text-end"><?= number_format($sheet->overtime_pay, 2) ?></td>
                                                <td class="text-end fw-medium"><?= number_format($sheet->gross_pay, 2) ?></td>
                                                <td class="text-end text-danger"><?= number_format($sheet->total_deductions, 2) ?></td>
                                                <td class="text-end fw-bold text-success"><?= number_format($sheet->net_pay, 2) ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $sheet->getStatusBadgeClass() ?> rounded-pill">
                                                        <?= esc($sheet->status) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                            <i data-lucide="more-horizontal" style="width: 16px; height: 16px;"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="#" onclick="viewPayrollSheet('<?= $sheet->hash_id ?>')">
                                                                <i data-lucide="eye" class="me-2" style="width: 16px; height: 16px;"></i>View Details
                                                            </a></li>
                                                            <?php if ($period->status === 'Draft' || $period->status === 'Processing'): ?>
                                                                <li><a class="dropdown-item" href="#" onclick="openRegenerateModal('<?= $sheet->hash_id ?>'); return false;">
                                                                    <i data-lucide="refresh-cw" class="me-2" style="width: 16px; height: 16px;"></i>Regenerate
                                                                </a></li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canVerify()): ?>
                                                                <li><a class="dropdown-item" href="#" onclick="openSingleSheetModal('<?= $sheet->hash_id ?>', 'Verified'); return false;">
                                                                    <i data-lucide="check" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Verified
                                                                </a></li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canApprove()): ?>
                                                                <li><a class="dropdown-item" href="#" onclick="openSingleSheetModal('<?= $sheet->hash_id ?>', 'Approved'); return false;">
                                                                    <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Approved
                                                                </a></li>
                                                            <?php endif; ?>
                                                            <?php if ($sheet->canMarkPaid()): ?>
                                                                <li><a class="dropdown-item" href="#" onclick="openSingleSheetModal('<?= $sheet->hash_id ?>', 'Paid'); return false;">
                                                                    <i data-lucide="dollar-sign" class="me-2" style="width: 16px; height: 16px;"></i>Mark as Paid
                                                                </a></li>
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
                                <h5 class="text-muted">No Payroll Sheets Found</h5>
                                <p class="text-muted">No payroll sheets have been generated for this period yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Bank Summary Tab -->
                <div class="tab-pane fade" id="bank-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_bank_summary', [
                        'sheets' => $sheets,
                        'employeeBanks' => $employeeBanks ?? [],
                        'companyPaymentBank' => $companyPaymentBank ?? null
                    ]) ?>
                </div>
                <!-- Branch Summary Tab -->
                <div class="tab-pane fade" id="branch-summary" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_branch_summary', ['sheets' => $sheets]) ?>
                </div>
                <!-- Income Tax Tab -->
                <div class="tab-pane fade" id="income-tax" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_income_tax', ['sheets' => $sheets]) ?>
                </div>
                <!-- Pension Tab -->
                <div class="tab-pane fade" id="pension" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_pension', ['sheets' => $sheets]) ?>
                </div>
                <!-- Provident Fund Tab -->
                <div class="tab-pane fade" id="provident-fund" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_provident_fund', ['sheets' => $sheets]) ?>
                </div>
                <?php foreach ($benefitTypes ?? [] as $benefitType): 
                    $benefitSlug = preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType));
                    $filteredBenefits = array_filter($benefits ?? [], fn($b) => $b->benefit_name === $benefitType);
                ?>
                <!-- Dynamic Benefit Tab -->
                <div class="tab-pane fade" id="benefit-<?= $benefitSlug ?>" role="tabpanel">
                    <?= view('App\Modules\Payroll\Views\PayrollReports\Tabs\_dynamic_benefit', [
                        'benefitName' => $benefitType,
                        'benefits' => $filteredBenefits,
                        'sheets' => $sheets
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
                        'sheets' => $sheets
                    ]) ?>
                </div>
                <?php endforeach; ?>
                <!-- Reconciliation Tab -->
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
                            <?php foreach ($benefitTypes ?? [] as $benefitType): ?>
                                <option value="benefit-<?= preg_replace('/[^a-z0-9]+/', '-', strtolower($benefitType)) ?>"><?= esc($benefitType) ?></option>
                            <?php endforeach; ?>
                            <?php foreach ($deductionTypes ?? [] as $deductionType): ?>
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
                            <?php foreach ($branches ?? [] as $branch): ?>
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

<!-- Container for dynamically loaded modals -->
<div id="modals-container"></div>

<!-- Generate for Branch Modal Container -->
<div class="modal fade" id="generateBranchModal" tabindex="-1" aria-labelledby="generateBranchModalLabel" aria-hidden="true">
    <div id="generateBranchModalContainer"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    // Handle "All Branches" checkbox in export modal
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
    
    // Uncheck "All Branches" when individual branch is selected
    branchCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked && selectAllBranches) {
                selectAllBranches.checked = false;
            }
        });
    });
    
    // Handle export form submission
    const exportForm = document.getElementById('exportForm');
    if (exportForm) {
        exportForm.addEventListener('submit', function(e) {
            if (selectAllBranches && selectAllBranches.checked) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'branches[]';
                input.value = 'all';
                this.appendChild(input);
            }
        });
    }
});

// HTMX event listener for generate branch modal
document.body.addEventListener('htmx:afterSwap', function(event) {
    if (event.detail.target.id === 'generateBranchModalContainer') {
        // Reinitialize lucide icons in the modal
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('generateBranchModal'));
        modal.show();
    }
});

// Function to show loading overlay when generating for branch
function showGenerateBranchLoader() {
    // Hide the modal first
    const modalElement = document.getElementById('generateBranchModal');
    const modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
        modal.hide();
    }
    
    // Show loading overlay
    showPayrollGenerationLoader();
    
    // Return true to allow form submission to continue
    return true;
}

function showPayrollGenerationLoader() {
    // Create loading overlay
    const overlay = document.createElement('div');
    overlay.id = 'payrollGenerationLoader';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        backdrop-filter: blur(5px);
    `;
    
    overlay.innerHTML = `
        <div style="
            background: white;
            border-radius: 16px;
            padding: 40px 60px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            animation: fadeInScale 0.3s ease-out;
        ">
            <div style="margin-bottom: 24px;">
                <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem; border-width: 0.3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <h4 style="color: #2c3e50; margin-bottom: 12px; font-weight: 600;">Generating Payroll</h4>
            <p style="color: #6c757d; margin-bottom: 20px; font-size: 15px;">Please wait while we generate payroll sheets for the selected branch...</p>
            <div style="
                background: #f8f9fa;
                border-radius: 8px;
                padding: 16px;
                margin-top: 20px;
            ">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; color: #495057; font-size: 14px;">
                    <div class="spinner-grow spinner-grow-sm text-success" role="status"></div>
                    <span>Processing employee data...</span>
                </div>
            </div>
            <p style="color: #95a5a6; margin-top: 20px; margin-bottom: 0; font-size: 13px;">
                <i data-lucide="info" style="width: 14px; height: 14px; margin-right: 4px;"></i>
                This may take a few moments depending on the number of employees
            </p>
        </div>
    `;
    
    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(overlay);
    
    // Initialize lucide icons in the overlay
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.sheet-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(cb => cb.checked = !allChecked);
    selectAllCheckbox.checked = !allChecked;
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.sheet-checkbox');
    
    checkboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
}

function getSelectedSheetIds() {
    const checkboxes = document.querySelectorAll('.sheet-checkbox:checked');
    return Array.from(checkboxes).map(cb => cb.value);
}

function openBulkModal(status) {
    const selectedIds = getSelectedSheetIds();
    
    if (selectedIds.length === 0) {
        alert('Please select at least one payroll sheet.');
        return;
    }
    
    // Create URL-encoded form data for better CodeIgniter compatibility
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
        case 'Paid':
            endpoint = '<?= $adminLink ?>bulk-paid-modal/<?= $period->hash_id ?>';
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
        // Show modal
        setTimeout(() => {
            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) modal.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            
            // Attach form submit handler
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
        // If there's an error, just reload the page to see the result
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
    // Navigate to the payroll sheet details page
    window.location.href = '<?= $adminLink ?>payroll-sheet-details/' + sheetHashId;
}

function openRegenerateModal(sheetHashId) {
    // Fetch and load the modal
    fetch('<?= $adminLink ?>regenerate-sheet-modal/' + sheetHashId, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('modals-container').innerHTML = html;
        // Show modal
        setTimeout(() => {
            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('modal-backdrop');
            if (modal) modal.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            
            // Attach form submit handler
            const form = document.querySelector('#modals-container form');
            if (form) {
                form.addEventListener('submit', handleRegenerateFormSubmit);
            }
        }, 5);
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading the modal');
    });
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
        // If there's an error, just reload the page to see the result
        location.reload();
    });
}
</script>

<?= $this->endSection() ?>
