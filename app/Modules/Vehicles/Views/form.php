<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/vehicles') ?>"
        class="back">&larr;
        <?= lang('Vehicles.vehicleTitle') ?></a>
    <h2><?= ! is_null($vehicle->id) ? lang('Vehicles.editVehicle') : lang('Vehicles.newVehicle') ?>
    </h2>
</x-page-head>

<?php if (isset($vehicle) && $vehicle->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Vehicles.vehicleWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($vehicle->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'vehicles', $vehicle->id) ?>"><?= lang('Vehicles.restoreVehicle')?></a>
</div>
<?php endif; ?>


<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">

    <?= csrf_field() ?>

    <?php if (! is_null($vehicle->id)) : ?>
    <input type="hidden" name="id" value="<?= $vehicle->id ?>">
    <?php endif; ?>


    <?php if (! is_null($vehicle->hash_id)) : ?>
    <input type="hidden" name="hash_id" value="<?= $vehicle->hash_id ?>">
    <?php endif; ?>


<div class="card mb-4 border rounded-3 shadow-sm">
            <div class="card-header">
                Vehicle information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="plate_number" class="form-label"><?= lang('Vehicles.plateNumber') ?></label>
                        <input type="text" hx-target="#plate_number_error"
                        hx-post="<?= $adminLink . 'validateField/plate_number' ?>"
                        name="plate_number" id="plate_number" class="form-control" autocomplete="off"
                        value="<?= old('plate_number', $vehicle->plate_number ?? '') ?>" required>
                    <p id="plate_number_error" class="text-danger">
                        <?php if (has_error('plate_number')) {
                            echo error('plate_number');
                        } ?>
                    </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="brand" class="form-label"><?= lang('Vehicles.brand') ?></label>
                        <input type="text" class="form-control" id="brand" name="brand" value="<?= old('brand', $vehicle->brand ?? '') ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="model" class="form-label"><?= lang('Vehicles.model') ?></label>
                        <input type="text" class="form-control" id="model" name="model" autocomplete="off" value="<?= old('model', $vehicle->model ?? '') ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="year" class="form-label"><?= lang('Vehicles.year') ?></label>
                        <input type="number" class="form-control" id="year" name="year" value="<?= old('year', $vehicle->year ?? '') ?>" min="1900" max="2099">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="vehicle_type" class="form-label"><?= lang('Vehicles.vehicleType') ?></label>
                        
                        <select id="vehicle_type" name="vehicle_type" class="form-select">
                        <?php foreach ($vehicleTypes as $key => $value) : ?>
                        <?= $key ?> <?= $value ?>
                        <option value="<?= $key ?>" <?php if (isset($vehicle) && $vehicle->vehicle_type == $key) : ?>
                        selected <?php endif ?>>
                        <?= $value ?>
                        </option>
                        <?php endforeach ?>
                        </select> 
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label"><?= lang('Vehicles.status') ?></label>
                        <select class="form-select" id="status" name="status" required>
                            
                        <?php foreach ($vehicleStatus as $key => $value) : ?>
                        <?= $key ?> <?= $value ?>
                        <option value="<?= $key ?>" <?php if (isset($vehicle) && $vehicle->status == $key) : ?>
                        selected <?php endif ?>>
                        <?= $value ?>
                        </option>
                        <?php endforeach ?>
                            
                        </select>
                    </div>

                    <!-- URL slug -->
                <?php if (! is_null($vehicle->id)) : ?>
                <div class="col-md-12">
                    <label for="slug" class="form-label"><?= lang('Vehicles.urlSlug') ?></label>
                    <input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        name="slug" class="form-control" autocomplete="slug"
                        value="<?= old('slug', $vehicle->slug ?? '') ?>">
                    <p id="slug_error" class="text-danger">
                        <?php if (has_error('slug')) {
                            echo error('slug');
                        } ?>
                    </p>
                </div>
                <?php endif; ?>

                </div>
            </div>
        </div>

        <div class="card mb-4 border rounded-3 shadow-sm">
            <div class="card-header">
                Ownership information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="owner_type" class="form-label"><?= lang('Vehicles.ownerType') ?></label>
                        <select class="form-select" id="owner_type" name="owner_type" required onchange="toggleOwnerFields(this.value)">
                        
                        <?php foreach ($vehicleOwnerType as $key => $value) : ?>
                        <?= $key ?> <?= $value ?>
                        <option value="<?= $key ?>" <?php if (isset($vehicle) && $vehicle->owner_type == $key) : ?>
                        selected <?php endif ?>>
                        <?= $value ?>
                        </option>
                        <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3" id="owner_fields" style="display: none;">
                        </div>
                </div>
            </div>
        </div>

        <div class="card border rounded-3 shadow-sm">
            <div class="card-header">
                Other details
            </div>
            <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="chassis_number" class="form-label"><?= lang('Vehicles.chassisNumber') ?></label>
                    <input type="text" class="form-control" id="chassis_number" name="chassis_number" autocomplete="off" value="<?= old('chassis_number', $vehicle->chassis_number ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="engine_number" class="form-label"><?= lang('Vehicles.engineNumber') ?></label>
                    <input type="text" class="form-control" id="engine_number" name="engine_number" autocomplete="off" value="<?= old('engine_number', $vehicle->engine_number ?? '') ?>">
                </div>
            </div>
            </div>
        </div>



<x-button-container>
            <x-button><?= lang('Vehicles.saveVehicle') ?></x-button>
        </x-button-container>

</form>




<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    function toggleOwnerFields(ownerType) {
        const ownerFieldsDiv = document.getElementById('owner___fields');
        ownerFieldsDiv.innerHTML = ''; // Clear previous fields

        if (ownerType === 'sister') {
            ownerFieldsDiv.innerHTML = `
                <div class="mb-3">
                    <label for="sister_company" class="form-label">Sister Company</label>
                    <select class="form-select" id="sister_company" name="owner_id" required>
                        <option value="">Select Sister Company</option>
                        <option value="1">Sister Company A</option> <option value="2">Sister Company B</option>
                    </select>
                </div>
            `;
        } else if (ownerType === 'third_party') {
            ownerFieldsDiv.innerHTML = `
                <div class="mb-3">
                    <label for="third_party" class="form-label">Third Party</label>
                    <select class="form-select" id="third_party" name="owner_id" required>
                        <option value="">Select Third Party</option>
                        <option value="1">Third Party X</option> <option value="2">Third Party Y</option>
                    </select>
                </div>
            `;
        } else if (ownerType === 'self') {
            ownerFieldsDiv.innerHTML = `
                <div class="mb-3">
                    <label for="self_owned" class="form-label">Self Owned Vehicle</label>
                    <select class="form-select" id="self_owned" name="owner_id" required>
                        <option value="">Select Self Owned Vehicle</option>
                        <option value="1">Vehicle A</option> <option value="2">Vehicle B</option>
                    </select>
                </div>
            `;
        }

        ownerFieldsDiv.style.display = ownerType !== '' ? 'block' : 'none'; // Show/Hide
    }
</script>

<?php $this->endSection() ?>