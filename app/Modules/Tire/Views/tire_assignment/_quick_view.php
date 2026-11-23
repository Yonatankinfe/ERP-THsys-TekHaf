<?php
$active = $assignment->status === 'ACTIVE';
$lifecycle = (string) ($assignment->lifecycle_status ?? '');
$condition = (string) ($assignment->condition_status ?? '');
$lifecycleTone = match ($lifecycle) {
    'AVAILABLE', 'IN_STOCK', 'USABLE_STORE' => 'is-active',
    'IN_USE', 'ISSUED', 'INSTALLED' => 'is-info',
    'UNDER_REPAIR', 'DRAFT' => 'is-warning',
    'SCRAP', 'LOST' => 'is-danger',
    default => 'is-neutral',
};
$conditionTone = match ($condition) {
    'NEW' => 'is-active',
    'USED_USABLE' => 'is-info',
    'REPAIRABLE' => 'is-warning',
    'SCRAP' => 'is-danger',
    default => 'is-neutral',
};
$lifecycleLabels = [
    'DRAFT' => lang('Tire.statusDraft'),
    'AVAILABLE' => lang('Tire.statusAvailable'),
    'IN_USE' => lang('Tire.statusInUse'),
    'IN_STOCK' => lang('Tire.statusInStock'),
    'ISSUED' => lang('Tire.statusIssued'),
    'INSTALLED' => lang('Tire.statusInstalled'),
    'UNDER_REPAIR' => lang('Tire.statusUnderRepair'),
    'USABLE_STORE' => lang('Tire.statusUsableStore'),
    'SCRAP' => lang('Tire.statusScrap'),
    'LOST' => lang('Tire.statusLost'),
];
$conditionLabels = [
    'NEW' => lang('Tire.conditionNew'),
    'USED_USABLE' => lang('Tire.conditionUsed'),
    'REPAIRABLE' => lang('Tire.conditionRepairable'),
    'SCRAP' => lang('Tire.conditionScrap'),
];
$specification = trim(implode(' · ', array_filter([
    $assignment->brand_name ?? null,
    $assignment->tire_size ?? null,
    isset($assignment->ply_rating) && $assignment->ply_rating !== '' ? $assignment->ply_rating . ' PR' : null,
    $assignment->pattern ?? null,
])));
$value = static fn ($item): string => $item === null || $item === '' ? '—' : (string) $item;
$driverCode = (string) ($assignment->responsible_employee_code ?? '');
$driverName = (string) ($assignment->responsible_employee_name ?? '');
$driverLabel = $assignment->employee_id === null ? 'Not recorded' : (($driverCode === '' || $driverCode === 'Not recorded') ? ($driverName !== '' ? $driverName : 'Not recorded') : ($driverName === '' || $driverName === 'Not recorded' ? $driverCode : $driverCode . ' — ' . $driverName));
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true" onclick="closeTireAssignmentModal()"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="assignmentQuickViewTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content ta-modal">
            <header class="modal-header">
                <div>
                    <span class="ta-eyebrow"><?= esc(lang('Tire.tireAssignment')) ?></span>
                    <h2 class="modal-title" id="assignmentQuickViewTitle"><?= esc($assignment->assignment_number ?: 'TA-' . $assignment->id) ?></h2>
                    <p><?= esc(trim($assignment->serial_no . ' · ' . ($assignment->plate_number ?? lang('Tire.sparePosition')) . ' · ' . ($assignment->position_code ?? '—'), ' ·')) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="ta-status-badge <?= $active ? 'is-active' : 'is-closed' ?>"><?= esc($active ? lang('Tire.active') : lang('Tire.closed')) ?></span>
                        <span class="ta-status-badge <?= esc($lifecycleTone) ?>"><?= esc($lifecycleLabels[$lifecycle] ?? ($lifecycle !== '' ? ucwords(strtolower(str_replace('_', ' ', $lifecycle))) : lang('Tire.noValue'))) ?></span>
                        <span class="ta-status-badge <?= esc($conditionTone) ?>"><?= esc($conditionLabels[$condition] ?? ($condition !== '' ? ucwords(strtolower(str_replace('_', ' ', $condition))) : lang('Tire.noValue'))) ?></span>
                        <?php if (! empty($assignment->long_storage_flag)): ?><span class="ta-status-badge is-warning"><?= esc(lang('Tire.longStored')) ?></span><?php endif; ?>
                    </div>
                </div>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button>
            </header>
            <div class="modal-body">
                <p class="ta-quick-view-spec"><?= esc($specification ?: lang('Tire.noValue')) ?></p>
                <div class="ta-detail-grid">
                    <div><small><?= esc(lang('Tire.vehicle')) ?></small><strong><?= esc($value($assignment->plate_number ?? null)) ?><?= ! empty($assignment->vehicle_brand) || ! empty($assignment->vehicle_model) ? ' · ' . esc(trim(($assignment->vehicle_brand ?? '') . ' ' . ($assignment->vehicle_model ?? ''))) : '' ?></strong></div>
                    <div><small><?= esc(lang('Tire.position')) ?></small><strong><?= esc(trim(($assignment->position_code ?? '—') . ' · ' . ucfirst($assignment->axle_type ?? '') . ' · ' . ucfirst($assignment->side ?? ''), ' ·')) ?></strong></div>
                    <div><small><?= esc(lang('Tire.installedDate')) ?></small><strong><?= esc($value($assignment->installed_date ?? null)) ?></strong></div>
                    <div><small><?= esc(lang('Tire.installedOdometer')) ?></small><strong><?= $assignment->installed_odometer === null ? '—' : esc(number_format((float) $assignment->installed_odometer, 2) . ' km') ?></strong></div>
                    <div><small><?= esc(lang('Tire.removedDate')) ?></small><strong><?= esc($value($assignment->removed_date ?? null)) ?></strong></div>
                    <div><small><?= esc(lang('Tire.removedOdometer')) ?></small><strong><?= $assignment->removed_odometer === null ? '—' : esc(number_format((float) $assignment->removed_odometer, 2) . ' km') ?></strong></div>
                    <div><small><?= esc(lang('Tire.segmentKm')) ?></small><strong><?= $assignment->status === 'ACTIVE' ? esc(number_format((float) ($assignment->active_segment_km ?? 0), 2) . ' km') : ($assignment->segment_km === null ? '—' : esc(number_format((float) $assignment->segment_km, 2) . ' km')) ?></strong></div>
                    <div><small><?= esc(lang('Tire.assignmentReason')) ?></small><strong><?= esc($value($assignment->assignment_reason ?? null)) ?></strong></div>
                    <div><small><?= esc(lang('Tire.assignedBy')) ?></small><strong><?= esc($value($assignment->assigned_by_name ?? null)) ?></strong></div>
                    <div><small><?= esc(lang('Tire.removedBy')) ?></small><strong><?= esc($value($assignment->removed_by_name ?? null)) ?></strong></div>
                    <div><small>Responsible employee</small><strong><?= esc($driverLabel) ?></strong></div>
                    <div><small>Driver source</small><strong><?= esc($assignment->employee_source ?: 'Not recorded') ?><?= ! empty($assignment->employee_override_reason) ? ' · ' . esc($assignment->employee_override_reason) : '' ?></strong></div>
                    <?php if (! empty($assignment->removal_reason)): ?><div class="ta-detail-wide"><small><?= esc(lang('Tire.removalReason')) ?></small><strong><?= nl2br(esc($assignment->removal_reason)) ?></strong></div><?php endif; ?>
                </div>
            </div>
            <footer class="modal-footer d-flex flex-wrap justify-content-end gap-2">
                <button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()"><?= esc(lang('Tire.close')) ?></button>
                <?php if ($canViewTire): ?><a class="btn btn-outline-primary rounded-pill" href="<?= url_to('tire-master-show', $assignment->tire_hash_id) ?>"><?= esc(lang('Tire.viewTire')) ?></a><?php endif; ?>
                <?php if ($canViewVehicleCard && $assignment->vehicle_id !== null && ! empty($assignment->vehicle_hash_id)): ?><a class="btn btn-outline-primary rounded-pill" href="<?= url_to('tire-vehicle-card-show', $assignment->vehicle_hash_id) ?>"><?= esc(lang('Tire.vehicleTireCard')) ?></a><?php endif; ?>
                <?php if ($canViewAssignment): ?><a class="btn btn-primary rounded-pill" href="<?= url_to('tire-assignment-show', $assignment->hash_id) ?>"><?= esc(lang('Tire.view')) ?></a><?php endif; ?>
            </footer>
        </div>
    </div>
</div>
