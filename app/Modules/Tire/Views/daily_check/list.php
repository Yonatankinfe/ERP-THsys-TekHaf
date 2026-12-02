<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$advancedKeys = ['vehicle_id', 'driver_employee_id', 'date_from', 'date_to'];
$filterKeys = ['overall_status', 'status', ...$advancedKeys];
$activeFilterCount = count(array_filter($filterKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== ''));
$advancedOpen = $activeFilterCount > 0;
$hasActiveFilters = count(array_filter($filters, static fn ($value): bool => trim((string) $value) !== '')) > 0;
$searchValue = (string) ($filters['search'] ?? '');
?>

<div class="tm-master tm-list-page tdc-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Driver Daily Check</li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0">Driver Daily Check</h1>
            <p class="erp-page-head__sub">Review driver tire checks, reported conditions and safety issues.</p>
        </div>
        <?php if ($canCreate): ?>
            <div class="erp-page-head__actions tm-page-actions">
                <a class="btn btn-primary px-4" href="<?= url_to('tire-daily-check-create') ?>"><i class="fas fa-plus" aria-hidden="true"></i> New Daily Check</a>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="Daily check summary">
        <?php foreach ([
            ['Checks', (int) $total],
            ['Submitted', count(array_filter($records, static fn ($row): bool => $row->status === 'SUBMITTED'))],
            ['Drafts', count(array_filter($records, static fn ($row): bool => $row->status === 'DRAFT'))],
            ['Safety fails', count(array_filter($records, static fn ($row): bool => $row->overall_status === 'SAFETY_FAIL'))],
        ] as [$label, $value]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) $value) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="daily-check-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="daily-check-list-title">Daily checks</span>
                <span class="tm-list-count"><span id="tdc-record-count"><?= number_format((int) $total) ?></span> matching checks</span>
            </div>

            <form method="get" action="<?= url_to('tire-daily-check-list') ?>" class="tm-toolbar" id="tdc-filter-form">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="tdc-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tdc-search" name="search" value="<?= esc($searchValue) ?>" placeholder="Search check number, plate or driver" aria-label="Search daily checks"></label>
                    <button class="tm-filter-toggle" id="tdc-filter-toggle" type="button" aria-expanded="<?= $advancedOpen ? 'true' : 'false' ?>" aria-controls="tdc-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span>Filter</span><span class="tm-filter-count" id="tdc-active-filter-count" aria-live="polite" <?= $activeFilterCount > 0 ? '' : 'hidden' ?>><?= $activeFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="tdc-filter-panel" <?= $advancedOpen ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong>Filter daily checks</strong><span>Choose a result, status, vehicle, driver or date range.</span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact">
                        <label class="tm-filter-label">Overall result
                            <select class="form-select" name="overall_status" aria-label="Overall result">
                                <option value="">All results</option>
                                <?php foreach ($overallStatuses as $overall): ?>
                                    <option value="<?= esc($overall) ?>" <?= ($filters['overall_status'] ?? '') === $overall ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $overall)))) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Check status
                            <select class="form-select" name="status" aria-label="Check status">
                                <option value="">All statuses</option>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= esc($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(ucfirst(strtolower($status))) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Vehicle
                            <select class="form-select" name="vehicle_id">
                                <option value="">All vehicles</option>
                                <?php foreach ($vehicles as $vehicle): ?>
                                    <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst((string) $vehicle->vehicle_type)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Driver
                            <select class="form-select" name="driver_employee_id">
                                <option value="">All drivers</option>
                                <?php foreach ($drivers as $driver): $driverLabel = trim((string) (($driver->first_name ?? '') . ' ' . ($driver->last_name ?? ''))) ?: ($driver->employee_number ?? ('Employee #' . $driver->id)); ?>
                                    <option value="<?= (int) $driver->id ?>" <?= (string) ($filters['driver_employee_id'] ?? '') === (string) $driver->id ? 'selected' : '' ?>><?= esc($driverLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">From<input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label">To<input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>"></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <a class="btn btn-light" href="<?= url_to('tire-daily-check-list') ?>">Clear filters</a>
                        <button class="btn btn-primary" type="submit">Apply filters</button>
                    </div>
                </div>
            </form>

            <?php if ($records === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-clipboard-check" aria-hidden="true"></i><strong>No daily checks found</strong><div><?= $hasActiveFilters ? 'Try changing or clearing the filters.' : 'Create a check for a fleet vehicle to begin.' ?></div></div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table tdc-list-table" id="tdc-list-table">
                        <thead>
                            <tr>
                                <th>Check No</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Overall Result</th>
                                <th>Positions</th>
                                <th>Requests</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($records as $record): ?>
                            <?php
                            $checkNumber = $record->check_number ?: 'TDC-' . $record->id;
                            $vehicleMeta = trim(
                                ucfirst((string) ($record->vehicle_type ?? ''))
                                . ($record->odometer === null ? '' : ' · ' . number_format((float) $record->odometer, 2) . ' km'),
                                ' ·'
                            );
                            $overallClass = match ($record->overall_status) {
                                'SAFETY_FAIL' => 'red',
                                'WARNING'     => 'amber',
                                default       => 'green',
                            };
                            ?>
                            <tr>
                                <td><a href="<?= url_to('tire-daily-check-show', $record->hash_id) ?>"><?= esc($checkNumber) ?></a><span class="tm-cell-sub"><?= esc($record->check_date) ?></span></td>
                                <td><strong><?= esc($record->plate_number ?? '-') ?></strong><span class="tm-cell-sub"><?= esc($vehicleMeta) ?></span></td>
                                <td><?= esc($record->driver_name ?? '-') ?></td>
                                <td><span class="tm-status-badge <?= $overallClass ?>"><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $record->overall_status)))) ?></span></td>
                                <td><strong><?= (int) $record->positions_checked ?></strong><span class="tm-cell-sub">Flagged <?= (int) $record->flagged_count ?> · Safety fails <?= (int) $record->safety_fail_count ?></span></td>
                                <td><span class="tm-status-badge <?= (int) $record->request_created === 1 ? 'blue' : 'gray' ?>"><?= (int) $record->request_created === 1 ? 'Created' : 'None' ?></span></td>
                                <td><span class="tm-status-badge <?= $record->status === 'SUBMITTED' ? 'blue' : 'gray' ?>"><?= esc(ucfirst(strtolower((string) $record->status))) ?></span></td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="true" title="Daily check actions" aria-label="Daily check actions: <?= esc($checkNumber) ?>"></button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><a class="dropdown-item" href="<?= url_to('tire-daily-check-show', $record->hash_id) ?>">View</a></li>
                                            <?php if ($canEdit && $record->status === 'DRAFT'): ?>
                                                <li><a class="dropdown-item" href="<?= url_to('tire-daily-check-edit', $record->hash_id) ?>">Edit draft</a></li>
                                            <?php endif; ?>
                                            <?php if (! empty($record->vehicle_hash_id)): ?>
                                                <li><a class="dropdown-item" href="<?= url_to('tire-vehicle-card-show', $record->vehicle_hash_id) ?>">Vehicle tire card</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('tdc-list-table');
    const search = document.getElementById('tdc-search');
    const count = document.getElementById('tdc-record-count');
    const filterToggle = document.getElementById('tdc-filter-toggle');
    const filterPanel = document.getElementById('tdc-filter-panel');
    const filterBadge = document.getElementById('tdc-active-filter-count');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    const form = document.getElementById('tdc-filter-form');

    filterToggle?.addEventListener('click', function () {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });

    const updateFilterBadge = function () {
        if (!form || !filterBadge) return;
        const activeCount = filterNames.filter((name) => String(form.elements[name]?.value || '').trim() !== '').length;
        filterBadge.textContent = String(activeCount);
        filterBadge.hidden = activeCount === 0;
    };
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
        field.addEventListener('input', updateFilterBadge);
        field.addEventListener('change', updateFilterBadge);
    });

    if (!table || !window.jQuery || !jQuery.fn.DataTable) return;

    const dataTable = jQuery(table).DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
            info: <?= json_encode(lang('Tire.dataTableInfo'), JSON_THROW_ON_ERROR) ?>,
            infoEmpty: <?= json_encode(lang('Tire.dataTableInfoEmpty'), JSON_THROW_ON_ERROR) ?>,
            infoFiltered: <?= json_encode(lang('Tire.dataTableInfoFiltered'), JSON_THROW_ON_ERROR) ?>,
            zeroRecords: <?= json_encode(lang('Tire.dataTableZeroRecords'), JSON_THROW_ON_ERROR) ?>,
            emptyTable: <?= json_encode(lang('Tire.dataTableEmptyTable'), JSON_THROW_ON_ERROR) ?>,
            processing: <?= json_encode(lang('Tire.dataTableProcessing'), JSON_THROW_ON_ERROR) ?>,
            paginate: {
                previous: <?= json_encode(lang('Tire.dataTablePrevious'), JSON_THROW_ON_ERROR) ?>,
                next: <?= json_encode(lang('Tire.dataTableNext'), JSON_THROW_ON_ERROR) ?>,
            },
        },
        columnDefs: [{ orderable: false, searchable: false, targets: [-1] }],
        drawCallback: function () {
            const page = this.api().page.info();
            if (count) count.textContent = new Intl.NumberFormat().format(page.recordsDisplay);
        },
    });

    if (search) {
        if (search.value) dataTable.search(search.value).draw();
        jQuery(search).on('input.tdcList', function () {
            dataTable.search(this.value).draw();
        });
    }
});
</script>
<?php $this->endSection() ?>
