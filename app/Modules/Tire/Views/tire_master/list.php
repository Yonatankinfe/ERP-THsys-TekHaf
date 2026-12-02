<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$summary = $summary ?? ['total' => 0, 'in_stock' => 0, 'installed' => 0, 'under_repair' => 0];
$conditionLabel = static fn (string $condition): string => isset(\App\Modules\Tire\Constants\TireMasterValues::CONDITION_LABEL_KEYS[$condition])
    ? lang('Tire.' . \App\Modules\Tire\Constants\TireMasterValues::CONDITION_LABEL_KEYS[$condition])
    : ucwords(strtolower(str_replace('_', ' ', $condition)));
$statusLabel = static fn (string $status): string => isset(\App\Modules\Tire\Constants\TireMasterValues::LIFECYCLE_STATUS_LABEL_KEYS[$status])
    ? lang('Tire.' . \App\Modules\Tire\Constants\TireMasterValues::LIFECYCLE_STATUS_LABEL_KEYS[$status])
    : ucwords(strtolower(str_replace('_', ' ', $status)));
$sourceLabel = static fn (string $source): string => isset(\App\Modules\Tire\Constants\TireMasterValues::SOURCE_LABEL_KEYS[$source])
    ? lang('Tire.' . \App\Modules\Tire\Constants\TireMasterValues::SOURCE_LABEL_KEYS[$source])
    : ucwords(strtolower(str_replace('_', ' ', $source)));
$filterKeys = ['lifecycle_status', 'condition_status', 'source_type', 'brand_id', 'tire_type_id', 'warehouse_id', 'supplier_id', 'current_vehicle_id', 'assignment_state', 'long_storage_only', 'show_archived'];
$activeFilterCount = count(array_filter($filterKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== ''));
$filterPanelOpen = $activeFilterCount > 0;
?>

<div class="tm-master tm-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc(lang('Tire.tireMasterHeading')) ?></li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0"><?= esc(lang('Tire.tireMasterHeading')) ?></h1>
            <p class="erp-page-head__sub"><?= esc(lang('Tire.tireMasterIntro')) ?></p>
        </div>
        <?php if ($canCreate || ! empty($canViewDashboard)): ?><div class="erp-page-head__actions tm-page-actions"><?php if ($canCreate): ?><a class="btn btn-primary px-4" href="<?= url_to('tire-master-new') ?>"><i class="fas fa-plus" aria-hidden="true"></i> <?= esc(lang('Tire.registerTire')) ?></a><?php endif; ?><?php if (! empty($canViewDashboard)): ?><a class="btn btn-outline-primary px-4" href="<?= url_to('tire-dashboard') ?>"><i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard</a><?php endif; ?></div><?php endif; ?>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="<?= esc(lang('Tire.tireInventorySummary')) ?>">
        <?php foreach ([
            [lang('Tire.activeTireRecords'), $summary['total']],
            [lang('Tire.inStockUsable'), $summary['in_stock']],
            [lang('Tire.installed'), $summary['installed']],
            [lang('Tire.underRepair'), $summary['under_repair']],
        ] as [$label, $value]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) $value) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="tire-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="tire-list-title"><?= esc(lang('Tire.tireRecords')) ?></span>
                <span class="tm-list-count"><span id="tire-record-count"><?= number_format($total) ?></span> <?= esc(lang('Tire.matchingRecords')) ?></span>
            </div>
            <form method="get" action="<?= url_to('tire-master-list') ?>" class="tm-toolbar" id="tire-master-filters">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="tire-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tire-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= esc(lang('Tire.searchTires')) ?>" aria-label="<?= esc(lang('Tire.searchTires')) ?>"></label>
                    <button class="tm-filter-toggle" id="tire-filter-toggle" type="button" aria-expanded="<?= $filterPanelOpen ? 'true' : 'false' ?>" aria-controls="tire-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= esc(lang('Tire.filter')) ?></span><span class="tm-filter-count" id="tire-active-filter-count" aria-live="polite" <?= $activeFilterCount > 0 ? '' : 'hidden' ?>><?= $activeFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="tire-filter-panel" <?= $filterPanelOpen ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong><?= esc(lang('Tire.filterOptions')) ?></strong><span><?= esc(lang('Tire.filterOptionsHint')) ?></span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact">
                        <label class="tm-filter-label"><?= esc(lang('Tire.lifecycleStatus')) ?><select class="form-select" name="lifecycle_status"><option value=""><?= esc(lang('Tire.allStatuses')) ?></option><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= ($filters['lifecycle_status'] ?? '') === $status ? 'selected' : '' ?>><?= esc($statusLabel($status)) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.tireCondition')) ?><select class="form-select" name="condition_status"><option value=""><?= esc(lang('Tire.allConditions')) ?></option><?php foreach ($conditions as $condition): ?><option value="<?= esc($condition) ?>" <?= ($filters['condition_status'] ?? '') === $condition ? 'selected' : '' ?>><?= esc($conditionLabel($condition)) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.sourceType')) ?><select class="form-select" name="source_type"><option value=""><?= esc(lang('Tire.allSources')) ?></option><?php foreach ($sourceTypes as $source): ?><option value="<?= esc($source) ?>" <?= ($filters['source_type'] ?? '') === $source ? 'selected' : '' ?>><?= esc($sourceLabel($source)) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.brand')) ?><select class="form-select" name="brand_id"><option value=""><?= esc(lang('Tire.allBrands')) ?></option><?php foreach ($brands as $brand): ?><option value="<?= (int) $brand->id ?>" <?= (string) ($filters['brand_id'] ?? '') === (string) $brand->id ? 'selected' : '' ?>><?= esc($brand->brand_name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.specification')) ?><select class="form-select" name="tire_type_id"><option value=""><?= esc(lang('Tire.allSpecifications')) ?></option><?php foreach ($tireTypes as $type): ?><option value="<?= (int) $type->id ?>" <?= (string) ($filters['tire_type_id'] ?? '') === (string) $type->id ? 'selected' : '' ?>><?= esc($type->brand_name . ' · ' . $type->tire_size . ' · ' . $type->ply_rating . ' PR') ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storeLocation')) ?><select class="form-select" name="warehouse_id"><option value=""><?= esc(lang('Tire.allLocations')) ?></option><?php foreach ($locations as $location): ?><option value="<?= (int) $location->id ?>" <?= (string) ($filters['warehouse_id'] ?? '') === (string) $location->id ? 'selected' : '' ?>><?= esc(trim(($location->warehouse_name ?? '') . ' · ' . $location->name, ' ·')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.supplier')) ?><select class="form-select" name="supplier_id"><option value=""><?= esc(lang('Tire.allSuppliers')) ?></option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier->id ?>" <?= (string) ($filters['supplier_id'] ?? '') === (string) $supplier->id ? 'selected' : '' ?>><?= esc($supplier->name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.vehicle')) ?><select class="form-select" name="current_vehicle_id"><option value=""><?= esc(lang('Tire.allVehicles')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['current_vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type ?? '')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.assignmentState')) ?><select class="form-select" name="assignment_state"><option value=""><?= esc(lang('Tire.anyAssignment')) ?></option><option value="assigned" <?= ($filters['assignment_state'] ?? '') === 'assigned' ? 'selected' : '' ?>><?= esc(lang('Tire.assignedToVehicle')) ?></option><option value="unassigned" <?= ($filters['assignment_state'] ?? '') === 'unassigned' ? 'selected' : '' ?>><?= esc(lang('Tire.notAssigned')) ?></option></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storageAge')) ?><select class="form-select" name="long_storage_only"><option value=""><?= esc(lang('Tire.anyDuration')) ?></option><option value="1" <?= ($filters['long_storage_only'] ?? '') === '1' ? 'selected' : '' ?>><?= esc(lang('Tire.longStoredOnly')) ?></option></select></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <label class="form-check-label me-auto"><input class="form-check-input me-1" type="checkbox" value="1" name="show_archived" <?= ($filters['show_archived'] ?? '') === '1' ? 'checked' : '' ?>> <?= esc(lang('Tire.includeInactiveDeleted')) ?></label>
                        <a class="btn btn-light" href="<?= url_to('tire-master-list') ?>" data-tire-master-clear><?= esc(lang('Tire.clearSearch')) ?></a>
                    </div>
                </div>
            </form>

            <div class="tm-table-wrap" id="tire-master-results">
                <div class="tm-table-skeleton" id="tire-master-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 6; $skeletonRow++): ?><div class="tm-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 8; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
                <div id="tire-master-results-content" aria-live="polite"><?= view(\App\Modules\Tire\Constants\TireViews::TIRE_MASTER_RESULTS, ['records' => $records, 'total' => $total, 'canEdit' => $canEdit]) ?></div>
            </div>
        </section>

    </div>
</div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script type="application/json" id="tire-master-list-config"><?= json_encode([
    'dataUrl' => url_to('tire-master-data'),
    'labels' => [
        'barcode' => lang('Tire.barcode'),
        'noBarcode' => lang('Tire.noBarcode'),
        'inactive' => lang('Tire.inactive'),
        'sparePosition' => lang('Tire.sparePosition'),
        'noLocation' => lang('Tire.noLocation'),
        'longStored' => lang('Tire.longStored'),
        'quickView' => lang('Tire.quickView'),
        'show' => lang('Tire.show'),
        'edit' => lang('Tire.edit'),
        'actions' => lang('Tire.tireActions'),
    ],
    'language' => [
        'lengthMenu' => lang('Tire.dataTableLengthMenu'),
        'info' => lang('Tire.dataTableInfo'),
        'infoEmpty' => lang('Tire.dataTableInfoEmpty'),
        'infoFiltered' => lang('Tire.dataTableInfoFiltered'),
        'zeroRecords' => lang('Tire.dataTableZeroRecords'),
        'emptyTable' => lang('Tire.dataTableEmptyTable'),
        'processing' => lang('Tire.dataTableProcessing'),
        'paginate' => ['previous' => lang('Tire.dataTablePrevious'), 'next' => lang('Tire.dataTableNext')],
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?></script>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master-list.js') ?></script>
<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); });
});
function closeTireAssignmentModal() { document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(() => { const target = document.getElementById('modals-container'); if (target) target.innerHTML = ''; }, 150); }
</script>
<div id="modals-container"></div>
<?php $this->endSection() ?>
