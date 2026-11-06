<?php
$activityCount = count($activityHistory ?? []);
$activityFieldLabelForLog = static fn (?string $field): string => match ($field) {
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
    default => $field === null ? '—' : ucwords(str_replace('_', ' ', $field)),
};
$activityToneForLog = static fn (string $action): string => match ($action) {
    'tire_created', 'comment_added' => 'success',
    'status_changed', 'store_location_changed', 'condition_changed', 'tire_assigned_to_vehicle' => 'primary',
    'tire_scrapped', 'tire_removed', 'tire_removed_from_vehicle', 'comment_removed' => 'danger',
    default => 'secondary',
};
$activityIconForLog = static fn (string $action): string => match ($action) {
    'tire_created' => 'fa-circle-plus',
    'status_changed', 'tire_scrapped' => 'fa-arrows-rotate',
    'store_location_changed' => 'fa-location-dot',
    'condition_changed' => 'fa-circle-check',
    'tire_assigned_to_vehicle', 'tire_removed_from_vehicle', 'tire_vehicle_changed' => 'fa-truck-moving',
    'comment_added', 'comment_updated', 'comment_removed' => 'fa-comment-dots',
    'tire_deactivated', 'tire_removed' => 'fa-box-archive',
    default => 'fa-pen',
};
?>
<section class="tm-panel tm-panel--wide tma-panel" aria-labelledby="tire-activity-title">
    <header class="tm-panel-head">
        <span class="tm-panel-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
        <h2 class="bsc-headline mb-0" id="tire-activity-title"><?= esc(lang('Tire.tireActivity')) ?></h2>
        <span class="badge badge-subtle theme-primary rounded-pill ms-auto"><?= number_format($activityCount) ?> <?= esc(lang($activityCount === 1 ? 'Tire.activityEntry' : 'Tire.activityEntries')) ?></span>
    </header>
    <div class="tm-panel-body">
        <?php if ($activityCount === 0): ?>
            <div class="tma-empty">
                <span class="tma-empty-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
                <div><strong><?= esc(lang('Tire.noTireActivity')) ?></strong><small><?= esc(lang('Tire.activityLogHint')) ?></small></div>
            </div>
        <?php else: ?>
            <div class="table-responsive tma-table-wrap">
                <table class="table align-middle mb-0 tma-table">
                    <thead>
                        <tr>
                            <th><?= esc(lang('Tire.activityAction')) ?></th>
                            <th><?= esc(lang('Tire.activityChange')) ?></th>
                            <th><?= esc(lang('Tire.activityComment')) ?></th>
                            <th><?= esc(lang('Tire.activityUpdatedBy')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($activityHistory as $activity): ?>
                        <?php
                        $activityAction = ucwords(str_replace('_', ' ', (string) $activity->action_type));
                        $changedBy = ($activity->changed_by_name ?? '') !== ''
                            ? (string) $activity->changed_by_name
                            : (($activity->changed_by ?? null) !== null ? 'User #' . (int) $activity->changed_by : lang('Tire.systemLabel'));
                        ?>
                        <tr>
                            <td>
                                <div class="tma-action">
                                    <span class="tma-action-icon is-<?= esc($activityToneForLog((string) $activity->action_type)) ?>"><i class="fas <?= esc($activityIconForLog((string) $activity->action_type)) ?>" aria-hidden="true"></i></span>
                                    <span><strong><?= esc($activityAction) ?></strong><small><?= esc($activityFieldLabelForLog($activity->field_changed ?? null)) ?></small></span>
                                </div>
                            </td>
                            <td>
                                <div class="tma-change">
                                    <span class="tma-old-value"><?= $activity->old_value !== null && $activity->old_value !== '' ? esc($activity->old_value) : '—' ?></span>
                                    <i class="fas fa-arrow-right-long" aria-hidden="true"></i>
                                    <strong><?= $activity->new_value !== null && $activity->new_value !== '' ? esc($activity->new_value) : '—' ?></strong>
                                </div>
                            </td>
                            <td><span class="tma-comment"><?= $activity->comment !== null && $activity->comment !== '' ? nl2br(esc($activity->comment)) : '—' ?></span></td>
                            <td>
                                <div class="tma-user"><strong><?= esc($changedBy) ?></strong><time datetime="<?= esc(date(DATE_ATOM, strtotime($activity->changed_at))) ?>"><?= esc(date('M j, Y · H:i', strtotime($activity->changed_at))) ?></time></div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
