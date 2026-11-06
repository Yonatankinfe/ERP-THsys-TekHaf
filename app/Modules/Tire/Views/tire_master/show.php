<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
/*
 * Translator with a graceful fallback.
 * CI4's lang() returns the key itself when a line is missing, so the
 * lang('Tire.x') ?? 'default' pattern never actually falls back. This
 * helper returns the inline English default instead, so the page can
 * never render a raw language key. Localise by merging the keys into
 * app/Language/{locale}/Tire.php.
 */
$t = static function (string $key, string $default): string {
    $line = lang('Tire.' . $key);
    return $line !== 'Tire.' . $key ? $line : $default;
};

$formatValue = static fn (mixed $value, string $suffix = ''): string => $value === null || $value === '' ? '—' : esc((string) $value . $suffix);
$statusLabel = static fn (?string $status): string => $status === null || $status === '' ? '—' : ucwords(str_replace('_', ' ', $status));
$conditionLabel = static fn (string $condition): string => $condition === 'USED_USABLE' ? lang('Tire.conditionUsed') : ucwords(str_replace('_', ' ', $condition));
$statusToneOf = static fn (string $status): string => match ($status) {
    'IN_STOCK', 'USABLE_STORE' => 'green',
    'ISSUED', 'INSTALLED' => 'blue',
    'UNDER_REPAIR', 'DRAFT' => 'amber',
    'SCRAP', 'LOST' => 'red',
    default => 'gray',
};
$conditionToneOf = static fn (string $condition): string => match ($condition) {
    'NEW' => 'green', 'USED_USABLE' => 'blue', 'REPAIRABLE' => 'amber', 'SCRAP' => 'red', default => 'gray',
};
$actionToneOf = static fn (string $action): string => match (strtolower($action)) {
    'create' => 'green', 'update' => 'blue', 'delete' => 'red', default => 'gray',
};

$statusTone = $statusToneOf($tire->lifecycle_status);
$specificationLine = trim(($tire->brand_name ?? '') . ' · ' . ($tire->tire_size ?? '') . ' · ' . ($tire->ply_rating ?? '') . ' PR' . (($tire->pattern ?? '') !== '' ? ' · ' . $tire->pattern : ''), ' ·');

/* Storage-duration meter: how close this tire is to the long-storage threshold. */
$storagePct = null;
if ($tire->storage_days !== null && $longStorageDays > 0) {
    $storagePct = (int) min(100, ceil(((int) $tire->storage_days / $longStorageDays) * 100));
}
$storageTone = $storagePct !== null && $storagePct >= 80 ? 'amber' : 'blue';

/* Occupancy meter for the current store location, when capacity is known. */
$occupancyPct = null;
$locationCapacity = $tire->location_capacity ?? null;
$locationOccupancy = $tire->location_current_occupancy ?? null;
if ($locationOccupancy !== null && $locationCapacity !== null && (float) $locationCapacity > 0) {
    $occupancyPct = (int) min(100, round(((float) $locationOccupancy / (float) $locationCapacity) * 100));
}

/* Tread-usage meter: remaining tread relative to the initial reading. */
$treadPct = null;
if ($tire->initial_tread_depth !== null && $tire->latest_tread_depth !== null && (float) $tire->initial_tread_depth > 0) {
    $treadPct = (int) min(100, max(0, round(((float) $tire->latest_tread_depth / (float) $tire->initial_tread_depth) * 100)));
}

$supplierStatus = isset($tire->supplier_is_active)
    ? ((bool) $tire->supplier_is_active ? lang('Tire.active') : lang('Tire.inactive'))
    : ($tire->supplier_status ?? null);
$supplierAddress = trim(implode(', ', array_filter([
    trim((string) ($tire->supplier_address ?? '')),
    trim((string) ($tire->supplier_city ?? '')),
])));
$isInstalled = $tire->lifecycle_status === 'INSTALLED';

$tabId = static fn (string $name): string => 'tire-' . $name;

$labels = [
    'tabGeneral'    => $t('tabGeneral', 'General information'),
    'tabSpecification' => $t('tabSpecification', 'Specification'),
    'tabSupplier'   => $t('tabSupplier', 'Supplier and receipt'),
    'tabMeasure'    => $t('tabMeasure', 'Measurements'),
    'tabHistory'    => $t('tabHistory', 'Status history'),
    'tabAudit'      => $t('tabAudit', 'Audit log'),
    'tabActivity'   => $t('tabActivity', 'Activity'),
    'identityTitle' => $t('identityTitle', 'Identity and status'),
    'locationTitle' => $t('locationTitle', 'Where it is kept'),
    'storageTitle'  => $t('storageTitle', 'Storage and record'),
    'itemTitle'     => $t('itemTitle', 'Inventory item'),
    'specTitle'     => $t('specTitle', 'Tire specification'),
    'limitsTitle'   => $t('limitsTitle', 'Limits and expectations'),
    'receiptTitle'  => $t('receiptTitle', 'Receipt'),
    'serialLabel'   => $t('serialLabel', 'Serial number'),
    'barcodeLabel'  => $t('barcodeLabel', 'Barcode'),
    'statusLabel'   => $t('statusLabel', 'Lifecycle status'),
    'conditionLabelLabel' => $t('conditionLabel', 'Condition'),
    'storeLocationLabel'  => $t('storeLocationLabel', 'Store location'),
    'noLocation'    => $t('noLocationLabel', 'No location'),
    'zoneLabel'     => $t('zoneLabel', 'Zone'),
    'typeLabel'     => $t('typeLabel', 'Location type'),
    'capacityLabel' => $t('capacityLabel', 'Capacity'),
    'occupancyLabel' => $t('occupancyLabel', 'Occupancy'),
    'activeLabel'   => lang('Tire.active'),
    'inactiveLabel' => lang('Tire.inactive'),
    'storageDurationLabel' => $t('storageDurationLabel', 'Storage duration'),
    'longStorageLimitLabel' => $t('longStorageLimitLabel', 'Long storage limit'),
    'recordActiveLabel' => $t('recordActiveLabel', 'Record status'),
    'createdLabel'  => $t('createdLabel', 'Created'),
    'updatedLabel'  => $t('updatedLabel', 'Last updated'),
    'installTitle'  => $t('installTitle', 'Currently installed'),
    'vehicleLabel'  => lang('Tire.currentVehicleTrailer'),
    'positionLabel' => lang('Tire.currentPosition'),
    'installedDateLabel' => lang('Tire.installedDate'),
    'odometerLabel' => lang('Tire.installedOdometer'),
    'itemCodeLabel' => $t('itemCodeLabel', 'Item code'),
    'itemNameLabel' => $t('itemNameLabel', 'Item name'),
    'itemCategoryLabel' => $t('itemCategoryLabel', 'Item category'),
    'specDescLabel' => $t('specDescLabel', 'Tire specification'),
    'brandLabel'    => $t('brandLabel', 'Brand'),
    'brandCategoryLabel' => $t('brandCategoryLabel', 'Brand category'),
    'sizeLabel'     => $t('sizeLabel', 'Tire size'),
    'plyLabel'      => $t('plyLabel', 'Ply rating'),
    'patternLabel'  => $t('patternLabel', 'Pattern'),
    'tubeLabel'     => $t('tubeLabel', 'Tube type'),
    'pressureLabel' => $t('pressureLabel', 'Standard pressure'),
    'expectedLabel' => $t('expectedLabel', 'Expected distance'),
    'minTruckLabel' => $t('minTruckLabel', 'Minimum truck tread'),
    'minTrailerLabel' => $t('minTrailerLabel', 'Minimum trailer tread'),
    'supplierTitle' => $t('supplierTitle', 'Supplier'),
    'sourceLabel'   => $t('sourceLabel', 'Source type'),
    'referenceLabel' => $t('referenceLabel', 'Source reference'),
    'grItemLabel'   => $t('grItemLabel', 'Goods receiving item ID'),
    'manufactureLabel' => $t('manufactureLabel', 'Manufacture date'),
    'purchaseDateLabel' => $t('purchaseDateLabel', 'Purchase date'),
    'receivedLabel' => $t('receivedDateLabel', 'Received date'),
    'costLabel'     => $t('purchaseCostLabel', 'Purchase cost'),
    'initialTreadLabel' => $t('initialTreadLabel', 'Initial tread depth'),
    'latestTreadLabel'  => $t('latestTreadLabel', 'Latest tread depth'),
    'latestPressureLabel' => $t('latestPressureLabel', 'Latest pressure'),
    'totalLifeLabel' => $t('totalLifeLabel', 'Total life recorded'),
    'treadUsedLabel' => $t('treadRemainingLabel', 'Tread remaining vs initial'),
    'remarksLabel'  => $t('remarksLabel', 'Remarks'),
    'historyTitle'  => $t('timelineTitle', 'Recent status changes'),
    'viewAll'       => $t('viewAllHistory', 'View all'),
    'noHistoryShort' => $t('noStatusChangesShort', 'No status changes recorded yet.'),
    'colDate'       => $t('historyDateLabel', 'Date'),
    'colAction'     => $t('auditActionLabel', 'Action'),
    'colUser'       => $t('auditUserLabel', 'User'),
    'colChanges'    => $t('auditChangesLabel', 'Changes'),
    'viewRecord'    => $t('viewAuditRecord', 'View record'),
    'beforeLabel'   => $t('auditBeforeLabel', 'Before'),
    'afterLabel'    => $t('auditAfterLabel', 'After'),
    'noHistory'     => $t('noStatusChanges', 'No status changes recorded.'),
    'noAudit'       => $t('noAuditRecords', 'No audit records are available for this tire.'),
    'systemLabel'   => $t('systemLabel', 'System'),
    'copy'          => $t('copyLabel', 'Copy'),
    'copied'        => $t('copiedLabel', 'Copied!'),
    'backToList'    => $t('backToList', 'Back to Tire Master'),
    'editTire'      => $t('editTireLabel', 'Edit tire'),
    'deactivate'    => lang('Tire.deactivate'),
    'remove'        => lang('Tire.remove'),
    'confirmDeactivate' => lang('Tire.deactivateThisTireConfirmation'),
    'confirmRemove' => lang('Tire.removeTireConfirmation'),
];

$systemUser = static fn (mixed $name, mixed $id): string => ($name !== null && $name !== '') ? (string) $name : (($id !== null && (int) $id !== 0) ? 'User #' . (int) $id : $labels['systemLabel']);

/* Audit "View record" helpers: decode the stored JSON snapshots into
   labeled field rows, falling back to the raw string when the payload
   is not a field map. */
$auditValuesOf = static function (mixed $raw): array {
    $text = trim((string) ($raw ?? ''));
    if ($text === '' || $text === '—') {
        return [];
    }
    $decoded = json_decode($text, true);
    return is_array($decoded) && ! array_is_list($decoded) ? $decoded : [];
};
$auditFieldLabelOf = static fn (string $field): string => match ($field) {
    'serial_no' => lang('Tire.serialNumber'),
    'barcode' => lang('Tire.barcode'),
    'lifecycle_status' => lang('Tire.status'),
    'condition_status' => lang('Tire.condition'),
    'warehouse_location_id' => lang('Tire.storeLocation'),
    'current_vehicle_id' => lang('Tire.currentVehicleTrailer'),
    'current_position_id' => lang('Tire.currentPosition'),
    'tire_type_id' => lang('Tire.tireType'),
    'tire_brand_id' => lang('Tire.brand'),
    'item_id' => lang('Tire.inventoryItem'),
    'supplier_id' => lang('Tire.supplier'),
    'remarks' => lang('Tire.remark'),
    'purchase_cost' => lang('Tire.purchaseCost'),
    'manufacture_date' => lang('Tire.manufactureDate'),
    'purchase_date' => lang('Tire.purchaseDate'),
    'received_date' => lang('Tire.receivedDate'),
    'initial_tread_depth' => lang('Tire.initialTreadDepth'),
    'latest_tread_depth' => lang('Tire.latestTreadDepth'),
    'latest_pressure_bar' => lang('Tire.latestPressure'),
    default => $field === '' ? '—' : ucwords(str_replace('_', ' ', $field)),
};
$auditValueOf = static function (mixed $value): string {
    if ($value === null || $value === '') {
        return '—';
    }
    if (is_array($value)) {
        $value = implode(', ', array_map(static fn ($item): string => (string) $item, $value));
    }
    return (string) $value;
};

/* Mini activity-feed helpers for the aside card (icons and relative times). */
$activityToneForMini = static fn (string $action): string => match ($action) {
    'tire_created' => 'success',
    'comment_added', 'comment_updated', 'comment_removed' => 'purple',
    'status_changed', 'condition_changed' => 'warning',
    'store_location_changed', 'tire_assigned_to_vehicle', 'tire_removed_from_vehicle', 'tire_vehicle_changed' => 'primary',
    'tire_scrapped', 'tire_removed' => 'danger',
    default => 'secondary',
};
$activityIconForMini = static fn (string $action): string => match ($action) {
    'tire_created' => 'fa-circle-plus',
    'status_changed', 'tire_scrapped' => 'fa-arrows-rotate',
    'store_location_changed' => 'fa-location-dot',
    'condition_changed' => 'fa-circle-check',
    'tire_assigned_to_vehicle', 'tire_removed_from_vehicle', 'tire_vehicle_changed' => 'fa-truck-moving',
    'comment_added', 'comment_updated', 'comment_removed' => 'fa-comment-dots',
    'tire_deactivated', 'tire_removed' => 'fa-box-archive',
    default => 'fa-pen',
};
$relTimeForMini = static function (string $ts) use ($t): string {
    $time = strtotime($ts);
    if ($time === false) {
        return (string) $ts;
    }
    $diff = max(0, time() - $time);
    if ($diff < 90) {
        return $t('activityJustNow', 'Just now');
    }
    if ($diff < 3600) {
        return sprintf($t('activityMinutesAgo', '%d min ago'), max(1, (int) floor($diff / 60)));
    }
    if ($diff < 86400) {
        return sprintf($t('activityHoursAgo', '%d h ago'), max(1, (int) floor($diff / 3600)));
    }
    return sprintf($t('activityDaysAgo', '%d d ago'), max(1, (int) floor($diff / 86400)));
};
?>

<main class="tm-master tm-detail-page">
    <?php /* ------- Tire identity and actions ------------------------------ */ ?>
    <header class="tmd-hero tm-surface mb-3">
        <span class="tmd-hero-icon" aria-hidden="true"><i class="fas fa-record-vinyl"></i></span>
        <div class="tmd-hero-main">
            <a class="tmd-back-link" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> <?= esc($labels['backToList']) ?></a>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <h2 class="tmd-serial" id="tire-detail-title"><?= esc($tire->serial_no) ?></h2>
                <button type="button" class="tmd-copy" data-copy="<?= esc($tire->serial_no) ?>" data-bs-toggle="tooltip" data-bs-title="<?= esc($labels['copy']) ?>"><i class="fas fa-copy" aria-hidden="true"></i><span class="visually-hidden"><?= esc($labels['copy']) ?></span></button>
                <span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($statusLabel($tire->lifecycle_status)) ?></span>
                <span class="tm-status-badge <?= esc($conditionToneOf($tire->condition_status)) ?>"><?= esc($conditionLabel($tire->condition_status)) ?></span>
                <?php if ($tire->long_storage_flag): ?><span class="tm-status-badge amber"><i class="fas fa-hourglass-half" aria-hidden="true"></i> <?= esc(lang('Tire.longStored')) ?></span><?php endif; ?>
                <?php if (! $tire->is_active): ?><span class="tm-status-badge gray"><?= esc($labels['inactiveLabel']) ?></span><?php endif; ?>
            </div>
            <p class="tmd-spec-line"><?= esc($specificationLine !== '' ? $specificationLine : '—') ?></p>
            <div class="tmd-hero-meta">
                <?php if ($tire->barcode): ?>
                    <span class="tmd-chip tmd-chip--mono"><i class="fas fa-barcode" aria-hidden="true"></i> <?= esc($tire->barcode) ?>
                        <button type="button" class="tmd-copy tmd-copy--inline" data-copy="<?= esc($tire->barcode) ?>" data-bs-toggle="tooltip" data-bs-title="<?= esc($labels['copy']) ?>"><i class="fas fa-copy" aria-hidden="true"></i><span class="visually-hidden"><?= esc($labels['copy']) ?></span></button>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="tmd-hero-actions">
            <?php if ($canEdit): ?><a class="btn btn-primary tmf-hero-btn" href="<?= url_to('tire-master-edit', $tire->hash_id) ?>"><i class="fas fa-pen" aria-hidden="true"></i> <?= esc($labels['editTire']) ?></a><?php endif; ?>
            <?php if ($canEdit && $tire->is_active): ?><?= form_open(url_to('tire-master-deactivate', $tire->hash_id), ['class' => 'tmd-form-inline', 'onsubmit' => "return confirm('" . esc($labels['confirmDeactivate']) . "')"]) ?><?= csrf_field() ?><button class="btn btn-outline-secondary tmf-hero-btn" type="submit"><i class="fas fa-pause" aria-hidden="true"></i> <?= esc($labels['deactivate']) ?></button><?= form_close() ?><?php endif; ?>
            <?php if ($canDelete): ?><?= form_open(url_to('tire-master-delete', $tire->hash_id), ['class' => 'tmd-form-inline', 'onsubmit' => "return confirm('" . esc($labels['confirmRemove']) . "')"]) ?><?= csrf_field() ?><button class="btn btn-outline-danger tmf-hero-btn" type="submit"><i class="fas fa-trash-can" aria-hidden="true"></i> <?= esc($labels['remove']) ?></button><?= form_close() ?><?php endif; ?>
        </div>
    </header>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status">
        <i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($tire->long_storage_flag): ?><div class="tm-alert warn mb-3"><i class="fas fa-exclamation-triangle me-2" aria-hidden="true"></i><?= esc(lang('Tire.longStorageWarning')) ?> <?= esc($t('currentThresholdIs', 'Current threshold is')) ?> <?= number_format($longStorageDays) ?> <?= esc($t('daysUnit', 'days')) ?>.</div><?php endif; ?>

    <div class="tmd-layout">
        <?php /* ------- Main column: tabbed details ------------------------- */ ?>
        <div class="tmd-main">
            <div class="tm-surface tmd-tabs-surface">
                <div class="tmf-form-tabs" id="tire-detail-tabs" role="tablist">
                    <ul class="nav">
                    <li class="nav-item" role="presentation"><button class="nav-link active" id="<?= esc($tabId('general')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('general')) ?>" type="button" role="tab"><?= esc($labels['tabGeneral']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('specification')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('specification')) ?>" type="button" role="tab"><?= esc($labels['tabSpecification']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('receipt')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('receipt')) ?>" type="button" role="tab"><?= esc($labels['tabSupplier']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('measurement')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('measurement')) ?>" type="button" role="tab"><?= esc($labels['tabMeasure']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('history')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('history')) ?>" type="button" role="tab"><?= esc($labels['tabHistory']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('activity')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('activity')) ?>" type="button" role="tab"><?= esc($labels['tabActivity']) ?></button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="<?= esc($tabId('audit')) ?>-tab" data-bs-toggle="tab" data-bs-target="#<?= esc($tabId('audit')) ?>" type="button" role="tab"><?= esc($labels['tabAudit']) ?></button></li>
                    </ul>
                </div>
                <div class="tab-content tmd-tab-content">

                    <?php /* ----- General ----------------------------------- */ ?>
                    <div class="tab-pane fade show active" id="<?= esc($tabId('general')) ?>" role="tabpanel">
                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-id-card" aria-hidden="true"></i></span><h3><?= esc($labels['identityTitle']) ?></h3></div>
                            <div class="row g-2">
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['serialLabel']) ?></small><div class="tmd-value tmd-value--mono"><?= esc($tire->serial_no) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['barcodeLabel']) ?></small><div class="tmd-value tmd-value--mono"><?= $formatValue($tire->barcode) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['statusLabel']) ?></small><div class="tmd-value"><span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($statusLabel($tire->lifecycle_status)) ?></span></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['conditionLabelLabel']) ?></small><div class="tmd-value"><span class="tm-status-badge <?= esc($conditionToneOf($tire->condition_status)) ?>"><?= esc($conditionLabel($tire->condition_status)) ?></span></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['recordActiveLabel']) ?></small><div class="tmd-value"><?= esc($tire->is_active ? $labels['activeLabel'] : $labels['inactiveLabel']) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['createdLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->created_at) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['updatedLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->updated_at) ?></div></div></div>
                            </div>
                        </section>

                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-warehouse" aria-hidden="true"></i></span><h3><?= esc($labels['locationTitle']) ?></h3></div>
                            <div class="tmd-tile-strip mb-2"><strong class="tmd-location-name"><?= esc(trim(($tire->warehouse_name ?? '') . ($tire->warehouse_location_name ? ' · ' . $tire->warehouse_location_name : ''), ' ·') ?: $labels['noLocation']) ?></strong></div>
                            <div class="row g-2">
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['zoneLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->location_zone_identifier ?? null) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['typeLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->location_type ?? null) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['capacityLabel']) ?></small><div class="tmd-value"><?= $formatValue($locationCapacity) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['occupancyLabel']) ?></small><div class="tmd-value"><?= $formatValue($locationOccupancy) ?></div>
                                    <?php if ($occupancyPct !== null): ?><div class="tmd-meter" role="img" aria-label="<?= esc($occupancyPct) ?>%"><span class="tmd-meter-fill is-blue" style="width: <?= $occupancyPct ?>%"></span></div><?php endif; ?>
                                </div></div>
                                <div class="col-md-6"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($t('locationStatusLabel', 'Location status')) ?></small><div class="tmd-value"><?= $formatValue(isset($tire->location_is_active) ? ((bool) $tire->location_is_active ? $labels['activeLabel'] : $labels['inactiveLabel']) : null) ?></div></div></div>
                            </div>
                        </section>

                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-hourglass-half" aria-hidden="true"></i></span><h3><?= esc($labels['storageTitle']) ?></h3></div>
                            <div class="tmd-storage-summary">
                                <div class="tmd-storage-heading">
                                    <div><span><?= esc($labels['storageDurationLabel']) ?></span><strong><?= $tire->storage_days === null ? '—' : esc(number_format((int) $tire->storage_days) . ' ' . $t('daysUnit', 'days')) ?></strong></div>
                                    <span class="tm-status-badge <?= $tire->long_storage_flag ? 'amber' : 'green' ?>"><?= esc($tire->long_storage_flag ? $t('yesLabel', 'Yes — approval required') : $t('noLabel', 'No')) ?></span>
                                </div>
                                <?php if ($storagePct !== null): ?><div class="tmd-meter mt-2"><span class="tmd-meter-fill is-<?= esc($storageTone) ?>" style="width: <?= $storagePct ?>%"></span></div><?php endif; ?>
                                <div class="tmd-storage-limit"><?= esc($labels['longStorageLimitLabel']) ?>: <?= esc(number_format($longStorageDays) . ' ' . $t('daysUnit', 'days')) ?></div>
                            </div>
                        </section>

                        <?php if ($isInstalled): ?>
                            <section class="tmd-install-strip">
                                <div class="tmd-block-head"><span class="tmd-install-icon"><i class="fas fa-truck-moving" aria-hidden="true"></i></span><h3><?= esc($labels['installTitle']) ?></h3></div>
                                <div class="row g-2">
                                    <div class="col-md-5"><div class="tmd-install-item"><small><?= esc($labels['vehicleLabel']) ?></small><strong><?= esc(trim(implode(' · ', array_filter([$tire->current_vehicle_plate_number ?? '', trim(($tire->current_vehicle_brand ?? '') . ' ' . ($tire->current_vehicle_model ?? ''))])) ?: '—')) ?></strong></div></div>
                                    <div class="col-md-4"><div class="tmd-install-item"><small><?= esc($labels['positionLabel']) ?></small><strong><?= esc(trim(implode(' · ', array_filter([$tire->current_position_asset_type ?? '', $tire->current_position_position_code ?? '', $tire->current_position_axle_type ?? '', $tire->current_position_side ?? ''])) ?: '—')) ?></strong></div></div>
                                    <div class="col-md-3"><div class="tmd-install-item"><small><?= esc($labels['installedDateLabel']) ?></small><strong><?= $formatValue($tire->installed_date) ?></strong></div></div>
                                    <div class="col-md-3"><div class="tmd-install-item"><small><?= esc($labels['odometerLabel']) ?></small><strong><?= $tire->installed_odometer_km === null ? '—' : esc(number_format((float) $tire->installed_odometer_km, 2) . ' km') ?></strong></div></div>
                                </div>
                            </section>
                        <?php endif; ?>
                    </div>

                    <?php /* ----- Specification -------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('specification')) ?>" role="tabpanel">
                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-boxes-stacked" aria-hidden="true"></i></span><h3><?= esc($labels['itemTitle']) ?></h3></div>
                            <div class="row g-2">
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['itemCodeLabel']) ?></small><div class="tmd-value tmd-value--mono"><?= $formatValue($tire->item_code) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['itemNameLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->item_title) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['itemCategoryLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->item_category_name ?? $tire->category_type) ?></div></div></div>
                            </div>
                        </section>

                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-circle-dot" aria-hidden="true"></i></span><h3><?= esc($labels['specTitle']) ?></h3></div>
                            <div class="tmd-tile-strip mb-2"><strong class="tmd-location-name"><?= esc(trim(($tire->brand_name ?? '') . ' · ' . ($tire->tire_size ?? '') . ' · ' . ($tire->ply_rating ?? '') . ' PR', ' ·') ?: '—') ?></strong></div>
                            <div class="row g-2">
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['brandLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->brand_name) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['brandCategoryLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->brand_category) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['sizeLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->tire_size) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['plyLabel']) ?></small><div class="tmd-value"><?= $tire->ply_rating === null ? '—' : esc($tire->ply_rating . ' PR') ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['patternLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->pattern) ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['tubeLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->tube_type) ?></div></div></div>
                                <div class="col-12"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['specDescLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->tire_type_description) ?></div></div></div>
                            </div>
                        </section>

                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></span><h3><?= esc($labels['limitsTitle']) ?></h3></div>
                            <div class="row g-2">
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['pressureLabel']) ?></small><div class="tmd-value"><?= $tire->effective_standard_pressure === null ? '—' : esc($tire->effective_standard_pressure . ' bar') ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['expectedLabel']) ?></small><div class="tmd-value"><?= $tire->expected_distance_km === null ? '—' : esc(number_format((float) $tire->expected_distance_km) . ' km') ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['minTruckLabel']) ?></small><div class="tmd-value"><?= $tire->effective_minimum_truck_tread_mm === null ? '—' : esc($tire->effective_minimum_truck_tread_mm . ' mm') ?></div></div></div>
                                <div class="col-md-3"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['minTrailerLabel']) ?></small><div class="tmd-value"><?= $tire->effective_minimum_trailer_tread_mm === null ? '—' : esc($tire->effective_minimum_trailer_tread_mm . ' mm') ?></div></div></div>
                            </div>
                        </section>
                    </div>

                    <?php /* ----- Supplier and receipt -------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('receipt')) ?>" role="tabpanel">
                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-industry" aria-hidden="true"></i></span><h3><?= esc($labels['supplierTitle']) ?></h3><span class="tm-status-badge <?= isset($tire->supplier_is_active) && ! (bool) $tire->supplier_is_active ? 'red' : 'green' ?> ms-auto"><?= esc($supplierStatus ?? '—') ?></span></div>
                            <div class="tmd-tile-strip mb-2"><strong class="tmd-location-name"><?= esc($tire->supplier_name ?? '—') ?></strong></div>
                            <div class="row g-2">
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc(lang('Tire.supplierCode')) ?></small><div class="tmd-value tmd-value--mono"><?= $formatValue($tire->supplier_code ?? null) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc(lang('Tire.supplierTin')) ?></small><div class="tmd-value tmd-value--mono"><?= $formatValue($tire->supplier_tin ?? null) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc(lang('Tire.supplierContactPerson')) ?></small><div class="tmd-value"><?= $formatValue($tire->supplier_contact_person ?? null) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><i class="fas fa-phone tmd-inline-icon" aria-hidden="true"></i><?= esc(lang('Tire.supplierPhone')) ?></small><div class="tmd-value"><?= $formatValue($tire->supplier_phone ?? null) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><i class="fas fa-envelope tmd-inline-icon" aria-hidden="true"></i><?= esc(lang('Tire.supplierEmail')) ?></small><div class="tmd-value"><?= $formatValue($tire->supplier_email ?? null) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><i class="fas fa-location-dot tmd-inline-icon" aria-hidden="true"></i><?= esc(lang('Tire.supplierAddress')) ?></small><div class="tmd-value"><?= $supplierAddress !== '' ? esc($supplierAddress) : '—' ?></div></div></div>
                            </div>
                        </section>

                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-receipt" aria-hidden="true"></i></span><h3><?= esc($labels['receiptTitle']) ?></h3></div>
                            <div class="row g-2">
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['sourceLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->source_type) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['referenceLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->source_reference) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['grItemLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->goods_receiving_item_id) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['manufactureLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->manufacture_date) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['purchaseDateLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->purchase_date) ?></div></div></div>
                                <div class="col-md-4"><div class="tm-detail-item"><small class="tmd-info-label"><?= esc($labels['receivedLabel']) ?></small><div class="tmd-value"><?= $formatValue($tire->received_date) ?></div></div></div>
                            </div>
                            <?php if ($tire->purchase_cost !== null): ?>
                                <div class="tmd-cost-chip mt-2"><i class="fas fa-money-bill-wave" aria-hidden="true"></i><span><?= esc($labels['costLabel']) ?></span><strong><?= esc(number_format((float) $tire->purchase_cost, 2) . ' ETB') ?></strong></div>
                            <?php endif; ?>
                        </section>
                    </div>

                    <?php /* ----- Measurements ----------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('measurement')) ?>" role="tabpanel">
                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-ruler-horizontal" aria-hidden="true"></i></span><h3><?= esc($labels['tabMeasure']) ?></h3></div>
                            <div class="row g-2">
                                <div class="col-6 col-md-3"><div class="tmd-stat"><small><?= esc($labels['initialTreadLabel']) ?></small><strong><?= $tire->initial_tread_depth === null ? '—' : esc($tire->initial_tread_depth . ' mm') ?></strong></div></div>
                                <div class="col-6 col-md-3"><div class="tmd-stat">
                                    <small><?= esc($labels['latestTreadLabel']) ?></small><strong><?= $tire->latest_tread_depth === null ? '—' : esc($tire->latest_tread_depth . ' mm') ?></strong>
                                    <?php if ($treadPct !== null): ?><div class="tmd-meter mt-1"><span class="tmd-meter-fill is-<?= $treadPct <= 50 ? 'amber' : 'blue' ?>" style="width: <?= $treadPct ?>%"></span></div><span class="tmd-stat-note"> <?= esc($labels['treadUsedLabel']) ?><?= esc(number_format($treadPct)) ?>%</span><?php endif; ?>
                                </div></div>
                                <div class="col-6 col-md-3"><div class="tmd-stat"><small><?= esc($labels['latestPressureLabel']) ?></small><strong><?= $tire->latest_pressure_bar === null ? '—' : esc($tire->latest_pressure_bar . ' bar') ?></strong></div></div>
                                <div class="col-6 col-md-3"><div class="tmd-stat"><small><?= esc($labels['totalLifeLabel']) ?></small><strong><?= esc(number_format((float) $tire->total_life_km, 2) . ' km') ?></strong></div></div>
                            </div>
                        </section>
                        <section class="tmd-block">
                            <div class="tmd-block-head"><span class="tm-panel-icon"><i class="fas fa-comment-dots" aria-hidden="true"></i></span><h3><?= esc($labels['remarksLabel']) ?></h3></div>
                            <div class="tmd-remarks"><?= $tire->remarks ? nl2br(esc($tire->remarks)) : '—' ?></div>
                        </section>
                    </div>

                    <?php /* ----- Status history ---------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('history')) ?>" role="tabpanel">
                        <?php if ($statusHistory === []): ?>
                            <div class="tmd-empty"><i class="fas fa-diagram-project" aria-hidden="true"></i><?= esc($labels['noHistory']) ?></div>
                        <?php else: ?>
                            <ul class="tmd-timeline">
                                <?php foreach ($statusHistory as $change): ?>
                                    <li class="tmd-timeline-item">
                                        <span class="tmd-timeline-dot is-<?= esc($statusToneOf($change->new_status)) ?>" aria-hidden="true"></span>
                                        <div class="tmd-timeline-head">
                                            <span class="tm-status-badge gray"> <?= esc($statusLabel($change->old_status)) ?></span>
                                            <i class="fas fa-arrow-right-long tmd-arrow" aria-hidden="true"></i>
                                            <span class="tm-status-badge <?= esc($statusToneOf($change->new_status)) ?>"><?= esc($statusLabel($change->new_status)) ?></span>
                                        </div>
                                        <div class="tmd-timeline-meta"><i class="fas fa-clock" aria-hidden="true"></i> <?= esc($change->changed_at) ?> · <?= esc($systemUser($change->changed_by_name ?? null, $change->changed_by ?? null)) ?></div>
                                        <?php if ($change->reason): ?><div class="tmd-timeline-reason"><?= esc($change->reason) ?></div><?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <?php /* ----- Tire activity log ----------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('activity')) ?>" role="tabpanel">
                        <?= view('App\\Modules\\Tire\\Views\\tire_master\\_activity_log', [
                            'activityHistory' => $activityHistory,
                            'activityTireHashId' => $activityTireHashId,
                            'canCommentActivity' => $canCommentActivity,
                        ]) ?>
                    </div>

                    <?php /* ----- Audit log --------------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('audit')) ?>" role="tabpanel">
                        <?php if ($auditHistory === []): ?>
                            <div class="tmd-empty"><i class="fas fa-clipboard-list" aria-hidden="true"></i><?= esc($labels['noAudit']) ?></div>
                        <?php else: ?>
                            <div class="table-responsive tmd-audit-wrap">
                                <table class="table table-hover align-middle tm-table tmd-audit-table">
                                    <thead><tr><th class="text-start"><?= esc($labels['colDate']) ?></th><th class="text-start"><?= esc($labels['colAction']) ?></th><th class="text-start"><?= esc($labels['colUser']) ?></th><th class="text-start"><?= esc($labels['colChanges']) ?></th></tr></thead>
                                    <tbody>
                                    <?php foreach ($auditHistory as $audit): ?>
                                        <?php
                                        $auditOldValues = $auditValuesOf($audit->old_values);
                                        $auditNewValues = $auditValuesOf($audit->new_values);
                                        $auditChangedKeys = [];
                                        foreach ($auditNewValues as $changedKey => $changedValue) {
                                            if (($auditOldValues[$changedKey] ?? null) !== $changedValue) {
                                                $auditChangedKeys[] = $changedKey;
                                            }
                                        }
                                        $auditChangedCount = count($auditChangedKeys);
                                        ?>
                                        <tr>
                                            <td class="text-nowrap tmd-audit-date"><?= esc($audit->created_at) ?></td>
                                            <td><span class="tm-status-badge <?= esc($actionToneOf($audit->action)) ?>"><?= esc(ucfirst($audit->action)) ?></span></td>
                                            <td><?= esc($systemUser($audit->audit_user_name ?? null, $audit->user_id ?? null)) ?></td>
                                            <td>
                                                <?php if ($auditOldValues !== [] || $auditNewValues !== []): ?>
                                                    <details class="tmd-audit-details">
                                                        <summary><i class="fas fa-chevron-down tmd-audit-chev" aria-hidden="true"></i><?= esc($labels['viewRecord']) ?></summary>
                                                        <div class="tmd-audit-open">
                                                            <div class="tmd-audit-grid">
                                                                <div class="tmd-audit-pane tmd-audit-pane--before">
                                                                    <div class="tmd-audit-pane-hd"><span class="tmd-audit-tag tmd-audit-tag--before"><?= esc($labels['beforeLabel']) ?></span><span class="tmd-audit-pane-count"><?= number_format(count($auditOldValues)) ?></span></div>
                                                                    <?php if ($auditOldValues === []): ?><p class="tmd-audit-none"><?= esc($t('auditNoBefore', 'No previous value — first record.')) ?></p><?php else: ?>
                                                                        <ul class="tmd-audit-fields"><?php foreach ($auditOldValues as $auditFieldKey => $auditValue): ?><li class="tmd-audit-field<?= in_array($auditFieldKey, $auditChangedKeys, true) ? ' is-changed' : '' ?>"><span class="tmd-audit-flabel"><?= esc($auditFieldLabelOf((string) $auditFieldKey)) ?></span><span class="tmd-audit-fvalue"><?= esc($auditValueOf($auditValue)) ?></span></li><?php endforeach; ?></ul>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <span class="tmd-audit-sep" aria-hidden="true"><i class="fas fa-arrow-right-long"></i></span>
                                                                <div class="tmd-audit-pane tmd-audit-pane--after">
                                                                    <div class="tmd-audit-pane-hd"><span class="tmd-audit-tag tmd-audit-tag--after"><?= esc($labels['afterLabel']) ?></span><?php if ($auditChangedCount > 0): ?><span class="tmd-audit-pane-count is-hot"><?= number_format($auditChangedCount) ?> <?= esc($t('auditChangedSuffix', 'changed')) ?></span><?php else: ?><span class="tmd-audit-pane-count"><?= number_format(count($auditNewValues)) ?></span><?php endif; ?></div>
                                                                    <?php if ($auditNewValues === []): ?><p class="tmd-audit-none"><?= esc($t('auditNoAfter', 'Value removed — no current record.')) ?></p><?php else: ?>
                                                                        <ul class="tmd-audit-fields"><?php foreach ($auditNewValues as $auditFieldKey => $auditValue): ?><li class="tmd-audit-field<?= in_array($auditFieldKey, $auditChangedKeys, true) ? ' is-changed' : '' ?>"><span class="tmd-audit-flabel"><?= esc($auditFieldLabelOf((string) $auditFieldKey)) ?></span><span class="tmd-audit-fvalue"><?= esc($auditValueOf($auditValue)) ?></span></li><?php endforeach; ?></ul>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </details>
                                                <?php else: ?>
                                                    <details class="tmd-audit-details">
                                                        <summary><i class="fas fa-chevron-down tmd-audit-chev" aria-hidden="true"></i><?= esc($labels['viewRecord']) ?></summary>
                                                        <div class="tmd-audit-open"><div class="tmd-audit-grid" style="grid-template-columns: minmax(0, 1fr);"><div class="tmd-audit-pane"><small><?= esc($labels['beforeLabel']) ?></small><pre><?= esc($audit->old_values ?: '—') ?></pre></div><div class="tmd-audit-pane"><small><?= esc($labels['afterLabel']) ?></small><pre><?= esc($audit->new_values ?: '—') ?></pre></div></div></div>
                                                    </details>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <?php /* ------- Sticky aside: current state + timeline ------------- */ ?>
        <aside class="tmd-aside">
            <section class="tm-spec-card" aria-labelledby="tmd-state-title">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0" id="tmd-state-title"><?= esc($t('currentStateTitle', 'Current state')) ?></h2></div>
                </div>
                <div class="tmd-state-body">
                    <div class="tmd-overview-stats">
                        <div class="tmd-overview-stat"><small><?= esc($labels['latestTreadLabel']) ?></small><strong><?= $tire->latest_tread_depth === null ? '—' : esc($tire->latest_tread_depth . ' mm') ?></strong></div>
                        <div class="tmd-overview-stat"><small><?= esc($labels['latestPressureLabel']) ?></small><strong><?= $tire->latest_pressure_bar === null ? '—' : esc($tire->latest_pressure_bar . ' bar') ?></strong></div>
                    </div>
                    <div class="tmd-overview-place" role="button" tabindex="0" data-target-tab="#<?= esc($tabId('general')) ?>" data-bs-toggle="tooltip" data-bs-title="<?= esc($t('locationOpensHint', 'Opens the General information tab')) ?>">
                        <span class="tmd-overview-place-icon"><i class="fas <?= $isInstalled ? 'fa-truck-moving' : 'fa-location-dot' ?>" aria-hidden="true"></i></span>
                        <div><small><?= esc($isInstalled ? $labels['installTitle'] : $labels['storeLocationLabel']) ?></small>
                            <strong><?php if ($isInstalled): ?><?= esc(trim(implode(' · ', array_filter([$tire->current_vehicle_plate_number ?? '', $tire->current_position_position_code ?? ''])), ' ·') ?: '—') ?><?php else: ?><?= esc(trim(($tire->warehouse_name ?? '') . ($tire->warehouse_location_name ? ' · ' . $tire->warehouse_location_name : ''), ' ·') ?: $labels['noLocation']) ?><?php endif; ?></strong>
                        </div>
                        <i class="fas fa-arrow-right-long tmd-place-arrow" aria-hidden="true"></i>
                    </div>
                    <?php if ($storagePct !== null): ?>
                        <div class="tmd-storage-summary">
                            <div class="d-flex justify-content-between align-items-center gap-2"><span><?= esc($labels['storageDurationLabel']) ?></span><strong><?= esc(number_format((int) $tire->storage_days)) ?> / <?= number_format($longStorageDays) ?> <?= esc($t('daysUnit', 'days')) ?></strong></div>
                            <div class="tmd-meter mt-2"><span class="tmd-meter-fill is-<?= esc($storageTone) ?>" style="width: <?= $storagePct ?>%"></span></div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="tm-spec-card" aria-labelledby="tmd-timeline-title">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-diagram-project" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0" id="tmd-timeline-title"><?= esc($labels['historyTitle']) ?></h2></div>
                    <button type="button" class="tmd-link-btn" data-target-tab="#<?= esc($tabId('history')) ?>"><?= esc($labels['viewAll']) ?></button>
                </div>
                <div class="tmd-card-body">
                    <?php if ($statusHistory === []): ?><p class="tmd-empty-line"><?= esc($labels['noHistoryShort']) ?></p><?php else: ?>
                        <ul class="tmd-timeline tmd-timeline--compact">
                            <?php foreach (array_slice($statusHistory, 0, 4) as $change): ?>
                                <li class="tmd-timeline-item" role="button" tabindex="0" data-target-tab="#<?= esc($tabId('history')) ?>">
                                    <span class="tmd-timeline-dot is-<?= esc($statusToneOf($change->new_status)) ?>" aria-hidden="true"></span>
                                    <div class="tmd-timeline-head">
                                        <span class="tm-status-badge <?= esc($statusToneOf($change->new_status)) ?>"><?= esc($statusLabel($change->new_status)) ?></span>
                                        <span class="tmd-timeline-meta"> <?= esc($change->changed_at) ?></span>
                                    </div>
                                    <?php if ($change->reason): ?><div class="tmd-timeline-reason"><?= esc($change->reason) ?></div><?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </section>
            <section class="tm-spec-card" aria-labelledby="tmd-activity-title">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0" id="tmd-activity-title"><?= esc(lang('Tire.tireActivity')) ?></h2></div>
                    <button type="button" class="tmd-link-btn" data-target-tab="#<?= esc($tabId('activity')) ?>"><?= esc($labels['viewAll']) ?></button>
                </div>
                <div class="tmd-card-body">
                    <?php if ($activityHistory === []): ?>
                        <p class="tmd-empty-line"><?= esc($t('noActivityShort', 'No activity has been recorded for this tire yet.')) ?></p>
                    <?php else: ?>
                        <div class="tma-mini">
                            <?php foreach (array_slice($activityHistory, 0, 3) as $activityMini): ?>
                                <div class="tma-mini-item" role="button" tabindex="0" data-target-tab="#<?= esc($tabId('activity')) ?>">
                                    <span class="tma-mini-icon is-<?= esc($activityToneForMini((string) $activityMini->action_type)) ?>"><i class="fas <?= esc($activityIconForMini((string) $activityMini->action_type)) ?>" aria-hidden="true"></i></span>
                                    <div>
                                        <strong><?= esc(ucwords(str_replace('_', ' ', (string) $activityMini->action_type))) ?></strong>
                                        <time datetime="<?= esc(date(DATE_ATOM, strtotime((string) $activityMini->changed_at))) ?>" title="<?= esc($activityMini->changed_at) ?>"><?= esc($relTimeForMini((string) $activityMini->changed_at)) ?></time>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </aside>
    </div>
</main>

<?php $this->section('scripts') ?>
<script>
(() => {
    'use strict';

    /* Copy-to-clipboard chips ------------------------------------------ */
    document.querySelectorAll('.tmd-copy').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copy || '';
            let copied = false;
            try {
                await window.navigator.clipboard.writeText(value);
                copied = true;
            } catch (error) {
                const helper = document.createElement('textarea');
                helper.value = value;
                helper.setAttribute('readonly', '');
                helper.classList.add('visually-hidden');
                document.body.appendChild(helper);
                helper.select();
                copied = document.execCommand('copy');
                helper.remove();
            }
            if (!copied) return;
            const icon = button.querySelector('i');
            const original = icon ? icon.className : '';
            const tooltip = window.bootstrap?.Tooltip?.getInstance?.(button) ?? null;
            button.classList.add('is-copied');
            if (icon) icon.className = 'fas fa-check';
            tooltip?.setContent?.({ '.tooltip-inner': <?= json_encode('Copied!') ?> });
            window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (icon && original) icon.className = original;
                tooltip?.setContent?.({ '.tooltip-inner': button.dataset.bsTitle ?? <?= json_encode('Copy') ?> });
            }, 1600);
        });
    });

    /* Tooltips ----------------------------------------------------------- */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new window.bootstrap.Tooltip(el, { trigger: 'hover focus', container: 'body', customClass: 'tmf-tooltip' });
        });
    }

    /* Deep-linkable tabs (#tire-history, #tire-audit, ...) -------------------- */
    const tablist = document.getElementById('tire-detail-tabs');
    if (tablist && window.bootstrap?.Tab) {
        const showFromHash = () => {
            const hash = window.location.hash.replace('#', '');
            if (!hash) return;
            const trigger = tablist.querySelector(`[data-bs-target="#${CSS.escape(hash)}"]`);
            if (trigger) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
        };
        tablist.querySelectorAll('[data-bs-toggle="tab"]').forEach((trigger) => {
            trigger.addEventListener('shown.bs.tab', () => {
                const paneId = trigger.dataset.bsTarget.replace('#', '');
                history.replaceState(null, '', `#${paneId}`);
            });
        });
        window.addEventListener('hashchange', showFromHash);
        showFromHash();
    }

    /* Interactive aside rows: any [data-target-tab] (View all, place card,
       timeline items, activity mini rows) opens a tab through the real
       tablist trigger — Bootstrap's Tab API requires the trigger to sit
       inside a .nav / [role="tablist"] container. */
    const openTargetTab = (targetSel) => {
        const target = tablist?.querySelector(`[data-bs-target="${targetSel}"]`);
        if (target && window.bootstrap?.Tab) {
            window.bootstrap.Tab.getOrCreateInstance(target).show();
            document.querySelector('.tmd-tabs-surface')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };
    document.querySelectorAll('[data-target-tab]').forEach((el) => {
        if (el.dataset.tmdLinkBound === '1') return;
        el.dataset.tmdLinkBound = '1';
        el.addEventListener('click', () => openTargetTab(el.dataset.targetTab));
        el.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openTargetTab(el.dataset.targetTab);
            }
        });
    });

    /* Scroll-reveal + meter fill animation (JS-only, reduced-motion safe) */
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced && window.IntersectionObserver) {
        document.documentElement.classList.add('tmd-fx');
        const revealables = document.querySelectorAll('.tmd-hero, .tmd-tabs-surface, .tmd-block, .aside .tm-spec-card, .tmd-aside .tm-spec-card');
        const meterObserver = new IntersectionObserver((meterEntries) => {
            meterEntries.forEach((meterEntry) => {
                if (!meterEntry.isIntersecting) return;
                meterObserver.unobserve(meterEntry.target);
                const fill = meterEntry.target.querySelector('.tmd-meter-fill');
                if (!fill || fill.dataset.live === '1') return;
                fill.dataset.live = '1';
                const width = fill.style.width;
                fill.style.transition = 'none';
                fill.style.width = '0%';
                void fill.offsetWidth;
                fill.style.transition = '';
                window.requestAnimationFrame(() => { fill.style.width = width; });
            });
        }, { threshold: .4 });
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (!entry.isIntersecting) return;
                revealObserver.unobserve(entry.target);
                entry.target.style.transitionDelay = `${Math.min(i * 55, 220)}ms`;
                entry.target.classList.add('is-inview');
            });
        }, { threshold: .08 });
        revealables.forEach((el) => revealObserver.observe(el));
        document.querySelectorAll('.tmd-meter').forEach((meter) => meterObserver.observe(meter));
    }
})();
</script>
<?php $this->endSection() ?>
<?php $this->endSection() ?>
