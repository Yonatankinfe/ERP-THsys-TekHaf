<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog ">
        <form id="documents-approve-form" action="<?= url_to('documents-approve', esc($document->hash_id)) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="return_url" value="<?= esc($returnUrl ?? current_url()) ?>">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('DocumentType.approve') ?> Document</h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p><?= lang('Company.areYouSure') ?? 'Are you sure you want to approve this document?' ?></p>
                    <?php if (! empty($document->title)) : ?>
                        <p class="mt-2 mb-0"><strong><?= esc($document->title) ?></strong></p>
                    <?php endif ?>
                    <?php if (! empty($document->document_number)) : ?>
                        <p class="mb-0 text-muted">Document No: <?= esc($document->document_number) ?></p>
                    <?php endif ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-success rounded-pill"><?= lang('DocumentType.approve') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('documents-approve-form');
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
