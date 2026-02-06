<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= esc($pensionRule->rule_name) ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('PensionRules.cancel') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.ruleCode') ?></dt>
                                            <dd class="col-sm-7"><strong><?= esc($pensionRule->rule_code) ?></strong></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.ruleName') ?></dt>
                                            <dd class="col-sm-7"><?= esc($pensionRule->rule_name) ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.employeeContributionRate') ?></dt>
                                            <dd class="col-sm-7"><?= $pensionRule->getFormattedEmployeeRate() ?></dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-6">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.employerContributionRate') ?></dt>
                                            <dd class="col-sm-7"><?= $pensionRule->getFormattedEmployerRate() ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.totalContributionRate') ?></dt>
                                            <dd class="col-sm-7"><strong><?= $pensionRule->getFormattedTotalRate() ?></strong></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.status') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-<?= $pensionRule->status === 'Active' ? 'success' : 'secondary' ?>">
                                                    <?= esc($pensionRule->status) ?>
                                                </span>
                                            </dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.createdAt') ?></dt>
                                            <dd class="col-sm-7"><?= $pensionRule->created_at ? $pensionRule->created_at->humanize() : 'N/A' ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('PensionRules.updatedAt') ?></dt>
                                            <dd class="col-sm-7"><?= $pensionRule->updated_at ? $pensionRule->updated_at->humanize() : 'N/A' ?></dd>
                                        </dl>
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
                    <?= lang('PensionRules.cancel') ?>
                </button>
            </div>
        </div>
    </div>
</div>
