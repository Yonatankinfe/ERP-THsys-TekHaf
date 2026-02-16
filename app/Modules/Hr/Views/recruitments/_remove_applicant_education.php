<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
    <form action="<?= $adminLink . 'removeApplicantEducation/' . esc($educationHistory['hash_id']) ?>" method="post">   
          <div class="modal-content">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="rejectModalLabel"><?= lang('Hr.delete') ?></h5>
              <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                 Are you sure you want to remove this education?
            </div>
            <div class="modal-footer border-0">
              <button type="submit" class="btn btn-danger rounded-pill "><?= lang('hr.delete') ?></button>
              <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
            </div>
          </div>
      </form>
   </div>
</div>