<?php
/**
 * Shared confirmation dialog for destructive actions.
 *
 * Expects a confirmUrl. Rather than firing the request from JS, the dialog
 * exposes a plain anchor that HTMX follows, so the server response (which
 * is a redirect carrying a flash message) flows through the normal path.
 * The dialog is a real Bootstrap modal, so Escape, backdrop-click and
 * focus trapping all keep working.
 */
$id         = $id ?? 'confirmModal';
$icon       = $icon ?? 'triangle-exclamation';
$tone       = $tone ?? 'danger';
$title      = $title ?? lang('Bonfire.confirm');
$message    = $message ?? '';
$confirmUrl = $confirmUrl ?? '';
$confirmTxt = $confirmText ?? lang('Production.confirm');
$cancelTxt  = $cancelText ?? lang('Production.cancelAction');
?>
<div class="modal fade po-confirm" id="<?= esc($id, 'attr') ?>" tabindex="-1"
     aria-labelledby="<?= esc($id, 'attr') ?>-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="po-confirm__icon po-confirm__icon--<?= esc($tone, 'attr') ?>">
                    <i class="fas fa-<?= esc($icon, 'attr') ?>" aria-hidden="true"></i>
                </div>
                <h5 class="modal-title h6 mt-3 mb-2" id="<?= esc($id, 'attr') ?>-label">
                    <?= esc($title) ?>
                </h5>
                <p class="text-muted small mb-0"><?= $message ?></p>
            </div>
            <div class="modal-footer border-0 pt-0 pb-4 px-4 justify-content-center gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal"><?= esc($cancelTxt) ?></button>
                <a href="<?= esc($confirmUrl, 'attr') ?>"
                   class="btn btn-<?= esc($tone === 'danger' ? 'danger' : 'primary', 'attr') ?> rounded-pill px-4">
                    <?= esc($confirmTxt) ?>
                </a>
            </div>
        </div>
    </div>
</div>
