<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$successMessage = session()->getFlashdata('message');
$pageError = session()->getFlashdata('error');
$hash = rawurlencode((string) $request->hash_id);
$inspectionResultLabel = $inspectionResults[$request->inspection_result ?? ''] ?? null;
$backLabel = ! empty($isFinalReviewer)
    ? 'Back to final approval queue'
    : ($isInspector ? 'Back to inspection queue' : 'Back to My Requests');

$statusLabel = \App\Modules\Tire\Constants\TireRequestStatus::label($status);
$statusBadge = \App\Modules\Tire\Constants\TireRequestStatus::badgeClass($status);
$priority = strtoupper((string) ($request->priority ?? 'MEDIUM'));
$priorityTone = match ($priority) {
    'LOW' => 'low',
    'HIGH' => 'high',
    'EMERGENCY' => 'emergency',
    default => 'medium',
};
$requestType = ucwords(strtolower(str_replace('_', ' ', (string) ($request->request_type ?? '—'))));
$vehicleType = ucwords(str_replace('_', ' ', (string) ($request->vehicle_type ?? '')));
$vehicleName = trim((string) ($request->vehicle_brand ?? '') . ' ' . (string) ($request->vehicle_model ?? ''));
$currentOdometer = $request->current_odometer === null ? '—' : number_format((float) $request->current_odometer, 2) . ' km';

$stepperStatus = match ($status) {
    'SUBMITTED', 'REQUESTED' => 'pending',
    'PENDING_APPROVAL' => 'pending_final_approval',
    default => strtolower($status),
};
$isAwaitingProcurement = $status === 'AWAITING_PROCUREMENT';
$actor = auth()->user();
$actorInitials = strtoupper(
    substr((string) ($actor->first_name ?? ''), 0, 1) . substr((string) ($actor->last_name ?? ''), 0, 1)
);
if ($actorInitials === '') {
    $actorInitials = 'ME';
}
$isCancelled = $status === 'CANCELLED';
$isRejected = $status === 'REJECTED';
$hasTire = ! ($request->snapshot_installed_date === null && $request->snapshot_brand === null && $request->tire_id === null);
$historyPending = $request->snapshot_installed_date === null && $status === 'DRAFT';

// Inspection & Decision review data
$isInspected = ! empty($request->inspected_at) || ! empty($request->inspection_result);
$inspectorName = $request->inspected_by_name ?: ($request->inspected_by ? 'User #' . $request->inspected_by : null);
$inspectedAt = $request->inspected_at;
$pressure = $request->inspected_pressure;
$tread = $request->inspected_tread;
$notes = $request->inspection_notes;
$inspectionSafetyFail = (int) ($inspection->safety_fail ?? $request->safety_fail ?? 0) === 1;

$isVerified = ! empty($request->verified_at) || ! empty($request->verified_by);
$isNoActionCompleted = $status === 'COMPLETED'
    && strtoupper((string) ($request->inspection_result ?? '')) === 'NO_FAULT_FOUND'
    && empty($request->selected_source)
    && empty($request->work_order_id);
$supervisorName = $request->verified_by_name ?: ($request->verified_by ? 'User #' . $request->verified_by : null);
$verifiedAt = $request->verified_at;

$isApproved = ! empty($request->approved_at) || ! empty($request->approved_by);
$approverName = $request->approved_by_name ?: ($request->approved_by ? 'User #' . $request->approved_by : null);
$approvedAt = $request->approved_at;
$source = $request->selected_source;
$workOrder = $request->work_order_id;
$decisionReason = $request->decision_reason ?? $request->cancel_reason;

$findingTone = match ((string) ($request->inspection_result ?? '')) {
    'SAFE_TO_RUN', 'NO_FAULT_FOUND' => 'success',
    'MONITOR' => 'warning',
    'REPAIR_REQUIRED' => 'danger',
    'REPLACEMENT_REQUIRED' => 'danger',
    default => 'secondary',
};

$findingIcon = match ((string) ($request->inspection_result ?? '')) {
    'SAFE_TO_RUN', 'NO_FAULT_FOUND' => 'fa-circle-check',
    'MONITOR' => 'fa-triangle-exclamation',
    'REPAIR_REQUIRED' => 'fa-wrench',
    'REPLACEMENT_REQUIRED' => 'fa-rotate',
    default => 'fa-clipboard-check',
};
$systemRecommendationRaw = strtoupper((string) (($inspection->system_recommendation ?? null) ?: ($request->system_recommendation ?? '')));
$systemRecommendationLabels = [
    'SAFE_TO_RUN' => 'Safe to run',
    'NO_FAULT_FOUND' => 'No fault found',
    'MONITOR' => 'Monitor condition',
    'REPAIR' => 'Repair required',
    'REPAIR_REQUIRED' => 'Repair required',
    'REPLACE' => 'Replacement required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'ROTATE_TO_TRAILER' => 'Rotate to trailer',
];
$systemRecommendationLabel = $systemRecommendationLabels[$systemRecommendationRaw]
    ?? ($systemRecommendationRaw !== '' ? ucwords(strtolower(str_replace('_', ' ', $systemRecommendationRaw))) : 'Recommendation pending');
$systemRecommendationReason = (string) (($inspection->recommendation_reason ?? null) ?: ($request->recommendation_reason ?? ''));
$inspectionSeverity = strtoupper((string) (($inspection->severity ?? null) ?: ($request->severity ?? '')));
$inspectionSeverityTone = match ($inspectionSeverity) {
    'CRITICAL', 'HIGH' => 'danger',
    'MEDIUM' => 'warning',
    'LOW' => 'success',
    default => 'neutral',
};
$inspectionBoardTone = $isCancelled || $isRejected ? 'danger' : ($isApproved || $isNoActionCompleted ? 'success' : ($isVerified ? 'info' : 'primary'));
$inspectionBoardStatus = $isCancelled ? 'Cancelled' : ($isRejected ? 'Rejected' : ($isNoActionCompleted ? 'Completed' : ($isApproved ? 'Approved' : ($isVerified ? 'Verified' : 'Inspected'))));
?>
<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-detail-page">
    <!-- Clean, flat Page Header with Stepper on the right -->
    <div class="row align-items-center justify-content-between g-3 mb-3 tr-detail-header">
        <div class="col-lg-7">
            <a href="<?= esc($backUrl) ?>" class="text-muted text-decoration-none small d-inline-flex align-items-center gap-1 mb-2">
                <i class="fas fa-arrow-left"></i> <?= esc($backLabel) ?>
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h1 class="h3 fw-bold mb-0 text-dark"><?= esc($request->request_number ?: 'Draft request') ?></h1>
                <span class="<?= esc($statusBadge) ?>"><?= esc($statusLabel) ?></span>
                <span class="tr-priority tr-priority--<?= esc($priorityTone) ?>"><?= esc($priority) ?> priority</span>
            </div>
            <div class="text-muted small mt-1 d-flex flex-wrap align-items-center gap-3">
                <span><i class="fas fa-calendar-day me-1"></i>Requested <?= esc($request->request_date ?? '—') ?></span>
                <span><i class="fas fa-truck me-1"></i><?= esc($request->plate_number ?? 'No vehicle') ?></span>
                <span><i class="fas fa-tag me-1"></i><?= esc($requestType) ?></span>
            </div>
        </div>
        <div class="col-lg-5 ms-lg-auto tr-detail-header-actions-col">
            <?php if ($canSubmit || $canEdit || $canDelete || $canSubmitForApproval || $canFinalApprove || $canFinalReject): ?>
                <div class="tr-detail-header-actions">
                    <?php if ($canFinalApprove): ?>
                        <button class="btn btn-success btn-sm rounded-pill" type="button" data-bs-toggle="modal" data-bs-target="#ta-final-approve-modal">Approve request</button>
                    <?php endif ?>
                    <?php if ($canFinalReject): ?>
                        <button class="btn btn-outline-danger btn-sm rounded-pill" type="button" data-bs-toggle="modal" data-bs-target="#ta-final-reject-modal">Reject request</button>
                    <?php endif ?>
                    <?php if ($canSubmitForApproval && $inspection !== null): ?>
                        <button class="btn btn-success btn-sm rounded-pill tr-approve-inspection-btn" type="button" data-bs-toggle="modal" data-bs-target="#submit-inspection-approval-modal" data-submit-approval-url="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . rawurlencode((string) $inspection->hash_id) . '/submit-for-approval')) ?>">Approve inspection</button>
                    <?php endif ?>
                    <?php if ($canSubmit): ?>
                        <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#submit-tire-request-modal" data-submit-request-url="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/submit')) ?>"><i class="fas fa-paper-plane me-1"></i> Submit Request</button>
                    <?php elseif ($canEdit): ?>
                        <a class="btn btn-primary btn-sm" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/edit')) ?>"><i class="fas fa-pen me-1"></i> Edit Draft</a>
                    <?php endif ?>
                    <?php if ($canDelete): ?>
                        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/delete')) ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')">
                            <?= csrf_field() ?>
                            <button class="btn btn-outline-danger btn-sm" type="submit"><i class="fas fa-trash-alt me-1"></i> Delete Draft</button>
                        </form>
                    <?php endif ?>
                </div>
            <?php endif ?>
        </div>
        <div class="col-12 tr-detail-stepper-cell">
            <div class="tr-detail-stepper-wrap">
            <?= renderStepper($stepperStatus, 'tire_requests') ?>
            </div>
        </div>
    </div>

    <?php if ($pageError): ?>
        <div class="erp-hint erp-hint--danger tr-detail-flash" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span><?= esc($pageError) ?></span></div>
    <?php endif ?>

    <?php if ($isCancelled || $isRejected): ?>
        <div class="erp-cancelled-note mb-3">
            <i class="fas fa-circle-xmark" aria-hidden="true"></i>
            <span><?= $isCancelled ? 'This request was cancelled' : 'This request was rejected' ?><?php if (! empty($request->cancel_reason)): ?> — <?= esc($request->cancel_reason) ?><?php endif ?></span>
        </div>
    <?php endif ?>

    <div class="erp-kpis tr-detail-kpis">
        <div class="erp-kpi">
            <span class="erp-kpi__label">Vehicle</span>
            <span class="erp-kpi__value erp-kpi__value--sm"><?= esc($request->plate_number ?? '—') ?></span>
            <span class="erp-kpi__meta"><?= esc($vehicleName !== '' ? $vehicleName : 'Fleet vehicle') ?></span>
        </div>
        <div class="erp-kpi">
            <span class="erp-kpi__label">Position</span>
            <span class="erp-kpi__value erp-kpi__value--sm"><?= esc($request->position_code ?? '—') ?></span>
            <span class="erp-kpi__meta"><?= esc(ucfirst((string) ($request->axle_type ?? '—'))) ?> · <?= esc(ucfirst((string) ($request->side ?? '—'))) ?></span>
        </div>
        <div class="erp-kpi">
            <span class="erp-kpi__label">Tire</span>
            <span class="erp-kpi__value erp-kpi__value--sm"><?= esc($request->serial_no ?: 'New tire') ?></span>
            <span class="erp-kpi__meta"><?= esc(trim(($request->snapshot_brand ?? '') . ' · ' . ($request->snapshot_specification ?? ''), ' ·') ?: 'No tire fitted') ?></span>
        </div>
        <div class="erp-kpi">
            <span class="erp-kpi__label">Odometer</span>
            <span class="erp-kpi__value erp-kpi__value--sm"><?= esc($currentOdometer) ?></span>
            <span class="erp-kpi__meta">reported with the request</span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8 order-lg-1">
            <section class="erp-card tr-detail-card">
                <div class="card-body-custom">
                    <h2 class="pr-group-title"><i class="fas fa-truck" aria-hidden="true"></i>Vehicle and position</h2>
                    <dl class="erp-defgrid">
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Vehicle plate</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->plate_number ?? '—') ?><?php if (($request->vehicle_status ?? '') === 'under_maintenance'): ?> <span class="tr-maintenance-warning">Under maintenance</span><?php endif ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Vehicle</dt>
                            <dd class="erp-defgrid__value"><?= esc($vehicleName !== '' ? $vehicleName : '—') ?><?= $vehicleType !== '' ? ' · ' . esc($vehicleType) : '' ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Position</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->position_code ?? '—') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Axle / side</dt>
                            <dd class="erp-defgrid__value"><?= esc(ucfirst((string) ($request->axle_type ?? '—'))) ?> · <?= esc(ucfirst((string) ($request->side ?? '—'))) ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Trailer</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->trailer_id ? 'Trailer #' . $request->trailer_id : '—') ?></dd>
                        </div>
                    </dl>

                    <div class="erp-divider erp-divider--gap">Tire and request</div>

                    <dl class="erp-defgrid">
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Tire serial</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->serial_no ?: 'New tire requested') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Brand</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->snapshot_brand ?: '—') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Specification</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->snapshot_specification ?: '—') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Request type</dt>
                            <dd class="erp-defgrid__value"><?= esc($requestType) ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Priority</dt>
                            <dd class="erp-defgrid__value"><span class="tr-priority tr-priority--<?= esc($priorityTone) ?>"><?= esc($priority) ?></span></dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="erp-card tr-detail-card">
                <div class="card-body-custom">
                    <h2 class="pr-group-title"><i class="fas fa-exclamation-circle" aria-hidden="true"></i>Problem reported</h2>
                    <dl class="erp-defgrid">
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Symptoms</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->reported_symptoms ?: ($request->flag_status ?? '—')) ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Odometer</dt>
                            <dd class="erp-defgrid__value"><?= esc($currentOdometer) ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Current location</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->location ?? '—') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Service location</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->service_location_name ?? '—') ?></dd>
                        </div>
                    </dl>
                    <div class="tr-note-block">
                        <span>Driver description</span>
                        <p><?= nl2br(esc($request->problem_description ?: $request->reason ?: '—')) ?></p>
                    </div>
                    <?php if (! empty($request->photo_path)): ?>
                        <figure class="tr-request-photo">
                            <img src="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/photo')) ?>" alt="Tire issue photo">
                            <figcaption>Photo attached to request</figcaption>
                        </figure>
                    <?php endif ?>
                </div>
            </section>

            <?php if ($isInspected): ?>
                <!-- Inspection & Decision Review Board (Only displayed once inspected) -->
                <section class="erp-card tr-detail-card tr-inspection-decision-card">
                    <div class="card-body-custom">
                        <div class="tr-inspection-board-head">
                            <div class="tr-inspection-board-title">
                                <span class="tr-inspection-board-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                                <div>
                                    <span class="tr-inspection-eyebrow">Workshop review</span>
                                    <h2>Inspection &amp; Decision</h2>
                                    <p>Inspection findings and approval progress</p>
                                </div>
                            </div>
                            <div class="tr-inspection-board-actions">
                                <?php if (! empty($inspectionDetailsUrl)): ?><a class="tr-inspection-open-link" href="<?= esc($inspectionDetailsUrl) ?>"><i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i> Full inspection</a><?php endif ?>
                                <span class="tr-inspection-board-status is-<?= esc($inspectionBoardTone) ?>">
                                    <i class="fas <?= $isCancelled ? 'fa-ban' : ($isRejected ? 'fa-circle-xmark' : ($isApproved || $isNoActionCompleted ? 'fa-circle-check' : ($isVerified ? 'fa-user-check' : 'fa-clipboard-check'))) ?>" aria-hidden="true"></i>
                                    <?= esc($inspectionBoardStatus) ?>
                                </span>
                            </div>
                        </div>

                        <?php if ($systemRecommendationRaw !== '' || isset($inspection)): ?>
                            <div class="tr-system-recommendation <?= $inspectionSafetyFail ? 'is-danger' : 'is-neutral' ?>">
                                <span class="tr-system-recommendation-icon" aria-hidden="true"><i class="fas <?= $inspectionSafetyFail ? 'fa-triangle-exclamation' : 'fa-wand-magic-sparkles' ?>"></i></span>
                                <div class="tr-system-recommendation-copy">
                                    <span class="tr-inspection-eyebrow">System recommendation</span>
                                    <h3><?= esc($systemRecommendationLabel) ?></h3>
                                    <?php if ($systemRecommendationReason !== ''): ?><p><?= esc($systemRecommendationReason) ?></p><?php endif ?>
                                </div>
                                <?php if ($inspectionSeverity !== ''): ?><span class="tr-inspection-severity is-<?= esc($inspectionSeverityTone) ?>"><?= esc(ucfirst(strtolower($inspectionSeverity))) ?> severity</span><?php endif ?>
                                <?php if ($inspectionSafetyFail): ?><span class="tr-inspection-safety-flag"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i> Safety fail</span><?php endif ?>
                            </div>
                        <?php endif ?>

                        <!-- Inspected State: Visual Result Banner + Structured Measurements -->
                        <div class="tr-inspection-result-box tr-inspection-result--<?= esc($findingTone) ?> tr-inspection-result-card">
                            <div class="tr-inspection-result-head">
                                <div class="tr-inspection-result-title">
                                    <span class="tr-result-icon-badge">
                                        <i class="fas <?= esc($findingIcon) ?>"></i>
                                    </span>
                                    <div>
                                        <span class="tr-inspection-eyebrow">Inspection finding</span>
                                        <h3><?= esc($inspectionResultLabel ?: 'Completed') ?></h3>
                                    </div>
                                </div>
                                <?php if ($inspectorName): ?>
                                    <div class="tr-inspector-meta">
                                        <span>Inspected by</span><strong><?= esc($inspectorName) ?></strong>
                                        <?php if ($inspectedAt): ?>
                                            <time><?= esc($inspectedAt) ?></time>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($pressure !== null || $tread !== null): ?>
                                <div class="tr-measurements-row">
                                    <?php if ($pressure !== null): ?>
                                        <div class="tr-measure-card">
                                            <i class="fas fa-gauge-high text-primary"></i>
                                            <div>
                                                <small>Tire pressure</small>
                                                <strong><?= esc(number_format((float) $pressure, 2)) ?><span>bar</span></strong>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($tread !== null): ?>
                                        <div class="tr-measure-card">
                                            <i class="fas fa-ruler-vertical text-info"></i>
                                            <div>
                                                <small>Tread depth</small>
                                                <strong><?= esc(number_format((float) $tread, 2)) ?><span>mm</span></strong>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($notes)): ?>
                                <div class="tr-inspection-notes-callout mt-3">
                                    <span><i class="fas fa-comment-alt" aria-hidden="true"></i>Inspector observations</span>
                                    <p><?= nl2br(esc($notes)) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Subsequent Review Stages -->
                        <div class="tr-review-stages-wrap">
                            <div class="tr-review-stages-heading"><span class="tr-inspection-eyebrow">Approval workflow</span><span>2 review steps</span></div>
                            <div class="tr-review-stages-list">
                            <!-- Stage: Supervisor Verification -->
                            <div class="tr-stage-item <?= $isVerified ? 'is-completed' : 'is-pending' ?>">
                                <div class="tr-stage-item__icon">
                                    <i class="fas <?= $isVerified ? 'fa-check' : 'fa-hourglass-half' ?>"></i>
                                </div>
                                <div class="tr-stage-item__content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <h6 class="mb-0 fw-semibold text-dark">Supervisor Verification</h6>
                                        <?php if ($isVerified): ?>
                                            <span class="tr-stage-status is-success">Verified</span>
                                        <?php else: ?>
                                            <span class="tr-stage-status is-pending">In review</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-muted small mb-0 mt-1">
                                        <?php if ($isVerified): ?>
                                            Verified by <strong><?= esc($supervisorName) ?></strong><?= $verifiedAt ? ' on ' . esc($verifiedAt) : '' ?>
                                        <?php else: ?>
                                            Awaiting workshop supervisor review and verification.
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>

                            <!-- Stage: Final Approval & Work Order -->
                            <div class="tr-stage-item <?= $isApproved || $isNoActionCompleted ? 'is-completed' : ($isVerified ? 'is-pending' : 'is-upcoming') ?>">
                                <div class="tr-stage-item__icon">
                                    <i class="fas <?= $isApproved || $isNoActionCompleted ? 'fa-check-double' : ($isVerified ? 'fa-file-signature' : 'fa-clock') ?>"></i>
                                </div>
                                <div class="tr-stage-item__content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <h6 class="mb-0 fw-semibold text-dark">Management Authorization</h6>
                                        <?php if ($isNoActionCompleted): ?>
                                            <span class="tr-stage-status is-success">Completed · no tire change</span>
                                        <?php elseif ($isAwaitingProcurement): ?>
                                            <span class="tr-stage-status is-pending">Awaiting procurement</span>
                                        <?php elseif ($isApproved): ?>
                                            <span class="tr-stage-status is-success">Approved</span>
                                        <?php elseif ($isCancelled): ?>
                                            <span class="tr-stage-status is-danger">Cancelled</span>
                                        <?php elseif ($isRejected): ?>
                                            <span class="tr-stage-status is-danger">Rejected</span>
                                        <?php elseif ($isVerified): ?>
                                            <span class="tr-stage-status is-pending">Awaiting decision</span>
                                        <?php else: ?>
                                            <span class="tr-stage-status is-upcoming">Queued</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-muted small mb-0 mt-1">
                                        <?php if ($isNoActionCompleted): ?>
                                            Closed after supervisor verification. No tire change or work order was required.
                                        <?php elseif ($isAwaitingProcurement): ?>
                                            Final authority approved the source. Procurement must provide the tire before workshop execution can begin.
                                        <?php elseif ($isApproved): ?>
                                            Approved by <strong><?= esc($approverName) ?></strong><?= $approvedAt ? ' on ' . esc($approvedAt) : '' ?>
                                        <?php elseif ($isCancelled || $isRejected): ?>
                                            <?= $isCancelled ? 'Request was cancelled.' : 'Request was not approved.' ?>
                                        <?php else: ?>
                                            Final authorization and workshop assignment.
                                        <?php endif; ?>
                                    </p>
                                    <?php if ($isApproved && ($source || $workOrder || $decisionReason)): ?>
                                        <div class="tr-approval-details mt-2 pt-2 border-top">
                                            <div class="d-flex flex-wrap gap-3 small">
                                                <?php if ($source): ?>
                                                    <div><span>Source</span><strong><?= esc($source) ?></strong></div>
                                                <?php endif; ?>
                                                <?php if ($workOrder): ?>
                                                    <div><span>Work order</span><strong>#<?= esc($workOrder) ?></strong></div>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($decisionReason): ?>
                                                <p class="tr-decision-notes"><span>Decision notes</span><?= nl2br(esc($decisionReason)) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (! empty($canStartInspection) && ! empty($startInspectionUrl)): ?>
                <section class="erp-card tr-inspection-form-panel">
                    <div class="tr-inspection-form-heading">
                        <span class="tr-inspection-form-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span>
                        <div><span class="tr-eyebrow">INSPECT THIS TIRE</span><h3>Record measured findings</h3><p>Use the inspection workflow to record measurements, photos, defects, and the system recommendation.</p></div>
                    </div>
                    <a class="erp-btn erp-btn--primary" href="<?= esc($startInspectionUrl) ?>"><i class="fas fa-ruler-combined" aria-hidden="true"></i> Start measured inspection</a>
                </section>
            <?php endif ?>

            <section class="erp-card tr-detail-card tr-activity-card" id="activity">
                <div class="card-body-custom tr-activity-card__body">
                    <h2 class="pr-group-title"><i class="fas fa-stream" aria-hidden="true"></i>Activity and comments</h2>
                    <?= view('App\\Modules\\Tire\\Views\\driver_requests\\_activity', ['activities' => $timeline]) ?>
                </div>
                <?php if ($canComment): ?>
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/comment')) ?>" class="tr-activity-composer" id="comments">
                        <?= csrf_field() ?>
                        <span class="tr-activity-avatar" aria-hidden="true"><?= esc($actorInitials) ?></span>
                        <input type="text" name="comment" class="form-control tr-activity-input" maxlength="2000" required placeholder="Add a comment or answer a question…" aria-label="Add a comment">
                        <button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Send</button>
                    </form>
                <?php endif ?>
            </section>
        </div>

        <aside class="col-lg-4 order-lg-2 tr-detail-side">
            <!-- Sidebar contains Tire history (Actions card removed) -->
            <section class="erp-card tr-side-card">
                <div class="card-body-custom">
                    <h2 class="pr-group-title"><i class="fas fa-history" aria-hidden="true"></i>Tire history</h2>
                    <?php if (! $hasTire): ?>
                        <p class="tr-no-tire">No tire currently fitted.</p>
                    <?php elseif ($historyPending): ?>
                        <p class="tr-no-tire">History will be stored when the request is submitted.</p>
                    <?php else: ?>
                        <dl class="erp-deflist">
                            <div class="erp-deflist__row">
                                <dt>Brand / category</dt>
                                <dd><?= esc($request->snapshot_brand ?? '—') ?> · <?= esc($request->snapshot_brand_category ?? '—') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Specification</dt>
                                <dd><?= esc($request->snapshot_specification ?? '—') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Fitted on</dt>
                                <dd><?= esc($request->snapshot_installed_date ?? '—') ?> · <?= $request->snapshot_installed_km === null ? '—' : esc(number_format((float) $request->snapshot_installed_km, 2) . ' km') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>KM on this truck</dt>
                                <dd><?= $request->snapshot_segment_km === null ? '—' : esc(number_format((float) $request->snapshot_segment_km, 2) . ' km') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Total tire life</dt>
                                <dd><?= $request->snapshot_total_km === null ? '—' : esc(number_format((float) $request->snapshot_total_km, 2) . ' km') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Days in service</dt>
                                <dd><?= $request->snapshot_days_in_service === null ? '—' : esc((string) $request->snapshot_days_in_service) ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Repair cost so far</dt>
                                <dd>ETB <?= esc(number_format((float) ($request->snapshot_repair_cost ?? 0), 2)) ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Truck limit</dt>
                                <dd><?= $request->snapshot_truck_limit === null ? '—' : esc(number_format((float) $request->snapshot_truck_limit, 2) . ' km') ?></dd>
                            </div>
                            <div class="erp-deflist__row">
                                <dt>Total life limit</dt>
                                <dd><?= $request->snapshot_total_life_limit === null ? '—' : esc(number_format((float) $request->snapshot_total_life_limit, 2) . ' km') ?></dd>
                            </div>
                        </dl>
                        <?php if ($request->snapshot_truck_limit !== null && $request->snapshot_segment_km !== null && (float) $request->snapshot_segment_km >= (float) $request->snapshot_truck_limit): ?>
                            <p class="tr-history-warning">This tire has reached its truck limit. Rotation to trailer is recommended (12.3 / 12.5).</p>
                        <?php endif ?>
                    <?php endif ?>
                </div>
            </section>
        </aside>
    </div>
</div>
<?php if ($canSubmit): ?>
<?= view('App\\Modules\\Tire\\Views\\driver_requests\\_submit_request_modal') ?>
<?php endif ?>
<?php if ($canSubmit || $canSubmitForApproval): ?>
<script>
<?php if ($canSubmit): ?>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-request-url]');
    const form = document.getElementById('submit-tire-request-form');
    if (button && form) form.action = button.dataset.submitRequestUrl || '';
});
<?php endif ?>
<?php if ($canSubmitForApproval): ?>
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-submit-approval-url]');
    const form = document.getElementById('submit-inspection-approval-form');
    if (button && form) form.action = button.dataset.submitApprovalUrl || '';
});
<?php endif ?>
</script>
<?php endif ?>
<?php if ($canSubmitForApproval): ?>
<?= view('App\\Modules\\Tire\\Views\\inspection\\_submit_for_approval_modal') ?>
<?php endif ?>
<?php if ($canFinalReject): ?>
<?= view('App\\Modules\\Tire\\Views\\approval\\_final_rejection_modal', ['requestHash' => $hash]) ?>
<?php endif ?>
<?php if ($canFinalApprove): ?>
<?= view('App\\Modules\\Tire\\Views\\approval\\_final_approval_prompt_modal', [
    'request' => $request,
    'inspection' => $inspection,
    'requestHash' => $hash,
    'approvalOptions' => $finalApprovalOptions,
    'autoOpen' => ! empty($pageError),
]) ?>
<?php endif ?>
<?php if ($successMessage): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('successToast');
    const toastMessage = document.getElementById('toastMessage');
    const message = <?= json_encode($successMessage, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    if (!toast || !toastMessage || !window.bootstrap?.Toast) return;
    toast.classList.remove('bg-danger');
    toast.classList.add('bg-success');
    toastMessage.textContent = message;
    window.bootstrap.Toast.getOrCreateInstance(toast).show();
});
</script>
<?php endif ?>
<?php $this->endSection() ?>
