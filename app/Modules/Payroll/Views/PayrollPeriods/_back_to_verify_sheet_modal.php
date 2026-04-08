<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="backToVerifyForm" method="post" action="<?= $adminLink ?>update-sheet-status/<?= esc($sheet->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Back to Verify</h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to return this payroll sheet back to <strong>Verified</strong>?</p>
                    <div class="mt-3">
                        <p class="mb-1"><strong>Employee:</strong> <?= esc($sheet->employee_name ?? 'N/A') ?></p>
                        <p class="mb-1"><strong>Gross pay:</strong> <?= number_format((float) ($sheet->gross_pay ?? 0), 2) ?></p>
                        <p class="mb-1"><strong>Net pay:</strong> <?= number_format((float) ($sheet->net_pay ?? 0), 2) ?></p>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" name="status" value="Verified">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <button type="submit" class="btn btn-primary rounded-pill">Yes, Back to Verify</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
