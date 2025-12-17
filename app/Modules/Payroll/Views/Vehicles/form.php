<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/vehicles') ?>" class="back">&larr; <?= lang('Vehicles.backToVehicles') ?></a>
    <h2><?= ! is_null($vehicle->id ?? null) ? lang('Vehicles.editVehicle') : lang('Vehicles.newVehicle') ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($vehicle->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $vehicle->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="plate_number" class="form-label"><?= lang('Vehicles.plateNumber') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="plate_number" name="plate_number" 
                               value="<?= old('plate_number', $vehicle->plate_number ?? '') ?>" 
                               placeholder="<?= lang('Vehicles.enterPlateNumber') ?>" required>
                        <?php if (has_error('plate_number')) : ?>
                            <div class="text-danger small"><?= error('plate_number') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="vehicle_type" class="form-label"><?= lang('Vehicles.vehicleType') ?> <span class="text-danger">*</span></label>
                        <select class="form-select" id="vehicle_type" name="vehicle_type" required>
                            <option value=""><?= lang('Vehicles.selectVehicleType') ?></option>
                            <option value="Sedan" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Sedan' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.sedan') ?>
                            </option>
                            <option value="SUV" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'SUV' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.suv') ?>
                            </option>
                            <option value="Truck" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Truck' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.truck') ?>
                            </option>
                            <option value="Van" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Van' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.van') ?>
                            </option>
                            <option value="Pickup" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Pickup' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.pickup') ?>
                            </option>
                            <option value="Motorcycle" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Motorcycle' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.motorcycle') ?>
                            </option>
                            <option value="Bus" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Bus' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.bus') ?>
                            </option>
                            <option value="Coupe" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Coupe' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.coupe') ?>
                            </option>
                            <option value="Hatchback" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Hatchback' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.hatchback') ?>
                            </option>
                            <option value="Convertible" <?= old('vehicle_type', $vehicle->vehicle_type ?? '') === 'Convertible' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.convertible') ?>
                            </option>
                        </select>
                        <?php if (has_error('vehicle_type')) : ?>
                            <div class="text-danger small"><?= error('vehicle_type') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="model" class="form-label"><?= lang('Vehicles.model') ?></label>
                        <input type="text" class="form-control" id="model" name="model" 
                               value="<?= old('model', $vehicle->model ?? '') ?>" 
                               placeholder="<?= lang('Vehicles.enterModel') ?>">
                        <?php if (has_error('model')) : ?>
                            <div class="text-danger small"><?= error('model') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="year_of_purchase" class="form-label"><?= lang('Vehicles.yearOfPurchase') ?> <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="year_of_purchase" name="year_of_purchase" 
                               value="<?= old('year_of_purchase', $vehicle->year_of_purchase ?? '') ?>" 
                               placeholder="<?= lang('Vehicles.enterYear') ?>" min="1900" max="<?= date('Y') ?>" required>
                        <?php if (has_error('year_of_purchase')) : ?>
                            <div class="text-danger small"><?= error('year_of_purchase') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="purchase_cost" class="form-label"><?= lang('Vehicles.purchaseCost') ?> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="purchase_cost" name="purchase_cost" 
                                   value="<?= old('purchase_cost', $vehicle->purchase_cost ?? '') ?>" 
                                   placeholder="<?= lang('Vehicles.enterCost') ?>" step="0.01" min="0" required>
                            <span class="input-group-text">ETB</span>
                        </div>
                        <?php if (has_error('purchase_cost')) : ?>
                            <div class="text-danger small"><?= error('purchase_cost') ?></div>
                        <?php endif ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label"><?= lang('Vehicles.status') ?> <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active" <?= old('status', $vehicle->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.active') ?>
                            </option>
                            <option value="Sold" <?= old('status', $vehicle->status ?? '') === 'Sold' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.sold') ?>
                            </option>
                            <option value="Written Off" <?= old('status', $vehicle->status ?? '') === 'Written Off' ? 'selected' : '' ?>>
                                <?= lang('Vehicles.writtenOff') ?>
                            </option>
                        </select>
                        <?php if (has_error('status')) : ?>
                            <div class="text-danger small"><?= error('status') ?></div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/vehicles') ?>" class="btn btn-secondary">
                    <?= lang('Vehicles.cancel') ?>
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <?= lang('Vehicles.saveVehicle') ?>
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<?php $this->endSection() ?>
