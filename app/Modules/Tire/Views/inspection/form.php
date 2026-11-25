<?php
$this->extend('master');

$request = $inspection->request ?? null;
$history = $inspection->history ?? [];
$policy = $inspection->policy ?? [];
$hash = rawurlencode((string) $inspection->hash_id);
$requestHash = rawurlencode((string) ($request->hash_id ?? ''));
$isEmpty = $inspection->tire_id === null;
$draftUrl = $editing ? site_url(ADMIN_AREA . '/tires/inspections/' . $hash) : site_url(ADMIN_AREA . '/tires/inspections');
$submitUrl = site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/submit');
$initialFinding = old('inspector_finding', $inspection->inspector_finding ?? '');
$currentOdometerValue = $request->current_odometer ?? null;
$currentOdometer = $currentOdometerValue === null ? '' : (string) $currentOdometerValue;
$inspectionDate = old('inspection_date', $inspection->inspection_date ?: date('Y-m-d'));
$pageTitle = $editing ? 'Continue tire inspection' : 'Record tire inspection';
$controls = [
    'crack_flag' => 'Crack',
    'wire_exposed_flag' => 'Wire exposed',
    'bulge_flag' => 'Bulge',
    'sidewall_damage_flag' => 'Sidewall damage',
    'puncture_flag' => 'Puncture',
    'cut_flag' => 'Cut',
    'uneven_wear_flag' => 'Uneven wear',
];
$defectIcons = [
    'crack_flag' => 'fa-bolt',
    'wire_exposed_flag' => 'fa-plug',
    'bulge_flag' => 'fa-circle-exclamation',
    'sidewall_damage_flag' => 'fa-triangle-exclamation',
    'puncture_flag' => 'fa-circle-dot',
    'cut_flag' => 'fa-scissors',
    'uneven_wear_flag' => 'fa-arrows-left-right',
];
$findings = [
    'SAFE_TO_RUN' => 'Safe to run',
    'MONITOR' => 'Monitor',
    'REPAIR_REQUIRED' => 'Repair required',
    'REPLACEMENT_REQUIRED' => 'Replacement required',
    'NO_FAULT_FOUND' => 'No fault found',
];
$statusRaw = strtoupper((string) ($inspection->status ?? 'DRAFT'));
$statusLabel = ucwords(strtolower(str_replace('_', ' ', $statusRaw)));
$statusTone = match (true) {
    in_array($statusRaw, ['DRAFT', 'RETURNED_FOR_REWORK'], true) => 'is-draft',
    in_array($statusRaw, ['SUBMITTED', 'VERIFIED', 'INSPECTED'], true) => 'is-progress',
    in_array($statusRaw, ['APPROVED', 'COMPLETED'], true) => 'is-success',
    $statusRaw === 'REJECTED' => 'is-danger',
    default => 'is-draft',
};
$fmtDate = static function ($value): string {
    if ($value === null || $value === '') return '—';
    $timestamp = strtotime((string) $value);
    return $timestamp === false ? (string) $value : date('d M Y', $timestamp);
};
$unit = static fn ($value, string $suffix, int $decimals = 2): string => ($value === null || $value === '') ? '—' : number_format((float) $value, $decimals) . $suffix;
$specBits = array_filter([
    $request->brand_name ?? null,
    $request->brand_category ?? null,
    trim((string) ($request->tire_size ?? '') . (($request->ply_rating ?? '') !== '' ? ' ' . $request->ply_rating . ' PR' : '')),
    $request->pattern ?? null,
], static fn ($value): bool => trim((string) $value) !== '');
$brandSpec = implode(' · ', array_map('strval', $specBits));
$vehicleType = ucwords(str_replace('_', ' ', (string) ($request->vehicle_type ?? $inspection->asset_type ?? 'truck')));
$complaint = trim((string) (($request->problem_description ?? '') ?: ($request->reason ?? '')));
$driverName = trim((string) ($request->driver_first_name ?? '') . ' ' . (string) ($request->driver_last_name ?? ''));
if ($driverName === '') $driverName = (string) ($request->driver_username ?? '');
$axleSide = array_filter([
    $request->axle_type ?? null,
    ($request->side ?? null) ? ucfirst((string) $request->side) : null,
], static fn ($value): bool => trim((string) $value) !== '');
$totalKm = $history['snapshot_total_km'] ?? null;
$lifeLimit = $policy['policy_total_life_km'] ?? null;
$lifePct = ($lifeLimit !== null && (float) $lifeLimit > 0 && $totalKm !== null)
    ? min(100, max(0, (int) round(((float) $totalKm / (float) $lifeLimit) * 100)))
    : null;
$lifeTone = $lifePct === null ? '' : ($lifePct >= 95 ? ' is-danger' : ($lifePct >= 75 ? ' is-warn' : ''));
?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-inspection.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="ti-page" data-preview-url="<?= esc($previewUrl) ?>" data-inspection-hash="<?= esc($inspection->hash_id) ?>" data-submit-url="<?= esc($submitUrl) ?>" data-empty="<?= $isEmpty ? '1' : '0' ?>" data-condition-status="<?= esc($request->condition_status ?? '') ?>">
    <x-page-head>
        <header class="ti-head">
            <div class="ti-head-main">
                <a class="ti-back" href="<?= esc($queueUrl) ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i> Inspection queue</a>
                <div class="ti-title-line">
                    <h1 class="ti-title"><?= esc($pageTitle) ?></h1>
                    <span class="ti-status <?= esc($statusTone) ?>"><?= esc($statusLabel) ?></span>
                </div>
                <div class="ti-subline">
                    <span>Inspection <strong><?= esc($inspection->inspection_number) ?></strong></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span>Request <strong><?= esc($request->request_number ?? '—') ?></strong></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span><?= esc($fmtDate($inspectionDate)) ?></span>
                    <span class="ti-dot" aria-hidden="true"></span>
                    <span><?= esc($vehicleType) ?></span>
                </div>
            </div>
            <div class="ti-head-actions">
                <span class="ti-verdict-pill is-pending" id="verdict-badge" role="status" aria-live="polite">Preview pending</span>
            </div>
        </header>
    </x-page-head>

    <div class="ti-layout">
        <div class="ti-main">
            <form id="inspection-form" method="post" enctype="multipart/form-data" action="<?= esc($draftUrl) ?>">
                <?= csrf_field() ?>
                <?php if ($editing): ?>
                    <input type="hidden" name="_method" value="PUT">
                <?php else: ?>
                    <input type="hidden" name="request_hash" value="<?= esc($request->hash_id ?? '') ?>">
                <?php endif ?>

                <section class="ti-card ti-context" aria-label="Request and vehicle context">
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
                                <span class="ti-context-strong"><?= esc($request->position_code ?? '—') ?></span>
                                <span class="ti-context-sub"><?= $axleSide === [] ? 'Position not recorded' : esc(implode(' · ', $axleSide)) ?></span>
                            </div>
                        </div>
                        <div class="ti-context-cell">
                            <span class="ti-context-icon" aria-hidden="true"><i class="fas fa-circle-dot"></i></span>
                            <div class="ti-context-copy">
                                <span class="ti-eyebrow">Tire</span>
                                <span class="ti-context-strong"><?= esc($request->serial_no ?? 'Empty position') ?></span>
                                <span class="ti-context-sub"><?= $brandSpec === '' ? 'No tire fitted at this position' : esc($brandSpec) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="ti-context-meta">
                        <div>
                            <span class="ti-eyebrow">Driver complaint</span>
                            <p><?= $complaint === '' ? 'No complaint text was recorded with this request.' : esc($complaint) ?></p>
                        </div>
                        <?php if ($driverName !== ''): ?>
                            <div>
                                <span class="ti-eyebrow">Reported by</span>
                                <p><?= esc($driverName) ?></p>
                            </div>
                        <?php endif ?>
                        <?php if (! empty($request->photo_path)): ?>
                            <div class="ti-context-action">
                                <a class="ti-link" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $requestHash . '/photo')) ?>" target="_blank" rel="noopener"><i class="fas fa-image" aria-hidden="true"></i> View complaint photo</a>
                            </div>
                        <?php endif ?>
                    </div>
                </section>

                <section class="ti-card" aria-labelledby="measurements-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-gauge-high"></i></span>
                        <div>
                            <h2 id="measurements-title">Measurements</h2>
                            <p>Enter the readings taken from the physical inspection.</p>
                        </div>
                    </div>
                    <div class="ti-card-body">
                        <?php if ($isEmpty): ?>
                            <div class="ti-empty-note mb-3"><i class="fas fa-circle-info" aria-hidden="true"></i><span>This is an empty position. Measurements are optional, but a finding is still required to close the request.</span></div>
                        <?php endif ?>
                        <div class="ti-grid">
                            <div class="ti-field">
                                <label class="ti-label" for="pressure_bar">Measured pressure <?php if (! $isEmpty): ?><span class="ti-req" aria-hidden="true">*</span><?php endif ?></label>
                                <div class="ti-input-wrap">
                                    <input class="form-control measurement-input" id="pressure_bar" name="pressure_bar" type="number" min="0" max="20" step="0.01" value="<?= esc(old('pressure_bar', $inspection->pressure_bar ?? '')) ?>" <?= $isEmpty ? '' : 'required' ?> aria-required="<?= $isEmpty ? 'false' : 'true' ?>" inputmode="decimal">
                                    <span class="ti-unit">bar</span>
                                </div>
                                <p class="ti-hint"><i class="fas fa-circle-info" aria-hidden="true"></i> Standard <?= esc($unit($policy['policy_pressure_standard'] ?? null, ' bar')) ?> · low <?= esc($unit($policy['policy_pressure_low'] ?? null, ' bar')) ?></p>
                            </div>
                            <div class="ti-field">
                                <label class="ti-label" for="tread_depth_mm">Measured tread depth <?php if (! $isEmpty): ?><span class="ti-req" aria-hidden="true">*</span><?php endif ?></label>
                                <div class="ti-input-wrap">
                                    <input class="form-control measurement-input" id="tread_depth_mm" name="tread_depth_mm" type="number" min="0" max="40" step="0.01" value="<?= esc(old('tread_depth_mm', $inspection->tread_depth_mm ?? '')) ?>" <?= $isEmpty ? '' : 'required' ?> aria-required="<?= $isEmpty ? 'false' : 'true' ?>" inputmode="decimal">
                                    <span class="ti-unit">mm</span>
                                </div>
                                <p class="ti-hint"><i class="fas fa-circle-info" aria-hidden="true"></i> Minimum <?= esc($unit($policy['policy_min_tread'] ?? null, ' mm')) ?> · trailer <?= esc($unit($policy['policy_min_trailer_tread'] ?? null, ' mm')) ?></p>
                            </div>
                            <div class="ti-field">
                                <label class="ti-label" for="tread_measured_at">Tread measured at</label>
                                <div class="ti-input-wrap">
                                    <select class="form-select" id="tread_measured_at" name="tread_measured_at">
                                        <option value="">Select location</option>
                                        <?php foreach (['inner', 'centre', 'outer', 'lowest'] as $location): ?>
                                            <option value="<?= $location ?>" <?= old('tread_measured_at', $inspection->tread_measured_at ?? '') === $location ? 'selected' : '' ?>><?= esc(ucfirst($location)) ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <p class="ti-hint"><i class="fas fa-ruler" aria-hidden="true"></i> Choose where the lowest reading was taken.</p>
                            </div>
                            <div class="ti-field">
                                <label class="ti-label" for="odometer">Odometer</label>
                                <div class="ti-input-wrap">
                                    <input class="form-control measurement-input" id="odometer" name="odometer" type="number" min="0" step="0.01" value="<?= esc(old('odometer', $inspection->odometer ?? $currentOdometer)) ?>" inputmode="decimal">
                                    <span class="ti-unit">km</span>
                                </div>
                                <p class="ti-hint"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i> Current record: <strong><?= $currentOdometer === '' ? 'Unknown' : esc($unit($currentOdometer, ' km')) ?></strong></p>
                            </div>
                            <div class="ti-field">
                                <label class="ti-label" for="inspection_date">Inspection date <span class="ti-req" aria-hidden="true">*</span></label>
                                <div class="ti-input-wrap">
                                    <input class="form-control" id="inspection_date" name="inspection_date" type="date" max="<?= date('Y-m-d') ?>" value="<?= esc($inspectionDate) ?>" required>
                                </div>
                                <p class="ti-hint"><i class="fas fa-calendar-day" aria-hidden="true"></i> Cannot be in the future.</p>
                            </div>
                            <div class="ti-field ti-field--wide">
                                <label class="ti-label" for="technical_notes">Technical notes</label>
                                <textarea class="form-control" id="technical_notes" name="technical_notes" rows="3" placeholder="Add observations that help the verifier understand the condition."><?= esc(old('technical_notes', $inspection->technical_notes ?? '')) ?></textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="ti-card" aria-labelledby="defects-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-triangle-exclamation"></i></span>
                        <div>
                            <h2 id="defects-title">Defects found</h2>
                            <p>Select every condition you can see on the tire.</p>
                        </div>
                        <span class="ti-defect-count" id="defect-count">No defects selected</span>
                    </div>
                    <div class="ti-card-body">
                        <div class="ti-defect-grid">
                            <?php foreach ($controls as $key => $label): ?>
                                <label class="ti-defect">
                                    <input class="defect-input" type="checkbox" name="<?= esc($key) ?>" value="1" <?= old($key, $inspection->{$key} ?? 0) ? 'checked' : '' ?>>
                                    <span class="ti-defect-icon" aria-hidden="true"><i class="fas <?= esc($defectIcons[$key] ?? 'fa-circle-exclamation') ?>"></i></span>
                                    <span class="ti-defect-label"><?= esc($label) ?></span>
                                </label>
                            <?php endforeach ?>
                        </div>
                    </div>
                </section>

                <section class="ti-card" aria-labelledby="photos-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-camera"></i></span>
                        <div>
                            <h2 id="photos-title">Evidence photos</h2>
                            <p>Attach clear photos of the tread, sidewall, and any defect.</p>
                        </div>
                        <span class="ti-card-aside-note">Optional</span>
                    </div>
                    <div class="ti-card-body">
                        <label class="ti-drop" id="ti-drop" for="photos">
                            <span class="ti-drop-icon" aria-hidden="true"><i class="fas fa-cloud-arrow-up"></i></span>
                            <strong>Drop photos here or click to browse</strong>
                            <span>JPG, PNG, or WEBP · maximum 8 MB per photo</span>
                            <input class="ti-file-input" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                        </label>
                        <div class="ti-file-list" id="ti-file-list" aria-live="polite"></div>
                        <div class="ti-caption-row">
                            <label class="visually-hidden" for="photo_caption">Photo caption</label>
                            <input class="form-control" type="text" id="photo_caption" name="photo_caption" placeholder="Optional caption for the uploaded photos">
                        </div>
                        <?php if (! empty($inspection->photos)): ?>
                            <div class="ti-photo-grid">
                                <?php foreach ($inspection->photos as $photo): ?>
                                    <a class="ti-photo" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/photo/' . (int) $photo->id)) ?>" target="_blank" rel="noopener">
                                        <img src="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/photo/' . (int) $photo->id)) ?>" alt="<?= esc($photo->caption ?: 'Inspection photo ' . (int) $photo->id) ?>" loading="lazy">
                                        <?php if (! empty($photo->caption)): ?><figcaption><?= esc($photo->caption) ?></figcaption><?php endif ?>
                                    </a>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>
                    </div>
                </section>

                <section class="ti-card" aria-labelledby="finding-title">
                    <div class="ti-card-head">
                        <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                        <div>
                            <h2 id="finding-title">Inspector finding</h2>
                            <p>Record your conclusion. If it differs from the system verdict, explain why.</p>
                        </div>
                    </div>
                    <div class="ti-card-body">
                        <div class="ti-finding-row">
                            <div class="ti-field">
                                <label class="ti-label" for="inspector_finding">Finding</label>
                                <select class="form-select ti-finding-select" name="inspector_finding" id="inspector_finding">
                                    <option value="">Select finding</option>
                                    <?php foreach ($findings as $key => $label): ?>
                                        <option value="<?= $key ?>" <?= $initialFinding === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <p class="ti-hint"><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i> The system verdict updates as you enter measurements.</p>
                            </div>
                            <div class="ti-override" id="override-wrap" hidden>
                                <label class="ti-label" for="override_reason">Override reason <span class="ti-req" aria-hidden="true">*</span></label>
                                <textarea class="form-control" name="override_reason" id="override_reason" rows="3" placeholder="Explain why your finding differs from the system recommendation (at least 20 characters)."><?= esc(old('override_reason', $inspection->override_reason ?? '')) ?></textarea>
                                <p class="ti-hint">Required when the finding differs from the system verdict.</p>
                            </div>
                        </div>

                        <div class="ti-negligence" id="negligence-wrap" hidden>
                            <span class="ti-negligence-icon" aria-hidden="true"><i class="fas fa-user-shield"></i></span>
                            <div class="ti-negligence-body">
                                <p id="negligence-message"></p>
                                <div class="ti-negligence-fields">
                                    <div class="ti-field">
                                        <label class="ti-label" for="driver_negligence_flag">Does driver negligence apply?</label>
                                        <select class="form-select" name="driver_negligence_flag" id="driver_negligence_flag">
                                            <option value="">Select yes or no</option>
                                            <option value="1" <?= old('driver_negligence_flag', (string) ($inspection->driver_negligence_flag ?? '')) === '1' ? 'selected' : '' ?>>Yes</option>
                                            <option value="0" <?= old('driver_negligence_flag', (string) ($inspection->driver_negligence_flag ?? '')) === '0' ? 'selected' : '' ?>>No</option>
                                        </select>
                                    </div>
                                    <div class="ti-field">
                                        <label class="ti-label" for="negligence_note">Reason / review note</label>
                                        <textarea class="form-control" name="negligence_note" id="negligence_note" rows="2" placeholder="Add the review note for the supervisor."><?= esc(old('negligence_note', $inspection->negligence_note ?? '')) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="ti-actionbar">
                    <span class="ti-action-note"><i class="fas fa-lock" aria-hidden="true"></i> Verdict and policy values freeze when you submit.</span>
                    <div class="ti-actions">
                        <a class="ti-btn ti-btn--ghost" href="<?= esc($queueUrl) ?>">Cancel</a>
                        <button class="ti-btn ti-btn--outline" type="submit"><i class="fas fa-floppy-disk ti-btn-icon" aria-hidden="true"></i> Save draft</button>
                        <button class="ti-btn ti-btn--primary" type="button" id="submit-finding"><i class="fas fa-paper-plane ti-btn-icon" aria-hidden="true"></i><span class="spinner-border spinner-border-sm ti-spinner" aria-hidden="true"></span> Submit finding</button>
                    </div>
                </div>
            </form>
        </div>

        <aside class="ti-aside" aria-label="Inspection summary">
            <section class="ti-card ti-verdict-card" aria-labelledby="verdict-title">
                <div class="ti-card-body" aria-live="polite">
                    <div class="ti-verdict-head">
                        <span class="ti-eyebrow" id="verdict-title">System verdict</span>
                        <span class="ti-live-dot">Live preview</span>
                    </div>
                    <div class="mb-2">
                        <span class="ti-verdict-pill is-pending" id="verdict-badge-panel">Preview pending</span>
                    </div>
                    <p class="ti-verdict-reason" id="verdict-reason">Enter measurements and defects to preview the policy verdict.</p>
                    <div class="ti-severity" id="verdict-severity" data-tone="safe" aria-hidden="true">
                        <span></span><span></span><span></span><span></span>
                    </div>
                    <div class="ti-severity-labels" aria-hidden="true">
                        <span>Low</span><span>Medium</span><span>High</span><span>Critical</span>
                    </div>
                    <div class="ti-verdict-foot">
                        <span>Severity</span>
                        <strong id="verdict-severity-label">Waiting for data</strong>
                    </div>
                </div>
            </section>

            <section class="ti-card" aria-labelledby="history-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-clock-rotate-left"></i></span>
                    <div>
                        <h2 id="history-title">Tire history</h2>
                        <p>Snapshot captured when the finding is submitted.</p>
                    </div>
                </div>
                <div class="ti-card-body">
                    <dl class="ti-mini-list">
                        <div class="ti-mini-row"><dt>Installed</dt><dd><?= esc($fmtDate($history['snapshot_installed_date'] ?? null)) ?></dd></div>
                        <div class="ti-mini-row"><dt>Installed odometer</dt><dd><?= esc($unit($history['snapshot_installed_km'] ?? null, ' km')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Current segment</dt><dd><?= esc($unit($history['snapshot_segment_km'] ?? null, ' km')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Total tire life</dt><dd><?= esc($unit($totalKm, ' km')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Time in service</dt><dd><?= ($history['snapshot_days_in_service'] ?? null) === null ? '—' : esc((int) $history['snapshot_days_in_service'] . ' days') ?></dd></div>
                        <div class="ti-mini-row"><dt>Repair cost</dt><dd><?= ($history['snapshot_repair_cost'] ?? null) === null ? '—' : esc($unit($history['snapshot_repair_cost'], ' ETB')) ?></dd></div>
                    </dl>
                    <?php if ($lifePct !== null): ?>
                        <div class="ti-meter<?= esc($lifeTone) ?>" role="progressbar" aria-label="Total tire life used" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $lifePct ?>">
                            <span style="width: <?= (int) $lifePct ?>%"></span>
                        </div>
                        <div class="ti-meter-meta"><span>Life used</span><span><?= (int) $lifePct ?>% of <?= esc($unit($lifeLimit, ' km', 0)) ?></span></div>
                    <?php endif ?>
                    <p class="ti-policy-note">Repair cost is the tyre-related maintenance cost at vehicle level.</p>
                </div>
            </section>

            <section class="ti-card" aria-labelledby="policy-title">
                <div class="ti-card-head">
                    <span class="ti-card-icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2 id="policy-title">Policy preview</h2>
                        <p>The rules the verdict is checked against.</p>
                    </div>
                </div>
                <div class="ti-card-body">
                    <dl class="ti-mini-list">
                        <div class="ti-mini-row"><dt>Minimum tread</dt><dd><?= esc($unit($policy['policy_min_tread'] ?? null, ' mm')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Trailer minimum</dt><dd><?= esc($unit($policy['policy_min_trailer_tread'] ?? null, ' mm')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Standard pressure</dt><dd><?= esc($unit($policy['policy_pressure_standard'] ?? null, ' bar')) ?></dd></div>
                        <div class="ti-mini-row"><dt>Truck limit</dt><dd><?= esc($unit($policy['policy_truck_limit_km'] ?? null, ' km', 0)) ?></dd></div>
                        <div class="ti-mini-row"><dt>Total life</dt><dd><?= esc($unit($policy['policy_total_life_km'] ?? null, ' km', 0)) ?></dd></div>
                    </dl>
                    <p class="ti-policy-note">Values are frozen at submit so the approval record keeps the policy in force today.</p>
                </div>
            </section>
        </aside>
    </div>
</div>
<script>
(() => {
    const root = document.querySelector('.ti-page[data-preview-url]');
    const form = document.getElementById('inspection-form');
    if (!root || !form) return;

    const fields = ['pressure_bar', 'tread_depth_mm', 'odometer', 'inspection_date', 'tread_measured_at', 'inspector_finding'];
    const defects = ['crack_flag', 'wire_exposed_flag', 'bulge_flag', 'sidewall_damage_flag', 'puncture_flag', 'cut_flag', 'uneven_wear_flag'];
    const badge = document.getElementById('verdict-badge');
    const panelBadge = document.getElementById('verdict-badge-panel');
    const reasonEl = document.getElementById('verdict-reason');
    const severityEl = document.getElementById('verdict-severity');
    const severityLabel = document.getElementById('verdict-severity-label');
    const overrideWrap = document.getElementById('override-wrap');
    const negligenceWrap = document.getElementById('negligence-wrap');
    const findingSelect = document.getElementById('inspector_finding');
    const submitButton = document.getElementById('submit-finding');
    const defectCount = document.getElementById('defect-count');
    const photoInput = document.getElementById('photos');
    const fileList = document.getElementById('ti-file-list');
    const dropZone = document.getElementById('ti-drop');
    let timer;

    const severityFor = (verdict) => {
        if (verdict.safety_fail) return {tone: 'is-danger', meter: 'danger', level: 4, label: 'Critical'};
        switch (String(verdict.system_recommendation || '').toUpperCase()) {
            case 'SAFE_TO_RUN': return {tone: 'is-safe', meter: 'safe', level: 1, label: 'Low'};
            case 'MONITOR': return {tone: 'is-monitor', meter: 'monitor', level: 2, label: 'Medium'};
            case 'REPAIR': return {tone: 'is-repair', meter: 'repair', level: 3, label: 'High'};
            case 'REPLACE': return {tone: 'is-replace', meter: 'replace', level: 4, label: 'Critical'};
            case 'ROTATE_TO_TRAILER': return {tone: 'is-info', meter: 'monitor', level: 2, label: 'Medium'};
            default: return {tone: 'is-pending', meter: 'safe', level: 0, label: 'Waiting for data'};
        }
    };

    const setVerdict = (verdict) => {
        const label = String(verdict.system_recommendation || 'Preview pending').replaceAll('_', ' ');
        const meta = severityFor(verdict);
        [badge, panelBadge].forEach((element) => {
            if (!element) return;
            element.textContent = label;
            element.className = 'ti-verdict-pill ' + meta.tone;
        });
        if (reasonEl) reasonEl.textContent = verdict.recommendation_reason || 'Enter measurements and defects to preview the policy verdict.';
        if (severityLabel) severityLabel.textContent = meta.label;
        if (severityEl) {
            severityEl.dataset.tone = meta.meter;
            severityEl.querySelectorAll('span').forEach((segment, index) => {
                segment.classList.toggle('is-on', index < meta.level);
            });
        }
    };

    const evaluateMirror = (inputs, flags, result) => {
        const policy = result.policy || {};
        const history = result.history || {};
        const asset = <?= json_encode(strtolower((string) $inspection->asset_type)) ?>;
        const pressure = inputs.pressure_bar === '' ? null : Number(inputs.pressure_bar);
        const tread = inputs.tread_depth_mm === '' ? null : Number(inputs.tread_depth_mm);
        const segment = Number(history.snapshot_segment_km || 0);
        const total = Number(history.snapshot_total_km || 0);
        const truckLimit = Number(policy.policy_truck_limit_km || 0);
        const totalLife = Number(policy.policy_total_life_km || 0);
        const minimumTread = Number(policy.policy_min_tread || 0);
        const trailerMinimum = Number(policy.policy_min_trailer_tread || 0);
        const standard = Number(policy.policy_pressure_standard || 0);
        const lowPressure = Number(policy.policy_pressure_low || 0);
        const deviation = pressure === null || standard <= 0 ? 0 : ((standard - pressure) / standard) * 100;
        const candidate = deviation >= Number(policy.policy_low_warning_percent || 0);
        const empty = root.dataset.empty === '1';
        if (empty) {
            const replace = ['REPLACEMENT_REQUIRED', 'REPLACE'].includes((inputs.inspector_finding || '').toUpperCase());
            return {safety_fail: false, system_recommendation: replace ? 'REPLACE' : 'SAFE_TO_RUN', recommendation_reason: replace ? 'Inspector requires a replacement for the empty position' : 'No fault found at the empty position', severity: 'LOW', rotation_eligible: false, driver_negligence_candidate: false, pressure_deviation_percent: deviation};
        }
        const condition = (root.dataset.conditionStatus || '').toUpperCase();
        const hardSafety = flags.wire_exposed_flag || flags.bulge_flag || flags.sidewall_damage_flag;
        if (hardSafety) return {safety_fail: true, system_recommendation: 'REPLACE', recommendation_reason: 'Wire exposed / bulge / sidewall damage — unsafe to run', severity: 'CRITICAL', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (tread !== null && tread < minimumTread) return {safety_fail: false, system_recommendation: 'REPLACE', recommendation_reason: `Tread ${tread.toFixed(2)} mm below ${minimumTread.toFixed(2)} mm limit`, severity: 'HIGH', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (totalLife > 0 && total >= totalLife) return {safety_fail: false, system_recommendation: 'REPLACE', recommendation_reason: `Total life ${total.toFixed(0)} km reached ${totalLife.toFixed(0)} km`, severity: 'HIGH', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        const canRotate = asset === 'truck' && segment >= truckLimit && truckLimit > 0 && total < totalLife && totalLife > 0 && tread !== null && tread >= trailerMinimum && !['REPAIRABLE', 'SCRAP', 'SCRAPPED'].includes(condition);
        if (canRotate) return {safety_fail: false, system_recommendation: 'ROTATE_TO_TRAILER', recommendation_reason: `${history.snapshot_brand_category || 'Custom'} truck limit ${truckLimit.toFixed(0)} km reached; ${Math.max(0, totalLife - total).toFixed(0)} km trailer life remaining`, severity: 'MEDIUM', rotation_eligible: true, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (flags.puncture_flag || flags.cut_flag || flags.crack_flag) return {safety_fail: false, system_recommendation: 'REPAIR', recommendation_reason: 'Repairable puncture, cut, or crack found', severity: 'MEDIUM', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (pressure !== null && pressure < lowPressure) return {safety_fail: false, system_recommendation: 'MONITOR', recommendation_reason: `Pressure ${pressure.toFixed(2)} bar below ${lowPressure.toFixed(2)} bar (${Math.max(0, deviation).toFixed(1)}% under standard)`, severity: 'MEDIUM', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (flags.uneven_wear_flag) return {safety_fail: false, system_recommendation: 'MONITOR', recommendation_reason: 'Uneven wear — check alignment and pressure habit', severity: 'MEDIUM', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        if (asset === 'truck' && truckLimit > 0 && segment >= truckLimit * 0.9) return {safety_fail: false, system_recommendation: 'MONITOR', recommendation_reason: `Approaching truck limit (${segment.toFixed(0)}/${truckLimit.toFixed(0)} km)`, severity: 'LOW', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
        return {safety_fail: false, system_recommendation: 'SAFE_TO_RUN', recommendation_reason: 'Measurements and condition are within policy limits', severity: 'LOW', rotation_eligible: false, driver_negligence_candidate: candidate, pressure_deviation_percent: deviation};
    };

    const update = async () => {
        const params = new URLSearchParams({hash: root.dataset.inspectionHash, asset_type: <?= json_encode((string) $inspection->asset_type) ?>});
        fields.forEach((name) => { const field = document.getElementById(name); if (field && field.value !== '') params.set(name, field.value); });
        const inputs = {};
        fields.forEach((name) => { const field = document.getElementById(name); inputs[name] = field?.value ?? ''; });
        const flags = {};
        defects.forEach((name) => { const field = form.querySelector(`[name="${name}"]`); flags[name] = !!field?.checked; params.set(name, flags[name] ? '1' : '0'); });
        try {
            const response = await fetch(root.dataset.previewUrl + '?' + params.toString(), {headers: {'Accept': 'application/json'}});
            const result = await response.json();
            if (!result.success) {
                setVerdict({safety_fail: false, system_recommendation: 'PREVIEW UNAVAILABLE', recommendation_reason: 'The verdict preview is unavailable right now. You can still save or submit the inspection.', severity: 'LOW'});
                return;
            }
            const verdict = evaluateMirror(inputs, flags, result);
            setVerdict(verdict);
            const finding = findingSelect.value;
            const matching = verdict.system_recommendation === 'SAFE_TO_RUN'
                ? ['SAFE_TO_RUN', 'NO_FAULT_FOUND'].includes(finding)
                : verdict.system_recommendation === 'MONITOR'
                    ? finding === 'MONITOR'
                    : verdict.system_recommendation === 'REPAIR'
                        ? finding === 'REPAIR_REQUIRED'
                        : ['ROTATE_TO_TRAILER', 'REPLACE'].includes(verdict.system_recommendation)
                            ? finding === 'REPLACEMENT_REQUIRED'
                            : true;
            overrideWrap.hidden = !finding || matching;
            negligenceWrap.hidden = !verdict.driver_negligence_candidate;
            if (verdict.driver_negligence_candidate) {
                document.getElementById('negligence-message').textContent = `Pressure is ${Number(verdict.pressure_deviation_percent || 0).toFixed(1)}% below standard. Per 12.10 this can increase fuel consumption by about 2%. Confirm whether driver negligence applies.`;
            }
        } catch (_) {
            setVerdict({safety_fail: false, system_recommendation: 'PREVIEW UNAVAILABLE', recommendation_reason: 'The verdict preview could not be reached. You can still save or submit the inspection.', severity: 'LOW'});
        }
    };

    const syncDefects = () => {
        let count = 0;
        form.querySelectorAll('.defect-input').forEach((input) => {
            const tile = input.closest('.ti-defect');
            if (tile) tile.classList.toggle('is-checked', input.checked);
            if (input.checked) count++;
        });
        if (defectCount) {
            defectCount.textContent = count === 0 ? 'No defects selected' : `${count} defect${count === 1 ? '' : 's'} selected`;
            defectCount.classList.toggle('is-active', count > 0);
        }
    };

    const formatSize = (bytes) => bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) + ' KB';
    const renderFiles = () => {
        if (!fileList || !photoInput) return;
        fileList.innerHTML = '';
        Array.from(photoInput.files || []).forEach((file) => {
            const chip = document.createElement('span');
            chip.className = 'ti-file-chip';
            chip.innerHTML = '<i class="fas fa-image" aria-hidden="true"></i><span></span><small></small>';
            chip.querySelector('span').textContent = file.name;
            chip.querySelector('small').textContent = formatSize(file.size);
            fileList.appendChild(chip);
        });
    };

    photoInput?.addEventListener('change', renderFiles);
    if (dropZone && photoInput) {
        ['dragenter', 'dragover'].forEach((eventName) => dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.add('is-dragging');
        }));
        ['dragleave', 'drop'].forEach((eventName) => dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.remove('is-dragging');
        }));
        dropZone.addEventListener('drop', (event) => {
            if (!event.dataTransfer?.files?.length) return;
            photoInput.files = event.dataTransfer.files;
            renderFiles();
        });
    }

    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(update, 250); });
    form.addEventListener('change', () => { clearTimeout(timer); timer = setTimeout(update, 60); });
    form.querySelectorAll('.defect-input').forEach((input) => input.addEventListener('change', syncDefects));

    submitButton?.addEventListener('click', () => {
        if (!form.reportValidity()) return;
        const methodOverride = form.querySelector('input[name="_method"]');
        if (methodOverride) methodOverride.remove();
        form.action = root.dataset.submitUrl;
        form.method = 'post';
        submitButton.classList.add('is-loading');
        submitButton.disabled = true;
        form.submit();
    });

    syncDefects();
    renderFiles();
    update();
})();
</script>
<?php $this->endSection() ?>
