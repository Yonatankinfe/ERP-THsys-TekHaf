<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/vehicles') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> <?= lang('Vehicles.backToVehicles') ?>
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($vehicle->plate_number) ?></h2>
                <span class="ms-3 badge bg-<?= $vehicle->status === 'Active' ? 'success' : ($vehicle->status === 'Sold' ? 'warning' : 'danger') ?>">
                    <?php if ($vehicle->status === 'Active'): ?>
                        <?= lang('Vehicles.active') ?>
                    <?php elseif ($vehicle->status === 'Sold'): ?>
                        <?= lang('Vehicles.sold') ?>
                    <?php else: ?>
                        <?= lang('Vehicles.writtenOff') ?>
                    <?php endif; ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $vehicle->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> <?= lang('Vehicles.editVehicle') ?>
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
                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.plateNumber') ?></dt>
                                <dd class="col-sm-7"><strong><?= esc($vehicle->plate_number) ?></strong></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.vehicleType') ?></dt>
                                <dd class="col-sm-7"><?= esc($vehicle->vehicle_type) ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.model') ?></dt>
                                <dd class="col-sm-7"><?= esc($vehicle->model) ?: 'N/A' ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.yearOfPurchase') ?></dt>
                                <dd class="col-sm-7"><?= esc($vehicle->year_of_purchase) ?></dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.purchaseCost') ?></dt>
                                <dd class="col-sm-7"><?= number_format($vehicle->purchase_cost, 2) ?> ETB</dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.status') ?></dt>
                                <dd class="col-sm-7">
                                    <span class="badge bg-<?= $vehicle->status === 'Active' ? 'success' : ($vehicle->status === 'Sold' ? 'warning' : 'danger') ?>">
                                        <?php if ($vehicle->status === 'Active'): ?>
                                            <?= lang('Vehicles.active') ?>
                                        <?php elseif ($vehicle->status === 'Sold'): ?>
                                            <?= lang('Vehicles.sold') ?>
                                        <?php else: ?>
                                            <?= lang('Vehicles.writtenOff') ?>
                                        <?php endif; ?>
                                    </span>
                                </dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.createdAt') ?></dt>
                                <dd class="col-sm-7"><?= $vehicle->created_at ? $vehicle->created_at->humanize() : 'N/A' ?></dd>

                                <dt class="col-sm-5 fw-bold"><?= lang('Vehicles.updatedAt') ?></dt>
                                <dd class="col-sm-7"><?= $vehicle->updated_at ? $vehicle->updated_at->humanize() : 'N/A' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php if ($vehicle->status === 'Active'): ?>
    <x-admin-box>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><?= lang('Vehicles.vehicleInformation') ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-car fa-3x text-primary mb-2"></i>
                            <h6 class="mb-0"><?= lang('Vehicles.vehicleAge') ?></h6>
                            <p class="text-muted mb-0"><?= date('Y') - $vehicle->year_of_purchase ?> <?= lang('Vehicles.years') ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-money-bill-wave fa-3x text-success mb-2"></i>
                            <h6 class="mb-0"><?= lang('Vehicles.purchaseValue') ?></h6>
                            <p class="text-muted mb-0"><?= number_format($vehicle->purchase_cost, 2) ?> ETB</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                            <h6 class="mb-0"><?= lang('Vehicles.status') ?></h6>
                            <p class="text-muted mb-0">
                                <?php if ($vehicle->status === 'Active'): ?>
                                    <?= lang('Vehicles.active') ?>
                                <?php elseif ($vehicle->status === 'Sold'): ?>
                                    <?= lang('Vehicles.sold') ?>
                                <?php else: ?>
                                    <?= lang('Vehicles.writtenOff') ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>
