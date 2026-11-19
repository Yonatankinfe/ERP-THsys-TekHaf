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

    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?><div class="alert alert-danger rounded-3 py-2"><ul class="mb-0"><?php foreach ((array) $errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

    <section class="tdc-surface mb-3">
        <div class="tdc-detail-hero">
            <div><small>Vehicle</small><strong><?= esc($header->plate_number ?? '-') ?></strong><span class="tdc-sub"><?= esc(trim(($header->vehicle_brand ?? '') . ' ' . ($header->vehicle_model ?? ''))) ?></span></div>
            <div><small>Trailer</small><strong><?= esc($header->trailer_plate_number ?? '-') ?></strong></div>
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
                        <td><strong><?= esc($item->position_code ?? '-') ?></strong><span class="tdc-sub"><?= esc(ucfirst((string) ($item->axle_type ?? '')) . ' / ' . ucfirst((string) ($item->side ?? ''))) ?></span></td>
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
        <?php $pending = array_filter($items, static fn ($item): bool => $item->flag_status !== 'OK' && (int) $item->request_needed === 0); ?>
        <section class="tdc-surface mb-3">
            <div class="tdc-grid-head">
                <div>
                    <h3 class="h6 mb-0">Create tire request</h3>
                    <div class="tdc-help">Pick the flagged positions to raise a replacement or inspection request.</div>
                </div>
                <form method="post" action="<?= url_to('tire-daily-check-create-requests', $header->hash_id) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="all" value="1">
                    <button class="btn btn-outline-primary rounded-pill" type="submit" <?= $pending === [] ? 'disabled' : '' ?>><i class="fas fa-list-check me-1"></i>Create All</button>
                </form>
            </div>
            <form method="post" action="<?= url_to('tire-daily-check-create-requests', $header->hash_id) ?>" id="tdc-request-form">
                <?= csrf_field() ?>
                <div class="tdc-request-picker">
                    <?php foreach ($items as $item): ?>
                        <?php if ($item->flag_status === 'OK') continue; ?>
                        <?php $already = (int) $item->request_needed === 1 || $item->tire_request_id !== null; ?>
                        <label>
                            <input class="form-check-input" type="checkbox" name="line_ids[]" value="<?= (int) $item->id ?>" <?= $already ? 'disabled' : '' ?>>
                            <span>
                                <strong><?= esc($item->position_code ?? '-') ?></strong>
                                &middot; <?= esc(str_replace('_', ' ', (string) $item->flag_status)) ?>
                                &middot; <?= esc($item->flag_reason ?? '') ?>
                                <?php if ($already): ?><span class="tdc-badge submitted ms-1">Already requested</span><?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <button class="btn btn-primary rounded-pill mt-3" type="submit" <?= $pending === [] ? 'disabled' : '' ?>><i class="fas fa-file-circle-plus me-1"></i>Create selected request(s)</button>
            </form>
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
            <section class="tdc-surface h-100">
                <h3 class="h6">Audit trail</h3>
                <?php if ($audit === []): ?>
                    <div class="tdc-empty py-3">No audit entries yet.</div>
                <?php else: ?>
                    <ul class="tdc-audit-list">
                        <?php foreach ($audit as $entry): ?>
                            <li>
                                <strong><?= esc($entry->action) ?></strong>
                                <span class="tdc-sub"><?= esc($entry->created_at) ?> &middot; <?= esc(trim((string) (($entry->first_name ?? '') . ' ' . ($entry->last_name ?? ''))) ?: ($entry->username ?? 'system')) ?></span>
                                <?php if (! empty($entry->new_values)): ?><code class="small d-block text-break"><?= esc((string) $entry->new_values) ?></code><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>
<?php $this->endSection() ?>
