<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="approvalForm" method="post" action="<?= $adminLink . 'approve/' . esc($department->hash_id) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="approveModalLabel"><?= lang('Departments.approve') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Departments.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body border-0">
                    <div class="mb-3">
                        <label for="approvalComment" class="form-label"><?= lang('Departments.comment') ?></label>
                        <textarea  class="form-control md-3" id="approvalComment" name="comment"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Departments.approve') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
                </div>
            </div>
        </form>
</div>