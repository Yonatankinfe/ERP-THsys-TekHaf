<?php
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;
use App\Modules\Parts\Models\PartsModel;
use App\Modules\Maintenance\Models\MaintenanceActivityModel;

$userModel = new UserModel();
$partModel = new PartsModel();
$activityModel = new MaintenanceActivityModel();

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($request->status === 'rework_required' && !empty($request->rejection_reason)): ?>
    <div class="alert alert-danger shadow-sm border-left-lg mt-3">
        <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Transport Dept. Rejection Reason:</h5>
        <p class="mb-0 font-weight-bold"><?= esc($request->rejection_reason) ?></p>
        <hr>
        <small>Rejected by: <?= $request->inspected_by_name ?> on <?= $request->inspection_date ?></small>
    </div>
<?php endif; ?>


<x-page-head>
<div class="row">
<div class="col">    
<a href="<?= url_to('maintenancerequest-list') ?>" class="back">&larr; <?= lang('Maintenance.maintenanceTitle') ?></a>

<h2><?= lang('Maintenance.labelMaintenanceRequest') ?>: <?= esc($request->order_number) ?></h2>
</div>

<div class="col-auto">


<?php if (auth()->user()->can('maintenancerequest.start') && $request->status == 'requested'): ?>
<button type="button" class="btn btn-primary px-4 py-2 text-decoration-none rounded-pill me-1 mb-1" 
hx-get="<?= url_to('maintenancerequest-start-request-form', $request->hash_id) ?>"  
hx-target='#modals-container' 
hx-trigger="click" 
hx-swap='innerHTML' 
_='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
<?= lang('Maintenance.labelStartMaintenance') ?>
</button>
<?php endif; ?>


<?php if ($request->status === 'rework_required'): ?>
    <?php if (auth()->user()->inGroup('maintenance_manager', 'maintenance_team_manager')): ?>
        <button hx-post="<?= base_url('admin/maintenance/requests/start-rework/' . $request->hash_id) ?>" 
                hx-confirm="Are you sure you want to start rework on this vehicle?"
                class="btn btn-warning d-inline-flex align-items-center text-decoration-none px-4 py-2 rounded-pill mb-1">
            <i class="fas fa-tools me-2"></i>Start Rework
        </button>
    <?php endif; ?>
<?php endif; ?>

<?php if ($request->status === 'in_progress'): ?>
        <?php if (auth()->user()->inGroup('maintenance_manager')): ?>
            <button hx-post="/admin/maintenance/ready/<?= $request->hash_id ?>" 
                    class="btn btn-info d-inline-flex align-items-center px-4 py-2 rounded-pill me-1 mb-1 d-none"><i class="fas fa-check-circle me-2"></i>Mark Ready</button>

            <!-- TEMPORARY -->
            <a href="#" 
               class="btn btn-success text-decoration-none px-4 py-2 rounded-pill me-1 mb-1"
               hx-post="<?= url_to('maintenancerequest-complete', $request->hash_id) ?>" 
               hx-target="#hx_response"
               hx-trigger="confirmed"
               onclick="event.preventDefault(); Swal.fire({
                    title: 'Complete request?', 
                    text: 'Are you sure you want to complete this request? This cannot be undone.', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonText: 'Yes, Complete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        htmx.trigger(this, 'confirmed');
                    }
                });">
                <i class="fas fa-check-double me-2"></i><?= lang('Maintenance.confirmCompleted') ?>
            </a>

        <?php endif; ?>

    <?php elseif ($request->status === 'ready_for_inspection'): ?>
        <?php if (auth()->user()->inGroup('transport_operation_manager')): ?>
            <button hx-post="/admin/maintenance/complete/<?= $request->hash_id ?>" 
                    class="btn btn-success text-decoration-none px-4 py-2 rounded-pill me-1 mb-1"> <i class="fas fa-check-double me-2"></i><?= lang('Maintenance.confirmCompleted') ?></button>

            <a href="#" 
               class="btn btn-success text-decoration-none px-4 py-2 rounded-pill me-1 mb-1 d-none"
               hx-post="<?= url_to('maintenancerequest-complete', $request->hash_id) ?>" 
               hx-target="#hx_response"
               hx-trigger="confirmed"
               onclick="event.preventDefault(); Swal.fire({
                    title: 'Complete request?', 
                    text: 'Are you sure you want to complete this request? This cannot be undone.', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonText: 'Yes, Complete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        htmx.trigger(this, 'confirmed');
                    }
                });">
                <i class="fas fa-check-double me-2"></i><?= lang('Maintenance.confirmCompleted') ?>
            </a>                    
                        
            <button type="button" 
                    onclick="confirmRejection('<?= $request->hash_id ?>')" 
                    class="btn btn-danger d-inline-flex align-items-center px-4 py-2 rounded-pill me-1 mb-1">
                    <i class="fas fa-times me-2"></i> Reject & Rework
            </button>
        <?php endif; ?>

    <?php endif; ?>

<?php if ($request->status === 'completed'): ?>
    <?php if (auth()->user()->inGroup('transport_operation_manager', 'transport_operation_officer')): ?>
        <button type="button" 
                class="btn btn-success text-decoration-none px-4 py-2 text-decoration-none rounded-pill mb-1 me-1" 
                onclick="confirmReceipt('<?= $request->hash_id ?>')">
            <i class="fas fa-check-double"></i> Acknowledge Receipt
        </button>
    <?php endif; ?>
<?php endif; ?>


    <?php 
    // Refactored the conditional statement for better readability.
    // The `can('maintenanceactivity.create')` check is now factored out.
    if (auth()->user()->can('maintenanceactivity.create') && in_array($request->status, ['in_progress', 'completed'])): ?>
        <!-- new activity active for completed for temporary until everything is settled -->
        <a class="btn btn-outline-primary d-inline-flex align-items-center text-decoration-none px-4 py-2 rounded-pill mb-1"
            hx-get="<?= url_to('maintenance-activity-new', $request->hash_id); ?>"
            hx-target="#modals-container"
            hx-trigger="click"
            hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i class="fas fa-plus me-2"></i><?= lang('Maintenance.newActivity') ?>
        </a>
    <?php endif; ?>

    <?php if (auth()->user()->can('maintenancerequest.edit') && $request->status == 'requested'): ?>

        <?php if (auth()->user()->inGroup('transport_operation_manager', 'transport_operation_officer')): ?>
        <a href="<?= url_to('maintenancerequest-edit', $request->hash_id) ?>" class="btn btn-primary text-decoration-none px-4 py-2 text-decoration-none rounded-pill mb-1" role="button"><?= lang('Maintenance.edit') ?></a>  
        <?php endif ?>

    <?php endif; ?>


</div>
</div>
</x-page-head>

<div id="requestStatus"></div>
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
<?= lang('Maintenance.requestedDate') ?>: <?= esc(date('H:i - d-M-y', strtotime($request->requested_date))) ?> (<?= $request->requested_date !== null ? custom_humanize($request->requested_date) : '' ?>)
</div>

<div class="mb-1">
<?= lang('Maintenance.headingType') ?>: <?= esc(standardize_name($request->type)) ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.headingSeverity') ?>: <?= esc(standardize_name($request->severity)) ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.description') ?>: <?= esc($request->problem_description) ?>
</div>

<div class="mb-1">
<?= lang('Maintenance.requestedBy') ?>: <?= $reportedByFullName ?? '' ?>
</div>

<hr>

<?php if ($request->start_date !== null): ?>
<div class="mb-1">
<?= lang('Maintenance.startDate') ?>: <?= esc(date('H:i - d-M-y', strtotime($request->start_date))) ?> (<?= $request->start_date !== null ? custom_humanize($request->start_date) : '' ?>)
</div>
<?php endif; ?>

<?php if ($request->end_date !== null): ?>
<div class="mb-1">
<?= lang('Maintenance.endDate') ?>: <?= esc(date('H:i - d-M-y', strtotime($request->end_date))) ?> (<?= $request->end_date !== null ? custom_humanize($request->end_date) : '' ?>)
</div>
<?php endif; ?>

    <?php if ($request->status === 'completed'): ?>
            <div class="mb-1">Hours:
                <?php
                $workTime = getWorkingHours($request->start_date, $request->end_date);
                echo $workTime . " working hours";
                ?>
            </div>
        <?php endif; ?>
    
<div class="mb-1">
<?php
$requestStatus = ucwords(str_replace('_', ' ', esc($request->status)));
$status = getApprovalBadge(esc($request->status));
?>
<?= lang('Maintenance.status') ?>: <?= $status ?>
</div>


<div class="mb-1">
<?php if ($request->status === 'ready_for_inspection'): ?>
<span class="text-secondary">Ready since: <?= $request->inspection_date !== null ? custom_humanize($request->inspection_date) : '' ?></span>
<?php endif; ?>   
</div>


<p class="mb-0 mt-3"><strong><?= lang('Maintenance.history') ?></strong></p>

<div class="text-secondary"><?= lang('Maintenance.createdAt') ?>: <?=  date('H:i - d-M-y', strtotime($request->created_at)) ?> (<?= $request->created_at !== null ? $request->created_at->humanize() : '' ?>)</div> 
<div class="text-secondary"><?= lang('Maintenance.lastEdited') ?>: <?=  date('H:i - d-M-y', strtotime($request->updated_at)) ?> (<?= $request->updated_at !== null ? $request->updated_at->humanize() : '' ?>)</div> 

</div>
<div class="col-md-5">
<h5><?= lang('Maintenance.labelMechanicDetails') ?></h5>

<div class="mb-5">
<b><?= $mechanic->first_name ?? 'Unassigned' ?> <?= $mechanic->last_name ?? '' ?></b>
</div>


<h5><?= lang('Maintenance.labelTransactions') ?></h5>

<div class="mb-1">
<p class="fs-5">Total costs: <span id="maintenanceTotalAmount"><?= number_format($maintenanceTotalAmount, 2) ?></span></p>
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
<?= lang('Vehicles.status') ?>: <?= standardize_name(str_replace('_', ' ', esc($vehicle->status))) ?>
</div>

</div>
</div>
</div>

</div>

<h3><?= lang('Maintenance.labelMaintenanceActivities') ?></h3>

<x-admin-box>
<div class="table-responsive">
    <table data-order='[[ 7, "desc" ]]' id="maintenanceActivitiesTable" class="table table-sm table-stripe3d table-hover">
        <thead>
            <tr>               
                
                <th><?= lang('Maintenance.type') ?></th>
                <th><?= lang('Maintenance.date') ?></th>
                <th><?= lang('Maintenance.partUsed') ?></th>
                <th><?= lang('Maintenance.quantity') ?></th>
                <th><?= lang('Maintenance.unitCost') ?></th>
                <th><?= lang('Maintenance.totalAmount') ?></th>                
                <th><?= lang('Maintenance.description') ?></th>
                <th><?= lang('Maintenance.created') ?></th>
                <th></th>
            </tr>
        </thead>
        <tbody>       

    <?php if (isset($activities) && count($activities)): ?>

    <?php foreach ($activities as $activity): ?>

    <?php
        $quantity = $activity['quantity'];
        $unitCost = $activity['unit_cost'];
        $totalAmount = $activityModel->calculateTotalAmount($quantity, $unitCost);
        $totalAmount = number_format($totalAmount, 2);
        $partUsed = standardize_name(esc($partModel->getPartNameById($activity['item_id'])));
    ?>        

       <tr> 
                <td><?= esc(standardize_name($activity['activity_type'])) ?></td>
                <td><?= esc($activity['activity_date']) ?></td>
                <td><?= $partUsed ?></td>
                <td><?= esc($activity['quantity']) ?></td>
                <td><?= esc(number_format($activity['unit_cost'], 2)) ?></td>
                <td><?=  $totalAmount ?></td>              
                
                  <td><?= esc($activity['description']) ?></td>
                  <td><?= esc($activity['created_at']) ?></td>
                <td class="text-end">                   

                    <?php if (auth()->user()->can('maintenanceactivity.edit') && $request->status == 'in_progress'): ?>
                    <button class="btn btn-sm btn-light d-none" class="btn btn-sm btn-light text-decoration-none"
                                               hx-get="<?= url_to('maintenance-activity-edit' , $activity['id']) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Maintenance.edit') ?></button>
                    <?php endif ?>                    

                <!-- Action Menu -->
                <div class="dropdown">
                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu">
                        
                            <?php if (auth()->user()->can('maintenanceactivity.edit') && $request->status == 'in_progress'): ?>
                             <li>              
                            <a hx-get="<?= url_to('maintenance-activity-edit' , $activity['id']) ?>"
                                               hx-target="#modals-container"
                                               hx-trigger="click"
                                               hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 10ms then add .show to #modal then add .show to #modal-backdrop"
                                               class="dropdown-item" href="#"><?= lang('Maintenance.edit') ?></a></li>
                            <?php endif ?>
                        
                        <?php if (auth()->user()->can('maintenanceactivity.delete') && $request->status == 'in_progress'): ?>
                        
                            <li><hr class="dropdown-divider"></li>
                            
                            <li>                          
                            <a href="#"
                            class="dropdown-item"
                            hx-post="<?= url_to('maintenance-activity-delete', $activity['id']) ?>" 
                            hx-trigger='confirmed'
                            onClick="Swal.fire({title: 'Are you sure?', text:'Warning: Are you sure you want to delete this data? There is no way to undo this action.'}).then((result)=>{
                            if(result.isConfirmed){
                            htmx.trigger(this, 'confirmed');  
                            } 
                            })"
                            hx-target="closest tr"
                            hx-swap="outerHTML swap:.5s"
                            hx-trigger="click">
                            <?= lang('Bonfire.delete') ?>
                            </a>



                            </li>
                        <?php endif ?>
                        
                    </ul>
                </div>
                    
                </td>
                   </tr>

        <?php endforeach; ?>
        <?php endif; ?>


            </tbody>
    </table>
    </div>

</x-admin-box>

<div id="modals-container"></div>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<script>

    function confirmRejection(hashId) {
        Swal.fire({
            title: 'Reject Maintenance',
            input: 'textarea',
            inputLabel: 'Please explain what needs to be fixed',
            inputPlaceholder: 'Type the rework details here...',
            inputAttributes: {
                'aria-label': 'Type your message here'
            },
            showCancelButton: true,
            confirmButtonText: 'Send to Rework',
            confirmButtonColor: '#d33',
            preConfirm: (value) => {
                if (!value || value.length < 10) {
                    Swal.showValidationMessage('Please provide a reason (at least 10 characters)');
                }
                return value;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Use HTMX to send the data to your CI4 controller
                htmx.ajax('POST', '/admin/maintenance/requests/reject/' + hashId, {
                    values: {
                        rejection_reason: result.value
                    }
                });
            }
        });
    }    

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


 <script>
        $(document).ready(function() {
            new DataTable('#maintenanceActivitiesTable', {layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Maintenance.labelSearch') ?>'
            }
        },

    }});
        });


    function confirmReceipt(hashId) {
        Swal.fire({
            title: 'Receive Vehicle',
            html: `
                <div class="mb-3">
                    <label class="form-label d-block text-start">Are you satisfied with the repair?</label>
                    <select id="swal-satisfaction" class="form-select w-100 p-2 border rounded">
                        <option value="happy">😊 Happy / Satisfied</option>
                        <option value="dissatisfied">😞 Dissatisfied</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block text-start">Transport remarks (Mandatory)</label>
                    <textarea id="swal-comment" class="form-control w-100 p-2 border rounded" rows="3" placeholder="Type your review here..."></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Confirm Receipt',
            confirmButtonColor: '#28a745',
            preConfirm: () => {
                const satisfaction = document.getElementById('swal-satisfaction').value;
                const comment = document.getElementById('swal-comment').value;
                
                if (!comment || comment.trim().length < 5) {
                    Swal.showValidationMessage('Please type a valid comment (at least 5 characters)');
                }
                return { satisfaction: satisfaction, comment: comment };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Use HTMX to send data to CodeIgniter
                // 
                htmx.ajax('POST', '<?= $adminLink ?>receive/' + hashId, {
                    values: {
                        transport_satisfaction: result.value.satisfaction,
                        received_comment: result.value.comment
                    }
                });
            }
        });
    }


    </script>

<?php $this->endSection() ?>