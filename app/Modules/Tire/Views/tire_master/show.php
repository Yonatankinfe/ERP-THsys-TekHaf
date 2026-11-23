<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-show-refresh.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
/*
 * Translator with a graceful fallback.
 * CI4's lang() returns the key itself when a line is missing, so this helper
 * returns the inline English default instead and the page never renders a raw key.
 */
$t = static function (string $key, string $default): string {
    $line = lang('Tire.' . $key);
    return $line !== 'Tire.' . $key ? $line : $default;
};

$formatValue = static fn (mixed $value, string $suffix = ''): string => $value === null || $value === '' ? '—' : esc((string) $value . $suffix);
$statusLabel = static fn (?string $status): string => $status === null || $status === '' ? '—' : ucwords(str_replace('_', ' ', $status));
$conditionLabel = static fn (string $condition): string => $condition === 'USED_USABLE' ? lang('Tire.conditionUsed') : ucwords(str_replace('_', ' ', $condition));
$statusToneOf = static fn (string $status): string => match ($status) {
    'AVAILABLE', 'IN_STOCK', 'USABLE_STORE' => 'green',
    'IN_USE', 'ISSUED', 'INSTALLED' => 'blue',
    'UNDER_REPAIR', 'DRAFT' => 'amber',
    'SCRAP', 'LOST' => 'red',
    default => 'gray',
};
$conditionToneOf = static fn (string $condition): string => match ($condition) {
    'NEW' => 'green', 'USED_USABLE' => 'blue', 'REPAIRABLE' => 'amber', 'SCRAP' => 'red', default => 'gray',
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
$isInstalled = in_array($tire->lifecycle_status, ['IN_USE', 'INSTALLED'], true);
$canViewAssignments = (bool) ($canViewAssignments ?? false);
$canViewTireActivity = (bool) ($canViewTireActivity ?? false);
$currentAssignment = $currentAssignment ?? null;
$assignmentHistory = $assignmentHistory ?? [];

$tabId = static fn (string $name): string => 'tire-' . $name;

$labels = [
    'tabGeneral'    => $t('tabGeneral', 'General information'),
    'tabSpecification' => $t('tabSpecification', 'Specification'),
    'tabSupplier'   => $t('tabSupplier', 'Supplier and receipt'),
    'tabMeasure'    => $t('tabMeasure', 'Measurements'),
    'tabHistory'    => $t('tabHistory', 'Status history'),
    'tabCurrentAssignment' => $t('tabCurrentAssignment', 'Current assignment'),
    'tabAssignmentHistory' => $t('tabAssignmentHistory', 'Assignment history'),
    'tabActivity'   => $t('tabActivity', 'Activity'),
    'locationTitle' => $t('locationTitle', 'Where it is kept'),
    'storageTitle'  => $t('storageTitle', 'Storage and record'),
    'itemTitle'     => $t('itemTitle', 'Inventory item'),
    'specTitle'     => $t('specTitle', 'Tire specification'),
    'limitsTitle'   => $t('limitsTitle', 'Limits and expectations'),
    'receiptTitle'  => $t('receiptTitle', 'Receipt'),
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
    'ofInitial'     => $t('ofInitial', 'of initial'),
    'noReading'     => $t('noReading', 'No reading'),
    'remarksLabel'  => $t('remarksLabel', 'Remarks'),
    'historyTitle'  => $t('timelineTitle', 'Recent status changes'),
    'viewAll'       => $t('viewAllHistory', 'View all'),
    'noHistoryShort' => $t('noStatusChangesShort', 'No status changes recorded yet.'),
    'noHistory'     => $t('noStatusChanges', 'No status changes recorded.'),
    'systemLabel'   => $t('systemLabel', 'System'),
    'copy'          => $t('copyLabel', 'Copy'),
    'copied'        => $t('copiedLabel', 'Copied!'),
    'backToList'    => $t('backToList', 'Back to Tire Master'),
    'editTire'      => $t('editTireLabel', 'Edit tire'),
    /* New in the refresh — add to app/Language/{locale}/Tire.php to translate. */
    'plyRatingCaption' => $t('plyRatingCaption', 'ply rating'),
    'mmLeft'        => $t('mmLeft', 'mm left'),
    'ofNew'         => $t('ofNew', 'of new'),
    'withinLimit'   => $t('withinLimit', 'Within the storage limit'),
    'notOnVehicle'  => $t('notOnVehicle', 'Not on a vehicle'),
    'distanceTitle' => $t('distanceTitle', 'Distance on this tire'),
    'atInstallTitle' => $t('atInstallTitle', 'At installation'),
    'ofExpectedLife' => $t('ofExpectedLife', 'of expected life'),
    'noRemarks'     => $t('noRemarks', 'No remarks added.'),
    'treadBelowMin' => $t('treadBelowMin', 'Tread is at or below the minimum of %s mm. Plan a replacement.'),
    'minTreadNote'  => $t('minTreadNote', 'Minimum tread'),
    'currentTag'    => $t('currentTag', 'Current'),
];

$systemUser = static fn (mixed $name, mixed $id): string => ($name !== null && $name !== '') ? (string) $name : (($id !== null && (int) $id !== 0) ? 'User #' . (int) $id : $labels['systemLabel']);

/* Mini activity-feed helpers for the aside card (icons and relative times). */
$activityToneForMini = static fn (string $action): string => match (strtolower($action)) {
    'tire_created' => 'success',
    'comment_added', 'comment_updated', 'comment_removed' => 'purple',
    'status_changed', 'condition_changed', 'long_storage_flagged' => 'warning',
    'tire_assigned', 'tire_removed', 'assignment_updated', 'store_location_changed', 'tire_assigned_to_vehicle', 'tire_removed_from_vehicle', 'tire_vehicle_changed' => 'primary',
    'tire_scrapped', 'tire_removed' => 'danger',
    default => 'secondary',
};
$activityIconForMini = static fn (string $action): string => match (strtolower($action)) {
    'tire_created' => 'fa-circle-plus',
    'status_changed', 'tire_scrapped', 'long_storage_flagged' => 'fa-arrows-rotate',
    'store_location_changed' => 'fa-location-dot',
    'condition_changed' => 'fa-circle-check',
    'tire_assigned', 'tire_removed', 'assignment_updated', 'tire_assigned_to_vehicle', 'tire_removed_from_vehicle', 'tire_vehicle_changed' => 'fa-truck-moving',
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

/* ---- Refresh helpers ---------------------------------------------------- */

/* One field = label + value. $html must already be escaped. */
$field = static function (string $label, string $html, string $mod = ''): string {
    $empty = $html === '—' || $html === '';
    return '<div class="trs-field ' . $mod . '"><dt>' . esc($label) . '</dt><dd' . ($empty ? ' class="is-empty"' : '') . '>' . ($empty ? '—' : $html) . '</dd></div>';
};

/* Meter tone: higher usage = warmer. */
$usageTone = static fn (?int $pct): string => $pct === null ? '' : ($pct >= 90 ? 'is-low' : ($pct >= 70 ? 'is-warn' : ''));

/* Tread gauge tone: lower remaining tread = warmer. */
$treadTone = 'is-ok';
if ($treadPct !== null) {
    $treadTone = $treadPct <= 25 ? 'is-low' : ($treadPct <= 50 ? 'is-warn' : 'is-ok');
}
$minTread = $tire->effective_minimum_truck_tread_mm ?? null;
$belowMinTread = $minTread !== null && $tire->latest_tread_depth !== null && (float) $tire->latest_tread_depth <= (float) $minTread;

$locationText = trim(($tire->warehouse_name ?? '') . ($tire->warehouse_location_name ? ' · ' . $tire->warehouse_location_name : ''), ' ·') ?: $labels['noLocation'];
$supplierInitial = mb_strtoupper(mb_substr(trim((string) ($tire->supplier_name ?? '')), 0, 1)) ?: '?';

/* Counts for the history card headers. */
$statusCount = count($statusHistory);
$statusCountLabel = $statusCount === 1 ? $t('changeOne', '1 change') : sprintf($t('changesCount', '%d changes'), $statusCount);
$assignmentCount = count($assignmentHistory);
$assignmentCountLabel = $assignmentCount === 1 ? $t('assignmentOne', '1 assignment') : sprintf($t('assignmentsCount', '%d assignments'), $assignmentCount);

/* Total life vs expected distance (assignment meter). */
$lifePct = null;
if ($currentAssignment !== null && (float) ($tire->expected_distance_km ?? 0) > 0) {
    $lifePct = (int) min(100, round(((float) $currentAssignment->display_total_life_km / (float) $tire->expected_distance_km) * 100));
}

/* Tab navigation: id => [icon, label]. Assignment and activity tabs are permission-gated below. */
$navTab = static function (string $id, string $icon, string $label, bool $active = false) use ($tabId): string {
    return '<li class="nav-item" role="presentation"><button class="nav-link' . ($active ? ' active' : '') . '" id="' . esc($tabId($id)) . '-tab" data-bs-toggle="tab" data-bs-target="#' . esc($tabId($id)) . '" type="button" role="tab"><i class="fas ' . $icon . '" aria-hidden="true"></i>' . esc($label) . '</button></li>';
};
?>

<main class="tm-master tm-detail-page">
    <?php /* ------- Tire identity and actions ------------------------------ */ ?>
    <header class="tmd-hero mb-3">
        <div class="tmd-hero-main">
            <a class="tmd-back-link" href="<?= url_to('tire-master-list') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> <?= esc($labels['backToList']) ?></a>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <h2 class="tmd-serial" id="tire-detail-title"><?= esc($tire->serial_no) ?></h2>
                <button type="button" class="tmd-copy" data-copy="<?= esc($tire->serial_no) ?>" data-bs-toggle="tooltip" data-bs-title="<?= esc($labels['copy']) ?>"><i class="fas fa-copy" aria-hidden="true"></i><span class="visually-hidden"><?= esc($labels['copy']) ?></span></button>
            </div>
            <p class="tmd-spec-line"><?= esc($specificationLine !== '' ? $specificationLine : '—') ?></p>
            <div class="tmd-hero-meta">
                <span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($statusLabel($tire->lifecycle_status)) ?></span>
                <span class="tm-status-badge <?= esc($conditionToneOf($tire->condition_status)) ?>"><?= esc($conditionLabel($tire->condition_status)) ?></span>
                <?php if ($tire->long_storage_flag): ?><span class="tm-status-badge amber"><i class="fas fa-hourglass-half" aria-hidden="true"></i> <?= esc(lang('Tire.longStored')) ?></span><?php endif; ?>
                <?php if (! $tire->is_active): ?><span class="tm-status-badge gray"><?= esc($labels['inactiveLabel']) ?></span><?php endif; ?>
                <?php if ($tire->barcode): ?>
                    <span class="tmd-chip tmd-chip--mono"><i class="fas fa-barcode" aria-hidden="true"></i> <?= esc($tire->barcode) ?>
                        <button type="button" class="tmd-copy tmd-copy--inline" data-copy="<?= esc($tire->barcode) ?>" data-bs-toggle="tooltip" data-bs-title="<?= esc($labels['copy']) ?>"><i class="fas fa-copy" aria-hidden="true"></i><span class="visually-hidden"><?= esc($labels['copy']) ?></span></button>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="tmd-hero-actions">
            <?php if ($canEdit): ?><a class="btn btn-primary tmf-hero-btn" href="<?= url_to('tire-master-edit', $tire->hash_id) ?>"><i class="fas fa-pen" aria-hidden="true"></i> <?= esc($labels['editTire']) ?></a><?php endif; ?>
        </div>
    </header>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status">
        <i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($tire->long_storage_flag): ?><div class="tm-alert warn mb-3"><i class="fas fa-exclamation-triangle me-2" aria-hidden="true"></i><?= esc(lang('Tire.longStorageWarning')) ?> <?= esc($t('currentThresholdIs', 'Current threshold is')) ?> <?= number_format($longStorageDays) ?> <?= esc($t('daysUnit', 'days')) ?>.</div><?php endif; ?>

    <div class="tmd-layout">
        <?php /* ------- Main column: tabbed details ------------------------- */ ?>
        <div class="tmd-main">
            <div class="tmd-tab-navigation">
                <div class="tmf-form-tabs" id="tire-detail-tabs" role="tablist">
                    <ul class="nav">
                        <?= $navTab('general', 'fa-id-card', $labels['tabGeneral'], true) ?>
                        <?= $navTab('specification', 'fa-circle-dot', $labels['tabSpecification']) ?>
                        <?= $navTab('receipt', 'fa-truck-ramp-box', $labels['tabSupplier']) ?>
                        <?= $navTab('measurement', 'fa-ruler-horizontal', $labels['tabMeasure']) ?>
                        <?php if ($canViewAssignments): ?>
                            <?= $navTab('current-assignment', 'fa-truck-moving', $labels['tabCurrentAssignment']) ?>
                            <?= $navTab('assignment-history', 'fa-clock-rotate-left', $labels['tabAssignmentHistory']) ?>
                        <?php endif; ?>
                        <?= $navTab('history', 'fa-diagram-project', $labels['tabHistory']) ?>
                        <?php if ($canViewTireActivity): ?><?= $navTab('activity', 'fa-bolt', $labels['tabActivity']) ?><?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="tmd-tabs-surface">
                <div class="tab-content tmd-tab-content">

                    <?php /* ----- General ----------------------------------- */ ?>
                    <div class="tab-pane fade show active" id="<?= esc($tabId('general')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <div class="trs-band">
                                <div class="trs-band-cell">
                                    <div class="trs-band-label"><i class="fas <?= $isInstalled ? 'fa-truck-moving' : 'fa-warehouse' ?>" aria-hidden="true"></i><?= esc($isInstalled ? $labels['installTitle'] : $labels['locationTitle']) ?></div>
                                    <div class="trs-band-value"><?= esc($isInstalled
                                        ? (trim(implode(' · ', array_filter([$tire->current_vehicle_plate_number ?? '', $tire->current_position_position_code ?? ''])), ' ·') ?: '—')
                                        : $locationText) ?></div>
                                    <?php if (! $isInstalled && ($tire->location_zone_identifier ?? '') !== ''): ?><div class="trs-band-note"><?= esc($labels['zoneLabel']) ?> <?= esc($tire->location_zone_identifier) ?></div><?php endif; ?>
                                </div>
                                <div class="trs-band-cell tone-<?= $tire->long_storage_flag ? 'amber' : 'blue' ?>">
                                    <div class="trs-band-label"><i class="fas fa-hourglass-half" aria-hidden="true"></i><?= esc($labels['storageDurationLabel']) ?></div>
                                    <div class="trs-band-value"><?= $tire->storage_days === null ? '—' : esc(number_format((int) $tire->storage_days)) . '<small>' . esc($t('daysUnit', 'days')) . '</small>' ?></div>
                                    <div class="trs-band-note"><?= $tire->long_storage_flag ? esc($t('yesLabel', 'Yes — approval required')) : esc($labels['withinLimit']) ?></div>
                                </div>
                                <div class="trs-band-cell tone-<?= $tire->is_active ? 'green' : 'gray' ?>">
                                    <div class="trs-band-label"><i class="fas fa-circle-check" aria-hidden="true"></i><?= esc($labels['recordActiveLabel']) ?></div>
                                    <div class="trs-band-value"><?= esc($tire->is_active ? $labels['activeLabel'] : $labels['inactiveLabel']) ?></div>
                                    <div class="trs-band-note"><?= esc($labels['updatedLabel']) ?> <?= $formatValue($tire->updated_at) ?></div>
                                </div>
                            </div>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-warehouse" aria-hidden="true"></i><h3><?= esc($labels['locationTitle']) ?></h3></div>
                                <dl class="trs-grid trs-grid--4">
                                    <?= $field($labels['storeLocationLabel'], esc($locationText), 'is-wide') ?>
                                    <?= $field($labels['zoneLabel'], $formatValue($tire->location_zone_identifier ?? null)) ?>
                                    <?= $field($labels['typeLabel'], $formatValue($tire->location_type ?? null)) ?>
                                    <?= $field($t('locationStatusLabel', 'Location status'), $formatValue(isset($tire->location_is_active) ? ((bool) $tire->location_is_active ? $labels['activeLabel'] : $labels['inactiveLabel']) : null)) ?>
                                    <?= $field($labels['capacityLabel'], $formatValue($locationCapacity)) ?>
                                </dl>
                                <?php if ($occupancyPct !== null): ?>
                                    <div class="trs-meter <?= $usageTone($occupancyPct) ?>" role="img" aria-label="<?= esc($labels['occupancyLabel']) ?> <?= $occupancyPct ?>%"><span style="width: <?= $occupancyPct ?>%"></span></div>
                                    <div class="trs-meter-legend"><span><?= esc($labels['occupancyLabel']) ?>: <?= esc($locationOccupancy) ?> / <?= esc($locationCapacity) ?></span><span><?= $occupancyPct ?>%</span></div>
                                <?php endif; ?>
                            </section>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-hourglass-half" aria-hidden="true"></i><h3><?= esc($labels['storageTitle']) ?></h3>
                                    <span class="trs-h-aside tm-status-badge <?= $tire->long_storage_flag ? 'amber' : 'green' ?>"><?= esc($tire->long_storage_flag ? lang('Tire.longStored') : $t('noLabel', 'No')) ?></span></div>
                                <?php if ($storagePct !== null): ?>
                                    <div class="trs-meter <?= $usageTone($storagePct) ?>"><span style="width: <?= $storagePct ?>%"></span></div>
                                    <div class="trs-meter-legend"><span><?= esc(number_format((int) $tire->storage_days)) ?> <?= esc($t('daysUnit', 'days')) ?></span><span><?= esc($labels['longStorageLimitLabel']) ?>: <?= esc(number_format($longStorageDays)) ?> <?= esc($t('daysUnit', 'days')) ?></span></div>
                                <?php endif; ?>
                                <dl class="trs-grid trs-grid--2" style="margin-top: 18px">
                                    <?= $field($labels['createdLabel'], $formatValue($tire->created_at)) ?>
                                    <?= $field($labels['updatedLabel'], $formatValue($tire->updated_at)) ?>
                                </dl>
                            </section>

                            <?php if ($isInstalled): ?>
                                <section class="trs-section trs-section--wash">
                                    <div class="trs-h"><i class="fas fa-truck-moving" aria-hidden="true"></i><h3><?= esc($labels['installTitle']) ?></h3></div>
                                    <dl class="trs-grid trs-grid--4">
                                        <?= $field($labels['vehicleLabel'], esc(trim(implode(' · ', array_filter([$tire->current_vehicle_plate_number ?? '', trim(($tire->current_vehicle_brand ?? '') . ' ' . ($tire->current_vehicle_model ?? ''))])) ?: '—'))) ?>
                                        <?= $field($labels['positionLabel'], esc(trim(implode(' · ', array_filter([$tire->current_position_asset_type ?? '', $tire->current_position_position_code ?? '', $tire->current_position_axle_type ?? '', $tire->current_position_side ?? ''])) ?: '—'))) ?>
                                        <?= $field($labels['installedDateLabel'], $formatValue($tire->installed_date)) ?>
                                        <?= $field($labels['odometerLabel'], $tire->installed_odometer_km === null ? '—' : esc(number_format((float) $tire->installed_odometer_km, 2) . ' km')) ?>
                                    </dl>
                                </section>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php /* ----- Specification -------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('specification')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <div class="trs-plate">
                                <div>
                                    <p class="trs-plate-brand"><span><?= esc($tire->brand_name ?? '—') ?></span><?php if (($tire->brand_category ?? '') !== ''): ?><span class="trs-chip"><?= esc($tire->brand_category) ?></span><?php endif; ?></p>
                                    <h3 class="trs-plate-size"><?= esc($tire->tire_size ?: '—') ?></h3>
                                    <?php if (($tire->pattern ?? '') !== '' || ($tire->tube_type ?? '') !== ''): ?>
                                        <div class="trs-chips">
                                            <?php if (($tire->pattern ?? '') !== ''): ?><span class="trs-chip"><i class="fas fa-grip-lines-vertical" aria-hidden="true"></i><?= esc($tire->pattern) ?></span><?php endif; ?>
                                            <?php if (($tire->tube_type ?? '') !== ''): ?><span class="trs-chip"><i class="fas fa-ring" aria-hidden="true"></i><?= esc($tire->tube_type) ?></span><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($tire->ply_rating !== null && $tire->ply_rating !== ''): ?>
                                    <div class="trs-plate-ply"><strong><?= esc($tire->ply_rating) ?></strong><span><?= esc($labels['plyRatingCaption']) ?></span></div>
                                <?php endif; ?>
                            </div>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-circle-dot" aria-hidden="true"></i><h3><?= esc($labels['specTitle']) ?></h3></div>
                                <dl class="trs-grid trs-grid--4">
                                    <?= $field($labels['brandLabel'], $formatValue($tire->brand_name)) ?>
                                    <?= $field($labels['brandCategoryLabel'], $formatValue($tire->brand_category)) ?>
                                    <?= $field($labels['sizeLabel'], $formatValue($tire->tire_size)) ?>
                                    <?= $field($labels['plyLabel'], $tire->ply_rating === null ? '—' : esc($tire->ply_rating . ' PR')) ?>
                                    <?= $field($labels['patternLabel'], $formatValue($tire->pattern)) ?>
                                    <?= $field($labels['tubeLabel'], $formatValue($tire->tube_type)) ?>
                                    <?= $field($labels['specDescLabel'], $formatValue($tire->tire_type_description), 'is-wide') ?>
                                </dl>
                            </section>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-gauge-high" aria-hidden="true"></i><h3><?= esc($labels['limitsTitle']) ?></h3></div>
                                <dl class="trs-grid trs-grid--4">
                                    <?= $field($labels['pressureLabel'], $tire->effective_standard_pressure === null ? '—' : esc($tire->effective_standard_pressure . ' bar')) ?>
                                    <?= $field($labels['expectedLabel'], $tire->expected_distance_km === null ? '—' : esc(number_format((float) $tire->expected_distance_km) . ' km')) ?>
                                    <?= $field($labels['minTruckLabel'], $tire->effective_minimum_truck_tread_mm === null ? '—' : esc($tire->effective_minimum_truck_tread_mm . ' mm')) ?>
                                    <?= $field($labels['minTrailerLabel'], $tire->effective_minimum_trailer_tread_mm === null ? '—' : esc($tire->effective_minimum_trailer_tread_mm . ' mm')) ?>
                                </dl>
                            </section>

                            <section class="trs-section trs-section--wash">
                                <div class="trs-h"><i class="fas fa-boxes-stacked" aria-hidden="true"></i><h3><?= esc($labels['itemTitle']) ?></h3></div>
                                <dl class="trs-grid">
                                    <?= $field($labels['itemCodeLabel'], $formatValue($tire->item_code), 'is-mono') ?>
                                    <?= $field($labels['itemNameLabel'], $formatValue($tire->item_title)) ?>
                                    <?= $field($labels['itemCategoryLabel'], $formatValue($tire->item_category_name ?? $tire->category_type)) ?>
                                </dl>
                            </section>
                        </div>
                    </div>

                    <?php /* ----- Supplier and receipt -------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('receipt')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <section class="trs-section">
                                <div class="trs-party">
                                    <span class="trs-avatar" aria-hidden="true"><?= esc($supplierInitial) ?></span>
                                    <div>
                                        <h3 class="trs-party-name"><?= esc($tire->supplier_name ?? '—') ?></h3>
                                        <p class="trs-party-meta"><?= esc(trim(implode(' · ', array_filter([$tire->supplier_code ?? '', ! empty($tire->supplier_tin) ? 'TIN ' . $tire->supplier_tin : ''])))) ?></p>
                                    </div>
                                    <span class="tm-status-badge <?= isset($tire->supplier_is_active) && ! (bool) $tire->supplier_is_active ? 'red' : 'green' ?> ms-auto"><?= esc($supplierStatus ?? '—') ?></span>
                                </div>
                                <dl class="trs-grid trs-grid--2" style="margin-bottom: 14px">
                                    <?= $field(lang('Tire.supplierContactPerson'), $formatValue($tire->supplier_contact_person ?? null)) ?>
                                    <?= $field(lang('Tire.supplierAddress'), $supplierAddress !== '' ? esc($supplierAddress) : '—') ?>
                                </dl>
                                <div class="trs-contact">
                                    <?php if (! empty($tire->supplier_phone)): ?><div class="trs-contact-item"><i class="fas fa-phone" aria-hidden="true"></i><div><small><?= esc(lang('Tire.supplierPhone')) ?></small><strong><a class="text-reset text-decoration-none" href="tel:<?= esc(preg_replace('/[^\d+]/', '', (string) $tire->supplier_phone)) ?>"><?= esc($tire->supplier_phone) ?></a></strong></div></div><?php endif; ?>
                                    <?php if (! empty($tire->supplier_email)): ?><div class="trs-contact-item"><i class="fas fa-envelope" aria-hidden="true"></i><div><small><?= esc(lang('Tire.supplierEmail')) ?></small><strong><a class="text-reset text-decoration-none" href="mailto:<?= esc($tire->supplier_email) ?>"><?= esc($tire->supplier_email) ?></a></strong></div></div><?php endif; ?>
                                </div>
                            </section>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-receipt" aria-hidden="true"></i><h3><?= esc($labels['receiptTitle']) ?></h3></div>
                                <dl class="trs-grid">
                                    <?= $field($labels['sourceLabel'], $formatValue($tire->source_type)) ?>
                                    <?= $field($labels['referenceLabel'], $formatValue($tire->source_reference), 'is-mono') ?>
                                    <?= $field($labels['grItemLabel'], $formatValue($tire->goods_receiving_item_id), 'is-mono') ?>
                                    <?= $field($labels['manufactureLabel'], $formatValue($tire->manufacture_date)) ?>
                                    <?= $field($labels['purchaseDateLabel'], $formatValue($tire->purchase_date)) ?>
                                    <?= $field($labels['receivedLabel'], $formatValue($tire->received_date)) ?>
                                </dl>
                            </section>

                            <?php if ($tire->purchase_cost !== null): ?>
                                <section class="trs-section trs-section--wash">
                                    <dl class="trs-grid" style="--cols: 1">
                                        <div class="trs-field"><dt><?= esc($labels['costLabel']) ?></dt>
                                            <dd class="trs-cost"><strong><?= esc(number_format((float) $tire->purchase_cost, 2)) ?></strong><span>ETB</span></dd></div>
                                    </dl>
                                </section>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php /* ----- Measurements ----------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('measurement')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-ruler-horizontal" aria-hidden="true"></i><h3><?= esc($labels['tabMeasure']) ?></h3></div>
                                <div class="trs-measure">
                                    <div class="trs-gauge-wrap">
                                        <div class="trs-gauge <?= $treadPct === null ? 'is-empty' : esc($treadTone) ?>" style="--pct: <?= $treadPct === null ? '0' : esc($treadPct) ?>;" role="img" aria-label="<?= esc($labels['treadUsedLabel']) ?><?= $treadPct === null ? '' : ' ' . esc($treadPct) . '%' ?>">
                                            <div class="trs-gauge-in">
                                                <strong><?= $treadPct === null ? '—' : esc($treadPct) . '%' ?></strong>
                                                <span><?= esc($treadPct === null ? $labels['noReading'] : $labels['ofInitial']) ?></span>
                                            </div>
                                        </div>
                                        <div class="trs-gauge-caption">
                                            <span><?= esc($labels['latestTreadLabel']) ?></span>
                                            <strong><?= $tire->latest_tread_depth === null ? '—' : esc($tire->latest_tread_depth) . ' mm' ?></strong>
                                        </div>
                                        <?php if ($minTread !== null): ?><p class="trs-gauge-note"><?= esc($labels['minTreadNote']) ?>: <?= esc($minTread) ?> mm</p><?php endif; ?>
                                    </div>
                                    <dl class="trs-stats">
                                        <?= $field($labels['initialTreadLabel'], $tire->initial_tread_depth === null ? '—' : esc($tire->initial_tread_depth . ' mm')) ?>
                                        <?= $field($labels['latestPressureLabel'], $tire->latest_pressure_bar === null ? '—' : esc($tire->latest_pressure_bar . ' bar')) ?>
                                        <?= $field($labels['totalLifeLabel'], esc(number_format((float) $tire->total_life_km, 2) . ' km')) ?>
                                    </dl>
                                </div>
                                <?php if ($belowMinTread): ?><div class="trs-alert" role="alert"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i><?= esc(sprintf($labels['treadBelowMin'], $minTread)) ?></div><?php endif; ?>
                            </section>

                            <section class="trs-section">
                                <div class="trs-h"><i class="fas fa-comment-dots" aria-hidden="true"></i><h3><?= esc($labels['remarksLabel']) ?></h3></div>
                                <?php if ($tire->remarks): ?><p class="trs-remarks"><?= nl2br(esc($tire->remarks)) ?></p><?php else: ?><p class="trs-remarks is-empty"><?= esc($labels['noRemarks']) ?></p><?php endif; ?>
                            </section>
                        </div>
                    </div>

                    <?php /* ----- Current assignment ------------------------------ */ ?>
                    <?php if ($canViewAssignments): ?><div class="tab-pane fade" id="<?= esc($tabId('current-assignment')) ?>" role="tabpanel">
                        <?php if ($currentAssignment === null): ?>
                            <div class="trs-sheet"><div class="trs-empty">
                                <i class="fas fa-truck-moving" aria-hidden="true"></i>
                                <strong><?= esc($labels['notOnVehicle']) ?></strong>
                                <p><?= esc($t('notCurrentlyAssigned', 'This tire is not currently assigned to a vehicle position.')) ?></p>
                                <?php if (! empty($canAssignTire)): ?><button class="btn btn-primary rounded-pill px-4" type="button" hx-get="<?= url_to('tire-assignment-new') ?>?return=<?= rawurlencode(current_url()) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?>
                            </div></div>
                        <?php else: ?>
                            <div class="trs-sheet">
                                <section class="trs-section trs-section--hero">
                                    <div class="trs-assign-head">
                                        <span class="trs-plate-no"><?= esc($currentAssignment->plate_number ?? lang('Tire.sparePosition')) ?></span>
                                        <div class="trs-assign-pos">
                                            <span class="trs-pos-badge"><?= esc($currentAssignment->position_code) ?></span>
                                            <div><small><?= esc(lang('Tire.position')) ?></small><strong><?= esc(ucfirst($currentAssignment->axle_type ?? '') ?: '—') ?></strong></div>
                                        </div>
                                        <div class="trs-assign-actions">
                                            <a class="btn btn-sm btn-light rounded-pill px-3" href="<?= url_to('tire-assignment-show', $currentAssignment->hash_id) ?>"><?= esc(lang('Tire.viewAssignment')) ?></a>
                                            <?php if (! empty($canRemoveAssignment)): ?><button class="btn btn-sm btn-outline-warning rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-remove-modal', $currentAssignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button><?php endif; ?>
                                            <?php if (! empty($canReassignTire)): ?><button class="btn btn-sm btn-primary rounded-pill px-3" type="button" hx-get="<?= url_to('tire-assignment-reassign-modal', $currentAssignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.reassignTire')) ?></button><?php endif; ?>
                                        </div>
                                    </div>
                                </section>

                                <section class="trs-section">
                                    <div class="trs-h"><i class="fas fa-road" aria-hidden="true"></i><h3><?= esc($labels['distanceTitle']) ?></h3></div>
                                    <dl class="trs-grid trs-grid--4">
                                        <?= $field(lang('Tire.segmentKm'), esc(number_format((float) $currentAssignment->active_segment_km, 2) . ' km')) ?>
                                        <?= $field(lang('Tire.totalLife'), esc(number_format((float) $currentAssignment->display_total_life_km, 2) . ' km')) ?>
                                        <?= $field(lang('Tire.installedOdometer'), $currentAssignment->installed_odometer === null ? '—' : esc(number_format((float) $currentAssignment->installed_odometer, 2) . ' km')) ?>
                                        <?= $field(lang('Tire.currentOdometer'), $currentAssignment->current_odometer === null ? '—' : esc(number_format((float) $currentAssignment->current_odometer, 2) . ' km')) ?>
                                    </dl>
                                    <?php if ($lifePct !== null): ?>
                                        <div class="trs-meter <?= $usageTone($lifePct) ?>"><span style="width: <?= $lifePct ?>%"></span></div>
                                        <div class="trs-meter-legend"><span><?= $lifePct ?>% <?= esc($labels['ofExpectedLife']) ?></span><span><?= esc(number_format((float) $tire->expected_distance_km)) ?> km</span></div>
                                    <?php endif; ?>
                                </section>

                                <section class="trs-section trs-section--wash">
                                    <div class="trs-h"><i class="fas fa-screwdriver-wrench" aria-hidden="true"></i><h3><?= esc($labels['atInstallTitle']) ?></h3></div>
                                    <dl class="trs-grid trs-grid--4">
                                        <?= $field(lang('Tire.installedDate'), $formatValue($currentAssignment->installed_date)) ?>
                                        <?= $field(lang('Tire.pressureAtInstallation'), $currentAssignment->pressure_at_install === null ? '—' : esc($currentAssignment->pressure_at_install . ' bar')) ?>
                                        <?= $field(lang('Tire.treadAtInstallation'), $currentAssignment->tread_at_install === null ? '—' : esc($currentAssignment->tread_at_install . ' mm')) ?>
                                    </dl>
                                </section>
                            </div>
                        <?php endif; ?>
                    </div><?php endif; ?>

                    <?php /* ----- Assignment history ------------------------------- */ ?>
                    <?php if ($canViewAssignments): ?><div class="tab-pane fade" id="<?= esc($tabId('assignment-history')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <?php if ($assignmentHistory === []): ?>
                                <div class="trs-empty"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i><strong><?= esc($labels['tabAssignmentHistory']) ?></strong><p><?= esc($t('noAssignmentHistory', 'No assignment history has been recorded.')) ?></p></div>
                            <?php else: ?>
                                <section class="trs-section">
                                    <div class="trs-h trs-h--solo"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i><h3><?= esc($labels['tabAssignmentHistory']) ?></h3><span class="trs-h-aside trs-count"><?= esc($assignmentCountLabel) ?></span></div>
                                </section>
                                <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= esc(lang('Tire.assignmentNumber')) ?></th><th><?= esc(lang('Tire.vehicle')) ?></th><th><?= esc(lang('Tire.position')) ?></th><th>Driver</th><th><?= esc(lang('Tire.installedDate')) ?></th><th><?= esc(lang('Tire.removedDate')) ?></th><th><?= esc(lang('Tire.segmentKm')) ?></th><th><?= esc(lang('Tire.status')) ?></th></tr></thead><tbody>
                        <?php foreach ($assignmentHistory as $history): ?><tr><td><a href="<?= url_to('tire-assignment-show', $history->hash_id) ?>"><?= esc($history->assignment_number ?: 'TA-' . $history->id) ?></a></td><td><?= esc($history->plate_number ?? lang('Tire.sparePosition')) ?></td><td><?= esc($history->position_code) ?></td><td><?= esc($history->employee_id === null ? 'Not recorded' : (trim(($history->responsible_employee_code ?? '') . ' — ' . ($history->responsible_employee_name ?? ''), ' —') ?: 'Not recorded')) ?></td><td><?= esc($history->installed_date) ?></td><td><?= esc($history->removed_date ?: '—') ?></td><td><?= $history->segment_km === null ? '—' : esc(number_format((float) $history->segment_km, 2) . ' km') ?></td><td><span class="tm-status-badge <?= $history->status === 'ACTIVE' ? 'green' : 'gray' ?>"><?= esc($history->status) ?></span></td></tr><?php endforeach; ?>
                        </tbody></table></div>
                            <?php endif; ?>
                        </div>
                    </div><?php endif; ?>

                    <?php /* ----- Status history ---------------------------------- */ ?>
                    <div class="tab-pane fade" id="<?= esc($tabId('history')) ?>" role="tabpanel">
                        <div class="trs-sheet">
                            <?php if ($statusHistory === []): ?>
                                <div class="trs-empty"><i class="fas fa-diagram-project" aria-hidden="true"></i><strong><?= esc($labels['tabHistory']) ?></strong><p><?= esc($labels['noHistory']) ?></p></div>
                            <?php else: ?>
                                <section class="trs-section">
                                    <div class="trs-h"><i class="fas fa-diagram-project" aria-hidden="true"></i><h3><?= esc($labels['tabHistory']) ?></h3><span class="trs-h-aside trs-count"><?= esc($statusCountLabel) ?></span></div>
                                    <ol class="trs-timeline">
                                        <?php foreach ($statusHistory as $i => $change):
                                            $when = strtotime((string) $change->changed_at);
                                            $who = $systemUser($change->changed_by_name ?? null, $change->changed_by ?? null);
                                            $isCurrent = $i === 0 && $change->new_status === $tire->lifecycle_status;
                                        ?>
                                            <li class="trs-tl-item is-<?= esc($statusToneOf((string) $change->new_status)) ?>">
                                                <span class="trs-tl-dot" aria-hidden="true"></span>
                                                <div>
                                                    <div class="trs-tl-head">
                                                        <?php if (! empty($change->old_status)): ?>
                                                            <span class="tm-status-badge gray"><?= esc($statusLabel($change->old_status)) ?></span>
                                                            <i class="fas fa-arrow-right-long trs-tl-arrow" aria-hidden="true"></i>
                                                        <?php endif; ?>
                                                        <span class="tm-status-badge <?= esc($statusToneOf((string) $change->new_status)) ?>"><?= esc($statusLabel($change->new_status)) ?></span>
                                                        <?php if ($isCurrent): ?><span class="trs-now"><?= esc($labels['currentTag']) ?></span><?php endif; ?>
                                                        <time class="trs-tl-when" <?= $when ? 'datetime="' . esc(date(DATE_ATOM, $when)) . '"' : '' ?> title="<?= esc($change->changed_at) ?>"><?php if ($when): ?><strong><?= esc(date('M j, Y', $when)) ?></strong> · <?= esc(date('H:i', $when)) ?><?php else: ?><?= esc($change->changed_at) ?><?php endif; ?></time>
                                                    </div>
                                                    <div class="trs-tl-by"><span class="trs-tl-avatar" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($who, 0, 1))) ?></span><?= esc($who) ?></div>
                                                    <?php if ($change->reason): ?><p class="trs-tl-reason"><?= esc($change->reason) ?></p><?php endif; ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ol>
                                </section>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php /* ----- Tire activity log ----------------------------- */ ?>
                    <?php if ($canViewTireActivity): ?><div class="tab-pane fade" id="<?= esc($tabId('activity')) ?>" role="tabpanel">
                        <div class="trs-sheet"><?= view('App\\Modules\\Tire\\Views\\tire_master\\_activity_log', [
                            'activityHistory' => $activityHistory,
                            'activityTireHashId' => $activityTireHashId,
                            'canCommentActivity' => $canCommentActivity,
                        ]) ?></div>
                    </div><?php endif; ?>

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
                            <strong><?php if ($isInstalled): ?><?= esc(trim(implode(' · ', array_filter([$tire->current_vehicle_plate_number ?? '', $tire->current_position_position_code ?? ''])), ' ·') ?: '—') ?><?php else: ?><?= esc($locationText) ?><?php endif; ?></strong>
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
            <?php if ($canViewTireActivity): ?><section class="tm-spec-card" aria-labelledby="tmd-activity-title">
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
                                        <strong><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $activityMini->action_type)))) ?></strong>
                                        <time datetime="<?= esc(date(DATE_ATOM, strtotime((string) $activityMini->changed_at))) ?>" title="<?= esc($activityMini->changed_at) ?>"><?= esc($relTimeForMini((string) $activityMini->changed_at)) ?></time>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section><?php endif; ?>
        </aside>
    </div>
    <div id="modals-container"></div>
</main>

<?php $this->section('scripts') ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script>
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
            tooltip?.setContent?.({ '.tooltip-inner': <?= json_encode($labels['copied']) ?> });
            window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (icon && original) icon.className = original;
                tooltip?.setContent?.({ '.tooltip-inner': button.dataset.bsTitle ?? <?= json_encode($labels['copy']) ?> });
            }, 1600);
        });
    });

    /* Tooltips ----------------------------------------------------------- */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new window.bootstrap.Tooltip(el, { trigger: 'hover focus', container: 'body', customClass: 'tmf-tooltip' });
        });
    }

    /* Deep-linkable detail tabs. */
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
                /* Keep the active tab visible when the bar scrolls on small screens. */
                trigger.scrollIntoView({ block: 'nearest', inline: 'center' });
            });
        });
        window.addEventListener('hashchange', showFromHash);
        showFromHash();
    }

    /* Interactive aside rows: any [data-target-tab] opens a tab through the
       real tablist trigger (Bootstrap's Tab API needs it inside the nav). */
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

    document.body.addEventListener('htmx:afterSwap', (event) => {
        if (event.detail?.target?.id !== 'modals-container') return;
        const modal = document.querySelector('#modals-container #modal');
        if (!modal) return;
        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.querySelector('#modal-backdrop')?.classList.add('show');
        });
    });
    document.body.addEventListener('htmx:beforeSwap', (event) => {
        if (event.detail.xhr.status === 422 && event.detail.target?.id === 'modal-response') event.detail.shouldSwap = true;
    });
    document.body.addEventListener('htmx:afterRequest', (event) => {
        const token = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');
        if (token) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input) => { input.value = token; });
    });

    /* Scroll-reveal for the hero, tab surface and aside cards, plus the aside meter fill.
       Reduced-motion safe. The tab sheets themselves are not animated. */
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced && window.IntersectionObserver) {
        document.documentElement.classList.add('tmd-fx');
        const revealables = document.querySelectorAll('.tmd-hero, .tmd-tabs-surface, .tmd-aside .tm-spec-card');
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
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script>
<?php $this->endSection() ?>
<?php $this->endSection() ?>
