<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
    <form id="backtodraftform" method="post" action="<?= $adminLink . 'backtodraft/' . esc($leave->hash_id) ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rejectModalLabel"><?= lang('Departments.backToDraft') ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Departments.close') ?>"onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="comment_back-to-draft" class="form-label"><?= lang('Departments.comment') ?></label>
              <textarea class="form-control md-3" id="comment_back-to-draft" name="comment_back-to-draft" required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Departments.backToDraft') ?></button>
            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
          </div>
        </div>
      </form>
  </div>
</div>
