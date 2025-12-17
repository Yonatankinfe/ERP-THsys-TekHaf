<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/deduction-types') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Deduction Types
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($deductionType->name) ?></h2>
                <span class="ms-3 badge bg-<?= $deductionType->status === 'Active' ? 'success' : 'danger' ?>">
                    <?= esc($deductionType->status) ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $deductionType->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Deduction Type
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
                                <dt class="col-sm-5 fw-bold">Deduction Name</dt>
                                <dd class="col-sm-7"><strong><?= esc($deductionType->name) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Calculation Method</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-info"><?= esc($deductionType->calculation_method) ?></span>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Status</dt>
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
                                    <dt class="col-sm-5 fw-bold">Percentage Rate</dt>
                                    <dd class="col-sm-7"><?= $deductionType->rate ? number_format($deductionType->rate, 2) . '%' : 'N/A' ?></dd>
                                <?php elseif ($deductionType->calculation_method === 'Fixed'): ?>
                                    <dt class="col-sm-5 fw-bold">Fixed Amount</dt>
                                    <dd class="col-sm-7"><?= $deductionType->fixed_amount ? number_format($deductionType->fixed_amount, 2) . ' ETB' : 'N/A' ?></dd>
                                <?php endif; ?>

                                <dt class="col-sm-5 fw-bold">Created At</dt>
                                <dd class="col-sm-7"><?= $deductionType->created_at ? $deductionType->created_at->humanize() : 'N/A' ?></dd>

                                <dt class="col-sm-5 fw-bold">Updated At</dt>
                                <dd class="col-sm-7"><?= $deductionType->updated_at ? $deductionType->updated_at->humanize() : 'N/A' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($deductionType->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Deduction Type Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-calculator fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0">Calculation Method</h6>
                            <p class="text-muted mb-0"><?= esc($deductionType->calculation_method) ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-minus-circle fa-3x text-danger mb-2"></i>
                            <h6 class="mb-0">Deduction Type</h6>
                            <p class="text-muted mb-0">Employee Deduction</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <?php if ($deductionType->calculation_method === 'Fixed' && $deductionType->fixed_amount): ?>
                                <i class="fas fa-money-bill-wave fa-3x text-warning mb-2"></i>
                                <h6 class="mb-0">Fixed Amount</h6>
                                <p class="text-muted mb-0"><?= number_format($deductionType->fixed_amount, 2) ?> ETB</p>
                            <?php elseif ($deductionType->calculation_method === 'Percentage' && $deductionType->rate): ?>
                                <i class="fas fa-percentage fa-3x text-info mb-2"></i>
                                <h6 class="mb-0">Percentage Rate</h6>
                                <p class="text-muted mb-0"><?= number_format($deductionType->rate, 2) ?>%</p>
                            <?php else: ?>
                                <i class="fas fa-cogs fa-3x text-secondary mb-2"></i>
                                <h6 class="mb-0">Configuration</h6>
                                <p class="text-muted mb-0">Formula Based</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>
