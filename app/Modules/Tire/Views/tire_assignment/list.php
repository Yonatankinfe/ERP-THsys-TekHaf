<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php $filters = $filters ?? []; ?>
<?php $assignmentStatuses = \App\Modules\Tire\Constants\TireAssignmentValues::STATUSES; ?>
<?php $assignmentFilterKeys = ['vehicle_id', 'position_id', 'status', 'asset_type', 'employee_id', 'installed_from', 'installed_to']; ?>
<?php $activeAssignmentFilterCount = count(array_filter($assignmentFilterKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== '')); ?>
<div class="tm-master ta-page">
    <x-page-head><div class="ta-page-head"><div><a class="ta-back" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left-long"></i> <?= esc(lang('Tire.tireMasterHeading')) ?></a><h2 class="bsc-headline mb-0"><?= esc(lang('Tire.assignmentsHeading')) ?></h2><p><?= esc(lang('Tire.assignmentsIntro')) ?></p></div>
        <div class="ta-page-actions">
            <?php if ($canViewVehicleCard): ?><a class="btn btn-outline-primary rounded-pill px-3" href="<?= url_to('tire-vehicle-card') ?>"><i class="fas fa-truck me-1" aria-hidden="true"></i><?= esc(lang('Tire.vehicleTireCard')) ?></a><?php endif; ?>
            <?php if ($canAssign): ?><button class="btn btn-primary rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-new') ?>" hx-target="#modals-container" hx-swap="innerHTML"><i class="fas fa-plus me-1"></i><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?>
        </div></div></x-page-head>
    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger rounded-3 py-2"><?= esc($error) ?></div><?php endif; ?>
    <div class="ta-summary row g-3 mb-3">
        <?php
        $activeRecords = array_filter($records, static fn (object $row): bool => $row->status === 'ACTIVE');
        $activeCount = count($activeRecords);
        $closedCount = count($records) - $activeCount;
        $activeVehicleIds = array_unique(array_filter(array_map(static fn (object $row): int => (int) ($row->vehicle_id ?? 0), $activeRecords), static fn (int $vehicleId): bool => $vehicleId > 0));
        $activeVehicleCount = count($activeVehicleIds);
        ?>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.assignmentRecords')) ?></small><strong id="assignment-total-count"><?= number_format($total) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.activeAssignments')) ?></small><strong id="assignment-active-count"><?= number_format($activeCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.closedAssignments')) ?></small><strong id="assignment-closed-count"><?= number_format($closedCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.vehiclesWithActiveTires')) ?></small><strong id="assignment-vehicle-count"><?= number_format($activeVehicleCount) ?></strong></div></div>
    </div>
    <div class="tm-results-grid">
        <section class="ta-surface ta-assignment-list-surface" aria-labelledby="assignment-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="assignment-list-title"><?= esc(lang('Tire.assignmentsHeading')) ?></span>
                <span class="tm-list-count"><span id="assignment-matching-count"><?= number_format($total) ?></span> <?= esc(lang('Tire.matchingRecords')) ?></span>
            </div>
            <form class="tm-toolbar" id="assignment-filter-form" method="get" action="<?= url_to('tire-assignment-list') ?>">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="assignment-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="assignment-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= esc(lang('Tire.searchAssignments')) ?>" aria-label="<?= esc(lang('Tire.searchAssignments')) ?>"></label>
                    <button class="tm-filter-toggle" id="assignment-filter-toggle" type="button" aria-expanded="<?= $activeAssignmentFilterCount > 0 ? 'true' : 'false' ?>" aria-controls="assignment-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= esc(lang('Tire.filter')) ?></span><span class="tm-filter-count" id="assignment-active-filter-count" aria-live="polite" <?= $activeAssignmentFilterCount > 0 ? '' : 'hidden' ?>><?= $activeAssignmentFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="assignment-filter-panel" <?= $activeAssignmentFilterCount > 0 ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong><?= esc(lang('Tire.filterOptions')) ?></strong><span><?= esc(lang('Tire.assignmentFilterOptionsHint')) ?></span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact">
                        <label class="tm-filter-label"><?= esc(lang('Tire.vehicle')) ?><select class="form-select" name="vehicle_id" id="assignment-filter-vehicle"><option value=""><?= esc(lang('Tire.allVehicles')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type)) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.position')) ?><select class="form-select" name="position_id" id="assignment-filter-position"><option value=""><?= esc(lang('Tire.allPositions')) ?></option><?php foreach ($positions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) ($filters['position_id'] ?? '') === (string) $position->id ? 'selected' : '' ?>><?= esc(ucfirst($position->asset_type) . ' · ' . $position->position_code) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.status')) ?><select class="form-select" name="status"><option value=""><?= esc(lang('Tire.allStatuses')) ?></option><?php foreach ($assignmentStatuses as $status): ?><option value="<?= $status ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(lang($status === 'ACTIVE' ? 'Tire.active' : 'Tire.closed')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.assetType')) ?><select class="form-select" name="asset_type"><option value=""><?= esc(lang('Tire.allAssetTypes')) ?></option><?php foreach (['truck', 'trailer', 'spare'] as $asset): ?><option value="<?= $asset ?>" <?= ($filters['asset_type'] ?? '') === $asset ? 'selected' : '' ?>><?= esc(ucfirst($asset)) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.employee')) ?><select class="form-select" name="employee_id" id="assignment-filter-employee"><option value=""><?= esc(lang('Tire.allEmployees')) ?></option><?php foreach (($employees ?? []) as $employee): ?><option value="<?= (int) $employee['id'] ?>" <?= (string) ($filters['employee_id'] ?? '') === (string) $employee['id'] ? 'selected' : '' ?>><?= esc($employee['label']) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.installedFrom')) ?><input class="form-control ta-filter-date" type="text" name="installed_from" value="<?= esc($filters['installed_from'] ?? '') ?>" autocomplete="off"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.installedTo')) ?><input class="form-control ta-filter-date" type="text" name="installed_to" value="<?= esc($filters['installed_to'] ?? '') ?>" autocomplete="off"></label>
                    </div>
                    <div class="tm-toolbar-actions"><a class="btn btn-light" href="<?= url_to('tire-assignment-list') ?>" data-assignment-clear><?= esc(lang('Tire.clearSearch')) ?></a></div>
                </div>
            </form>
            <div class="ta-ajax-results tm-table-wrap" id="assignment-results">
                <div class="ta-table-skeleton" id="assignment-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 5; $skeletonRow++): ?><div class="ta-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 11; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
                <div id="assignment-results-content" aria-live="polite"><?= view(\App\Modules\Tire\Constants\TireViews::TIRE_ASSIGNMENT_RESULTS, ['records' => $records, 'total' => $total, 'canRemove' => $canRemove, 'canViewVehicleCard' => $canViewVehicleCard]) ?></div>
            </div>
        </section>
    </div>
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
 let filterApplyTimer = null;

 const activeFilters = () => filterNames.filter((name) => {
  const field = form?.elements[name];
  if (!field) return false;
  return field.type === 'checkbox' ? field.checked : String(field.value || '').trim() !== '';
 });
 const updateFilterBadge = () => {
  const count = activeFilters().length;
  if (!filterBadge) return;
  filterBadge.textContent = String(count);
  filterBadge.hidden = count === 0;
 };

 const initializeTable = () => {
  const table = document.getElementById('tire-assignment-table');
  if (!table || !window.jQuery || typeof $.fn.DataTable === 'undefined') {
   dataTable = null;
   return;
  }
  dataTable = $(table).DataTable({
   paging: true,
   searching: true,
   info: true,
   dom: 'lrtip',
   order: [],
   autoWidth: false,
   pageLength: 25,
   lengthMenu: [10, 25, 50, 100],
   columnDefs: [{orderable: false, searchable: false, targets: [-1]}],
   drawCallback() {
    if (window.htmx) htmx.process(this.api().table().body());
    const info = this.api().page.info();
    const count = document.getElementById('assignment-matching-count');
    if (count) count.textContent = new Intl.NumberFormat().format(info.recordsDisplay);
   },
  });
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
  window.clearTimeout(searchTimer);
  window.clearTimeout(filterApplyTimer);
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
    document.getElementById('assignment-matching-count').textContent = format(fragment.dataset.assignmentTotal);
    document.getElementById('assignment-total-count').textContent = format(fragment.dataset.assignmentTotal);
    document.getElementById('assignment-active-count').textContent = format(fragment.dataset.activeCount);
    document.getElementById('assignment-closed-count').textContent = format(fragment.dataset.closedCount);
    document.getElementById('assignment-vehicle-count').textContent = format(fragment.dataset.activeVehicleCount);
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
 if (window.TomSelect) {
  ['assignment-filter-vehicle', 'assignment-filter-position', 'assignment-filter-employee'].forEach((id) => {
   const select = document.getElementById(id);
   if (select && !select.tomselect) new TomSelect(select, {
    create: false,
    allowEmptyOption: true,
    searchField: ['text'],
    dropdownParent: 'body',
    dropdownClass: 'ts-dropdown ta-select-dropdown',
   });
  });
 }
 filterToggle?.addEventListener('click', () => {
  if (!filterPanel) return;
  filterPanel.hidden = !filterPanel.hidden;
  filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
 });
 const scheduleFilterUpdate = () => {
  updateFilterBadge();
  window.clearTimeout(filterApplyTimer);
  filterApplyTimer = window.setTimeout(() => {
   const url = makeFilterUrl();
   history.replaceState({tireAssignments: true}, '', url);
   loadFilteredResults(false, url);
  }, 220);
 };
 filterPanel?.querySelectorAll('select, input').forEach((input) => {
  input.addEventListener('input', scheduleFilterUpdate);
  input.addEventListener('change', scheduleFilterUpdate);
 });
 document.querySelector('[data-assignment-clear]')?.addEventListener('click', (event) => {
  event.preventDefault();
  window.clearTimeout(filterApplyTimer);
  filterPanel?.querySelectorAll('input, select').forEach((element) => {
   if (element.type === 'checkbox') element.checked = false;
   else if (element._flatpickr) element._flatpickr.clear();
   else if (element.tomselect) element.tomselect.clear();
   else element.value = '';
  });
  if (search) search.value = '';
  updateFilterBadge();
  if (filterPanel) filterPanel.hidden = true;
  filterToggle?.setAttribute('aria-expanded', 'false');
  dataTable?.search('').draw();
  loadFilteredResults(true, form.action);
 });
 form?.addEventListener('submit', (event) => {
  event.preventDefault();
  updateFilterBadge();
  loadFilteredResults();
 });
 if (search && window.jQuery) {
  $(search).off('input.tireAssignments').on('input.tireAssignments', function () {
   const query = this.value;
   skeleton.hidden = false;
   results.hidden = true;
   window.clearTimeout(searchTimer);
   searchTimer = window.setTimeout(() => {
    dataTable?.search(query).draw();
    skeleton.hidden = true;
    results.hidden = false;
    dataTable?.columns.adjust();
   }, 140);
  });
 }
 window.addEventListener('popstate', () => {
  window.clearTimeout(filterApplyTimer);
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
  if (filterPanel) filterPanel.hidden = activeFilters().length === 0;
  filterToggle?.setAttribute('aria-expanded', String(activeFilters().length > 0));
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
