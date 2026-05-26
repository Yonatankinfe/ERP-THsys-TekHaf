<?php
use App\Modules\Maintenance\Models\MaintenanceActivityModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Vehicles\Models\VehiclesModel;

$activityModel = new MaintenanceActivityModel();
$userModel = new UserModel();
$vehicleModel = new VehiclesModel();

$this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Maintenance.maintenanceTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('maintenancerequest.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('maintenancerequest-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"><i class="fas fa-plus me-2"></i><?= lang('Maintenance.newMaintenanceRequest') ?></a>
                </div>
            <?php endif ?>
        </div>
</x-page-head>


<div class="row">
<div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title">Requests  <br><span class="card-subtitle font-weight-light text-sm">Today</span>  
<br>
<span class="h2"><?= $todayCount ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title">Requests  
<br><span class="card-subtitle font-weight-light text-sm">Past 7 days</span>  
<br>
<span class="h2"><?= $past7DaysCount ?></span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1">Requests 
<br>
<span class="font-weight-light text-sm">Past 30 days</span>
<br>
<span class="h2"><?= $past30DaysCount ?></span>
</h6>
</div>
</div>
</div>
</div>


<div class="row mb-3">

<div class="col-md-2">
<label for="statusFilter" class="form-label">Status</label>
<select id="statusFilter" class="form-select">
<option value="">All</option>
<option value="<?= standardize_name(str_replace('_', ' ', 'requested')) ?>">Requested</option>
<option value="<?= standardize_name(str_replace('_', ' ', 'in_progress')) ?>">In progress</option>
<option value="<?= standardize_name(str_replace('_', ' ', 'completed')) ?>">Completed</option>
<option value="<?= standardize_name(str_replace('_', ' ', 'received')) ?>">Received</option>
</select>
</div>

<div class="col-md-2">

<label for="typeFilter" class="form-label">Type</label>
<select id="typeFilter" class="form-select">
    <option value="">All</option>
    <option value="Corrective">Corrective</option>
    <option value="Insurance">Insurance</option>
    <option value="Roadcall">Roadcall</option>
</select>    

</div>


<div class="col-md-2">

<label for="severityFilter" class="form-label">Severity</label>
<select id="severityFilter" class="form-select">
    <option value="">All</option>
    <option value="Light">Light</option>
    <option value="Medium">Medium</option>
    <option value="Heavy">Heavy</option>
</select>      

</div>

<div class="col-md-6">


</div>
</div>


<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 5, "desc" ]]' id="maintenanceRequestsDatatable" class="table table-sm table-hover nowrap" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

var dataSet = [
<?php if (isset($requests) && count($requests)) : ?>
<?php foreach ($requests as $mr) : ?>


<?php

if (auth()->user()->can('maintenancerequest.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

if (auth()->user()->can('maintenancerequest.view')) {
    $displayShow = '';
} else {
    $displayShow = 'display:none;';
}

$id = $mr->id;
$hashId = $mr->hash_id;
$vehicleId = $mr->vehicle_id;
$clientId = $mr->client_id;
$reportedBy = $mr->reported_by;
$orderNumber = $mr->order_number;
$requestedDate = esc($mr->requested_date);

$problemDescription = esc(shorten_title($mr->problem_description, 45));
$problemDescription = str_replace(
    ["'", '"', '.', "\r", "\n"],
    '',
    $problemDescription,
);

$type = $mr->type;
$severity = $mr->severity;

//$problemDescription = $mr->problem_description;
$assignedMechanicId = $mr->assigned_mechanic;
$assignedMechanicFullName = $mr->assigned_mechanic;
$startDate = $mr->start_date;
$endDate = $mr->end_date;
$updatedAt = $mr->updated_at;

$vehicle = $vehicleModel->find($vehicleId);
$requester = $userModel->find($reportedBy);
$mechanic = $userModel->find($assignedMechanicId);

$requesterFullName = 'No requester';
$mechanicFullName = 'Unassigned';
$plateNumber = 'Unassigned';

// Vehicle
if ($vehicleId) {
    if ($vehicle) {
        $plateNumber = $vehicle->plate_number;
    }
}

// Requester
if ($reportedBy) {
    if ($requester) {
        $requesterFullName =
            $requester->first_name . ' ' . $requester->last_name;
        $requesterFullName = standardize_name($requesterFullName);
    }
}

// Mechanic
if ($assignedMechanicId) {
    if ($mechanic) {
        $mechanicFullName = $mechanic->first_name . ' ' . $mechanic->last_name;
        $mechanicFullName = standardize_name($mechanicFullName);
    }
}


$maintenanceStatus = ucwords(str_replace('_', ' ', esc($mr->status)));

$status = getApprovalBadge(esc($mr->status));

$maintenanceTotalAmount = $activityModel->getTotalAmountByRequestId($id);
$maintenanceTotalAmount = number_format($maintenanceTotalAmount, 2);

// Show link
$showLink =
    "<li><a class='dropdown-item' href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>Show</a></li>";

// Edit link
if (
    auth()->user()->can('maintenancerequest.edit') &&
    $mr->status == 'requested'
) {
    $editLink =
        "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
        url_to('maintenancerequest-edit', $hashId) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li>';
} else {
    $editLink = null;
}

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
    $showLink .
    $editLink .
    '</ul></div>';

$titleLink = esc(standardize_name(shorten_title($mr->problem_description)));
$titleLink =
    "<a href='" .
    url_to('maintenancerequest-edit', $mr->id) .
    "'>" .
    $orderNumber .
    '</a>';

$orderNumberLink =
    "<a href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>" .
    esc(trim($mr->order_number)) .
    '</a>';

$chassisNumberLink =
    "<a href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>" .
    esc($mr->problem_description) .
    '</a>';

$engineNumberLink =
    "<a href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>" .
    esc($mr->problem_description) .
    '</a>';

?>


<?php 
echo 
' 
[ 
"' . $orderNumberLink . '", 
"' . $plateNumber . '",
"' . standardize_name($type) . '",
"' . standardize_name($severity) . '",
"' . $problemDescription . '",
"' . $requestedDate . '",
"' . $maintenanceTotalAmount . '",
"' . $requesterFullName . '",
"' . $mechanicFullName . '",
"' . $startDate . '",
"' . $endDate . '",
"' . $status . '", 
"' . $buttons . '" ],
'; 
?> 

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#maintenanceRequestsDatatable', {
    responsive: false,
    columns: [
        { title: '<?= lang('Maintenance.orderNumber') ?>' },
        { title: '<?= lang('Maintenance.plateNumber') ?>' },
        { title: '<?= lang('Maintenance.type') ?>' },
        { title: '<?= lang('Maintenance.severity') ?>' },
        { title: '<?= lang('Maintenance.problemDescription') ?>' },
        { title: '<?= lang('Maintenance.requestedDate') ?>' },
        { title: '<?= lang('Maintenance.labelTotalCost') ?>' },
        { title: '<?= lang('Maintenance.requestedBy') ?>' },             
        { title: '<?= lang('Maintenance.assignedMechanic') ?>' },
        { title: '<?= lang('Maintenance.startDate') ?>' },
        { title: '<?= lang('Maintenance.endDate') ?>' },
        { title: '<?= lang('Maintenance.status') ?>' },
        { title: '<?= lang('Maintenance.labelAction') ?>' }
    ],
    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Maintenance.labelSearch') ?>'
            }
        },

    },
    //autoWidth: false,
    data: dataSet
});

});


$(document).ready(function () {
    var thtable = $('#maintenanceRequestsDatatable').DataTable();

   

$('#statusFilter, #typeFilter, #severityFilter').on('change', function () {
        thtable.column(11).search($('#statusFilter').val());
        thtable.column(2).search($('#typeFilter').val());
        thtable.column(3).search($('#severityFilter').val());
        thtable.draw();
    });



});



</script>


<?php $this->endSection() ?>
