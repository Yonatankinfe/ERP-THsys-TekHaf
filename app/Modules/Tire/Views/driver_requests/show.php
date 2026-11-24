<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$hash = rawurlencode((string) $request->hash_id);
$inspectionResultLabel = $inspectionResults[$request->inspection_result ?? ''] ?? 'Not inspected';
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
    default => strtolower($status),
};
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
?>
<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-detail-page">
    <x-page-head>
        <header class="tr-detail-hero">
            <div class="tr-detail-hero__main">
                <a class="tr-detail-hero__back" href="<?= esc($backUrl) ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i><?= esc($backLabel) ?></a>
                <span class="tr-eyebrow">TIRE REQUEST</span>
                <div class="tr-detail-hero__title-row">
                    <h2 class="tr-detail-hero__title"><?= esc($request->request_number ?: 'Draft request') ?></h2>
                    <span class="<?= esc($statusBadge) ?>"><?= esc($statusLabel) ?></span>
                </div>
                <div class="tr-detail-hero__meta">
                    <span><i class="fas fa-calendar-day" aria-hidden="true"></i>Requested <?= esc($request->request_date ?? '—') ?></span>
                    <span><i class="fas fa-truck" aria-hidden="true"></i><?= esc($request->plate_number ?? 'No vehicle') ?></span>
                    <span><i class="fas fa-tag" aria-hidden="true"></i><?= esc($requestType) ?></span>
                    <span class="tr-priority tr-priority--<?= esc($priorityTone) ?>"><?= esc($priority) ?> priority</span>
                </div>
            </div>
            <div class="tr-detail-hero__actions">
                <?php if ($canSubmit): ?>
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/submit')) ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit Request</button></form>
                <?php elseif ($canEdit): ?>
                    <a class="erp-btn erp-btn--primary" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/edit')) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit Draft</a>
                <?php endif ?>
            </div>
        </header>
    </x-page-head>

    <div class="row justify-content-end tr-detail-stepper-row">
        <div class="col-auto">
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
        <div class="erp-cancelled-note">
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

            <section class="erp-card tr-detail-card">
                <div class="card-body-custom">
                    <h2 class="pr-group-title"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Inspection and decision</h2>
                    <dl class="erp-defgrid">
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Inspector</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->inspected_by_name ?: ($request->inspected_by ? 'User #' . $request->inspected_by : 'Pending')) ?><?= $request->inspected_at ? ' · ' . esc($request->inspected_at) : '' ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Finding</dt>
                            <dd class="erp-defgrid__value"><?= esc($inspectionResultLabel) ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Pressure</dt>
                            <dd class="erp-defgrid__value"><?= $request->inspected_pressure === null ? 'Not recorded' : esc(number_format((float) $request->inspected_pressure, 2) . ' bar') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Tread depth</dt>
                            <dd class="erp-defgrid__value"><?= $request->inspected_tread === null ? 'Not recorded' : esc(number_format((float) $request->inspected_tread, 2) . ' mm') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Supervisor check</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->verified_by_name ?: ($request->verified_by ? 'User #' . $request->verified_by : 'Pending')) ?><?= $request->verified_at ? ' · ' . esc($request->verified_at) : '' ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Approver</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->approved_by_name ?: ($request->approved_by ? 'User #' . $request->approved_by : 'Pending')) ?><?= $request->approved_at ? ' · ' . esc($request->approved_at) : '' ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Selected source</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->selected_source ?? 'Pending') ?></dd>
                        </div>
                        <div class="erp-defgrid__item">
                            <dt class="erp-defgrid__label">Work order</dt>
                            <dd class="erp-defgrid__value"><?= esc($request->work_order_id ? '#' . $request->work_order_id : 'Pending') ?></dd>
                        </div>
                        <div class="erp-defgrid__item tr-defgrid--wide">
                            <dt class="erp-defgrid__label">Inspection notes</dt>
                            <dd class="erp-defgrid__value"><?= nl2br(esc($request->inspection_notes ?? '—')) ?></dd>
                        </div>
                        <div class="erp-defgrid__item tr-defgrid--wide">
                            <dt class="erp-defgrid__label">Decision reason</dt>
                            <dd class="erp-defgrid__value"><?= nl2br(esc($request->decision_reason ?? $request->cancel_reason ?? '—')) ?></dd>
                        </div>
                    </dl>
                </div>
            </section>

            <?php if ($canInspect): ?>
                <section class="erp-card tr-inspection-form-panel">
                    <div class="tr-inspection-form-heading">
                        <span class="tr-inspection-form-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span>
                        <div><span class="tr-eyebrow">INSPECT THIS TIRE</span><h3>Record your findings</h3><p>Save the inspection result, measurements, and notes. This moves the request to the next review step.</p></div>
                    </div>
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/inspect')) ?>" class="tr-inspection-form">
                        <?= csrf_field() ?>
                        <div class="tr-inspection-measurements">
                            <label class="tr-field"><span>Inspection finding <b>*</b></span><select class="form-select" name="inspection_result" required><option value="">Choose a finding</option><?php foreach ($inspectionResults as $value => $label): ?><option value="<?= esc($value) ?>" <?= old('inspection_result') === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach ?></select></label>
                            <label class="tr-field"><span>Pressure (optional)</span><div class="input-group"><input class="form-control" type="number" name="inspected_pressure" min="0" max="9999.99" step="0.01" inputmode="decimal" value="<?= esc(old('inspected_pressure', '')) ?>" placeholder="e.g. 8.20"><span class="input-group-text">bar</span></div></label>
                            <label class="tr-field"><span>Tread depth (optional)</span><div class="input-group"><input class="form-control" type="number" name="inspected_tread" min="0" max="9999.99" step="0.01" inputmode="decimal" value="<?= esc(old('inspected_tread', '')) ?>" placeholder="e.g. 12.50"><span class="input-group-text">mm</span></div></label>
                        </div>
                        <label class="tr-field"><span>Inspection notes <b>*</b></span><textarea class="form-control" name="inspection_notes" rows="4" maxlength="5000" required placeholder="Describe the tire condition and what should happen next."><?= esc(old('inspection_notes', '')) ?></textarea></label>
                        <div class="tr-inspection-submit"><small><i class="fas fa-info-circle" aria-hidden="true"></i> Your name and inspection time are recorded automatically.</small><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-check" aria-hidden="true"></i> Save Inspection</button></div>
                    </form>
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
            <section class="erp-card tr-side-card">
                <div class="card-body-custom">
                    <h2 class="pr-group-title"><i class="fas fa-bolt" aria-hidden="true"></i>Actions</h2>
                    <div class="tr-action-stack">
                        <?php if ($canSubmit): ?>
                            <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/submit')) ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit Request</button></form>
                        <?php endif ?>
                        <?php if ($canEdit): ?>
                            <a class="erp-btn erp-btn--ghost" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/edit')) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit Draft</a>
                        <?php endif ?>
                        <?php if ($canCancel): ?>
                            <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/cancel')) ?>" class="tr-cancel-form">
                                <?= csrf_field() ?>
                                <input type="text" name="cancel_reason" class="form-control form-control-sm" maxlength="1000" placeholder="Reason to cancel" required>
                                <button class="erp-btn erp-btn--danger" type="submit"><i class="fas fa-ban" aria-hidden="true"></i> Cancel Request</button>
                            </form>
                        <?php endif ?>
                        <?php if ($canDelete): ?>
                            <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/delete')) ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="erp-btn erp-btn--danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete Draft</button></form>
                        <?php endif ?>
                        <a class="erp-btn erp-btn--ghost" href="<?= esc($backUrl) ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i> <?= esc($backLabel) ?></a>
                    </div>
                </div>
            </section>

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
