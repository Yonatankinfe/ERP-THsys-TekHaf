<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-dialog-centered">
       <form id="approvalForm" method="post" action="<?= $adminLink . 'requestRenewalBalance/' . esc($leaveBalance->hash_id) ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel"><?= lang('Hr.approve') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want  to request renewal for this <?= $leaveBalance->current_balance ?> ?</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.approve') ?></button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
        </div>
      </div>
    </form>
</div>