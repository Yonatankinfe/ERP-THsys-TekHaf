<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php $filters = $filters ?? []; ?>
<?php $assignmentStatuses = \App\Modules\Tire\Constants\TireAssignmentValues::STATUSES; ?>
<?php $assignmentFilterKeys = ['vehicle_id', 'position_id', 'status', 'asset_type', 'employee_id', 'installed_from', 'installed_to']; ?>
<?php $activeAssignmentFilterCount = count(array_filter($assignmentFilterKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== '')); ?>
<div class="ta-page">
    <x-page-head><div class="ta-page-head"><div><a class="ta-back" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left-long"></i> <?= esc(lang('Tire.tireMasterHeading')) ?></a><h2 class="bsc-headline mb-0"><?= esc(lang('Tire.assignmentsHeading')) ?></h2><p><?= esc(lang('Tire.assignmentsIntro')) ?></p></div>
        <?php if ($canAssign): ?><button class="btn btn-primary rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-new') ?>" hx-target="#modals-container" hx-swap="innerHTML"><i class="fas fa-plus me-1"></i><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?></div></x-page-head>
    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger rounded-3 py-2"><?= esc($error) ?></div><?php endif; ?>
    <div class="ta-summary row g-3 mb-3">
        <?php $activeCount = count(array_filter($records, static fn (object $row): bool => $row->status === 'ACTIVE')); $closedCount = count($records) - $activeCount; ?>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.assignmentRecords')) ?></small><strong id="assignment-total-count"><?= number_format($total) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.activeAssignments')) ?></small><strong id="assignment-active-count"><?= number_format($activeCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.closedAssignments')) ?></small><strong id="assignment-closed-count"><?= number_format($closedCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><a class="ta-stat ta-stat-link" href="<?= url_to('tire-vehicle-card') ?>"><small><?= esc(lang('Tire.vehicleTireCard')) ?></small><strong><i class="fas fa-arrow-up-right-from-square"></i></strong></a></div>
    </div>
    <section class="ta-surface">
        <form class="ta-toolbar" id="assignment-filter-form" method="get" action="<?= url_to('tire-assignment-list') ?>">
            <div class="ta-toolbar-main">
                <label class="ta-search" for="assignment-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="assignment-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= esc(lang('Tire.searchAssignments')) ?>" aria-label="<?= esc(lang('Tire.searchAssignments')) ?>"></label>
                <button class="ta-filter-toggle" id="assignment-filter-toggle" type="button" aria-expanded="<?= $activeAssignmentFilterCount > 0 ? 'true' : 'false' ?>" aria-controls="assignment-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= esc(lang('Tire.filter')) ?></span><span class="ta-filter-count" id="assignment-active-filter-count" <?= $activeAssignmentFilterCount > 0 ? '' : 'hidden' ?>><?= $activeAssignmentFilterCount ?></span></button>
            </div>
            <div class="ta-filter-panel" id="assignment-filter-panel" <?= $activeAssignmentFilterCount > 0 ? '' : 'hidden' ?>>
                <div class="ta-filter-grid">
                    <label class="ta-filter-label"><?= esc(lang('Tire.vehicle')) ?><select class="form-select" name="vehicle_id"><option value=""><?= esc(lang('Tire.allVehicles')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type)) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-filter-label"><?= esc(lang('Tire.position')) ?><select class="form-select" name="position_id"><option value=""><?= esc(lang('Tire.allPositions')) ?></option><?php foreach ($positions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) ($filters['position_id'] ?? '') === (string) $position->id ? 'selected' : '' ?>><?= esc(ucfirst($position->asset_type) . ' · ' . $position->position_code) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-filter-label"><?= esc(lang('Tire.status')) ?><select class="form-select" name="status"><option value=""><?= esc(lang('Tire.allStatuses')) ?></option><?php foreach ($assignmentStatuses as $status): ?><option value="<?= $status ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(lang($status === 'ACTIVE' ? 'Tire.active' : 'Tire.closed')) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-filter-label"><?= esc(lang('Tire.assetType')) ?><select class="form-select" name="asset_type"><option value=""><?= esc(lang('Tire.allAssetTypes')) ?></option><?php foreach (['truck', 'trailer', 'spare'] as $asset): ?><option value="<?= $asset ?>" <?= ($filters['asset_type'] ?? '') === $asset ? 'selected' : '' ?>><?= esc(ucfirst($asset)) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-filter-label">Employee<select class="form-select" name="employee_id" id="assignment-filter-employee"><option value="">All employees</option><?php foreach (($employees ?? []) as $employee): ?><option value="<?= (int) $employee['id'] ?>" <?= (string) ($filters['employee_id'] ?? '') === (string) $employee['id'] ? 'selected' : '' ?>><?= esc($employee['label']) ?></option><?php endforeach; ?></select></label>
                    <label class="ta-filter-label"><?= esc(lang('Tire.installedFrom')) ?><input class="form-control ta-filter-date" type="text" name="installed_from" value="<?= esc($filters['installed_from'] ?? '') ?>" autocomplete="off"></label>
                    <label class="ta-filter-label"><?= esc(lang('Tire.installedTo')) ?><input class="form-control ta-filter-date" type="text" name="installed_to" value="<?= esc($filters['installed_to'] ?? '') ?>" autocomplete="off"></label>
                </div>
                <div class="ta-filter-actions"><button class="btn btn-light rounded-pill" id="assignment-clear-filters" type="button"><?= esc(lang('Tire.clearSearch')) ?></button><button class="btn btn-primary rounded-pill px-3" id="assignment-apply-filters" type="button"><?= esc(lang('Tire.filter')) ?></button></div>
            </div>
        </form>
        <div class="ta-ajax-results" id="assignment-results">
            <div class="ta-table-skeleton" id="assignment-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 5; $skeletonRow++): ?><div class="ta-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 11; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
            <div id="assignment-results-content" aria-live="polite"><?= view(\App\Modules\Tire\Constants\TireViews::TIRE_ASSIGNMENT_RESULTS, ['records' => $records, 'total' => $total, 'canRemove' => $canRemove, 'canViewTires' => $canViewTires, 'canViewVehicleCard' => $canViewVehicleCard]) ?></div>
        </div>
    </section>
</div>
<div id="modals-container"></div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
<script>
(() => {
 const form = document.getElementById('assignment-filter-form');
 const search = document.getElementById('assignment-search');
 const results = document.getElementById('assignment-results-content');
 const skeleton = document.getElementById('assignment-table-skeleton');
 const filterPanel = document.getElementById('assignment-filter-panel');
 const filterToggle = document.getElementById('assignment-filter-toggle');
 const filterBadge = document.getElementById('assignment-active-filter-count');
 const filterNames = ['vehicle_id', 'position_id', 'status', 'asset_type', 'employee_id', 'installed_from', 'installed_to'];
 let dataTable = null;
 let requestController = null;
 let searchTimer = null;

 const activeFilters = () => filterNames.filter((name) => String(form.elements[name]?.value || '').trim() !== '');
 const updateFilterBadge = () => {
  const count = activeFilters().length;
  filterBadge.textContent = String(count);
  filterBadge.hidden = count === 0;
 };

 const initializeTable = () => {
  const table = document.getElementById('tire-assignment-table');
  if (!table || typeof $.fn.DataTable === 'undefined') {
   dataTable = null;
   return;
  }
  dataTable = $(table).DataTable({pageLength: 10, order: [[0, 'desc']], autoWidth: false, dom: 'lrtip', searching: true, columnDefs: [{targets: -1, orderable: false, searchable: false}]});
  if (search?.value) dataTable.search(search.value).draw();
 };

 const makeFilterUrl = () => {
  const params = new URLSearchParams();
  new FormData(form).forEach((value, key) => {
   const normalized = String(value).trim();
   if (normalized !== '') params.append(key, normalized);
  });
  const query = params.toString();
  return query ? `${form.action}?${query}` : form.action;
 };

 const loadFilteredResults = async (updateHistory = true, url = makeFilterUrl()) => {
  requestController?.abort();
  requestController = new AbortController();
  skeleton.hidden = false;
  results.hidden = true;
  try {
   const response = await fetch(url, {
    method: 'GET',
    headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html'},
    signal: requestController.signal,
   });
   if (!response.ok) throw new Error(`Assignment list request failed (${response.status})`);
   const html = await response.text();
   const csrfToken = response.headers.get('X-CSRF-TOKEN');
   if (csrfToken) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input) => input.value = csrfToken);
   if (dataTable) {
    dataTable.destroy(false);
    dataTable = null;
   }
   results.innerHTML = html;
   results.hidden = false;
   skeleton.hidden = true;
   const fragment = results.querySelector('[data-assignment-total]');
   if (fragment) {
    const format = (value) => new Intl.NumberFormat().format(Number(value || 0));
    document.getElementById('assignment-total-count').textContent = format(fragment.dataset.assignmentTotal);
    document.getElementById('assignment-active-count').textContent = format(fragment.dataset.activeCount);
    document.getElementById('assignment-closed-count').textContent = format(fragment.dataset.closedCount);
   }
   if (updateHistory) history.pushState({tireAssignments: true}, '', url);
   if (window.htmx) htmx.process(results);
   initializeTable();
  } catch (error) {
   if (error.name !== 'AbortError') {
    skeleton.hidden = true;
    results.hidden = false;
    console.error(error);
   }
  }
 };

 if (window.flatpickr) {
  document.querySelectorAll('.ta-filter-date').forEach((input) => flatpickr(input, {dateFormat: 'Y-m-d', disableMobile: true, allowInput: true}));
 }
 const employeeFilter = document.getElementById('assignment-filter-employee');
 if (employeeFilter && window.TomSelect) new TomSelect(employeeFilter, {create:false, allowEmptyOption:true, searchField:['text']});
 filterToggle?.addEventListener('click', () => {
  const expanded = filterToggle.getAttribute('aria-expanded') === 'true';
  filterToggle.setAttribute('aria-expanded', String(!expanded));
  filterPanel.hidden = expanded;
 });
 filterPanel?.querySelectorAll('select, input').forEach((input) => input.addEventListener('change', updateFilterBadge));
 document.getElementById('assignment-apply-filters')?.addEventListener('click', () => {
  updateFilterBadge();
  form.requestSubmit();
 });
 document.getElementById('assignment-clear-filters')?.addEventListener('click', () => {
  filterNames.forEach((name) => {
   const input = form.elements[name];
   if (!input) return;
   if (input._flatpickr) input._flatpickr.clear();
   else if (input.tomselect) input.tomselect.clear();
   else input.value = '';
  });
  if (search) {
   search.value = '';
   dataTable?.search('');
  }
  updateFilterBadge();
  loadFilteredResults(true, form.action);
 });
 form?.addEventListener('submit', (event) => {
  event.preventDefault();
  updateFilterBadge();
  loadFilteredResults();
 });
 if (search) {
  $(search).off('input.tireAssignments').on('input.tireAssignments', function () {
   window.clearTimeout(searchTimer);
   searchTimer = window.setTimeout(() => dataTable?.search(this.value).draw(), 120);
  });
 }
 window.addEventListener('popstate', () => {
  const params = new URLSearchParams(window.location.search);
  Array.from(form.elements).forEach((element) => {
   if (!element.name) return;
    if (element.type === 'checkbox') element.checked = params.get(element.name) === element.value;
   else {
    const value = params.get(element.name) || '';
    if (element._flatpickr) element._flatpickr.setDate(value, false);
    else if (element.tomselect) element.tomselect.setValue(value, false);
    else element.value = value;
   }
  });
  updateFilterBadge();
  loadFilteredResults(false, window.location.pathname + window.location.search);
 });
 updateFilterBadge();
 initializeTable();
 document.body.addEventListener('htmx:afterSwap', (event) => { if (event.detail?.target?.id === 'modals-container') { const modal = document.querySelector('#modals-container #modal'); if (modal) { requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); }); } } });
 document.body.addEventListener('htmx:beforeSwap', (event) => { if (event.detail.xhr.status === 422 && event.detail.target?.id === 'modal-response') event.detail.shouldSwap = true; });
 document.body.addEventListener('htmx:afterRequest', (event) => { const token = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN'); if (token) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input) => input.value = token); });
})();
function closeTireAssignmentModal(){ document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150); }
</script><?php $this->endSection() ?>
