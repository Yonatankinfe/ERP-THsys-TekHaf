<?php
$statusTone = match ((string) ($tire->lifecycle_status ?? '')) {
    'AVAILABLE', 'IN_STOCK', 'USABLE_STORE' => 'green',
    'IN_USE', 'ISSUED', 'INSTALLED' => 'blue',
    'UNDER_REPAIR', 'DRAFT' => 'amber',
    'SCRAP', 'LOST' => 'red',
    default => 'gray',
};
$conditionTone = match ((string) ($tire->condition_status ?? '')) {
    'NEW' => 'green',
    'USED_USABLE' => 'blue',
    'REPAIRABLE' => 'amber',
    'SCRAP' => 'red',
    default => 'gray',
};
$statusLabels = [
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
    $tire->tire_size ?? null,
    isset($tire->ply_rating) && $tire->ply_rating !== '' ? $tire->ply_rating . ' PR' : null,
    $tire->pattern ?? null,
])), ' ·');
$storeLocation = trim(implode(' · ', array_filter([
    $tire->warehouse_name ?? null,
    $tire->warehouse_location_name ?? null,
])), ' ·');
$assignment = trim(implode(' · ', array_filter([
    $tire->current_vehicle_plate_number ?? null,
    $tire->current_position_position_code ?? null,
])), ' ·');
$formatValue = static fn ($value): string => ($value === null || $value === '') ? '—' : esc((string) $value);
$totalLife = $tire->total_life_km ?? null;
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true" onclick="closeTireAssignmentModal()"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tireQuickViewTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content ta-modal">
            <header class="modal-header">
                <div>
                    <span class="ta-eyebrow"><?= esc(lang('Tire.tireDetails')) ?></span>
                    <h2 class="modal-title" id="tireQuickViewTitle"><?= esc($tire->serial_no) ?></h2>
                    <p><?= esc(trim(($tire->brand_name ?? '') . ($specification !== '' ? ' · ' . $specification : ''), ' ·') ?: lang('Tire.noValue')) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($statusLabels[$tire->lifecycle_status] ?? ucwords(strtolower(str_replace('_', ' ', (string) $tire->lifecycle_status)))) ?></span>
                        <span class="tm-status-badge <?= esc($conditionTone) ?>"><?= esc($conditionLabels[$tire->condition_status] ?? ucwords(strtolower(str_replace('_', ' ', (string) $tire->condition_status)))) ?></span>
                        <?php if (! empty($tire->long_storage_flag)): ?><span class="tm-status-badge amber"><?= esc(lang('Tire.longStored')) ?></span><?php endif; ?>
                    </div>
                </div>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button>
            </header>
            <div class="modal-body">
                <div class="ta-detail-grid">
                    <div><small><?= esc(lang('Tire.barcode')) ?></small><strong><?= $formatValue($tire->barcode ?? null) ?></strong></div>
                    <div><small><?= esc(lang('Tire.inventoryItem')) ?></small><strong><?= esc(trim(($tire->item_code ?? '') . ' · ' . ($tire->item_title ?? ''), ' ·') ?: '—') ?></strong></div>
                    <div><small><?= esc(lang('Tire.currentAssignment')) ?></small><strong><?= esc($assignment !== '' ? $assignment : '—') ?></strong></div>
                    <div><small><?= esc(lang('Tire.storeLocation')) ?></small><strong><?= esc($storeLocation !== '' ? $storeLocation : lang('Tire.noLocation')) ?></strong></div>
                    <div><small><?= esc(lang('Tire.supplier')) ?></small><strong><?= $formatValue($tire->supplier_name ?? null) ?></strong></div>
                    <div><small><?= esc(lang('Tire.receivedDate')) ?></small><strong><?= $formatValue($tire->received_date ?? null) ?></strong></div>
                    <div><small><?= esc(lang('Tire.latestTreadDepth')) ?></small><strong><?= $tire->latest_tread_depth === null ? '—' : esc($tire->latest_tread_depth . ' mm') ?></strong></div>
                    <div><small><?= esc(lang('Tire.latestPressure')) ?></small><strong><?= $tire->latest_pressure_bar === null ? '—' : esc($tire->latest_pressure_bar . ' bar') ?></strong></div>
                    <div><small><?= esc(lang('Tire.totalLife')) ?></small><strong><?= $totalLife === null ? '—' : esc(number_format((float) $totalLife, 2) . ' km') ?></strong></div>
                    <div><small><?= esc(lang('Tire.recordStatus')) ?></small><strong><?= esc(! empty($tire->is_active) ? lang('Tire.active') : lang('Tire.inactive')) ?></strong></div>
                </div>
            </div>
            <footer class="modal-footer d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-light rounded-pill" onclick="closeTireAssignmentModal()">
                    <?= esc(lang('Tire.close')) ?>
                </button>
                <a class="btn btn-outline-primary rounded-pill" href="<?= url_to('tire-master-show', $tire->hash_id) ?>">
                    <?= esc(lang('Tire.show')) ?>
                </a>
                <?php if ($canEdit): ?>
                    <a class="btn btn-primary rounded-pill" href="<?= url_to('tire-master-edit', $tire->hash_id) ?>">
                        <?= esc(lang('Tire.edit')) ?>
                    </a>
                <?php endif; ?>
            </footer>
        </div>
    </div>
</div>
