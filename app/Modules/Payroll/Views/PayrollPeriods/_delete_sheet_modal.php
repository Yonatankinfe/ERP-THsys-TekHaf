<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form
            id="deletePayrollSheetForm"
            hx-post="<?= $adminLink ?>delete-payroll-sheet/<?= esc($sheet->hash_id) ?>"
            hx-swap="none"
        >
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('PayrollPeriods.deletePayrollSheetTitle') ?></h5>
                    <div class="text-muted small">
                        <?= esc($period->getFormattedPeriodName()) ?>
                    </div>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i data-lucide="alert-triangle" class="me-2" style="width: 18px; height: 18px;"></i>
                        <strong><?= lang('Payroll.warning') ?>:</strong> This will permanently delete this payroll sheet.
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="text-muted small"><?= lang('PayrollPeriods.employee') ?></div>
                                    <div class="fw-semibold"><?= esc($employeeName) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small"><?= lang('PayrollPeriods.status') ?></div>
                                    <div><span class="badge <?= $sheet->getStatusBadgeClass() ?> rounded-pill"><?= esc($sheet->status) ?></span></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small"><?= lang('PayrollPeriods.basicSalary') ?></div>
                                    <div class="fw-semibold"><?= number_format((float) ($sheet->basic_salary ?? 0), 2) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="text-muted small"><?= lang('PayrollPeriods.netPay') ?></div>
                                    <div class="fw-semibold"><?= number_format((float) ($sheet->net_pay ?? 0), 2) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('PayrollPeriods.delete') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Branches.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
