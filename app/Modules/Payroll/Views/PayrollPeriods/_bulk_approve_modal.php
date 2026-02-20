<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="bulkApproveForm" method="post" action="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('PayrollPeriods.bulkApproveTitle') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p><?= str_replace([':count', ':status'], [esc($count), lang('Payroll.approved')], lang('PayrollPeriods.bulkUpdateConfirm')) ?></p>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" name="status" value="Approved">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <?php foreach ($sheetIds as $id): ?>
                        <input type="hidden" name="sheet_ids[]" value="<?= esc($id) ?>">
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-success rounded-pill"><?= lang('PayrollPeriods.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>