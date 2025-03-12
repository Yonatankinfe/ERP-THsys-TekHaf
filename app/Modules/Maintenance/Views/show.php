<?php
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;

$userModel = new UserModel();
$userId = auth()->id();
$user = $userModel->find($userId);

$reportedBy = $request->reported_by;
$reportedByData = $userModel->find($reportedBy);
$reportedByFirstName = $reportedByData->first_name ?? 'Unknown';
$reportedByLastName = $reportedByData->last_name ?? 'Unknown';
$reportedByFullName = $reportedByFirstName . ' ' . $reportedByLastName;
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<x-page-head>
<div class="row">
<div class="col">    
<a href="<?= url_to('maintenancerequest-list') ?>" class="back">&larr; <?= lang('Maintenance.maintenanceRequestTitle') ?></a>



<h2><?= lang('Maintenance.labelMaintenanceRequest') ?>: <?= esc($request->order_number) ?></h2>
</div>


<div class="col-auto">
<?php if ($request->status == 'in_progress'): ?>

<button type="button" class="btn btn-primary me-1 d-none" data-bs-toggle="modal" data-bs-target="#activityModal"><?= lang('Maintenance.newActivity') ?>99</button>   

<a class="btn btn-primary text-decoration-none me-1"
hx-get="<?= url_to('maintenance-activity-new' , $request->hash_id); ?>"
hx-target="#modals-container"
hx-trigger="click"
hx-swap="innerHTML"
_="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
<?= lang('Maintenance.newActivity') ?>
</a>

<?php endif; ?>

<?php if ($user->inGroup('superadminpause') || $request->status == 'requested'): ?>

<button type="button" class="btn btn-primary me-1" 
hx-get="<?= url_to('maintenancerequest-start-request-form', $request->hash_id) ?>"  
hx-target='#modals-container' 
hx-trigger="click" 
hx-swap='innerHTML' 
_='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Maintenance.labelStartMaintenance') ?>
</button>

<?php endif; ?>

<?php if (auth()->user()->can('maintenancerequest.edit')): ?>
<a href="<?= url_to('maintenancerequest-edit', $request->hash_id) ?>" class="btn btn-primary text-decoration-none"><?= lang('Maintenance.editMaintenanceRequest') ?></a>  
<?php endif ?> 

</div>


</div>
</x-page-head>

<div id="requestStatus">

</div>


<div class="row mb-5">
<div class="col-12 col-sm-12 col-md-8 mb-3">
<div class="card mb-4 border rounded-3 shadow-sm h-100">
<div class="card-body" style="min-height: 200px;">
<div class="row">
<div class="col-md-7">
<h5><?= lang('Maintenance.labelMaintenanceRequestDetails') ?></h5>

<div class="mb-1">
<?= lang('Maintenance.plateNumber') ?>: <?= $vehicle->plate_number ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.requestedDate') ?>: <?= esc(date('d-M-Y', strtotime($request->requested_date))) ?> (<?= $request->requested_date !== null ? custom_humanize($request->requested_date) : '' ?>)
</div>

<div class="mb-1">
<?= lang('Maintenance.description') ?>: <?= esc($request->problem_description) ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.requestedBy') ?>: <?= $reportedByFullName ?? '' ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.status') ?>: <?= getMaintenanceRequestStatusBadge(esc($request->status)) ?>
</div>

<p class="mb-0 mt-3"><strong><?= lang('Maintenance.history') ?></strong></p>

<div class="text-secondary"><?= lang('Maintenance.createdAt') ?>: <?=  date('H:i - d-M-y', strtotime($request->created_at)) ?> (<?= $request->created_at !== null ? $request->created_at->humanize() : '' ?>)</div> 
<div class="text-secondary"><?= lang('Maintenance.lastEdited') ?>: <?=  date('H:i - d-M-y', strtotime($request->updated_at)) ?> (<?= $request->updated_at !== null ? $request->updated_at->humanize() : '' ?>)</div> 

</div>
<div class="col-md-5">
<h5><?= lang('Maintenance.labelMechanicDetails') ?></h5>

<div class="mb-1">
<b><?= $mechanic->first_name ?? 'Unassigned' ?> <?= $mechanic->last_name ?? '' ?></b>
</div>

</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-sm-12 col-md-4 mb-3">
<div class="card mb-4 border rounded-3 shadow-sm h-100">
<div class="card-body">
<h5><?= lang('Vehicles.vehicleDetails') ?></h5>

<div class="mb-1">
<?= lang('Vehicles.plateNumber') ?>: <?= $vehicle->plate_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.brand') ?>: <?= standardize_name($vehicle->brand) ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.vehicleType') ?>: <?= standardize_name($vehicle->vehicle_type) ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.chassisNumber') ?>: <?= $vehicle->chassis_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.engineNumber') ?>: <?= $vehicle->engine_number ?>
</div>

<div class="mb-1">
<?= lang('Vehicles.status') ?>: <?= standardize_name($vehicle->status) ?>
</div>

</div>
</div>
</div>

</div>


<h4><?= lang('Maintenance.labelMaintenanceActivities') ?></h4>

<div class="card card-body border rounded-3 shadow-sm">
    <table class="table table-lg table-strip3d table-hover">
        <thead>
            <tr>
                <th>Type</th>
                <th>Date</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Oil Change</td>
                <td>2024-07-27</td>
                <td>Replaced oil and filter</td>
                <td>Completed</td>
                <td>
                    <button class="btn btn-sm btn-secondary"><?= lang('Maintenance.edit') ?></button>
                    <button class="btn btn-sm btn-secondary"><?= lang('Maintenance.delete') ?></button>
                </td>
            </tr>
            </tbody>
    </table>
    </div>

    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="addActivityModalLabel"><?= lang('Maintenance.newMaintenanceActivity') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>

                        <p> </p>
                        <p> </p>
       
                        </form>
                </div>
                <div class="modal-footer border-top-0">
                    
                    <button type="button" class="btn btn-primary"><?= lang('Maintenance.saveActivity') ?></button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"><?= lang('Maintenance.cancel') ?></button>
                </div>
            </div>
        </div>
    </div>


<div id="modals-container"></div>

<br/>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<script>

    document.body.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target.closest("form"); // Ensure we get the form
        if (form) {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    document.body.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target.closest("form");
        if (form) {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
    });

    document.body.addEventListener("htmx:responseError", function (event) {
        const form = event.target.closest("form");
        if (form) {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });

</script>

<?php $this->endSection() ?>