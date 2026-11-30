<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Chart Pattern
 *
 * Provides a realistic loading placeholder for Chart.js, ApexCharts,
 * analytics graphs, bar/line charts, and donut distribution widgets.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_chart', [
 *       'type'      => 'bar', // 'bar', 'donut', 'line'
 *       'height'    => '260px',
 *       'hasHeader' => true,
 *       'hasLegend' => true,
 *       'label'     => 'Loading analytics chart...',
 *   ]) ?>
 *
 * @var string|null $type      Chart type: 'bar', 'donut', or 'line' (default 'bar')
 * @var string|null $height    Chart area height (default '240px')
 * @var bool|null   $hasHeader Whether to show card title and period selector skeleton (default true)
 * @var bool|null   $hasLegend Whether to show legend indicator chips (default true)
 * @var string|null $label     Screen reader accessibility status message
 * @var string|null $class     Additional CSS classes for outer container
 */

$type      = $type ?? 'bar';
$height    = $height ?? '240px';
$hasHeader = $hasHeader ?? true;
$hasLegend = $hasLegend ?? true;
$class     = $class ?? '';
$label     = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading chart...';

// Staggered heights for realistic bar chart visualization
$barHeights = [45, 75, 60, 90, 55, 80, 65, 40];
?>
<div class="erp-skeleton erp-skeleton-chart <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <div class="erp-skeleton-chart__card">
            <!-- Optional Chart Header -->
            <?php if ($hasHeader): ?>
                <div class="erp-skeleton-chart__header">
                    <div>
                        <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 140px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs mt-1" style="width: 90px;"></span>
                    </div>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 90px;"></span>
                </div>
            <?php endif; ?>

            <!-- Chart Canvas Placeholder -->
            <?php if ($type === 'donut'): ?>
                <div class="erp-skeleton-chart__donut-container" style="min-height: <?= esc($height, 'css') ?>;">
                    <div class="erp-skeleton-chart__donut erp-skeleton__shimmer">
                        <div class="erp-skeleton-chart__donut-hole"></div>
                    </div>
                </div>
            <?php elseif ($type === 'line'): ?>
                 <div class="erp-skeleton-chart__canvas erp-skeleton-chart__canvas--line"
                        style="height: <?= esc($height, 'css') ?>;">
                        <svg class="erp-skeleton-chart__line-svg"
                             viewBox="0 0 1000 260"
                             preserveAspectRatio="none"
                             aria-hidden="true">
                            <polyline class="erp-skeleton-chart__line erp-skeleton__shimmer"
                                      points="0,210 125,150 250,175 375,110 500,140 625,70 750,120 875,50 1000,95" />
                        </svg>
                </div>
            <?php else: ?>                
                <div class="erp-skeleton-chart__canvas" style="min-height: <?= esc($height, 'css') ?>;">
                    <div class="erp-skeleton-chart__bars" style="height: <?= esc($height, 'css') ?>;">
                        <?php foreach ($barHeights as $h): ?>
                            <div class="erp-skeleton-chart__bar-col erp-skeleton__shimmer" style="height: <?= $h ?>%;"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Optional Chart Legend -->
            <?php if ($hasLegend): ?>
                <div class="erp-skeleton-chart__legend">
                    <div class="d-flex align-items-center gap-2">
                        <span class="erp-skeleton__circle erp-skeleton__circle--xs"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 60px;"></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="erp-skeleton__circle erp-skeleton__circle--xs"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 70px;"></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="erp-skeleton__circle erp-skeleton__circle--xs"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 55px;"></span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
