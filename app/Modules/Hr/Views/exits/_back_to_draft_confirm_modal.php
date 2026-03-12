<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <form
            method="post"
            action="<?= $adminLink . 'back-to-draft/' . (int) ($exit['id'] ?? 0) ?>"
            hx-post="<?= $adminLink . 'back-to-draft/' . (int) ($exit['id'] ?? 0) ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.backToDraft') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0 text-muted">
                        <?= lang('Hr.backToDraftConfirmText') ?>
                    </p>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Hr.confirm') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
