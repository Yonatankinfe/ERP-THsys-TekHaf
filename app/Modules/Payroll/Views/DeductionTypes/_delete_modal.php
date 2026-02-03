<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= lang('DeductionTypes.delete') ?> <?= esc($deductionType->name) ?>?
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('DeductionTypes.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">
                    <?= lang('DeductionTypes.confirmDelete') ?>
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                    <li><strong><?= lang('DeductionTypes.name') ?>:</strong> <?= esc($deductionType->name) ?></li>
                    <li><strong><?= lang('DeductionTypes.status') ?>:</strong> <?= esc($deductionType->status) ?></li>
                </ul>
            </div>
            <div class="modal-footer border-0">
                <button
                    type="button"
                    class="btn btn-light rounded-pill"
                    data-bs-dismiss="modal"
                    onclick="closeModal()"
                >
                    <?= lang('DeductionTypes.cancel') ?>
                </button>
                <form action="<?= $adminLink . 'delete/' . $deductionType->hash_id ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <?= lang('DeductionTypes.delete') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
