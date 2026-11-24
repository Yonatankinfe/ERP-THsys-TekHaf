<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Generic Container Pattern
 *
 * Provides a lightweight, versatile skeleton placeholder for lazy-loaded panels,
 * modal dialogs, drawers, generic cards, or content blocks where a specialized
 * pattern is not needed.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_generic', [
 *       'type'      => 'card', // 'card', 'list', 'box', 'banner'
 *       'rows'      => 3,
 *       'hasHeader' => true,
 *       'hasFooter' => false,
 *       'label'     => 'Loading content...',
 *   ]) ?>
 *
 * @var string|null $type      Container type: 'card', 'list', 'box', or 'banner' (default 'card')
 * @var int|null    $rows      Number of content rows/lines (default 3)
 * @var bool|null   $hasHeader Whether to show title header placeholder (default true)
 * @var bool|null   $hasFooter Whether to show action footer placeholder (default false)
 * @var string|null $height    Custom inline height (e.g. '180px')
 * @var string|null $label     Screen reader accessibility status message
 * @var string|null $class     Additional CSS classes for outer container
 */

$type      = $type ?? 'card';
$rows      = isset($rows) ? (int) $rows : 3;
$hasHeader = $hasHeader ?? true;
$hasFooter = $hasFooter ?? false;
$class     = $class ?? '';
$label     = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading...';

$styleAttr = ! empty($height) ? ' style="min-height: ' . esc($height, 'css') . ';"' : '';
?>
<div class="erp-skeleton erp-skeleton-generic <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <?php if ($type === 'banner'): ?>
            <div class="erp-skeleton__rect" style="height: <?= ! empty($height) ? esc($height, 'css') : '140px' ?>;"></div>
        <?php elseif ($type === 'list'): ?>
            <div class="erp-skeleton--card d-flex flex-column gap-3"<?= $styleAttr ?>>
                <?php if ($hasHeader): ?>
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                        <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 140px;"></span>
                        <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                    </div>
                <?php endif; ?>

                <?php for ($i = 0; $i < $rows; $i++): ?>
                    <div class="d-flex align-items-center gap-3 py-1 <?= $i < $rows - 1 ? 'border-bottom' : '' ?>">
                        <span class="erp-skeleton__avatar erp-skeleton__avatar--sm"></span>
                        <div class="d-flex flex-column gap-1 flex-grow-1">
                            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: <?= 50 + (($i % 3) * 15) ?>%;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: <?= 30 + (($i % 2) * 10) ?>%;"></span>
                        </div>
                        <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                    </div>
                <?php endfor; ?>

                <?php if ($hasFooter): ?>
                    <div class="d-flex justify-content-end border-top pt-2 mt-1">
                        <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 80px;"></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Card / Box Default -->
            <div class="erp-skeleton-generic__box"<?= $styleAttr ?>>
                <?php if ($hasHeader): ?>
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="erp-skeleton__avatar erp-skeleton__avatar--xs"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 150px;"></span>
                        </div>
                        <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-column gap-2 py-1">
                    <?php for ($i = 0; $i < $rows; $i++): ?>
                        <span class="erp-skeleton__line erp-skeleton__line--<?= $i === 0 ? 'lg' : 'md' ?>" style="width: <?= 85 - ($i * 15) ?>%;"></span>
                    <?php endfor; ?>
                </div>

                <?php if ($hasFooter): ?>
                    <div class="d-flex justify-content-end gap-2 border-top pt-2 mt-2">
                        <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 75px;"></span>
                        <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 90px;"></span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
