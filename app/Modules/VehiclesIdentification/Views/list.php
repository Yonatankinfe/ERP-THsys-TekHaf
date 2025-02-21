<?php
use App\Modules\Vehicles\Models\VehicleModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Banks\Models\BanksModel;

$vehicleModel = new VehicleModel();
$itemModel = new ItemModel();
$bankModel = new BanksModel();

$this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Vehicles.vehicleTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('vehicleidentification.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('vehicleidentification-new') ?>" class="btn btn-primary text-decoration-none"><?= lang('Vehicles.newVehicle') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="vehiclesDatatable" class="table table-sm table-hover nowrap" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>




<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

var dataSet = [
<?php if (isset($vehicles) && count($vehicles)) : ?>
<?php foreach ($vehicles as $vehicle) : ?>

<?php

if (auth()->user()->can('vehicleidentification.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $vehicle->id;
$hashId = $vehicle->hash_id;
$itemId = $vehicle->item_id;
$bankId = $vehicle->bank_id;

$item = $itemModel->find($itemId);
$bank = $bankModel->find($bankId);


$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('vehicleidentification-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';

$title = esc(standardize_name($vehicle->chassis_number));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('vehicleidentification-edit', $vehicle->id) . "'>" . $title . '</a>';

$itemTitleLink =
    "<a href='" . url_to('vehicleidentification-show', $hashId) . "'>" . esc(trim($item->title)) . '</a>';

$chassisNumberLink =
    "<a href='" . url_to('vehicleidentification-show', $hashId) . "'>" . esc($vehicle->chassis_number) . '</a>';

$engineNumberLink =
    "<a href='" . url_to('vehicleidentification-show', $hashId) . "'>" . esc($vehicle->engine_number) . '</a>';

if ($bank === null) {
    $bankName = NULL;
} else {
    
    $bankName = esc(shorten_title($bank->name, 20));
}

?>

<?php 
echo 
' 
[ 
"' . $itemTitleLink . '", 
"' . $chassisNumberLink . '",
"' . $engineNumberLink . '",
"' . $vehicleModel->getUnderMerchandiseLabel(esc($vehicle->under_merchandise)) . '",
"' . $bankName . '",
"' . esc(number_format($vehicle->merchandise_amount, 2)) . '", 
"' . esc($vehicle->maturity_date) . '",
"' . esc($vehicle->year_of_manufacture) . '", 
"' . esc(standardize_name($vehicle->status)) . '", 
"' . $buttons . '" ],
'; 
?> 

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#vehiclesDatatable', {
    columns: [
        { title: '<?= lang('Items.labelItemName') ?>' },
        { title: '<?= lang('Vehicles.chassis_number') ?>' },
        { title: '<?= lang('Vehicles.engine_number') ?>' },
        { title: '<?= lang('Vehicles.under_merchandise') ?>' },
        { title: '<?= lang('Banks.labelBankName') ?>' },
        { title: '<?= lang('Vehicles.merchandise_amount') ?>' },
        { title: '<?= lang('Vehicles.maturity_date') ?>' },
        { title: '<?= lang('Vehicles.year_of_manufacture') ?>' },
        { title: '<?= lang('Vehicles.status') ?>' },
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
