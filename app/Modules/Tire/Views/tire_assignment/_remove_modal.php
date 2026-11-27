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
<script>
(() => {
 const modal=document.getElementById('modal');
 window.__tireAssignmentDropdownListeners?.abort();
 const dropdownListeners=new AbortController();
 window.__tireAssignmentDropdownListeners=dropdownListeners;
 const vehicle=document.getElementById('reassign-vehicle'), position=document.getElementById('reassign-position'), employee=document.getElementById('reassign-employee'), odo=document.getElementById('reassign-odometer'), reason=document.getElementById('reassign-reason'), approval=document.getElementById('reassign-long-storage-approval'), approvalInput=document.getElementById('reassign-long-storage-approved');
 const positionDropdown=(select)=>{
  const instance=select?.tomselect, dropdown=instance?.dropdown, control=instance?.control;
  if(!dropdown||!control)return;
  const rect=control.getBoundingClientRect(), gap=4, viewportPadding=8;
  const below=Math.max(0,window.innerHeight-rect.bottom-viewportPadding), above=Math.max(0,rect.top-viewportPadding);
  const openAbove=below<180&&above>below;
  const available=openAbove?above:below;
  const maxHeight=Math.max(96,Math.min(288,available));
  const width=Math.min(rect.width,window.innerWidth-viewportPadding*2);
  const left=Math.max(viewportPadding,Math.min(rect.left,window.innerWidth-width-viewportPadding));
  dropdown.style.position='fixed';
  dropdown.style.left=`${left}px`;
  dropdown.style.right='auto';
  dropdown.style.width=`${width}px`;
  dropdown.style.minWidth=`${width}px`;
  dropdown.style.maxWidth=`${width}px`;
  dropdown.style.top=openAbove?'auto':`${rect.bottom+gap}px`;
  dropdown.style.bottom=openAbove?`${window.innerHeight-rect.top+gap}px`:'auto';
  dropdown.style.maxHeight=`${maxHeight}px`;
  dropdown.style.zIndex='2060';
  const content=dropdown.querySelector('.ts-dropdown-content');
  if(content)content.style.maxHeight=`${maxHeight}px`;
 };
 const scheduleDropdownPosition=()=>window.requestAnimationFrame(()=>{positionDropdown(vehicle);positionDropdown(position);positionDropdown(employee);});
 const initSelect=(el,settings={})=>{if(el&&window.TomSelect&&!el.tomselect)new TomSelect(el,{create:false,allowEmptyOption:true,dropdownParent:document.body,dropdownClass:'ts-dropdown ta-select-dropdown',onDropdownOpen:()=>window.requestAnimationFrame(()=>positionDropdown(el)),...settings});};
 const loadResponsibleEmployees=(query,callback)=>{const url=new URL(employee.dataset.searchUrl,window.location.origin);url.searchParams.set('q',query||'');url.searchParams.set('scope',employee.dataset.searchScope||'reassign');fetch(url.toString(),{headers:{Accept:'application/json'}}).then((response)=>response.ok?response.json():{employees:[]}).then((data)=>callback((data.employees||[]).map((row)=>({value:String(row.id||row.employee_id),text:row.label||`${row.employee_code||''} — ${row.employee_name||row.username||'Not recorded'}`})))).catch(()=>callback());};
 initSelect(vehicle); initSelect(position); initSelect(employee,{valueField:'value',labelField:'text',searchField:['text'],preload:'focus',load:loadResponsibleEmployees});
 modal?.addEventListener('scroll',scheduleDropdownPosition,{capture:true,signal:dropdownListeners.signal});
 window.addEventListener('scroll',scheduleDropdownPosition,{capture:true,signal:dropdownListeners.signal});
 window.addEventListener('resize',scheduleDropdownPosition,{signal:dropdownListeners.signal});
 const refreshResponsibleEmployee=()=>{if(!employee)return;const required=Boolean(vehicle?.value);employee.required=required;document.querySelector('.reassign-employee-required')?.classList.toggle('d-none',!required);};
 const refreshAssignmentOptions=async()=>{refreshResponsibleEmployee();const id=vehicle.value||'0';const url=position.dataset.positionUrl.replace(/\/0\/positions$/, '/'+id+'/positions');const response=await fetch(url,{headers:{Accept:'application/json'}});if(response.ok){const data=await response.json();position.tomselect?.clear(true);position.tomselect?.clearOptions();(data.positions||[]).forEach((row)=>position.tomselect?.addOption({value:String(row.id),text:row.code+' · '+row.axle+(row.occupied?' — '+row.serial:''),disabled:row.occupied}));if(!position.tomselect){position.innerHTML='<option value=""><?= esc(lang('Tire.choosePosition')) ?></option>';(data.positions||[]).forEach((row)=>{const option=document.createElement('option');option.value=row.id;option.textContent=row.code+' · '+row.axle+(row.occupied?' — '+row.serial:'');option.disabled=row.occupied;position.append(option);});}}const selected=vehicle.selectedOptions[0];const requiresOdometer=Boolean(vehicle.value);odo.required=requiresOdometer;document.querySelector('.reassign-odo-required')?.classList.toggle('d-none',!requiresOdometer);if(selected?.dataset.odometer)odo.value=selected.dataset.odometer;const needsApproval=Boolean(approval&&selected?.dataset.type==='trailer');approval?.classList.toggle('d-none',!needsApproval);};
 if(vehicle&&position){vehicle.addEventListener('change',refreshAssignmentOptions);refreshAssignmentOptions();}
 const submitForm=document.querySelector('#modal form'), submitButton=document.getElementById('<?= esc($submitButtonId) ?>'), spinner=document.getElementById('<?= esc($loadingSpinnerId) ?>');
 const setSubmissionBusy=(busy)=>{submitForm?.querySelectorAll('input:not([type="hidden"]),textarea,select').forEach((field)=>{field.disabled=busy;if(field.tagName==='SELECT'&&field.tomselect){if(busy){field.tomselect.close();field.tomselect.disable();}else{field.tomselect.enable();}}});submitForm?.querySelectorAll('button').forEach((button)=>{button.disabled=busy;});if(submitButton)submitButton.disabled=busy;if(spinner)spinner.style.display=busy?'inline-block':'none';submitButton?.setAttribute('aria-busy',String(busy));};
 const isFormRequest=(event)=>event.target===submitForm||submitForm?.contains(event.target)||event.detail?.elt===submitForm;
 submitForm?.addEventListener('htmx:beforeRequest',(event)=>{if(isFormRequest(event))setSubmissionBusy(true);});
 submitForm?.addEventListener('htmx:afterRequest',(event)=>{if(isFormRequest(event))setSubmissionBusy(false);});
 submitForm?.addEventListener('htmx:sendError',(event)=>{if(isFormRequest(event))setSubmissionBusy(false);});
 if(window.flatpickr)document.querySelectorAll('.ta-date').forEach((input)=>flatpickr(input,{dateFormat:'Y-m-d',maxDate:'today',disableMobile:true,appendTo:document.body}));
 // Live segment KM preview (removed odometer - installed odometer).
 const removedOdo=document.querySelector('#modal [name="removed_odometer"]');
 const segmentBox=document.getElementById('remove-segment');
 const installedKm=<?= json_encode((float) ($assignment->installed_odometer ?? 0)) ?>;
 const segmentLabel=<?= json_encode(lang('Tire.segmentKm')) ?>;
 const updateSegment=()=>{if(!segmentBox)return;const value=parseFloat(removedOdo?.value);if(!isFinite(value)||value<0){segmentBox.hidden=true;segmentBox.replaceChildren();return;}const km=Math.max(0,value-installedKm);const row=document.createElement('div');row.className='ta-live-item is-ok';const icon=document.createElement('i');icon.className='fas fa-road';icon.setAttribute('aria-hidden','true');const text=document.createElement('span');text.textContent=segmentLabel+': '+km.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})+' km ('+value.toLocaleString()+' − '+installedKm.toLocaleString()+')';row.append(icon,text);segmentBox.replaceChildren(row);segmentBox.hidden=false;};
 removedOdo?.addEventListener('input',updateSegment);updateSegment();
})();
</script>
<?php if ($reassign): ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-live.js') ?></script>
<script>
(() => {
 const form = document.querySelector('#modal form');
 window.tireLiveValidate({
  form, url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  fixedTireId: <?= (int) $assignment->tire_id ?>, reassignHash: <?= json_encode($assignment->hash_id) ?>,
  feedback: document.getElementById('reassign-live'), ackWrap: document.getElementById('reassign-ack-wrap'),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
 form.elements.installed_date?.addEventListener('blur', () => form.elements.installed_date.dispatchEvent(new Event('change')));
})();
</script>
<?php endif; ?>
