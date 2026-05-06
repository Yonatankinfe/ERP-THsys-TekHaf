<?php
$today = date('Y-m-d', strtotime("today"));
$selectedQuantity = $activity['quantity'];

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



<script>
    $('#item_id').select2({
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
           <input type="hidden" id="id" name="id" value="<?= $activity['id'] ?>">
                            
            <div class="modal-header border-0">
            <h5 class="modal-title" id="maintenanceActivityModalLabel"><?= lang('Maintenance.editMaintenanceActivity') ?>: <?= esc($request->order_number) ?></h5>
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">

            <div class="row mb-3">
            <div class="col-md-7">

            <div class="mb-1">
                <?= lang('Maintenance.plateNumber') ?>: <?= esc($vehicle->plate_number) ?>
            </div> 

            <div class="mb-1">
                <?php
                    $requestStatus = ucwords(str_replace('_', ' ', esc($request->status)));
                    $status = getMaintenanceRequestStatusBadge($requestStatus);
                ?>
                <?= lang('Maintenance.maintenanceRequestStatus') ?>: <?= $status ?>
            </div>

            </div>
            <div class="col-md-5">
            
            <div class="mb-1">
            <div class="mb-1">
            <?= lang('Maintenance.requestedDate') ?>: <?= esc(date('d-M-Y', strtotime($request->requested_date))) ?>
            </div>   
      

            </div>
            </div>                   
        
        <hr class="mt-3">

        <div class="col-md-6 mb-3">

            <label for="activity_type" class="form-label"><?= lang('Maintenance.activityType') ?></label>

            <select name="activity_type" id="activity_type" class="form-select">
                <option value=""><?= lang('Maintenance.selectActivityType') ?></option>
                        <?php foreach ($activityTypes as $key => $value) : ?>
                        <option value="<?= $key ?>" <?php if (isset($activity) && $activity['activity_type'] == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>
            </select>

        </div>

            <div class="col-md-6 mb-3">
                <label for="activity_date" class="form-label"><?= lang('Maintenance.date') ?></label>
                <input type="text" name="activity_date" id="activity_date" class="form-control" value="<?= old('activity_date', $activity['activity_date'] ?? $today) ?>" readonly>
            </div>          
            
            <div class="mb-3">
                <label for="item_id" class="form-label"><?= lang('Maintenance.partsUsed') ?></label>

                <select class="form-select" id="item_id" name="item_id" style="width: 100%;" required>
                <option value=""><?= lang('Maintenance.selectPart') ?></option>
                <?php foreach ($parts as $part) : ?>
                <option value="<?= $part->id ?>" <?php if (isset($activity) && $activity['item_id'] == $part->id) : ?> selected <?php endif ?>>
                    <?= $part->part_number ?> - <?= ucfirst(mb_strtolower($part->part_name)) ?>
                </option>
                <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-6 mb-3">
            <label for="quantity" class="form-label"><?= lang('Maintenance.quantity') ?></label>
                <select class="form-select" id="quantity" name="quantity" required>
                <option value=""><?= lang('Maintenance.selectQuantity') ?></option>
               
                <?php 
                    $selectedQuantity = isset($selectedQuantity) ? $selectedQuantity : ''; // Ensure the variable is set
                    for ($i = 1; $i <= 10; $i++) {
                    $selected = ($i == $selectedQuantity) ? 'selected' : '';
                    echo "<option value='$i' $selected>$i</option>";
                    }
                ?>

                </select>

            </div>

            <div class="col-md-6 mb-3">
                <label for="unit_cost" class="form-label"><?= lang('Maintenance.unitCost') ?></label>
                <input type="number" name="unit_cost" id="unit_cost" class="form-control" value="<?= old('unit_cost', $activity['unit_cost'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label"><?= lang('Maintenance.description') ?></label>
                <textarea name="description" id="description" class="form-control"><?= old('description', $activity['description'] ?? '') ?></textarea>
            </div>                     
              
            </div>

            <div class="modal-footer border-top-0">            
            <input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnSaveActivity" name="btnSaveActivity" value="<?= lang('Maintenance.saveActivity') ?>">
            <button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Maintenance.cancel') ?></button>
            </div>
            </form>

        </div>
    </div>
    </div>
</div>

<?php $this->section('scripts') ?>

<?php $this->endSection() ?>

<?php
$minDate = date('Y-m-d', strtotime("-90 days"));
$today = date('Y-m-d', strtotime("today"));
?>

<script>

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