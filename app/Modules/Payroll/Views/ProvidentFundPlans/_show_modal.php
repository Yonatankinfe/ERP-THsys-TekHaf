<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-0 bg-light px-4 pt-4 pb-3">
                <h5 class="modal-title">
                    <?= esc($providentFundPlan->plan_code) ?> - <?= esc($providentFundPlan->plan_name) ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('ProvidentFundPlans.cancel') ?>"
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
                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.planCode') ?></dt>
                                            <dd class="col-sm-7"><strong><?= esc($providentFundPlan->plan_code) ?></strong></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.planName') ?></dt>
                                            <dd class="col-sm-7"><?= esc($providentFundPlan->plan_name) ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.status') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-<?= $providentFundPlan->status === 'Active' ? 'success' : 'danger' ?>">
                                                    <?= esc($providentFundPlan->status) ?>
                                                </span>
                                            </dd>
                                        </dl>
                                    </div>
                                    <div class="col-md-6">
                                        <dl class="row mb-0">
                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.employeeShare') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-info"><?= $providentFundPlan->getFormattedEmployeeShare() ?></span>
                                            </dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.employerShare') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-success"><?= $providentFundPlan->getFormattedEmployerShare() ?></span>
                                            </dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.totalContribution') ?></dt>
                                            <dd class="col-sm-7">
                                                <span class="badge bg-primary"><?= $providentFundPlan->getFormattedTotalContribution() ?></span>
                                            </dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.createdAt') ?></dt>
                                            <dd class="col-sm-7"><?= $providentFundPlan->created_at ? $providentFundPlan->created_at->humanize() : 'N/A' ?></dd>

                                            <dt class="col-sm-5 fw-bold"><?= lang('ProvidentFundPlans.updatedAt') ?></dt>
                                            <dd class="col-sm-7"><?= $providentFundPlan->updated_at ? $providentFundPlan->updated_at->humanize() : 'N/A' ?></dd>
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
                    <?= lang('ProvidentFundPlans.cancel') ?>
                </button>
            </div>
        </div>
    </div>
</div>
