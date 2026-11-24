<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Profile Pattern
 *
 * Provides a realistic loading placeholder for user profiles, employee HR files,
 * client dossiers, and vehicle/equipment master overview cards.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_profile', [
 *       'hasCover' => false,
 *       'hasTabs'  => true,
 *       'label'    => 'Loading user profile...',
 *   ]) ?>
 *
 * @var bool|null   $hasCover Whether to show top cover/banner placeholder (default false)
 * @var bool|null   $hasTabs  Whether to show navigation subtabs (default true)
 * @var string|null $label    Screen reader accessibility status message
 * @var string|null $class    Additional CSS classes for outer container
 */

$hasCover = $hasCover ?? false;
$hasTabs  = $hasTabs ?? true;
$class    = $class ?? '';
$label    = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading profile...';
?>
<div class="erp-skeleton erp-skeleton-profile <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <!-- Optional Profile Banner -->
        <?php if ($hasCover): ?>
            <div class="erp-skeleton-profile__banner erp-skeleton__shimmer"></div>
        <?php endif; ?>

        <!-- Profile Header Card -->
        <div class="erp-skeleton-profile__card">
            <div class="erp-skeleton-profile__header">
                <!-- User Avatar & Identity -->
                <div class="erp-skeleton-profile__user">
                    <span class="erp-skeleton__avatar erp-skeleton__avatar--xl"></span>
                    <div class="d-flex flex-column gap-1">
                        <span class="erp-skeleton__line erp-skeleton__line--title" style="width: 180px;"></span>
                        <span class="erp-skeleton__line erp-skeleton__line--sm" style="width: 120px;"></span>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <span class="erp-skeleton__badge erp-skeleton__badge--sm"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--xs" style="width: 90px;"></span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex align-items-center gap-2">
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 90px;"></span>
                    <span class="erp-skeleton__btn" style="width: 120px;"></span>
                </div>
            </div>

            <!-- Profile Subtabs -->
            <?php if ($hasTabs): ?>
                <div class="erp-skeleton-profile__tabs">
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 80px;"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 95px;"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 85px;"></span>
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 70px;"></span>
                </div>
            <?php endif; ?>

            <!-- Profile Summary Fields -->
            <div class="row g-3">
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="d-flex flex-column gap-1">
                            <span class="erp-skeleton__label" style="width: 50%;"></span>
                            <span class="erp-skeleton__line erp-skeleton__line--md" style="width: 75%;"></span>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
