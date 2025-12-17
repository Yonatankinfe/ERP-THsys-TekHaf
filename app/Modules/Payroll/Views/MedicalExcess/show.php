<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/medical-excess') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> Back to Medical Excess
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($medicalExcess->first_name . ' ' . $medicalExcess->last_name) ?> - Medical Excess</h2>
                <span class="ms-3 badge bg-<?= $medicalExcess->current_balance > 0 ? 'success' : 'danger' ?>">
                    <?= $medicalExcess->current_balance > 0 ? 'Active' : 'Depleted' ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $medicalExcess->hash_id ?>"
                    class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Medical Excess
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
                                <dt class="col-sm-5 fw-bold">Employee</dt>
                                <dd class="col-sm-7"><strong><?= esc($medicalExcess->first_name . ' ' . $medicalExcess->last_name) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Opening Balance</dt>
                                <dd class="col-sm-7"><strong>$<?= number_format($medicalExcess->opening_balance, 2) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold">Current Balance</dt>
                                <dd class="col-sm-7">
                                    <strong class="<?= $medicalExcess->current_balance > 0 ? 'text-success' : 'text-danger' ?>">
                                        $<?= number_format($medicalExcess->current_balance, 2) ?>
                                    </strong>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Balance Status</dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-<?= $medicalExcess->current_balance > 0 ? 'success' : 'danger' ?>">
                                        <?= $medicalExcess->current_balance > 0 ? 'Active' : 'Depleted' ?>
                                    </span>
                                </dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold">Total Used</dt>
                                <dd class="col-sm-7">
                                    <strong class="text-info">
                                        $<?= number_format($medicalExcess->opening_balance - $medicalExcess->current_balance, 2) ?>
                                    </strong>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Usage Percentage</dt>
                                <dd class="col-sm-7">
                                    <?php
                                    $usagePercentage = $medicalExcess->opening_balance > 0
                                        ? (($medicalExcess->opening_balance - $medicalExcess->current_balance) / $medicalExcess->opening_balance) * 100
                                        : 0;
                                    ?>
                                    <strong class="<?= $usagePercentage > 75 ? 'text-danger' : ($usagePercentage > 50 ? 'text-warning' : 'text-success') ?>">
                                        <?= number_format($usagePercentage, 1) ?>%
                                    </strong>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Last Deduction</dt>
                                <dd class="col-sm-7">
                                    <?= $medicalExcess->last_deduction_date ? date('M d, Y', strtotime($medicalExcess->last_deduction_date)) : '<span class="text-muted">Never</span>' ?>
                                </dd>

                                <dt class="col-sm-5 fw-bold">Last Updated</dt>
                                <dd class="col-sm-7"><?= date('M d, Y', strtotime($medicalExcess->last_updated)) ?></dd>

                                <dt class="col-sm-5 fw-bold">Created</dt>
                                <dd class="col-sm-7"><?= isset($medicalExcess->created_at) ? date('M d, Y', strtotime($medicalExcess->created_at)) : 'Not Available' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($medicalExcess->current_balance > 0): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Balance Summary</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-dollar-sign fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0">Opening Balance</h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($medicalExcess->opening_balance, 2) ?></strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-wallet fa-3x text-success mb-2"></i>
                            <h6 class="mb-0">Current Balance</h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($medicalExcess->current_balance, 2) ?></strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-receipt fa-3x text-info mb-2"></i>
                            <h6 class="mb-0">Total Used</h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($medicalExcess->opening_balance - $medicalExcess->current_balance, 2) ?></strong></p>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-warning bg-opacity-10 rounded">
                            <i class="fas fa-chart-pie fa-2x text-warning mb-2"></i>
                            <h6 class="mb-0">Usage Rate</h6>
                            <p class="text-muted mb-0"><?= number_format($usagePercentage, 1) ?>% of total balance</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-secondary bg-opacity-10 rounded">
                            <i class="fas fa-calendar-alt fa-2x text-secondary mb-2"></i>
                            <h6 class="mb-0">Days Since Last Deduction</h6>
                            <?php
                            $daysSinceDeduction = $medicalExcess->last_deduction_date
                                ? (new DateTime())->diff(new DateTime($medicalExcess->last_deduction_date))->days
                                : 'N/A';
                            ?>
                            <p class="text-muted mb-0"><?= is_numeric($daysSinceDeduction) ? $daysSinceDeduction . ' days' : $daysSinceDeduction ?></p>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="mb-2">Balance Usage Progress</h6>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar <?= $usagePercentage > 75 ? 'bg-danger' : ($usagePercentage > 50 ? 'bg-warning' : 'bg-success') ?>"
                                role="progressbar"
                                style="width: <?= $usagePercentage ?>%"
                                aria-valuenow="<?= $usagePercentage ?>"
                                aria-valuemin="0"
                                aria-valuemax="100">
                                <?= number_format($usagePercentage, 1) ?>%
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">$0</small>
                            <small class="text-muted">$<?= number_format($medicalExcess->opening_balance, 2) ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>
<?php else: ?>
    <x-admin-box>
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Balance Depleted
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-times-circle fa-3x text-danger mb-2"></i>
                            <h6 class="mb-0">Current Status</h6>
                            <p class="text-muted mb-0"><strong>No Balance Remaining</strong></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-history fa-3x text-info mb-2"></i>
                            <h6 class="mb-0">Total Used</h6>
                            <p class="text-muted mb-0"><strong>$<?= number_format($medicalExcess->opening_balance, 2) ?></strong></p>
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    This employee has used their entire medical excess allocation. Consider adding additional funds if needed.
                </div>
            </div>
        </div>
    </x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>