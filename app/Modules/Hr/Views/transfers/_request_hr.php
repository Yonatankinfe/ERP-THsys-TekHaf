<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
<div class="modal-dialog">
  <form id="rejectForm" method="post" action="<?= $adminLink . 'requestHR/' . esc($transfer->hash_id) ?>">
    <div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
            <div class="modal-dialog border-0">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.requestApproval') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                    </div>
                    <div class="modal-body border-0">
                        Are you sure you want to request approval for this transfer request ?
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-primary rounded-pill" id="confirmApprovalBtn" onclick="document.getElementById('rejectForm').submit()"><?= lang('Hr.yesRequest') ?></button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
