<?php
use App\Modules\Items\Models\ItemModel;

$itemModel = new ItemModel();

/* ---- Presentation-only state (server contract unchanged) ---- */
$isDraft    = $voucher->approval_status === 'draft';
$isApproved = $voucher->approval_status === 'approved';
$issueTs    = ! empty($voucher->issue_date) ? strtotime($voucher->issue_date) : false;
$validTs    = ! empty($voucher->valid_until) ? strtotime($voucher->valid_until) : false;
$daysLeft   = $validTs !== false ? (int) floor(($validTs - strtotime('today')) / 86400) : null;
$itemCount  = isset($items) && is_countable($items) ? count($items) : 0;

$clientPhone = trim((string) ($client->phone ?? ''));
$clientEmail = trim((string) ($client->primary_email ?? ''));
$clientTin   = trim((string) ($client->tin ?? ''));
$agentName   = isset($agent) ? trim($agent->first_name . ' ' . $agent->last_name) : '';

$validityChip = '';
if ($daysLeft !== null) {
    if ($daysLeft < 0) {
        $validityChip = ['danger', 'Expired'];
    } elseif ($daysLeft === 0) {
        $validityChip = ['warning', 'Expires today'];
    } elseif ($daysLeft <= 7) {
        $validityChip = ['warning', 'Expires in ' . $daysLeft . ' ' . ($daysLeft === 1 ? 'day' : 'days')];
    }
}

/* Definition-grid cell. $html is trusted markup: callers escape what they pass in. */
$fact = static fn (string $label, string $html, string $valueClass = ''): string =>
    '<div class="erp-defgrid__item"><span class="erp-defgrid__label">' . esc($label) . '</span><p class="erp-defgrid__value ' . $valueClass . '">' . $html . '</p></div>';

/* Terms cell with a muted N/A fallback. */
$term = static function (string $label, $value) use ($fact): string {
    $value = trim((string) ($value ?? ''));

    return $value === ''
        ? $fact($label, 'N/A', 'erp-defgrid__value--muted')
        : $fact($label, esc($value));
};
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

    <div class="erp-modal__body">

        <?php if (! $isApproved && $daysLeft !== null && $daysLeft < 0): ?>
            <div class="erp-hint erp-hint--warning" role="alert">
                <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                <div>The validity period of this proforma has ended. Check the dates before you continue.</div>
            </div>
        <?php endif ?>

        <!-- ============================================================
             OVERVIEW — who issued it → who it is for, plus the facts
             ============================================================ -->
        <section class="erp-overview ap-card ap-overview" aria-label="<?= esc(lang('FinancialDocuments.labelBillTo'), 'attr') ?>">
            <div class="erp-overview__route">
                <div class="erp-node">
                    <span class="erp-node__icon"><i class="fas fa-user" aria-hidden="true"></i></span>
                    <span class="erp-node__text">
                        <span class="erp-node__role"><?= lang('FinancialDocuments.labelIssuedBy') ?></span>
                        <span class="erp-node__name"><?= esc($agentName !== '' ? $agentName : '—') ?></span>
                    </span>
                </div>

                <span class="erp-overview__flow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>

                <div class="erp-node erp-node--to">
                    <span class="erp-node__icon"><i class="fas fa-building" aria-hidden="true"></i></span>
                    <span class="erp-node__text">
                        <span class="erp-node__role"><?= lang('FinancialDocuments.labelBillTo') ?></span>
                        <span class="erp-node__name"><?= esc((string) $voucher->client_with_bank) ?></span>
                        <?php if ($clientTin !== ''): ?>
                            <span class="erp-node__code"><?= lang('FinancialDocuments.labelTin') ?> <?= esc($clientTin) ?></span>
                        <?php endif ?>
                        <span class="ap-node__contact">
                            <span><i class="fas fa-phone" aria-hidden="true"></i><?= esc($clientPhone) ?: '—' ?></span>
                            <?php if ($clientEmail !== ''): ?>
                                <span><i class="fas fa-envelope" aria-hidden="true"></i><?= esc($clientEmail) ?></span>
                            <?php endif ?>
                        </span>
                    </span>
                </div>
            </div>

            <div class="erp-defgrid">
                <?php if ($issueTs !== false): ?>
                    <?= $fact(lang('FinancialDocuments.labelQuoteDate'), esc(date('M d, Y', $issueTs))) ?>
                <?php endif ?>
                <?php if ($validTs !== false): ?>
                    <?= $fact(
                        lang('FinancialDocuments.labelValidUntil'),
                        esc(date('M d, Y', $validTs)) . ($validityChip ? ' <span class="erp-chip erp-chip--' . $validityChip[0] . ' ap-chip-inline">' . esc($validityChip[1]) . '</span>' : '')
                    ) ?>
                <?php endif ?>
                <?= $fact(lang('FinancialDocuments.labelStatus'), getApprovalBadge($voucher->approval_status)) ?>
                <?php if ($isApproved && isset($approver)): ?>
                    <?= $fact(lang('FinancialDocuments.labelApprovedBy'), esc(trim($approver->first_name . ' ' . $approver->last_name))) ?>
                    <?php if (! empty($voucher->approved_at)): ?>
                        <?= $fact(lang('FinancialDocuments.labelApprovedAt'), esc(date('M d, Y, H:i', strtotime($voucher->approved_at)))) ?>
                    <?php endif ?>
                <?php endif ?>
            </div>
        </section>

        <!-- ============================================================
             ITEMS — what is being quoted, and the totals
             ============================================================ -->
        <section>
            <h6 class="ap-title">
                <?= lang('FinancialDocuments.quoteItems') ?>
                <span class="erp-chip erp-chip--muted"><?= $itemCount ?></span>
            </h6>

            <div class="erp-table-wrap">
                <table class="erp-table ap-items">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col"><?= lang('FinancialDocuments.labelItemDescription') ?></th>
                            <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
                            <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
                            <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($itemCount > 0): ?>
                            <?php $serialNumber = 1; ?>
                            <?php foreach ($items as $item): ?>
                                <?php $itemCode = $itemModel->getCodeById($item['item_id']); ?>
                                <tr>
                                    <td class="erp-td--ln ap-c-ln"><?= $serialNumber ?></td>
                                    <td class="ap-c-item">
                                        <div class="erp-desc"><?= esc($item['item_description']) ?></div>
                                        <?php if (! empty($itemCode)): ?><div class="erp-code"><?= esc($itemCode) ?></div><?php endif ?>
                                    </td>
                                    <td class="erp-td--num ap-c-qty" data-label="<?= esc(lang('FinancialDocuments.labelItemQuantity'), 'attr') ?>"><?= number_format($item['quantity'], 0) ?></td>
                                    <td class="erp-td--num ap-c-price" data-label="<?= esc(lang('FinancialDocuments.labelItemUnitPrice'), 'attr') ?>"><?= formatDecimal($item['unit_price']) ?></td>
                                    <td class="erp-td--num ap-c-total" data-label="<?= esc(lang('FinancialDocuments.labelItemLineTotal'), 'attr') ?>"><?= formatDecimal($item['line_amount']) ?></td>
                                </tr>
                                <?php $serialNumber++; ?>
                            <?php endforeach ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">No items found</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>

            <div class="ap-totals">
                <div class="erp-totals">
                    <div class="erp-totals__row">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></span>
                        <span class="erp-totals__value"><?= formatDecimal($voucher->sub_total_amount) ?></span>
                    </div>
                    <div class="erp-totals__row">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></span>
                        <span class="erp-totals__value"><?= formatDecimal($voucher->tax_amount) ?></span>
                    </div>
                    <div class="erp-totals__row erp-totals__row--total">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></span>
                        <span class="erp-totals__value"><?= formatDecimal($voucher->grand_total_amount) ?></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================================
             TERMS & CONDITIONS — short facts as a grid, long text as notes
             ============================================================ -->
        <section>
            <h6 class="ap-title">
                <i class="fas fa-handshake text-accent" aria-hidden="true"></i>
                <?= lang('FinancialDocuments.labelTermsConditions') ?>
            </h6>

            <div class="ap-card ap-terms">
                <div class="erp-defgrid">
                    <?= $term(lang('FinancialDocuments.countryOfOrigin'), $voucher->country_of_origin ?? '') ?>
                    <?= $term(lang('FinancialDocuments.yearOfManufacture'), $voucher->year_of_manufacture ?? '') ?>
                    <?= $term(lang('FinancialDocuments.manufacturer'), $voucher->manufacturer ?? '') ?>
                    <?= $term(lang('FinancialDocuments.priceCondition'), $voucher->price_condition ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelOfferValidity'), $offerLabel ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelDeliveryTime'), $deliveryTimeLabel ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelPaymentMethod'), $paymentMethodLabel ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelWarrantyPeriod'), $warrantyPeriodLabel ?? '') ?>
                </div>

                <div class="ap-terms__notes">
                    <?= $term(lang('FinancialDocuments.labelPaymentTerms'), $voucher->payment_terms ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelAfterSalesService'), $voucher->after_sales_service_text ?? '') ?>
                    <?= $term(lang('FinancialDocuments.labelTraining'), $voucher->training_text ?? '') ?>
                </div>
            </div>
        </section>
    </div>

    <!-- ================================================================
         PINNED FOOTER — the amount you are signing off on + the decision.
         #approval-alerts stays the HTMX target for the server's answer.
         ================================================================ -->
    <div class="erp-modal__foot ap-foot">
        <div id="approval-alerts" class="ap-foot__alerts" role="status" aria-live="polite"></div>

        <div class="ap-foot__total">
            <span class="ap-foot__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></span>
            <span class="ap-foot__value"><?= formatDecimal($voucher->grand_total_amount) ?></span>
            <span class="ap-foot__note">
                <?= $isDraft ? 'Sent to the supervisor for review.' : 'Approving locks this proforma against further edits.' ?>
            </span>
        </div>

        <div class="ap-foot__actions">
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