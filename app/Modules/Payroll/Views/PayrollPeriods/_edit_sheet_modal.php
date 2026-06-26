<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-sm">
            <form
                id="editPayrollSheetForm"
                hx-post="<?= $adminLink ?>update-payroll-sheet/<?= esc($sheet->hash_id) ?>"
                hx-swap="none"
                data-disable-buttons="true"
                onsubmit="var els=this.querySelectorAll('button,input[type=submit],input[type=button]');for(var i=0;i<els.length;i++){els[i].disabled=true;}"
            >
                <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
                    <div>
                        <h5 class="modal-title d-flex align-items-center">
                            <span class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                <i data-lucide="pencil" class="text-primary" style="width: 18px; height: 18px;"></i>
                            </span>
                            <span><?= lang('Bonfire.edit') ?> <?= lang('Payroll.payrollSheet') ?></span>
                        </h5>
                        <div class="text-muted small mt-1">
                            <?= esc($period->getFormattedPeriodName()) ?>
                        </div>
                        <div class="text-primary fw-semibold mt-1">
                            <i data-lucide="user" class="inline-block" style="width: 14px; height: 14px;"></i>
                            <?= esc($user ? ($user->first_name . ' ' . $user->last_name) : 'Employee') ?>
                        </div>
                    </div>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold"><?= lang('Payroll.earningsBreakdown') ?></h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Commission &amp; Incentive</label>
                                        <input type="number" step="0.01" min="0" class="form-control" name="commission_and_incentive" value="<?= esc($sheet->commission_and_incentive ?? 0) ?>">
                                        <div class="form-text text-muted small">Affects gross pay and net pay.</div>
                                    </div>

                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.basicSalary') ?></td>
                                                <td class="text-end fw-semibold"><?= number_format((float) $sheet->basic_salary, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.overtimePay') ?></td>
                                                <td class="text-end fw-semibold"><?= number_format((float) $sheet->overtime_pay, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.grossPay') ?></td>
                                                <td class="text-end fw-semibold"><?= number_format((float) $sheet->gross_pay, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-semibold"><?= lang('Payroll.deductionsBreakdown') ?></h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold"><?= lang('Payroll.otherDeductions') ?></label>
                                        <input type="number" step="0.01" min="0" class="form-control" name="other_deductions" value="<?= esc($sheet->other_deductions ?? 0) ?>">
                                        <div class="form-text text-muted small">Affects total deductions and net pay.</div>
                                    </div>

                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td class="text-muted"><?= lang('Payroll.totalDeductions') ?></td>
                                                <td class="text-end fw-semibold text-danger"><?= number_format((float) $sheet->total_deductions, 2) ?></td>
                                            </tr>
                                            <tr class="border-top">
                                                <td class="fw-bold"><?= lang('Payroll.netPay') ?></td>
                                                <td class="text-end fw-bold text-success"><?= number_format((float) $sheet->net_pay, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Payroll.cancel') ?>
                    </button>
                    <button id="editPayrollSheetSubmitBtn" type="submit" class="btn btn-primary rounded-pill">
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

<style>
    #editPayrollSheetSubmitBtn[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    #editPayrollSheetSubmitBtn .htmx-indicator {
        display: none;
    }

    #editPayrollSheetSubmitBtn[disabled] .htmx-indicator,
    #editPayrollSheetSubmitBtn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}

document.addEventListener('htmx:beforeRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'editPayrollSheetForm') {
        return;
    }

    var btn = document.getElementById('editPayrollSheetSubmitBtn');
    if (btn) {
        btn.disabled = true;
    }
});

document.addEventListener('htmx:afterRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'editPayrollSheetForm') {
        return;
    }

    if (ev.detail && ev.detail.xhr && ev.detail.xhr.getResponseHeader) {
        var redirectUrl = ev.detail.xhr.getResponseHeader('HX-Redirect');
        if (redirectUrl) {
            return;
        }
    }

    var btn = document.getElementById('editPayrollSheetSubmitBtn');
    if (btn) {
        btn.disabled = false;
    }
});

document.addEventListener('htmx:responseError', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'editPayrollSheetForm') {
        return;
    }

    var btn = document.getElementById('editPayrollSheetSubmitBtn');
    if (btn) {
        btn.disabled = false;
    }
});
</script>
