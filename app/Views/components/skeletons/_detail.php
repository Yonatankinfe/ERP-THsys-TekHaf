<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Detail Pattern
 *
 * Provides a realistic loading placeholder for entity view pages, definition
 * lists, client summary panels, vehicle/asset details, and drawer panels.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_detail', [
 *       'hasHeader'       => true,
 *       'sections'        => 2,
 *       'itemsPerSection' => 4,
 *       'hasSidebar'      => false,
 *       'label'           => 'Loading client details...',
 *   ]) ?>
 *
 * @var bool|null   $hasHeader       Whether to render the top identity card (default true)
 * @var int|null    $sections        Number of information section cards (default 2)
 * @var int|null    $itemsPerSection Number of key-value pairs per section (default 4)
 * @var bool|null   $hasSidebar      Whether to render a 2-column main/sidebar layout (default false)
 * @var string|null $label           Screen reader accessibility status message
 * @var string|null $class           Additional CSS classes for outer container
 */

$hasHeader       = $hasHeader ?? true;
$sections        = isset($sections) ? (int) $sections : 2;
$itemsPerSection = isset($itemsPerSection) ? (int) $itemsPerSection : 4;
$hasSidebar      = $hasSidebar ?? false;
$class           = $class ?? '';
$label           = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading details...';
?>
<div class="erp-skeleton erp-skeleton-detail <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <!-- Optional Top Header Card -->
        <?php if ($hasHeader): ?>
            <div class="erp-skeleton-detail__header-card">
                <div class="erp-skeleton-detail__identity">
                    <!-- Entity Avatar / Icon -->
                    <span class="erp-skeleton__avatar erp-skeleton__avatar--xl"></span>

                    <!-- Entity Title, Reference & Badges -->
                    <div class="erp-skeleton-detail__info">
                        <span class="erp-skeleton__line erp-skeleton__line--title" style="width: 220px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: 140px;"></span>
                        <div class="erp-skeleton-detail__badges">
                            <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                            <span class="erp-skeleton__badge erp-skeleton__badge--sm" style="width: 58px;"></span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="erp-skeleton-detail__actions">
                    <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 90px;"></span>
                    <span class="erp-skeleton__btn" style="width: 110px;"></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Content Area -->
        <div class="row g-4">
            <!-- Main Column -->
            <div class="<?= $hasSidebar ? 'col-12 col-lg-8' : 'col-12' ?>">
                <?php for ($s = 0; $s < $sections; $s++): ?>
                    <div class="erp-skeleton-detail__card">
                        <!-- Section Title -->
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <span class="erp-skeleton__line erp-skeleton__line--lg" style="width: 160px;"></span>
                            <span class="erp-skeleton__btn erp-skeleton__btn--icon-sm"></span>
                        </div>

                        <!-- Key-Value Grid -->
                        <div class="erp-skeleton-detail__grid">
                            <?php for ($i = 0; $i < $itemsPerSection; $i++): ?>
                                <div class="erp-skeleton-detail__item">
                                    <span class="erp-skeleton__label" style="width: <?= 30 + (($i % 3) * 10) ?>%;"></span>
                                    <span class="erp-skeleton__line erp-skeleton__line--md" style="width: <?= 50 + (($i % 4) * 12) ?>%;"></span>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- Optional Sidebar Column -->
            <?php if ($hasSidebar): ?>
                <div class="col-12 col-lg-4">
                    <div class="erp-skeleton-detail__card">
                        <span class="erp-skeleton__line erp-skeleton__line--lg mb-3" style="width: 130px;"></span>
                        <div class="d-flex flex-column gap-3">
                            <div class="erp-skeleton-detail__item">
                                <span class="erp-skeleton__label" style="width: 40%;"></span>
                                <span class="erp-skeleton__line erp-skeleton__line--title" style="width: 70%;"></span>
                            </div>
                            <div class="erp-skeleton-detail__item">
                                <span class="erp-skeleton__label" style="width: 50%;"></span>
                                <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 80%;"></span>
                            </div>
                            <span class="erp-skeleton__btn w-100 mt-2"></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
