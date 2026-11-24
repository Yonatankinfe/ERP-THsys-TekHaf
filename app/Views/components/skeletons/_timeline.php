<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Timeline / Activity Pattern
 *
 * Provides a realistic loading placeholder for chronological activity logs,
 * audit trails, workflow history, maintenance logs, and tracking events.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_timeline', [
 *       'items'     => 4,
 *       'hasHeader' => true,
 *       'label'     => 'Loading audit trail...',
 *   ]) ?>
 *
 * @var int|null    $items     Number of chronological events to display (default 4)
 * @var bool|null   $hasHeader Whether to show section title header (default false)
 * @var string|null $label     Screen reader accessibility status message
 * @var string|null $class     Additional CSS classes for outer container
 */

$items     = isset($items) ? (int) $items : 4;
$hasHeader = $hasHeader ?? false;
$class     = $class ?? '';
$label     = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading timeline...';
?>
<div class="erp-skeleton erp-skeleton-timeline <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true" class="erp-skeleton--card">
        <!-- Optional Section Header -->
        <?php if ($hasHeader): ?>
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
                <span class="erp-skeleton__line erp-skeleton__line--lg" style="width: 140px;"></span>
                <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
            </div>
        <?php endif; ?>

        <!-- Timeline Entries -->
        <?php for ($i = 0; $i < $items; $i++): ?>
            <div class="erp-skeleton-timeline__item">
                <!-- Vertical Track Connecting Markers -->
                <div class="erp-skeleton-timeline__track"></div>

                <!-- Event Marker -->
                <div class="erp-skeleton-timeline__marker erp-skeleton__shimmer"></div>

                <!-- Event Body -->
                <div class="erp-skeleton-timeline__body">
                    <!-- Title & Timestamp -->
                    <div class="erp-skeleton-timeline__header">
                        <span class="erp-skeleton__line erp-skeleton__line--md" style="width: <?= 40 + (($i % 3) * 15) ?>%;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 75px;"></span>
                    </div>

                    <!-- Description Text -->
                    <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: <?= 70 + (($i % 2) * 20) ?>%;"></span>

                    <!-- Author Avatar & Chip -->
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <span class="erp-skeleton__avatar erp-skeleton__avatar--xs"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 90px;"></span>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>
