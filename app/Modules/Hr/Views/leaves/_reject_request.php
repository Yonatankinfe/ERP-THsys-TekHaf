<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
    <form id="rejectForm" method="post" action="<?= $adminLink . 'rejectRenewalRequest/' . esc($leaveBalance->hash_id) ?>">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.reject') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <p><?= lang('Leaves.rejectLeaveRenewalConfirm') ?></p>
            </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('Hr.reject') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
    </form>
</div>