<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl">
        <form id="regenerateForm" method="post" action="<?= $adminLink ?>regenerate-payroll-sheet/<?= esc($sheet->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header bg-warning bg-opacity-10">
                    <h5 class="modal-title">
                        <i data-lucide="refresh-cw" class="me-2" style="width: 20px; height: 20px;"></i>
                        Regenerate Payroll Sheet
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle" class="me-2" style="width: 18px; height: 18px;"></i>
                        <strong>Warning:</strong> Regenerating this payroll sheet will recalculate all values based on current employee data, work entries, benefits, and deductions. This action cannot be undone.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Employee Information -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold">
                                        <i data-lucide="user" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                                        Employee Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-2">
                                                <small class="text-muted">Employee Code</small>
                                                <div class="fw-semibold"><?= esc($employee->employee_code) ?></div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted">Full Name</small>
                                                <div class="fw-medium"><?= esc(trim(($employee->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->grand_father_name ?? ''))) ?></div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-2">
                                                <small class="text-muted">Department</small>
                                                <div class="fw-medium"><?= esc($employee->department ?? 'N/A') ?></div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted">Position</small>
                                                <div class="fw-medium"><?= esc($employee->position ?? 'N/A') ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Earnings Breakdown -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold">
                                        <i data-lucide="dollar-sign" class="me-2 text-success" style="width: 18px; height: 18px;"></i>
                                        Earnings Breakdown
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted">Basic Salary</td>
                                                <td class="text-end fw-semibold"><?= number_format($sheet->basic_salary, 2) ?></td>
                                            </tr>
                                            <?php if (isset($sheet->absence_days) && $sheet->absence_days > 0): ?>
                                            <tr>
                                                <td class="text-muted">
                                                    <i data-lucide="user-x" class="me-1 text-danger" style="width: 14px; height: 14px;"></i>
                                                    Absence Deduction
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill ms-1"><?= $sheet->absence_days ?> day<?= $sheet->absence_days > 1 ? 's' : '' ?></span>
                                                </td>
                                                <td class="text-end text-danger fw-semibold">-<?= number_format($sheet->absence_deduction, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td class="text-muted">Overtime Pay</td>
                                                <td class="text-end fw-semibold"><?= number_format($sheet->overtime_pay, 2) ?></td>
                                            </tr>
                                            <?php 
                                            $benefitsAmount = $sheet->gross_pay - $sheet->basic_salary - $sheet->overtime_pay;
                                            if ($benefitsAmount > 0): 
                                            ?>
                                            <tr>
                                                <td class="text-muted">Benefits/Allowances</td>
                                                <td class="text-end fw-semibold"><?= number_format($benefitsAmount, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr class="border-top">
                                                <td class="fw-bold text-success">Gross Pay</td>
                                                <td class="text-end fw-bold text-success"><?= number_format($sheet->gross_pay, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Net Pay Summary -->
                            <div class="card border-0 shadow-sm mb-3 bg-success bg-opacity-10">
                                <div class="card-body text-center py-4">
                                    <i data-lucide="check-circle" class="text-success mb-2" style="width: 40px; height: 40px;"></i>
                                    <div class="text-muted small mb-1">Current Net Pay</div>
                                    <div class="display-6 fw-bold text-success"><?= number_format($sheet->net_pay, 2) ?></div>
                                    <div class="text-muted small mt-2"><?= esc($period->getFormattedPeriodName()) ?></div>
                                </div>
                            </div>
                            
                            <!-- Deductions Breakdown -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold">
                                        <i data-lucide="minus-circle" class="me-2 text-danger" style="width: 18px; height: 18px;"></i>
                                        Deductions Breakdown
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless mb-0">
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
                                                <td class="text-end fw-bold text-danger"><?= number_format($sheet->total_deductions, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i data-lucide="refresh-cw" class="me-1" style="width: 16px; height: 16px;"></i>
                        Confirm Regenerate
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}
</script>