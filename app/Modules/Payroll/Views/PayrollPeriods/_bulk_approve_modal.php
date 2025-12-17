<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="bulkApproveForm" method="post" action="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Payroll Sheets</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to mark <strong><?= $count ?> payroll sheet(s)</strong> as <strong>Approved</strong>?</p>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="status" value="Approved">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <?php foreach ($sheetIds as $id): ?>
                        <input type="hidden" name="sheet_ids[]" value="<?= esc($id) ?>">
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-success rounded-pill">Yes, Approve</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>