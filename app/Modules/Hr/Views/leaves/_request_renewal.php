<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
       <form id="approvalForm" method="post" action="<?= $adminLink . 'requestRenewalBalance/' . esc($leaveBalance->hash_id) ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel"><?= lang('Departments.approve') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Departments.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want  to request renewal for this <?= $leaveBalance->current_balance ?> ?</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Departments.approve') ?></button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
        </div>
      </div>
    </form>
</div>