<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;

$financialDocumentModel = new FinancialDocumentModel();
$user                   = (new UserModel())->find(auth()->id());

$offerLabel         = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel  = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$warrantyLabel      = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

/* ---- Presentation-only state (server contract unchanged) ---- */
$status           = strtolower(trim((string) ($financialDocument->approval_status ?? '')));
$statusBadgeMap   = ['draft' => 'draft', 'pending' => 'pending', 'approved' => 'approved', 'completed' => 'completed', 'rejected' => 'rejected', 'declined' => 'rejected', 'cancelled' => 'cancelled'];
$statusBadgeClass = $statusBadgeMap[$status] ?? 'draft';
$statusLabel      = $status !== '' ? ucfirst($status) : 'Draft';
$isDraft          = $status === 'draft';
$isPending        = $status === 'pending';
$isApproved       = $status === 'approved';

$canEdit      = auth()->user()->can('quotes.edit');
$canPrint     = auth()->user()->can('quotes.print');
$isApprover   = $user ? $user->inGroup('superadmin', 'general_manager', 'deputy_general_manager', 'marketing_manager') : false;
$isSupervisor = (bool) ($supervisor ?? false);

$referenceNumber = trim((string) ($financialDocument->reference_number ?? ''));
$clientName      = trim((string) ($financialDocument->client_with_bank ?? ''));
$currency        = trim((string) ($financialDocument->currency ?? ''));
$itemCount       = isset($items) && is_countable($items) ? count($items) : 0;
$grandTotal      = (float) ($financialDocument->grand_total_amount ?? 0);

/* The primary action (opens the approval modal) — same URL and HTMX contract as before. */
$approvalUrl = esc($adminLink . 'approval-modal/' . $financialDocument->id, 'attr');
$showCta     = ($isDraft && $canEdit) || ($isPending && ($isApprover || $isSupervisor));
?>

<div id="quickview-backdrop" class="modal-backdrop fade"></div>
<div id="quickview-modal" class="modal fade d-block erp-modal_999" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="quickviewModalLabel">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- ================= HEAD: identity + status ================= -->
            <div class="erp-modal__head border-bottom-0">
                <span class="erp-modal__icon erp-modal__icon--primary" aria-hidden="true">
                    <i class="fas fa-file-invoice"></i>
                </span>
                <div class="erp-modal__head-text">
                    <h5 class="erp-modal__title" id="quickviewModalLabel"><?= esc($referenceNumber) ?></h5>
                    <p class="erp-modal__subtitle">
                        <span class="status-badge <?= $statusBadgeClass ?>"><?= esc($statusLabel) ?></span>
                        <?php if ($clientName !== ''): ?>
                            <span class="separator" aria-hidden="true"></span>
                            <?= esc($clientName) ?>
                        <?php endif ?>
                    </p>
                </div>
                <button type="button" class="btn-close erp-modal__close" aria-label="<?= esc(lang('FinancialDocuments.labelClose'), 'attr') ?>" onclick="closeQuickView()"></button>
            </div>

            <!-- ================= BODY: the same review sections as the approval modals ================= -->
            <div class="erp-modal__body">
                <?= view('App\Modules\FinancialDocuments\Views\quotes\_proforma_review', [
                    'voucher'             => $financialDocument,
                    'client'              => $client ?? null,
                    'agent'               => $agent ?? null,
                    'approver'            => $approver ?? null,
                    'items'               => $items ?? [],
                    'offerLabel'          => $offerLabel,
                    'deliveryTimeLabel'   => $deliveryTimeLabel,
                    'paymentMethodLabel'  => $paymentMethodLabel,
                    'warrantyPeriodLabel' => $warrantyLabel,
                    'showExpiryWarning'   => true,
                ]) ?>
            </div>

            <!-- ================= FOOT: total · Close · Actions · primary ================= -->
            <div class="erp-modal__foot wf-foot">
                <div class="wf-foot__total">
                    <span class="wf-foot__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?><?= $currency !== '' ? ' (' . esc($currency) . ')' : '' ?></span>
                    <span class="wf-foot__value"><?= formatDecimal($grandTotal) ?></span>
                    <span class="wf-foot__note"><?= $itemCount ?> <?= $itemCount === 1 ? 'line' : 'lines' ?></span>
                </div>

                <div class="wf-foot__actions">

                    <?php if ($showCta): ?>
                        <button type="button"
                                class="erp-modal__btn erp-modal__btn--<?= $isDraft ? 'primary' : 'success' ?>"
                                hx-get="<?= $approvalUrl ?>"
                                hx-target="#modals-container"
                                hx-swap="innerHTML"
                                data-qv-action>
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            <i class="fas <?= $isDraft ? 'fa-paper-plane' : 'fa-check-double' ?> me-1" aria-hidden="true"></i>
                            <?= $isDraft ? lang('FinancialDocuments.labelSubmit') : lang('FinancialDocuments.labelApprove') ?>
                        </button>
                    <?php endif ?>

                    <!-- dropup: the footer sits at the bottom edge of the dialog, so the menu opens upwards -->
                    <div class="btn-group dropup d-none d-md-block">
                        <button type="button" class="erp-modal__btn erp-modal__btn--ghost dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                title="<?= esc(lang('FinancialDocuments.labelAction'), 'attr') ?>">
                            <i class="fas fa-ellipsis-h me-1" aria-hidden="true"></i><?= lang('FinancialDocuments.labelAction') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                
                                <a class="dropdown-item" href="<?= url_to('quote-show', $financialDocument->hash_id) ?>">
                                    <i class="fas fa-external-link-alt me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.labelShow') ?>
                                </a>
                            </li>
                            <?php if ($isDraft && $canEdit): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>">
                                        <i class="fas fa-pencil-alt me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.edit') ?>
                                    </a>
                                </li>
                            <?php endif ?>
                            <?php if ($canPrint && $isApproved): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>" target="_blank" rel="noopener">
                                        <i class="fas fa-print me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.print') ?>
                                    </a>
                                </li>
                            <?php endif ?>
                        </ul>
                    </div>

                    <button type="button" class="erp-modal__btn erp-modal__btn--ghost" onclick="closeQuickView()">
                        <?= lang('FinancialDocuments.labelClose') ?>
                    </button>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
#quickview-modal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>


<script>

(function () {
    'use strict';

    function closeQuickView() {
        const modal = document.getElementById('quickview-modal');
        const backdrop = document.getElementById('quickview-backdrop');
        if (modal) modal.remove();
        if (backdrop) backdrop.remove();

        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }

    // When an HTMX request from a quick-view action button completes
    // (approval modal loaded into #modals-container), close the quick view
    // and reveal the newly inserted modal so the Bootstrap fade runs.
    document.addEventListener('htmx:afterRequest', function (e) {
        var elt = e.detail && e.detail.elt;
        if (! elt || ! elt.matches('[data-qv-action]')) { return; }

        closeQuickView(true);

        setTimeout(function () {
            var modal = document.getElementById('modal');
            var backdrop = document.getElementById('modal-backdrop');
            if (modal) { modal.classList.add('show'); }
            if (backdrop) { backdrop.classList.add('show'); }
            var af = modal ? modal.querySelector('[autofocus]') : null;
            if (af) { af.focus(); }
        }, 50);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeQuickView();
        }
    });

    document.body.classList.add('modal-open');
    document.body.style.overflow = 'hidden';
    document.body.style.paddingRight = '15px';

    // Reveal the modal after HTMX inserts it so the Bootstrap fade runs smoothly
    (function reveal() {
        var modal = document.getElementById('quickview-modal');
        var backdrop = document.getElementById('quickview-backdrop');
        if (modal && backdrop) {
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    modal.classList.add('show');
                    backdrop.classList.add('show');
                });
            });
        }
    })();
})();
</script>