<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">  

<div class="col">  
<a href="<?= site_url(ADMIN_AREA . '/items') ?>"
class="back">&larr;
<?= lang('Items.itemTitle') ?></a>
<h2><?= ! is_null($item->id) ? lang('Items.editItem') : lang('Items.newItem') ?>
</h2>
</div>


<?php if (isset($item->id)): ?>
<div class="col-auto">
<a href="<?= url_to('item-show', $item->id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Items.show') ?></a>
</div>
<?php endif ?>

<div class="col-auto">
<a href="<?= site_url(ADMIN_AREA . '/items/categories') ?>" class="d-inline-flex align-items-center btn btn-outline-secondary text-decoration-none px-3 rounded-pill" title="Item categories settings">
<i class="fas fa-cogs me-2"></i>
<span><?= lang('Items.specsSettings') ?></span>
</a>
</div>

</div>

</x-page-head>
<?php if (isset($item) && $item->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('Items.itemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($item->deleted_at)->humanize() ?>.
<a
href="<?= url_to('recycler-restore', 'items', $item->id) ?>"><?= lang('Items.restoreItem')?></a>
</div>
<?php endif; ?>


<div id="hx_response"></div>

<form method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML">

<?= csrf_field() ?>
<?php if (! is_null($item->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $item->id ?>">
<?php endif; ?>


<?php if (! is_null($item->id)) : ?>
<div class="form-group d-none">
<label for="slug"
class="form-label"><?= lang('Items.urlSlug') ?></label>
<input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/slug' ?>"
id="slug" name="slug" class="form-control form-control-sm" autocomplete="slug"
value="<?= old('slug', $item->slug ?? '') ?>">
<p id="slug_error" class="text-danger">
<?php if (has_error('slug')) {
echo error('slug');
} ?>
</p>
</div>
<?php endif; ?>



<x-admin-box>
<div class="mb-3 row">
<div class="col-md-10"> 
<div class="mb-3 row">
<label for="staticEmail" class="col-sm-2 form-label">Code</label>
<div class="col-sm-10">
<input type="text" hx-target="#code_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/code' ?>"
onblur="this.value=this.value.toUpperCase()"
id="code" name="code" class="form-control" autocomplete="off"
value="<?= old('code', $item->code ?? '') ?>">
<div id="code_error" class="text-danger">
<?php if (has_error('code')) {
echo error('code');
} ?>
</div>
</div>
</div>
<div class="mb-3 row">
<label for="inputPassword" class="col-sm-2 form-label">Item name</label>
<div class="col-sm-10">
<input placeholder="" type="text" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/title' ?>"
id="title" name="title" class="form-control" autocomplete="off"
value="<?= old('title', $item->title ?? '') ?>">
<div id="title_error" class="text-danger">
<?php if (has_error('title')) {
echo error('title');
} ?>
</div>
</div>
</div>
<!-- Item type (stock_item, service) -->
<div class="mb-3 row d-nnone">
<label for="type" class="col-sm-2 form-label">Item class</label>
<div class="col-sm-10">
<select id="type" name="type" class="form-select">
<?php foreach ($itemTypes as $key => $value) : ?>
<option value="<?= $key ?>" <?php if (isset($item) && $item->type == $key) : ?>selected <?php endif ?>><?= $value ?></option>
<?php endforeach ?>
</select>  
</div>
</div>
</div>
<div class="col-md-2">
<div class="checkbox mb-3 d-none">
<label class="be-checkbox custom-control custom-checkbox">
<table class="phpmakerlist"><tbody><tr><td><input class="control-input" type="checkbox" name="x_IsInactive[]" value="1"> <span class="control-label">Inactive</span></td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table>
</label>
</div>
</div>
</div>
</x-admin-box>

<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">
<li class="nav-item">
<a href="#tabs-general" class="nav-link active" data-bs-toggle="tab">
General
</a>
</li>


<li class="nav-item">
<a href="#tabs-notes" class="nav-link" data-bs-toggle="tab">
Notes
</a>
</li>
</ul>


<x-admin-box>

<div class="tab-content">
<div class="tab-pane active show" id="tabs-general">
    
<input type="hidden" id="category_type" name="category_type" value="<?= old('category_type', $item->category_type ?? 'spareparts') ?>">

<span x-data="{openTabTekhaf: '<?= old('category_type', $item->category_type ?? 'spareparts') ?>'}">
<div class="row mt-3">
<div class="col-12 col-sm-6">

<div class="form-group mb-3">
<label class="label" for="category_id"><?= lang('Items.itemCategory') ?></label>
<select class="form-select" id="category_id" name="category_id">
    <option value=""><?= lang('Items.selectCategory') ?></option>
    <?php foreach ($itemCategories as $id => $name) : ?>
        <option value="<?= $id ?>" <?php if ((int) old('category_id', $item->category_id ?? 0) === (int) $id) : ?>selected <?php endif ?>>
            <?= esc($name) ?>
        </option>
    <?php endforeach ?>
</select>
</div>  


<div class="form-group mb-3">
<label for="description"><?= lang('Items.itemDescription') ?></label>
<input type="text" id="description" name="description" hx-target="#description_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/description' ?>"
class="form-control" autocomplete="off" value="<?= old('description', $item->description ?? '') ?>">
<div id="description_error" class="text-danger">
<?php if (has_error('description')) {
echo error('description');
} ?>
</div>
</div>


<div class="row">
<div class="form-group col-md-6 mb-3">
<label for="part_number"><?= lang('Items.itemPartNumber') ?></label>
<input type="text" id="part_number" name="part_number" class="form-control" autocomplete="off"
value="<?= old('part_number', $item->part_number ?? '') ?>">             
</div>
<div class="form-group col-md-6 mb-3">
<label for="model_number"><?= lang('Items.labelModelNumber') ?></label>
<input type="text" id="model_number" name="model_number" class="form-control" maxlength="20" autocomplete="off"
value="<?= old('model_number', $item->model_number ?? '') ?>">             
</div>
</div>


<div class="form-group mb-3">
<label for="model_year"><?= lang('Items.labelModelYear') ?></label>
<input type="text" id="model_year" name="model_year" class="form-control" minlength="4" maxlength="4" autocomplete="off"
value="<?= old('model_year', $item->model_year ?? '') ?>">             
</div>
<div class="row d-none">
<div class="form-group col-md-6 mb-3">
<label for="engine_number">Engine number</label>
<input type="text" id="engine_number" name="engine_number" class="form-control" autocomplete="off"
value="<?= old('engine_number', $item->engine_number ?? '') ?>">             
</div>
<div class="form-group col-md-6 mb-3">
<label for="chassis_number">Chassis number</label>
<input type="text" id="chassis_number" name="chassis_number" class="form-control" autocomplete="off"
value="<?= old('chassis_number', $item->chassis_number ?? '') ?>">             
</div>
</div>
<div class="form-group mb-3">
<label for="manufacturer_name"><?= lang('Items.labelManufacturerName') ?></label>
<input type="text" id="manufacturer_name" name="manufacturer_name" class="form-control" autocomplete="off"
value="<?= old('manufacturer_name', $item->manufacturer_name ?? '') ?>">             
</div>
</div>
<div class="col-12 col-sm-6">
<div class="mb-3">
<label for="default_tax_rate_id">Tax rate</label>

<select class="form-select" id="default_tax_rate_id" name="default_tax_rate_id">

<?php foreach ($taxRates as $rate => $value) : ?>
    <option value="<?= $rate ?>" <?php if (isset($item) && $item->default_tax_rate_id == $rate) : ?>
    selected <?php endif ?>>
    <?= $value ?>
    </option>
<?php endforeach ?>

</select>







</div>
<div class="form-group mb-3">
<label for="stocking_unit_measurement"><?= lang('Items.itemStockingUnitMeasurement') ?></label>
<select class="form-select" id="stocking_unit_measurement" name="stocking_unit_measurement" class="form-select">
<?php foreach ($itemStockingUnitMeasurements as $key => $value) : ?>
<option value="<?= $key ?>" <?php if (isset($item) && $item->stocking_unit_measurement == $key) : ?>
selected <?php endif ?>>
<?= $value ?>
</option>
<?php endforeach ?>
</select>
</div>
<div class="form-group mb-3">
<label for="location"><?= lang('Items.itemLocation') ?></label>
<input type="text" 
id="location" name="location" class="form-control" autocomplete="location"
value="<?= old('location', $item->location ?? '') ?>">
<div id="location_error" class="text-danger">
<?php if (has_error('location')) {
echo error('location');
} ?>
</div>
</div>


<div class="form-group mb-3">
<label for="price">Selling price</label>
<input type="text" hx-target="#price_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/price' ?>"
id="price" name="price" class="form-control" autocomplete="off"
value="<?= old('price', $item->price ?? '0.00') ?>">
<div id="price_error" class="text-danger">
<?php if (has_error('price')) {
echo error('price');
} ?>
</div>
</div>


<div class="form-group mb-3">
<label for="weighted_average_cost"><?= lang('Items.weightedAverageCost') ?></label>
<input type="text" hx-target="#weighted_average_cost_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/weighted_average_cost' ?>"
id="weighted_average_cost" name="weighted_average_cost" class="form-control" autocomplete="off"
value="<?= old('weighted_average_cost', $item->weighted_average_cost ?? '1.00') ?>">
<div id="weighted_average_cost_error" class="text-danger">
<?php if (has_error('weighted_average_cost')) {
echo error('weighted_average_cost');
} ?>
</div>
</div>


<div class="form-group mb-3 d-none">
<label for="quantity"><?= lang('Items.itemQuantity') ?></label>
<input type="text" hx-target="#quantity_error"
hx-post="<?= $adminLink . 'validateField/quantity' ?>"
id="quantity" name="quantity" class="form-control" autocomplete="quantity"
value="<?= old('quantity', $item->quantity ?? '') ?>" rreadonly>
<div id="quantity_error" class="text-danger">
<?php if (has_error('quantity')) {
echo error('quantity');
} ?>
</div>
</div>


<div class="row">
<div class="form-group col-md-6 mb-3">
<label for="opening_balance"><?= lang('Items.openingBalance') ?></label>
<input type="text" hx-target="#opening_balance_error"
hx-post="<?= $adminLink . 'validateField/opening_balance' ?>"
id="opening_balance" name="opening_balance" class="form-control" autocomplete="off"
value="<?= old('opening_balance', $item->opening_balance ?? '') ?>">
<div id="opening_balance_error" class="text-danger">
<?php if (has_error('opening_balance')) {
echo error('opening_balance');
} ?>
</div>
</div> 

<div class="form-group col-md-6 mb-3">
<label for="current_quantity"><?= lang('Items.currentStock') ?></label>
<input type="text" id="current_quantity" name="current_quantity" class="form-control bg-light" value="<?= old('current_quantity', $item->current_quantity ?? '') ?>" readonly>
</div>     
</div>


<div class="row">
    <div class="form-group col-md-6 mb-3">
<label for="minimum_stock"><?= lang('Items.itemMinimumStock') ?></label>
<input type="text" hx-target="#minimum_stock_error"
hx-post="<?= $adminLink . 'validateField/minimum_stock' ?>"
id="minimum_stock" name="minimum_stock" class="form-control" autocomplete="off"
value="<?= old('minimum_stock', $item->minimum_stock ?? '') ?>">
<div id="minimum_stock_error" class="text-danger">
<?php if (has_error('minimum_stock')) {
echo error('minimum_stock');
} ?>
</div>

</div>

<div class="form-group col-md-6 mb-3">
<label for="reorder_quantity"><?= lang('Items.itemReOrderQuantity') ?></label>
<input type="text" hx-target="#reorder_quantity_error"
hx-post="<?= $adminLink . 'validateField/reorder_quantity' ?>"
id="reorder_quantity" name="reorder_quantity" class="form-control" autocomplete="off"
value="<?= old('reorder_quantity', $item->reorder_quantity ?? '') ?>">
<div id="reorder_quantity_error" class="text-danger">
<?php if (has_error('reorder_quantity')) {
echo error('reorder_quantity');
} ?>
</div>


</div>
    
</div>



</div>
</div>
<div class="alpinejs-content mx-2 mt-3">
<div id="specification-settings" x-show="openTabTekhaf === 'spareparts'" x-transition="">
</div>

<div id="specification-settings" x-show="openTabTekhaf === 'tractors'" x-transition="" style="display: none;">
<div class="row">

<hr>

<legend>Specifications for tractor</legend>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_type" name="engine_type" placeholder="" value="<?= old('engine_type', $item->engine_type ?? '') ?>">
<label for="engine_type">Engine type</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_size" name="engine_size" placeholder="" value="<?= old('engine_size', $item->engine_size ?? '') ?>">
<label for="engine_size">Engine size</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_hp_category" name="engine_hp_category" placeholder="" value="<?= old('engine_hp_category', $item->engine_hp_category ?? '') ?>">
<label for="engine_hp_category">Engine HP category</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_number_of_cylinder" name="engine_number_of_cylinder" placeholder="" value="<?= old('engine_number_of_cylinder', $item->engine_number_of_cylinder ?? '') ?>">
<label for="engine_number_of_cylinder">Engine number of cylinder</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_aspiration" name="engine_aspiration" placeholder="" value="<?= old('engine_aspiration', $item->engine_aspiration ?? '') ?>">
<label for="engine_aspiration">Engine aspiration</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_bore_stroke_mm" name="engine_bore_stroke_mm" placeholder="" value="<?= old('engine_bore_stroke_mm', $item->engine_bore_stroke_mm ?? '') ?>">
<label for="engine_bore_stroke_mm">Engine bore stroke (mm)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_displacement_cc" name="engine_displacement_cc" placeholder="" value="<?= old('engine_displacement_cc', $item->engine_displacement_cc ?? '') ?>">
<label for="engine_displacement_cc">Engine displacement (cc)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_torgue_mm" name="engine_torgue_mm" placeholder="" value="<?= old('engine_torgue_mm', $item->engine_torgue_mm ?? '') ?>">
<label for="engine_torgue_mm">Engine torgue (mm)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_compresison_ratio" name="engine_compresison_ratio" placeholder="" value="<?= old('engine_compresison_ratio', $item->engine_compresison_ratio ?? '') ?>">
<label for="engine_compresison_ratio">Engine compresison ratio</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_rate_prm_mm" name="engine_rate_prm_mm" value="<?= old('engine_rate_prm_mm', $item->engine_rate_prm_mm ?? '') ?>" placeholder="">
<label for="engine_rate_prm_mm">Engine rate prm (mm)</label>
</div>
</div>
<div class="col-12">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="engine_air_cleaner" name="engine_air_cleaner" value="<?= old('engine_air_cleaner', $item->engine_air_cleaner ?? '') ?>" placeholder="">
<label for="engine_air_cleaner">Engine air cleaner</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="fuel_efficiency" name="fuel_efficiency" value="<?= old('fuel_efficiency', $item->fuel_efficiency ?? '') ?>" placeholder="">
<label for="fuel_efficiency">Fuel efficiency</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="fuel_type" name="fuel_type" value="<?= old('fuel_type', $item->fuel_type ?? '') ?>" placeholder="">
<label for="fuel_type">Fuel type</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="transmission_drive" name="transmission_drive" value="<?= old('transmission_drive', $item->transmission_drive ?? '') ?>" placeholder="">
<label for="transmission_drive">Transmission drive</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="transmission_clutch" name="transmission_clutch" value="<?= old('transmission_clutch', $item->transmission_clutch ?? '') ?>" placeholder="">
<label for="transmission_clutch">Transmission clutch</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="transmission_gear_box" name="transmission_gear_box" value="<?= old('transmission_gear_box', $item->transmission_gear_box ?? '') ?>" placeholder="">
<label for="transmission_gear_box">Transmission gear box</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="transmission_details" name="transmission_details" value="<?= old('transmission_details', $item->transmission_details ?? '') ?>" placeholder="">
<label for="transmission_details">Transmission details</label>
</div>
</div>
<div class="col-md">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="speed_minimum" name="speed_minimum" value="<?= old('speed_minimum', $item->speed_minimum ?? '') ?>" placeholder="">
<label for="speed_minimum">Speed minimum</label>
</div>
</div>
<div class="col-md">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="speed_maximum" name="speed_maximum" value="<?= old('speed_maximum', $item->speed_maximum ?? '') ?>" placeholder="">
<label for="speed_maximum">Speed maximum</label>
</div>
</div>
<div class="col-12">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="brake_description" name="brake_description" value="<?= old('brake_description', $item->brake_description ?? '') ?>" placeholder="">
<label for="brake_description">Brake description</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="brake_type_of_actuation" name="brake_type_of_actuation" value="<?= old('brake_type_of_actuation', $item->brake_type_of_actuation ?? '') ?>" placeholder="">
<label for="brake_type_of_actuation">Brake type of actuation</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="brake_parking_brake" name="brake_parking_brake" value="<?= old('brake_parking_brake', $item->brake_parking_brake ?? '') ?>" placeholder="">
<label for="brake_parking_brake">Brake parking brake</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="brake_type" name="brake_type" value="<?= old('brake_type', $item->brake_type ?? '') ?>" placeholder="">
<label for="brake_type">Brake type</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="power_take_off_rpm" name="power_take_off_rpm" value="<?= old('power_take_off_rpm', $item->power_take_off_rpm ?? '') ?>" placeholder="">
<label for="power_take_off_rpm">Power take off rpm</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="power_take_off_actuation" name="power_take_off_actuation" value="<?= old('power_take_off_actuation', $item->power_take_off_actuation ?? '') ?>" placeholder="">
<label for="power_take_off_actuation">Power take off actuation</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="power_take_off" name="power_take_off" value="<?= old('power_take_off', $item->power_take_off ?? '') ?>" placeholder="">
<label for="power_take_off">Power take off</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="electrical_battery" name="electrical_battery" value="<?= old('electrical_battery', $item->electrical_battery ?? '') ?>" placeholder="">
<label for="electrical_battery">Electrical battery</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="electrical_alternator" name="electrical_alternator" value="<?= old('electrical_alternator', $item->electrical_alternator ?? '') ?>" placeholder="">
<label for="electrical_alternator">Electrical alternator</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="electrical_trailer_socket" name="electrical_trailer_socket" value="<?= old('electrical_trailer_socket', $item->electrical_trailer_socket ?? '') ?>" placeholder="">
<label for="electrical_trailer_socket">Electrical trailer socket</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="electrical_starter_motor" name="electrical_starter_motor" value="<?= old('electrical_starter_motor', $item->electrical_starter_motor ?? '') ?>" placeholder="">
<label for="electrical_starter_motor">Electrical starter motor</label>
</div>
</div>
<div class="col-12">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="steering_type" name="steering_type" value="<?= old('steering_type', $item->steering_type ?? '') ?>" placeholder="">
<label for="steering_type">Steering type</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="hydraulic_lifting_capacity" name="hydraulic_lifting_capacity" value="<?= old('hydraulic_lifting_capacity', $item->hydraulic_lifting_capacity ?? '') ?>" placeholder="">
<label for="hydraulic_lifting_capacity">Hydraulic lifting capacity</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="hydraulic_three_point_linkage" name="hydraulic_three_point_linkage" value="<?= old('hydraulic_three_point_linkage', $item->hydraulic_three_point_linkage ?? '') ?>" placeholder="">
<label for="hydraulic_three_point_linkage">Hydraulic three point linkage</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="hydraulic_draft_control" name="hydraulic_draft_control" value="<?= old('hydraulic_draft_control', $item->hydraulic_draft_control ?? '') ?>" placeholder="">
<label for="hydraulic_draft_control">Hydraulic draft control</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="hydraulic_auxiliary_circuit" name="hydraulic_auxiliary_circuit" value="<?= old('hydraulic_auxiliary_circuit', $item->hydraulic_auxiliary_circuit ?? '') ?>" placeholder="">
<label for="hydraulic_auxiliary_circuit">Hydraulic auxiliary circuit</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="hydraulic_number_of_spool_valve" name="hydraulic_number_of_spool_valve" value="<?= old('hydraulic_number_of_spool_valve', $item->hydraulic_number_of_spool_valve ?? '') ?>" placeholder="">
<label for="hydraulic_number_of_spool_valve">Hydraulic number of spool valve</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<select class="form-select" id="neutral_safety_switch" name="neutral_safety_switch">
<option value="1">Yes</option>
<option value="2">No</option>
</select>
<label for="floatingSelect">Neutral safety switch</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<select class="form-select" id="pto_safety_switch" name="pto_safety_switch" value="<?= old('pto_safety_switch', $item->pto_safety_switch ?? '') ?>">
<option value="1">Yes</option>
<option value="2">No</option>
</select>
<label for="floatingSelect">PTO safety switch</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<select class="form-select" id="clutch_safety_switch" name="clutch_safety_switch">
<option value="1">Yes</option>
<option value="2">No</option>
</select>
<label for="floatingSelect">Clutch safety switch</label>
</div>
</div>

<!-- Capacity (Liter) -->
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="capacity_fuel_tank_liter" name="capacity_fuel_tank_liter" value="<?= old('capacity_fuel_tank_liter', $item->capacity_fuel_tank_liter ?? '') ?>" placeholder="">
<label for="capacity_fuel_tank_liter">Capacity fuel tank liter</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" id="capacity_engine_oil" name="capacity_engine_oil" value="<?= old('capacity_engine_oil', $item->capacity_engine_oil ?? '') ?>" placeholder="">
<label for="capacity_engine_oil">Capacity engine oil</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('capacity_hydraulic_transmission', $item->capacity_hydraulic_transmission ?? '') ?>" id="capacity_hydraulic_transmission" name="capacity_hydraulic_transmission" placeholder="">
<label for="capacity_hydraulic_transmission">Capacity hydraulic transmission</label>
</div>
</div>
<!-- Turning circle (m) -->
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('turning_circle_without_brake', $item->turning_circle_without_brake ?? '') ?>" id="turning_circle_without_brake" name="turning_circle_without_brake" placeholder="">
<label for="turning_circle_without_brake">Turning circle without brake</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('turning_circle_with_brake', $item->turning_circle_with_brake ?? '') ?>" id="turning_circle_with_brake" name="turning_circle_with_brake" placeholder="">
<label for="turning_circle_with_brake">Turning circle with brake </label>
</div>
</div>
<!-- Tyre -->
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('tyre_front', $item->tyre_front ?? '') ?>" id="tyre_front" name="tyre_front" placeholder="">
<label for="tyre_front">Tyre front</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('tyre_rear', $item->tyre_rear ?? '') ?>" id="tyre_rear" name="tyre_rear" placeholder="">
<label for="tyre_rear">Tyre rear </label>
</div>
</div>
<!-- Dimension and weight (+/-5%) -->
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('gross_weight_kg', $item->gross_weight_kg ?? '') ?>" id="gross_weight_kg" name="gross_weight_kg" placeholder="">
<label for="gross_weight_kg">Gross weight (kg)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('dimension_wheel_base_mm', $item->dimension_wheel_base_mm ?? '') ?>" id="dimension_wheel_base_mm" name="dimension_wheel_base_mm" placeholder="">
<label for="dimension_wheel_base_mm">Dimension wheel base (mm)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('dimension_total_length_mm', $item->dimension_total_length_mm ?? '') ?>" id="dimension_total_length_mm" name="dimension_total_length_mm" placeholder="">
<label for="dimension_total_length_mm">Dimension total length (mm)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('dimension_total_width_mm', $item->dimension_total_width_mm ?? '') ?>" id="dimension_total_width_mm" name="dimension_total_width_mm" placeholder="">
<label for="dimension_total_width_mm">Dimension total width (mm)</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('dimension_ground_clear_mm', $item->dimension_ground_clear_mm ?? '') ?>" id="dimension_ground_clear_mm" name="dimension_ground_clear_mm" placeholder="">
<label for="dimension_ground_clear_mm">Dimension ground clear (mm)</label>
</div>
</div>
</div>
</div>
<!-- implements Settings -->
<div id="specification-settings" x-show="openTabTekhaf === 'implements'" x-transition="" style="display: none;">
<div class="row">
    <hr>
<legend>Specifications for Disc plough</legend>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('number_of_disk', $item->number_of_disk ?? '') ?>" id="number_of_disk" name="number_of_disk" placeholder="">
<label for="number_of_disk">Number of disk</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('disc_diameter', $item->disc_diameter ?? '') ?>" id="disc_diameter" name="disc_diameter" placeholder="">
<label for="disc_diameter">Disc diameter</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('working_width', $item->working_width ?? '') ?>" id="working_width" name="working_width" placeholder="">
<label for="working_width">Working width</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('working_depth', $item->working_depth ?? '') ?>" id="working_depth" name="working_depth" placeholder="">
<label for="working_depth">Working depth</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('frame', $item->frame ?? '') ?>" id="frame" name="frame" placeholder="">
<label for="frame">Frame</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('bearing_in_disc_and_furrow_roller', $item->bearing_in_disc_and_furrow_roller ?? '') ?>" id="bearing_in_disc_and_furrow_roller" name="bearing_in_disc_and_furrow_roller" placeholder="">
<label for="bearing_in_disc_and_furrow_roller">Bearing in disc and furrow roller</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('disc_adjustment', $item->disc_adjustment ?? '') ?>" id="disc_adjustment" name="disc_adjustment" placeholder="">
<label for="disc_adjustment">Disc adjustment</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('furrow_wheel', $item->furrow_wheel ?? '') ?>" id="furrow_wheel" name="furrow_wheel" placeholder="">
<label for="furrow_wheel">Furrow wheel</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('blade_type', $item->blade_type ?? '') ?>" id="blade_type" name="blade_type" placeholder="">
<label for="blade_type">Blade type</label>
</div>
</div>
<div class="col-md-6">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('scrapers', $item->scrapers ?? '') ?>" id="scrapers" name="scrapers" placeholder="">
<label for="scrapers">Scrapers</label>
</div>
</div>
<!--  -->
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('hitching_type', $item->hitching_type ?? '') ?>" id="hitching_type" name="hitching_type" placeholder="">
<label for="hitching_type">Hitching type</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('power_requirement', $item->power_requirement ?? '') ?>" id="power_requirement" name="power_requirement" placeholder="">
<label for="power_requirement">Power requirement</label>
</div>
</div>
<div class="col-md-4">
<div class="form-floating mb-3">
<input type="text" class="form-control" value="<?= old('disc_distance', $item->disc_distance ?? '') ?>" id="disc_distance" name="disc_distance" placeholder="">
<label for="disc_distance">Disc distance</label>
</div>
</div>
</div>
</div>
<!-- SMTP Settings -->
<div id="specification-settings" x-show="openTabTekhaf === 'smtp'" x-transition="" style="display: none;">
</div>
</div> 
</div>


<div class="tab-pane" id="tabs-notes">
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('Items.itemNotes') ?></label>
<textarea id="notes" name="notes" class="form-control" rows="8"
autocomplete="notes"><?= old('notes', $item->notes ?? '') ?></textarea>
</div>
</div>
</div>
</div>
</span>
<?= view_cell('\App\Modules\Items\Libraries\ItemCells::metaFormFields', ['item' => $item]) ?>
<x-button-container>
<x-button><?= lang('Items.saveItem') ?></x-button>
</x-button-container>

</x-admin-box>
</form>

    
<script>
  // Initialize Flatpickr on the input field with the ID "date"
  flatpickr("#proforma_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    maxDate: "today",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });
<?php
$due_date = date('Y-m-d', strtotime("+60 days"));
?>

flatpickr("#due_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    maxDate: "<?= $due_date ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>

<?php $this->endSection() ?>