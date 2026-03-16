<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog border-0">
    <div id="modal-response"></div>
    <form action="<?= $adminLink . 'RemovePersonalGuarantor/'.esc($document->hash_id) ?>" method="post">
          <div class="modal-content">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.delete') ?></h5>
            <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                 Are you sure you want to remove this personal guarantor document?
            </div>
            <div class="modal-footer border-0">
              <button type="submit" class="btn btn-danger rounded-pill"><?= lang('Hr.delete') ?></button>
              <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
            </div>
          </div>
      </form>
   </div>
</div>

