<?php
/**
 * Loading skeleton placeholder for HTMX-lazy panels.
 *
 * Rendered as the initial content of a panel carrying an hx-get, so the
 * panel has sensible dimensions before the response arrives instead of
 * collapsing to zero height. Screen readers get a polite status message
 * rather than the decorative bars.
 */
$rows  = $rows ?? 4;
$label = $label ?? lang('FinancialDocuments.loading');
?>
<div class="erp-skeleton" role="status" aria-live="polite">
    <span class="visually-hidden"><?= esc($label) ?></span>
    <?php for ($i = 0; $i < (int) $rows; $i++): ?>
        <div class="erp-skeleton__row" aria-hidden="true">
            <span class="erp-skeleton__bar erp-skeleton__bar--avatar"></span>
            <span class="erp-skeleton__bar erp-skeleton__bar--text"></span>
            <span class="erp-skeleton__bar erp-skeleton__bar--chip"></span>
        </div>
    <?php endfor ?>
</div>
