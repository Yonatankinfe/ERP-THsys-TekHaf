<?php
/**
 * Shared semicircular performance dial.
 *
 * Used by the scorecard list side panel, the scorecard detail hero and the
 * edit screen, so a score is always read the same way everywhere. The coloured
 * bands and the scale labels come from the threshold segments configured in
 * BSC Settings and are supplied by ScorecardService::buildGauge().
 *
 * Expected variables:
 *   $gauge      array  from buildGauge()  (cx, cy, r, scale, bands, marks)
 *   $gaugeValue float  current score
 *   $gaugeLabel string matched threshold label
 *   $gaugeColor string matched threshold colour
 *   $gaugeUnit  string value suffix (default '%')
 *   $gaugeId    string DOM id for the needle (empty = static)
 *   $gaugeSize  string optional CSS size modifier
 */
$gauge      = $gauge ?? [];
$gaugeValue = (float) ($gaugeValue ?? 0);
$gaugeLabel = (string) ($gaugeLabel ?? '');
$gaugeColor = (string) ($gaugeColor ?? '#6c757d');
$gaugeUnit  = (string) ($gaugeUnit ?? '%');
$gaugeId    = (string) ($gaugeId ?? '');
$gaugeSize  = (string) ($gaugeSize ?? '');

$gCx   = (float) ($gauge['cx'] ?? 120);
$gCy   = (float) ($gauge['cy'] ?? 120);
$gR    = (float) ($gauge['r'] ?? 100);
$gMin  = (float) ($gauge['scale']['min'] ?? 0);
$gMax  = (float) ($gauge['scale']['max'] ?? 100);
$gSpan = max(0.0001, $gMax - $gMin);

/*
 * Needle angle. The needle is drawn pointing straight up (mid-scale) and the
 * CSS rotation happens around the dial centre, so -90deg = scale min (hard
 * left), 0deg = mid, +90deg = scale max (hard right). Values outside the
 * scale are clamped so the pointer never leaves the arc.
 */
$gAngle = round(max(0.0, min(1.0, ($gaugeValue - $gMin) / $gSpan)) * 180.0 - 90.0, 2);

$fmtGauge = static function ($n): string {
    $n = (float) $n;

    return $n == floor($n) ? number_format($n) : number_format($n, 1);
};
?>
<div class="bsc-dial<?= $gaugeSize !== '' ? ' ' . esc($gaugeSize) : '' ?>">
    <svg class="bsc-dial-svg" viewBox="0 0 260 176" role="img"
         aria-label="<?= esc(lang('Bsc.overallPerformance')) ?> <?= esc($fmtGauge($gaugeValue)) ?><?= esc($gaugeUnit) ?>">

        <!-- threshold bands -->
        <?php foreach ($gauge['bands'] ?? [] as $band): ?>
            <path d="<?= esc($band['path']) ?>" fill="<?= esc($band['color']) ?>"></path>
        <?php endforeach; ?>

        <!-- scale labels around the arc -->
        <?php foreach ($gauge['marks'] ?? [] as $mark): ?>
            <text class="bsc-dial-tick" x="<?= esc((string) $mark['x']) ?>" y="<?= esc((string) $mark['y']) ?>"
                  text-anchor="middle"><?= esc((string) $mark['value']) ?></text>
        <?php endforeach; ?>

        <!-- needle + hub -->
        <g class="bsc-dial-needle" id="<?= esc($gaugeId) ?>"
           style="transform: rotate(<?= $gAngle ?>deg); transform-origin: <?= $gCx ?>px <?= $gCy ?>px;">
            <line x1="<?= $gCx ?>" y1="<?= $gCy ?>" x2="<?= $gCx ?>" y2="<?= $gCy - ($gR - 8) ?>"></line>
        </g>
        <circle class="bsc-dial-hub" cx="<?= $gCx ?>" cy="<?= $gCy ?>" r="6"></circle>

        <!-- current score under the hub -->
        <text class="bsc-dial-value" id="<?= $gaugeId !== '' ? esc($gaugeId) . '-value' : '' ?>"
              x="<?= $gCx ?>" y="<?= $gCy + 28 ?>" text-anchor="middle"
              fill="<?= esc($gaugeColor) ?>"><?= esc($fmtGauge($gaugeValue)) ?><?= esc($gaugeUnit) ?></text>
        <text class="bsc-dial-caption" id="<?= $gaugeId !== '' ? esc($gaugeId) . '-caption' : '' ?>"
              x="<?= $gCx ?>" y="<?= $gCy + 46 ?>" text-anchor="middle"><?= esc($gaugeLabel) ?></text>
    </svg>
</div>
