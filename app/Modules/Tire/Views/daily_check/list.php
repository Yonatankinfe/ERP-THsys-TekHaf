<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php $filters = $filters ?? []; ?>
<div class="tdc-page">
    <x-page-head>
        <div class="tdc-head">
            <div>
                <a class="tdc-back" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left-long"></i> Tire Master</a>
                <h2 class="bsc-headline mb-0">Driver Daily Check</h2>
                <p>Daily tire condition checks performed by drivers in the yard.</p>
            </div>
            <?php if ($canCreate): ?>
                <a class="btn btn-primary rounded-pill px-3" href="<?= url_to('tire-daily-check-create') ?>"><i class="fas fa-plus me-1"></i>New Daily Check</a>
            <?php endif; ?>
        </div>
    </x-page-head>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger rounded-3 py-2"><?= esc($error) ?></div><?php endif; ?>

    <div class="tdc-summary">
        <div class="tdc-stat"><small>Checks</small><strong><?= number_format((int) $total) ?></strong></div>
        <div class="tdc-stat"><small>Submitted</small><strong><?= number_format(count(array_filter($records, static fn ($row): bool => $row->status === 'SUBMITTED'))) ?></strong></div>
        <div class="tdc-stat"><small>Drafts</small><strong><?= number_format(count(array_filter($records, static fn ($row): bool => $row->status === 'DRAFT'))) ?></strong></div>
        <div class="tdc-stat"><small>Safety fails</small><strong><?= number_format(count(array_filter($records, static fn ($row): bool => $row->overall_status === 'SAFETY_FAIL'))) ?></strong></div>
    </div>

    <section class="tdc-surface">
        <form class="tdc-toolbar" method="get" action="<?= url_to('tire-daily-check-list') ?>" id="tdc-filter-form">
            <label>Search<input class="form-control" type="search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="Check no, plate or driver"></label>
            <label>Vehicle
                <select class="form-select" name="vehicle_id">
                    <option value="">All vehicles</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' / ' . ucfirst((string) $vehicle->vehicle_type)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Driver
                <select class="form-select" name="driver_employee_id">
                    <option value="">All drivers</option>
                    <?php foreach ($drivers as $driver): $driverLabel = trim((string) (($driver->first_name ?? '') . ' ' . ($driver->last_name ?? ''))) ?: ($driver->employee_number ?? ('Employee #' . $driver->id)); ?>
                        <option value="<?= (int) $driver->id ?>" <?= (string) ($filters['driver_employee_id'] ?? '') === (string) $driver->id ? 'selected' : '' ?>><?= esc($driverLabel) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Overall
                <select class="form-select" name="overall_status">
                    <option value="">All</option>
                    <?php foreach ($overallStatuses as $overall): ?>
                        <option value="<?= esc($overall) ?>" <?= ($filters['overall_status'] ?? '') === $overall ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $overall)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status
                <select class="form-select" name="status">
                    <option value="">All</option>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= esc($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(ucfirst(strtolower($status))) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>From<input class="form-control tdc-date" type="text" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>" autocomplete="off"></label>
            <label>To<input class="form-control tdc-date" type="text" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>" autocomplete="off"></label>
            <div class="d-flex gap-2">
                <button class="btn btn-primary rounded-pill px-3" type="submit">Filter</button>
                <a class="btn btn-light rounded-pill" href="<?= url_to('tire-daily-check-list') ?>">Clear</a>
            </div>
        </form>

        <?php if ($records === []): ?>
            <div class="tdc-empty"><i class="fas fa-clipboard-check fa-2x mb-2 d-block"></i><strong>No daily checks found</strong><div>Create a check for a fleet vehicle to begin.</div></div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle tdc-table" id="tdc-list-table">
                    <thead>
                        <tr>
                            <th>Check No</th>
                            <th>Date</th>
                            <th>Vehicle Plate</th>
                            <th>Driver</th>
                            <th>Odometer</th>
                            <th>Overall Status</th>
                            <th class="text-center">Positions Checked</th>
                            <th class="text-center">Flagged</th>
                            <th class="text-center">Safety Fails</th>
                            <th>Requests</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($records as $record): ?>
                        <?php
                        $overallClass = match ($record->overall_status) {
                            'SAFETY_FAIL' => 'fail',
                            'WARNING'     => 'warning',
                            default       => 'ok',
                        };
                        ?>
                        <tr>
                            <td>
                                <a class="tdc-num" href="<?= url_to('tire-daily-check-show', $record->hash_id) ?>"><?= esc($record->check_number ?: 'TDC-' . $record->id) ?></a>
                                <span class="tdc-sub"><?= esc(trim(($record->vehicle_brand ?? '') . ' ' . ($record->vehicle_model ?? ''))) ?></span>
                            </td>
                            <td><?= esc($record->check_date) ?></td>
                            <td><strong><?= esc($record->plate_number ?? '-') ?></strong><span class="tdc-sub"><?= esc(ucfirst((string) ($record->vehicle_type ?? ''))) ?></span></td>
                            <td><?= esc($record->driver_name ?? '-') ?></td>
                            <td><?= $record->odometer === null ? '-' : esc(number_format((float) $record->odometer, 2) . ' km') ?></td>
                            <td><span class="tdc-badge <?= $overallClass ?>"><?= esc(str_replace('_', ' ', (string) $record->overall_status)) ?></span></td>
                            <td class="text-center"><?= (int) $record->positions_checked ?></td>
                            <td class="text-center"><?= (int) $record->flagged_count ?></td>
                            <td class="text-center"><?= (int) $record->safety_fail_count ?></td>
                            <td><?= (int) $record->request_created === 1 ? '<span class="tdc-badge submitted">Created</span>' : '<span class="tdc-badge neutral">None</span>' ?></td>
                            <td><span class="tdc-badge <?= $record->status === 'SUBMITTED' ? 'submitted' : 'draft' ?>"><?= esc(ucfirst(strtolower((string) $record->status))) ?></span></td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-pill" data-bs-toggle="dropdown" aria-label="Actions"><i class="fas fa-ellipsis"></i></button>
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
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.flatpickr) {
        document.querySelectorAll('.tdc-date').forEach(function (input) {
            flatpickr(input, {dateFormat: 'Y-m-d', allowInput: true, disableMobile: true});
        });
    }
    if (window.jQuery && jQuery.fn.DataTable && document.getElementById('tdc-list-table')) {
        jQuery('#tdc-list-table').DataTable({
            pageLength: 10,
            order: [[1, 'desc']],
            autoWidth: false,
            columnDefs: [{targets: -1, orderable: false, searchable: false}]
        });
    }
});
</script>
<?php $this->endSection() ?>
