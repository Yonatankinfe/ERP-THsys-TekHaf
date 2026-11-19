<?php
/**
 * Server-rendered daily check grid.
 *
 * @var array<string, mixed> $grid
 */
$lines = $grid['lines'] ?? [];
$assetType = (string) ($grid['asset_type'] ?? 'truck');
$policy = $grid['policy'] ?? [];
$summary = ['positions_checked' => 0, 'flagged_count' => 0, 'safety_fail_count' => 0];
$overall = 'OK';
$lastAxle = '__none__';
?>
<?php if ($lines === []): ?>
    <div class="tdc-empty px-3 py-5 text-center text-muted" id="tdc-grid-placeholder">
        <i class="fas fa-truck-moving fa-2x mb-2 d-block"></i>
        <strong>Select a vehicle to load its tire positions.</strong>
        <div class="tdc-help">The grid uses the same position and fitment data as the Vehicle Tire Card.</div>
    </div>
<?php else: ?>
    <div class="tdc-grid-scroll">
        <table class="tdc-grid" id="tdc-grid">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Axle</th>
                    <th>Side</th>
                    <th>Serial</th>
                    <th>Pressure (bar)</th>
                    <th>Tread (mm)</th>
                    <th title="Crack">Crack</th>
                    <th title="Wire exposed">Wire</th>
                    <th title="Puncture">Punct.</th>
                    <th title="Bulge">Bulge</th>
                    <th title="Uneven wear">Uneven</th>
                    <th>Missing</th>
                    <th>Flag</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($lines as $line): ?>
                <?php
                $axleNumber = $line['axle_number'];
                $axleKey = $axleNumber === null ? 'spare' : (string) $axleNumber;
                $isMissing = (bool) ($line['is_missing'] ?? false);
                $tireId = $line['tire_id'] ?? null;
                $status = (string) ($line['flag_status'] ?? 'OK');
                $rowClass = $status === 'SAFETY_FAIL' ? 'has-fail' : ($status === 'WARNING' ? 'has-warning' : ($tireId === null && ! $isMissing ? 'is-empty' : ''));
                if (($tireId !== null || $isMissing)) {
                    $summary['positions_checked']++;
                }
                if ($status !== 'OK') {
                    $summary['flagged_count']++;
                }
                if ($status === 'SAFETY_FAIL') {
                    $summary['safety_fail_count']++;
                }
                ?>
                <?php if ($axleKey !== $lastAxle): $lastAxle = $axleKey; ?>
                    <tr class="tdc-axle-group"><td colspan="14" style="background:#f4f6fa;font-weight:700;font-size:.72rem;letter-spacing:.05em;text-transform:uppercase;color:#667085"><?= $axleNumber === null ? 'Spare / other' : 'Axle ' . (int) $axleNumber ?></td></tr>
                <?php endif; ?>
                <tr data-position-id="<?= (int) $line['position_id'] ?>" data-tire-id="<?= $tireId === null ? '' : (int) $tireId ?>" data-code="<?= esc($line['position_code']) ?>" data-default-status="<?= esc($status) ?>" class="<?= esc($rowClass) ?>">
                    <td class="tdc-pos"><?= esc($line['position_code']) ?></td>
                    <td><?= esc(ucfirst((string) $line['axle_type'])) ?></td>
                    <td><?= esc(ucfirst((string) ($line['side'] ?? '-'))) ?></td>
                    <td><span class="tdc-serial <?= $tireId === null ? 'is-empty' : '' ?>" title="<?= esc((string) ($line['serial_no'] ?? '')) ?>"><?= $tireId === null ? 'EMPTY' : esc((string) ($line['serial_no'] ?? '-')) ?></span></td>
                    <td><input type="number" min="0" step="0.01" inputmode="decimal" class="tdc-input" name="lines[<?= (int) $line['position_id'] ?>][pressure_bar]" value="<?= $line['pressure_bar'] === null ? '' : esc((string) $line['pressure_bar']) ?>" aria-label="Pressure for <?= esc($line['position_code']) ?>"></td>
                    <td><input type="number" min="0" step="0.01" inputmode="decimal" class="tdc-input" name="lines[<?= (int) $line['position_id'] ?>][tread_depth_mm]" value="<?= $line['tread_depth_mm'] === null ? '' : esc((string) $line['tread_depth_mm']) ?>" aria-label="Tread for <?= esc($line['position_code']) ?>"></td>
                    <?php foreach (['crack_flag', 'wire_exposed_flag', 'puncture_flag', 'bulge_flag', 'uneven_wear_flag'] as $flag): ?>
                        <td><div class="form-check"><input class="form-check-input tdc-damage" type="checkbox" value="1" name="lines[<?= (int) $line['position_id'] ?>][<?= $flag ?>]" id="tdc-<?= (int) $line['position_id'] ?>-<?= $flag ?>" <?= ! empty($line[$flag]) ? 'checked' : '' ?>></div></td>
                    <?php endforeach; ?>
                    <td class="missing-cell"><div class="form-check"><input class="form-check-input tdc-missing" type="checkbox" value="1" name="lines[<?= (int) $line['position_id'] ?>][is_missing]" id="tdc-<?= (int) $line['position_id'] ?>-missing" <?= $isMissing ? 'checked' : '' ?>></div></td>
                    <td class="tdc-flag">
                        <span class="tdc-flag-badge <?= esc($status) ?>" data-flag-badge><?= esc(str_replace('_', ' ', $status)) ?></span>
                        <span class="tdc-flag-reason" data-flag-reason><?= esc((string) ($line['flag_reason'] ?? '')) ?></span>
                    </td>
                    <td><input type="text" class="tdc-remark tdc-input" name="lines[<?= (int) $line['position_id'] ?>][remarks]" value="<?= esc((string) ($line['remarks'] ?? '')) ?>" maxlength="255" aria-label="Remarks for <?= esc($line['position_code']) ?>"></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    $overall = $summary['safety_fail_count'] > 0 ? 'SAFETY_FAIL' : ($summary['flagged_count'] > 0 ? 'WARNING' : 'OK');
    ?>
    <div class="tdc-grid-legend">
        <span><strong>Policy used:</strong> <?= esc((string) ($policy['standard_tire_pressure'] ?? '8.50')) ?> bar standard, <?= esc((string) ($policy['low_pressure_value'] ?? '7.65')) ?> bar low pressure</span>
        <span>Minimum tread: <?= esc((string) ($policy['minimum_truck_tread_depth'] ?? '3.00')) ?> mm truck / <?= esc((string) ($policy['minimum_trailer_tread_depth'] ?? '1.60')) ?> mm trailer</span>
    </div>
<?php endif; ?>
<div id="tdc-summary-data" data-overall="<?= esc($overall) ?>" data-checked="<?= (int) $summary['positions_checked'] ?>" data-flagged="<?= (int) $summary['flagged_count'] ?>" data-fails="<?= (int) $summary['safety_fail_count'] ?>" hidden></div>
