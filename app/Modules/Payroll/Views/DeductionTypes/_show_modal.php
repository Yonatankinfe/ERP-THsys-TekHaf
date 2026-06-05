<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= esc($deductionType->name) ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('DeductionTypes.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                            <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.name') ?></dt>
                            <dd class="col-sm-7"><strong><?= esc($deductionType->name) ?></strong></dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.calculationMethod') ?></dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-info"><?= esc($deductionType->calculation_method) ?></span>
                            </dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.status') ?></dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-<?= $deductionType->status === 'Active' ? 'success' : 'danger' ?>">
                                    <?= esc($deductionType->status) ?>
                                </span>
                            </dd>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="row mb-0">
                            <?php if ($deductionType->calculation_method === 'Percentage'): ?>
                                <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.rate') ?></dt>
                                <dd class="col-sm-7">
                                    <?= $deductionType->rate ? number_format($deductionType->rate, 2) . '%' : lang('DeductionTypes.notAvailable') ?>
                                </dd>
                            <?php elseif ($deductionType->calculation_method === 'Fixed'): ?>
                                <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.fixedAmount') ?></dt>
                                <dd class="col-sm-7">
                                    <?= $deductionType->fixed_amount ? number_format($deductionType->fixed_amount, 2) . ' ETB' : lang('DeductionTypes.notAvailable') ?>
                                </dd>
                            <?php endif; ?>

                            <dt class="col-sm-5 fw-bold"><?= lang('DeductionTypes.createdAt') ?></dt>
                            <dd class="col-sm-7">
                                <?= $deductionType->created_at ? $deductionType->created_at->humanize() : lang('DeductionTypes.notAvailable') ?>
                            </dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.updatedAt') ?></dt>
                            <dd class="col-sm-7">
                                <?= $deductionType->updated_at ? $deductionType->updated_at->humanize() : lang('DeductionTypes.notAvailable') ?>
                            </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button
                    type="button"
                    class="btn btn-outline-secondary rounded-pill px-4"
                    data-bs-dismiss="modal"
                    onclick="closeModal()"
                >
                    <?= lang('DeductionTypes.cancel') ?>
                </button>
            </div>
        </div>
    </div>
</div>
