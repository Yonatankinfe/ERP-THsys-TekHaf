<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Vehicles.vehicleTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('vehicles.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('vehicle-new') ?>" class="btn btn-primary text-decoration-none"><?= lang('Vehicles.newVehicle') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
    <div>
    <div class="row">
    <div class="table-responsive">
    <table id="vehiclesDatatable" data-order='[[ 2, "asc" ]]' class="table table-sm table-hover" width="100%" style="width:100%;"></table>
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
"' . esc(standardize_name($v->vehicle_type)) . '",
"' . esc(standardize_name($v->owner_type)) . '",
"' . esc($v->chassis_number) . '", 
"' . esc($v->engine_number) . '", 
"' . esc(standardize_name($v->status)) . '", 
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


});

</script>
<?php $this->endSection() ?>
