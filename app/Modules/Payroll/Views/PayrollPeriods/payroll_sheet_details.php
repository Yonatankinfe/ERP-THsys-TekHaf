<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none"><?= lang('PayrollPeriods.payrollPeriodsTitle') ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>show/<?= $period->hash_id ?>" class="text-decoration-none"><?= $period->getFormattedPeriodName() ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>payroll-sheets/<?= $period->hash_id ?>" class="text-decoration-none"><?= lang('PayrollPeriods.payrollSheets') ?></a></li>
                    <li class="breadcrumb-item active text-muted"><?= lang('PayrollPeriods.sheetDetails') ?></li>
                </ol>
            </nav>
            
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i data-lucide="file-text" class="text-primary" style="width: 28px; height: 28px;"></i>
                </div>
                <div>
                    <h1 class="h3 mb-1"><?= lang('PayrollPeriods.payrollSheetDetails') ?></h1>
                    <p class="text-muted mb-0"><?= esc($employee->employee_code) ?> - <?= esc(trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '') . ' ' . ($employee->grand_father_name ?? ''))) ?></p>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <span class="badge <?= $sheet->getStatusBadgeClass() ?> rounded-pill px-3 py-2 fs-6">
                <?= esc($sheet->status) ?>
            </span>
            <a href="<?= $adminLink ?>payroll-sheets/<?= $period->hash_id ?>" class="btn btn-outline-secondary">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('PayrollPeriods.backToSheets') ?>
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Employee Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="user" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                        <?= lang('PayrollPeriods.employeeInformation') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.employeeCode') ?></label>
                                <div class="fw-semibold"><?= esc($employee->employee_code) ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.fullName') ?></label>
                                <div class="fw-medium"><?= esc(trim(strtoupper($employee->first_name ?? '') . ' ' . strtoupper($employee->last_name ?? '') . ' ' . strtoupper($employee->grand_father_name ?? ''))) ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.email') ?></label>
                                <div class="fw-medium"><?= esc($employee->email ?? 'N/A') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.department') ?></label>
                                <div class="fw-medium"><?= esc($employee->department ?? 'N/A') ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.position') ?></label>
                                <div class="fw-medium"><?= esc($employee->position ?? 'N/A') ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1"><?= lang('PayrollPeriods.employmentStatus') ?></label>
                                <div class="fw-medium"><?= esc($employee->employment_status ?? 'N/A') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Earnings Breakdown -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="dollar-sign" class="me-2 text-success" style="width: 18px; height: 18px;"></i>
                        <?= lang('PayrollPeriods.earningsBreakdown') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted"><?= lang('PayrollPeriods.basicSalary') ?></td>
                                    <td class="text-end fw-semibold"><?= number_format($sheet->basic_salary, 2) ?></td>
                                </tr>
                                <?php if (isset($sheet->absence_days) && $sheet->absence_days > 0): ?>
                                <tr>
                                    <td class="text-muted">
                                        <i data-lucide="user-x" class="me-1 text-danger" style="width: 14px; height: 14px;"></i>
                                        <?= lang('PayrollPeriods.absenceDeduction') ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill ms-1"><?= $sheet->absence_days ?> <?= lang('PayrollPeriods.day') ?><?= $sheet->absence_days > 1 ? 's' : '' ?></span>
                                    </td>
                                    <td class="text-end text-danger fw-semibold">-<?= number_format($sheet->absence_deduction, 2) ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <td class="text-muted"><?= lang('PayrollPeriods.overtimePay') ?></td>
                                    <td class="text-end fw-semibold"><?= number_format($sheet->overtime_pay, 2) ?></td>
                                </tr>
                                <?php if (!empty($sheet->commission_and_incentive) && (float) $sheet->commission_and_incentive > 0): ?>
                                <tr>
                                    <td class="text-muted">Commission &amp; Incentive</td>
                                    <td class="text-end fw-semibold"><?= number_format($sheet->commission_and_incentive, 2) ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php 
                                $benefitsAmount = 0.0;
                                foreach (($benefits ?? []) as $benefit) {
                                    $benefitsAmount += (float) ($benefit->amount ?? 0);
                                }

                                if (! empty($benefits)):
                                ?>
                                <?php foreach ($benefits as $benefit): ?>
                                <tr>
                                    <td class="text-muted"><?= esc($benefit->benefit_name) ?></td>
                                    <td class="text-end fw-semibold"><?= number_format((float) ($benefit->amount ?? 0), 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if ($benefitsAmount > 0): 
                                ?>
                                <!-- No need to display the Total benefit allowance  -->
                                <tr class="d-none">
                                    <td class="text-muted">Total <?= lang('PayrollPeriods.benefitsAllowances') ?></td>
                                    <td class="text-end fw-semibold"><?= number_format($benefitsAmount, 2) ?></td>
                                </tr>
                                <?php endif; ?>

                                <?php $employerPension = (float) ($sheet->pension_employer_amount ?? $sheet->pension_employer ?? 0); ?>
                                <?php if ($employerPension > 0): ?>
                                <tr>
                                    <td class="text-muted">Employer Pension</td>
                                    <td class="text-end fw-semibold"><?= number_format($employerPension, 2) ?></td>
                                </tr>
                                <?php endif; ?>

                                <tr class="border-top">
                                    <td class="fw-bold text-success"><?= lang('PayrollPeriods.grossPay') ?></td>
                                    <td class="text-end fw-bold text-success fs-5"><?= number_format($sheet->gross_pay, 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Deductions Breakdown -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="minus-circle" class="me-2 text-danger" style="width: 18px; height: 18px;"></i>
                        Deductions Breakdown
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="table-responsive">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Pension (Employee)</td>
                                    <td class="text-end"><?= number_format($sheet->pension_employee_amount, 2) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Provident Fund (Employee)</td>
                                    <td class="text-end"><?= number_format($sheet->provident_fund_employee_share_amount, 2) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Income Tax</td>
                                    <td class="text-end"><?= number_format($sheet->income_tax, 2) ?></td>
                                </tr>
                                <?php if ($sheet->cost_sharing > 0): ?>
                                    <tr>
                                        <td class="text-muted">Cost Sharing</td>
                                        <td class="text-end"><?= number_format($sheet->cost_sharing, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->life_insurance > 0): ?>
                                    <tr>
                                        <td class="text-muted">Life Insurance</td>
                                        <td class="text-end"><?= number_format($sheet->life_insurance, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->medical_excess_deduction > 0): ?>
                                    <tr>
                                        <td class="text-muted">Medical Excess</td>
                                        <td class="text-end"><?= number_format($sheet->medical_excess_deduction, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->labour_union > 0): ?>
                                    <tr>
                                        <td class="text-muted">Labour Union</td>
                                        <td class="text-end"><?= number_format($sheet->labour_union, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->penalty > 0): ?>
                                    <tr>
                                        <td class="text-muted">Penalty</td>
                                        <td class="text-end"><?= number_format($sheet->penalty, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->staff_loan_short_term > 0): ?>
                                    <tr>
                                        <td class="text-muted">Staff Loan (Short Term)</td>
                                        <td class="text-end"><?= number_format($sheet->staff_loan_short_term, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->staff_loan_long_term > 0): ?>
                                    <tr>
                                        <td class="text-muted">Staff Loan (Long Term)</td>
                                        <td class="text-end"><?= number_format($sheet->staff_loan_long_term, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->telephone_excess_deduction > 0): ?>
                                    <tr>
                                        <td class="text-muted">Telephone Excess</td>
                                        <td class="text-end"><?= number_format($sheet->telephone_excess_deduction, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->provident_fund_bank_balance_deduction > 0): ?>
                                    <tr>
                                        <td class="text-muted">Provident Fund Bank Balance</td>
                                        <td class="text-end"><?= number_format($sheet->provident_fund_bank_balance_deduction, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if ($sheet->other_deductions > 0): ?>
                                    <tr>
                                        <td class="text-muted">Other Deductions</td>
                                        <td class="text-end"><?= number_format($sheet->other_deductions, 2) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($deductions)): ?>
                                    <?php foreach ($deductions as $deduction): ?>
                                        <tr>
                                            <td class="text-muted"><?= esc($deduction->deduction_name) ?></td>
                                            <td class="text-end"><?= number_format($deduction->amount, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <tr class="border-top">
                                    <td class="fw-bold text-danger">Total Deductions</td>
                                    <td class="text-end fw-bold text-danger fs-5"><?= number_format($sheet->total_deductions, 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Net Pay Summary -->
            <div class="card border-0 shadow-sm mb-4 bg-success bg-opacity-10">
                <div class="card-body text-center py-4">
                    <i data-lucide="check-circle" class="text-success mb-3" style="width: 48px; height: 48px;"></i>
                    <div class="text-muted small mb-1">Net Pay</div>
                    <div class="display-4 fw-bold text-success"><?= number_format($sheet->net_pay, 2) ?></div>
                    <div class="text-muted small mt-2"><?= $period->getFormattedPeriodName() ?></div>
                </div>
            </div>

            <!-- Pension & Provident Fund Details -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="shield" class="me-2 text-info" style="width: 18px; height: 18px;"></i>
                        Pension & Provident Fund
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="mb-4">
                        <div class="text-muted small mb-2">Pension Contributions</div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Employee (<?= number_format($sheet->pension_employee_rate, 2) ?>%)</span>
                            <span class="fw-semibold"><?= number_format($sheet->pension_employee_amount, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Employer (<?= number_format($sheet->pension_employer_rate, 2) ?>%)</span>
                            <span class="fw-semibold"><?= number_format($sheet->pension_employer_amount, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                            <span class="fw-bold">Total Pension</span>
                            <span class="fw-bold text-primary"><?= number_format($sheet->pension_employee_amount + $sheet->pension_employer_amount, 2) ?></span>
                        </div>
                    </div>
                    
                    <div>
                        <div class="text-muted small mb-2">Provident Fund Contributions</div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Employee (<?= number_format($sheet->provident_fund_employee_share_percent, 2) ?>%)</span>
                            <span class="fw-semibold"><?= number_format($sheet->provident_fund_employee_share_amount, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Employer (<?= number_format($sheet->provident_fund_employer_share_percent, 2) ?>%)</span>
                            <span class="fw-semibold"><?= number_format($sheet->provident_fund_employer_share_amount, 2) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                            <span class="fw-bold">Total Deposited</span>
                            <span class="fw-bold text-primary"><?= number_format($sheet->provident_fund_total_deposited, 2) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="file-text" class="me-2 text-warning" style="width: 18px; height: 18px;"></i>
                        Tax Information
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Taxable Income</span>
                        <span class="fw-semibold"><?= number_format($sheet->taxable_income, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Taxable Income (with PF)</span>
                        <span class="fw-semibold"><?= number_format($sheet->taxable_income_with_provident_fund, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top">
                        <span class="fw-bold">Income Tax</span>
                        <span class="fw-bold text-warning"><?= number_format($sheet->income_tax, 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Status & Approval Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="check-square" class="me-2 text-success" style="width: 18px; height: 18px;"></i>
                        Status & Approval
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label text-muted small mb-1">Status</label>
                        <div>
                            <span class="badge <?= $sheet->getStatusBadgeClass() ?> rounded-pill"><?= esc($sheet->status) ?></span>
                        </div>
                        <div class="text-muted small mt-1"><?= $sheet->getStatusDescription() ?></div>
                    </div>
                    
                    <?php if ($sheet->prepared_at): ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Prepared At</label>
                            <div class="fw-medium"><?= date('M d, Y H:i', strtotime($sheet->prepared_at)) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($sheet->verified_at): ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Verified At</label>
                            <div class="fw-medium"><?= date('M d, Y H:i', strtotime($sheet->verified_at)) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($sheet->approved_at): ?>
                        <div class="mb-3">
                            <label class="form-label text-muted small mb-1">Approved At</label>
                            <div class="fw-medium"><?= date('M d, Y H:i', strtotime($sheet->approved_at)) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?= $this->endSection() ?>