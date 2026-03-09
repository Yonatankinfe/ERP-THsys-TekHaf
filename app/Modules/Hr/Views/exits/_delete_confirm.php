<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <form
            action="<?= $adminLink . 'delete/' . esc($exit['id']) ?>"
            method="post"
            hx-post="<?= $adminLink . 'delete/' . esc($exit['id']) ?>"
            hx-target="#modals-container"
            hx-swap="none">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.delete') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.cancel') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p><?= lang('Hr.confirmDelete') ?></p>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <?= lang('Hr.delete') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
