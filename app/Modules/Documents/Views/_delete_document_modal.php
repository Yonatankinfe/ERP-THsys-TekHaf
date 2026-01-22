<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= site_url(ADMIN_AREA . '/documents/delete/' . esc($document->hash_id)) ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Delete Document</h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this document?</p>
                    <?php if (! empty($document->title)) : ?>
                        <p class="mt-2 mb-0"><strong><?= esc($document->title) ?></strong></p>
                    <?php endif ?>
                    <?php if (! empty($document->document_number)) : ?>
                        <p class="mb-0 text-muted">Document No: <?= esc($document->document_number) ?></p>
                    <?php endif ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill">Delete</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
