<?php
$requestHash = (string) ($requestHash ?? $request->hash_id ?? '');
$approvalOptions = is_array($approvalOptions ?? null) ? $approvalOptions : [];
$availableTires = $approvalOptions['availableTires'] ?? [];
$cannibalizableTires = $approvalOptions['cannibalizableTires'] ?? [];
$trailers = $approvalOptions['trailers'] ?? [];
$trailerPositions = $approvalOptions['trailerPositions'] ?? [];
$mechanics = $approvalOptions['mechanics'] ?? [];
$canCannibalize = (bool) ($approvalOptions['canCannibalize'] ?? false);
$vehicleType = strtolower((string) ($request->vehicle_type ?? ''));
$rotationEligible = (int) ($inspection->rotation_eligible ?? $request->rotation_eligible ?? 0) === 1;
$requestNumber = $request->request_number ?? $inspection->request_number ?? '—';
$vehiclePlate = $request->plate_number ?? $request->vehicle_plate ?? '—';
$positionCode = $request->position_code ?? $inspection->position_code ?? '—';
$tireSerial = trim((string) ($request->serial_no ?? $inspection->serial_no ?? '')) ?: 'No tire fitted';
$requestType = ucwords(strtolower(str_replace('_', ' ', (string) ($request->request_type ?? 'Tire request'))));
$priority = ucwords(strtolower((string) ($request->priority ?? '—')));
$priorityTone = match (strtoupper((string) ($request->priority ?? ''))) {
    'EMERGENCY', 'HIGH' => 'danger',
    'MEDIUM' => 'warning',
    'LOW' => 'success',
    default => 'primary',
};
$finding = ucwords(strtolower(str_replace('_', ' ', (string) ($inspection->inspector_finding ?? 'Not recorded'))));
$recommendation = ucwords(strtolower(str_replace('_', ' ', (string) ($inspection->system_recommendation ?? $request->system_recommendation ?? 'Not recorded'))));
$severity = ucwords(strtolower((string) ($inspection->severity ?? $request->severity ?? 'Not rated')));
$pressure = $inspection->pressure_bar ?? $inspection->inspected_pressure ?? null;
$tread = $inspection->tread_depth_mm ?? $inspection->inspected_tread ?? null;
$safetyFailure = (int) ($inspection->safety_fail ?? $request->safety_fail ?? 0) === 1;
$garageVisitConfirmed = ! empty($request->garage_visit_confirmed) || ! empty($inspection->physical_visit_confirmed);
$inspectionDate = $inspection->inspection_date ?? $request->inspection_date ?? '—';
$previousOdometer = $request->current_odometer ?? '';
$currentOdometer = $inspection->odometer ?? $request->current_odometer ?? '';
$approveAction = site_url(ADMIN_AREA . '/tires/final-approvals/' . rawurlencode($requestHash) . '/approve');
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css">
<style>
.ta-final-approval-preview .modal-dialog{max-width:900px}
.ta-final-approval-preview .modal-content{overflow:hidden;border:1px solid #dfe8ef!important;border-radius:22px!important;box-shadow:0 24px 70px rgba(19,45,67,.2)!important}
.ta-final-approval-preview .modal-header{gap:1rem;padding:1.35rem 1.5rem;background:linear-gradient(120deg,#f5f9ff,#edf8f2);border-bottom:1px solid #e5edf2}
.ta-final-approval-preview .ta-prompt-icon{display:grid;place-items:center;flex:0 0 3.2rem;height:3.2rem;border:1px solid #d7eddf;border-radius:16px;background:#fff;color:#198754;font-size:1.25rem}
.ta-final-approval-preview .ta-prompt-kicker{display:block;margin-bottom:.18rem;color:#668094;font-size:.68rem;font-weight:750;letter-spacing:.12em;text-transform:uppercase}
.ta-final-approval-preview .modal-title{color:#18364d;font-size:1.2rem;font-weight:700}
.ta-final-approval-preview .min-w-0{min-width:0}
.ta-final-approval-preview .ta-prompt-subtitle{margin:.2rem 0 0;color:#667d90;font-size:.85rem}
.ta-final-approval-preview .modal-body{padding:1.35rem 1.5rem}
.ta-final-approval-preview .ta-prompt-question{display:flex;align-items:flex-start;gap:.65rem;margin-bottom:1rem;padding:.85rem 1rem;border:1px solid #e3ebf1;border-radius:13px;background:#f7f9fb;color:#263f54}
.ta-final-approval-preview .ta-prompt-question i{margin-top:.18rem;color:#346b91}
.ta-final-approval-preview .ta-prompt-question p{margin:0;font-weight:650}
.ta-final-approval-preview .ta-prompt-summary{display:flex;align-items:center;gap:.9rem;margin-bottom:.9rem;padding:1rem;border:1px solid #dfe8ef;border-radius:15px;background:#fff}
.ta-final-approval-preview .ta-prompt-summary-icon{display:grid;place-items:center;flex:0 0 2.8rem;height:2.8rem;border-radius:13px;background:#edf4fa;color:#2a6b94;font-size:1.05rem}
.ta-final-approval-preview .ta-prompt-label{display:block;margin-bottom:.18rem;color:#6c8193;font-size:.68rem;font-weight:750;letter-spacing:.08em;text-transform:uppercase}
.ta-final-approval-preview .ta-prompt-request-number{display:block;color:#18364d;font-size:1rem;font-weight:700;overflow-wrap:anywhere}
.ta-final-approval-preview .ta-prompt-tags{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.45rem}
.ta-final-approval-preview .ta-prompt-chip{display:inline-flex;align-items:center;gap:.35rem;padding:.28rem .55rem;border-radius:999px;background:#eef3f7;color:#4f6679;font-size:.72rem;font-weight:650}
.ta-final-approval-preview .ta-prompt-chip--primary{background:#e9f2ff;color:#205c9e}
.ta-final-approval-preview .ta-prompt-chip--warning{background:#fff3d5;color:#8a5a00}
.ta-final-approval-preview .ta-prompt-chip--danger{background:#fde9e7;color:#a9342b}
.ta-final-approval-preview .ta-prompt-chip--success{background:#e7f5ec;color:#257147}
.ta-final-approval-preview .ta-prompt-safety{margin-left:auto;white-space:nowrap}
.ta-final-approval-preview .ta-prompt-asset-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.7rem;margin-bottom:.9rem}
.ta-final-approval-preview .ta-prompt-asset{display:flex;align-items:flex-start;gap:.65rem;min-width:0;padding:.8rem;border:1px solid #e2eaf0;border-radius:13px;background:#fff}
.ta-final-approval-preview .ta-prompt-asset-icon{display:grid;place-items:center;flex:0 0 2rem;height:2rem;border-radius:10px;background:#f0f5f9;color:#52748e}
.ta-final-approval-preview .ta-prompt-asset-value{display:block;color:#243e53;font-size:.88rem;font-weight:650;overflow-wrap:anywhere}
.ta-final-approval-preview .ta-prompt-section{padding:.95rem 1rem;border:1px solid #e2eaf0;border-radius:15px;background:#fbfcfd}
.ta-final-approval-preview .ta-prompt-section-head{display:flex;align-items:center;gap:.55rem;margin-bottom:.75rem;color:#35566f;font-size:.8rem;font-weight:750}
.ta-final-approval-preview .ta-prompt-section-head i{color:#527c98}
.ta-final-approval-preview .ta-prompt-findings{display:grid;grid-template-columns:1fr 1fr;gap:.65rem}
.ta-final-approval-preview .ta-prompt-finding{padding:.72rem .8rem;border-radius:11px;background:#fff;border:1px solid #e6edf2}
.ta-final-approval-preview .ta-prompt-finding--recommendation{background:#f1f8f4;border-color:#dceee2}
.ta-final-approval-preview .ta-prompt-finding-value{display:block;color:#243e53;font-size:.88rem;font-weight:650;overflow-wrap:anywhere}
.ta-final-approval-preview .ta-prompt-finding--recommendation .ta-prompt-finding-value{color:#267148}
.ta-final-approval-preview .ta-prompt-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.55rem;margin-top:.65rem}
.ta-final-approval-preview .ta-prompt-metric{display:flex;align-items:center;gap:.5rem;min-width:0;padding:.62rem .68rem;border-radius:10px;background:#f2f6f9;color:#587186;font-size:.73rem}
.ta-final-approval-preview .ta-prompt-metric i{color:#4e7894}
.ta-final-approval-preview .ta-prompt-metric strong{display:block;color:#274359;font-size:.78rem;font-weight:650}
.ta-final-approval-preview .ta-prompt-next{display:flex;gap:.65rem;align-items:flex-start;margin-top:.9rem;padding:.8rem .9rem;border:1px solid #d8ebdf;border-radius:12px;background:#f2faf5;color:#466d56;font-size:.8rem}
.ta-final-approval-preview .ta-prompt-next i{margin-top:.15rem;color:#25804b}
.ta-final-approval-preview .ta-approval-fields{margin-top:1rem;padding:1rem;border:1px solid #dfe8ef;border-radius:15px;background:#fff}
.ta-final-approval-preview .ta-approval-fields-head{display:flex;align-items:center;gap:.6rem;margin-bottom:.85rem;color:#294b63;font-weight:700}
.ta-final-approval-preview .ta-approval-fields-head i{color:#4e7894}
.ta-final-approval-preview .ta-approval-confirm{display:flex;gap:.7rem;align-items:flex-start;padding:.75rem .8rem;margin-bottom:.55rem;border:1px solid #e2eaf0;border-radius:11px;background:#fbfcfd;color:#29445a}
.ta-final-approval-preview .ta-approval-confirm input{margin-top:.25rem;flex:0 0 auto}
.ta-final-approval-preview .ta-approval-confirm strong{display:block;font-size:.84rem}
.ta-final-approval-preview .ta-approval-confirm small,.ta-final-approval-preview .ta-approval-help{color:#718497;font-size:.75rem}
.ta-final-approval-preview .ta-approval-field{margin:.75rem 0 0}
.ta-final-approval-preview .ta-approval-field label{display:block;margin-bottom:.32rem;color:#38566e;font-size:.78rem;font-weight:650}
.ta-final-approval-preview .ta-approval-field .form-control,.ta-final-approval-preview .ta-approval-field .form-select{border-color:#d9e3eb;border-radius:10px;font-size:.85rem}
.ta-final-approval-preview .ts-wrapper{width:100%}
.ta-final-approval-preview .ts-wrapper.single .ts-control{min-height:39px;padding:.48rem .75rem;border:1px solid #d9e3eb;border-radius:10px;background:#fff;color:#34495e;box-shadow:none;font-size:.85rem}
.ta-final-approval-preview .ts-wrapper.focus .ts-control{border-color:#86b7fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.12)}
.ta-final-approval-dropdown{z-index:2000!important;overflow:hidden;border-color:#d9e3eb!important;border-radius:10px!important;box-shadow:0 10px 28px rgba(20,45,65,.16)!important;font-size:.85rem}
.ta-final-approval-dropdown .option{padding:.55rem .75rem}
.ta-final-approval-dropdown .active{background:#eef5fb!important;color:#244f70!important}
.ta-final-approval-preview .ta-approval-hidden{display:none!important}
.ta-final-approval-preview .modal-footer{gap:.55rem;padding:0 1.5rem 1.35rem;border:0}
@media(max-width:600px){.ta-final-approval-preview .modal-dialog{margin:.5rem}.ta-final-approval-preview .modal-header,.ta-final-approval-preview .modal-body{padding:1rem}.ta-final-approval-preview .ta-prompt-asset-grid{grid-template-columns:1fr}.ta-final-approval-preview .ta-prompt-findings{grid-template-columns:1fr}.ta-final-approval-preview .ta-prompt-metrics{grid-template-columns:1fr 1fr}.ta-final-approval-preview .ta-prompt-safety{margin-left:0}.ta-final-approval-preview .ta-prompt-summary{align-items:flex-start;flex-wrap:wrap}.ta-final-approval-preview .modal-footer{padding:0 1rem 1rem}.ta-final-approval-preview .modal-footer .btn{flex:1}}
</style>
<div class="modal fade ta-final-approval-preview" id="ta-final-approve-modal" tabindex="-1" aria-labelledby="ta-final-approve-title" aria-hidden="true" data-open-on-load="<?= ! empty($autoOpen) ? 'true' : 'false' ?>">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <span class="ta-prompt-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                <div class="flex-grow-1">
                    <span class="ta-prompt-kicker">Final approval review</span>
                    <h2 class="modal-title mb-0" id="ta-final-approve-title">Approve tire request</h2>
                    <p class="ta-prompt-subtitle">Confirm the review and complete approval details here.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="ta-prompt-question"><i class="fas fa-circle-question" aria-hidden="true"></i><p>Are you sure you want to approve this tire request?</p></div>

                <section class="ta-prompt-summary" aria-label="Request summary">
                    <span class="ta-prompt-summary-icon" aria-hidden="true"><i class="fas fa-file-lines"></i></span>
                    <div class="flex-grow-1 min-w-0">
                        <span class="ta-prompt-label">Request number</span>
                        <strong class="ta-prompt-request-number"><?= esc($requestNumber) ?></strong>
                        <div class="ta-prompt-tags">
                            <span class="ta-prompt-chip ta-prompt-chip--primary"><i class="fas fa-tag" aria-hidden="true"></i><?= esc($requestType) ?></span>
                            <span class="ta-prompt-chip ta-prompt-chip--<?= esc($priorityTone) ?>"><i class="fas fa-flag" aria-hidden="true"></i><?= esc($priority) ?> priority</span>
                        </div>
                    </div>
                    <span class="ta-prompt-chip ta-prompt-chip--<?= $safetyFailure ? 'danger' : 'success' ?> ta-prompt-safety"><i class="fas <?= $safetyFailure ? 'fa-triangle-exclamation' : 'fa-shield-halved' ?>" aria-hidden="true"></i><?= $safetyFailure ? 'Safety failure' : 'No safety failure' ?></span>
                </section>

                <div class="ta-prompt-asset-grid" aria-label="Vehicle and tire details">
                    <div class="ta-prompt-asset"><span class="ta-prompt-asset-icon" aria-hidden="true"><i class="fas fa-truck"></i></span><div class="min-w-0"><span class="ta-prompt-label">Vehicle</span><strong class="ta-prompt-asset-value"><?= esc($vehiclePlate) ?></strong></div></div>
                    <div class="ta-prompt-asset"><span class="ta-prompt-asset-icon" aria-hidden="true"><i class="fas fa-crosshairs"></i></span><div class="min-w-0"><span class="ta-prompt-label">Position</span><strong class="ta-prompt-asset-value"><?= esc($positionCode) ?></strong></div></div>
                    <div class="ta-prompt-asset"><span class="ta-prompt-asset-icon" aria-hidden="true"><i class="fas fa-circle-dot"></i></span><div class="min-w-0"><span class="ta-prompt-label">Tire</span><strong class="ta-prompt-asset-value"><?= esc($tireSerial) ?></strong></div></div>
                </div>

                <section class="ta-prompt-section" aria-label="Inspection findings">
                    <div class="ta-prompt-section-head"><i class="fas fa-clipboard-check" aria-hidden="true"></i>Inspection snapshot</div>
                    <div class="ta-prompt-findings">
                        <div class="ta-prompt-finding"><span class="ta-prompt-label">Inspector finding · <?= esc($severity) ?> severity</span><strong class="ta-prompt-finding-value"><?= esc($finding) ?></strong></div>
                        <div class="ta-prompt-finding ta-prompt-finding--recommendation"><span class="ta-prompt-label">System recommendation</span><strong class="ta-prompt-finding-value"><?= esc($recommendation) ?></strong></div>
                    </div>
                    <div class="ta-prompt-metrics">
                        <div class="ta-prompt-metric"><i class="fas fa-gauge-high" aria-hidden="true"></i><span>Pressure<strong><?= $pressure !== null ? esc(number_format((float) $pressure, 2)) . ' bar' : '—' ?></strong></span></div>
                        <div class="ta-prompt-metric"><i class="fas fa-ruler" aria-hidden="true"></i><span>Tread depth<strong><?= $tread !== null ? esc(number_format((float) $tread, 2)) . ' mm' : '—' ?></strong></span></div>
                        <div class="ta-prompt-metric"><i class="fas fa-calendar-day" aria-hidden="true"></i><span>Inspection date<strong><?= esc($inspectionDate) ?></strong></span></div>
                        <div class="ta-prompt-metric"><i class="fas fa-user-check" aria-hidden="true"></i><span>Garage visit<strong><?= $garageVisitConfirmed ? 'Confirmed' : 'Not confirmed' ?></strong></span></div>
                    </div>
                </section>

                <form method="post" action="<?= esc($approveAction) ?>" id="ta-final-approval-modal-form">
                    <?= csrf_field() ?>
                    <section class="ta-approval-fields" aria-label="Final approval information">
                        <div class="ta-approval-fields-head"><i class="fas fa-list-check" aria-hidden="true"></i>Approval details</div>
                        <label class="ta-approval-confirm"><input type="checkbox" name="final_history_reviewed" value="1" required><span><strong>Tire history reviewed</strong><small>I reviewed the tire life, maintenance and inspection history.</small></span></label>

                        <div class="ta-approval-field"><label for="ta-final-source">Authorized tire source <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-final-source" name="authorized_source" required>
                                <option value="">Select an authorized source</option>
                                <?php foreach (['NEW' => 'New tire', 'RETREAD' => 'Retread', 'INVENTORY' => 'Existing inventory', 'ROTATE' => 'Rotate to trailer', 'CANNIBALIZE' => 'Cannibalize from another vehicle', 'REPAIR' => 'Repair current tire', 'PURCHASE' => 'Purchase required'] as $value => $label): ?>
                                    <?php if ($value === 'RETREAD' && $vehicleType !== 'trailer') continue; ?>
                                    <?php if ($value === 'ROTATE' && ! $rotationEligible) continue; ?>
                                    <?php if ($value === 'CANNIBALIZE' && ! $canCannibalize) continue; ?>
                                    <?php if (in_array($value, ['NEW', 'RETREAD', 'INVENTORY'], true) && $availableTires === []) continue; ?>
                                    <option value="<?= esc($value) ?>" <?= old('authorized_source') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="ta-approval-field ta-source-tire ta-approval-hidden"><label for="ta-final-tire">Available tire <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-final-tire" name="selected_new_tire_id" disabled>
                                <option value="">Select from active inventory</option>
                                <?php foreach ($availableTires as $tire): ?><option value="<?= (int) $tire->id ?>" <?= (string) old('selected_new_tire_id') === (string) $tire->id ? 'selected' : '' ?>><?= esc($tire->serial_no) ?> · <?= esc($tire->condition_status) ?> · <?= esc($tire->lifecycle_status) ?></option><?php endforeach ?>
                            </select>
                        </div>
                        <div class="ta-approval-field ta-donor-tire ta-approval-hidden"><label for="ta-final-donor">Donor tire <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-final-donor" name="selected_new_tire_id" disabled>
                                <option value="">Select an assigned tire</option>
                                <?php foreach ($cannibalizableTires as $tire): if ((int) $tire->id === (int) ($request->tire_id ?? 0)) continue; ?><option value="<?= (int) $tire->id ?>" <?= (string) old('selected_new_tire_id') === (string) $tire->id ? 'selected' : '' ?>><?= esc($tire->serial_no) ?> · <?= esc($tire->plate_number ?? 'Vehicle') ?> / <?= esc($tire->position_code ?? 'Position') ?> · <?= esc($tire->condition_status) ?></option><?php endforeach ?>
                            </select>
                            <div class="ta-approval-help">The donor tire details are recorded with this approval.</div>
                        </div>
                        <div class="ta-approval-field ta-cannibalize ta-approval-hidden"><label for="ta-final-cannibal-reason">Why did the donor vehicle stop? <span class="text-danger">*</span></label><textarea class="form-control" id="ta-final-cannibal-reason" name="reason_source_stopped" rows="2" minlength="10" disabled><?= esc(old('reason_source_stopped', old('cannibalization_reason'))) ?></textarea><div class="ta-approval-help">Enter at least 10 characters for the tire transfer record.</div></div>
                        <div class="ta-approval-field ta-cannibalize ta-approval-hidden"><label for="ta-final-source-odo">Donor vehicle odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-final-source-odo" type="number" min="0" step="0.01" name="source_odometer" value="<?= esc(old('source_odometer')) ?>" disabled></div>
                        <div class="row g-2 ta-cannibalize ta-approval-hidden">
                            <div class="col-md-6 ta-approval-field"><label for="ta-final-donor-condition">Donor tire condition after removal <span class="text-danger">*</span></label><select class="form-select" id="ta-final-donor-condition" name="cannibal_condition_after_removal" disabled><option value="">Select condition</option><?php foreach (['NEW', 'USED_USABLE', 'REPAIRABLE', 'SCRAP'] as $condition): ?><option value="<?= esc($condition) ?>" <?= old('cannibal_condition_after_removal') === $condition ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $condition)) ?></option><?php endforeach ?></select></div>
                            <div class="col-md-6 ta-approval-field"><label for="ta-final-return-date">Expected return date <span class="text-danger">*</span></label><input class="form-control" id="ta-final-return-date" type="date" name="expected_return_date" value="<?= esc(old('expected_return_date')) ?>" disabled></div>
                            <div class="col-md-6 ta-approval-field"><label for="ta-final-part-price">New-part price <span class="text-danger">*</span></label><input class="form-control" id="ta-final-part-price" type="number" min="0" step="0.01" name="new_part_price" value="<?= esc(old('new_part_price')) ?>" disabled><div class="ta-approval-help">Use 0 if there is no charge.</div></div>
                            <div class="col-md-6 ta-approval-field"><label>Target vehicle and position</label><div class="form-control bg-light" aria-readonly="true"><?= esc($vehiclePlate) ?> · <?= esc($positionCode) ?></div></div>
                        </div>
                        <div class="ta-rotation ta-approval-hidden">
                            <div class="ta-approval-field"><label for="ta-final-target-vehicle">Trailer <span class="text-danger">*</span></label><select class="form-select" id="ta-final-target-vehicle" name="target_vehicle_id" disabled><option value="">Select a trailer</option><?php foreach ($trailers as $trailer): ?><option value="<?= (int) $trailer->id ?>" <?= (string) old('target_vehicle_id') === (string) $trailer->id ? 'selected' : '' ?>><?= esc($trailer->plate_number) ?> · <?= esc(trim(($trailer->brand ?? '') . ' ' . ($trailer->model ?? ''))) ?></option><?php endforeach ?></select></div>
                            <div class="ta-approval-field"><label for="ta-final-target-position">Trailer position <span class="text-danger">*</span></label><select class="form-select" id="ta-final-target-position" name="target_position_id" disabled><option value="">Select a trailer position</option><?php foreach ($trailerPositions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) old('target_position_id') === (string) $position->id ? 'selected' : '' ?>><?= esc($position->position_code) ?> · <?= esc($position->side ?? 'spare') ?></option><?php endforeach ?></select></div>
                        </div>

                        <div class="ta-new-work-order">
                            <div class="ta-approval-field"><label for="ta-final-mechanic">Assigned mechanic <span class="text-danger">*</span></label><select class="form-select" id="ta-final-mechanic" name="assigned_mechanic_id" data-tom-select-placeholder="Search mechanics" required><option value=""><?= $mechanics === [] ? 'No active or probationary employees available' : 'Select a mechanic' ?></option><?php foreach ($mechanics as $mechanic): ?><option value="<?= (int) $mechanic->id ?>" <?= (string) old('assigned_mechanic_id') === (string) $mechanic->id ? 'selected' : '' ?>><?= esc(trim(($mechanic->employee_name ?: '') . ' · ' . ($mechanic->employee_code ?? ''))) ?></option><?php endforeach ?></select></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 ta-approval-field"><label for="ta-final-previous-odo">Previous odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-final-previous-odo" type="number" min="0" step="0.01" name="previous_odometer" value="<?= esc(old('previous_odometer', $previousOdometer)) ?>" required></div>
                            <div class="col-6 ta-approval-field"><label for="ta-final-current-odo">Current odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-final-current-odo" type="number" min="0" step="0.01" name="current_odometer" value="<?= esc(old('current_odometer', $currentOdometer)) ?>" required></div>
                        </div>
                        <div class="ta-approval-field"><label for="ta-final-note">Approval note <span class="text-muted fw-normal">optional</span></label><textarea class="form-control" id="ta-final-note" name="decision_note" rows="2"><?= esc(old('decision_note')) ?></textarea></div>
                    </section>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-success rounded-pill px-4" type="submit" form="ta-final-approval-modal-form" data-final-approval-submit>Approve</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('ta-final-approve-modal');
    const form = document.getElementById('ta-final-approval-modal-form');
    const source = document.getElementById('ta-final-source');
    if (!modal || !form || !source) return;

    const availableWrap = modal.querySelector('.ta-source-tire');
    const donorWrap = modal.querySelector('.ta-donor-tire');
    const cannibalWraps = modal.querySelectorAll('.ta-cannibalize');
    const rotationWrap = modal.querySelector('.ta-rotation');
    const newWorkOrderWrap = modal.querySelector('.ta-new-work-order');
    const availableTire = document.getElementById('ta-final-tire');
    const donorTire = document.getElementById('ta-final-donor');
    const targetVehicle = document.getElementById('ta-final-target-vehicle');
    const targetPosition = document.getElementById('ta-final-target-position');
    const mechanic = document.getElementById('ta-final-mechanic');
    const cannibalInputs = modal.querySelectorAll('.ta-cannibalize input, .ta-cannibalize select, .ta-cannibalize textarea');

    if (mechanic && window.TomSelect && !mechanic.tomselect) {
        const mechanicOptions = Array.from(mechanic.options)
            .filter((option) => option.value !== '')
            .map((option) => ({value: option.value, text: option.textContent.trim()}));
        new TomSelect(mechanic, {
            create: false,
            allowEmptyOption: true,
            closeAfterSelect: true,
            dropdownParent: modal,
            dropdownClass: 'ta-final-approval-dropdown',
            maxOptions: null,
            options: mechanicOptions,
            items: mechanic.value ? [mechanic.value] : [],
            placeholder: mechanic.dataset.tomSelectPlaceholder || 'Search mechanics',
            searchField: ['text'],
            onDropdownOpen: function () {
                this.dropdown.style.zIndex = '2000';
                this.positionDropdown();
            },
        });
    }

    const syncFields = () => {
        const value = source.value;
        const needsInventory = ['NEW', 'RETREAD', 'INVENTORY'].includes(value);
        const needsCannibal = value === 'CANNIBALIZE';
        const needsRotation = value === 'ROTATE';
        availableWrap.classList.toggle('ta-approval-hidden', !needsInventory);
        donorWrap.classList.toggle('ta-approval-hidden', !needsCannibal);
        cannibalWraps.forEach((wrap) => wrap.classList.toggle('ta-approval-hidden', !needsCannibal));
        rotationWrap.classList.toggle('ta-approval-hidden', !needsRotation);
        availableTire.disabled = !needsInventory;
        availableTire.required = needsInventory;
        donorTire.disabled = !needsCannibal;
        donorTire.required = needsCannibal;
        cannibalInputs.forEach((input) => { input.disabled = !needsCannibal; input.required = needsCannibal; });
        targetVehicle.disabled = !needsRotation;
        targetVehicle.required = needsRotation;
        targetPosition.disabled = !needsRotation;
        targetPosition.required = needsRotation;

        newWorkOrderWrap.classList.remove('ta-approval-hidden');
        mechanic.required = true;
    };
    source.addEventListener('change', syncFields);
    syncFields();

    form.addEventListener('submit', () => {
        const button = modal.querySelector('[data-final-approval-submit]');
        if (!button) return;
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Approving…';
    });

    if (modal.dataset.openOnLoad === 'true' && window.bootstrap?.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(modal).show();
    }
});
</script>
