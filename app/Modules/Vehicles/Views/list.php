<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Vehicles.vehicleTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('vehicles.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('vehicle-new') ?>" class="btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('Vehicles.newVehicle') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>


<div class="row mb-3">

<div class="col-md-2">
<label for="vehicleTypeFilter" class="form-label"><?= lang('Vehicles.vehicleType') ?></label>
<select id="vehicleTypeFilter" name="vehicleTypeFilter" class="form-select">
    <option value=""><?= lang('Vehicles.labelAll') ?></option>
    <?php foreach ($vehicleTypes as $key => $value) : ?>
    <option value="<?= esc(ucwords(str_replace('_', ' ', $key))) ?>"><?= esc(ucwords(str_replace('_', ' ', $key))) ?></option>
    <?php endforeach ?>
</select> 
</div>

<div class="col-md-2">

<label for="vehicleStatusFilter" class="form-label"><?= lang('Vehicles.status') ?></label>
<select id="vehicleStatusFilter" name="vehicleStatusFilter" class="form-select">
    <option value=""><?= lang('Vehicles.labelAll') ?></option>
    <?php foreach ($vehicleStatus as $key => $value) : ?>
    <option value="<?= esc(ucwords(str_replace('_', ' ', $key))) ?>"><?= esc(ucwords(str_replace('_', ' ', $key))) ?></option>
    <?php endforeach ?>
</select>

</div>

<div class="col-md-8">

</div>
</div>

<x-admin-box>
<div>
<div class="row">
<div class="table-responsive">
<table id="vehiclesDatatable" data-order='[[ 2, "asc" ]]' class="table table-hover align-middle" width="100%" style="width:100%;"></table>
</div>
</div>
</div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

var dataSet = [
<?php if (isset($vehicles) && count($vehicles)): ?>
<?php $clientResults = []; ?>

<?php foreach ($vehicles as $v): ?>

<?php

$id = $v->id; // Original ID
$hashId = $v->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li><a class='dropdown-item' href='" .
    url_to('vehicle-edit', $id) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';


$titleLink = esc($v->plate_number);
$titleLink =
    "<a href='" . url_to('vehicle-edit', $id) . "'>" . $v->plate_number . '</a>';
?>

<?php echo ' [ "' .
    $titleLink .
    '", 
"' . esc(standardize_name($v->brand)) . '",
"' . esc(ucwords(str_replace('_', ' ', $v->vehicle_type))) . '",
"' . esc(standardize_name($v->owner_type)) . '",
"' . esc($v->chassis_number) . '", 
"' . esc($v->engine_number) . '", 
"' . esc(ucwords(str_replace('_', ' ', $v->status))) . '", 
"' . $buttons . '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];    



$(document).ready(function() {

new DataTable('#vehiclesDatatable', {
    columns: [
        { title: '<?= lang('Vehicles.plateNumber') ?>' },
        { title: '<?= lang('Vehicles.brand') ?>' },        
        { title: '<?= lang('Vehicles.vehicleType') ?>' },
        { title: '<?= lang('Vehicles.ownerType') ?>' },
        { title: '<?= lang('Vehicles.chassisNumber') ?>' },
        { title: '<?= lang('Vehicles.engineNumber') ?>' },
        { title: '<?= lang('Vehicles.status') ?>' },
        { title: 'Action' }
    ],
    pageLength: 25,
    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
    autoWidth: false,
    data: dataSet
});

var thtable = $('#vehiclesDatatable').DataTable();

$('#vehicleTypeFilter, #vehicleStatusFilter').on('change', function () {
        thtable.column(2).search($('#vehicleTypeFilter').val());
        thtable.column(6).search($('#vehicleStatusFilter').val());
        thtable.draw();
    });




});

</script>
<?php $this->endSection() ?>
