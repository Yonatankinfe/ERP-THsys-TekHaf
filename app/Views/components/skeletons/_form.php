<?php
/**
 * THSys ERP — Common Skeleton Loading System
 * Component: Form Pattern
 *
 * Provides a realistic loading placeholder for HTMX-driven edit/create forms,
 * configuration dialogs, voucher creation forms, and modal forms.
 *
 * Usage:
 *   <?= view('App\Views\components\skeletons\_form', [
 *       'fields'     => 6,
 *       'columns'    => 2,
 *       'hasTabs'    => false,
 *       'hasActions' => true,
 *       'label'      => 'Loading form...',
 *   ]) ?>
 *
 * @var int|null    $fields     Number of form fields/groups to display (default 6)
 * @var int|null    $columns    Grid columns: 1, 2, 3, or 4 (default 2)
 * @var bool|null   $hasTabs    Whether to show top navigation tab skeleton (default false)
 * @var bool|null   $hasCard    Whether to wrap form inside an ERP card container (default true)
 * @var bool|null   $hasActions Whether to show bottom action buttons (default true)
 * @var string|null $label      Screen reader accessibility status message
 * @var string|null $class      Additional CSS classes for outer container
 */

$fields     = isset($fields) ? (int) $fields : 6;
$columns    = isset($columns) ? (int) $columns : 2;
$hasTabs    = $hasTabs ?? false;
$hasCard    = $hasCard ?? true;
$hasActions = $hasActions ?? true;
$class      = $class ?? '';
$label      = $label ?? (function_exists('lang') ? lang('Common.loading') : null) ?? 'Loading form...';

// Safe column modifier
$gridColClass = 'erp-skeleton-form__grid--2col';
if ($columns === 1) {
    $gridColClass = 'erp-skeleton-form__grid--1col';
} elseif ($columns === 3) {
    $gridColClass = 'erp-skeleton-form__grid--3col';
} elseif ($columns === 4) {
    $gridColClass = 'erp-skeleton-form__grid--4col';
}
?>
<div class="erp-skeleton erp-skeleton-form <?= esc($class) ?>"
     role="status"
     aria-busy="true"
     aria-live="polite">

    <span class="visually-hidden"><?= esc($label) ?></span>

    <div aria-hidden="true">
        <!-- Optional Tabs Header -->
        <?php if ($hasTabs): ?>
            <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-2">
                <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 100px;"></span>
                <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 110px;"></span>
                <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 90px;"></span>
            </div>
        <?php endif; ?>

        <!-- Form Body Container -->
        <div class="<?= $hasCard ? 'erp-skeleton-form__card' : '' ?>">
            <div class="erp-skeleton-form__grid <?= $gridColClass ?>">
                <?php for ($i = 0; $i < $fields; $i++): ?>
                    <?php
                        // Check if this field should be full-width (e.g. textarea at the end)
                        $isFullWidth = ($i === $fields - 1 && $fields % $columns !== 0);
                        $isTextarea  = ($i === $fields - 1 && $fields >= 4);
                    ?>
                    <div class="erp-skeleton-form__group <?= $isFullWidth ? 'erp-skeleton-form__group--full' : '' ?>">
                        <!-- Label -->
                        <span class="erp-skeleton__label" style="width: <?= 28 + (($i % 4) * 8) ?>%;"></span>

                        <!-- Input Control -->
                        <?php if ($isTextarea): ?>
                            <span class="erp-skeleton__rect" style="height: 84px;"></span>
                        <?php else: ?>
                            <span class="erp-skeleton__input"></span>
                        <?php endif; ?>

                        <!-- Subtle helper text on some fields -->
                        <?php if ($i % 3 === 0): ?>
                            <span class="erp-skeleton__line erp-skeleton__line--xs mt-1" style="width: 45%;"></span>
                        <?php endif; ?>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- Optional Actions Footer -->
            <?php if ($hasActions): ?>
                <div class="erp-skeleton-form__actions">
                    <span class="erp-skeleton__btn erp-skeleton__btn--sm" style="width: 85px;"></span>
                    <span class="erp-skeleton__btn" style="width: 120px;"></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
