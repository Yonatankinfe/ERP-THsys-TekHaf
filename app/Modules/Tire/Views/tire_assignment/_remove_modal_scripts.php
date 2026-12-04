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
