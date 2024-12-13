<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/tractors') ?>"
class="back">&larr;
<?= lang('Vehicles.vehicleTitle') ?></a>
<h2><?= ! is_null($vehicle->id) ? lang('Vehicles.editVehicle') : lang('Vehicles.newVehicle') ?>
</h2>
</x-page-head>



<div id="hx_response"></div>



<form method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate hx-disabled-elt="find input[type='submit']">


<?= csrf_field() ?>
<?php if (! is_null($vehicle->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $vehicle->id ?>">
<?php endif; ?>


<x-admin-box>
<div class="mb-3 row">
<div class="col-md-10"> 
<div class="mb-3 row">
<label for="chassis_number" class="col-sm-2 form-label"><?= lang('Vehicles.chassis_number') ?></label>
<div class="col-sm-10">
<input type="text" hx-target="#chassis_number_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/chassis_number' ?>"
onblur="this.value=this.value.toUpperCase()"
id="chassis_number" name="chassis_number" class="form-control" autocomplete="off"
value="<?= old('chassis_number', $vehicle->chassis_number ?? '') ?>">
<div id="chassis_number_error" class="text-danger">
<?php if (has_error('chassis_number')) {
echo error('chassis_number');
} ?>
</div>
</div>
</div>
<div class="mb-3 row">
<label for="engine_number" class="col-sm-2 form-label"><?= lang('Vehicles.engine_number') ?></label>
<div class="col-sm-10">
<input  type="text" hx-target="#engine_number_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/engine_number' ?>"
id="engine_number" name="engine_number" class="form-control" autocomplete="off"
value="<?= old('engine_number', $vehicle->title ?? '') ?>">
<div id="engine_number_error" class="text-danger">
<?php if (has_error('engine_number')) {
echo error('engine_number');
} ?>
</div>
</div>
</div>
<!-- Vehicle type (stock_vehicle, service) -->
<div class="mb-3 row d-none">
<label for="type" class="col-sm-2 form-label">Vehicle class</label>
<div class="col-sm-10">


</div>
</div>
</div>
<div class="col-md-2">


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
<span x-data="{openTabTekhaf: '<?= old('category_type', $vehicle->under_merchandise ?? '0') ?>'}">


<div class="alpinejs-content mx-2 mt-3">




</div> 
</div>


<div class="tab-pane" id="tabs-notes">
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('Vehicles.notes') ?></label>
<textarea id="notes" name="notes" class="form-control" rows="8" autocomplete="notes"> </textarea>
</div>
</div>
</div>
</div>
</span>
<?= view_cell('\App\Modules\Vehicles\Libraries\VehicleCells::metaFormFields', ['item' => $vehicle]) ?>
<x-button-container>
<x-button><?= lang('Vehicles.saveVehicle') ?></x-button>
</x-button-container>

</x-admin-box>
</form>

<br/>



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