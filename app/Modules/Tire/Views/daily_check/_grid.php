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
$minimumTread = $assetType === 'trailer'
    ? ($policy['minimum_trailer_tread_depth'] ?? '1.60')
    : ($policy['minimum_truck_tread_depth'] ?? '3.00');
$fmt = static fn ($value): string => ($value === null || $value === '') ? '—' : number_format((float) $value, 2);
$defects = [
    'crack_flag' => ['Crack', 'fa-bolt'],
    'wire_exposed_flag' => ['Wire exposed', 'fa-plug'],
    'puncture_flag' => ['Puncture', 'fa-circle-dot'],
    'bulge_flag' => ['Bulge', 'fa-circle-exclamation'],
    'uneven_wear_flag' => ['Uneven wear', 'fa-arrows-left-right'],
];
?>
<?php if ($lines === []): ?>
    <div class="tdcw-empty" id="tdc-grid-placeholder">
        <span class="tdcw-empty-icon"><i class="fas fa-truck-moving" aria-hidden="true"></i></span>
        <strong><?= empty($grid['vehicle']) ? 'Select a vehicle to begin' : 'No tires are assigned to this vehicle' ?></strong>
        <span><?= empty($grid['vehicle']) ? 'Its assigned tire positions will load here automatically.' : 'Assign tires to this vehicle before recording a daily check.' ?></span>
    </div>
<?php else: ?>
    <div class="tdcw-pos-grid" id="tdc-grid">
    <?php foreach ($lines as $line): ?>
        <?php
        $isMissing = (bool) ($line['is_missing'] ?? false);
        $tireId = $line['tire_id'] ?? null;
        $hasTire = $tireId !== null && ! $isMissing;
        $status = (string) ($line['flag_status'] ?? 'OK');
        $cardClass = $status === 'SAFETY_FAIL' ? 'has-fail' : ($status === 'WARNING' ? 'has-warning' : '');
        if ($isMissing) {
            $cardClass .= ($cardClass === '' ? '' : ' ') . 'is-missing';
        }
        if (($tireId !== null || $isMissing)) {
            $summary['positions_checked']++;
        }
        if ($status !== 'OK') {
            $summary['flagged_count']++;
        }
        if ($status === 'SAFETY_FAIL') {
            $summary['safety_fail_count']++;
        }
        $positionId = (int) $line['position_id'];
        $positionCode = (string) $line['position_code'];
        $side = (string) ($line['side'] ?? '');
        $standard = $line['standard_pressure'] ?? ($policy['standard_tire_pressure'] ?? '8.50');
        $lineMin = $line['min_tread'] ?? $minimumTread;
        $disabled = $isMissing ? ' disabled' : '';
        $serial = $hasTire ? (string) ($line['serial_no'] ?? '—') : 'No tire fitted';
        ?>
        <article class="tdcw-pos <?= esc($cardClass) ?>" data-position-id="<?= $positionId ?>" data-tire-id="<?= $tireId === null ? '' : (int) $tireId ?>" data-code="<?= esc($positionCode) ?>" data-default-status="<?= esc($status) ?>">
            <header class="tdcw-pos-head">
                <span class="tdcw-pos-code"><?= esc($positionCode) ?></span>
                <span class="tdcw-pos-side"><?= esc($side === '' ? '—' : ucfirst($side)) ?></span>
                <span class="tdc-flag-badge <?= esc($status) ?>" data-flag-badge><?= esc(str_replace('_', ' ', $status)) ?></span>
            </header>
            <div class="tdcw-pos-body">
                <div class="tdcw-pos-serial">
                    <i class="fas fa-circle-dot" aria-hidden="true"></i>
                    <span class="<?= $hasTire ? '' : 'is-empty' ?>"><?= esc($serial) ?></span>
                </div>
                <div class="tdcw-measures">
                    <label class="tdcw-measure">
                        <span class="tdcw-measure-label">Pressure</span>
                        <span class="tdcw-input">
                            <input class="form-control tdc-input" type="number" min="0" step="0.01" inputmode="decimal" name="lines[<?= $positionId ?>][pressure_bar]" value="<?= $line['pressure_bar'] === null ? '' : esc((string) $line['pressure_bar']) ?>" placeholder="0.00" aria-label="Pressure for <?= esc($positionCode) ?>"<?= $isMissing ? ' disabled' : ' required' ?>>
                            <span class="tdcw-unit">bar</span>
                        </span>
                        <small class="tdcw-measure-hint"><?= esc($fmt($standard)) ?> bar target</small>
                    </label>
                    <label class="tdcw-measure">
                        <span class="tdcw-measure-label">Tread</span>
                        <span class="tdcw-input">
                            <input class="form-control tdc-input" type="number" min="0" step="0.01" inputmode="decimal" name="lines[<?= $positionId ?>][tread_depth_mm]" value="<?= $line['tread_depth_mm'] === null ? '' : esc((string) $line['tread_depth_mm']) ?>" placeholder="0.00" aria-label="Tread for <?= esc($positionCode) ?>"<?= $isMissing ? ' disabled' : ' required' ?>>
                            <span class="tdcw-unit">mm</span>
                        </span>
                        <small class="tdcw-measure-hint"><?= esc($fmt($lineMin)) ?> mm minimum</small>
                    </label>
                </div>
                <div class="tdcw-defects">
                    <span class="tdcw-defects-label">Damage found</span>
                    <div class="tdcw-defect-grid">
                        <?php foreach ($defects as $field => [$label, $icon]): ?>
                            <label class="tdcw-defect">
                                <input class="tdc-damage" type="checkbox" value="1" name="lines[<?= $positionId ?>][<?= esc($field) ?>]" id="tdc-<?= $positionId ?>-<?= esc($field) ?>" <?= ! empty($line[$field]) ? 'checked' : '' ?><?= $disabled ?>>
                                <span class="tdcw-defect-icon"><i class="fas <?= esc($icon) ?>" aria-hidden="true"></i></span>
                                <span><?= esc($label) ?></span>
                            </label>
                        <?php endforeach ?>
                    </div>
                </div>
            </div>
            <div class="tdcw-pos-foot">
                <label class="tdcw-missing">
                    <input class="tdc-missing" type="checkbox" value="1" name="lines[<?= $positionId ?>][is_missing]" id="tdc-<?= $positionId ?>-missing" <?= $isMissing ? 'checked' : '' ?>>
                    <span><i class="fas fa-circle-xmark" aria-hidden="true"></i>Tire missing at this position</span>
                </label>
                <input type="text" class="form-control tdcw-remark tdc-remark" name="lines[<?= $positionId ?>][remarks]" value="<?= esc((string) ($line['remarks'] ?? '')) ?>" maxlength="255" placeholder="Position remark (optional)" aria-label="Remarks for <?= esc($positionCode) ?>">
            </div>
            <p class="tdcw-flag-reason" data-flag-reason><?= esc((string) ($line['flag_reason'] ?? '')) ?></p>
        </article>
    <?php endforeach ?>
    </div>
    <?php
    $overall = $summary['safety_fail_count'] > 0 ? 'SAFETY_FAIL' : ($summary['flagged_count'] > 0 ? 'WARNING' : 'OK');
    ?>
    <div class="tdcw-grid-legend">
        <span><strong>Policy used:</strong> <?= esc($fmt($policy['standard_tire_pressure'] ?? '8.50')) ?> bar standard, <?= esc($fmt($policy['low_pressure_value'] ?? '7.65')) ?> bar low pressure</span>
        <span><strong>Minimum tread:</strong> <?= esc($fmt($minimumTread)) ?> mm</span>
    </div>
<?php endif ?>
<div id="tdc-summary-data" data-overall="<?= esc($overall) ?>" data-checked="<?= (int) $summary['positions_checked'] ?>" data-flagged="<?= (int) $summary['flagged_count'] ?>" data-fails="<?= (int) $summary['safety_fail_count'] ?>" hidden></div>
