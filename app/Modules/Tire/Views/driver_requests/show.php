<?php
$status = strtoupper((string) ($request->status ?? 'DRAFT'));
$hash = rawurlencode((string) $request->hash_id);
$comments = array_values(array_filter($timeline, static fn (object $item): bool => strtoupper((string) $item->action_type) === 'COMMENT_ADDED'));
$inspectionResultLabel = $inspectionResults[$request->inspection_result ?? ''] ?? 'Not inspected';
$backLabel = $isInspector ? 'Back to inspection queue' : 'Back to My Requests';
?>
<?php $this->extend('master'); ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="tr-page tr-detail-page">
    <x-page-head>
        <div class="erp-page-head tr-page-head mb-0">
            <div class="erp-page-head__main">
                <span class="tr-eyebrow">TIRE REQUEST</span>
                <h2 class="erp-page-head__title mb-0"><?= esc($request->request_number ?: 'Draft request') ?></h2>
                <p class="text-muted mb-0">Requested <?= esc($request->request_date ?? '—') ?> · <?= esc(strtoupper((string) ($request->priority ?? 'MEDIUM'))) ?> priority</p>
            </div>
            <div class="erp-page-head__actions"><span class="<?= esc(\App\Modules\Tire\Constants\TireRequestStatus::badgeClass($status)) ?>"><?= esc(\App\Modules\Tire\Constants\TireRequestStatus::label($status)) ?></span><a class="erp-btn erp-btn--ghost" href="<?= esc($backUrl) ?>"><?= esc($backLabel) ?></a></div>
        </div>
    </x-page-head>

    <div class="tr-detail-grid">
        <section class="erp-card tr-detail-panel tr-detail-vehicle">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-truck"></i></span><div><h3>Vehicle and position</h3><p>Request location on the fleet</p></div></div>
            <dl class="tr-detail-list"><div><dt>Vehicle plate</dt><dd><?= esc($request->plate_number ?? '—') ?><?php if (($request->vehicle_status ?? '') === 'under_maintenance'): ?> <span class="tr-maintenance-warning">Under maintenance</span><?php endif; ?></dd></div><div><dt>Vehicle</dt><dd><?= esc(trim(($request->vehicle_brand ?? '') . ' ' . ($request->vehicle_model ?? ''))) ?> · <?= esc(ucwords(str_replace('_', ' ', (string) ($request->vehicle_type ?? '')))) ?></dd></div><div><dt>Position</dt><dd><?= esc($request->position_code ?? '—') ?></dd></div><div><dt>Axle / Side</dt><dd><?= esc(ucfirst((string) ($request->axle_type ?? '—'))) ?> · <?= esc(ucfirst((string) ($request->side ?? '—'))) ?></dd></div><div><dt>Trailer</dt><dd><?= esc($request->trailer_id ? 'Trailer #' . $request->trailer_id : '—') ?></dd></div></dl>
        </section>

        <section class="erp-card tr-detail-panel tr-detail-tire">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-dot-circle"></i></span><div><h3>Tire</h3><p>Fitted tire reported by the driver</p></div></div>
            <?php if ($request->serial_no): ?><strong class="tr-tire-serial"><?= esc($request->serial_no) ?></strong><dl class="tr-detail-list"><div><dt>Brand</dt><dd><?= esc($request->snapshot_brand ?: '—') ?></dd></div><div><dt>Specification</dt><dd><?= esc($request->snapshot_specification ?: '—') ?></dd></div></dl><?php else: ?><p class="tr-no-tire">New tire requested</p><?php endif; ?>
            <dl class="tr-detail-list"><div><dt>Request type</dt><dd><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) $request->request_type)))) ?></dd></div><div><dt>Priority</dt><dd><?= esc(strtoupper((string) $request->priority)) ?></dd></div></dl>
        </section>

        <section class="erp-card tr-detail-panel tr-detail-history">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-history"></i></span><div><h3>Tire history</h3><p>Stored at submission · read-only</p></div></div>
            <?php if ($request->snapshot_installed_date === null && $request->snapshot_brand === null && $request->tire_id === null): ?>
                <p class="tr-no-tire">No tire currently fitted.</p>
            <?php elseif ($request->snapshot_installed_date === null && $status === 'DRAFT'): ?>
                <p>History will be stored when the request is submitted.</p>
            <?php else: ?>
                <dl class="tr-detail-list tr-history-details"><div><dt>Brand / category</dt><dd><?= esc($request->snapshot_brand ?? '—') ?> · <?= esc($request->snapshot_brand_category ?? '—') ?></dd></div><div><dt>Specification</dt><dd><?= esc($request->snapshot_specification ?? '—') ?></dd></div><div><dt>Fitted on</dt><dd><?= esc($request->snapshot_installed_date ?? '—') ?> · <?= $request->snapshot_installed_km === null ? '—' : esc(number_format((float) $request->snapshot_installed_km, 2) . ' km') ?></dd></div><div><dt>KM on this truck</dt><dd><?= $request->snapshot_segment_km === null ? '—' : esc(number_format((float) $request->snapshot_segment_km, 2) . ' km') ?></dd></div><div><dt>Total tire life</dt><dd><?= $request->snapshot_total_km === null ? '—' : esc(number_format((float) $request->snapshot_total_km, 2) . ' km') ?></dd></div><div><dt>Days in service</dt><dd><?= $request->snapshot_days_in_service === null ? '—' : esc((string) $request->snapshot_days_in_service) ?></dd></div><div><dt>Repair cost so far</dt><dd>ETB <?= esc(number_format((float) ($request->snapshot_repair_cost ?? 0), 2)) ?></dd></div><div><dt>Truck limit</dt><dd><?= $request->snapshot_truck_limit === null ? '—' : esc(number_format((float) $request->snapshot_truck_limit, 2) . ' km') ?></dd></div><div><dt>Total life limit</dt><dd><?= $request->snapshot_total_life_limit === null ? '—' : esc(number_format((float) $request->snapshot_total_life_limit, 2) . ' km') ?></dd></div></dl>
                <?php if ($request->snapshot_truck_limit !== null && $request->snapshot_segment_km !== null && (float) $request->snapshot_segment_km >= (float) $request->snapshot_truck_limit): ?><p class="tr-history-warning">This tire has reached its truck limit. Rotation to trailer is recommended (12.3 / 12.5).</p><?php endif; ?>
            <?php endif; ?>
        </section>

        <section class="erp-card tr-detail-panel tr-detail-problem">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-exclamation-circle"></i></span><div><h3>Problem reported</h3><p>Driver observations and service details</p></div></div>
            <dl class="tr-detail-list"><div><dt>Symptoms</dt><dd><?= esc($request->reported_symptoms ?: ($request->flag_status ?? '—')) ?></dd></div><div><dt>Odometer</dt><dd><?= $request->current_odometer === null ? '—' : esc(number_format((float) $request->current_odometer, 2) . ' km') ?></dd></div><div><dt>Current location</dt><dd><?= esc($request->location ?? '—') ?></dd></div><div><dt>Service location</dt><dd><?= esc($request->service_location_name ?? '—') ?></dd></div></dl>
            <div class="tr-problem-description"><span>Description</span><p><?= nl2br(esc($request->problem_description ?: $request->reason ?: '—')) ?></p></div>
            <?php if (! empty($request->photo_path)): ?><figure class="tr-request-photo"><img src="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/photo')) ?>" alt="Tire issue photo"><figcaption>Photo attached to request</figcaption></figure><?php endif; ?>
        </section>

        <section class="erp-card tr-detail-panel tr-detail-decision">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-clipboard-check"></i></span><div><h3>Inspection and decision</h3><p>Workflow details will appear as staff review this request</p></div></div>
            <dl class="tr-detail-list"><div><dt>Inspector</dt><dd><?= esc($request->inspected_by_name ?: ($request->inspected_by ? 'User #' . $request->inspected_by : 'Pending')) ?><?= $request->inspected_at ? ' · ' . esc($request->inspected_at) : '' ?></dd></div><div><dt>Finding</dt><dd><?= esc($inspectionResultLabel) ?></dd></div><div><dt>Pressure</dt><dd><?= $request->inspected_pressure === null ? 'Not recorded' : esc(number_format((float) $request->inspected_pressure, 2) . ' bar') ?></dd></div><div><dt>Tread depth</dt><dd><?= $request->inspected_tread === null ? 'Not recorded' : esc(number_format((float) $request->inspected_tread, 2) . ' mm') ?></dd></div><div><dt>Inspection notes</dt><dd><?= nl2br(esc($request->inspection_notes ?? '—')) ?></dd></div><div><dt>Supervisor check</dt><dd><?= esc($request->verified_by_name ?: ($request->verified_by ? 'User #' . $request->verified_by : 'Pending')) ?><?= $request->verified_at ? ' · ' . esc($request->verified_at) : '' ?></dd></div><div><dt>Approver</dt><dd><?= esc($request->approved_by_name ?: ($request->approved_by ? 'User #' . $request->approved_by : 'Pending')) ?><?= $request->approved_at ? ' · ' . esc($request->approved_at) : '' ?></dd></div><div><dt>Decision reason</dt><dd><?= nl2br(esc($request->decision_reason ?? $request->cancel_reason ?? '—')) ?></dd></div><div><dt>Selected source</dt><dd><?= esc($request->selected_source ?? 'Pending') ?></dd></div><div><dt>Work order</dt><dd><?= esc($request->work_order_id ? '#' . $request->work_order_id : 'Pending') ?></dd></div></dl>
        </section>

        <?php if ($canInspect): ?>
            <section class="erp-card tr-inspection-form-panel">
                <div class="tr-inspection-form-heading"><span class="tr-inspection-form-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span><div><span class="tr-eyebrow">INSPECT THIS TIRE</span><h3>Record your findings</h3><p>Save the inspection result, measurements, and notes. This moves the request to the next review step.</p></div></div>
                <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/inspect')) ?>" class="tr-inspection-form">
                    <?= csrf_field() ?>
                    <div class="tr-inspection-measurements">
                        <label class="tr-field"><span>Inspection finding <b>*</b></span><select class="form-select" name="inspection_result" required><option value="">Choose a finding</option><?php foreach ($inspectionResults as $value => $label): ?><option value="<?= esc($value) ?>" <?= old('inspection_result') === $value ? 'selected' : '' ?>><?= esc($label) ?></option><?php endforeach; ?></select></label>
                        <label class="tr-field"><span>Pressure (optional)</span><div class="input-group"><input class="form-control" type="number" name="inspected_pressure" min="0" max="9999.99" step="0.01" inputmode="decimal" value="<?= esc(old('inspected_pressure', '')) ?>" placeholder="e.g. 8.20"><span class="input-group-text">bar</span></div></label>
                        <label class="tr-field"><span>Tread depth (optional)</span><div class="input-group"><input class="form-control" type="number" name="inspected_tread" min="0" max="9999.99" step="0.01" inputmode="decimal" value="<?= esc(old('inspected_tread', '')) ?>" placeholder="e.g. 12.50"><span class="input-group-text">mm</span></div></label>
                    </div>
                    <label class="tr-field"><span>Inspection notes <b>*</b></span><textarea class="form-control" name="inspection_notes" rows="4" maxlength="5000" required placeholder="Describe the tire condition and what should happen next."><?= esc(old('inspection_notes', '')) ?></textarea></label>
                    <div class="tr-inspection-submit"><small><i class="fas fa-info-circle" aria-hidden="true"></i> Your name and inspection time are recorded automatically.</small><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-check" aria-hidden="true"></i> Save Inspection</button></div>
                </form>
            </section>
        <?php endif; ?>

        <section class="erp-card tr-detail-panel tr-detail-timeline" id="activity">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-stream"></i></span><div><h3>Request activity</h3><p>Draft changes, comments, inspections, and status updates</p></div></div>
            <?= view('App\\Modules\\Tire\\Views\\driver_requests\\_activity', ['activities' => $timeline]) ?>
        </section>

        <section class="erp-card tr-detail-panel tr-detail-comments" id="comments">
            <div class="tr-panel-heading"><span class="tr-panel-icon"><i class="fas fa-comments"></i></span><div><h3>Comments</h3><p>Updates from you and the review team</p></div></div>
            <?php if ($comments === []): ?><p>No comments yet.</p><?php else: ?><div class="tr-comments-list"><?php foreach ($comments as $comment): ?><article><p><?= nl2br(esc($comment->comment)) ?></p><small><?= esc($comment->user_name ?? 'System') ?> · <?= esc($comment->created_at) ?></small></article><?php endforeach; ?></div><?php endif; ?>
            <?php if ($canComment): ?><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/comment')) ?>" class="tr-comment-form"><?= csrf_field() ?><label class="tr-field"><span>Add Comment</span><textarea name="comment" class="form-control" rows="3" maxlength="2000" required placeholder="Add an update or answer a question."></textarea></label><button class="erp-btn erp-btn--primary" type="submit">Add Comment</button></form><?php endif; ?>
        </section>
    </div>

    <div class="tr-detail-actions"><a class="erp-btn erp-btn--ghost" href="<?= esc($backUrl) ?>"><?= esc($backLabel) ?></a><?php if ($canEdit): ?><a class="erp-btn erp-btn--ghost" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/edit')) ?>">Edit Draft</a><?php endif; ?>
        <?php if ($canSubmit): ?><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/submit')) ?>" onsubmit="return confirm('Submit this tire request for inspection?')"><?= csrf_field() ?><button class="erp-btn erp-btn--primary" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit Request</button></form><?php endif; ?>
        <?php if ($canDelete): ?><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/delete')) ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="erp-btn erp-btn--danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete Draft</button></form><?php endif; ?>
        <?php if ($canCancel): ?><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/cancel')) ?>" class="tr-cancel-form"><?= csrf_field() ?><input type="text" name="cancel_reason" class="form-control form-control-sm" maxlength="1000" placeholder="Reason to cancel" required><button class="erp-btn erp-btn--danger" type="submit">Cancel Request</button></form><?php endif; ?>
    </div>

</div>
<?php $this->endSection() ?>
