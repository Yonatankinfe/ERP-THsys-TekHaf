<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
    <form id="backtodraftform" method="post" action="<?= $adminLink . 'backtodraft/' . esc($leave->hash_id) ?>">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.backToDraft') ?></h5>
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="comment_back-to-draft" class="form-label"><?= lang('Hr.comment') ?></label>
              <textarea class="form-control md-3" id="comment_back-to-draft" name="comment_back-to-draft" required></textarea>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.backToDraft') ?></button>
            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
          </div>
        </div>
      </form>
  </div>
</div>
