<?php $this->extend('master') ?>
<?php $this->section('main') ?>


<?php $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php $this->endSection() ?>



<x-page-head>
<a href="<?= site_url(ADMIN_AREA . '/tractors') ?>"
class="back">&larr;
<?= lang('VehiclesIdentification.vehicleTitle') ?></a>
<h2><?= ! is_null($vehicle->id) ? lang('VehiclesIdentification.editVehicle') : lang('VehiclesIdentification.newVehicle') ?>
</h2>
</x-page-head>



<div id="hx_response"></div>

 

<form method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>


<?= csrf_field() ?>
<?php if (! is_null($vehicle->id)) : ?>
<input type="hidden" id="id" name="id" value="<?= $vehicle->id ?>">
<input type="hidden" id="hash_id" name="hash_id" value="<?= $vehicle->hash_id ?>">
<?php endif; ?>


<x-admin-box>
<div class="mb-3 row">
<div class="col-md-10"> 

<div class="mb-3 row">
<label for="item_id" class="col-sm-2 form-label">Item name</label>
<div class="col-sm-10">

<select name="item_id" id="item_id" class="form-select select2_item_id" required="true" style="width: 100%">
                <option value="">Choose...</option>
                <?php foreach ($items as $item) : ?>
                <option value="<?= $item->id ?>" <?php if (isset($vehicle) && $vehicle->item_id == $item->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($item->title)) ?>
                        </option>
                <?php endforeach; ?>
                </select>


</div>
</div>            




<div class="mb-3 row">
<label for="chassis_number" class="col-sm-2 form-label"><?= lang('VehiclesIdentification.chassis_number') ?></label>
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
<label for="engine_number" class="col-sm-2 form-label"><?= lang('VehiclesIdentification.engine_number') ?></label>
<div class="col-sm-10">
<input  type="text" hx-target="#engine_number_error" hx-trigger="keyup changed delay:500ms"
hx-post="<?= $adminLink . 'validateField/engine_number' ?>"
id="engine_number" name="engine_number" class="form-control" autocomplete="off"
value="<?= old('engine_number', $vehicle->engine_number ?? '') ?>">
<div id="engine_number_error" class="text-danger">
<?php if (has_error('engine_number')) {
echo error('engine_number');
} ?>
</div>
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

 <div class="row g-3">

<span x-data="{underMerchandise: '<?= $vehicle->under_merchandise ?>'}">


            <div class="col-md-12">
            <!-- Under Merchandise -->
            <div class="mb-3">
                <label for="under_merchandise" class="form-label"><?= lang('VehiclesIdentification.under_merchandise') ?></label>
                <select class="form-select" id="under_merchandise" name="under_merchandise" x-model="underMerchandise">

                    
                    <option value="0" <?php if (isset($vehicle) && $vehicle->under_merchandise == 0) : ?>
selected <?php endif ?>>No</option>
                    <option value="1" <?php if (isset($vehicle) && $vehicle->under_merchandise == 1) : ?>
selected <?php endif ?>>Yes</option>
                    
                </select>
            </div>
            </div>


            <div x-show="underMerchandise === '1'" x-cloak>

                <div class="row">
             <div class="col-md-6 mb-3">
                <label for="bank_id" class="form-label"><?= lang('VehiclesIdentification.bank_name') ?></label>
                
                <select name="bank_id" id="bank_id" class="form-control select2_bank_id" style="width: 100%;">
                <option value="">Choose...</option>
                <?php foreach ($banks as $bank) : ?>
                <option value="<?= $bank->id ?>" <?php if (isset($vehicle) && $vehicle->bank_id == $bank->id) : ?>
                            selected <?php endif ?>>
                            <?= mb_strtoupper(mb_strtolower($bank->name)) ?>
                        </option>
                <?php endforeach; ?>
                </select>

             </div>

              <div class="col-md-6 mb-3">
               <label for="merchandise_amount" class="form-label"><?= lang('VehiclesIdentification.merchandise_amount') ?></label>
                <input type="number" step="0.01" class="form-control" id="merchandise_amount" name="merchandise_amount" value="<?= old('merchandise_amount', $vehicle->merchandise_amount ?? '') ?>">

             </div>

             <div class="col-md-6 mb-3">
                  <label for="merchandise_date" class="form-label"><?= lang('VehiclesIdentification.merchandise_date') ?></label>
                <input type="text" class="form-control" id="merchandise_date" name="merchandise_date" value="<?= old('merchandise_date', $vehicle->merchandise_date ?? '') ?>">
             </div>

            <div class="col-md-6 mb-3">
                  <label for="maturity_date" class="form-label"><?= lang('VehiclesIdentification.maturity_date') ?></label>
                <input type="text" class="form-control" id="maturity_date" name="maturity_date" value="<?= old('maturity_date', $vehicle->maturity_date ?? '') ?>">
             </div>

             </div>

             </div>

    </span>       

           
            <!-- Vehicle Type -->
            <div class="mb-3 d-none">
                <label for="vehicle_type" class="form-label"><?= lang('VehiclesIdentification.vehicle_type') ?></label>
                <input type="text" class="form-control" id="vehicle_type" name="vehicle_type" value="tractor">
            </div>

           

              <!-- Color -->
            <div class="mb-3 d-none">
                <label for="color" class="form-label"><?= lang('VehiclesIdentification.color') ?>Color</label>
                <input type="text" class="form-control" id="color" name="color" value="<?= old('model', $vehicle->model ?? '') ?>">
            </div>

             <div class="col-md-6">
              <label for="model" class="form-label"><?= lang('VehiclesIdentification.model') ?></label>
              <input type="text" class="form-control" id="model" name="model" value="<?= old('model', $vehicle->model ?? '') ?>">
            </div>


                   



            <div class="col-md-3">
            <?php 
            // Generate years dynamically in descending order
            $currentYear = date('Y'); // Get the current year
            $startYear = 2020; // Define the starting year
            ?>
              <label for="year_of_manufacture" class="form-label"><?= lang('VehiclesIdentification.year_of_manufacture') ?></label>
              <select class="form-select" id="year_of_manufacture" name="year_of_manufacture" required>
                    <option value="">Select year</option>
                    <?php for ($year = $currentYear; $year >= $startYear; $year--): ?>
                        <option value="<?= $year ?>" <?php if (isset($vehicle) && $vehicle->year_of_manufacture == $year) : ?>
selected <?php endif ?>><?= $year ?></option>
                    <?php endfor; ?>
                </select>
              
            </div>

             <div class="col-md-3">
              <input type="hidden" class="form-control" id="make" name="make" value="<?= old('make', $vehicle->make ?? '') ?>">
              <label for="purchase_date" class="form-label"><?= lang('VehiclesIdentification.purchase_date') ?></label>
              <input type="text" class="form-control" id="purchase_date" name="purchase_date" value="<?= old('purchase_date', $vehicle->purchase_date ?? '') ?>" readonly>
            </div>
            

          

            <div class="col-md-3 d-none">
              <label for="registration_number" class="form-label"><?= lang('VehiclesIdentification.registration_number') ?></label>
              <input type="text" class="form-control" id="registration_number" name="registration_number" value="<?= old('registration_number', $vehicle->registration_number ?? '') ?>">
            
            </div>         


    </div>      

           

 
</div>


<div class="tab-pane" id="tabs-notes">
    
<div class="row">
<div class="form-group col-12 col-lg-12">
<label for="notes"
class="form-label"><?= lang('VehiclesIdentification.notes') ?></label>
<textarea id="notes" name="notes" class="form-control" rows="8" autocomplete="notes"><?= old('notes', $vehicle->notes ?? '') ?></textarea>
</div>
</div>

</div>
</div>
</span>


<x-button-container>
<x-button><?= lang('VehiclesIdentification.saveVehicle') ?></x-button>
</x-button-container>

</x-admin-box>
</form>
<br>  
<?php $this->endSection() ?>



<?php $this->section('scripts') ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

<?php
//$nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+60 days"));
$endDateForMaturityDate = date('Y-m-d', strtotime("+365 days"));

?>

flatpickr("#purchase_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });



flatpickr("#merchandise_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });




flatpickr("#maturity_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDateForMaturityDate ?>",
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

<script>
    
$(document).ready(function() {
    $('.select2_item_id').select2();
    $('.select2_bank_id').select2();
});
</script>

<?php $this->endSection() ?>