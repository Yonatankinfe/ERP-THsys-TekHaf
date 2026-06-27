<?php
use App\Modules\VehiclesIdentification\Models\VehiclesIdentificationModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Banks\Models\BanksModel;

$vehicleModel = new VehiclesIdentificationModel();
$itemModel = new ItemModel();
$bankModel = new BanksModel();

$this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('VehiclesIdentification.vehicleTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('vehicleidentification.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('vehicleidentification-new') ?>" class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1"><?= lang('VehiclesIdentification.newVehicle') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>


<div class="row mb-3">

<div class="col-md-2">
<label for="itemNameFilter" class="form-label"><?= lang('Items.labelItemName') ?></label>
<select id="itemNameFilter" class="form-select">
    <option value="">All</option>
    <?php foreach ($itemModel->getItemsByCategoryType('tractors') as $item_row) : ?>
        <option value="<?= $item_row->title ?>"><?= $item_row->title ?></option>
    <?php endforeach; ?>
</select>

</div>

<div class="col-md-2">
<label for="underMerchandiseFilter" class="form-label">Under merchandise</label>
<select id="underMerchandiseFilter" class="form-select">
    <option value="">All</option>
    <option value="Yes">Yes</option>
    <option value="No">No</option>
    
</select>
</div>

<div class="col-md-2">
<label for="bankNameFilter" class="form-label"><?= lang('Banks.labelBankName') ?></label>
<select id="bankNameFilter" class="form-select">
 <option value="">All</option>
    <?php foreach ($bankModel->getBanks() as $bank_row) : ?>
        <option value="<?= esc(shorten_title($bank_row['name'], 20)) ?>"><?= $bank_row['name'] ?></option>
    <?php endforeach; ?>   
</select>
</div>

<div class="col-md-2">
<label for="statusFilter" class="form-label"><?= lang('VehiclesIdentification.status') ?></label>
<select id="statusFilter" class="form-select">
    <option value="">All</option>
    <option value="Active">Active</option>
    <option value="Sold">Sold</option>
</select>
</div>

<div class="col-md-4">

</div>
</div>    



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="vehiclesDatatable" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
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
        { title: '<?= lang('VehiclesIdentification.chassis_number') ?>' },
        { title: '<?= lang('VehiclesIdentification.engine_number') ?>' },
        { title: '<?= lang('VehiclesIdentification.under_merchandise') ?>' },
        { title: '<?= lang('Banks.labelBankName') ?>' },
        { title: '<?= lang('VehiclesIdentification.merchandise_amount') ?>' },
        { title: '<?= lang('VehiclesIdentification.maturity_date') ?>' },
        { title: '<?= lang('VehiclesIdentification.year_of_manufacture') ?>' },
        { title: '<?= lang('VehiclesIdentification.status') ?>' },
        { title: '<?= lang('VehiclesIdentification.labelAction') ?>' }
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

});


$(document).ready(function () {
    var thtable = $('#vehiclesDatatable').DataTable();

$('#itemNameFilter, #underMerchandiseFilter, #bankNameFilter, #statusFilter').on('change', function () {
        thtable.column(0).search($('#itemNameFilter').val());
        thtable.column(3).search($('#underMerchandiseFilter').val());
        thtable.column(4).search($('#bankNameFilter').val());
        thtable.column(8).search($('#statusFilter').val());
        thtable.draw();
    });

});

</script>


<?php $this->endSection() ?>
