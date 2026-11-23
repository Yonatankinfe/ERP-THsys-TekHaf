<?php
$selectedVehicle = trim((string) ($selectedVehicleId ?? ''));
$selectedTire = trim((string) ($selectedTireId ?? ''));
$positionOptions = $selectedVehicle !== '' ? ($positions ?? []) : [];
$driverResolution = $driverResolution ?? null;
$driverEmployees = $driverResolution['employees'] ?? [];
if ($driverEmployees === []) $driverEmployees = $employees ?? [];
$selectedDriverId = (string) old('employee_id', $driverResolution['selected']['id'] ?? '');
$driverSource = strtoupper((string) old('employee_source', $driverResolution['source'] ?? 'MANUAL'));
$assetLabels = ['truck' => lang('Tire.assetTruck'), 'trailer' => lang('Tire.assetTrailer'), 'spare' => lang('Tire.assetSpare')];
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="assignTireTitle">
 <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"><div class="modal-content ta-modal">
  <header class="modal-header"><div><span class="ta-eyebrow"><?= esc(lang('Tire.tireAssignment')) ?></span><h2 class="modal-title" id="assignTireTitle"><?= esc(lang('Tire.assignTire')) ?></h2><p><?= esc(lang('Tire.assignTireIntro')) ?></p></div><button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button></header>
  <form hx-post="<?= url_to('tire-assignment-store') ?>" hx-target="#modal-response" hx-swap="innerHTML">
   <div id="modal-response"></div><?= csrf_field() ?><input type="hidden" name="return_url" value="<?= esc($returnUrl ?? url_to('tire-assignment-list')) ?>">
   <div class="modal-body"><div class="ta-form-grid">
    <label class="ta-field ta-field-wide"><span><?= esc(lang('Tire.tire')) ?> <b>*</b></span><select class="form-select" name="tire_id" id="assign-tire" data-tom-select-placeholder="<?= esc(lang('Tire.searchTires')) ?>" required><option value=""><?= esc(lang('Tire.chooseTire')) ?></option><?php foreach ($tires as $tire): ?><option value="<?= (int) $tire->id ?>" data-brand="<?= esc($tire->brand_name ?? '') ?>" data-size="<?= esc($tire->tire_size ?? '') ?>" data-ply="<?= esc($tire->ply_rating ?? '') ?>" data-pattern="<?= esc($tire->pattern ?? '') ?>" data-long="<?= (int) $tire->long_storage_flag ?>" data-condition="<?= esc($tire->condition_status) ?>" <?= (string) old('tire_id', $selectedTire) === (string) $tire->id ? 'selected' : '' ?>><?= esc($tire->serial_no . ' · ' . ($tire->brand_name ?? '') . ' · ' . ($tire->tire_size ?? '') . ' · ' . ($tire->ply_rating ?? '') . ' PR') ?></option><?php endforeach; ?></select><small><?= esc(lang('Tire.availableTiresOnlyHint')) ?></small></label>
    <label class="ta-field"><span><?= esc(lang('Tire.vehicle')) ?></span><select class="form-select" name="vehicle_id" id="assign-vehicle" data-tom-select-placeholder="<?= esc(lang('Tire.searchVehicles')) ?>" data-driver-url="<?= esc($assignedDriverUrl ?? '') ?>"><option value=""><?= esc(lang('Tire.spareWithoutVehicle')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" data-type="<?= esc($vehicle->vehicle_type) ?>" data-odometer="<?= esc($vehicle->current_odometer ?? '') ?>" <?= $selectedVehicle === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ($assetLabels[$vehicle->vehicle_type === 'trailer' ? 'trailer' : 'truck'] ?? ucfirst($vehicle->vehicle_type))) ?></option><?php endforeach; ?></select></label>
    <div class="ta-field"><label for="assign-employee"><span>Responsible employee <b>*</b></span></label><select class="form-select" name="employee_id" id="assign-employee" data-tom-select-placeholder="Search employees" data-search-url="<?= esc($employeeSearchUrl ?? '') ?>" data-search-scope="transport" required><option value="">Choose responsible employee</option><?php foreach ($driverEmployees as $employee): $employeeId = (int) ($employee['id'] ?? $employee['employee_id'] ?? 0); $name = trim((string) ($employee['employee_name'] ?? '')); $label = trim((string) ($employee['employee_code'] ?? '')) . ' — ' . ($name !== '' ? $name : 'Not recorded') . (! empty($employee['job_title']) ? ' (' . $employee['job_title'] . ')' : ''); ?><option value="<?= $employeeId ?>" <?= $selectedDriverId === (string) $employeeId ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?></select><input type="hidden" name="employee_source" id="assign-employee-source" value="<?= esc($driverSource) ?>"><span id="assign-employee-badge" class="ta-status-badge <?= $driverSource === 'AUTO' ? 'is-info' : ($driverSource === 'OVERRIDE' ? 'is-warning' : 'is-neutral') ?>"><?= esc($driverSource === 'AUTO' ? 'Auto-detected' : ($driverSource === 'OVERRIDE' ? 'Override' : 'Manual')) ?></span><small id="assign-employee-hint">One active vehicle driver is detected automatically. Otherwise select the responsible employee.</small>
     <?php if ($canOverrideDriver ?? false): ?><div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="assign-show-all-employees"><label class="form-check-label" for="assign-show-all-employees">Show all active employees</label></div><div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="assign-driver-override"><label class="form-check-label" for="assign-driver-override">Override vehicle driver assignment</label></div><div id="assign-driver-override-reason-wrap" class="mt-2" hidden><label class="form-label" for="assign-driver-override-reason">Override reason <b>*</b></label><textarea class="form-control" name="employee_override_reason" id="assign-driver-override-reason" rows="2" minlength="10" maxlength="255" placeholder="Explain why this employee is responsible for the tire"></textarea></div><?php else: ?><input type="hidden" id="assign-show-all-employees" value="0"><input type="hidden" id="assign-driver-override" value="0"><?php endif; ?>
    </div>
    <label class="ta-field"><span><?= esc(lang('Tire.position')) ?> <b>*</b></span><select class="form-select" name="position_id" id="assign-position" data-tom-select-placeholder="<?= esc(lang('Tire.searchPositions')) ?>" data-position-url="<?= url_to('tire-vehicle-positions', 0) ?>" required><option value=""><?= esc(lang('Tire.chooseVehicleFirst')) ?></option><?php foreach ($positionOptions as $position): ?><option value="<?= (int) $position->id ?>" data-asset="<?= esc($position->asset_type) ?>" <?= (string) ($selectedPositionId ?? '') === (string) $position->id ? 'selected' : '' ?> <?= ! empty($position->is_occupied) ? 'disabled' : '' ?>><?= esc($position->position_code . ' · ' . ucfirst($position->axle_type) . (! empty($position->is_occupied) ? ' — ' . ($position->tire_serial_no ?? lang('Tire.occupied')) : '')) ?></option><?php endforeach; ?></select><small id="assign-position-hint"><?= esc(lang('Tire.positionFiltersByVehicle')) ?></small></label>
    <label class="ta-field"><span><?= esc(lang('Tire.installedDate')) ?> <b>*</b></span><input class="form-control ta-date" type="text" name="installed_date" value="<?= esc(old('installed_date', date('Y-m-d'))) ?>" autocomplete="off" required></label>
    <label class="ta-field"><span><?= esc(lang('Tire.installedOdometer')) ?> <b class="odometer-required">*</b></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="installed_odometer" id="assign-odometer" value="<?= esc(old('installed_odometer')) ?>"><span class="input-group-text">km</span></div></label>
    <label class="ta-field"><span><?= esc(lang('Tire.pressureAtInstallation')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="pressure_at_install"><span class="input-group-text">bar</span></div></label>
    <label class="ta-field"><span><?= esc(lang('Tire.treadAtInstallation')) ?></span><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" name="tread_at_install"><span class="input-group-text">mm</span></div></label>
    <label class="ta-field ta-field-wide"><span><?= esc(lang('Tire.assignmentReason')) ?></span><input class="form-control" type="text" id="assign-reason" name="assignment_reason" maxlength="255" value="<?= esc(old('assignment_reason')) ?>" placeholder="<?= esc(lang('Tire.assignmentReasonPlaceholder')) ?>"></label>
    <label class="ta-field ta-field-wide"><span><?= esc(lang('Tire.remarks')) ?></span><textarea class="form-control" name="remarks" rows="2"><?= esc(old('remarks')) ?></textarea></label>
   </div><div class="ta-form-note"><i class="fas fa-circle-info"></i><span><?= esc(lang('Tire.assignmentCompatibilityHint')) ?></span></div>
   <div class="form-check mt-2 d-none" id="long-storage-approval"><input class="form-check-input" type="checkbox" value="1" name="long_storage_approved" id="long-storage-approved"><label class="form-check-label" for="long-storage-approved"><?= esc(lang('Tire.longStorageTrailerApproval')) ?></label></div>
    <div class="ta-live" id="assign-live" role="status" aria-live="polite" hidden></div>
    <div class="form-check ta-ack d-none" id="axle-ack-wrap"><input class="form-check-input" type="checkbox" value="1" name="axle_mismatch_ack" id="axle-mismatch-ack"><label class="form-check-label" for="axle-mismatch-ack"><?= esc(lang('Tire.axleMismatchConfirm')) ?></label></div>
   </div>
   <footer class="modal-footer"><button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()"><?= esc(lang('Tire.cancel')) ?></button><button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-check me-1"></i><?= esc(lang('Tire.confirmAssignment')) ?></button></footer>
  </form>
 </div></div>
</div>
<script>
(() => {
 const vehicle = document.getElementById('assign-vehicle');
 const position = document.getElementById('assign-position');
 const odometer = document.getElementById('assign-odometer');
 const tire = document.getElementById('assign-tire');
 const approval = document.getElementById('long-storage-approval');
 const approvalInput = document.getElementById('long-storage-approved');
 const assignmentReason = document.getElementById('assign-reason');
 const employee = document.getElementById('assign-employee');
 const employeeSource = document.getElementById('assign-employee-source');
 const employeeBadge = document.getElementById('assign-employee-badge');
 const driverOverride = document.getElementById('assign-driver-override');
 const overrideReasonWrap = document.getElementById('assign-driver-override-reason-wrap');
 const overrideReason = document.getElementById('assign-driver-override-reason');
 const showAllEmployees = document.getElementById('assign-show-all-employees');
 let driverCandidates = <?= json_encode($driverResolution['employees'] ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
 let updatingEmployee = false;
 const setDriverBadge = (source) => {
   employeeSource.value = source;
   employeeBadge.textContent = source === 'AUTO' ? 'Auto-detected' : (source === 'OVERRIDE' ? 'Override' : 'Manual');
   employeeBadge.className = 'ta-status-badge ' + (source === 'AUTO' ? 'is-info' : (source === 'OVERRIDE' ? 'is-warning' : 'is-neutral'));
 };
 const employeeOption = (row) => ({value:String(row.id || row.employee_id), text:(row.label || (String(row.employee_code || '') + ' — ' + (row.employee_name || row.username || 'Not recorded') + (row.job_title ? ' (' + row.job_title + ')' : '')))});
 const setEmployees = (rows, selectedId = '', source = 'MANUAL') => {
   const options = rows.map(employeeOption);
   updatingEmployee = true;
   if (employee.tomselect) {
     const control = employee.tomselect;
     control.clear(true); control.clearOptions();
     control.addOption({value:'', text:'Choose responsible employee'});
     options.forEach((option) => control.addOption(option));
     control.refreshOptions(false);
     if (selectedId) control.setValue(String(selectedId), true);
   } else {
     employee.innerHTML = '<option value="">Choose responsible employee</option>';
     options.forEach((row) => { const option=document.createElement('option'); option.value=row.value; option.textContent=row.text; employee.append(option); });
     employee.value = selectedId ? String(selectedId) : '';
   }
   setDriverBadge(source);
   updatingEmployee = false;
 };
 const searchEmployees = async (scope = 'transport') => {
   const url = new URL(employee.dataset.searchUrl, window.location.origin);
   url.searchParams.set('department', scope);
   const response = await fetch(url.toString(), {headers:{'Accept':'application/json'}});
   if (!response.ok) return [];
   return (await response.json()).employees || [];
 };
 const applyResolution = async (resolution) => {
   driverCandidates = resolution.employees || [];
   const selected = resolution.selected?.id ? String(resolution.selected.id) : '';
   const options = driverCandidates.length ? driverCandidates : await searchEmployees(showAllEmployees?.checked ? 'all' : 'transport');
   setEmployees(options, selected, selected ? 'AUTO' : 'MANUAL');
   if (driverOverride) driverOverride.checked = false;
   if (overrideReasonWrap) overrideReasonWrap.hidden = true;
   if (overrideReason) { overrideReason.required = false; overrideReason.value = ''; }
   updateEmployeeRequired();
 };
 const updateEmployeeRequired = () => {
   const selectedPosition = position?.selectedOptions[0];
   employee.required = Boolean(vehicle?.value || (selectedPosition?.dataset.asset && selectedPosition.dataset.asset !== 'spare'));
 };
 const setOptions = (rows, selected = '') => {
   const options = rows.map((row) => ({
     value: String(row.id),
      text: row.code + ' · ' + row.axle + (row.occupied ? ' — ' + row.serial : ''),
     disabled: Boolean(row.occupied),
     asset: row.asset,
   }));
   if (position.tomselect) {
     const select = position.tomselect;
     select.clear(true);
     select.clearOptions();
    options.forEach((option) => select.addOption(option));
     if (selected) select.setValue(String(selected), true);
     select.refreshOptions(false);
     return;
   }
   position.innerHTML='<option value=""><?= esc(lang('Tire.choosePosition')) ?></option>';
    options.forEach((row)=>{ const option=document.createElement('option'); option.value=row.value; option.textContent=row.text; option.disabled=row.disabled; option.dataset.asset=row.asset; position.append(option); });
   if (selected) position.value = String(selected);
 };
 const loadPositions = async () => {
   const id = vehicle.value || '0';
   const url = position.dataset.positionUrl.replace(/\/0\/positions$/, '/' + id + '/positions');
   const response = await fetch(url, {headers:{'Accept':'application/json'}});
    if (response.ok) { const data = await response.json(); setOptions(data.positions || []); }
   const needsOdometer = Boolean(vehicle.value);
   odometer.required = needsOdometer;
   document.querySelector('.odometer-required')?.classList.toggle('d-none', !needsOdometer);
    position.tomselect?.enable();
    updateEmployeeRequired();
 };
  const resolveDriver = async () => {
    if (!vehicle?.value) { await applyResolution({source:'MANUAL', selected:null, employees:[]}); return; }
    const url = vehicle.dataset.driverUrl.replace(/\/0\/assigned-driver$/, '/' + encodeURIComponent(vehicle.value) + '/assigned-driver');
    const response = await fetch(url, {headers:{'Accept':'application/json'}});
    if (response.ok) await applyResolution(await response.json());
  };
  vehicle?.addEventListener('change', () => { loadPositions(); resolveDriver(); });
  position?.addEventListener('change', updateEmployeeRequired);
  employee?.addEventListener('change', () => { if (!updatingEmployee) setDriverBadge(driverOverride?.checked ? 'OVERRIDE' : 'MANUAL'); });
  driverOverride?.addEventListener('change', () => {
    const active = driverOverride.checked;
    overrideReasonWrap.hidden = !active; overrideReason.required = active;
    setDriverBadge(active ? 'OVERRIDE' : 'MANUAL');
  });
  showAllEmployees?.addEventListener('change', async () => {
    if (showAllEmployees.checked) setEmployees(await searchEmployees('all'), employee.value, employeeSource.value);
    else setEmployees(driverCandidates.length ? driverCandidates : await searchEmployees('transport'), employee.value, employeeSource.value);
  });
 if (!positionOptionsCount()) loadPositions();
 function positionOptionsCount(){ return position.options.length > 1; }
 const updateLongStorage = () => { const selected = tire?.selectedOptions[0]; const longStoredNew = selected?.dataset.long === '1' && selected?.dataset.condition === 'NEW'; const onTrailer = vehicle?.selectedOptions[0]?.dataset.type === 'trailer'; const needsApproval = Boolean(longStoredNew && onTrailer); approval?.classList.toggle('d-none', !needsApproval); };
  tire?.addEventListener('change', updateLongStorage); vehicle?.addEventListener('change', updateLongStorage); updateLongStorage();
  updateEmployeeRequired();
  if (vehicle?.value && driverCandidates.length === 0) resolveDriver();
 if (window.flatpickr) document.querySelectorAll('.ta-date').forEach((input)=>flatpickr(input,{dateFormat:'Y-m-d',maxDate:'today',disableMobile:true,appendTo:document.body}));
})();
</script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-live.js') ?></script>
<script>
(() => {
 const form = document.querySelector('#modal form');
 window.tireLiveValidate({
  form, url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  feedback: document.getElementById('assign-live'), ackWrap: document.getElementById('axle-ack-wrap'),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
 // flatpickr writes the date without a native change event on the input
 form.elements.installed_date?.addEventListener('blur', () => form.elements.installed_date.dispatchEvent(new Event('change')));
})();
</script>
