<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/daily-check.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
$overallClass = match ((string) $header->overall_status) {
    'SAFETY_FAIL' => 'fail',
    'WARNING'     => 'warning',
    default       => 'ok',
};
$damageLabels = \App\Modules\Tire\Constants\TireDailyCheckValues::DAMAGE_FLAGS;
?>
<div class="tdc-page">
    <x-page-head>
        <div class="tdc-head">
            <div>
                <a class="tdc-back" href="<?= url_to('tire-daily-check-list') ?>"><i class="fas fa-arrow-left-long"></i> Driver Daily Check</a>
                <h2 class="bsc-headline mb-0"><?= esc($header->check_number ?: 'TDC-' . $header->id) ?></h2>
                <p><?= esc($header->check_date) ?> &middot; <?= esc($header->plate_number ?? '-') ?> &middot; <?= esc($header->driver_name ?? 'No driver recorded') ?></p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <?php if ($canEdit): ?><a class="btn btn-light rounded-pill" href="<?= url_to('tire-daily-check-edit', $header->hash_id) ?>"><i class="fas fa-pen me-1"></i>Edit draft</a><?php endif; ?>
                <?php if ($canSubmit): ?>
                    <form method="post" action="<?= url_to('tire-daily-check-submit', $header->hash_id) ?>" class="tdc-submit-form">
                        <?= csrf_field() ?>
                        <div class="tdc-override-inline">
                            <input type="text" name="override_reason" maxlength="255" placeholder="Duplicate override reason">
                            <label><input class="form-check-input me-1" type="checkbox" name="override_duplicate" value="1">Override</label>
                        </div>
                        <button class="btn btn-primary rounded-pill px-4" type="submit"><i class="fas fa-paper-plane me-1"></i>Submit</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </x-page-head>

    <section class="tdc-surface mb-3">
        <div class="tdc-detail-hero">
            <div><small>Vehicle</small><strong><?= esc($header->plate_number ?? '-') ?></strong><span class="tdc-sub"><?= esc(trim(($header->vehicle_brand ?? '') . ' ' . ($header->vehicle_model ?? ''))) ?></span></div>
            <div><small>Driver</small><strong><?= esc($header->driver_name ?? '-') ?></strong></div>
            <div><small>Odometer</small><strong><?= $header->odometer === null ? '-' : esc(number_format((float) $header->odometer, 2) . ' km') ?></strong></div>
            <div><small>Overall</small><span class="tdc-badge <?= $overallClass ?>"><?= esc(str_replace('_', ' ', (string) $header->overall_status)) ?></span></div>
            <div><small>Status</small><span class="tdc-badge <?= $header->status === 'SUBMITTED' ? 'submitted' : 'draft' ?>"><?= esc(ucfirst(strtolower((string) $header->status))) ?></span></div>
            <div><small>Positions checked</small><strong><?= (int) $header->positions_checked ?></strong></div>
            <div><small>Flagged / Safety fails</small><strong><?= (int) $header->flagged_count ?> / <?= (int) $header->safety_fail_count ?></strong></div>
        </div>
        <?php if (! empty($header->location) || ! empty($header->remarks) || ! empty($header->submitted_at)): ?>
            <hr>
            <div class="row g-2 small">
                <div class="col-md-4"><strong>Location:</strong> <?= esc($header->location ?? '-') ?></div>
                <div class="col-md-4"><strong>Submitted:</strong> <?= esc($header->submitted_at ?? '-') ?></div>
                <div class="col-md-4"><strong>Remarks:</strong> <?= esc($header->remarks ?? '-') ?></div>
            </div>
        <?php endif; ?>
        <?php if ((int) $header->override_duplicate === 1): ?>
            <div class="alert alert-warning rounded-3 py-2 mt-3 mb-0"><strong>Duplicate override:</strong> <?= esc($header->override_reason ?? '-') ?></div>
        <?php endif; ?>
    </section>

    <section class="tdc-surface mb-3">
        <h3 class="h6">Positions and measurements</h3>
        <div class="table-responsive">
            <table class="table align-middle tdc-readonly-table">
                <thead>
                    <tr>
                        <th>Position</th><th>Serial</th><th>Pressure</th><th>Tread</th><th>Damage</th><th>Missing</th><th>Flag</th><th>Policy snapshot</th><th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                    $damage = [];
                    foreach ($damageLabels as $field => $label) {
                        if ((int) $item->{$field} === 1) $damage[] = $label;
                    }
                    $flagClass = $item->flag_status === 'SAFETY_FAIL' ? 'fail' : ($item->flag_status === 'WARNING' ? 'warning' : 'ok');
                    $request = $requestsByItem[(int) $item->id] ?? null;
                    ?>
                    <tr>
                        <td><strong><?= esc($item->position_code ?? '-') ?></strong><span class="tdc-sub"><?= esc(ucfirst((string) ($item->side ?? ''))) ?></span></td>
                        <td>
                            <?php if (! empty($item->tire_hash_id)): ?>
                                <a href="<?= url_to('tire-master-show', $item->tire_hash_id) ?>"><?= esc($item->serial_no ?? $item->tire_serial_no ?? '-') ?></a>
                            <?php else: ?>
                                <?= esc($item->serial_no ?? '-') ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $item->pressure_bar === null ? '-' : esc(number_format((float) $item->pressure_bar, 2) . ' bar') ?></td>
                        <td><?= $item->tread_depth_mm === null ? '-' : esc(number_format((float) $item->tread_depth_mm, 2) . ' mm') ?></td>
                        <td><?= $damage === [] ? '-' : esc(implode(', ', $damage)) ?></td>
                        <td><?= (int) $item->is_missing === 1 ? '<span class="tdc-badge fail">Missing</span>' : 'No' ?></td>
                        <td><span class="tdc-badge <?= $flagClass ?>"><?= esc(str_replace('_', ' ', (string) $item->flag_status)) ?></span><span class="tdc-sub"><?= esc($item->flag_reason ?? '') ?></span></td>
                        <td class="tdc-policy-note">
                            Standard <?= esc(number_format((float) ($item->policy_pressure_used ?? 0), 2)) ?> bar<br>
                            Low <?= esc(number_format((float) ($item->policy_low_pressure_used ?? 0), 2)) ?> bar<br>
                            Min tread <?= esc(number_format((float) ($item->policy_min_tread_used ?? 0), 2)) ?> mm
                        </td>
                        <td>
                            <?= esc($item->remarks ?? '') ?>
                            <?php if ($request !== null): ?><span class="tdc-sub">Request <?= esc($request->request_number) ?></span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if ($canRequest): ?>
        <?php
        $flaggedItems = array_values(array_filter($items, static fn ($item): bool => $item->flag_status !== 'OK'));
        $pending = array_values(array_filter($flaggedItems, static fn ($item): bool => (int) $item->request_needed === 0 && $item->tire_request_id === null));
        ?>
        <section class="tdc-surface tdc-request-card mb-3">
            <div class="tdc-request-head">
                <div class="tdc-request-heading">
                    <span class="tdc-request-icon"><i class="fas fa-file-circle-plus" aria-hidden="true"></i></span>
                    <div>
                        <h3 class="h6 mb-1">Create tire request</h3>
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
                                    <?php if (! empty($item->serial_no ?? $item->tire_serial_no ?? null)): ?><span class="tdc-request-serial"><i class="fas fa-circle-dot" aria-hidden="true"></i><?= esc($item->serial_no ?? $item->tire_serial_no) ?></span><?php endif; ?>
                                </span>
                                <?php if ($already): ?><span class="tdc-requested-pill"><i class="fas fa-check" aria-hidden="true"></i>Already requested</span><?php else: ?><span class="tdc-request-select-hint">Select</span><?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="tdc-request-footer">
                        <span><i class="fas fa-circle-info me-1" aria-hidden="true"></i><?= count($pending) ?> flagged position<?= count($pending) === 1 ? '' : 's' ?> ready for a request</span>
                        <button class="btn btn-primary rounded-pill px-4" type="submit" <?= $pending === [] ? 'disabled' : '' ?>><i class="fas fa-file-circle-plus me-1" aria-hidden="true"></i>Create selected request(s)</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-lg-7">
            <section class="tdc-surface h-100">
                <h3 class="h6">Linked tire requests</h3>
                <?php if ($requests === []): ?>
                    <div class="tdc-empty py-3">No tire requests have been raised from this check.</div>
                <?php else: ?>
                    <ul class="tdc-request-list">
                        <?php foreach ($requests as $request): ?>
                            <li>
                                <strong><?= esc($request->request_number) ?></strong>
                                <span class="tdc-badge <?= $request->priority === 'HIGH' ? 'fail' : 'warning' ?>"><?= esc($request->priority) ?></span>
                                <span class="tdc-badge neutral"><?= esc($request->request_type) ?></span>
                                <div class="tdc-sub">Position <?= esc($request->position_code ?? '-') ?> &middot; Serial <?= esc($request->serial_no ?? '-') ?> &middot; Status <?= esc(ucfirst(strtolower((string) $request->status))) ?></div>
                                <div class="small mt-1"><?= esc($request->reason ?? '') ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="tdc-surface tdc-audit-card h-100">
                <div class="tdc-panel-heading">
                    <span class="tdc-panel-heading-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
                    <div><h3 class="h6 mb-1">Audit trail</h3><p class="mb-0">A record of changes made to this daily check.</p></div>
                    <?php if ($audit !== []): ?><span class="tdc-audit-count"><?= count($audit) ?> event<?= count($audit) === 1 ? '' : 's' ?></span><?php endif; ?>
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
                                            <?php endforeach; ?>
                                        </div>
                                    <?php elseif (! empty($entry->new_values)): ?>
                                        <p class="tdc-audit-raw"><?= esc((string) $entry->new_values) ?></p>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>
<?php $this->endSection() ?>
