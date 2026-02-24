<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="approveForm" method="post" action="<?= $adminLink ?>update-sheet-status/<?= esc($sheet->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= lang('PayrollPeriods.approvePayrollSheetTitle') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p><?= lang('PayrollPeriods.approvePayrollSheetConfirm') ?> <strong><?= lang('Payroll.approved') ?></strong>?</p>
                    <div class="mt-3">
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.employee') ?>:</strong> <?= esc($sheet->employee_name ?? lang('PayrollPeriods.na')) ?></p>
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.grossPay') ?>:</strong> <?= number_format((float) ($sheet->gross_pay ?? 0), 2) ?></p>
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.netPay') ?>:</strong> <?= number_format((float) ($sheet->net_pay ?? 0), 2) ?></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="status" value="Approved">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="submit" class="btn btn-success rounded-pill"><?= lang('PayrollPeriods.yesApprove') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>