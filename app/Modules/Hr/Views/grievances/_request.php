<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
<div class="modal-dialog border-0 ">
  <form id="rejectForm" method="post" action="<?= $adminLink . 'sendCaseToHr/' . esc($grievance->hash_id) ?>">
    <div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.request') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to send this grievance case?
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-primary rounded-pill" id="confirmApprovalBtn" onclick="document.getElementById('rejectForm').submit()">Yes, send</button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
