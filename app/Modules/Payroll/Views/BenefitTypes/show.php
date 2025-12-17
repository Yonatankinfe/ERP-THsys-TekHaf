<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/benefit-types') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Benefit Types
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($benefitType->name) ?></h2>
                <span class="ms-3 badge bg-<?= $benefitType->status === 'Active' ? 'success' : 'danger' ?>">
                    <?= esc($benefitType->status) ?>
                </span>
                <?php if ($benefitType->is_taxable): ?>
                    <span class="ms-2 badge bg-warning">Taxable</span>
                <?php else: ?>
                    <span class="ms-2 badge bg-secondary">Non-Taxable</span>
                <?php endif; ?>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $benefitType->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Benefit Type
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
                                <dt class="col-sm-5 fw-bold">Benefit Name</dt>
                                <dd class="col-sm-7"><strong><?= esc($benefitType->name) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Calculation Method</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-info"><?= esc($benefitType->calculation_method) ?></span>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Is Taxable</dt>
                                <dd class="col-sm-7">
                                    <?php if ($benefitType->is_taxable): ?>
                                        <span class="badge bg-warning">Yes</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">No</span>
                                    <?php endif; ?>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Status</dt>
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
                                    <dt class="col-sm-5 fw-bold">Percentage Rate</dt>
                                    <dd class="col-sm-7"><?= $benefitType->percentage_rate ? number_format($benefitType->percentage_rate, 2) . '%' : 'N/A' ?></dd>

                                    <dt class="col-sm-5 fw-bold">Percentage Base</dt>
                                    <dd class="col-sm-7"><?= esc($benefitType->percentage_base) ?: 'N/A' ?></dd>
                                <?php elseif ($benefitType->calculation_method === 'Fixed'): ?>
                                    <dt class="col-sm-5 fw-bold">Default Amount</dt>
                                    <dd class="col-sm-7"><?= $benefitType->default_amount ? number_format($benefitType->default_amount, 2) . ' ETB' : 'N/A' ?></dd>
                                <?php endif; ?>

                                <dt class="col-sm-5 fw-bold">Created At</dt>
                                <dd class="col-sm-7"><?= $benefitType->created_at ? $benefitType->created_at->humanize() : 'N/A' ?></dd>

                                <dt class="col-sm-5 fw-bold">Updated At</dt>
                                <dd class="col-sm-7"><?= $benefitType->updated_at ? $benefitType->updated_at->humanize() : 'N/A' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($benefitType->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Benefit Type Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-calculator fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0">Calculation Method</h6>
                            <p class="text-muted mb-0"><?= esc($benefitType->calculation_method) ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <?php if ($benefitType->is_taxable): ?>
                                <i class="fas fa-receipt fa-3x text-warning mb-2"></i>
                                <h6 class="mb-0">Tax Status</h6>
                                <p class="text-muted mb-0">Taxable Benefit</p>
                            <?php else: ?>
                                <i class="fas fa-hand-holding-usd fa-3x text-success mb-2"></i>
                                <h6 class="mb-0">Tax Status</h6>
                                <p class="text-muted mb-0">Non-Taxable Benefit</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <?php if ($benefitType->calculation_method === 'Fixed' && $benefitType->default_amount): ?>
                                <i class="fas fa-money-bill-wave fa-3x text-success mb-2"></i>
                                <h6 class="mb-0">Default Amount</h6>
                                <p class="text-muted mb-0"><?= number_format($benefitType->default_amount, 2) ?> ETB</p>
                            <?php elseif ($benefitType->calculation_method === 'Percentage' && $benefitType->percentage_rate): ?>
                                <i class="fas fa-percentage fa-3x text-info mb-2"></i>
                                <h6 class="mb-0">Percentage Rate</h6>
                                <p class="text-muted mb-0"><?= number_format($benefitType->percentage_rate, 2) ?>%</p>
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
