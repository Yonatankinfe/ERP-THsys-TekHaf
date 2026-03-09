<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog  modal-md">
        <form
            method="post"
            action="<?= $adminLink . 'clearance/templates/delete/' . (int) ($template['id'] ?? 0) ?>"
            hx-post="<?= $adminLink . 'clearance/templates/delete/' . (int) ($template['id'] ?? 0) ?>"
            hx-target="#modals-container"
            hx-swap="none">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.delete') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Hr.cancel') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p>Delete this template?</p>
                    <div class="small text-muted">
                        <?= esc($template['item_type'] ?? '') ?>
                        -
                        <?= esc($template['label'] ?? '') ?>
                    </div>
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
