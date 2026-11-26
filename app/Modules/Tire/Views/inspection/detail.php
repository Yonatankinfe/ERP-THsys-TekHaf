<?php
$this->extend('master');

$hash = rawurlencode((string) $inspection->hash_id);
$request = $inspection->request;
$timeline = $inspection->timeline ?? [];
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
$photos = $inspection->photos ?? [];
$backUrl = ($canSubmitForApproval || $canApprove || $canReject || ! $canEdit) ? site_url(ADMIN_AREA . '/tires/inspection-requests') : site_url(ADMIN_AREA . '/tires/inspections');
$trailerVehicles = $reviewOptions['trailers'] ?? [];
$trailerPositions = $reviewOptions['trailer_positions'] ?? [];

$statusRaw = strtoupper((string) ($inspection->status ?? 'DRAFT'));
$statusLabel = ucwords(strtolower(str_replace('_', ' ', $statusRaw)));
$statusTone = match (true) {
    in_array($statusRaw, ['DRAFT', 'RETURNED_FOR_REWORK', 'RETURNED'], true) => 'is-draft',
    in_array($statusRaw, ['SUBMITTED', 'VERIFIED', 'INSPECTED'], true) => 'is-progress',
    in_array($statusRaw, ['APPROVED', 'COMPLETED'], true) => 'is-success',
    $statusRaw === 'REJECTED' => 'is-danger',
    default => 'is-draft',
};
$isFrozen = in_array($statusRaw, ['SUBMITTED', 'VERIFIED', 'APPROVED', 'REJECTED', 'COMPLETED'], true);
$isSafetyFail = (int) ($inspection->safety_fail ?? 0) === 1;

$recommendationRaw = strtoupper((string) ($inspection->system_recommendation ?? ''));
$recommendationLabels = [
    'SAFE_TO_RUN'        => 'Safe to run',
    'MONITOR'            => 'Monitor',
    'REPAIR'             => 'Repair required',
    'REPAIR_REQUIRED'    => 'Repair required',
    'REPLACE'            => 'Replacement required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'ROTATE_TO_TRAILER'  => 'Rotate to trailer',
    'NO_FAULT_FOUND'     => 'No fault found',
];
$recommendationLabel = $recommendationLabels[$recommendationRaw]
    ?? ($recommendationRaw !== '' ? ucwords(strtolower(str_replace('_', ' ', $recommendationRaw))) : 'Verdict pending');
$recommendationTone = match (true) {
    $isSafetyFail => 'is-danger',
    $recommendationRaw === 'SAFE_TO_RUN' => 'is-safe',
    $recommendationRaw === 'MONITOR' => 'is-monitor',
    in_array($recommendationRaw, ['REPAIR', 'REPAIR_REQUIRED'], true) => 'is-repair',
    in_array($recommendationRaw, ['REPLACE', 'REPLACEMENT_REQUIRED', 'ROTATE_TO_TRAILER'], true) => 'is-replace',
    $recommendationRaw === 'NO_FAULT_FOUND' => 'is-info',
    default => 'is-pending',
};
$verdictIcon = match (true) {
    $isSafetyFail => 'fa-triangle-exclamation',
    $recommendationRaw === 'SAFE_TO_RUN' => 'fa-circle-check',
    $recommendationRaw === 'MONITOR' => 'fa-eye',
    in_array($recommendationRaw, ['REPAIR', 'REPAIR_REQUIRED'], true) => 'fa-screwdriver-wrench',
    in_array($recommendationRaw, ['REPLACE', 'REPLACEMENT_REQUIRED'], true) => 'fa-recycle',
    $recommendationRaw === 'ROTATE_TO_TRAILER' => 'fa-arrows-rotate',
    $recommendationRaw === 'NO_FAULT_FOUND' => 'fa-circle-question',
    default => 'fa-hourglass-half',
};

$findingRaw = strtoupper((string) ($inspection->inspector_finding ?? ''));
$findingLabels = [
    'SAFE_TO_RUN'          => 'Safe to run',
    'MONITOR'              => 'Monitor',
    'REPAIR_REQUIRED'      => 'Repair required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'NO_FAULT_FOUND'       => 'No fault found',
];
$findingLabel = $findingLabels[$findingRaw]
    ?? ($findingRaw !== '' ? ucwords(strtolower(str_replace('_', ' ', $findingRaw))) : 'Not recorded');

$severityRaw = strtoupper((string) ($inspection->severity ?? ''));
$severityRank = ['LOW' => 1, 'MEDIUM' => 2, 'HIGH' => 3, 'CRITICAL' => 4][$severityRaw] ?? 0;
$severityLabel = $severityRaw !== '' ? ucfirst(strtolower($severityRaw)) : 'Not rated';
$severityTone = match (true) {
    $severityRank >= 4 => 'danger',
    $severityRank === 3  => 'replace',
    $severityRank === 2  => 'monitor',
    $severityRank === 1  => 'safe',
    default              => 'safe',
};

$fmtDate = static function ($value): string {
    if ($value === null || $value === '') return '—';
    $timestamp = strtotime((string) $value);
    return $timestamp === false ? (string) $value : date('d M Y', $timestamp);
};
$fmtDateTime = static function ($value): string {
    if ($value === null || $value === '') return '—';
    $timestamp = strtotime((string) $value);
    return $timestamp === false ? (string) $value : date('d M Y · g:i a', $timestamp);
};
$fmtNumber = static fn ($value, string $suffix = '', int $decimals = 2): string => ($value === null || $value === '')
    ? '—'
    : number_format((float) $value, $decimals) . $suffix;

$driverName = trim((string) ($request->driver_first_name ?? '') . ' ' . (string) ($request->driver_last_name ?? ''));
if ($driverName === '') $driverName = trim((string) ($request->driver_name ?? ''));
if ($driverName === '') $driverName = trim((string) ($request->driver_username ?? ''));
$driverLabel = $driverName !== '' ? $driverName : 'Driver not recorded';
$driverCode = trim((string) ($request->employee_code ?? ''));

$vehicleType = ucwords(str_replace('_', ' ', (string) ($request->vehicle_type ?? $inspection->asset_type ?? 'truck')));
$assetTypeLabel = ucfirst((string) ($inspection->asset_type ?? 'truck'));
$positionCode = $inspection->position_code ?? $request->position_code ?? null;
$axleSide = array_filter([
    $request->axle_type ?? null,
    ($request->side ?? null) ? ucfirst((string) $request->side) : null,
], static fn ($value): bool => trim((string) $value) !== '');
$serial = $inspection->snapshot_serial_no ?? $request->serial_no ?? null;
$tireHash = trim((string) ($inspection->tire->hash_id ?? ''));
$specBits = array_filter([
    $inspection->snapshot_brand ?? $request->brand_name ?? null,
    $inspection->snapshot_brand_category ?? $request->brand_category ?? null,
    $inspection->snapshot_specification ?? null,
], static fn ($value): bool => trim((string) $value) !== '');
$brandSpec = $specBits === [] ? 'Brand and specification not recorded' : implode(' · ', array_map('strval', $specBits));

$priorityRaw = strtoupper((string) ($request->priority ?? ''));
$priorityLabel = $priorityRaw !== '' ? ucfirst(strtolower($priorityRaw)) : 'Normal';
$priorityClass = in_array($priorityRaw, ['HIGH', 'CRITICAL'], true) ? ' is-high' : ($priorityRaw === 'MEDIUM' ? ' is-medium' : '');

$complaint = trim((string) (($request->problem_description ?? '') ?: ($request->reason ?? '')));

$policyPressure = ($policy['policy_pressure_standard'] ?? null) !== null ? (float) $policy['policy_pressure_standard'] : null;
$policyLow = ($policy['policy_pressure_low'] ?? null) !== null ? (float) $policy['policy_pressure_low'] : null;
$policyLowWarning = ($policy['policy_low_warning_percent'] ?? null) !== null ? (float) $policy['policy_low_warning_percent'] : null;
$policyMinTreadRaw = $inspection->asset_type === 'trailer'
    ? ($policy['policy_min_trailer_tread'] ?? $policy['policy_min_tread'] ?? null)
    : ($policy['policy_min_tread'] ?? null);
$policyMinTread = $policyMinTreadRaw !== null ? (float) $policyMinTreadRaw : null;

$pressureValue = $inspection->pressure_bar === null ? null : (float) $inspection->pressure_bar;
$treadValue = $inspection->tread_depth_mm === null ? null : (float) $inspection->tread_depth_mm;
$odometerValue = $inspection->odometer === null ? null : (float) $inspection->odometer;
$pressureBelowLow = $pressureValue !== null && $policyLow !== null && $pressureValue < $policyLow;
$treadBelowMin = $treadValue !== null && $policyMinTread !== null && $treadValue < $policyMinTread;

$defectLabels = [
    'crack_flag'          => 'Crack',
    'wire_exposed_flag'   => 'Wire exposed',
    'bulge_flag'          => 'Bulge',
    'sidewall_damage_flag'=> 'Sidewall damage',
    'puncture_flag'       => 'Puncture',
    'cut_flag'            => 'Cut',
    'uneven_wear_flag'    => 'Uneven wear',
];
$defects = [];
foreach ($defectLabels as $field => $label) {
    if ((int) ($inspection->{$field} ?? 0) === 1) $defects[] = $label;
}

$totalKm = $history['snapshot_total_km'] ?? null;
$lifeLimit = $policy['policy_total_life_km'] ?? null;
$lifePct = ($totalKm !== null && $lifeLimit !== null && (float) $lifeLimit > 0)
    ? (int) min(100, max(0, round(((float) $totalKm / (float) $lifeLimit) * 100)))
    : null;
$lifeTone = $lifePct === null ? '' : ($lifePct >= 95 ? 'is-danger' : ($lifePct >= 75 ? 'is-warn' : ''));

$inspectorLabel = trim((string) ($inspection->inspector_name ?? ''));
if ($inspectorLabel === '') {
    $inspectorLabel = ! empty($inspection->inspector_user_id) ? 'User #' . (int) $inspection->inspector_user_id : '—';
}
$reviewerLabel = ! empty($inspection->reviewed_by) ? 'User #' . (int) $inspection->reviewed_by : 'Not reviewed';
$approverLabel = trim((string) ($inspection->approver_name ?? ''));
if ($approverLabel === '') {
    $approverLabel = ! empty($inspection->approved_by) ? 'User #' . (int) $inspection->approved_by : 'Not approved';
}

$timelineTone = static function (string $action): string {
    $value = strtoupper($action);
    if (str_contains($value, 'REJECT') || str_contains($value, 'DELETE') || str_contains($value, 'SCRAP') || str_contains($value, 'BLOCK')) {
        return 'danger';
    }
    if (str_contains($value, 'APPROVE') || str_contains($value, 'SUBMIT') || str_contains($value, 'INSTALL') || str_contains($value, 'VERIFY') || str_contains($value, 'COMPLETE') || str_contains($value, 'CREATE')) {
        return 'success';
    }
    return 'info';
};
$timelineIcon = static fn (string $tone): string => $tone === 'success' ? 'fa-check' : ($tone === 'danger' ? 'fa-triangle-exclamation' : 'fa-pen');
$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    if ($parts === []) return 'S';
    $first = mb_substr($parts[0], 0, 1);
    $last = count($parts) > 1 ? mb_substr($parts[count($parts) - 1], 0, 1) : '';
    return strtoupper($first . $last);
};

$flashMessage = session()->getFlashdata('message');
$flashError = session()->getFlashdata('error');
$flashErrors = session()->getFlashdata('errors');

$decisionNote = '';
if ($canApprove) {
    $decisionNote = 'The workshop verdict is ready. Confirm the physical visit and authorised source to approve this inspection.';
} elseif ($canReject || $canReturnForRework) {
    $decisionNote = 'Review the submitted evidence. You can reject this inspection or return it to the inspector for rework.';
}
?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-inspection.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-inspection-detail.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="ti-page tid-page">
    <x-page-head>
        <header class="ti-head">
            <div class="ti-head-main">
                <a class="ti-back" href="<?= esc($backUrl) ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i> Back to inspections</a>
                <div class="ti-title-line">
                    <h1 class="ti-title">Inspection <?= esc($inspection->inspection_number ?: '—') ?></h1>
                    <span class="ti-status <?= esc($statusTone) ?>"><?= esc($statusLabel) ?></span>
                </div>
                <div class="ti-subline">
                    <span><i class="fas fa-file-lines" aria-hidden="true"></i> Request <strong><?= esc($request->request_number ?? '—') ?></strong></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-truck" aria-hidden="true"></i> <strong><?= esc($request->vehicle_plate ?? '—') ?></strong><?= ! empty($request->trailer_plate) ? ' / ' . esc($request->trailer_plate) : '' ?></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-crosshairs" aria-hidden="true"></i> Position <strong><?= esc($positionCode ?? '—') ?></strong></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-calendar-day" aria-hidden="true"></i> <?= esc($fmtDate($inspection->inspection_date ?? null)) ?></span>
                </div>
            </div>
            <div class="ti-head-actions">
                <?php if ($canEdit): ?>
                    <a class="ti-btn ti-btn--outline" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/edit')) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a>
                <?php endif ?>
                <?php if ($canSubmitForApproval): ?>
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/forward')) ?>" onsubmit="return confirm('Verify the physical visit and forward this inspection to final authority?')">
                        <?= csrf_field() ?>
                        <label class="form-check d-inline-flex align-items-center gap-2 me-2"><input class="form-check-input mt-0" type="checkbox" name="physical_visit_confirmed" value="1" required><span class="small">I verified the physical visit</span></label>
                        <label class="visually-hidden" for="garage-verification-note">Garage verification note</label><input class="form-control form-control-sm d-inline-block me-2" style="max-width:22rem" id="garage-verification-note" type="text" name="verification_note" maxlength="1000" placeholder="Visit note (optional)">
                        <button class="ti-btn ti-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Verify &amp; forward</button>
                    </form>
                <?php endif ?>
            </div>
        </header>
    </x-page-head>

    <?php if ($flashMessage): ?>
        <div class="tid-flash" role="status"><i class="fas fa-circle-check" aria-hidden="true"></i><span><?= esc($flashMessage) ?></span></div>
    <?php endif ?>
    <?php if (! empty($flashErrors)): ?>
        <div class="tid-error" role="alert">
            <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
            <ul><?php foreach ((array) $flashErrors as $flashErrorItem): ?><li><?= esc($flashErrorItem) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <?php if (! empty($flashError)): ?>
        <div class="tid-error" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span><?= esc($flashError) ?></span></div>
    <?php endif ?>

    <nav class="tid-section-nav" aria-label="Inspection sections">
        <a href="#tid-context"><i class="fas fa-truck" aria-hidden="true"></i> Overview</a>
        <a href="#tid-measurements"><i class="fas fa-gauge-high" aria-hidden="true"></i> Readings</a>
        <?php if ($photos !== []): ?><a href="#tid-photos"><i class="fas fa-camera" aria-hidden="true"></i> Photos <span><?= count($photos) ?></span></a><?php endif ?>
        <a href="#tid-history"><i class="fas fa-road" aria-hidden="true"></i> Tire history</a>
        <a href="#tid-activity"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i> Activity</a>
        <?php if ($canApprove || $canReject || $canReturnForRework): ?><a class="is-review" href="#tid-decision"><i class="fas fa-scale-balanced" aria-hidden="true"></i> Review actions</a><?php endif ?>
    </nav>

    <div class="ti-layout">
        <div class="ti-main">
            <section class="ti-card ti-context" id="tid-context" aria-labelledby="tid-context-title">
                <div class="ti-context-hero">
                    <div class="ti-context-cell">
                        <span class="ti-context-icon" aria-hidden="true"><i class="fas fa-truck"></i></span>
                        <div class="ti-context-copy">
                            <span class="ti-eyebrow">Vehicle</span>
                            <span class="ti-context-strong ti-plate"><?= esc($request->vehicle_plate ?? '—') ?></span>
                            <span class="ti-context-sub"><?= esc($vehicleType) ?><?= ! empty($request->trailer_plate) ? ' · Trailer ' . esc($request->trailer_plate) : '' ?></span>
                        </div>
                    </div>
                    <div class="ti-context-cell">
                        <span class="ti-context-icon" aria-hidden="true"><i class="fas fa-crosshairs"></i></span>
                        <div class="ti-context-copy">
                            <span class="ti-eyebrow">Position</span>
                            <span class="ti-context-strong"><?= esc($positionCode ?? '—') ?></span>
                            <span class="ti-context-sub"><?= esc($assetTypeLabel) ?><?= $axleSide !== [] ? ' · ' . esc(implode(' · ', $axleSide)) : '' ?></span>
                        </div>
                    </div>
                    <div class="ti-context-cell">
                        <span class="ti-context-icon" aria-hidden="true"><i class="fas fa-circle-dot"></i></span>
                        <div class="ti-context-copy">
                            <span class="ti-eyebrow">Tire</span>
                            <span class="ti-context-strong"><?= esc($serial ?: 'Empty position') ?></span>
                            <span class="ti-context-sub"><?= esc($brandSpec) ?></span>
                        </div>
                    </div>
                </div>
                <div class="tid-context-body">
                    <h2 class="ti-eyebrow" id="tid-context-title">Driver complaint</h2>
                    <p class="tid-complaint<?= $complaint === '' ? ' is-empty' : '' ?>"><?= $complaint !== '' ? nl2br(esc($complaint)) : 'No complaint details were recorded on the driver request.' ?></p>
                    <div class="tid-complaint-meta">
                        <span class="tid-pill"><i class="fas fa-user" aria-hidden="true"></i><strong><?= esc($driverLabel) ?></strong><?= $driverCode !== '' ? ' · ' . esc($driverCode) : '' ?></span>
                        <span class="tid-pill"><i class="fas fa-calendar-day" aria-hidden="true"></i><?= esc($fmtDate($request->request_date ?? $request->created_at ?? null)) ?></span>
                        <span class="tid-pill<?= esc($priorityClass) ?>"><i class="fas fa-flag" aria-hidden="true"></i><?= esc($priorityLabel) ?> priority</span>
                    </div>
                    <?php if (! empty($inspection->driver_review_flag)): ?>
                        <div class="tid-note is-warn" role="note">
                            <strong>Driver review flag</strong>
                            <p><?= (int) ($inspection->false_report_count ?? 0) ?> NO_FAULT_FOUND findings in the last 90 days. Review with a supervisor; no automatic penalty is applied.</p>
                        </div>
                    <?php endif ?>
                    <?php if (! empty($request->hash_id) || ! empty($request->photo_path) || $tireHash !== ''): ?>
                        <div class="tid-context-links">
                            <?php if (! empty($request->hash_id)): ?>
                                <a class="ti-link" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode((string) $request->hash_id))) ?>"><i class="fas fa-file-lines" aria-hidden="true"></i> Open tire request</a>
                            <?php endif ?>
                            <?php if (! empty($request->photo_path)): ?>
                                <a class="ti-link" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode((string) ($request->hash_id ?? '')) . '/photo')) ?>" target="_blank" rel="noopener"><i class="fas fa-camera" aria-hidden="true"></i> Open driver photo</a>
                            <?php endif ?>
                            <?php if ($tireHash !== ''): ?>
                                <a class="ti-link" href="<?= esc(url_to('tire-master-show', $tireHash)) ?>"><i class="fas fa-circle-dot" aria-hidden="true"></i> Open tire record</a>
                            <?php endif ?>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <section class="ti-card" id="tid-measurements" aria-labelledby="tid-measure-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-gauge-high"></i></span>
                    <div>
                        <h2 id="tid-measure-title">Readings and findings</h2>
                        <p>Measurements and physical findings captured during the inspection.</p>
                    </div>
                    <span class="ti-card-aside-note"><?= esc($fmtDate($inspection->inspected_at ?? $inspection->inspection_date ?? null)) ?></span>
                </div>
                <div class="ti-card-body">
                    <div class="tid-readings">
                        <div class="tid-reading<?= $pressureValue === null ? ' is-empty' : ($pressureBelowLow ? ' is-warn' : '') ?>">
                            <div class="tid-reading-head">
                                <small>Pressure</small>
                                <i class="fas fa-gauge-high" aria-hidden="true"></i>
                            </div>
                            <strong><?= $pressureValue === null ? '—' : esc(number_format($pressureValue, 2)) ?><span>bar</span></strong>
                            <em><?= $policyPressure !== null ? esc(number_format($policyPressure, 2)) . ' bar standard' : 'Standard pressure not recorded' ?><?= $policyLow !== null ? ' · low ' . esc(number_format($policyLow, 2)) : '' ?></em>
                        </div>
                        <div class="tid-reading<?= $treadValue === null ? ' is-empty' : ($treadBelowMin ? ' is-danger' : '') ?>">
                            <div class="tid-reading-head">
                                <small>Tread depth</small>
                                <i class="fas fa-ruler-vertical" aria-hidden="true"></i>
                            </div>
                            <strong><?= $treadValue === null ? '—' : esc(number_format($treadValue, 2)) ?><span>mm</span></strong>
                            <em><?= $policyMinTread !== null ? 'Minimum ' . esc(number_format($policyMinTread, 2)) . ' mm' : 'Minimum tread not recorded' ?><?= ! empty($inspection->tread_measured_at) ? ' · ' . esc($fmtDate($inspection->tread_measured_at)) : '' ?></em>
                        </div>
                        <div class="tid-reading<?= $odometerValue === null ? ' is-empty' : '' ?>">
                            <div class="tid-reading-head">
                                <small>Odometer</small>
                                <i class="fas fa-road" aria-hidden="true"></i>
                            </div>
                            <strong><?= $odometerValue === null ? '—' : esc(number_format($odometerValue, 0)) ?><span>km</span></strong>
                            <em>Reading at inspection</em>
                        </div>
                    </div>

                    <div class="tid-findings">
                        <div class="tid-finding">
                            <span class="tid-finding-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                            <div class="tid-finding-body">
                                <small>Inspector finding</small>
                                <strong><?= esc($findingLabel) ?></strong>
                                <span>Recorded by the workshop inspector</span>
                            </div>
                        </div>
                        <div class="tid-finding">
                            <span class="tid-finding-icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                            <div class="tid-finding-body">
                                <small>Safety evaluation</small>
                                <strong><?= $isSafetyFail ? 'Safety failure recorded' : 'No safety failure' ?></strong>
                                <span>Severity: <?= esc($severityLabel) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="tid-verdict-banner <?= esc($recommendationTone) ?>">
                        <span class="tid-verdict-icon" aria-hidden="true"><i class="fas <?= esc($verdictIcon) ?>"></i></span>
                        <div class="tid-verdict-body">
                            <strong><?= esc($recommendationLabel) ?></strong>
                            <p><?= esc($inspection->recommendation_reason ?: 'The system has not recorded a recommendation for this inspection yet.') ?></p>
                        </div>
                        <span class="tid-verdict-tag"><?= esc($severityLabel) ?></span>
                    </div>

                    <div class="tid-chips">
                        <?php if ($defects === []): ?>
                            <span class="tid-chip is-neutral"><i class="fas fa-circle-check" aria-hidden="true"></i>No physical defects recorded</span>
                        <?php else: ?>
                            <?php foreach ($defects as $defect): ?>
                                <span class="tid-chip"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i><?= esc($defect) ?></span>
                            <?php endforeach ?>
                        <?php endif ?>
                    </div>

                    <?php if (! empty($inspection->override_reason)): ?>
                        <div class="tid-note is-warn">
                            <strong>Inspector override</strong>
                            <p><?= nl2br(esc($inspection->override_reason)) ?></p>
                        </div>
                    <?php endif ?>
                    <?php if (! empty($inspection->technical_notes)): ?>
                        <div class="tid-note">
                            <strong>Technical notes</strong>
                            <p><?= nl2br(esc($inspection->technical_notes)) ?></p>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <?php if ($photos !== []): ?>
                <section class="ti-card" id="tid-photos" aria-labelledby="tid-photos-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-camera"></i></span>
                        <div>
                            <h2 id="tid-photos-title">Photo evidence</h2>
                            <p>Images captured while inspecting this tire.</p>
                        </div>
                        <span class="ti-card-aside-note"><?= count($photos) ?> photo<?= count($photos) === 1 ? '' : 's' ?></span>
                    </div>
                    <div class="ti-card-body">
                        <div class="tid-photos">
                            <?php foreach ($photos as $photo): ?>
                                <?php $photoUrl = site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/photo/' . (int) $photo->id); ?>
                                <figure class="tid-photo">
                                    <a href="<?= esc($photoUrl) ?>" target="_blank" rel="noopener">
                                        <img src="<?= esc($photoUrl) ?>" alt="<?= esc($photo->caption ?: 'Inspection photo') ?>" loading="lazy">
                                    </a>
                                    <?php if (! empty($photo->caption)): ?>
                                        <figcaption><?= esc($photo->caption) ?></figcaption>
                                    <?php endif ?>
                                </figure>
                            <?php endforeach ?>
                        </div>
                    </div>
                </section>
            <?php endif ?>

            <section class="ti-card" id="tid-history" aria-labelledby="tid-history-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-clock-rotate-left"></i></span>
                    <div>
                        <h2 id="tid-history-title">Tire history</h2>
                        <p>The tire's service snapshot and life position at the time of inspection.</p>
                    </div>
                    <span class="ti-card-aside-note">Frozen snapshot</span>
                </div>
                <div class="ti-card-body">
                    <div class="tid-history-grid">
                        <div class="tid-history-item">
                            <small>Brand</small>
                            <strong><?= esc($history['snapshot_brand'] ?? '—') ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Category</small>
                            <strong><?= esc($history['snapshot_brand_category'] ?? '—') ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Specification</small>
                            <strong><?= esc($history['snapshot_specification'] ?? '—') ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Installed</small>
                            <strong><?= esc($fmtDate($history['snapshot_installed_date'] ?? null)) ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Installed km</small>
                            <strong><?= esc($fmtNumber($history['snapshot_installed_km'] ?? null, ' km', 0)) ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Segment km</small>
                            <strong><?= esc($fmtNumber($history['snapshot_segment_km'] ?? null, ' km', 0)) ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Total km</small>
                            <strong><?= esc($fmtNumber($history['snapshot_total_km'] ?? null, ' km', 0)) ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Days in service</small>
                            <strong><?= ($history['snapshot_days_in_service'] ?? null) === null ? '—' : esc((int) $history['snapshot_days_in_service'] . ' days') ?></strong>
                        </div>
                        <div class="tid-history-item">
                            <small>Repair cost</small>
                            <strong><?= esc($fmtNumber($history['snapshot_repair_cost'] ?? null, ' ETB', 2)) ?></strong>
                        </div>
                    </div>

                    <?php if ($lifePct !== null): ?>
                        <div class="tid-history-life">
                            <div class="tid-history-life-head">
                                <strong>Life used</strong>
                            <span><?= esc(number_format((float) $totalKm, 0)) ?> / <?= esc(number_format((float) $lifeLimit, 0)) ?> km · <?= (int) $lifePct ?>%</span>
                            </div>
                            <div class="ti-meter <?= esc($lifeTone) ?>" aria-hidden="true"><span style="width: <?= (int) $lifePct ?>%"></span></div>
                            <div class="ti-meter-meta">
                                <span><?= (int) $lifePct ?>% of the total life limit</span>
                                <span><?= esc(number_format(max(0, (float) $lifeLimit - (float) $totalKm), 0)) ?> km remaining</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="tid-note">
                            <strong>Life estimate</strong>
                            <p>A total life limit or current total kilometres was not recorded for this tire.</p>
                        </div>
                    <?php endif ?>

                    <?php if ((int) ($inspection->axle_mismatch ?? 0) === 1): ?>
                        <div class="tid-note is-warn">
                            <strong>Same-axle mismatch</strong>
                            <p><?= nl2br(esc($inspection->axle_mismatch_note ?? 'The tire does not match the opposite tire on this axle.')) ?></p>
                        </div>
                    <?php elseif (! empty($inspection->axle_mismatch_note)): ?>
                        <div class="tid-note">
                            <strong>Axle warning</strong>
                            <p><?= nl2br(esc($inspection->axle_mismatch_note)) ?></p>
                        </div>
                    <?php endif ?>

                    <?php if (! empty($inspection->long_storage_restriction)): ?>
                        <div class="tid-note <?= $inspection->long_storage_restriction === 'BLOCK_TRUCK' ? 'is-danger' : 'is-warn' ?>">
                            <strong>Long storage restriction</strong>
                            <p><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $inspection->long_storage_restriction)))) ?></p>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <section class="ti-card" id="tid-activity" aria-labelledby="tid-timeline-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-clock-rotate-left"></i></span>
                    <div>
                        <h2 id="tid-timeline-title">Activity timeline</h2>
                        <p>Tire activity recorded from this inspection onward.</p>
                    </div>
                    <?php if ($timeline !== []): ?>
                        <span class="ti-card-aside-note"><?= count($timeline) ?> event<?= count($timeline) === 1 ? '' : 's' ?></span>
                    <?php endif ?>
                </div>
                <div class="ti-card-body">
                    <?php if ($timeline === []): ?>
                        <div class="tid-empty">
                            <span class="tid-empty-icon" aria-hidden="true"><i class="fas fa-clock-rotate-left"></i></span>
                            <strong>No activity recorded yet</strong>
                            <span>Changes to this tire will appear here.</span>
                        </div>
                    <?php else: ?>
                        <ol class="tid-timeline">
                            <?php foreach ($timeline as $event): ?>
                                <?php
                                $eventAction = (string) ($event->action_type ?? 'update');
                                $eventTone = $timelineTone($eventAction);
                                $eventActor = trim((string) ($event->first_name ?? '') . ' ' . (string) ($event->last_name ?? ''));
                                if ($eventActor === '') $eventActor = trim((string) ($event->username ?? ''));
                                if ($eventActor === '') $eventActor = 'System';
                                $eventTime = strtotime((string) ($event->changed_at ?? ''));
                                $eventTimeLabel = $eventTime === false ? (string) ($event->changed_at ?? '—') : date('M j, Y · g:i a', $eventTime);
                                $changeLabel = ! empty($event->field_changed) ? ucwords(strtolower(str_replace('_', ' ', (string) $event->field_changed))) : '';
                                $hasChange = ($event->old_value ?? null) !== null || ($event->new_value ?? null) !== null;
                                $oldLabel = ($event->old_value ?? null) === null || $event->old_value === '' ? '—' : (string) $event->old_value;
                                $newLabel = ($event->new_value ?? null) === null || $event->new_value === '' ? '—' : (string) $event->new_value;
                                ?>
                                <li class="tid-timeline-item">
                                    <span class="tid-timeline-rail" aria-hidden="true">
                                        <span class="tid-timeline-dot <?= esc($eventTone) ?>"><i class="fas <?= esc($timelineIcon($eventTone)) ?>"></i></span>
                                    </span>
                                    <div class="tid-timeline-content">
                                        <div class="tid-timeline-top">
                                            <span class="tid-timeline-action"><?= esc(ucwords(strtolower(str_replace('_', ' ', $eventAction)))) ?></span>
                                            <time datetime="<?= esc($event->changed_at ?? '') ?>"><?= esc($eventTimeLabel) ?></time>
                                        </div>
                                        <?php if ($changeLabel !== '' || $hasChange): ?>
                                            <div class="tid-timeline-change">
                                                <?php if ($changeLabel !== ''): ?><?= esc($changeLabel) ?><?php endif ?>
                                            <?php if ($hasChange): ?><span><?= $changeLabel !== '' ? ': ' : '' ?><?= esc($oldLabel) ?> → <?= esc($newLabel) ?></span><?php endif ?>
                                            </div>
                                        <?php endif ?>
                                        <div class="tid-timeline-actor">
                                            <span class="tid-timeline-avatar"><?= esc($initials($eventActor)) ?></span>
                                            <strong><?= esc($eventActor) ?></strong>
                                            <span>made this change</span>
                                        </div>
                                        <?php if (! empty($event->comment)): ?>
                                            <p class="tid-timeline-comment"><?= nl2br(esc($event->comment)) ?></p>
                                        <?php endif ?>
                                    </div>
                                </li>
                            <?php endforeach ?>
                        </ol>
                    <?php endif ?>
                </div>
            </section>
        </div>

        <aside class="ti-aside" aria-label="Inspection summary and actions">
            <section class="ti-card tid-summary-card" aria-labelledby="tid-summary-title">
                <div class="ti-card-body">
                    <div class="tid-summary-head">
                        <span class="ti-eyebrow" id="tid-summary-title">System verdict</span>
                        <span class="tid-summary-state"><i class="fas <?= $isFrozen ? 'fa-lock' : 'fa-pen-to-square' ?>" aria-hidden="true"></i><?= $isFrozen ? 'Frozen' : 'Draft' ?></span>
                    </div>
                    <span class="ti-verdict-pill <?= esc($recommendationTone) ?> tid-verdict-hero"><?= esc($recommendationLabel) ?></span>
                    <p class="tid-summary-reason"><?= esc($inspection->recommendation_reason ?: ($isFrozen ? 'No recommendation reason was recorded.' : 'Measurements have not been submitted yet. Complete the inspection to generate a verdict.')) ?></p>
                    <div class="ti-severity tid-summary-severity" data-tone="<?= esc($severityTone) ?>" role="img" aria-label="Severity: <?= esc($severityLabel) ?>">
                        <?php for ($bar = 1; $bar <= 4; $bar++): ?><span class="<?= $bar <= $severityRank ? 'is-on' : '' ?>"></span><?php endfor ?>
                    </div>
                    <div class="ti-severity-labels" aria-hidden="true">
                        <span>Low</span><span>Medium</span><span>High</span><span>Critical</span>
                    </div>

                    <div class="tid-summary-stats">
                        <div class="tid-stat<?= $pressureBelowLow ? ' is-warn' : '' ?>">
                            <small>Pressure</small>
                            <strong><?= $pressureValue === null ? '—' : esc(number_format($pressureValue, 2)) ?><span>bar</span></strong>
                            <em><?= $policyLow !== null ? 'Low at ' . esc(number_format($policyLow, 2)) : 'No policy low' ?></em>
                        </div>
                        <div class="tid-stat<?= $treadBelowMin ? ' is-danger' : '' ?>">
                            <small>Tread</small>
                            <strong><?= $treadValue === null ? '—' : esc(number_format($treadValue, 2)) ?><span>mm</span></strong>
                            <em><?= $policyMinTread !== null ? 'Min ' . esc(number_format($policyMinTread, 2)) . ' mm' : 'No minimum' ?></em>
                        </div>
                        <div class="tid-stat">
                            <small>Odometer</small>
                            <strong><?= $odometerValue === null ? '—' : esc(number_format($odometerValue, 0)) ?><span>km</span></strong>
                            <em>At inspection</em>
                        </div>
                        <div class="tid-stat<?= $lifeTone !== '' ? ' ' . esc($lifeTone) : '' ?>">
                            <small>Life used</small>
                            <strong><?= $lifePct === null ? '—' : (int) $lifePct ?><span>%</span></strong>
                            <em><?= $lifeLimit !== null ? 'of ' . esc(number_format((float) $lifeLimit, 0)) . ' km' : 'Life limit not set' ?></em>
                        </div>
                    </div>

                    <p class="tid-summary-foot"><i class="fas fa-user-check" aria-hidden="true"></i>Inspected by <strong><?= esc($inspectorLabel) ?></strong> · <?= esc($fmtDate($inspection->inspected_at ?? $inspection->inspection_date ?? null)) ?></p>
                </div>
            </section>

            <?php if ($canApprove || $canReject || $canReturnForRework): ?>
                <section class="ti-card" id="tid-decision" aria-labelledby="tid-decision-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-scale-balanced"></i></span>
                        <div>
                            <h2 id="tid-decision-title">Review decision</h2>
                            <p>Approve, reject or return this inspection.</p>
                        </div>
                    </div>
                    <div class="ti-card-body">
                        <p class="tid-decision-note"><?= esc($decisionNote) ?></p>
                        <div class="tid-decision-actions">
                            <?php if ($canApprove): ?>
                                <button class="ti-btn tid-btn--approve tid-block-btn" type="button" data-bs-toggle="modal" data-bs-target="#approve-inspection-modal"><i class="fas fa-check" aria-hidden="true"></i> Approve inspection</button>
                            <?php endif ?>
                            <?php if ($canReject): ?>
                                <button class="ti-btn tid-btn--reject tid-block-btn" type="button" data-bs-toggle="modal" data-bs-target="#reject-inspection-modal"><i class="fas fa-xmark" aria-hidden="true"></i> Reject inspection</button>
                            <?php endif ?>
                            <?php if ($canReturnForRework): ?>
                                <button class="ti-btn tid-btn--rework tid-block-btn" type="button" data-bs-toggle="modal" data-bs-target="#rework-inspection-modal"><i class="fas fa-rotate-left" aria-hidden="true"></i> Return for rework</button>
                            <?php endif ?>
                        </div>
                    </div>
                </section>
            <?php elseif ($canEdit): ?>
                <section class="ti-card" aria-labelledby="tid-next-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-pen"></i></span>
                        <div>
                            <h2 id="tid-next-title">Next step</h2>
                            <p>Finish the inspection and send it to the garage head.</p>
                        </div>
                    </div>
                    <div class="ti-card-body">
                        <p class="tid-decision-note">This inspection is still a draft. Complete the measurements and defects, then submit it for approval.</p>
                        <a class="ti-btn ti-btn--primary tid-block-btn" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/edit')) ?>"><i class="fas fa-arrow-right" aria-hidden="true"></i> Continue inspection</a>
                    </div>
                </section>
            <?php endif ?>

            <section class="ti-card" aria-labelledby="tid-record-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-circle-info"></i></span>
                    <div>
                        <h2 id="tid-record-title">Record details</h2>
                        <p>Who inspected, reviewed and approved this record.</p>
                    </div>
                </div>
                <div class="ti-card-body">
                    <dl class="tid-meta">
                        <div class="tid-meta-row">
                            <dt>Inspector</dt>
                            <dd><?= esc($inspectorLabel) ?></dd>
                        </div>
                        <div class="tid-meta-row">
                            <dt>Submitted</dt>
                            <dd><?= esc($fmtDateTime($inspection->submitted_at ?? $inspection->inspected_at ?? null)) ?></dd>
                        </div>
                        <div class="tid-meta-row">
                            <dt>Reviewed</dt>
                            <dd><?= esc($reviewerLabel) ?><?= ! empty($inspection->reviewed_at) ? ' <span>· ' . esc($fmtDateTime($inspection->reviewed_at)) . '</span>' : '' ?></dd>
                        </div>
                        <div class="tid-meta-row">
                            <dt>Approved</dt>
                            <dd><?= esc($approverLabel) ?><?= ! empty($inspection->approved_at) ? ' <span>· ' . esc($fmtDateTime($inspection->approved_at)) . '</span>' : '' ?></dd>
                        </div>
                        <?php if (! empty($inspection->rejected_by) || ! empty($inspection->rejected_at)): ?>
                            <div class="tid-meta-row">
                                <dt>Rejected</dt>
                            <dd><?= ! empty($inspection->rejected_by) ? 'User #' . (int) $inspection->rejected_by : '—' ?><?= ! empty($inspection->rejected_at) ? ' <span>· ' . esc($fmtDateTime($inspection->rejected_at)) . '</span>' : '' ?></dd>
                            </div>
                        <?php endif ?>
                        <div class="tid-meta-row">
                            <dt>Physical visit</dt>
                            <dd><?= (int) ($inspection->physical_visit_confirmed ?? 0) === 1 ? 'Confirmed' : 'Not confirmed' ?><?= ! empty($inspection->physical_visit_at) ? ' <span>· ' . esc($fmtDateTime($inspection->physical_visit_at)) . '</span>' : '' ?></dd>
                        </div>
                        <div class="tid-meta-row">
                            <dt>Authorised source</dt>
                            <dd><?= esc($inspection->authorized_source ?: '—') ?></dd>
                        </div>
                        <?php if ((int) ($inspection->requires_transport_head ?? 0) === 1): ?>
                            <div class="tid-meta-row">
                                <dt>Transport head</dt>
                                <dd>Approval required</dd>
                            </div>
                        <?php endif ?>
                    </dl>

                    <?php if (! empty($inspection->rework_note)): ?>
                        <div class="tid-note is-warn">
                            <strong>Rework requested</strong>
                            <p><?= nl2br(esc($inspection->rework_note)) ?></p>
                        </div>
                    <?php endif ?>
                    <?php if (! empty($inspection->decision_note) || ! empty($inspection->decision_reason)): ?>
                        <div class="tid-note">
                            <strong>Decision note</strong>
                            <p><?= nl2br(esc($inspection->decision_note ?: $inspection->decision_reason)) ?></p>
                        </div>
                    <?php endif ?>
                    <?php if ((int) ($inspection->requires_transport_head ?? 0) === 1): ?>
                        <div class="tid-note is-warn">
                            <strong>Further approval required</strong>
                            <p>Cannibalization requires Transport Head approval before any cross-vehicle tire move.</p>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <section class="ti-card" aria-labelledby="tid-policy-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2 id="tid-policy-title">Policy snapshot</h2>
                        <p>The frozen thresholds applied to this inspection.</p>
                    </div>
                </div>
                <div class="ti-card-body">
                    <dl class="ti-mini-list">
                        <div class="ti-mini-row"><dt>Standard pressure</dt><dd><?= $policyPressure !== null ? esc(number_format($policyPressure, 2)) . ' bar' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Low pressure</dt><dd><?= $policyLow !== null ? esc(number_format($policyLow, 2)) . ' bar' : '—' ?><?= $policyLowWarning !== null ? ' · ' . esc(number_format($policyLowWarning, 2)) . '%' : '' ?></dd></div>
                        <div class="ti-mini-row"><dt>Minimum tread</dt><dd><?= $policyMinTread !== null ? esc(number_format($policyMinTread, 2)) . ' mm' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Trailer minimum</dt><dd><?= ($policy['policy_min_trailer_tread'] ?? null) !== null ? esc(number_format((float) $policy['policy_min_trailer_tread'], 2)) . ' mm' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Truck limit</dt><dd><?= ($policy['policy_truck_limit_km'] ?? null) !== null ? esc(number_format((float) $policy['policy_truck_limit_km'], 0)) . ' km' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Total life</dt><dd><?= $lifeLimit !== null ? esc(number_format((float) $lifeLimit, 0)) . ' km' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Long storage</dt><dd><?= ($policy['policy_long_storage_days'] ?? null) !== null ? esc((int) $policy['policy_long_storage_days']) . ' days' : '—' ?></dd></div>
                        <div class="ti-mini-row"><dt>Effective date</dt><dd><?= esc($fmtDate($policy['policy_effective_date'] ?? null)) ?></dd></div>
                        <?php if (! empty($policy['policy_parameter_ids'])): ?>
                            <div class="ti-mini-row"><dt>Parameters</dt><dd><span class="tid-policy-code"><?= esc((string) $policy['policy_parameter_ids']) ?></span></dd></div>
                        <?php endif ?>
                    </dl>
                    <p class="ti-policy-note">Later policy changes do not alter this inspection. The snapshot above is the version that was applied when the record was submitted.</p>
                </div>
            </section>
        </aside>
    </div>
</div>

<?php if ($canApprove): ?>
<div class="modal fade" id="approve-inspection-modal" tabindex="-1" aria-labelledby="approve-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/approve')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title fs-5" id="approve-inspection-title">Approve inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="physical_visit_confirmed" value="1" id="physical-visit-confirmed" required><label class="form-check-label" for="physical-visit-confirmed">I physically visited the vehicle and confirmed the condition</label></div>
                <label class="form-label" for="authorized-source">Authorised source</label>
                <select class="form-select mb-3" name="authorized_source" id="authorized-source" required>
                    <option value="">Select source</option>
                    <?php foreach (['NEW', 'RETREAD', 'INVENTORY', 'ROTATE', 'CANNIBALIZE', 'REPAIR', 'PURCHASE'] as $source): ?>
                        <?php if ($source === 'RETREAD' && strtolower((string) $inspection->asset_type) !== 'trailer') continue; ?>
                        <?php if ($source === 'ROTATE' && (int) $inspection->rotation_eligible !== 1) continue; ?>
                        <option value="<?= esc($source) ?>"><?= esc($source) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="row g-3 mb-3" id="rotation-target" hidden>
                    <div class="col-md-6"><label class="form-label" for="target-vehicle">Trailer</label><select class="form-select" name="target_vehicle_id" id="target-vehicle"><option value="">Select trailer</option><?php foreach ($trailerVehicles as $trailer): ?><option value="<?= (int) $trailer->id ?>"><?= esc($trailer->plate_number) ?></option><?php endforeach ?></select></div>
                    <div class="col-md-6"><label class="form-label" for="target-position">Trailer position</label><select class="form-select" name="target_position_id" id="target-position"><option value="">Select position</option><?php foreach ($trailerPositions as $position): ?><option value="<?= (int) $position->id ?>"><?= esc($position->position_code) ?></option><?php endforeach ?></select></div>
                </div>
                <div class="alert alert-warning py-2" id="transport-head-note" hidden>Cannibalization requires Transport Head approval before any cross-vehicle tire move.</div>
                <label class="form-label" for="decision-note">Decision note <span class="text-muted">(optional)</span></label>
                <textarea class="form-control" id="decision-note" name="decision_note" rows="3" placeholder="Add a short decision note"><?= esc(old('decision_note', '')) ?></textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success">Approve inspection</button></div>
        </form>
    </div></div>
</div>
<script>
(() => {
    const source = document.getElementById('authorized-source');
    const target = document.getElementById('rotation-target');
    const vehicle = document.getElementById('target-vehicle');
    const position = document.getElementById('target-position');
    const note = document.getElementById('transport-head-note');
    if (!source) return;
    const sync = () => {
        const rotate = source.value === 'ROTATE';
        target.hidden = !rotate;
        vehicle.required = rotate;
        position.required = rotate;
        note.hidden = source.value !== 'CANNIBALIZE';
    };
    source.addEventListener('change', sync);
    sync();
})();
</script>
<?php endif ?>
<?php if ($canReject): ?>
<div class="modal fade" id="reject-inspection-modal" tabindex="-1" aria-labelledby="reject-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/reject')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="reject-inspection-title">Reject inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="decision-reason">Reason for rejection</label><textarea class="form-control" id="decision-reason" name="decision_reason" rows="4" minlength="10" required><?= esc(old('decision_reason', '')) ?></textarea><div class="form-text">Enter at least 10 characters.</div></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Reject inspection</button></div>
    </form></div></div>
</div>
<?php endif ?>
<?php if ($canReturnForRework): ?>
<div class="modal fade" id="rework-inspection-modal" tabindex="-1" aria-labelledby="rework-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/return')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="rework-inspection-title">Return for rework</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="rework-note">What needs to be corrected?</label><textarea class="form-control" id="rework-note" name="rework_note" rows="4" required><?= esc(old('rework_note', '')) ?></textarea></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Return for rework</button></div>
    </form></div></div>
</div>
<?php endif ?>
<?php $this->endSection() ?>
