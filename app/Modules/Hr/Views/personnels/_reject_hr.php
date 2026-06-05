<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
<div class="modal-dialog">
    <form id="rejectForm" method="post" action="<?= $adminLink . 'rejectedbyHR/' . esc($personnel->hash_id) ?>">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.reject') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body border-0">
                <div class="mb-3">
                    <label for="hr_comments" class="form-label"><?= lang('Hr.comment') ?></label>
                    <textarea class="form-control md-3" id="hr_comments" name="hr_comments" required></textarea>
                </div>
            </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-outline-danger rounded-pill"><?= lang('Hr.reject') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
    </form>
</div> 