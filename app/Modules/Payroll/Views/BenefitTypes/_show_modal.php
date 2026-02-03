<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= esc($benefitType->name) ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('BenefitTypes.close') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.name') ?></dt>
                            <dd class="col-sm-7"><strong><?= esc($benefitType->name) ?></strong></dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.calculationMethod') ?></dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-info"><?= esc($benefitType->calculation_method) ?></span>
                            </dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.isTaxable') ?></dt>
                            <dd class="col-sm-7">
                                <?php if ($benefitType->is_taxable): ?>
                                    <span class="badge bg-warning"><?= lang('BenefitTypes.yes') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= lang('BenefitTypes.no') ?></span>
                                <?php endif; ?>
                            </dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.status') ?></dt>
                            <dd class="col-sm-7">
                                <span class="badge bg-<?= $benefitType->status === 'Active' ? 'success' : 'danger' ?>">
                                    <?= esc($benefitType->status) ?>
                                </span>
                            </dd>
                                </dl>
                            </div>
                            <div class="col-md-6">
                                <dl class="row mb-0">
                            <?php if ($benefitType->calculation_method === 'Percentage'): ?>
                                <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.percentageRate') ?></dt>
                                <dd class="col-sm-7">
                                    <?= $benefitType->percentage_rate ? number_format($benefitType->percentage_rate, 2) . '%' : 'N/A' ?>
                                </dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.percentageBase') ?></dt>
                                <dd class="col-sm-7">
                                    <?= esc($benefitType->percentage_base) ?: 'N/A' ?>
                                </dd>
                            <?php elseif ($benefitType->calculation_method === 'Fixed'): ?>
                                <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.defaultAmount') ?></dt>
                                <dd class="col-sm-7">
                                    <?= $benefitType->default_amount ? number_format($benefitType->default_amount, 2) . ' ETB' : 'N/A' ?>
                                </dd>
                            <?php endif; ?>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.createdAt') ?></dt>
                            <dd class="col-sm-7">
                                <?= $benefitType->created_at ? $benefitType->created_at->humanize() : 'N/A' ?>
                            </dd>

                            <dt class="col-sm-5 fw-bold"><?= lang('BenefitTypes.updatedAt') ?></dt>
                            <dd class="col-sm-7">
                                <?= $benefitType->updated_at ? $benefitType->updated_at->humanize() : 'N/A' ?>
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
                    <?= lang('BenefitTypes.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>
