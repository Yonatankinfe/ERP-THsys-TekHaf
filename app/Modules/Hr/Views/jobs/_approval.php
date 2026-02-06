<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
        <form id="rejectForm" method="post" action="<?= $adminLink . 'approve/' . esc($job->hash_id) ?>">
            <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.PublishJob') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to publish this job ?
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-primary rounded-pill" id="confirmApprovalBtn" onclick="document.getElementById('rejectForm').submit()">Yes, publish</button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                    </div>
                </div>
        </form>
    </div>
</div>