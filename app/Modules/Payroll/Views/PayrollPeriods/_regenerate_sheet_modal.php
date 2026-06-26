<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-sm">
            <form
                id="regenerateForm"
                method="post"
                action="<?= $adminLink ?>regenerate-payroll-sheet/<?= esc($sheet->hash_id) ?>"
                hx-post="<?= $adminLink ?>regenerate-payroll-sheet/<?= esc($sheet->hash_id) ?>"
                hx-swap="none"
                data-disable-buttons="true"
                onsubmit="var els=this.querySelectorAll('button,input[type=submit],input[type=button]');for(var i=0;i<els.length;i++){els[i].disabled=true;}"
            >
                <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
                    <div>
                        <h5 class="modal-title d-flex align-items-center">
                            <span class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                <i data-lucide="refresh-cw" class="text-warning" style="width: 18px; height: 18px;"></i>
                            </span>
                            <span><?= lang('Payroll.regeneratePayrollSheetTitle') ?></span>
                        </h5>
                    </div>
                    <button id="regenerateCloseBtn" type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle" class="me-2" style="width: 18px; height: 18px;"></i>
                        <strong><?= lang('Payroll.warning') ?>:</strong> <?= lang('Payroll.regeneratePayrollSheetWarning') ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Employee Information -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold">
                                        <i data-lucide="user" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                                        <?= lang('Payroll.employeeInformation') ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-2">
                                                <small class="text-muted"><?= lang('Payroll.employeeCode') ?></small>
                                                <div class="fw-semibold"><?= esc($employee->employee_code) ?></div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted"><?= lang('Payroll.fullName') ?></small>
                                                <div class="fw-medium"><?= esc(trim(strtoupper($employee->first_name ?? '') . ' ' . strtoupper($employee->last_name ?? '') . ' ' . strtoupper($employee->grand_father_name ?? ''))) ?></div>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="mb-2">
                                                <small class="text-muted"><?= lang('Payroll.department') ?></small>
                                                <div class="fw-medium"><?= esc($employee->department ?? lang('Payroll.na')) ?></div>
                                            </div>
                                            <div class="mb-2">
                                                <small class="text-muted"><?= lang('Payroll.position') ?></small>
                                                <div class="fw-medium"><?= esc($employee->position ?? lang('Payroll.na')) ?></div>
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
                                        <?= lang('Payroll.earningsBreakdown') ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.basicSalary') ?></td>
                                                <td class="text-end fw-semibold"><?= number_format($sheet->basic_salary, 2) ?></td>
                                            </tr>
                                            <?php if (isset($sheet->absence_days) && $sheet->absence_days > 0): ?>
                                            <tr>
                                                <td class="text-muted">
                                                    <i data-lucide="user-x" class="me-1 text-danger" style="width: 14px; height: 14px;"></i>
                                                    <?= lang('Payroll.absenceDeduction') ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill ms-1"><?= $sheet->absence_days ?> <?= $sheet->absence_days > 1 ? lang('Payroll.days') : lang('Payroll.day') ?></span>
                                                </td>
                                                <td class="text-end text-danger fw-semibold">-<?= number_format($sheet->absence_deduction, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.overtimePay') ?></td>
                                                <td class="text-end fw-semibold"><?= number_format($sheet->overtime_pay, 2) ?></td>
                                            </tr>
                                            <?php if (!empty($benefits)): ?>
                                                <?php foreach ($benefits as $benefit): ?>
                                                    <tr>
                                                        <td class="text-muted"><?= esc($benefit->benefit_name) ?></td>
                                                        <td class="text-end fw-semibold"><?= number_format((float) ($benefit->amount ?? 0), 2) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <?php 
                                            $benefitsAmount = $sheet->gross_pay - ($sheet->basic_salary - $sheet->absence_deduction) - $sheet->overtime_pay - $sheet->pension_employer_amount;
                                            if ($benefitsAmount > 0): 
                                            ?>
                                            <tr class="border-top">
                                                <td class="text-muted fw-bold"><?= lang('Payroll.benefitsAllowances') ?></td>
                                                <td class="text-end fw-bold"><?= number_format($benefitsAmount, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr class="border-top">
                                                <td class="fw-bold text-success"><?= lang('Payroll.grossPay') ?></td>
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
                                    <div class="text-muted small mb-1"><?= lang('Payroll.currentNetPay') ?></div>
                                    <div class="display-6 fw-bold text-success"><?= number_format($sheet->net_pay, 2) ?></div>
                                    <div class="text-muted small mt-2"><?= esc($period->getFormattedPeriodName()) ?></div>
                                </div>
                            </div>
                            
                            <!-- Deductions Breakdown -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold">
                                        <i data-lucide="minus-circle" class="me-2 text-danger" style="width: 18px; height: 18px;"></i>
                                        <?= lang('Payroll.deductionsBreakdown') ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.pensionEmployee') ?></td>
                                                <td class="text-end"><?= number_format($sheet->pension_employee_amount, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.providentFundEmployee') ?></td>
                                                <td class="text-end"><?= number_format($sheet->provident_fund_employee_share_amount, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.incomeTaxAmount') ?></td>
                                                <td class="text-end"><?= number_format($sheet->income_tax, 2) ?></td>
                                            </tr>
                                            <?php if ($sheet->cost_sharing > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.costSharing') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->cost_sharing, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->life_insurance > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.lifeInsurance') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->life_insurance, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->medical_excess_deduction > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.medicalExcess') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->medical_excess_deduction, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->labour_union > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.labourUnion') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->labour_union, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->penalty > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.penalty') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->penalty, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->staff_loan_short_term > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.staffLoanShortTerm') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->staff_loan_short_term, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->staff_loan_long_term > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.staffLoanLongTerm') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->staff_loan_long_term, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->telephone_excess_deduction > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.telephoneExcess') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->telephone_excess_deduction, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->provident_fund_bank_balance_deduction > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.providentFundBankBalance') ?></td>
                                                    <td class="text-end"><?= number_format($sheet->provident_fund_bank_balance_deduction, 2) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php if ($sheet->other_deductions > 0): ?>
                                                <tr>
                                                    <td class="text-muted"><?= lang('Payroll.otherDeductions') ?></td>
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
                                                <td class="fw-bold text-danger"><?= lang('Payroll.totalDeductions') ?></td>
                                                <td class="text-end fw-bold text-danger"><?= number_format($sheet->total_deductions, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4 ">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button id="regenerateCancelBtn" type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Payroll.cancel') ?>
                    </button>
                    <button id="regenerateSubmitBtn" type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Payroll.save') ?>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</form>
</div>
</div>
</div> 

<style>
    #regenerateSubmitBtn[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    #regenerateSubmitBtn .htmx-indicator {
        display: none;
    }

    #regenerateSubmitBtn[disabled] .htmx-indicator,
    #regenerateSubmitBtn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}

document.addEventListener('htmx:beforeRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'regenerateForm') {
        return;
    }

    var btn = document.getElementById('regenerateSubmitBtn');
    if (btn) {
        btn.disabled = true;
    }

    var cancelBtn = document.getElementById('regenerateCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = true;
    }

    var closeBtn = document.getElementById('regenerateCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = true;
    }
});

document.addEventListener('htmx:afterRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'regenerateForm') {
        return;
    }

    if (ev.detail && ev.detail.xhr && ev.detail.xhr.getResponseHeader) {
        var redirectUrl = ev.detail.xhr.getResponseHeader('HX-Redirect');
        if (redirectUrl) {
            if (typeof closeModal === 'function') {
                closeModal();
            }
            window.location.href = redirectUrl;
            return;
        }
    }

    var btn = document.getElementById('regenerateSubmitBtn');
    if (btn) {
        btn.disabled = false;
    }

    var cancelBtn = document.getElementById('regenerateCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('regenerateCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }

    if (ev.detail && ev.detail.successful && typeof closeModal === 'function') {
        closeModal();
    }
});

document.addEventListener('htmx:responseError', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'regenerateForm') {
        return;
    }

    var btn = document.getElementById('regenerateSubmitBtn');
    if (btn) {
        btn.disabled = false;
    }

    var cancelBtn = document.getElementById('regenerateCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('regenerateCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }
});
</script>