<?php
$inspection = $inspection ?? null;
$request = $request ?? (object) [];
$requestNumber = trim((string) ($request->request_number ?? '')) ?: 'Request';
$inspectionNumber = trim((string) ($inspection->inspection_number ?? ''));
$status = strtoupper((string) ($inspection->status ?? 'NOT_STARTED'));
$statusLabel = $status === 'NOT_STARTED' ? 'Not started' : ucwords(strtolower(str_replace('_', ' ', $status)));
$statusTone = match ($status) {
    'APPROVED', 'COMPLETED', 'VERIFIED' => 'green',
    'INSPECTED', 'SUBMITTED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL' => 'blue',
    'PENDING', 'DRAFT', 'RETURNED_FOR_REWORK', 'NOT_STARTED' => 'amber',
    'REJECTED' => 'red',
    default => 'gray',
};
$priority = strtoupper((string) ($request->priority ?? 'MEDIUM'));
$priorityTone = in_array($priority, ['HIGH', 'EMERGENCY', 'CRITICAL'], true) ? 'red' : ($priority === 'MEDIUM' ? 'amber' : 'blue');
$position = trim((string) ($request->position_code ?? $inspection->position_code ?? '')) ?: '—';
$snapshotSerial = $inspection !== null ? (string) ($inspection->history['snapshot_serial_no'] ?? '') : '';
$serial = trim($snapshotSerial !== '' ? $snapshotSerial : (string) ($request->serial_no ?? '')) ?: 'Empty position';
$requestType = ucwords(strtolower(str_replace('_', ' ', (string) ($request->request_type ?? 'Tire inspection'))));
$complaint = trim((string) (($request->problem_description ?? '') ?: ($request->reason ?? '')));
$symptoms = trim((string) ($request->reported_symptoms ?? ''));
$findingLabels = [
    'SAFE_TO_RUN' => 'Safe to run',
    'MONITOR' => 'Monitor',
    'REPAIR_REQUIRED' => 'Repair required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'NO_FAULT_FOUND' => 'No fault found',
];
$recommendationLabels = [
    'SAFE_TO_RUN' => 'Safe to run',
    'MONITOR' => 'Monitor',
    'REPAIR' => 'Repair required',
    'REPAIR_REQUIRED' => 'Repair required',
    'REPLACE' => 'Replacement required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'ROTATE_TO_TRAILER' => 'Rotate to trailer',
    'NO_FAULT_FOUND' => 'No fault found',
];
$finding = strtoupper((string) ($inspection->inspector_finding ?? ''));
$recommendation = strtoupper((string) ($inspection->system_recommendation ?? ''));
$inspectionDate = $inspection->inspection_date ?? $request->request_date ?? null;
$formatDate = static function ($value): string {
    if ($value === null || $value === '') return '—';
    $timestamp = strtotime((string) $value);
    return $timestamp === false ? (string) $value : date('d M Y', $timestamp);
};
$formatReading = static fn ($value, string $unit): string => $value === null || $value === ''
    ? '—'
    : number_format((float) $value, 2) . ' ' . $unit;
$hasReadings = $inspection !== null && ($inspection->pressure_bar !== null || $inspection->tread_depth_mm !== null || $finding !== '' || $recommendation !== '');
$showUrl = $showUrl ?? null;
$showLabel = (string) ($showLabel ?? 'Show');
?>
<div class="modal-backdrop fade show ti-inspection-qv-backdrop" data-ti-inspection-qv-close aria-hidden="true"></div>
<div class="modal fade show d-block ti-inspection-qv" id="ti-inspection-quick-view" tabindex="-1" role="dialog" aria-modal="true" aria-hidden="false" aria-labelledby="ti-inspection-qv-title">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content ti-inspection-qv-card">
            <header class="ti-inspection-qv-head">
                <span class="ti-inspection-qv-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                <div class="ti-inspection-qv-heading">
                    <span class="ti-inspection-qv-eyebrow">TIRE INSPECTION</span>
                    <h2 id="ti-inspection-qv-title"><?= esc($inspectionNumber !== '' ? $inspectionNumber : $requestNumber) ?></h2>
                    <p><?= esc($request->vehicle_plate ?? 'Vehicle not recorded') ?> · <?= esc($position) ?> · <?= esc($formatDate($inspectionDate)) ?></p>
                </div>
                <div class="ti-inspection-qv-head-actions">
                    <span class="tm-status-badge <?= esc($statusTone) ?>"><?= esc($statusLabel) ?></span>
                    <button class="btn-close" type="button" aria-label="Close quick view" data-ti-inspection-qv-close></button>
                </div>
            </header>

            <div class="ti-inspection-qv-body">
                <section class="ti-inspection-qv-grid" aria-label="Inspection summary">
                    <article><small>Request type</small><span><?= esc($requestType) ?></span></article>
                    <article><small>Tire position</small><span><?= esc($position) ?></span></article>
                    <article><small>Tire</small><span><?= esc($serial) ?></span></article>
                    <article><small>Priority</small><span><span class="tm-status-badge <?= esc($priorityTone) ?>"><?= esc(ucfirst(strtolower($priority))) ?></span></span></article>
                </section>

                <?php if ($inspection !== null): ?>
                    <section class="ti-inspection-qv-readings" aria-label="Inspection readings">
                        <div class="ti-inspection-qv-section-heading"><span class="ti-inspection-qv-eyebrow">INSPECTION FINDINGS</span>
                            <?php if (! empty($inspection->safety_fail)): ?><span class="tm-status-badge red">Safety fail</span><?php endif; ?>
                        </div>
                        <?php if ($hasReadings): ?>
                            <div class="ti-inspection-qv-reading-grid">
                                <article><small>Pressure</small><span><?= esc($formatReading($inspection->pressure_bar, 'bar')) ?></span></article>
                                <article><small>Tread depth</small><span><?= esc($formatReading($inspection->tread_depth_mm, 'mm')) ?></span></article>
                                <article><small>Inspector finding</small><span><?= esc($findingLabels[$finding] ?? ($finding !== '' ? ucwords(strtolower(str_replace('_', ' ', $finding))) : 'Not recorded')) ?></span></article>
                                <article><small>Recommendation</small><span><?= esc($recommendationLabels[$recommendation] ?? ($recommendation !== '' ? ucwords(strtolower(str_replace('_', ' ', $recommendation))) : 'Pending')) ?></span></article>
                            </div>
                        <?php else: ?>
                            <p class="ti-inspection-qv-empty-reading">No inspection readings have been recorded yet.</p>
                        <?php endif; ?>
                    </section>
                <?php else: ?>
                    <section class="ti-inspection-qv-readings ti-inspection-qv-not-started">
                        <span class="ti-inspection-qv-eyebrow">INSPECTION FINDINGS</span>
                        <p>Inspection has not been recorded yet.</p>
                    </section>
                <?php endif; ?>

                <?php if ($symptoms !== '' || $complaint !== ''): ?>
                    <section class="ti-inspection-qv-complaint">
                        <span class="ti-inspection-qv-eyebrow">DRIVER REPORT</span>
                        <?php if ($symptoms !== ''): ?><h3><?= esc($symptoms) ?></h3><?php endif; ?>
                        <?php if ($complaint !== ''): ?><p><?= nl2br(esc($complaint)) ?></p><?php endif; ?>
                    </section>
                <?php endif; ?>
            </div>

            <footer class="erp-modal__foot ti-inspection-qv-footer">
                <?php if ($showUrl !== null): ?>
                    <a class="erp-modal__btn erp-modal__btn--ghost ti-inspection-qv-show" href="<?= esc($showUrl) ?>"><?= esc($showLabel) ?></a>
                <?php endif; ?>
                <button type="button" class="erp-modal__btn erp-modal__btn--ghost" data-ti-inspection-qv-close><?= esc(lang('Tire.cancel')) ?></button>
            </footer>
        </div>
    </div>
</div>
