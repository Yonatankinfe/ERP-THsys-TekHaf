<?php
$today = date('Y-m-d', strtotime("today"));

$activityTypes = [
    'service' => 'Service',
    'adjusted' => 'Adjusted',
    'repair' => 'Repair',
    'change' => 'Change',
    'exchange' => 'Exchange',
    'check' => 'Check',
    'weld' => 'Weld',
    'straighten' => 'Straighten',
    'retrade' => 'Retrade',
    'modify' => 'Modify',
    'overhaul' => 'Overhaul',
    'clean' => 'Clean',
    'align' => 'Align',
    'machined' => 'Machined',
    'mount_dismount' => 'Mount/dismount',
    'reinforce' => 'Reinforce',
    'outside_garage' => 'Outside garage',
    'incomplete_work' => 'Incomplete work',
    'tighten' => 'Tighten',
    'topup' => 'Top up',
    'nopart' => 'No part',
    'notdone' => 'Not done',
    'fixed' => 'Fixed',
];

// Sort the activity types in ascending order
asort($activityTypes);

?>

<?php $this->section('styles') ?>

<script src="https://unpkg.com/htmx.org@1.9.6"></script>

<?php $this->endSection() ?>

<script>
    $('#activity_typee').select2({
        dropdownParent: $('#modal')        
    });
</script>


<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div id="modal" class="modal fade" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

        <div id="hx_response"></div>            

        <div class="maintenance_activity_form" id="maintenance_activity_form" hx-trigger="load">

        <form id="myForm" hx-boost="false" method="post" autocomplete="off" hx-include="closest .maintenance_activity_form" hx-post="<?= $adminLink . 'saveActivity' ?>" hx-target="#hx_response" hx-swap="innerHTML" novalidate>

            <?= csrf_field() ?>

            <input type="hidden" id="maintenance_request_id" name="maintenance_request_id" value="<?= $request->id ?>">
            <input type="hidden" id="id" name="id" value="<?= $request->id ?>">
                        
            <div class="modal-header border-0">
            <h5 class="modal-title" id="maintenanceActivityModalLabel"><?= lang('Maintenance.newMaintenanceActivity') ?>: <?= esc($request->order_number) ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">

            <div class="row mb-3">
            <div class="col-md-7">

            <div class="mb-1">
                <?= lang('Maintenance.plateNumber') ?>: <?= esc($vehicle->plate_number) ?>
            </div> 

            <div class="mb-1">
                <?= lang('Maintenance.maintenanceRequestStatus') ?>: <?= getMaintenanceRequestStatusBadge(esc($request->status)) ?>
            </div>

            </div>
            <div class="col-md-5">
            
            <div class="mb-1">
            <div class="mb-1">
            <?= lang('Maintenance.requestedDate') ?>: <?= esc(date('d-M-Y', strtotime($request->requested_date))) ?>
            </div>   
      

            </div>
            </div>                   
        

        <div class="col-md-6 mb-3">

            <label for="activity_type" class="form-label">Type</label>         


            <select name="activity_type" id="activity_type" class="form-select">
                <option value="">Select type</option>
                        <?php foreach ($activityTypes as $key => $value) : ?>
                        <option value="<?= $key ?>" <?php if (isset($activity) && $activity->activity_type == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>
                    </select>

        </div>

            <div class="col-md-6 mb-3">
                <label for="activity_date" class="form-label">Date</label>
                <input type="text" name="activity_date" id="activity_date" class="form-control" value="<?= old('activity_date', $activity->activity_date ?? $today) ?>" readonly>
            </div>          
            
            <div class="mb-3">
                <label for="parts_used" class="form-label">Parts used</label>
                <select name="parts_used" id="parts_used" class="form-control">
                <option value="">Select part</option>
                <option value="repair">Repair</option>
                <option value="maintenance">Maintenance</option>
                <option value="inspection">Inspection</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="parts_cost" class="form-label">Part cost</label>
                <input type="number" name="parts_cost" id="parts_cost" class="form-control" value="">
            </div>

            <div class="col-md-6 mb-3">
                <label for="labor_cost" class="form-label">Labor cost</label>
                <input type="number" name="labor_cost" id="labor_cost" class="form-control" value="">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>                     
              
            </div>

            <div class="modal-footer border-top-0">            
            <input type="submit" class="btn btn-primary" id="btnSaveActivity" name="btnSaveActivity" value="<?= lang('Maintenance.saveActivity') ?>">
            <button type="button" class="btn btn-light" onclick="closeModal()"><?= lang('Maintenance.cancel') ?></button>
            </div>
            </form>

        </div>
    </div>
    </div>
</div>

<?php $this->section('scripts') ?>

<?php $this->endSection() ?>

<script>

<?php

$minDate = date('Y-m-d', strtotime("-90 days"));
$today = date('Y-m-d', strtotime("today"));

?>

flatpickr("#activity_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $minDate ?>",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>