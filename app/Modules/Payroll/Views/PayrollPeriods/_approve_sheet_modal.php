<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="approveForm" method="post" action="<?= $adminLink ?>update-sheet-status/<?= esc($sheet->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Payroll Sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to mark this payroll sheet as <strong>Approved</strong>?</p>
                    <div class="mt-3">
                        <p class="mb-1"><strong>Employee:</strong> <?= esc($sheet->employee_name ?? 'N/A') ?></p>
                        <p class="mb-1"><strong>Gross Pay:</strong> <?= number_format($sheet->gross_pay, 2) ?></p>
                        <p class="mb-1"><strong>Net Pay:</strong> <?= number_format($sheet->net_pay, 2) ?></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="status" value="Approved">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="submit" class="btn btn-success rounded-pill">Yes, Approve</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>