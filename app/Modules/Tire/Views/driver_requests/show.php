<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$hash = rawurlencode((string) $request->hash_id);
$inspectionResultLabel = $inspectionResults[$request->inspection_result ?? ''] ?? null;
$backLabel = $isInspector ? 'Back to inspection queue' : 'Back to My Requests';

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
?>
<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-detail-page">
    <!-- Clean, flat Page Header with Stepper on the right -->
    <div class="row align-items-center justify-content-between g-3 mb-3">
        <div class="col-lg-auto">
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
            <?php if ($canSubmit || $canEdit || $canDelete): ?>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <?php if ($canSubmit): ?>
                        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/submit')) ?>" onsubmit="return confirm('Submit this tire request for inspection?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-paper-plane me-1"></i> Submit Request</button>
                        </form>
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
        <div class="col-lg-auto ms-lg-auto">
            <?= renderStepper($stepperStatus, 'tire_requests') ?>
        </div>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?>
        <div class="erp-hint erp-hint--success tr-detail-flash" role="status"><i class="fas fa-circle-check" aria-hidden="true"></i><span><?= esc($message) ?></span></div>
    <?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="erp-hint erp-hint--danger tr-detail-flash" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span><?= esc($error) ?></span></div>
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
                <section class="erp-card tr-detail-card">
                    <div class="card-body-custom">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h2 class="pr-group-title mb-0"><i class="fas fa-clipboard-check text-primary me-2" aria-hidden="true"></i>Inspection & Decision</h2>
                            <?php if (! empty($inspectionDetailsUrl)): ?><a class="btn btn-sm btn-outline-primary" href="<?= esc($inspectionDetailsUrl) ?>">Open measured inspection</a><?php endif ?>
                            <?php if ($isCancelled): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1">
                                    <i class="fas fa-ban me-1"></i> Cancelled
                                </span>
                            <?php elseif ($isRejected): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1">
                                    <i class="fas fa-circle-xmark me-1"></i> Rejected
                                </span>
                            <?php elseif ($isApproved): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">
                                    <i class="fas fa-circle-check me-1"></i> Approved
                                </span>
                            <?php elseif ($isVerified): ?>
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-2.5 py-1">
                                    <i class="fas fa-user-check me-1"></i> Verified
                                </span>
                            <?php else: ?>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2.5 py-1">
                                    <i class="fas fa-check me-1"></i> Inspected
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if (isset($inspection)): ?>
                            <div class="alert <?= (int) $inspection->safety_fail === 1 ? 'alert-danger' : 'alert-info' ?> py-2 mt-3 mb-0">
                                <strong>System recommendation: <?= esc(str_replace('_', ' ', (string) $inspection->system_recommendation)) ?></strong>
                                <span class="ms-2"><?= esc($inspection->severity ?? '—') ?></span>
                                <?php if (! empty($inspection->recommendation_reason)): ?><div class="small mt-1"><?= esc($inspection->recommendation_reason) ?></div><?php endif ?>
                            </div>
                        <?php endif ?>

                        <!-- Inspected State: Visual Result Banner + Structured Measurements -->
                        <div class="tr-inspection-result-box tr-inspection-result--<?= esc($findingTone) ?>">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="tr-result-icon-badge">
                                        <i class="fas <?= esc($findingIcon) ?>"></i>
                                    </span>
                                    <div>
                                        <div class="text-uppercase small fw-semibold text-muted">Inspection Finding</div>
                                        <h4 class="mb-0 fw-bold"><?= esc($inspectionResultLabel ?: 'Completed') ?></h4>
                                    </div>
                                </div>
                                <?php if ($inspectorName): ?>
                                    <div class="text-end small">
                                        <span class="text-muted">Inspector:</span> <strong><?= esc($inspectorName) ?></strong>
                                        <?php if ($inspectedAt): ?>
                                            <div class="text-muted small"><?= esc($inspectedAt) ?></div>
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
                                                <small class="text-muted d-block">Tire Pressure</small>
                                                <strong><?= esc(number_format((float) $pressure, 2)) ?></strong> <span class="text-muted small">bar</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($tread !== null): ?>
                                        <div class="tr-measure-card">
                                            <i class="fas fa-ruler-vertical text-info"></i>
                                            <div>
                                                <small class="text-muted d-block">Tread Depth</small>
                                                <strong><?= esc(number_format((float) $tread, 2)) ?></strong> <span class="text-muted small">mm</span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($notes)): ?>
                                <div class="tr-inspection-notes-callout mt-3">
                                    <div class="small fw-semibold text-muted mb-1"><i class="fas fa-comment-alt me-1"></i>Inspector Observations & Recommendations</div>
                                    <p class="mb-0 small text-dark"><?= nl2br(esc($notes)) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Subsequent Review Stages -->
                        <div class="tr-review-stages-list mt-3">
                            <!-- Stage: Supervisor Verification -->
                            <div class="tr-stage-item <?= $isVerified ? 'is-completed' : 'is-pending' ?>">
                                <div class="tr-stage-item__icon">
                                    <i class="fas <?= $isVerified ? 'fa-check text-success' : 'fa-hourglass-half text-warning' ?>"></i>
                                </div>
                                <div class="tr-stage-item__content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <h6 class="mb-0 fw-semibold text-dark">Supervisor Verification</h6>
                                        <?php if ($isVerified): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill small">Verified</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill small">In Review</span>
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
                            <div class="tr-stage-item <?= $isApproved ? 'is-completed' : ($isVerified ? 'is-pending' : 'is-upcoming') ?>">
                                <div class="tr-stage-item__icon">
                                    <i class="fas <?= $isApproved ? 'fa-check-double text-success' : ($isVerified ? 'fa-file-signature text-warning' : 'fa-clock text-muted') ?>"></i>
                                </div>
                                <div class="tr-stage-item__content">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <h6 class="mb-0 fw-semibold text-dark">Management Authorization</h6>
                                        <?php if ($isNoActionCompleted): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill small">Completed · no tire change</span>
                                        <?php elseif ($isAwaitingProcurement): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill small">Awaiting procurement</span>
                                        <?php elseif ($isApproved): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill small">Approved</span>
                                        <?php elseif ($isCancelled): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill small">Cancelled</span>
                                        <?php elseif ($isRejected): ?>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill small">Rejected</span>
                                        <?php elseif ($isVerified): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill small">Awaiting Decision</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted rounded-pill small">Queued</span>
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
                                                    <div><span class="text-muted">Source:</span> <strong class="text-dark"><?= esc($source) ?></strong></div>
                                                <?php endif; ?>
                                                <?php if ($workOrder): ?>
                                                    <div><span class="text-muted">Work Order:</span> <span class="badge bg-primary-subtle text-primary">#<?= esc($workOrder) ?></span></div>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($decisionReason): ?>
                                                <div class="small text-muted mt-2"><strong>Decision notes:</strong> <?= nl2br(esc($decisionReason)) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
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
<?php $this->endSection() ?>
