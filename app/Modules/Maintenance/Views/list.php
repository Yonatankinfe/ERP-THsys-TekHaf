<?php $this->extend('master') ?>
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

<label for="severityFilter" class="form-label d-none">Severity</label>
<select id="severityFilter" class="form-select d-none">
    <option value="">All</option>
    <option value="Light">Light</option>
    <option value="Medium">Medium</option>
    <option value="Heavy">Heavy</option>
</select>      

</div>

<div class="col-md-6"></div>
</div>


<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 4, "desc" ]]' id="maintenanceRequestsDatatable" class="table table-hover align-middle nowrap" width="100%" style="width:100%;"></table>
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
$assignedMechanicId = $mr->assigned_mechanic;
$startDate = $mr->start_date;
$endDate = $mr->end_date;
$updatedAt = $mr->updated_at;

// Use pre-fetched data from the model
$requesterFullName = $mr->requester_full_name;
$mechanicFullName = $mr->mechanic_full_name;
$plateNumber = $mr->plate_number ?? 'Unassigned';
$maintenanceTotalAmount = $mr->formatted_total_amount;
$status = $mr->status_badge;

$maintenanceStatus = ucwords(str_replace('_', ' ', esc($mr->status)));

// Show link
$showLink = "<li><a class='dropdown-item' href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>Show</a></li>";

// Edit link
if (
    auth()->user()->can('maintenancerequest.edit') &&
    $mr->status == 'requested'
) {
    $editLink = "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
        url_to('maintenancerequest-edit', $hashId) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li>';
} else {
    $editLink = null;
}

$buttons = "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
    $showLink .
    $editLink .
    '</ul></div>';

$titleLink = esc(standardize_name(shorten_title($mr->problem_description)));
$titleLink = "<a href='" .
    url_to('maintenancerequest-edit', $mr->id) .
    "'>" .
    $orderNumber .
    '</a>';

$orderNumberLink = "<a href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>" .
    esc(trim($mr->order_number)) .
    '</a>';

$chassisNumberLink = "<a href='" .
    url_to('maintenancerequest-show', $hashId) .
    "'>" .
    esc($mr->problem_description) .
    '</a>';

$engineNumberLink = "<a href='" .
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
"' . $problemDescription . '",
"' . $requestedDate . '",
"' . $maintenanceTotalAmount . '",
"' . $requesterFullName . '",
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
        { title: '<?= lang('Maintenance.problemDescription') ?>' },
        { title: '<?= lang('Maintenance.requestedDate') ?>' },
        { title: '<?= lang('Maintenance.labelTotalCost') ?>' },
        { title: '<?= lang('Maintenance.requestedBy') ?>' },             
        { title: '<?= lang('Maintenance.startDate') ?>' },
        { title: '<?= lang('Maintenance.endDate') ?>' },
        { title: '<?= lang('Maintenance.status') ?>' },
        { title: '<?= lang('Maintenance.labelAction') ?>' }
    ],

pageLength: 25,

    layout: {
            topEnd: ['pageLength', 'buttons'],
        topStart: {
            search: {
                placeholder: '<?= lang('Maintenance.labelSearch') ?>'
            }
        },

    },
    buttons: [
        {
            extend: 'excelHtml5',
            text: '<i class="fa fa-file-excel"></i> Export to Excel',
            title: 'Maintenance_Requests_<?= date('Y-m-d') ?>',
            className: 'btn btn-success btn-sm',
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9], // Exclude the action column (index 10)
                format: {
                    body: function (data, row, column, node) {
                        // Strip HTML tags from cell data for cleaner Excel export
                        return stripHtml(data);
                    }
                }
            },
            customize: function(xlsx) {
                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                // Optional: Add custom styling or formatting to the Excel file
                $('row c', sheet).attr('s', '25');
            }
        }
    ],
  
    //autoWidth: false,
    data: dataSet
});

// Helper function to strip HTML tags
function stripHtml(html) {
    if (!html) return '';
    var tmp = document.createElement('DIV');
    tmp.innerHTML = html;
    return tmp.textContent || tmp.innerText || '';
}

var thtable = $('#maintenanceRequestsDatatable').DataTable();

$('#statusFilter, #typeFilter, #severityFilter').on('change', function () {
        thtable.column(9).search($('#statusFilter').val());
        thtable.column(2).search($('#typeFilter').val());
        thtable.draw();
    });
});


</script>

<?php $this->endSection() ?>