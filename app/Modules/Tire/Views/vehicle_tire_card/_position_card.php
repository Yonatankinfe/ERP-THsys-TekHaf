<?php
/** One tire position on the vehicle tire card (occupied or EMPTY). */
$assignment = $position->assignment;
$driverCode = (string) ($assignment->responsible_employee_code ?? '');
$driverName = (string) ($assignment->responsible_employee_name ?? '');
$hasResponsibleEmployee = $assignment !== null && $assignment->employee_id !== null;
$hasDriverCode = $hasResponsibleEmployee && $driverCode !== '' && $driverCode !== 'Not recorded';
$driverDisplayName = $hasResponsibleEmployee && $driverName !== '' && $driverName !== 'Not recorded'
    ? $driverName
    : ($hasDriverCode ? '' : 'Not recorded');
$badges = $position->badges ?? ['axle_mismatch' => null, 'long_stored' => false, 'low_tread' => false];
$returnUrl = rawurlencode(url_to('tire-vehicle-card') . '?vehicle=' . $card['vehicle']->hash_id);
?>
<article class="ta-position-card <?= $position->is_occupied ? 'is-filled' : 'is-empty' ?>" data-position-code="<?= esc($position->position_code) ?>">
    <div class="ta-position-card-head">
        <div><span class="ta-position"><?= esc($position->position_code) ?></span><?php if ($assignment !== null): ?><small><?= esc(ucfirst($position->axle_type) . ($position->side ? ' · ' . ucfirst($position->side) : '')) ?></small><?php endif; ?></div>
        <span class="ta-status-badge <?= $position->is_occupied ? 'is-active' : 'is-closed' ?>"><?= esc($position->is_occupied ? lang('Tire.occupied') : lang('Tire.empty')) ?></span>
    </div>
    <?php if ($assignment !== null): ?>
        <?php if ($badges['axle_mismatch'] !== null || $badges['long_stored'] || $badges['low_tread']): ?>
            <div class="ta-flags">
                <?php if ($badges['axle_mismatch'] !== null): ?><span class="ta-flag is-danger" title="<?= esc(lang('Tire.axleMismatchHint')) ?>"><i class="fas fa-link-slash" aria-hidden="true"></i><?= esc($badges['axle_mismatch']) ?></span><?php endif; ?>
                <?php if ($badges['long_stored']): ?><span class="ta-flag is-warning"><i class="fas fa-hourglass-half" aria-hidden="true"></i><?= esc(lang('Tire.longStored')) ?></span><?php endif; ?>
                <?php if ($badges['low_tread']): ?><span class="ta-flag is-danger"><i class="fas fa-triangle-exclamation" aria-hidden="true"></i><?= esc(lang('Tire.belowMinimumTread')) ?></span><?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="ta-position-tire"><strong><?= esc($assignment->serial_no) ?></strong><span><?= esc(trim(($assignment->brand_name ?? '') . ' · ' . ($assignment->tire_size ?? '') . ' · ' . ($assignment->ply_rating ?? '') . ' PR · ' . ($assignment->pattern ?? ''), ' ·')) ?></span></div>
        <div class="ta-position-driver">
            <span class="ta-position-driver-icon"><i class="fas fa-user" aria-hidden="true"></i></span>
            <div class="ta-position-driver-body">
                <small>Responsible employee</small>
                <div class="ta-position-driver-value">
                    <?php if ($hasDriverCode): ?><span class="ta-employee-code"><?= esc($driverCode) ?></span><?php if ($driverDisplayName !== ''): ?><span class="ta-employee-separator" aria-hidden="true">—</span><?php endif; ?><?php endif; ?>
                    <?php if ($driverDisplayName !== ''): ?><strong><?= esc($driverDisplayName) ?></strong><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="ta-position-metrics">
            <div><small><?= esc(lang('Tire.installedDate')) ?></small><strong><?= esc($assignment->installed_date) ?></strong></div>
            <div><small><?= esc(lang('Tire.installedOdometer')) ?></small><strong><?= $assignment->installed_odometer === null ? '—' : esc(number_format((float) $assignment->installed_odometer, 2) . ' km') ?></strong></div>
            <div><small><?= esc(lang('Tire.segmentKm')) ?></small><strong><?= esc(number_format((float) $assignment->active_segment_km, 2)) ?> km</strong></div>
            <div><small><?= esc(lang('Tire.totalLife')) ?></small><strong><?= esc(number_format((float) $assignment->display_total_life_km, 2)) ?> km</strong></div>
            <div><small><?= esc(lang('Tire.latestTreadDepth')) ?></small><strong><?= $assignment->latest_tread_depth === null ? '—' : esc($assignment->latest_tread_depth . ' mm') ?></strong></div>
            <div><small><?= esc(lang('Tire.latestPressure')) ?></small><strong><?= $assignment->latest_pressure_bar === null ? '—' : esc($assignment->latest_pressure_bar . ' bar') ?></strong></div>
            <div><small><?= esc(lang('Tire.status')) ?></small><strong><span class="ta-status-badge is-info"><?= esc(lang('Tire.statusInUse')) ?></span></strong></div>
        </div>
        <?php if ($card['vehicle']->current_odometer === null): ?><small class="ta-hint"><i class="fas fa-gauge" aria-hidden="true"></i> <?= esc(lang('Tire.updateOdometerHint')) ?></small><?php endif; ?>
        <div class="ta-position-actions">
            <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" hx-get="<?= url_to('tire-assignment-quick-view', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.quickView')) ?></button>
            <?php if ($canViewTires): ?><a class="btn btn-sm btn-light rounded-pill" href="<?= url_to('tire-master-show', $assignment->tire_hash_id) ?>"><?= esc(lang('Tire.viewTire')) ?></a><?php endif; ?>
            <?php if ($canRemove): ?><button class="btn btn-sm btn-outline-danger rounded-pill" type="button" hx-get="<?= url_to('tire-assignment-remove-modal', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button><?php endif; ?>
            <?php if ($canReassign): ?><button class="btn btn-sm btn-outline-primary rounded-pill" type="button" hx-get="<?= url_to('tire-assignment-reassign-modal', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.reassignTire')) ?></button><?php endif; ?>
        </div>
    <?php else: ?>
        <div class="ta-empty-position"><i class="fas fa-circle-plus"></i><strong><?= esc(lang('Tire.noTireInstalled')) ?></strong><span><?= esc(lang('Tire.assignTireToPositionHint')) ?></span>
            <?php if ($canAssign): ?><button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-1" hx-get="<?= url_to('tire-assignment-new') ?>?vehicle_id=<?= (int) $card['vehicle']->id ?>&position_id=<?= (int) $position->id ?>&return=<?= $returnUrl ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.assignTire')) ?></button><?php endif; ?>
        </div>
    <?php endif; ?>
</article>
