<?php
/**
 * THSys ERP — Reusable KPI Metric Component
 * Neutral, calm, data-first card adhering to ERP tokens.
 *
 * @var string      $title       Metric label
 * @var float|int   $value       Numeric metric amount
 * @var string|null $displayText Optional pre-formatted display string (overrides numeric formatting)
 * @var bool        $isCurrency  Whether to show ISO currency prefix (default true)
 * @var bool        $showExact   Whether to show 2-decimal exact line (default true when currency)
 * @var string      $currency    ISO Currency code (passed from constant)
 * @var string|null $icon        Optional small icon class
 * @var string|null $subtitle    Optional context label
 * @var string|null $class       Additional wrapper class
 */

$title       = $title ?? '';
$value       = $value ?? 0.0;
$displayText = $displayText ?? null;
$isCurrency  = $isCurrency ?? true;
$showExact   = $showExact ?? $isCurrency;
$currency    = $currency ?? 'ETB';
$icon        = $icon ?? null;
$subtitle    = $subtitle ?? null;
$class       = $class ?? '';
?>
<div class="erp-kpi <?= esc($class) ?>">
    <div class="erp-kpi__header">
        <span class="erp-kpi__label"><?= esc($title) ?></span>
        <?php if (!empty($icon)): ?>
            <i class="<?= esc($icon) ?> erp-kpi__icon" aria-hidden="true"></i>
        <?php endif; ?>
    </div>

    <div class="erp-kpi__value-wrapper">
        <div class="d-flex align-items-baseline">
            <?php if ($isCurrency && $displayText === null): ?>
                <span class="erp-kpi__currency"><?= esc($currency) ?></span>
            <?php endif; ?>
            <span class="erp-kpi__value" title="<?= $displayText !== null ? esc($displayText) : number_format((float) $value, 2) . ($isCurrency ? ' ' . esc($currency) : '') ?>">
                <?php if ($displayText !== null): ?>
                    <?= esc($displayText) ?>
                <?php elseif ($isCurrency): ?>
                    <?= function_exists('short_number') ? esc(short_number((float) $value)) : esc(number_format((float) $value, 0)) ?>
                <?php else: ?>
                    <?= esc(number_format((float) $value, 0)) ?>
                <?php endif; ?>
            </span>
        </div>
        <?php if ($showExact && $displayText === null): ?>
            <div class="erp-kpi__exact">
                <?= number_format((float) $value, 2) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="erp-kpi__footer">
        <?php if (!empty($subtitle)): ?>
            <span><?= esc($subtitle) ?></span>
        <?php else: ?>
            <span><?= lang('Reports.kpiAudited') ?></span>
        <?php endif; ?>
    </div>
</div>
