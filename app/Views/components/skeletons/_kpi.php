<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: KPI Metric Pattern
 *
 * Provides a realistic loading placeholder for KPI metric cards, statistic tiles,
 * and executive summary strips across ERP dashboards and module landing pages.
 *
 * Usage:
 *   Single KPI Card:
 *     <?= view('App\Views\components\skeletons\_kpi') ?>
 *
 *   Grid of 4 KPI Cards:
 *     <?= view('App\Views\components\skeletons\_kpi', ['count' => 4, 'columns' => 4]) ?>
 *
 * @var int|null    $count   Number of KPI cards to render (default 1)
 * @var int|null    $columns Grid columns if count > 1 (e.g. 2, 3, 4; default 4)
 * @var string|null $label   Screen reader accessibility status message
 * @var string|null $class   Additional CSS classes for outer container
 */

$count   = isset($count) ? (int) $count : 1;
$columns = isset($columns) ? (int) $columns : 4;
$class   = $class ?? '';
$label   = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading metrics...';

// Compute Bootstrap column class for grid
$colClass = 'col-12 col-md-6 col-xl-3';
if ($columns === 2) {
    $colClass = 'col-12 col-md-6';
} elseif ($columns === 3) {
    $colClass = 'col-12 col-md-4';
} elseif ($columns === 1) {
    $colClass = 'col-12';
}
?>
<div class="erp-skeleton erp-skeleton-kpi <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <?php if ($count > 1): ?>
            <div class="row g-3">
                <?php for ($i = 0; $i < $count; $i++): ?>
                    <div class="<?= $colClass ?>">
                        <div class="erp-skeleton-kpi__card">
                            <div class="erp-skeleton-kpi__header">
                                <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: <?= 45 + (($i % 3) * 12) ?>%;"></span>
                                <span class="erp-skeleton__avatar erp-skeleton__avatar--md"></span>
                            </div>
                            <div class="erp-skeleton-kpi__value">
                                <span class="erp-skeleton__line erp-skeleton__line--display" style="width: <?= 50 + (($i % 3) * 15) ?>%;"></span>
                            </div>
                            <div class="erp-skeleton-kpi__footer">
                                <span class="erp-skeleton__badge erp-skeleton__badge--sm" style="width: 52px;"></span>
                                <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 40%;"></span>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        <?php else: ?>
            <div class="erp-skeleton-kpi__card">
                <div class="erp-skeleton-kpi__header">
                    <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: 50%;"></span>
                    <span class="erp-skeleton__avatar erp-skeleton__avatar--md"></span>
                </div>
                <div class="erp-skeleton-kpi__value">
                    <span class="erp-skeleton__line erp-skeleton__line--display" style="width: 60%;"></span>
                </div>
                <div class="erp-skeleton-kpi__footer">
                    <span class="erp-skeleton__badge erp-skeleton__badge--sm" style="width: 52px;"></span>
                    <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 45%;"></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
