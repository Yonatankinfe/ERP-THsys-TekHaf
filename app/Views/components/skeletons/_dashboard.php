<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Dashboard Pattern
 *
 * Composes KPI strips, chart widgets, and data tables to simulate an entire
 * modular ERP dashboard while asynchronous data endpoints load.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_dashboard', [
 *       'kpiCount'    => 4,
 *       'chartsCount' => 2,
 *       'hasTable'    => true,
 *       'label'       => 'Loading dashboard overview...',
 *   ]) ?>
 *
 * @var int|null    $kpiCount    Number of top KPI cards (default 4)
 * @var int|null    $chartsCount Number of chart widgets (default 2)
 * @var bool|null   $hasTable    Whether to include recent transactions table (default true)
 * @var string|null $label       Screen reader accessibility status message
 * @var string|null $class       Additional CSS classes for outer container
 */

$kpiCount    = isset($kpiCount) ? (int) $kpiCount : 4;
$chartsCount = isset($chartsCount) ? (int) $chartsCount : 2;
$hasTable    = $hasTable ?? true;
$class       = $class ?? '';
$label       = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading dashboard...';
?>
<div class="erp-skeleton erp-skeleton-dashboard <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true" class="d-flex flex-column gap-4">
        <!-- 1. Top KPI Summary Strip -->
        <?php if ($kpiCount > 0): ?>
            <div>
                <?= view('App\Views\components\skeletons\_kpi', [
                    'count'   => $kpiCount,
                    'columns' => min($kpiCount, 4),
                    'label'   => $label,
                ]) ?>
            </div>
        <?php endif; ?>

        <!-- 2. Mid Section: Analytics Charts -->
        <?php if ($chartsCount > 0): ?>
            <div class="row g-4">
                <div class="<?= $chartsCount > 1 ? 'col-12 col-lg-8' : 'col-12' ?>">
                    <?= view('App\Views\components\skeletons\_chart', [
                        'type'   => 'bar',
                        'height' => '240px',
                        'label'  => $label,
                    ]) ?>
                </div>

                <?php if ($chartsCount > 1): ?>
                    <div class="col-12 col-lg-4">
                        <?= view('App\Views\components\skeletons\_chart', [
                            'type'   => 'donut',
                            'height' => '240px',
                            'label'  => $label,
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- 3. Bottom Section: Recent Activity / Transactions Table -->
        <?php if ($hasTable): ?>
            <div>
                <?= view('App\Views\components\skeletons\_table', [
                    'rows'          => 5,
                    'cols'          => 5,
                    'hasToolbar'    => false,
                    'hasHeader'     => true,
                    'hasPagination' => true,
                    'card'          => true,
                    'label'         => $label,
                ]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
