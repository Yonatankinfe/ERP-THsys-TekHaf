<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form action="<?= site_url(ADMIN_AREA . '/settings/company/documents/edit/' . esc($document->hash_id)) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Company.editDocument') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.documentTitle') ?></label>
                            <input type="text" name="title" class="form-control" value="<?= esc($document->title) ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.documentType') ?></label>
                            <select name="document_type_id" class="form-select" required>
                                <option value=""><?= lang('Company.selectType') ?></option>
                                <?php if (isset($documenTypes) && is_array($documenTypes)) : ?>
                                    <?php foreach ($documenTypes as $documentType) : ?>
                                        <option value="<?= esc($documentType->id) ?>" <?= (int) $documentType->id === (int) $document->document_type_id ? 'selected' : '' ?>>
                                            <?= esc($documentType->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.file') ?></label>
                            <input type="file" name="document_file" class="form-control">
                            <small class="text-muted"><?= lang('Company.keepCurrentFile') ?></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Company.saveChanges') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>