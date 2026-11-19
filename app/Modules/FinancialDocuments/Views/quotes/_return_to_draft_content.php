<?php
/* Return a pending proforma to Draft. Server contract unchanged: same endpoint, same fields, action = return_to_draft. */
?>

<form id="approval-form"
      method="post"
      hx-post="<?= $adminLink . 'process-approval' ?>"
      hx-target="#approval-alerts"
      hx-swap="innerHTML"
      hx-indicator="#return-to-draft-submit-indicator"
      hx-on::after-request="if(event.detail.successful) { setTimeout(closeModal, 1500); }">
    <?= csrf_field() ?>

    <input type="hidden" name="voucher_id" value="<?= esc($voucher->id, 'attr') ?>">
    <input type="hidden" name="hash_id" value="<?= esc($voucher->hash_id, 'attr') ?>">
    <input type="hidden" name="action" value="return_to_draft">

    <div class="erp-modal__body">

        <!-- What will happen: the status change, spelled out -->
        <div class="erp-hint erp-hint--warning" role="note">
            <i class="fas fa-rotate-left" aria-hidden="true"></i>
            <div>
                <strong>Return this proforma to Draft?</strong>
                <p class="mb-0 mt-1">
                    Its status changes from <?= getApprovalBadge($voucher->approval_status) ?>
                    <i class="fas fa-arrow-right mx-1" aria-hidden="true"></i> <?= getApprovalBadge('draft') ?>.
                    It can be edited again, and it has to be submitted for approval again.
                </p>
            </div>
        </div>

        <?= view('App\\Modules\\FinancialDocuments\\Views\\quotes\\_proforma_review', [
            'voucher'             => $voucher,
            'client'              => $client ?? null,
            'agent'               => $agent ?? null,
            'approver'            => $approver ?? null,
            'items'               => $items ?? [],
            'offerLabel'          => $offerLabel ?? '',
            'deliveryTimeLabel'   => $deliveryTimeLabel ?? '',
            'paymentMethodLabel'  => $paymentMethodLabel ?? '',
            'warrantyPeriodLabel' => $warrantyPeriodLabel ?? '',
            'showExpiryWarning'   => false,
        ]) ?>
    </div>

    <!-- Pinned footer. #approval-alerts stays the HTMX target for the server's answer. -->
    <div class="erp-modal__foot wf-foot">
        <div id="approval-alerts" class="wf-foot__alerts" role="status" aria-live="polite"></div>

        <div class="wf-foot__total">
            <span class="wf-foot__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?><?= ! empty($voucher->currency) ? ' (' . esc($voucher->currency) . ')' : '' ?></span>
            <span class="wf-foot__value"><?= formatDecimal($voucher->grand_total_amount) ?></span>
            <span class="wf-foot__note">Status changes to Draft.</span>
        </div>

        <div class="wf-foot__actions">
            <button type="button" class="erp-modal__btn erp-modal__btn--ghost" onclick="closeModal()">
                <?= lang('FinancialDocuments.labelClose') ?>
            </button>

            <button type="submit" class="erp-modal__btn erp-modal__btn--warning" id="return-to-draft-submit">
                <span id="return-to-draft-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                <i class="fas fa-rotate-left me-1" aria-hidden="true"></i>
                <?= lang('FinancialDocuments.labelConfirmAndReturnToDraft') ?>
            </button>
        </div>
    </div>
</form>

<script>
// Handle form submission button state
document.getElementById('approval-form')?.addEventListener('htmx:configRequest', function(evt) {
    const submitBtn = document.getElementById('return-to-draft-submit');
    const indicator = document.getElementById('return-to-draft-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

// Reset button state after request; on success close the modal and refresh the page
document.getElementById('approval-form')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('return-to-draft-submit');
    const indicator = document.getElementById('return-to-draft-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }

    if (evt.detail.successful && evt.detail.xhr.response.includes('success')) {
        setTimeout(closeModal, 1500);

        if (typeof refreshTransferList === 'function') {
            setTimeout(refreshTransferList, 2000);
        } else {
            setTimeout(() => window.location.reload(), 2000);
        }
    }
});
</script>