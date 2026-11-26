<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check-workspace.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check-detail.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
$overallStatus = (string) $header->overall_status;
$overallClass = match ($overallStatus) {
    'SAFETY_FAIL' => 'fail',
    'WARNING'     => 'warning',
    default       => 'ok',
};
$damageLabels = \App\Modules\Tire\Constants\TireDailyCheckValues::DAMAGE_FLAGS;
$isSubmitted = (string) $header->status === \App\Modules\Tire\Constants\TireDailyCheckValues::STATUS_SUBMITTED;
$totalPositions = count($items);
$positionsChecked = (int) $header->positions_checked;
$coveragePct = $totalPositions > 0 ? (int) min(100, round(($positionsChecked / $totalPositions) * 100)) : 0;
$checkDateTs = strtotime((string) $header->check_date);
$checkDateLabel = $checkDateTs === false ? (string) $header->check_date : date('d M Y', $checkDateTs);
$submittedTs = ! empty($header->submitted_at) ? strtotime((string) $header->submitted_at) : false;
$submittedLabel = $submittedTs === false ? null : date('d M Y · g:i a', $submittedTs);
$vehicleModelLabel = trim((string) ($header->vehicle_brand ?? '') . ' ' . (string) ($header->vehicle_model ?? ''));
$vehicleTypeLabel = ! empty($header->vehicle_type) ? ucwords(str_replace('_', ' ', (string) $header->vehicle_type)) : '';
$driverNote = implode(' · ', array_filter([
    trim((string) ($header->employee_number ?? '')),
    trim((string) ($header->job_title ?? '')),
]));
$assetType = ! empty($header->vehicle_type)
    ? (\App\Modules\Tire\Constants\TireDailyCheckValues::ASSET_TYPE_BY_VEHICLE[$header->vehicle_type] ?? null)
    : null;
$policyDefaults = \App\Modules\Tire\Constants\TireDailyCheckValues::POLICY_DEFAULTS;
$snapshotPressure = null;
$snapshotLow = null;
$snapshotTread = null;
foreach ($items as $snapshotItem) {
    if ($snapshotPressure === null && $snapshotItem->policy_pressure_used !== null) {
        $snapshotPressure = (float) $snapshotItem->policy_pressure_used;
    }
    if ($snapshotLow === null && $snapshotItem->policy_low_pressure_used !== null) {
        $snapshotLow = (float) $snapshotItem->policy_low_pressure_used;
    }
    if ($snapshotTread === null && $snapshotItem->policy_min_tread_used !== null) {
        $snapshotTread = (float) $snapshotItem->policy_min_tread_used;
    }
    if ($snapshotPressure !== null && $snapshotLow !== null && $snapshotTread !== null) {
        break;
    }
}
$policyPressure = $snapshotPressure ?? (float) $policyDefaults['standard_tire_pressure'];
$policyLow = $snapshotLow ?? (float) $policyDefaults['low_pressure_value'];
$policyTread = $snapshotTread ?? (float) ($assetType === 'trailer'
    ? $policyDefaults['minimum_trailer_tread_depth']
    : $policyDefaults['minimum_truck_tread_depth']);
$overrideChecked = (bool) old('override_duplicate');
$flashMessage = session()->getFlashdata('message');
$flashError = session()->getFlashdata('error');
$flashErrors = session()->getFlashdata('errors');
$checkNumber = trim((string) ($header->check_number ?? '')) !== '' ? (string) $header->check_number : 'TDC-' . $header->id;
?>
<div class="tdc-page tdcw-page tdcd-page">
    <x-page-head>
        <header class="tdcw-head">
            <div class="tdcw-head-main">
                <a class="tdcw-back" href="<?= url_to('tire-daily-check-list') ?>"><i class="fas fa-arrow-left-long" aria-hidden="true"></i> Driver Daily Check</a>
                <div class="tdcw-title-line">
                    <h1 class="tdcw-title"><?= esc($checkNumber) ?></h1>
                    <span class="tdcw-status <?= $isSubmitted ? 'is-submitted' : 'is-draft' ?>"><?= $isSubmitted ? 'Submitted' : 'Draft' ?></span>
                </div>
                <div class="tdcw-subline">
                    <span><i class="fas fa-truck" aria-hidden="true"></i><strong><?= esc($header->plate_number ?? 'Unknown vehicle') ?></strong><?= $vehicleModelLabel !== '' ? ' · ' . esc($vehicleModelLabel) : '' ?></span>
                    <span class="tdcw-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-user" aria-hidden="true"></i><?= esc($header->driver_name ?? 'No driver recorded') ?></span>
                    <span class="tdcw-dot" aria-hidden="true"></span>
                    <span><i class="fas fa-calendar-day" aria-hidden="true"></i><?= esc($checkDateLabel) ?></span>
                    <?php if (! empty($header->location)): ?>
                        <span class="tdcw-dot" aria-hidden="true"></span>
                        <span><i class="fas fa-location-dot" aria-hidden="true"></i><?= esc($header->location) ?></span>
                    <?php endif ?>
                </div>
            </div>
            <div class="tdcw-head-actions">
                <span class="tdcw-overall-pill is-<?= esc($overallClass) ?>">Overall <?= esc(str_replace('_', ' ', $overallStatus)) ?></span>
                <?php if ($canEdit): ?>
                    <a class="tdcw-btn tdcw-btn--outline" href="<?= url_to('tire-daily-check-edit', $header->hash_id) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a>
                <?php endif ?>
                <?php if ($canSubmit): ?>
                    <a class="tdcw-btn tdcw-btn--primary" href="#tdcd-submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit check</a>
                <?php endif ?>
            </div>
        </header>
    </x-page-head>

    <?php if ($flashMessage): ?>
        <div class="tdcd-flash" role="status"><i class="fas fa-circle-check" aria-hidden="true"></i><span><?= esc($flashMessage) ?></span></div>
    <?php endif ?>
    <?php if (! empty($flashErrors)): ?>
        <div class="tdcw-error" role="alert">
            <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
            <ul class="mb-0"><?php foreach ((array) $flashErrors as $flashErrorItem): ?><li><?= esc($flashErrorItem) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <?php if (! empty($flashError)): ?>
        <div class="tdcw-error" role="alert"><i class="fas fa-circle-exclamation" aria-hidden="true"></i><span><?= esc($flashError) ?></span></div>
    <?php endif ?>

    <div class="tdcw-layout">
        <div class="tdcw-main">
            <section class="tdcw-card tdcd-overview-card" aria-labelledby="tdcd-overview-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-circle-info"></i></span>
                    <div>
                        <h2 id="tdcd-overview-title">Check details</h2>
                        <p>Who performed the check, on which vehicle, and when it was recorded.</p>
                    </div>
                    <span class="tdcw-card-note"><?= esc($checkDateLabel) ?></span>
                </div>
                <div class="tdcw-card-body">
                    <div class="tdcd-facts">
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-id-card"></i></span>
                            <div class="tdcd-fact-body">
                                <small>Driver</small>
                                <strong><?= esc($header->driver_name ?? 'No driver recorded') ?></strong>
                                <span><?= $driverNote !== '' ? esc($driverNote) : 'Driver not linked' ?></span>
                            </div>
                        </div>
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-truck"></i></span>
                            <div class="tdcd-fact-body">
                                <small>Vehicle</small>
                                <strong><?= esc($header->plate_number ?? '—') ?></strong>
                                <span><?= esc(trim($vehicleModelLabel . ($vehicleTypeLabel !== '' ? ' · ' . $vehicleTypeLabel : '')) ?: 'Vehicle details unavailable') ?></span>
                            </div>
                        </div>
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-gauge-high"></i></span>
                            <div class="tdcd-fact-body">
                                <small>Odometer</small>
                                <strong><?= $header->odometer === null ? '—' : esc(number_format((float) $header->odometer, 2) . ' km') ?></strong>
                                <span>Recorded at check</span>
                            </div>
                        </div>
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-location-dot"></i></span>
                            <div class="tdcd-fact-body">
                                <small>Location</small>
                                <strong><?= ! empty($header->location) ? esc($header->location) : '—' ?></strong>
                                <span>Yard or checkpoint</span>
                            </div>
                        </div>
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-calendar-day"></i></span>
                            <div class="tdcd-fact-body">
                                <small>Check date</small>
                                <strong><?= esc($checkDateLabel) ?></strong>
                                <span>Daily check date</span>
                            </div>
                        </div>
                        <div class="tdcd-fact">
                            <span class="tdcd-fact-icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
                            <div class="tdcd-fact-body">
                                <small><?= $isSubmitted ? 'Submitted' : 'Status' ?></small>
                                <strong><?= $isSubmitted ? esc($submittedLabel ?? 'Submitted') : 'Not submitted' ?></strong>
                                <span><?= $isSubmitted ? 'Locked snapshot' : 'Still a draft' ?></span>
                            </div>
                        </div>
                    </div>

                    <?php if (! empty($header->remarks)): ?>
                        <div class="tdcd-note">
                            <strong>Header remarks</strong>
                            <p><?= esc($header->remarks) ?></p>
                        </div>
                    <?php endif ?>

                    <?php if ((int) $header->override_duplicate === 1): ?>
                        <div class="tdcd-override-note" role="note">
                            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                            <div><strong>Duplicate check override:</strong> <?= esc($header->override_reason ?? 'No reason recorded') ?></div>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <section class="tdcw-card" aria-labelledby="tdcd-positions-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-clipboard-list"></i></span>
                    <div>
                        <h2 id="tdcd-positions-title">Positions and measurements</h2>
                        <p>The pressure, tread and damage readings captured with this check.</p>
                    </div>
                    <span class="tdcw-card-note"><?= (int) $totalPositions ?> position<?= $totalPositions === 1 ? '' : 's' ?></span>
                </div>
                <div class="tdcw-card-body">
                    <?php if ($items === []): ?>
                        <div class="tdcw-empty">
                            <span class="tdcw-empty-icon" aria-hidden="true"><i class="fas fa-truck-moving"></i></span>
                            <strong>No positions recorded</strong>
                            <span>This check has no tire position lines yet.</span>
                        </div>
                    <?php else: ?>
                        <div class="tdcd-pos-grid">
                            <?php foreach ($items as $item): ?>
                                <?php
                                $status = (string) $item->flag_status;
                                $statusClass = $status === 'SAFETY_FAIL' ? 'fail' : ($status === 'WARNING' ? 'warning' : 'ok');
                                $cardClass = $status === 'SAFETY_FAIL' ? 'has-fail' : ($status === 'WARNING' ? 'has-warning' : '');
                                $isMissing = (int) $item->is_missing === 1;
                                $damage = [];
                                foreach ($damageLabels as $field => $label) {
                                    if ((int) $item->{$field} === 1) {
                                        $damage[] = $label;
                                    }
                                }
                                $request = $requestsByItem[(int) $item->id] ?? null;
                                $serial = $item->serial_no ?? $item->tire_serial_no ?? null;
                                $itemPressure = $item->policy_pressure_used !== null ? (float) $item->policy_pressure_used : $policyPressure;
                                $itemTread = $item->policy_min_tread_used !== null ? (float) $item->policy_min_tread_used : $policyTread;
                                ?>
                                <article class="tdcd-pos <?= esc(trim($cardClass)) ?>">
                                    <header class="tdcd-pos-head">
                                        <span class="tdcd-pos-code"><?= esc($item->position_code ?? '—') ?></span>
                                        <span class="tdcd-pos-side"><?= esc(! empty($item->side) ? ucfirst((string) $item->side) : '—') ?></span>
                                        <span class="tdc-flag-badge <?= esc($status) ?>"><?= esc(str_replace('_', ' ', $status)) ?></span>
                                    </header>
                                    <div class="tdcd-pos-body">
                                        <div class="tdcd-pos-serial">
                                            <i class="fas fa-circle-dot" aria-hidden="true"></i>
                                            <?php if (! empty($item->tire_hash_id) && ! empty($serial)): ?>
                                                <a href="<?= url_to('tire-master-show', $item->tire_hash_id) ?>"><?= esc($serial) ?></a>
                                            <?php else: ?>
                                                <span class="<?= empty($serial) ? 'is-empty' : '' ?>"><?= esc($serial ?: 'No tire fitted') ?></span>
                                            <?php endif ?>
                                        </div>
                                        <div class="tdcd-readings">
                                            <div class="tdcd-reading<?= $item->pressure_bar === null ? ' is-empty' : '' ?>">
                                                <small>Pressure</small>
                                                <strong><?= $item->pressure_bar === null ? '—' : esc(number_format((float) $item->pressure_bar, 2)) ?><span>bar</span></strong>
                                                <em><?= esc(number_format($itemPressure, 2)) ?> bar target</em>
                                            </div>
                                            <div class="tdcd-reading<?= $item->tread_depth_mm === null ? ' is-empty' : '' ?>">
                                                <small>Tread</small>
                                                <strong><?= $item->tread_depth_mm === null ? '—' : esc(number_format((float) $item->tread_depth_mm, 2)) ?><span>mm</span></strong>
                                                <em><?= esc(number_format($itemTread, 2)) ?> mm minimum</em>
                                            </div>
                                        </div>
                                        <div class="tdcd-chips">
                                            <?php if ($isMissing): ?>
                                                <span class="tdcd-chip is-missing"><i class="fas fa-circle-xmark" aria-hidden="true"></i>Tire missing</span>
                                            <?php endif ?>
                                            <?php foreach ($damage as $damageLabel): ?>
                                                <span class="tdcd-chip"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i><?= esc($damageLabel) ?></span>
                                            <?php endforeach ?>
                                            <?php if (! $isMissing && $damage === [] && ! empty($serial)): ?>
                                                <span class="tdcd-chip is-neutral"><i class="fas fa-circle-check" aria-hidden="true"></i>No damage recorded</span>
                                            <?php endif ?>
                                        </div>
                                        <?php if (! empty($item->flag_reason)): ?>
                                            <p class="tdcd-pos-reason"><?= esc($item->flag_reason) ?></p>
                                        <?php endif ?>
                                        <?php if (! empty($item->remarks)): ?>
                                            <p class="tdcd-pos-remark"><strong>Remark:</strong> <?= esc($item->remarks) ?></p>
                                        <?php endif ?>
                                    </div>
                                    <footer class="tdcd-pos-foot">
                                        <span><i class="fas fa-shield-halved" aria-hidden="true"></i><?= esc(number_format($itemPressure, 2)) ?> bar · min <?= esc(number_format($itemTread, 2)) ?> mm</span>
                                        <?php if ($request !== null): ?>
                                            <span class="tdcd-pos-req"><i class="fas fa-file-circle-check" aria-hidden="true"></i><?= esc($request->request_number) ?></span>
                                        <?php endif ?>
                                    </footer>
                                </article>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <?php if ($canRequest): ?>
                <?php
                $flaggedItems = array_values(array_filter($items, static fn ($item): bool => $item->flag_status !== 'OK'));
                $pending = array_values(array_filter($flaggedItems, static fn ($item): bool => (int) $item->request_needed === 0 && $item->tire_request_id === null));
                ?>
                <section class="tdcw-card tdc-request-card" aria-labelledby="tdcd-request-title">
                    <div class="tdc-request-head">
                        <div class="tdc-request-heading">
                            <span class="tdc-request-icon"><i class="fas fa-file-circle-plus" aria-hidden="true"></i></span>
                            <div>
                                <h3 class="h6 mb-1" id="tdcd-request-title">Create tire request</h3>
                                <p class="mb-0">Choose flagged tire positions that need a replacement or inspection request.</p>
                            </div>
                            <span class="tdc-request-count"><?= count($pending) ?> available</span>
                        </div>
                        <form method="post" action="<?= url_to('tire-daily-check-create-requests', $header->hash_id) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="all" value="1">
                            <button class="btn btn-outline-primary rounded-pill px-3" type="submit" <?= $pending === [] ? 'disabled' : '' ?>><i class="fas fa-list-check me-1" aria-hidden="true"></i>Create all</button>
                        </form>
                    </div>
                    <?php if ($flaggedItems === []): ?>
                        <div class="tdc-request-empty"><span class="tdc-request-empty-icon"><i class="fas fa-circle-check" aria-hidden="true"></i></span><div><strong>No flagged positions</strong><span>Every checked tire is within the current policy limits.</span></div></div>
                    <?php else: ?>
                        <form method="post" action="<?= url_to('tire-daily-check-create-requests', $header->hash_id) ?>" id="tdc-request-form">
                            <?= csrf_field() ?>
                            <div class="tdc-request-picker">
                                <?php foreach ($flaggedItems as $item): ?>
                                    <?php
                                    $already = (int) $item->request_needed === 1 || $item->tire_request_id !== null;
                                    $requestFlag = str_replace('_', ' ', (string) $item->flag_status);
                                    $requestFlagClass = $item->flag_status === 'SAFETY_FAIL' ? 'fail' : 'warning';
                                    ?>
                                    <label class="tdc-request-option <?= $already ? 'is-requested' : '' ?>" for="tdc-request-item-<?= (int) $item->id ?>">
                                        <input class="form-check-input" type="checkbox" id="tdc-request-item-<?= (int) $item->id ?>" name="line_ids[]" value="<?= (int) $item->id ?>" <?= $already ? 'disabled' : '' ?>>
                                        <span class="tdc-request-info">
                                            <span class="tdc-request-primary"><strong><?= esc($item->position_code ?? '-') ?></strong><span class="tdc-badge <?= $requestFlagClass ?>"><?= esc($requestFlag) ?></span></span>
                                            <span class="tdc-request-reason"><?= esc($item->flag_reason ?: 'Review this tire position') ?></span>
                                            <?php if (! empty($item->serial_no ?? $item->tire_serial_no ?? null)): ?><span class="tdc-request-serial"><i class="fas fa-circle-dot" aria-hidden="true"></i><?= esc($item->serial_no ?? $item->tire_serial_no) ?></span><?php endif ?>
                                        </span>
                                        <?php if ($already): ?><span class="tdc-requested-pill"><i class="fas fa-check" aria-hidden="true"></i>Already requested</span><?php else: ?><span class="tdc-request-select-hint">Select</span><?php endif ?>
                                    </label>
                                <?php endforeach ?>
                            </div>
                            <div class="tdc-request-footer">
                                <span><i class="fas fa-circle-info me-1" aria-hidden="true"></i><?= count($pending) ?> flagged position<?= count($pending) === 1 ? '' : 's' ?> ready for a request</span>
                                <button class="btn btn-primary rounded-pill px-4" type="submit" <?= $pending === [] ? 'disabled' : '' ?>><i class="fas fa-file-circle-plus me-1" aria-hidden="true"></i>Create selected request(s)</button>
                            </div>
                        </form>
                    <?php endif ?>
                </section>
            <?php endif ?>

            <section class="tdcw-card" aria-labelledby="tdcd-linked-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-link"></i></span>
                    <div>
                        <h2 id="tdcd-linked-title">Linked tire requests</h2>
                        <p>Requests raised from this daily check.</p>
                    </div>
                    <span class="tdcw-card-note"><?= count($requests) ?> request<?= count($requests) === 1 ? '' : 's' ?></span>
                </div>
                <div class="tdcw-card-body">
                    <?php if ($requests === []): ?>
                        <div class="tdcw-empty">
                            <span class="tdcw-empty-icon" aria-hidden="true"><i class="fas fa-file-circle-plus"></i></span>
                            <strong>No tire requests yet</strong>
                            <span>Requests created from this check will appear here.</span>
                        </div>
                    <?php else: ?>
                        <div class="tdcd-req-grid">
                            <?php foreach ($requests as $request): ?>
                                <article class="tdcd-req">
                                    <div class="tdcd-req-top">
                                        <span class="tdcd-req-num"><?= esc($request->request_number) ?></span>
                                        <span class="tdcd-req-badges">
                                            <span class="tdc-badge <?= $request->priority === 'HIGH' ? 'fail' : 'warning' ?>"><?= esc($request->priority) ?></span>
                                            <span class="tdc-badge neutral"><?= esc($request->request_type) ?></span>
                                        </span>
                                    </div>
                                    <div class="tdcd-req-meta">
                                        <span><i class="fas fa-clipboard-list" aria-hidden="true"></i>Position <?= esc($request->position_code ?? '—') ?></span>
                                        <span><i class="fas fa-circle-dot" aria-hidden="true"></i>Serial <?= esc($request->serial_no ?? '—') ?></span>
                                        <span><i class="fas fa-flag" aria-hidden="true"></i><?= esc(ucfirst(strtolower((string) $request->status))) ?></span>
                                    </div>
                                    <?php if (! empty($request->reason)): ?>
                                        <p class="tdcd-req-reason"><?= esc($request->reason) ?></p>
                                    <?php endif ?>
                                </article>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            </section>

            <section class="tdcw-card tdc-audit-card" aria-labelledby="tdcd-audit-title">
                <div class="tdc-panel-heading">
                    <span class="tdc-panel-heading-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
                    <div><h3 class="h6 mb-1" id="tdcd-audit-title">Audit trail</h3><p class="mb-0">A record of changes made to this daily check.</p></div>
                    <?php if ($audit !== []): ?><span class="tdc-audit-count"><?= count($audit) ?> event<?= count($audit) === 1 ? '' : 's' ?></span><?php endif ?>
                </div>
                <?php if ($audit === []): ?>
                    <div class="tdc-audit-empty"><span><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span><strong>No audit entries yet</strong><small>Updates to this check will appear here.</small></div>
                <?php else: ?>
                    <ul class="tdc-audit-list">
                        <?php foreach ($audit as $entry): ?>
                            <?php
                            $actorName = trim((string) (($entry->first_name ?? '') . ' ' . ($entry->last_name ?? ''))) ?: (trim((string) ($entry->username ?? '')) ?: 'System');
                            $actorParts = preg_split('/\s+/', trim($actorName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                            $actorInitials = strtoupper(mb_substr($actorParts[0] ?? 'S', 0, 1) . (count($actorParts) > 1 ? mb_substr($actorParts[count($actorParts) - 1], 0, 1) : ''));
                            $actionText = ucwords(strtolower(str_replace('_', ' ', (string) $entry->action)));
                            $actionKey = strtoupper((string) $entry->action);
                            $actionTone = in_array($actionKey, ['SUBMIT', 'APPROVE', 'COMPLETE'], true) ? 'success' : (in_array($actionKey, ['DELETE', 'REJECT', 'FAIL'], true) ? 'danger' : 'info');
                            $createdTimestamp = strtotime((string) $entry->created_at);
                            $createdLabel = $createdTimestamp === false ? (string) $entry->created_at : date('M j, Y · g:i a', $createdTimestamp);
                            $newValues = json_decode((string) ($entry->new_values ?? ''), true);
                            $auditLabels = [
                                'check_number' => 'Check number', 'status' => 'Status', 'overall_status' => 'Overall result',
                                'vehicle_id' => 'Vehicle ID', 'check_date' => 'Check date', 'positions_checked' => 'Positions checked',
                                'flagged_count' => 'Flagged positions', 'safety_fail_count' => 'Safety fails', 'submitted_at' => 'Submitted at',
                            ];
                            ?>
                            <li class="tdc-audit-item">
                                <span class="tdc-audit-rail"><span class="tdc-audit-dot <?= esc($actionTone) ?>"><i class="fas <?= $actionTone === 'success' ? 'fa-check' : ($actionTone === 'danger' ? 'fa-triangle-exclamation' : 'fa-pen') ?>" aria-hidden="true"></i></span></span>
                                <div class="tdc-audit-content">
                                    <div class="tdc-audit-topline"><span class="tdc-audit-action <?= esc($actionTone) ?>"><?= esc($actionText) ?></span><time datetime="<?= esc($entry->created_at) ?>"><?= esc($createdLabel) ?></time></div>
                                    <div class="tdc-audit-actor"><span class="tdc-audit-avatar"><?= esc($actorInitials ?: 'S') ?></span><strong><?= esc($actorName) ?></strong><span>made this change</span></div>
                                    <?php if (is_array($newValues) && $newValues !== []): ?>
                                        <div class="tdc-audit-details">
                                            <?php foreach ($newValues as $field => $value): ?>
                                                <?php
                                                $fieldLabel = $auditLabels[(string) $field] ?? ucwords(str_replace('_', ' ', (string) $field));
                                                if (is_bool($value)) $displayValue = $value ? 'Yes' : 'No';
                                                elseif (is_array($value)) $displayValue = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '';
                                                elseif ($value === null || $value === '') $displayValue = '—';
                                                else $displayValue = preg_match('/^[A-Z][A-Z_ ]+$/', (string) $value) ? ucwords(strtolower(str_replace('_', ' ', (string) $value))) : (string) $value;
                                                ?>
                                                <div class="tdc-audit-field"><small><?= esc($fieldLabel) ?></small><strong><?= esc($displayValue) ?></strong></div>
                                            <?php endforeach ?>
                                        </div>
                                    <?php elseif (! empty($entry->new_values)): ?>
                                        <p class="tdc-audit-raw"><?= esc((string) $entry->new_values) ?></p>
                                    <?php endif ?>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </section>
        </div>

        <aside class="tdcw-aside" aria-label="Check summary and actions">
            <section class="tdcw-card tdcw-summary-card" aria-labelledby="tdcd-summary-title">
                <div class="tdcw-card-body">
                    <div class="tdcw-summary-head">
                        <span class="tdcw-eyebrow" id="tdcd-summary-title">Result summary</span>
                        <span class="tdcw-card-note"><?= $isSubmitted ? 'Final' : 'Draft' ?></span>
                    </div>
                    <div class="tdcw-overall-row">
                        <div>
                            <span class="tdcw-overall-label">Overall result</span>
                            <span class="tdc-badge <?= esc($overallClass) ?>"><?= esc(str_replace('_', ' ', $overallStatus)) ?></span>
                        </div>
                    </div>
                    <div class="tdcw-meter<?= $overallClass === 'fail' ? ' is-fail' : ($overallClass === 'warning' ? ' is-warning' : '') ?>" aria-hidden="true">
                        <span style="width: <?= (int) $coveragePct ?>%"></span>
                    </div>
                    <div class="tdcw-meter-meta">
                        <span><?= (int) $positionsChecked ?> of <?= (int) $totalPositions ?> position<?= $totalPositions === 1 ? '' : 's' ?> measured</span>
                        <span><?= (int) $coveragePct ?>%</span>
                    </div>
                    <div class="tdcw-counts">
                        <div class="tdcw-count">
                            <small>Measured</small>
                            <strong><?= (int) $positionsChecked ?></strong>
                        </div>
                        <div class="tdcw-count<?= (int) $header->flagged_count > 0 ? ' is-warn' : '' ?>">
                            <small>Flagged</small>
                            <strong><?= (int) $header->flagged_count ?></strong>
                        </div>
                        <div class="tdcw-count<?= (int) $header->safety_fail_count > 0 ? ' is-danger' : '' ?>">
                            <small>Safety fails</small>
                            <strong><?= (int) $header->safety_fail_count ?></strong>
                        </div>
                    </div>
                    <p class="tdcd-summary-note">
                        <?php if ($isSubmitted): ?>
                            Submitted<?= $submittedLabel !== null ? ' on ' . esc($submittedLabel) : '' ?>. The measured values are locked and used for reporting.
                        <?php else: ?>
                            This check is still a draft. Submit it to lock the readings and raise tire requests.
                        <?php endif ?>
                    </p>
                </div>
            </section>

            <?php if ($canSubmit): ?>
                <section class="tdcw-card" id="tdcd-submit" aria-labelledby="tdcd-submit-title">
                    <div class="tdcw-card-head">
                        <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
                        <div>
                            <h2 id="tdcd-submit-title">Submit this check</h2>
                            <p>Lock the readings and hand the results to the tire desk.</p>
                        </div>
                    </div>
                    <div class="tdcw-card-body">
                        <div class="tdcd-submit-note">
                            <i class="fas fa-circle-info" aria-hidden="true"></i>
                            <div>Submitting is final.<?php if ((int) $header->safety_fail_count > 0): ?> <strong><?= (int) $header->safety_fail_count ?> safety failure<?= (int) $header->safety_fail_count === 1 ? '' : 's' ?></strong> will be recorded.<?php endif ?></div>
                        </div>
                        <form method="post" action="<?= url_to('tire-daily-check-submit', $header->hash_id) ?>">
                            <?= csrf_field() ?>
                            <label class="tdcd-submit-override" for="tdcd-override-duplicate">
                                <input class="form-check-input" type="checkbox" name="override_duplicate" value="1" id="tdcd-override-duplicate" <?= $overrideChecked ? 'checked' : '' ?>>
                                <span>
                                    <strong>Override duplicate check</strong>
                                    <small>Allow submitting a second check for this vehicle today. The reason is written to the audit trail.</small>
                                </span>
                            </label>
                            <div class="tdcd-submit-reason" id="tdcd-override-wrap" <?= $overrideChecked ? '' : 'hidden' ?>>
                                <label class="tdcw-label" for="tdcd-override-reason">Override reason <span class="tdcw-req" aria-hidden="true">*</span></label>
                                <input class="form-control" type="text" name="override_reason" id="tdcd-override-reason" maxlength="255" value="<?= esc((string) old('override_reason')) ?>" placeholder="Why is a second check needed today?">
                            </div>
                            <button class="tdcw-btn tdcw-btn--primary tdcd-block-btn" type="submit"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit check</button>
                        </form>
                        <p class="tdcd-submit-help">You can still edit the draft before submitting.</p>
                        <?php if ($canEdit): ?>
                            <a class="tdcw-btn tdcw-btn--outline tdcd-block-btn tdcd-submit-alt" href="<?= url_to('tire-daily-check-edit', $header->hash_id) ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft instead</a>
                        <?php endif ?>
                    </div>
                </section>
            <?php endif ?>

            <section class="tdcw-card" aria-labelledby="tdcd-policy-title">
                <div class="tdcw-card-head">
                    <span class="tdcw-card-icon" aria-hidden="true"><i class="fas fa-shield-halved"></i></span>
                    <div>
                        <h2 id="tdcd-policy-title">Policy snapshot</h2>
                        <p>The thresholds captured when this check was recorded.</p>
                    </div>
                </div>
                <div class="tdcw-card-body">
                    <dl class="tdcw-mini-list">
                        <div class="tdcw-mini-row"><dt>Standard pressure</dt><dd><?= esc(number_format($policyPressure, 2)) ?> bar</dd></div>
                        <div class="tdcw-mini-row"><dt>Low pressure</dt><dd><?= esc(number_format($policyLow, 2)) ?> bar</dd></div>
                        <div class="tdcw-mini-row"><dt>Minimum tread</dt><dd><?= esc(number_format($policyTread, 2)) ?> mm</dd></div>
                        <div class="tdcw-mini-row"><dt>Asset type</dt><dd><?= $assetType !== null ? esc(ucfirst($assetType)) : '—' ?></dd></div>
                    </dl>
                    <p class="tdcw-policy-note">Later policy changes do not alter this record. Flag reasons on each position show how the thresholds were applied.</p>
                </div>
            </section>
        </aside>
    </div>
</div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
(function () {
    'use strict';

    var override = document.getElementById('tdcd-override-duplicate');
    var wrap = document.getElementById('tdcd-override-wrap');
    var reason = document.getElementById('tdcd-override-reason');

    if (!override || !wrap) {
        return;
    }

    function sync() {
        wrap.hidden = !override.checked;
        if (reason) {
            reason.required = override.checked;
        }
    }

    override.addEventListener('change', sync);
    sync();
})();
</script>
<?php $this->endSection() ?>
