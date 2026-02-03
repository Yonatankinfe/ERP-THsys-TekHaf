<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= lang('IncomeTaxRules.taxBracket') ?>: <?= $incomeTaxRule->getIncomeRange() ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('IncomeTaxRules.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4 border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.minAmount') ?></dt>
                                            <dd class="col-sm-7"><?= $incomeTaxRule->getFormattedMinAmount() ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.maxAmount') ?></dt>
                                            <dd class="col-sm-7"><?= $incomeTaxRule->getFormattedMaxAmount() ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.range') ?></dt>
                                            <dd class="col-sm-7"><strong><?= $incomeTaxRule->getIncomeRange() ?></strong></dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-6">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.taxRate') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-info fs-6"><?= $incomeTaxRule->getFormattedTaxRate() ?></span>
                                            </dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.fixedDeduction') ?></dt>
                                            <dd class="col-sm-7"><?= $incomeTaxRule->getFormattedFixedDeduction() ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('IncomeTaxRules.effectiveDate') ?></dt>
                                            <dd class="col-sm-7"><?= $incomeTaxRule->effective_date->format('M d, Y') ?></dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="card h-100 border-0 shadow-sm rounded-3">
                            <div class="card-header bg-white border-0 pb-0 px-4 pt-3">
                                <h6 class="card-title mb-0 fw-semibold">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <?= lang('IncomeTaxRules.ruleInformation') ?>
                                </h6>
                            </div>
                            <div class="card-body px-4 pb-4 pt-3">
                                <dl class="row mb-0">
                                    <dt class="col-sm-6"><?= lang('IncomeTaxRules.createdAt') ?></dt>
                                    <dd class="col-sm-6"><?= $incomeTaxRule->created_at ? $incomeTaxRule->created_at->humanize() : 'N/A' ?></dd>

                                    <dt class="col-sm-6"><?= lang('IncomeTaxRules.updatedAt') ?></dt>
                                    <dd class="col-sm-6"><?= $incomeTaxRule->updated_at ? $incomeTaxRule->updated_at->humanize() : 'N/A' ?></dd>

                                    <dt class="col-sm-6"><?= lang('IncomeTaxRules.status') ?></dt>
                                    <dd class="col-sm-6">
                                        <span class="badge <?= $incomeTaxRule->getStatusBadgeClass() ?>">
                                            <?= $incomeTaxRule->getStatusLabel() ?>
                                        </span>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-3">
                            <div class="card-header bg-white border-0 pb-0 px-4 pt-3">
                                <h6 class="card-title mb-0 fw-semibold">
                                    <i class="fas fa-chart-line me-2"></i>
                                    <?= lang('IncomeTaxRules.taxInformation') ?>
                                </h6>
                            </div>
                            <div class="card-body px-4 pb-4 pt-3">
                                <div class="row text-center g-3">
                                    <div class="col-4">
                                        <div class="p-3 bg-light rounded-3 h-100">
                                            <h6 class="mb-1"><?= lang('IncomeTaxRules.taxRate') ?></h6>
                                            <p class="text-muted mb-0"><?= $incomeTaxRule->getFormattedTaxRate() ?></p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-3 bg-light rounded-3 h-100">
                                            <h6 class="mb-1"><?= lang('IncomeTaxRules.fixedDeduction') ?></h6>
                                            <p class="text-muted mb-0"><?= $incomeTaxRule->getFormattedFixedDeduction() ?></p>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-3 bg-light rounded-3 h-100">
                                            <h6 class="mb-1"><?= lang('IncomeTaxRules.effectiveDate') ?></h6>
                                            <p class="text-muted mb-0"><?= $incomeTaxRule->effective_date->format('M d, Y') ?></p>
                                        </div>
                                    </div>
                                </div>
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
                    <?= lang('IncomeTaxRules.cancel') ?>
                </button>
            </div>
        </div>
    </div>
</div>
