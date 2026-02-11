<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="documents-edit-form" action="<?= url_to('documents-update', esc($document->hash_id)) ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Edit Document</h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                                <div class="row ">

                    <div class="row  mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Title</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="<?= set_value('title', $document->title) ?>"
                            >
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea
                                name="description"
                                rows="3"
                                class="form-control"
                            ><?= set_value('description', $document->description) ?></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Type</label>
                            <select name="document_type_id" class="form-select">
                                <option value="">Select type</option>
                                <?php if (! empty($documentTypes)) : ?>
                                    <?php foreach ($documentTypes as $type) : ?>
                                        <option
                                            value="<?= esc($type->id) ?>"
                                            <?= (int) set_value('document_type_id', $document->document_type_id) === (int) $type->id ? 'selected' : '' ?>
                                        >
                                            <?= esc($type->name) ?>
                                        </option>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </select>
                        </div>
                    </div>

                    <!-- <div class="row  mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Owner</label>
                            <input
                                type="text"
                                class="form-control"
                                value="<?= esc($document->document_types) ?><?php if (! empty($document->type_id)) : ?> (#<?= esc($document->type_id) ?>)<?php endif ?>"
                                disabled
                            >
                        </div>
                    </div> -->

                    <div class="row  mb-3">
                        <div class="col-md-12">
                            <label class="form-label">Uploaded at</label>
                            <input
                                type="text"
                                class="form-control"
                                value="<?= esc($document->uploaded_at) ?>"
                                disabled
                            >
                        </div>
                    </div>

                    <?php if (! empty($document->path)) : ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Current file</label>
                                <div>
                                    <a
                                        href="<?= esc(base_url($document->path)) ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-secondary"
                                    >
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                     </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill">Save Changes</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function closeModal() {
        const modal = document.getElementById('modal');
        const backdrop = document.getElementById('modal-backdrop');
        if (modal) modal.remove();
        if (backdrop) backdrop.remove();
    }

    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>

<script>
    (function () {
        var form = document.getElementById('documents-edit-form');
        if (!form) {
            return;
        }

        form.addEventListener('submit', function () {
            try {
                var submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                }

                form.querySelectorAll('button').forEach(function (btn) {
                    btn.disabled = true;
                });
            } catch (e) {
                // ignore
            }
        });
    })();
</script>
