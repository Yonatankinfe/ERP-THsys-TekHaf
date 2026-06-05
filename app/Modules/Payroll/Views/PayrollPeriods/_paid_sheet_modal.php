<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="paidForm" method="post" action="<?= $adminLink ?>update-sheet-status/<?= esc($sheet->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= lang('PayrollPeriods.markAsPaidTitle') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p><?= lang('PayrollPeriods.markAsPaidConfirm') ?> <strong><?= lang('PayrollPeriods.paid') ?></strong>?</p>
                    <div class="mt-3">
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.employee') ?>:</strong> <?= esc($sheet->employee_name ?? lang('PayrollPeriods.na')) ?></p>
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.grossPay') ?>:</strong> <?= number_format($sheet->gross_pay, 2) ?></p>
                        <p class="mb-1"><strong><?= lang('PayrollPeriods.netPay') ?>:</strong> <?= number_format($sheet->net_pay, 2) ?></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="status" value="Paid">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="submit" class="btn btn-success rounded-pill"><?= lang('PayrollPeriods.yesMarkAsPaid') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('PayrollPeriods.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>