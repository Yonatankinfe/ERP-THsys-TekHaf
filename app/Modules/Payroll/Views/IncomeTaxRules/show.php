<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/income-tax-rules') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> <?= lang('IncomeTaxRules.backToIncomeTaxRules') ?>
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= lang('IncomeTaxRules.taxBracket') ?>: <?= $incomeTaxRule->getIncomeRange() ?></h2>
                <span class="ms-3 badge <?= $incomeTaxRule->getStatusBadgeClass() ?>">
                    <?= $incomeTaxRule->getStatusLabel() ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $incomeTaxRule->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> <?= lang('IncomeTaxRules.editIncomeTaxRule') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<x-admin-box>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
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
</x-admin-box>

<!-- Additional Information -->
<x-admin-box>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        <?= lang('IncomeTaxRules.ruleInformation') ?>
                    </h6>
                </div>
                <div class="card-body">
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
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Tax Bracket Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-percentage fa-2x text-primary mb-2"></i>
                                <h6 class="mb-0">Tax Rate</h6>
                                <p class="text-muted mb-0"><?= $incomeTaxRule->getFormattedTaxRate() ?></p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-minus-circle fa-2x text-warning mb-2"></i>
                                <h6 class="mb-0">Fixed Deduction</h6>
                                <p class="text-muted mb-0"><?= $incomeTaxRule->getFormattedFixedDeduction() ?></p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <i class="fas fa-calendar fa-2x text-success mb-2"></i>
                                <h6 class="mb-0">Effective Date</h6>
                                <p class="text-muted mb-0"><?= $incomeTaxRule->effective_date->format('M d, Y') ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php $this->endSection() ?>
