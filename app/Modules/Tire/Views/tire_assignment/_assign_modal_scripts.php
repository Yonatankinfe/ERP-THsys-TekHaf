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
     text: row.code + ' · ' + row.asset + ' · ' + row.axle + (row.occupied ? ' — ' + row.serial : (!row.active ? ' — inactive' : '')),
     disabled: Boolean(row.occupied) || !Boolean(row.compatible) || !Boolean(row.active),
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
