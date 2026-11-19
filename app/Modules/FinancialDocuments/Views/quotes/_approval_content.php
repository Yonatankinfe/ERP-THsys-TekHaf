<?php
$isDraft = $voucher->approval_status === 'draft';
?>

<form id="approval-form"
      method="post"
      hx-post="<?= $adminLink . 'process-approval' ?>"
      hx-target="#approval-alerts"
      hx-swap="innerHTML"
      hx-indicator="#approval-submit-indicator"
      hx-on::after-request="if(event.detail.successful) { setTimeout(closeModal, 1500); }">
    <?= csrf_field() ?>

    <input type="hidden" name="voucher_id" value="<?= esc($voucher->id, 'attr') ?>">
    <input type="hidden" name="hash_id" value="<?= esc($voucher->hash_id, 'attr') ?>">
    <input type="hidden" name="action" value="<?= $isDraft ? 'request' : 'approve' ?>">

    <div class="erp-modal__body modal-body">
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
            'showExpiryWarning'   => true,
        ]) ?>
    </div>

    <!-- ================================================================
         PINNED FOOTER — the amount you are signing off on + the decision.
         #approval-alerts stays the HTMX target for the server's answer.
         ================================================================ -->
    <div class="erp-modal__foot wf-foot">
        <div id="approval-alerts" class="wf-foot__alerts" role="status" aria-live="polite"></div>

        <div class="wf-foot__total">
            <span class="wf-foot__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?><?= ! empty($voucher->currency) ? ' (' . esc($voucher->currency) . ')' : '' ?></span>
            <span class="wf-foot__value"><?= formatDecimal($voucher->grand_total_amount) ?></span>
            <span class="wf-foot__note">
                <?= $isDraft ? 'Sent to the supervisor for review.' : 'Approving locks this proforma against further edits.' ?>
            </span>
        </div>

        <div class="wf-foot__actions">

            <?php if ($isDraft): ?>
                <button type="submit" class="erp-modal__btn erp-modal__btn--primary" id="approval-submit">
                    <span id="approval-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                    <i class="fas fa-paper-plane me-1" aria-hidden="true"></i>
                    <?= lang('FinancialDocuments.labelSubmitForApproval') ?>
                </button>
            <?php else: ?>
                <button type="submit" class="erp-modal__btn erp-modal__btn--success" id="approval-submit">
                    <span id="approval-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                    <i class="fas fa-check-double me-1" aria-hidden="true"></i>
                    <?= lang('FinancialDocuments.labelApprove') ?>
                </button>
            <?php endif ?>

            <button type="button" class="erp-modal__btn erp-modal__btn--ghost" onclick="closeModal()">
                <?= lang('FinancialDocuments.labelClose') ?>
            </button>

        </div>
    </div>
</form>

<script>
// Handle form submission button state
document.getElementById('approval-form')?.addEventListener('htmx:configRequest', function(evt) {
    const submitBtn = document.getElementById('approval-submit');
    const indicator = document.getElementById('approval-submit-indicator');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

document.getElementById('approval-form')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('approval-submit');
    const indicator = document.getElementById('approval-submit-indicator');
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