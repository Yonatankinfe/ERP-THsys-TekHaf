<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
        <form id="rejectForm" method="post" action="<?= $adminLink . 'requestPendingEmployee/' . esc($training->hash_id) ?>">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="rejectModalLabel">Request</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <p>Are you sure you want to request this <?= $training->name ?> course for you department employees</p>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary rounded-pill">Yes, request</button>
              <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
            </div>
          </div>
      </form>
   </div>
</div>