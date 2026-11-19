<?php
$icon        = $icon ?? 'inbox';
$actionLabel = $actionLabel ?? null;
$actionUrl   = $actionUrl ?? null;
$hx          = $hx ?? false;
?>
<div class="text-center py-5 px-3">
    <div class="text-secondary opacity-50 mb-3">
        <i class="fas fa-<?= esc($icon) ?> fa-3x"></i>
    </div>
    <p class="text-muted mb-4"><?= esc($message) ?></p>
    <?php if ($actionLabel !== null && $actionUrl !== null): ?>
        <?php if ($hx): ?>
            <button type="button" class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill"
                hx-get="<?= esc($actionUrl, 'attr') ?>"
                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <i class="fas fa-plus me-2"></i> <?= esc($actionLabel) ?>
            </button>
        <?php else: ?>
            <a href="<?= esc($actionUrl, 'attr') ?>" class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill">
                <i class="fas fa-plus me-2"></i> <?= esc($actionLabel) ?>
            </a>
        <?php endif ?>
    <?php endif ?>
</div>
