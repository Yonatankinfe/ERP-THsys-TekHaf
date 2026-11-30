<?php
/**
 * THSys ERP — Reusable Empty State Component
 *
 * @var string      $title       Headline for the empty state
 * @var string|null $message     Secondary explanatory text
 * @var string      $icon        Font Awesome icon class
 * @var string|null $actionText  Optional CTA button text
 * @var string|null $actionUrl   Optional CTA button link
 * @var string|null $actionClick Optional CTA onclick handler
 * @var string      $class       Additional wrapper classes
 */

$title       = $title ?? lang('Reports.noData');
$message     = $message ?? lang('Reports.noDataDescription');
$icon        = $icon ?? 'fas fa-chart-line';
$class       = $class ?? '';
$actionText  = $actionText ?? null;
$actionUrl   = $actionUrl ?? null;
$actionClick = $actionClick ?? null;
?>
<div class="erp-empty-state <?= esc($class) ?>" role="status">
    <div class="erp-empty-state__icon">
        <i class="<?= esc($icon) ?>" aria-hidden="true"></i>
    </div>
    <div class="erp-empty-state__title"><?= esc($title) ?></div>
    <?php if (!empty($message)): ?>
        <div class="erp-empty-state__message"><?= esc($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($actionText)): ?>
        <div class="mt-3">
            <?php if (!empty($actionUrl)): ?>
                <a href="<?= esc($actionUrl) ?>" class="btn btn-sm btn-outline-secondary">
                    <?= esc($actionText) ?>
                </a>
            <?php elseif (!empty($actionClick)): ?>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="<?= esc($actionClick) ?>">
                    <?= esc($actionText) ?>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
