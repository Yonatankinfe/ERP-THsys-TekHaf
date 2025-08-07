<?php
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;

$userModel = new UserModel();
$userId = auth()->id();
$reportedBy = $request->reported_by;
$reportedByData = $userModel->find($reportedBy);
$reportedByFirstName = $reportedByData->first_name ?? 'Unknown';
$reportedByLastName = $reportedByData->last_name ?? 'Unknown';
$reportedByFullName = $reportedByFirstName . ' ' . $reportedByLastName;
?>


<?php $this->section('styles') ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/htmx/1.5.0/htmx.min.js" crossorigin="anonymous"></script>

<?php $this->endSection() ?>

<script>
    /*
    $('#mechanic_id').select2({
        dropdownParent: $('#modal')        
    });

    */
</script>


<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div id="modal" class="modal fade" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

        <div id="hx_response"></div>            

<div class="start_maintenance_request_form" id="start_maintenance_request_form" hx-trigger="load">


        <form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .start_maintenance_request_form" hx-post="<?= $adminLink . 'startMaintenanceRequest' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

            <?= csrf_field() ?>                       

             <div class="modal-header border-0">
            <h5 class="modal-title" id="startMaintenanceModalLabel">Start maintenance: <?= esc($request->order_number) ?></h5>
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">

            <div class="row mb-3">
            <div class="col-md-7">

            <div class="mb-1">
            <?= lang('Maintenance.plateNumber') ?>: <?= esc($vehicle->plate_number) ?>
            </div> 

            <div class="mb-1">
            <?= lang('Maintenance.description') ?>: <?= esc($request->problem_description) ?>
            </div>

            <div class="mb-1">
            <?= lang('Maintenance.status') ?>: <?= getMaintenanceRequestStatusBadge(esc($request->status)) ?>
            </div>

            </div>
            <div class="col-md-5">
            
            <div class="mb-1">
            <div class="mb-1">
            <?= lang('Maintenance.requestedDate') ?>: <?= esc(date('d-M-Y', strtotime($request->requested_date))) ?>
            </div>   
             <div class="mb-1">
            <?= lang('Maintenance.requestedBy') ?>: <?= $reportedByFullName ?? '' ?>
            </div>           

            </div>
            </div>
               
            <div class="mb-3 mt-3">
            <label for="mechanic_id" class="form-label"><?= lang('Maintenance.assignedTeamLeader') ?></label>
            <select name="mechanic_id" id="mechanic_id" class="form-control" required>
            <option value=""><?= lang('Maintenance.selectTeamLeader') ?></option>
            <?php // Fetch mechanics from your database and populate the options ?>
            <?php foreach ($mechanic as $mech): ?>
            <option value="<?= $mech['id'] ?>"><?= $mech['first_name'] ?> <?= $mech['last_name'] ?></option>
            <?php endforeach; ?>
            </select>
            </div>                  
              
            </div>

            <div class="modal-footer border-top-0">
            <input type="hidden" name="hash_id" id="hash_id" value="<?= $request->hash_id ?>">
            <input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnStartMaintenance" name="btnStartMaintenance" value="<?= lang('Maintenance.labelStartMaintenance') ?>">
            <button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Maintenance.cancel') ?></button>
            </div>
              </form>

        </div>
    </div>
</div>
</div>