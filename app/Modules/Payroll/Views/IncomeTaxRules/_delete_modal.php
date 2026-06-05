<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= lang('IncomeTaxRules.delete') ?> <?= $incomeTaxRule->getIncomeRange() ?>?
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('IncomeTaxRules.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">
                    <?= lang('IncomeTaxRules.confirmDelete') ?>
                </p>
                <ul class="list-unstyled small text-muted mb-0">
                    <li>
                        <strong><?= lang('IncomeTaxRules.range') ?>:</strong>
                        <?= $incomeTaxRule->getIncomeRange() ?>
                    </li>
                    <li>
                        <strong><?= lang('IncomeTaxRules.taxRate') ?>:</strong>
                        <?= $incomeTaxRule->getFormattedTaxRate() ?>
                    </li>
                    <li>
                        <strong><?= lang('IncomeTaxRules.fixedDeduction') ?>:</strong>
                        <?= $incomeTaxRule->getFormattedFixedDeduction() ?>
                    </li>
                </ul>
            </div>
            <div class="modal-footer border-0">
                <button
                    type="button"
                    class="btn btn-light rounded-pill"
                    data-bs-dismiss="modal"
                    onclick="closeModal()"
                >
                    <?= lang('IncomeTaxRules.cancel') ?>
                </button>
                <form action="<?= $adminLink . 'delete/' . $incomeTaxRule->hash_id ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <?= lang('IncomeTaxRules.delete') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
