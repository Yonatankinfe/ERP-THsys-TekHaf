<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog scrollable-modal-dialog border-0">
    <form id="backtodraftform" method="post" action="<?= $adminLink . 'appeal/' . esc($grievance->hash_id) ?>">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.appeal') ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>"onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="rejectComment" class="form-label"><?= lang('Hr.comment') ?></label>
              <textarea class="form-control md-3" id="comment" name="comment_back-to-draft" required></textarea>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.appeal') ?></button>
            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
          </div>
        </div>
      </form>
  </div>
</div>
