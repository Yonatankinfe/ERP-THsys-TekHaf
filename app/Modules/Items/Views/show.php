<?php $this->extend('master') ?>
<?php $this->section('main') ?>


<div class="page-head mt-3 mb-4">
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/items') ?>"
class="back">&larr;
<?= lang('Items.itemTitle') ?></a>
<h2><?= old('title', $item->title ?? '') ?> | <?= old('code', $item->code ?? '') ?></h2>

</div>

<?php if (auth()->user()->can('items.edit')): ?>
<div class="col-auto">
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1" href="<?= url_to('item-edit', $item->id) ?>"><?= lang('Items.edit') ?></a>
</div>
<?php endif ?>

</div>
</div>


<div class="bg-white p-2 p-sm-4 mb-4 border rounded-3 shadow-sm">
<div class="row mb-3">

<div class="col-md-10"> 
<div class="mb-3 row">
<label for="code" class="col-sm-2 form-label"><?= lang('Items.itemCode') ?></label>
<div class="col-sm-10">
<input type="text" id="code" name="code" class="form-control bg-light" disabled autocomplete="off" value="<?= old('code', $item->code ?? '') ?>">
</div>
</div>

<!-- Item name -->
<div class="mb-3 row">
<label for="title" class="col-sm-2 form-label"><?= lang('Items.labelName') ?></label>
<div class="col-sm-10">
<input type="text" id="title" name="title" class="form-control bg-light" disabled="" autocomplete="off" value="<?= old('title', $item->title ?? '') ?>">

</div>
</div>

<div class="row">
<!-- itemClass -->
<div class="form-group col-12 col-sm-6">
<label for="type" class="form-label">Class</label>
<select id="type" name="type" class="form-control bg-light" disabled >
    <?php foreach ($itemTypes as $key => $value) : ?>
    <?= $key ?> <?= $value ?>
    <option value="<?= $key ?>" <?php if (isset($item) && $item->type == $key) : ?>
    selected <?php endif ?>>
    <?= $value ?>
    </option>
    <?php endforeach ?>
</select> 

</div>
<!-- Category -->
<div class="form-group col-12 col-sm-6">
<label for="category_type" class="form-label">Category</label>
<input class="form-control bg-light" id="category_type" name="category_type" type="text" value="<?= old('category_type', esc(ucfirst(mb_strtolower($item->category_type))) ?? '') ?>" disabled>

</div>
</div>
</div>
</div>
</div>




<ul class="nav nav-tabs nav-fill" id="itemTabs" role="tablist" style="margin-bottom: -2px;">
<li class="nav-item" role="presentation">
<a href="#tabs-general" class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab">
General 
</a>
</li>

<li class="nav-item" role="presentation">
<a href="#tabs-notes" class="nav-link" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
Notes</a>
</li>


<li class="nav-item" role="presentation">
    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#itemhistory" type="button" role="tab" aria-controls="itemhistory" aria-selected="false"
            hx-get="<?= url_to('item-history', $item->id) ?>" hx-trigger="click once" hx-target="#itemhistory" hx-swap="innerHTML">
        <?= lang('Items.labelHistory') ?> 
    </button>
</li>

</ul>

<div class="bg-white p-2 p-sm-4 mb-4 border rounded-1 shadow-sm">
<div class="tab-content mt-4" id="itemTabsContent">
<div class="tab-pane active show" id="tabs-general" role="tabpanel">
<div class="row mt-3">
<div class="col-12 col-sm-6">
<div class="form-group mb-3">
<label for="description"><?= lang('Items.itemDescription') ?></label>
<input type="text" id="description" name="description" class="form-control bg-light" disabled="" value="<?= old('description', esc($item->description) ?? '') ?>">
<div id="description_error" class="text-danger">
</div>
</div>

<div class="row">
<div class="form-group col-md-12 mb-3">
<label for="stocking_unit_measurement"><?= lang('Items.itemStockingUnitMeasurement') ?></label>
<input type="text" id="stocking_unit_measurement" name="stocking_unit_measurement" class="form-control bg-light" disabled value="<?= old('stocking_unit_measurement', $item->stocking_unit_measurement ?? '') ?>">
</div>

<div class="form-group col-md-12 mb-3">
<label for="location"><?= lang('Items.itemLocation') ?></label>
<input type="text" id="location" name="location" class="form-control bg-light" disabled value="<?= old('location', $item->location ?? '') ?>">
<div id="location_error" class="text-danger">
</div>
</div>
</div>

<div class="row">
<div class="form-group col-md-6 mb-3">
<label for="part_number"><?= lang('Items.itemPartNumber') ?></label>
<input type="text" id="part_number" name="part_number" class="form-control bg-light" disabled value="<?= old('part_number', $item->part_number ?? '') ?>">             
</div>
<div class="form-group col-md-6 mb-3">
<label for="model_number"><?= lang('Items.labelModelNumber') ?></label>
<input type="text" id="model_number" name="model_number" class="form-control bg-light" disabled value="<?= old('model_number', $item->model_number ?? '') ?>">             
</div>

</div>

</div>
<div class="col-12 col-sm-6">
<div class="mb-3">
<label for="default_tax_rate_id">Tax rates</label>
<select class="form-control bg-light" id="default_tax_rate_id" name="default_tax_rate_id" disabled>
<?php foreach ($taxRates as $rate => $value) : ?>
    <option value="<?= $rate ?>" <?php if (isset($item) && $item->default_tax_rate_id == $rate) : ?>
    selected <?php endif ?>>
    <?= $value ?>
    </option>
<?php endforeach ?>

</select>

</div>


<div class="form-group mb-3">
<label for="price"><?= lang('Items.itemSellingPrice') ?></label>
<input type="text" id="price" name="price" class="form-control bg-light" disabled value="<?= old('price', $item->price ?? '') ?>">
<div id="selling_price_error" class="text-danger">
</div>
</div>


<div class="form-group mb-3">
<label for="price"><?= lang('Items.averageCost') ?></label>
<input type="text" id="weighted_average_cost" name="weighted_average_cost" class="form-control bg-light" disabled value="<?= old('weighted_average_cost', $item->weighted_average_cost ?? '') ?>">

</div>

<div class="row">
<div class="form-group col-md-6 mb-3">
<label for="opening_balance"><?= lang('Items.openingBalance') ?></label>
<input type="text" id="opening_balance" name="opening_balance" class="form-control bg-light" disabled value="<?= old('opening_balance', $item->opening_balance ?? '') ?>">
</div> 

<div class="form-group col-md-6 mb-3">
<label for="current_quantity"><?= lang('Items.currentStock') ?></label>
<input type="text" id="current_quantity" name="current_quantity" class="form-control bg-light" disabled value="<?= old('current_quantity', $item->current_quantity ?? '') ?>">
</div>     
</div>

<div class="row">
<div class="form-group col-md-6 mb-3">
<label for="minimum_stock"><?= lang('Items.itemMinimumStock') ?></label>
<input type="text" id="minimum_stock" name="minimum_stock" class="form-control bg-light" disabled="" value="<?= old('minimum_stock', $item->minimum_stock ?? '') ?>">
</div>

<div class="form-group col-md-6 mb-3">
<label for="reorder_quantity"><?= lang('Items.itemReOrderQuantity') ?></label>
<input type="text" id="reorder_quantity" name="reorder_quantity" class="form-control bg-light" disabled value="<?= old('reorder_quantity', $item->reorder_quantity ?? '') ?>">
</div>

</div>
</div>
</div>
</div>

<div class="tab-pane" id="tabs-notes" role="tabpanel">
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes" class="form-label">Notes</label>
<textarea id="notes" name="notes" class="form-control bg-light" disabled="" rows="8" autocomplete="notes"><?= old('notes', $item->notes ?? '') ?></textarea>
</div>
</div>
</div>

<div class="tab-pane" id="itemhistory" role="tabpanel" aria-labelledby="history-tab">
        <div class="tab-pane-loading"><?= lang('Items.loading') ?></div>
</div>

</div>
</div>


<?php $this->endSection() ?>