<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <form action="<?= site_url(ADMIN_AREA . '/settings/company/documents/remove/' . esc($document->hash_id)) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="rejectModalLabel">Delete Document</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                 Are you sure you want to delete this document?
                 <p class="mt-2 mb-0"><strong><?= esc($document->title ?? $document->document_number) ?></strong></p>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-danger rounded-pill">Delete</button>
              <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
            </div>
        </div>
      </form>
   </div>
</div>
