<?php
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

$userId = auth()->id();
$user = $userModel->find($userId);
$defaultReportedByFullName = $user->first_name . ' ' . $user->last_name;

$reportedById = $request->reported_by ?? $userId;
$userReportedBy = $userModel->find($reportedById);
$reportedByFullName = $userReportedBy->first_name . ' ' . $userReportedBy->last_name;

$now = date('Y-m-d H:i:s');
$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+60 days"));
$endDateForMaturityDate = date('Y-m-d', strtotime("+365 days"));
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= url_to('maintenancerequest-list') ?>"
class="back">&larr;
<?= lang('Maintenance.maintenanceRequestTitle') ?>
</a>
<h2><?= ! is_null($request->id) ? lang('Maintenance.editMaintenanceRequest') : lang('Maintenance.newMaintenanceRequest') ?></h2>
</div>
<?php if (is_null($request->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('maintenancerequest-new') ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">New</a>
</div>
<?php endif ?>

<!-- Show -->   
<?php if (isset($request->id)): ?>
<div class="col-auto">
<a href="<?= url_to('maintenancerequest-show', $request->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill"><?= lang('Maintenance.show') ?></a>
</div>
<?php endif ?>
</div>
</x-page-head>

<?= $request->status ?>
<div id="hx_response"></div>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($request->id)): ?>
<?= renderStepper($request->status, 'maintenance_request') ?>

<?php else: ?>
<?= renderStepper('requested', 'maintenance_request') ?>  
<?php endif ?>
</div>
</div>

<form id="myForm" method="post" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

    <?= csrf_field() ?>

    <?php if (! is_null($request->id)) : ?>
    <input type="hidden" id="id" name="id" value="<?= $request->id ?>">
    <?php endif; ?>

    <?php if (! is_null($request->hash_id)) : ?>
    <input type="hidden" id="hash_id" name="hash_id" value="<?= $request->hash_id ?>">
    <?php endif; ?>
    
    <input type="hidden"  id="client_id" name="client_id" value="<?= old('client_id', $request->client_id ?? '') ?>">

    <x-admin-box>

    <div class="row">
                 
    <input type="hidden" id="reported_by" name="reported_by" value="<?= old('reported_by', $request->reported_by ?? $userId) ?>">    

    <div class="col-sm-5">
    <label for="vehicle_id" class="form-label"><?= lang('Maintenance.plateNumber') ?></label>
    <select name="vehicle_id" id="vehicle_id" class="form-select select2_vehicle_id" required="true" style="width: 100%">
    <option value=""><?= lang('Maintenance.choose') ?></option>
    <?php foreach ($vehicles as $vehicle) : ?>
    <option value="<?= $vehicle->id ?>" <?php if (isset($request) && $request->vehicle_id == $vehicle->id) : ?>
    selected <?php endif ?>>
    <?= $vehicle->plate_number ?>
    </option>
    <?php endforeach; ?>
    </select>
    </div>


    <div class="col-sm-4">

    <div class="mb-3">
    <label for="requested_date" class="form-label"><?= lang('Maintenance.requestedDate') ?></label>
    <input type="text" class="form-control" id="requested_date" name="requested_date" placeholder="<?= lang('Maintenance.requestedDate') ?>" value="<?= old('requested_date', $request->requested_date ?? $now) ?>" readonly>
    </div>

    <div class="row">
    <div class="col-md-6">

            <?php if (! is_null($request->id)) : ?>
    <div class="mb-3">
    <label for="start_date" class="form-label"><?= lang('Maintenance.startDate') ?></label>
    <input type="text" class="form-control" id="start_date" name="start_date" placeholder="<?= lang('Maintenance.startDate') ?>" value="<?= old('start_date', $request->start_date ?? '') ?>" readonly>
    </div>
    <?php endif; ?>

    </div>

    <div class="col-md-6">

    <?php if (! is_null($request->id)) : ?>
    <div class="mb-3">
    <label for="end_date" class="form-label"><?= lang('Maintenance.endDate') ?></label>
    <input type="text" class="form-control" id="end_date" name="end_date" placeholder="<?= lang('Maintenance.endDate') ?>" value="<?= old('end_date', $request->end_date ?? '') ?>" readonly>
    </div>
    <?php endif; ?>

    </div>
    </div>
    </div>

    <div class="col-sm-3">

    <div class="mb-3">
    <label for="order_number" class="form-label"><?= lang('Maintenance.orderNumber') ?></label>
    <input type="text" class="form-control" id="order_number" name="order_number" placeholder="" value="<?= old('order_number', $request->order_number ?? $orderNumber) ?>" readonly>
    </div>

    <div class="mb-3">
    <label for="reportedBy" class="form-label"><?= lang('Maintenance.labelRequestedBy') ?></label>
    <input type="text" class="form-control" id="reportedBy" name="reportedBy" placeholder="<?= lang('Maintenance.labelRequestedBy') ?>" value="<?= old('reportedByFullName', $reportedByFullName ?? $defaultReportedByFullName) ?>" readonly>
    </div>

    <?php if (! is_null($request->id)) : ?>
        <?php if (! is_null($request->assigned_mechanic)): ?>
        <?php
        $mechanic = $userModel->find($request->assigned_mechanic);
        $mechanicFullname = $mechanic->first_name . ' ' . $mechanic->last_name;
        ?>
    <?php endif; ?>
        
    
    <div class="mb-3">
    <label for="assigned_mechanic" class="form-label"><?= lang('Maintenance.labelAssignedMechanic') ?></label>
    <input type="hidden" class="form-control" id="assigned_mechanic" name="assigned_mechanic" placeholder="<?= lang('Maintenance.labelAssignedMechanic') ?>" value="<?= old('assigned_mechanic', $request->assigned_mechanic ?? '') ?>" readonly>

    <input type="text" class="form-control" id="assigned_mechanic_fullname" name="assigned_mechanic_fullname" placeholder="<?= lang('Maintenance.labelAssignedMechanic') ?>" value="<?= old('mechanicFullname', $mechanicFullname ?? '') ?>" readonly>
    </div>
    
    <?php endif; ?>


    </div>

    </div>

    </x-admin-box>

    <div class="row mb-3">
    <div class="col-md-5">
    <label for="type" class="form-label"><?= lang('Maintenance.headingType') ?></label>
    
                        <select id="type" name="type" class="form-select">
                            
                            <?php foreach ($requestTypes as $key => $value) : ?>
                            <option value="<?= $key ?>" <?php if (isset($request) && $request->type == $key) : ?>
                                selected <?php endif ?>>
                                <?= $value ?>
                            </option>
                            <?php endforeach ?>
                        </select>

    </div>

    <div class="col-md-4">
    <label for="severity" class="form-label"><?= lang('Maintenance.headingSeverity') ?></label>
     
      <select id="severity" name="severity" class="form-select">

                            <?php foreach ($requestSeverity as $key => $value) : ?>
                            <option value="<?= $key ?>" <?php if (isset($request) && $request->severity == $key) : ?>
                                selected <?php endif ?>>
                                <?= $value ?>
                            </option>
                            <?php endforeach ?>
                        </select>
    </div>

    <div class="col-md-3">
            
    <label for="status" class="form-label"><?= lang('Maintenance.status') ?></label>
    <input type="text" class="form-control" id="status" name="status" placeholder="<?= lang('Maintenance.status') ?>" value="<?= old('status', $request->status ?? 'requested') ?>" readonly>
    
    </div>

    </div>



<x-admin-box>
<div class="row">

    <div class="col-md-12 mb-3">
        <label for="problem_description" class="form-label"><?= lang('Maintenance.problemDescription') ?></label>
        <textarea name="problem_description" id="problem_description" class="form-control"><?= old('problem_description', $request->problem_description ?? '') ?></textarea>
        <?php if (isset($errors['problem_description'])): ?>
            <div class="text-danger"><?= $errors['problem_description'] ?></div>
        <?php endif; ?>
    </div>

</div>


<?php if ($request->status !== 'completed') : ?>    
<x-button-container>
<x-button><?= lang('Maintenance.save') ?></x-button>
</x-button-container>
<?php endif; ?>

</x-admin-box>
</form>

<?php $this->endSection() ?>



<?php $this->section('scripts') ?>

<script>

new TomSelect('#vehicle_id',{
    maxOptions: null,
    valueField: 'id',
    labelField: 'title',
    searchField: 'title',
    sortField: 'title',
    create: false
});



flatpickr("#rrequested_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $endDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });



flatpickr("#sstart_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });




flatpickr("#eend_date", {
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

<?php $this->endSection() ?>