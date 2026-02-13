<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="rejectForm" method="post" action="<?= $adminLink . 'approveRenewalRequest/' . esc($leaveBalance->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.approve') ?></h5>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
                </div>
                <div class="modal-body">
                    <p><?= lang('Hr.approvalLeaveRenewalConfirm') ?>test</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.approve') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>