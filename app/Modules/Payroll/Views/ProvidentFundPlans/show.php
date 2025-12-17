<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/provident-fund-plans') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Provident Fund Plans
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($providentFundPlan->plan_code) ?> - <?= esc($providentFundPlan->plan_name) ?></h2>
                <span class="ms-3 badge bg-<?= $providentFundPlan->status === 'Active' ? 'success' : 'danger' ?>">
                    <?= esc($providentFundPlan->status) ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $providentFundPlan->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Plan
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
                                <dt class="col-sm-5 fw-bold">Plan Code</dt>
                                <dd class="col-sm-7"><strong><?= esc($providentFundPlan->plan_code) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Plan Name</dt>
                                <dd class="col-sm-7"><?= esc($providentFundPlan->plan_name) ?></dd>

                                <dt class="col-sm-5 fw-bold">Status</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-<?= $providentFundPlan->status === 'Active' ? 'success' : 'danger' ?>">
                                        <?= esc($providentFundPlan->status) ?>
                                    </span>
                                </dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold">Employee Share</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-info"><?= $providentFundPlan->getFormattedEmployeeShare() ?></span>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Employer Share</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-success"><?= $providentFundPlan->getFormattedEmployerShare() ?></span>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Total Contribution</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-primary"><?= $providentFundPlan->getFormattedTotalContribution() ?></span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($providentFundPlan->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Contribution Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-user fa-3x text-info mb-2"></i>
                            <h6 class="mb-0">Employee Contribution</h6>
                            <h4 class="text-info"><?= $providentFundPlan->getFormattedEmployeeShare() ?></h4>
                            <p class="text-muted mb-0">Deducted from salary</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-building fa-3x text-success mb-2"></i>
                            <h6 class="mb-0">Employer Contribution</h6>
                            <h4 class="text-success"><?= $providentFundPlan->getFormattedEmployerShare() ?></h4>
                            <p class="text-muted mb-0">Company contribution</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-piggy-bank fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0">Total Contribution</h6>
                            <h4 class="text-primary"><?= $providentFundPlan->getFormattedTotalContribution() ?></h4>
                            <p class="text-muted mb-0">Combined contribution</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

  
<?php endif; ?>



<?php $this->endSection() ?>
