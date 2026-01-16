<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= site_url(ADMIN_AREA . '/settings/documents/documentTypeRemove/' . esc($documentType->hash_id)) ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('DocumentType.delete') ?> <?= lang('DocumentType.documentType') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this document type?</p>
                    <p class="mt-2 mb-0"><strong><?= esc($documentType->name) ?></strong></p>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill"><?= lang('DocumentType.delete') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
