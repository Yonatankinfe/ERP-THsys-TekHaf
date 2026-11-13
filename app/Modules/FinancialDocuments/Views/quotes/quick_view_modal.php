<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;


$financialDocumentModel = new FinancialDocumentModel();

$userModel = new UserModel();
$userId = auth()->id();
$user = $userModel->find($userId);


$offerLabel = $financialDocumentModel->getOfferValidityLabel($financialDocument->offer_validity);
$deliveryTimeLabel = $financialDocumentModel->getDeliveryTimeLabel($financialDocument->delivery_time);
$paymentMethodLabel = $financialDocumentModel->getPaymentMethodLabel($financialDocument->payment_method);
$warrantyLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

/* ---- Presentation state (server contract unchanged) ---- */
$status = strtolower(trim((string) ($financialDocument->approval_status ?? '')));
$statusBadgeMap = ['draft' => 'draft', 'pending' => 'pending', 'approved' => 'approved', 'completed' => 'completed', 'rejected' => 'rejected', 'declined' => 'rejected', 'cancelled' => 'cancelled'];
$statusBadgeClass = $statusBadgeMap[$status] ?? 'draft';
$statusLabel = $status !== '' ? ucfirst($status) : 'Draft';

$itemCount = isset($items) && is_countable($items) ? count($items) : 0;
$subTotal = (float) ($financialDocument->sub_total_amount ?? 0);
$taxAmount = (float) ($financialDocument->tax_amount ?? 0);
$grandTotal = (float) ($financialDocument->grand_total_amount ?? ($subTotal + $taxAmount));
$currency = trim((string) ($financialDocument->currency ?? ''));

$issuerName = isset($agent) ? trim(($agent->first_name ?? '') . ' ' . ($agent->last_name ?? '')) : '';
$clientName = trim((string) ($financialDocument->client_with_bank ?? ''));
$clientPhone = trim((string) ($client->phone ?? ''));
$clientEmail = trim((string) ($client->primary_email ?? ''));
$clientTin = trim((string) ($client->tin ?? ''));

$issueTs = !empty($financialDocument->issue_date) ? strtotime($financialDocument->issue_date) : false;
$validUntilTs = !empty($financialDocument->valid_until) ? strtotime($financialDocument->valid_until) : false;

$canEdit = auth()->user()->can('quotes.edit');
$canPrint = auth()->user()->can('quotes.print');
$isDraft = $status === 'draft';
$isPending = $status === 'pending';
$isApproved = $status === 'approved';
$isApprover = $user ? $user->inGroup('superadmin', 'general_manager', 'deputy_general_manager', 'marketing_manager') : false;
$isSupervisor = (bool) ($supervisor ?? false);

$referenceNumber = trim((string) ($financialDocument->reference_number ?? ''));
$todayTs = strtotime('today');
$daysLeft = $validUntilTs !== false ? (int) floor(($validUntilTs - $todayTs) / 86400) : null;

/* Validity chip */
$validityChipClass = '';
$validityChipText = '';
if ($daysLeft !== null) {
    if ($daysLeft < 0) {
        [$validityChipClass, $validityChipText] = ['danger', 'Expired'];
    } elseif ($daysLeft === 0) {
        [$validityChipClass, $validityChipText] = ['warning', 'Expires today'];
    } elseif ($daysLeft <= 7) {
        [$validityChipClass, $validityChipText] = ['warning', 'Expires in ' . $daysLeft . ' ' . ($daysLeft === 1 ? 'day' : 'days')];
    } else {
        [$validityChipClass, $validityChipText] = ['muted', $daysLeft . ' days left'];
    }
}

$hasTerms = !empty($financialDocument->country_of_origin)
    || !empty($financialDocument->manufacturer)
    || !empty($financialDocument->price_condition)
    || !empty($financialDocument->offer_validity)
    || !empty($financialDocument->delivery_time)
    || !empty($financialDocument->payment_method)
    || !empty($financialDocument->warranty_period)
    || !empty($financialDocument->payment_terms)
    || !empty($financialDocument->after_sales_service_text)
    || !empty($financialDocument->training_text);
?>

<div id="quickview-backdrop" class="modal-backdrop fade"></div>
<div id="quickview-modal" class="modal fade d-block erp-modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="quickviewModalLabel">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">

            <!-- ================= MODAL HEAD ================= -->
            <div class="erp-modal__head border-bottom-0">
                <span class="erp-modal__icon erp-modal__icon--primary" aria-hidden="true">
                    <i class="fas fa-credit-card" aria-hidden="true"></i>
                </span>
                <div class="erp-modal__head-text">
                    <h5 class="erp-modal__title" id="quickviewModalLabel"><?= esc($referenceNumber) ?></h5>
                    <p class="erp-modal__subtitle">
                        <span class="status-badge <?= $statusBadgeClass ?>"><?= esc($statusLabel) ?></span>
                        <?php if ($issueTs !== false): ?>
                            <span class="separator" aria-hidden="true"></span>
                            <?= lang('FinancialDocuments.labelQuoteDate') ?> <?= date('M d, Y', $issueTs) ?>
                        <?php endif ?>
                        <?php if ($validityChipText !== ''): ?>
                            <span class="erp-chip erp-chip--<?= $validityChipClass ?>"><?= esc($validityChipText) ?></span>
                        <?php endif ?>
                    </p>
                </div>
                <button type="button" class="btn-close erp-modal__close" aria-label="<?= lang('FinancialDocuments.labelClose') ?>" onclick="closeQuickView()"></button>
            </div>

            <div class="erp-modal__body">

                <!-- ================= ROUTE STRIP ================= -->
                <div class="erp-route mb-3">
                    <span class="erp-route__node">
                        <i class="fas fa-user" aria-hidden="true"></i>
                        <?= esc($issuerName ?: '—') ?>
                    </span>
                    <i class="fas fa-arrow-right erp-route__arrow" aria-hidden="true"></i>
                    <span class="erp-route__node erp-route__node--to">
                        <i class="fas fa-building" aria-hidden="true"></i>
                        <?= esc($clientName ?: '—') ?>
                    </span>
                </div>

                <!-- ================= CONTEXT CARD ================= -->
                <div class="erp-context mb-3">
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>:</span>
                        <span class="erp-context__value"><?= esc($referenceNumber) ?></span>
                    </div>
                    <?php if ($issueTs !== false): ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelQuoteDate') ?>:</span>
                        <span class="erp-context__value"><?= date('d-M-Y', $issueTs) ?></span>
                    </div>
                    <?php endif ?>
                    <?php if ($validUntilTs !== false): ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelValidUntil') ?>:</span>
                        <span class="erp-context__value"><?= date('d-M-Y', $validUntilTs) ?>
                            <?php if ($validityChipText !== ''): ?>
                                <span class="erp-chip erp-chip--<?= $validityChipClass ?> qt-meta-chip"><?= esc($validityChipText) ?></span>
                            <?php endif ?>
                        </span>
                    </div>
                    <?php endif ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelStatus') ?>:</span>
                        <span class="erp-context__value"><span class="status-badge <?= $statusBadgeClass ?>"><?= esc($statusLabel) ?></span></span>
                    </div>
                    <?php if ($issueTs !== false): ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelIssuedBy') ?>:</span>
                        <span class="erp-context__value"><?= esc($issuerName) ?></span>
                    </div>
                    <?php endif ?>
                    <?php if ($isApproved && isset($approver)): ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelApprovedBy') ?>:</span>
                        <span class="erp-context__value"><?= esc(trim(($approver->first_name ?? '') . ' ' . ($approver->last_name ?? ''))) ?></span>
                    </div>
                    <?php if (!empty($financialDocument->approved_at)): ?>
                    <div class="erp-context__row">
                        <span class="erp-context__label"><?= lang('FinancialDocuments.labelApprovedAt') ?>:</span>
                        <span class="erp-context__value"><?= esc(date('M d, Y, H:i', strtotime($financialDocument->approved_at))) ?></span>
                    </div>
                    <?php endif ?>
                    <?php endif ?>
                </div>

                <!-- ================= ITEMS ================= -->
                <div class="erp-lines">
                    <div class="erp-lines__head">
                        <div class="erp-lines__head-text">
                            <h6 class="erp-lines__title"><?= lang('FinancialDocuments.quoteItems') ?></h6>
                            <p class="erp-lines__sub"><?= $itemCount ?> line<?= $itemCount === 1 ? '' : 's' ?></p>
                        </div>
                    </div>
                    <div class="erp-table-wrap">
                        <table class="erp-table">
                            <?= view('App\Modules\FinancialDocuments\Views\quotes\_quick_items_list', ['items' => $items ?? [], 'financialDocument' => $financialDocument]) ?>
                        </table>
                    </div>
                </div>

                    <div class="erp-tally is-ok py-2">
                        <i class="fas fa-hashtag" aria-hidden="true"></i>
                        <span>
                            <strong><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?>:</strong> <?= formatDecimal($subTotal) ?> ·
                            <strong><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?>:</strong> <?= formatDecimal($taxAmount) ?> ·
                            <strong><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?>:</strong> <?= formatDecimal($grandTotal) ?>
                            <?php if ($currency !== ''): ?> <span class="erp-context__value"><?= esc($currency) ?></span><?php endif ?>
                        </span>
                    </div>

                <!-- ================= TERMS & CONDITIONS ================= -->
                <?php if ($hasTerms): ?>
                <div class="erp-card qt-terms mt-3">
                    <div class="card-body-custom">
                        <div class="erp-divider erp-divider--gap">Product</div>
                        <div class="erp-defgrid">
                            <?php if (!empty($financialDocument->country_of_origin)): ?>
                                <span class="erp-defgrid__item"><span class="erp-defgrid__label"><?= esc($financialDocument->country_of_origin) ?></span></span>
                            <?php endif ?>
                        </div>
                        <div class="erp-divider erp-divider--gap">Commercial</div>
                        <div class="erp-defgrid">
                            <?php if (!empty($financialDocument->offer_validity)): ?>
                                <span class="erp-defgrid__item"><span class="erp-defgrid__label"><?= lang('FinancialDocuments.labelOfferValidity') ?>:</span> <span class="erp-defgrid__value"><?= esc($offerLabel) ?></span></span>
                            <?php endif ?>
                            <?php if (!empty($financialDocument->delivery_time)): ?>
                                <span class="erp-defgrid__item"><span class="erp-defgrid__label"><?= lang('FinancialDocuments.labelDeliveryTime') ?>:</span> <span class="erp-defgrid__value"><?= esc($deliveryTimeLabel) ?></span></span>
                            <?php endif ?>
                            <?php if (!empty($financialDocument->payment_method)): ?>
                                <span class="erp-defgrid__item"><span class="erp-defgrid__label"><?= lang('FinancialDocuments.labelPaymentMethod') ?>:</span> <span class="erp-defgrid__value"><?= esc($paymentMethodLabel) ?></span></span>
                            <?php endif ?>
                            <?php if (!empty($financialDocument->warranty_period)): ?>
                                <span class="erp-defgrid__item"><span class="erp-defgrid__label"><?= lang('FinancialDocuments.labelWarrantyPeriod') ?>:</span> <span class="erp-defgrid__value"><?= esc($warrantyLabel) ?></span></span>
                            <?php endif ?>
                        </div>
                        <?php if (!empty($financialDocument->payment_terms) || !empty($financialDocument->after_sales_service_text) || !empty($financialDocument->training_text)): ?>
                        <div class="erp-divider erp-divider--gap erp-divider--gap">Additional terms</div>
                        <dl class="erp-deflist">
                            <?php if (!empty($financialDocument->payment_terms)): ?>
                            <div class="erp-deflist__row erp-deflist__row--notes">
                                <dt><?= lang('FinancialDocuments.labelPaymentTerms') ?></dt>
                                <dd><?= esc($financialDocument->payment_terms) ?></dd>
                            </div>
                            <?php endif ?>
                            <?php if (!empty($financialDocument->after_sales_service_text)): ?>
                            <div class="erp-deflist__row erp-deflist__row--notes">
                                <dt><?= lang('FinancialDocuments.labelAfterSalesService') ?></dt>
                                <dd><?= esc($financialDocument->after_sales_service_text) ?></dd>
                            </div>
                            <?php endif ?>
                            <?php if (!empty($financialDocument->training_text)): ?>
                            <div class="erp-deflist__row erp-deflist__row--notes">
                                <dt><?= lang('FinancialDocuments.labelTraining') ?></dt>
                                <dd><?= esc($financialDocument->training_text) ?></dd>
                            </div>
                            <?php endif ?>
                        </dl>
                        <?php endif ?>
                    </div>
                </div>
                <?php endif ?>

            </div>

            <!-- ================= MODAL FOOT ================= -->
            <div class="erp-modal__foot">
                <!-- Primary CTA (pushed to the left) -->
                
                    <?php if ($isDraft && $canEdit): ?>
                    <button type="button" 
                            class="erp-modal__btn erp-modal__btn--primary"
                            hx-get="<?= esc($adminLink . 'approval-modal/' . $financialDocument->id) ?>"
                            hx-target="#modals-container"
                            hx-swap="innerHTML"
                            data-qv-action>
                        <i class="fas fa-paper-plane me-1" aria-hidden="true"></i>
                        Submit
                    </button>
                    <?php elseif ($isPending && ($isApprover || $isSupervisor)): ?>
                    <button type="button" 
                            class="erp-modal__btn erp-modal__btn--success"
                            hx-get="<?= esc($adminLink . 'approval-modal/' . $financialDocument->id) ?>"
                            hx-target="#modals-container"
                            hx-swap="innerHTML"
                            data-qv-action>
                        <i class="fas fa-check-double me-1" aria-hidden="true"></i>
                        <?= lang('FinancialDocuments.labelApprove') ?>
                    </button>
                    <?php endif ?>
                

                <!-- Secondary actions combined into one dropdown (Show + Edit + Print) -->
                <div class="btn-group d-flex align-items-center">
                    <button type="button" class="erp-modal__btn erp-modal__btn--ghost dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false" title="<?= lang('FinancialDocuments.labelActions') ?? 'Actions' ?>" aria-label="<?= lang('FinancialDocuments.labelActions') ?? 'Actions' ?>">
                        <i class="fas fa-ellipsis-h me-1" aria-hidden="true"></i><?= lang('FinancialDocuments.labelAction') ?? 'Actions' ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if ($isDraft && $canEdit): ?>
                        <li><a class="dropdown-item" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>">
                            <i class="fas fa-pencil-alt me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.edit') ?>
                        </a></li>
                        <?php endif ?>
                        <li><a class="dropdown-item" href="<?= url_to('quote-show', $financialDocument->hash_id) ?>">
                            <i class="fas fa-external-link-alt me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.labelShow') ?>
                        </a></li>
                        <?php if ($canPrint && $isApproved): ?>
                        <li><a class="dropdown-item" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>" target="_blank" rel="noopener">
                            <i class="fas fa-print me-2" aria-hidden="true"></i><?= lang('FinancialDocuments.print') ?>
                        </a></li>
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

        closeQuickView();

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