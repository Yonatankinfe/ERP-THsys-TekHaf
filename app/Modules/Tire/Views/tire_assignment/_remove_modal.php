<?php
$reassign = (bool) ($reassign ?? false);
$conditionStatuses = \App\Modules\Tire\Constants\TireMasterValues::CONDITION_STATUSES;
$action = $reassign ? url_to('tire-assignment-reassign', $assignment->hash_id) : url_to('tire-assignment-remove', $assignment->hash_id);
$submitButtonId = $reassign ? 'reassignSubmitBtn' : 'removeSubmitBtn';
$loadingSpinnerId = $reassign ? 'reassignSpinner' : 'removeSpinner';
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="removeTireTitle">
 <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content ta-modal">
  <header class="modal-header"><div><span class="ta-eyebrow"><?= esc(lang('Tire.tireAssignment')) ?></span><h2 class="modal-title" id="removeTireTitle"><?= esc($reassign ? lang('Tire.reassignTire') : lang('Tire.removeTire')) ?></h2><p><?= esc($assignment->serial_no . ' · ' . ($assignment->plate_number ?? lang('Tire.sparePosition')) . ' · ' . $assignment->position_code) ?></p></div><button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button></header>
  <form hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#<?= esc($submitButtonId) ?>" hx-indicator="#<?= esc($loadingSpinnerId) ?>">
   <div id="modal-response"></div><?= csrf_field() ?>
   <div class="modal-body"><div class="ta-form-grid">
    <label class="ta-field"><span><?= esc(lang('Tire.removedDate')) ?> <b>*</b></span><input class="form-control ta-date" type="text" name="removed_date" value="<?= esc(old('removed_date', date('Y-m-d'))) ?>" autocomplete="off" required></label>
    <label class="ta-field"><span><?= esc(lang('Tire.removedOdometer')) ?> <b class="remove-odo-required">*</b></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="removed_odometer" value="<?= esc(old('removed_odometer', $assignment->current_odometer ?? '')) ?>" <?= $assignment->vehicle_id !== null ? 'required' : '' ?>><span class="input-group-text">km</span></div></label>
    <label class="ta-field"><span><?= esc(lang('Tire.removalReason')) ?> <b>*</b></span><input class="form-control" type="text" name="removal_reason" maxlength="2000" required value="<?= esc(old('removal_reason')) ?>"></label>
    <label class="ta-field"><span><?= esc(lang('Tire.conditionAfterRemoval')) ?> <b>*</b></span><select class="form-select" name="condition_after_removal" required><?php foreach ($conditionStatuses as $condition): ?><option value="<?= $condition ?>" <?= old('condition_after_removal', $assignment->condition_status ?? 'USED_USABLE') === $condition ? 'selected' : '' ?>><?= esc(lang(match ($condition) { 'NEW' => 'Tire.conditionNew', 'USED_USABLE' => 'Tire.conditionUsed', 'REPAIRABLE' => 'Tire.conditionRepairable', default => 'Tire.conditionScrap' })) ?></option><?php endforeach; ?></select></label>
    <label class="ta-field"><span><?= esc(lang('Tire.pressureAtRemoval')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="pressure_at_removal"><span class="input-group-text">bar</span></div></label>
    <label class="ta-field"><span><?= esc(lang('Tire.treadAtRemoval')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="tread_at_removal"><span class="input-group-text">mm</span></div></label>
    <label class="ta-field ta-field-wide"><span><?= esc(lang('Tire.remarks')) ?></span><textarea class="form-control" name="remarks" rows="2"><?= esc(old('remarks')) ?></textarea></label>
   </div>
   <div class="ta-live" id="remove-segment" role="status" aria-live="polite" hidden></div>
   <?php if ($reassign): ?><div class="ta-reassign-block"><div class="ta-reassign-heading"><strong><?= esc(lang('Tire.newPosition')) ?></strong><span><?= esc(lang('Tire.reassignmentNote')) ?></span></div>
    <div class="ta-form-grid">
     <label class="ta-field"><span><?= esc(lang('Tire.vehicle')) ?></span><select class="form-select" id="reassign-vehicle" name="vehicle_id"><option value=""><?= esc(lang('Tire.spareWithoutVehicle')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" data-type="<?= esc($vehicle->vehicle_type) ?>" data-odometer="<?= esc($vehicle->current_odometer ?? '') ?>"><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type)) ?></option><?php endforeach; ?></select></label>
     <label class="ta-field"><span><?= esc(lang('Tire.position')) ?> <b>*</b></span><select class="form-select" id="reassign-position" name="position_id" data-position-url="<?= url_to('tire-vehicle-positions', 0) ?>" required><option value=""><?= esc(lang('Tire.chooseVehicleFirst')) ?></option><?php foreach (($positions ?? []) as $position): ?><option value="<?= (int) $position->id ?>" <?= ! empty($position->is_occupied) ? 'disabled' : '' ?>><?= esc($position->position_code . ' · ' . ucfirst($position->axle_type)) ?></option><?php endforeach; ?></select></label>
     <label class="ta-field"><span><?= esc(lang('Tire.responsibleEmployee')) ?> <b class="reassign-employee-required d-none">*</b></span><select class="form-select" id="reassign-employee" name="employee_id" data-tom-select-placeholder="<?= esc(lang('Tire.searchEmployees')) ?>" data-search-url="<?= esc($employeeSearchUrl ?? '') ?>" data-search-scope="reassign"><option value=""><?= esc(lang('Tire.chooseResponsibleEmployee')) ?></option></select><small>Select an active or probationary employee responsible for this tire.</small></label>
     <label class="ta-field"><span><?= esc(lang('Tire.newInstalledDate')) ?> <b>*</b></span><input class="form-control ta-date" type="text" name="installed_date" value="<?= esc(date('Y-m-d')) ?>" autocomplete="off" required></label>
     <label class="ta-field"><span><?= esc(lang('Tire.newInstalledOdometer')) ?> <b class="reassign-odo-required">*</b></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="reassign-odometer" name="installed_odometer"><span class="input-group-text">km</span></div></label>
     <label class="ta-field"><span><?= esc(lang('Tire.pressureAtInstallation')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="pressure_at_install"><span class="input-group-text">bar</span></div></label>
     <label class="ta-field"><span><?= esc(lang('Tire.treadAtInstallation')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="tread_at_install"><span class="input-group-text">mm</span></div></label>
     <label class="ta-field ta-field-wide"><span><?= esc(lang('Tire.assignmentReason')) ?></span><input class="form-control" type="text" id="reassign-reason" name="assignment_reason" maxlength="255"></label>
     <?php if (($assignment->condition_status ?? '') === 'NEW' && ! empty($assignment->long_storage_flag)): ?><div class="form-check ta-field-wide d-none" id="reassign-long-storage-approval"><input class="form-check-input" type="checkbox" value="1" name="long_storage_approved" id="reassign-long-storage-approved"><label class="form-check-label" for="reassign-long-storage-approved"><?= esc(lang('Tire.longStorageTrailerApproval')) ?></label></div><?php endif; ?>
    </div><div class="ta-live" id="reassign-live" role="status" aria-live="polite" hidden></div><div class="form-check ta-ack d-none" id="reassign-ack-wrap"><input class="form-check-input" type="checkbox" value="1" name="axle_mismatch_ack" id="reassign-axle-ack"><label class="form-check-label" for="reassign-axle-ack"><?= esc(lang('Tire.axleMismatchConfirm')) ?></label></div></div><?php endif; ?>
   </div>
    <footer class="modal-footer"><button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()"><?= esc(lang('Tire.cancel')) ?></button><button class="btn <?= $reassign ? 'btn-primary' : 'btn-danger' ?> rounded-pill px-4" type="submit" id="<?= esc($submitButtonId) ?>"><span id="<?= esc($loadingSpinnerId) ?>" class="spinner-border spinner-border-sm me-2" style="display:none" aria-hidden="true"></span><?= esc($reassign ? lang('Tire.confirmReassignment') : lang('Tire.confirmRemoval')) ?></button></footer>
  </form>
 </div></div>
</div>
<?php include __DIR__ . '/_remove_modal_scripts.php'; ?>
<?php if ($reassign): ?>
<?php include __DIR__ . '/_remove_modal_scripts_2.php'; ?>
<?php include __DIR__ . '/_remove_modal_scripts_3.php'; ?>
<?php endif; ?>
