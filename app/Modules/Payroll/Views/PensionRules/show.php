<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/pension-rules') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Pension Rules
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($pensionRule->rule_name) ?></h2>
                <span class="ms-3 badge bg-<?= $pensionRule->status === 'Active' ? 'success' : 'secondary' ?>">
                    <?= esc($pensionRule->status) ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $pensionRule->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Pension Rule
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
                                <dt class="col-sm-5 fw-bold">Rule Code</dt>
                                <dd class="col-sm-7"><strong><?= esc($pensionRule->rule_code) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Rule Name</dt>
                                <dd class="col-sm-7"><?= esc($pensionRule->rule_name) ?></dd>

                                <dt class="col-sm-5 fw-bold">Employee Rate</dt>
                                <dd class="col-sm-7"><?= $pensionRule->getFormattedEmployeeRate() ?></dd>

                                <dt class="col-sm-5 fw-bold">Employer Rate</dt>
                                <dd class="col-sm-7"><?= $pensionRule->getFormattedEmployerRate() ?></dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold">Total Rate</dt>
                                <dd class="col-sm-7"><strong><?= $pensionRule->getFormattedTotalRate() ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Status</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-<?= $pensionRule->status === 'Active' ? 'success' : 'secondary' ?>">
                                        <?= esc($pensionRule->status) ?>
                                    </span>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Created At</dt>
                                <dd class="col-sm-7"><?= $pensionRule->created_at ? $pensionRule->created_at->humanize() : 'N/A' ?></dd>

                                <dt class="col-sm-5 fw-bold">Updated At</dt>
                                <dd class="col-sm-7"><?= $pensionRule->updated_at ? $pensionRule->updated_at->humanize() : 'N/A' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($pensionRule->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pension Rule Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-user fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0">Employee Contribution</h6>
                            <p class="text-muted mb-0"><?= $pensionRule->getFormattedEmployeeRate() ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-building fa-3x text-success mb-2"></i>
                            <h6 class="mb-0">Employer Contribution</h6>
                            <p class="text-muted mb-0"><?= $pensionRule->getFormattedEmployerRate() ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-calculator fa-3x text-info mb-2"></i>
                            <h6 class="mb-0">Total Contribution</h6>
                            <p class="text-muted mb-0"><strong><?= $pensionRule->getFormattedTotalRate() ?></strong></p>
                        </div>
                    </div>
                </div>
                
              
            </div>
        </div>
    </x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>
