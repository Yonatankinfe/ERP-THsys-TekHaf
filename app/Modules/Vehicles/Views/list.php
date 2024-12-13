<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Vehicles.vehicleTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('vehicleidentification.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('vehicleidentification-new') ?>" class="btn btn-primary"><?= lang('Vehicles.newVehicle') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="vehiclesDatatable2" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>




<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

var dataSet = [
<?php if (isset($vehicles) && count($vehicles)) : ?>
<?php foreach ($vehicles as $vehicle) : ?>

<?php

if (auth()->user()->can('items.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $vehicle->id;

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('vehicleidentification-edit', $id) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';

$title = esc(standardize_name($vehicle->title));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('vehicleidentification-edit', $vehicle->id) . "'>" . $title . '</a>';
?>

<?php echo ' [ "' .
    esc(trim($vehicle->code)) .
    '", 
"' .
    esc(mb_strtoupper(trim($vehicle->title))) .
    '",
"' .
    esc(ucfirst(mb_strtolower($vehicle->category_type))) .
    '",
"' .
    esc($vehicle->type) .
    '",
"' .
    esc($vehicle->quantity) .
    '",
"' .
    esc($vehicle->price) .
    '", 
"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#vehiclesDatatable2', {
    columns: [
        { title: '<?= lang('Items.labelItemName') ?>' },
        { title: '<?= lang('Vehicles.chassis_number') ?>' },
        { title: '<?= lang('Vehicles.engine_number') ?>' },
        { title: '<?= lang('Vehicles.make') ?>' },
        { title: '<?= lang('Vehicles.under_merchandise') ?>' },
        { title: '<?= lang('Banks.labelBankName') ?>' },
        { title: '<?= lang('Vehicles.merchandise_amount') ?>' },
        { title: '<?= lang('Vehicles.labelAction') ?>' }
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
