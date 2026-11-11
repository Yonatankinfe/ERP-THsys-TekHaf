<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php $filters = $filters ?? []; ?>
<?php $assignmentStatuses = \App\Modules\Tire\Constants\TireAssignmentValues::STATUSES; ?>
<div class="ta-page">
    <x-page-head><div class="ta-page-head"><div><a class="ta-back" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left-long"></i> <?= esc(lang('Tire.tireMasterHeading')) ?></a><h2 class="bsc-headline mb-0"><?= esc(lang('Tire.assignmentsHeading')) ?></h2><p><?= esc(lang('Tire.assignmentsIntro')) ?></p></div>
        <?php if ($canAssign): ?><button class="btn btn-primary rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-new') ?>" hx-target="#modals-container" hx-swap="innerHTML"><i class="fas fa-plus me-1"></i><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?></div></x-page-head>
    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger rounded-3 py-2"><?= esc($error) ?></div><?php endif; ?>
    <div class="ta-summary row g-3 mb-3">
        <?php $activeCount = count(array_filter($records, static fn (object $row): bool => $row->status === 'ACTIVE')); $closedCount = count($records) - $activeCount; ?>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.assignmentRecords')) ?></small><strong><?= number_format($total) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.activeAssignments')) ?></small><strong><?= number_format($activeCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><div class="ta-stat"><small><?= esc(lang('Tire.closedAssignments')) ?></small><strong><?= number_format($closedCount) ?></strong></div></div>
        <div class="col-6 col-lg-3"><a class="ta-stat ta-stat-link" href="<?= url_to('tire-vehicle-card') ?>"><small><?= esc(lang('Tire.vehicleTireCard')) ?></small><strong><i class="fas fa-arrow-up-right-from-square"></i></strong></a></div>
    </div>
    <section class="ta-surface">
        <form class="ta-filters" method="get" action="<?= url_to('tire-assignment-list') ?>">
            <label class="ta-search"><i class="fas fa-search"></i><input class="form-control" type="search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= esc(lang('Tire.searchAssignments')) ?>"></label>
            <select class="form-select" name="vehicle_id"><option value=""><?= esc(lang('Tire.allVehicles')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type)) ?></option><?php endforeach; ?></select>
            <select class="form-select" name="position_id"><option value=""><?= esc(lang('Tire.allPositions')) ?></option><?php foreach ($positions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) ($filters['position_id'] ?? '') === (string) $position->id ? 'selected' : '' ?>><?= esc(ucfirst($position->asset_type) . ' · ' . $position->position_code) ?></option><?php endforeach; ?></select>
            <select class="form-select" name="status"><option value=""><?= esc(lang('Tire.allStatuses')) ?></option><?php foreach ($assignmentStatuses as $status): ?><option value="<?= $status ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc(lang($status === 'ACTIVE' ? 'Tire.active' : 'Tire.closed')) ?></option><?php endforeach; ?></select>
            <select class="form-select" name="asset_type"><option value=""><?= esc(lang('Tire.allAssetTypes')) ?></option><?php foreach (['truck', 'trailer', 'spare'] as $asset): ?><option value="<?= $asset ?>" <?= ($filters['asset_type'] ?? '') === $asset ? 'selected' : '' ?>><?= esc(ucfirst($asset)) ?></option><?php endforeach; ?></select>
            <label class="ta-date-filter"><span><?= esc(lang('Tire.installedFrom')) ?></span><input class="form-control" type="date" name="installed_from" value="<?= esc($filters['installed_from'] ?? '') ?>"></label>
            <label class="ta-date-filter"><span><?= esc(lang('Tire.installedTo')) ?></span><input class="form-control" type="date" name="installed_to" value="<?= esc($filters['installed_to'] ?? '') ?>"></label>
            <button class="btn btn-outline-primary rounded-pill" type="submit"><?= esc(lang('Tire.filter')) ?></button><a class="btn btn-light rounded-pill" href="<?= url_to('tire-assignment-list') ?>"><?= esc(lang('Tire.clearSearch')) ?></a>
        </form>
        <div class="table-responsive ta-table-wrap"><table id="tire-assignment-table" class="table align-middle ta-table"><thead><tr>
            <th><?= esc(lang('Tire.assignmentNumber')) ?></th><th><?= esc(lang('Tire.tire')) ?></th><th><?= esc(lang('Tire.vehicle')) ?> / <?= esc(lang('Tire.position')) ?></th><th><?= esc(lang('Tire.installedDate')) ?></th><th><?= esc(lang('Tire.removedDate')) ?></th><th><?= esc(lang('Tire.segmentKm')) ?></th><th><?= esc(lang('Tire.assignedBy')) ?> / <?= esc(lang('Tire.removedBy')) ?></th><th><?= esc(lang('Tire.status')) ?></th><th class="text-end"><?= esc(lang('Tire.actions')) ?></th>
        </tr></thead><tbody>
        <?php foreach ($records as $record): ?><tr>
            <td><a class="ta-number" href="<?= url_to('tire-assignment-show', $record->hash_id) ?>"><?= esc($record->assignment_number ?: 'TA-' . $record->id) ?></a><small><?= esc(ucfirst($record->asset_type)) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->serial_no) ?></strong><small><?= esc(trim(($record->brand_name ?? '') . ' · ' . ($record->tire_size ?? '') . ' · ' . ($record->ply_rating ?? '') . ' PR', ' ·')) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->plate_number ?? lang('Tire.sparePosition')) ?></strong><small><?= esc(trim(($record->vehicle_brand ?? '') . ' ' . ($record->vehicle_model ?? ''))) ?></small><span class="ta-position mt-2"><?= esc($record->position_code) ?></span><small><?= esc(ucfirst($record->axle_type ?? '')) ?> · <?= esc(ucfirst($record->side ?? '')) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->installed_date) ?></strong><small><?= $record->installed_odometer === null ? '—' : esc(number_format((float) $record->installed_odometer, 2) . ' km') ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->removed_date ?? '—') ?></strong><small><?= $record->removed_odometer === null ? '—' : esc(number_format((float) $record->removed_odometer, 2) . ' km') ?></small></td>
            <td><strong class="ta-cell-primary"><?= $record->active_segment_km === null ? ($record->segment_km === null ? '—' : esc(number_format((float) $record->segment_km, 2) . ' km')) : esc(number_format((float) $record->active_segment_km, 2) . ' km') ?></strong></td>
            <td><strong class="ta-cell-primary"><?= esc($record->assigned_by_name ?? '—') ?></strong><small><?= esc(lang('Tire.removedBy')) ?>: <?= esc($record->removed_by_name ?? '—') ?></small></td>
            <td><span class="badge rounded-pill <?= $record->status === 'ACTIVE' ? 'text-bg-success-subtle text-success-emphasis' : 'text-bg-secondary-subtle text-secondary-emphasis' ?>"><?= esc($record->status === 'ACTIVE' ? lang('Tire.active') : lang('Tire.closed')) ?></span></td>
            <td class="text-end"><div class="dropdown"><button class="btn btn-light btn-sm rounded-pill" data-bs-toggle="dropdown" aria-label="<?= esc(lang('Tire.actions')) ?>"><i class="fas fa-ellipsis"></i></button><ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li><a class="dropdown-item" href="<?= url_to('tire-assignment-show', $record->hash_id) ?>"><?= esc(lang('Tire.view')) ?></a></li>
                <?php if ($canViewTires): ?><li><a class="dropdown-item" href="<?= url_to('tire-master-show', $record->tire_hash_id) ?>"><?= esc(lang('Tire.viewTire')) ?></a></li><?php endif; ?>
                <?php if ($canViewVehicleCard && $record->vehicle_id !== null && ! empty($record->vehicle_hash_id)): ?><li><a class="dropdown-item" href="<?= url_to('tire-vehicle-card-show', $record->vehicle_hash_id) ?>"><?= esc(lang('Tire.vehicleTireCard')) ?></a></li><?php endif; ?>
                <?php if ($canRemove && $record->status === 'ACTIVE'): ?><li><button class="dropdown-item" type="button" hx-get="<?= url_to('tire-assignment-remove-modal', $record->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button></li><?php endif; ?>
            </ul></div></td>
        </tr><?php endforeach; ?>
        </tbody></table></div>
        <?php if ($records === []): ?><div class="ta-empty"><i class="fas fa-circle-nodes"></i><strong><?= esc(lang('Tire.noAssignments')) ?></strong><span><?= esc(lang('Tire.noAssignmentsHint')) ?></span></div><?php endif; ?>
    </section>
</div>
<div id="modals-container"></div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
<script>
(() => {
 const table = $('#tire-assignment-table');
 if (table.length && typeof $.fn.DataTable !== 'undefined' && !$.fn.DataTable.isDataTable(table[0])) table.DataTable({pageLength: 10, order: [[0, 'desc']], autoWidth: false, columnDefs: [{targets: -1, orderable: false, searchable: false}]});
 document.body.addEventListener('htmx:afterSwap', (event) => { if (event.detail?.target?.id === 'modals-container') { const modal = document.querySelector('#modals-container #modal'); if (modal) { requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); }); } } });
 document.body.addEventListener('htmx:beforeSwap', (event) => { if (event.detail.xhr.status === 422 && event.detail.target?.id === 'modal-response') event.detail.shouldSwap = true; });
 document.body.addEventListener('htmx:afterRequest', (event) => { const token = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN'); if (token) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input) => input.value = token); });
})();
function closeTireAssignmentModal(){ document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150); }
</script><?php $this->endSection() ?>
