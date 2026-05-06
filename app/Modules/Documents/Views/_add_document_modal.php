<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form id="documents-add-form" action="<?= url_to('documents-add') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Company.addDocument') ?></h5>
                       <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.documentTitle') ?></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.documentType') ?></label>
                            <select name="document_type_id" class="form-select" required>
                                <option value=""><?= lang('Company.selectType') ?></option>
                                <?php if (isset($documentTypes) && is_array($documentTypes)) : ?>
                                    <?php foreach ($documentTypes as $type) : ?>
                                        <option value="<?= esc($type->id) ?>"><?= esc($type->name) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('DocumentType.description') ?></label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.file') ?></label>
                            <input type="file" name="document_file" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Company.addDocument') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
            <style>
                #documents-add-form.documents-add-form--submitting .modal-body {
                    pointer-events: none;
                    opacity: 0.65;
                }
            </style>
            <script>
                (function () {
                    var form = document.getElementById('documents-add-form');
                    if (!form) {
                        return;
                    }

                    form.addEventListener('submit', function () {
                        form.classList.add('documents-add-form--submitting');

                        var buttons = form.querySelectorAll('button');
                        buttons.forEach(function (button) {
                            button.disabled = true;
                        });
                    });
                })();
            </script>
        </form>
    </div>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
