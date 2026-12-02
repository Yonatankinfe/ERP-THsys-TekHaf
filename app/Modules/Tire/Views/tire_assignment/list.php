<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php $filters = $filters ?? []; ?>
<?php $assignmentStatuses = \App\Modules\Tire\Constants\TireAssignmentValues::STATUSES; ?>
<?php $assignmentFilterKeys = ['vehicle_id', 'position_id', 'status', 'asset_type', 'employee_id', 'installed_from', 'installed_to']; ?>
<?php $activeAssignmentFilterCount = count(array_filter($assignmentFilterKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== '')); ?>
<div class="tm-master tm-list-page ta-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc(lang('Tire.assignmentsHeading')) ?></li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0"><?= esc(lang('Tire.assignmentsHeading')) ?></h1>
            <p class="erp-page-head__sub"><?= esc(lang('Tire.assignmentsIntro')) ?></p>
        </div>
        <div class="erp-page-head__actions ta-page-actions">
            <?php if ($canViewVehicleCard): ?><a class="btn btn-outline-primary rounded-pill px-3" href="<?= url_to('tire-vehicle-card') ?>"><i class="fas fa-truck me-1" aria-hidden="true"></i><?= esc(lang('Tire.vehicleTireCard')) ?></a><?php endif; ?>
            <?php if ($canAssign): ?><button class="btn btn-primary rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-new') ?>" hx-target="#modals-container" hx-swap="innerHTML"><i class="fas fa-plus me-1"></i><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?>
        </div>
    </div>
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
<div id="modals-container" data-csrf-token-name="<?= esc(csrf_token()) ?>" data-success-message="<?= esc((string) (session()->getFlashdata('message') ?? '')) ?>"></div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-list-modals.js') ?></script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-list-feedback.js') ?></script>
<script type="application/json" id="tire-assignment-list-config"><?= json_encode([
    'dataUrl' => url_to('tire-assignment-data'),
    'labels' => [
        'quickView' => lang('Tire.quickView'),
        'actions' => lang('Tire.actions'),
        'sparePosition' => lang('Tire.sparePosition'),
        'notRecorded' => lang('Tire.notRecorded'),
        'removedBy' => lang('Tire.removedBy'),
        'active' => lang('Tire.active'),
        'closed' => lang('Tire.closed'),
        'viewVehicleCard' => lang('Tire.viewVehicleCard'),
        'removeTire' => lang('Tire.removeTire'),
    ],
    'language' => [
        'lengthMenu' => lang('Tire.dataTableLengthMenu'),
        'info' => lang('Tire.assignmentDataTableInfo'),
        'infoEmpty' => lang('Tire.assignmentDataTableInfoEmpty'),
        'infoFiltered' => lang('Tire.assignmentDataTableInfoFiltered'),
        'zeroRecords' => lang('Tire.assignmentDataTableZeroRecords'),
        'emptyTable' => lang('Tire.assignmentDataTableEmptyTable'),
        'processing' => lang('Tire.dataTableProcessing'),
        'paginate' => ['previous' => lang('Tire.dataTablePrevious'), 'next' => lang('Tire.dataTableNext')],
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?></script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-list.js') ?></script><?php $this->endSection() ?>
