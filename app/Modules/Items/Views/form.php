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

<a href="<?= site_url(ADMIN_AREA . '/items/categories') ?>" class="d-inline-flex align-items-center btn btn-outline-secondary text-decoration-none px-3 rounded-pill me-1" title="Item categories settings">
<i class="fas fa-cogs me-2"></i>
<span><?= lang('Items.specsSettings') ?></span>
</a>

<a href="<?= url_to('item-show', $item->id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Items.show') ?></a>
</div>
<?php endif ?>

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
<label for="is_in_active">Item status</label>
<select class="form-select" id="is_in_active" name="is_in_active" required>
    <?php $itemActive = (string) old('is_in_active', $item->is_in_active ?? '1'); ?>
    <option value="1" <?= $itemActive === '1' ? 'selected' : '' ?>>Active</option>
    <option value="0" <?= $itemActive === '0' ? 'selected' : '' ?>>Inactive</option>
</select>
<div class="form-text">Inactive items are hidden from tire specification choices.</div>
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
selected <?php endif ?>><?= $value ?></option>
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

</div>
<!-- implements Settings -->
<div id="specification-settings" x-show="openTabTekhaf === 'implements'" x-transition="" style="display: none;">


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

<x-button><?= lang('Items.save') ?></x-button>

<a href="<?= $backLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none rounded-pill px-4"><?= lang('Items.cancel') ?></a>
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
