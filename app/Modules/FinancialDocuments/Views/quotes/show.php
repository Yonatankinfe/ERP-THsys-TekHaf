<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Users\Models\UserModel;

$financialDocumentModel = new FinancialDocumentModel();
$userModel              = new UserModel();
$user                   = $userModel->find(auth()->id());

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
$canEdit          = auth()->user()->can('quotes.edit');
$canView          = auth()->user()->can('quotes.view');
$isApprover       = $user ? $user->inGroup('superadmin', 'general_manager', 'marketing_manager') : false;
$isSupervisor     = (bool) ($supervisor ?? false);
$referenceNumber  = trim((string) ($financialDocument->reference_number ?? ''));
$issueTs          = ! empty($financialDocument->issue_date) ? strtotime($financialDocument->issue_date) : false;
$validUntilTs     = ! empty($financialDocument->valid_until) ? strtotime($financialDocument->valid_until) : false;
$todayTs          = strtotime('today');
$daysLeft         = $validUntilTs !== false ? (int) floor(($validUntilTs - $todayTs) / 86400) : null;
$itemCount        = isset($items) && is_countable($items) ? count($items) : 0;
$attachments      = $proformaAttachments ?? [];
$attachmentCount  = is_countable($attachments) ? count($attachments) : 0;
$hasExtraTerms    = ! empty($financialDocument->payment_terms) || ! empty($financialDocument->after_sales_service_text) || ! empty($financialDocument->training_text);
$pageTitle        = $referenceNumber !== '' ? $referenceNumber : lang('FinancialDocuments.quoteName');
$currency         = trim((string) ($financialDocument->currency ?? ''));
$grandTotal       = $financialDocument->grand_total_amount ?? null;

/* Validity chip: only worth shouting about when the quote is close to / past expiry. */
$validityChipClass = '';
$validityChipText  = '';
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

/* Validity KPI: how much of the issue → valid-until window has elapsed. */
$validityPct = 0;
if ($issueTs !== false && $validUntilTs !== false && $validUntilTs > $issueTs) {
    $validityPct = (int) max(0, min(100, round((($todayTs - $issueTs) / ($validUntilTs - $issueTs)) * 100)));
}
if ($daysLeft !== null && $daysLeft < 0) {
    $validityPct = 100;
}
$validityFillClass = $validityChipClass === 'danger' ? ' qt-fill--danger' : ($validityChipClass === 'warning' ? ' qt-fill--warning' : '');

/* Issuer + bill-to identity */
$issuerName = isset($agent) ? trim(($agent->first_name ?? '') . ' ' . ($agent->last_name ?? '')) : '';
$clientName = trim((string) ($financialDocument->client_with_bank ?? ''));
$clientPhone = trim((string) ($client->phone ?? ''));
$clientEmail = trim((string) ($client->primary_email ?? ''));
$clientTin   = trim((string) ($client->tin ?? ''));

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    if ($parts === []) { return '?'; }
    $first = mb_substr($parts[0], 0, 1);
    $last  = count($parts) > 1 ? mb_substr($parts[count($parts) - 1], 0, 1) : '';

    return mb_strtoupper($first . $last);
};

/* One HTMX modal trigger, used by every workflow button (same manual .show pattern as before). */
$modalButton = static function (string $url, string $class, string $icon, string $label): string {
    return '<button type="button" class="erp-btn ' . $class . '"'
        . ' hx-get="' . esc($url, 'attr') . '" hx-target="#modals-container" hx-swap="innerHTML"'
        . ' _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">'
        . '<i class="fas ' . $icon . '" aria-hidden="true"></i> ' . $label . '</button>';
};

/* Definition-grid cell. $html must already be escaped / trusted markup. */
$metaItem = static function (string $label, string $html): string {
    return '<div class="erp-defgrid__item"><span class="erp-defgrid__label">' . esc($label) . '</span>' . $html . '</div>';
};

/* Terms grid cell with a muted N/A fallback. */
$termItem = static function (string $label, $value) use ($metaItem): string {
    $value = trim((string) ($value ?? ''));
    $cell  = $value === ''
        ? '<p class="erp-defgrid__value erp-defgrid__value--muted">N/A</p>'
        : '<p class="erp-defgrid__value">' . esc($value) . '</p>';

    return $metaItem($label, $cell);
};

/* Attachment file kind — colour encodes the file type, not the order it appears in. */
$fileKind = static function (string $ext): string {
    $ext = strtolower($ext);
    if ($ext === 'pdf') { return 'pdf'; }
    if (in_array($ext, ['doc', 'docx', 'odt', 'rtf', 'txt'], true)) { return 'doc'; }
    if (in_array($ext, ['xls', 'xlsx', 'csv', 'ods'], true)) { return 'sheet'; }
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) { return 'image'; }

    return 'other';
};
?>

<?php $this->section('styles') ?>
<?= load_module_css('FinancialDocuments', 'financialdocuments') ?>
<?php $this->endSection() ?>

<div class="qt-show mt-3">

    <!-- ================================================================
         PAGE HEADER — identity, status, workflow actions
         ================================================================ -->
    <div class="erp-page-head">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= esc($backLink) ?>"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i><?= lang('FinancialDocuments.quoteName') ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc($pageTitle) ?></li>
                </ol>
            </nav>

            <div class="qt-head__title">
                <h1 class="erp-page-head__title"><?= esc($pageTitle) ?></h1>
                <?php if ($referenceNumber !== ''): ?>
                    <button type="button" class="qt-icon-btn" data-qt-copy="<?= esc($referenceNumber) ?>" title="Copy reference" aria-label="Copy reference number">
                        <i class="far fa-copy" aria-hidden="true"></i>
                    </button>
                <?php endif ?>
            </div>

            <div class="erp-page-head__sub">
                <span class="status-badge <?= $statusBadgeClass ?>"><?= esc($statusLabel) ?></span>
                <?php if ($issueTs !== false): ?>
                    <span class="separator" aria-hidden="true"></span>
                    <span><?= lang('FinancialDocuments.labelQuoteDate') ?> <?= date('M d, Y', $issueTs) ?></span>
                <?php endif ?>
                <?php if ($validityChipText !== ''): ?>
                    <span class="erp-chip erp-chip--<?= $validityChipClass ?>"><?= esc($validityChipText) ?></span>
                <?php endif ?>
            </div>
        </div>

        <div class="erp-page-head__actions">
            <?php if ($canEdit && $isDraft): ?>
                <a class="erp-btn erp-btn--ghost" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>">
                    <i class="fas fa-pencil-alt" aria-hidden="true"></i> <?= lang('FinancialDocuments.edit') ?>
                </a>
            <?php endif ?>

            <?php if ($isDraft): ?>
                <?= $modalButton(url_to('quote-approval-modal', $financialDocument->id), 'erp-btn--primary', 'fa-paper-plane', lang('FinancialDocuments.labelSubmitForApproval')) ?>
            <?php elseif ($isPending && ($isApprover || $isSupervisor)): ?>
                <?= $modalButton(url_to('quote-return-to-draft-modal', $financialDocument->id), 'erp-btn--warning-quiet', 'fa-rotate-left', lang('FinancialDocuments.labelReturnToDraft')) ?>
                <?= $modalButton(
                    $isApprover ? url_to('quote-approval-modal', $financialDocument->id) : url_to('quote-show-modal', $financialDocument->hash_id),
                    'erp-btn--success',
                    'fa-check-double',
                    lang('FinancialDocuments.labelApprove')
                ) ?>
            <?php endif ?>

            <?php if ($canView && $isApproved): ?>
                <a class="erp-btn erp-btn--ghost" target="_blank" rel="noopener" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>">
                    <i class="fas fa-print" aria-hidden="true"></i> <?= lang('FinancialDocuments.print') ?>
                </a>
            <?php endif ?>

            <div class="btn-group">
                <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions" aria-label="More actions"></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('quote-duplicate', $financialDocument->id) ?>')">
                            <i class="fas fa-copy me-2" aria-hidden="true"></i> <?= lang('FinancialDocuments.copy') ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <?php if (isset($financialDocument->id)): ?>
        <div class="qt-show__stepper">
            <?= renderStepper($financialDocument->approval_status, 'proformas') ?>
        </div>
    <?php endif ?>
    <!-- ================================================================
         KPI STRIP — the numbers that matter before you read anything
         ================================================================ -->
    <div class="erp-kpis">
        <div class="erp-kpi">
            <span class="erp-kpi__label">Line items</span>
            <span class="erp-kpi__value"><?= $itemCount ?></span>
            <span class="erp-kpi__meta">on this proforma</span>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label">Grand total</span>
            <span class="erp-kpi__value">
                <?= ($grandTotal === null || $grandTotal === '') ? '—' : esc(formatDecimal($grandTotal)) ?>
                <?php if ($currency !== '' && $grandTotal !== null && $grandTotal !== ''): ?><span class="erp-kpi__unit"><?= esc($currency) ?></span><?php endif ?>
            </span>
            <span class="erp-kpi__meta">incl. all taxes &amp; discounts</span>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label">Validity</span>
            <?php if ($daysLeft === null): ?>
                <span class="erp-kpi__value">—</span>
                <span class="erp-kpi__meta">No expiry date</span>
            <?php else: ?>
                <span class="erp-kpi__value">
                    <?php if ($daysLeft < 0): ?>
                        Expired
                    <?php else: ?>
                        <?= $daysLeft ?><span class="erp-kpi__unit"><?= $daysLeft === 1 ? 'day left' : 'days left' ?></span>
                    <?php endif ?>
                </span>
                <span class="erp-kpi__meta<?= in_array($validityChipClass, ['warning', 'danger'], true) ? ' erp-kpi__meta--warn' : '' ?>">
                    <?= $issueTs !== false ? date('M d', $issueTs) . ' → ' : 'Until ' ?><?= date('M d, Y', $validUntilTs) ?>
                </span>
                <div class="erp-kpi__bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $validityPct ?>" aria-label="Validity window elapsed">
                    <span class="erp-kpi__fill<?= $validityFillClass ?>" style="width: <?= $validityPct ?>%"></span>
                </div>
            <?php endif ?>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label">Attachments</span>
            <span class="erp-kpi__value"><?= $attachmentCount ?></span>
            <span class="erp-kpi__meta"><?= $attachmentCount === 1 ? 'supporting file' : 'supporting files' ?></span>
        </div>
    </div>

    <!-- ================================================================
         OVERVIEW — who issued it, who it is for, the key facts
         ================================================================ -->
    <div class="erp-card erp-overview qt-overview">
        <div class="erp-overview__route">
            <div class="erp-node erp-node--from">
                <span class="erp-node__icon qt-initials" aria-hidden="true"><?= esc($initials($issuerName)) ?></span>
                <div class="erp-node__text">
                    <span class="erp-node__role"><?= lang('FinancialDocuments.labelIssuedBy') ?></span>
                    <span class="erp-node__name"><?= $issuerName !== '' ? esc($issuerName) : '—' ?></span>
                    <?php if ($issueTs !== false): ?>
                        <span class="erp-node__code"><?= date('M d, Y', $issueTs) ?></span>
                    <?php endif ?>
                </div>
            </div>

            <span class="erp-overview__flow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>

            <div class="erp-node erp-node--to">
                <span class="erp-node__icon qt-initials" aria-hidden="true"><?= esc($initials($clientName)) ?></span>
                <div class="erp-node__text">
                    <span class="erp-node__role"><?= lang('FinancialDocuments.billTo') ?></span>
                    <span class="erp-node__name"><?= $clientName !== '' ? esc($clientName) : '—' ?></span>

                    <?php if ($clientPhone !== '' || $clientEmail !== '' || $clientTin !== ''): ?>
                        <div class="qt-contacts">
                            <?php if ($clientPhone !== ''): ?>
                                <a class="qt-contact" href="tel:<?= esc(preg_replace('/[^\d+]/', '', $clientPhone), 'attr') ?>" title="Call <?= esc($clientPhone, 'attr') ?>">
                                    <i class="fas fa-phone" aria-hidden="true"></i><span><?= esc($clientPhone) ?></span>
                                </a>
                            <?php endif ?>
                            <?php if ($clientEmail !== ''): ?>
                                <a class="qt-contact" href="mailto:<?= esc($clientEmail, 'attr') ?>" title="Email <?= esc($clientEmail, 'attr') ?>">
                                    <i class="far fa-envelope" aria-hidden="true"></i><span><?= esc($clientEmail) ?></span>
                                </a>
                            <?php endif ?>
                            <?php if ($clientTin !== ''): ?>
                                <button type="button" class="qt-contact qt-contact--code" data-qt-copy="<?= esc($clientTin, 'attr') ?>" data-qt-copy-msg="TIN copied" title="Copy TIN">
                                    <i class="fas fa-id-card" aria-hidden="true"></i><span><?= lang('FinancialDocuments.tin') ?> <?= esc($clientTin) ?></span>
                                </button>
                            <?php endif ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <div class="erp-defgrid">
            <?php if ($referenceNumber !== ''): ?>
                <?= $metaItem(lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder'), '<p class="erp-defgrid__value qt-meta-ref">' . esc($referenceNumber) . '</p>') ?>
            <?php endif ?>
            <?php if ($issueTs !== false): ?>
                <?= $metaItem(lang('FinancialDocuments.labelQuoteDate'), '<p class="erp-defgrid__value">' . date('d-F-Y', $issueTs) . '</p>') ?>
            <?php endif ?>
            <?php if ($validUntilTs !== false): ?>
                <?= $metaItem(
                    lang('FinancialDocuments.labelValidUntil'),
                    '<p class="erp-defgrid__value">' . date('d-F-Y', $validUntilTs)
                    . ($validityChipText !== '' ? '<span class="erp-chip erp-chip--' . $validityChipClass . ' qt-meta-chip">' . esc($validityChipText) . '</span>' : '')
                    . '</p>'
                ) ?>
            <?php endif ?>
            <?= $metaItem('Status', '<p class="erp-defgrid__value"><span class="status-badge ' . $statusBadgeClass . '">' . esc($statusLabel) . '</span></p>') ?>
            <?php if ($isApproved && isset($approver)): ?>
                <?= $termItem(lang('FinancialDocuments.labelApprovedBy'), trim(($approver->first_name ?? '') . ' ' . ($approver->last_name ?? ''))) ?>
                <?php if (! empty($financialDocument->approved_at)): ?>
                    <?= $termItem(lang('FinancialDocuments.labelApprovedAt'), date('M d, Y, H:i', strtotime($financialDocument->approved_at))) ?>
                <?php endif ?>
            <?php endif ?>
        </div>
    </div>

    <!-- ================================================================
         TABS — items · terms · attachments
         ================================================================ -->
    <div class="erp-tabs-container">
        <div class="erp-tabs">
            <ul class="nav" id="qt-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link active" id="qt-tab-items" data-qt-tab="items"
                            data-bs-toggle="tab" data-bs-target="#qt-pane-items"
                            role="tab" aria-controls="qt-pane-items" aria-selected="true">
                        <i class="fas fa-list-ul" aria-hidden="true"></i><?= lang('FinancialDocuments.quoteItems') ?>
                        <span class="erp-chip erp-chip--muted"><?= $itemCount ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" id="qt-tab-terms" data-qt-tab="terms"
                            data-bs-toggle="tab" data-bs-target="#qt-pane-terms"
                            role="tab" aria-controls="qt-pane-terms" aria-selected="false" tabindex="-1">
                        <i class="fas fa-file-contract" aria-hidden="true"></i>Terms &amp; conditions
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" id="qt-tab-files" data-qt-tab="files"
                            data-bs-toggle="tab" data-bs-target="#qt-pane-files"
                            role="tab" aria-controls="qt-pane-files" aria-selected="false" tabindex="-1">
                        <i class="fas fa-paperclip" aria-hidden="true"></i>Attachments
                        <span class="erp-chip erp-chip--muted"><?= $attachmentCount ?></span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">

        <!-- Tab 1 — Proforma items -->
        <div class="tab-pane active" id="qt-pane-items" role="tabpanel" aria-labelledby="qt-tab-items" tabindex="0">
            <div class="erp-lines">
                <?= view('App\Modules\FinancialDocuments\Views\quotes\_items_list', ['items' => $items ?? [], 'financialDocument' => $financialDocument]) ?>
            </div>
        </div>

        <!-- Tab 2 — Terms & conditions -->
        <div class="tab-pane" id="qt-pane-terms" role="tabpanel" aria-labelledby="qt-tab-terms" tabindex="0">
            <div class="erp-card qt-terms">
                <div class="card-body-custom">
                    <!-- <div class="erp-divider erp-divider--gap">Product</div> -->
                    <div class="erp-defgrid">
                        <?= $termItem('Country of origin', $financialDocument->country_of_origin ?? '') ?>
                        <?= $termItem('Year of manufacture', $financialDocument->year_of_manufacture ?? '') ?>
                        <?= $termItem('Manufacturer', $financialDocument->manufacturer ?? '') ?>
                        <?= $termItem('Price condition', $financialDocument->price_condition ?? '') ?>
                    </div>

                    <!-- <div class="erp-divider erp-divider--gap">Commercial</div> -->
                    <div class="erp-defgrid">                        
                        <?= $termItem(lang('FinancialDocuments.labelOfferValidity'), $offerLabel) ?>
                        <?= $termItem(lang('FinancialDocuments.labelDeliveryTime'), $deliveryTimeLabel) ?>
                        <?= $termItem(lang('FinancialDocuments.labelPaymentMethod'), $paymentMethodLabel) ?>
                        <?= $termItem(lang('FinancialDocuments.labelWarrantyPeriod'), $warrantyLabel) ?>
                    </div>

                    <?php if ($hasExtraTerms): ?>
                        <!-- <div class="erp-divider erp-divider--gap">Additional terms</div> -->
                        <dl class="erp-deflist">
                            <?php if (! empty($financialDocument->payment_terms)): ?>
                                <div class="erp-deflist__row erp-deflist__row--notes">
                                    <dt><?= lang('FinancialDocuments.labelPaymentTerms') ?></dt>
                                    <dd><?= esc($financialDocument->payment_terms) ?></dd>
                                </div>
                            <?php endif ?>
                            <?php if (! empty($financialDocument->after_sales_service_text)): ?>
                                <div class="erp-deflist__row erp-deflist__row--notes">
                                    <dt><?= lang('FinancialDocuments.labelAfterSalesService') ?></dt>
                                    <dd><?= esc($financialDocument->after_sales_service_text) ?></dd>
                                </div>
                            <?php endif ?>
                            <?php if (! empty($financialDocument->training_text)): ?>
                                <div class="erp-deflist__row erp-deflist__row--notes">
                                    <dt><?= lang('FinancialDocuments.labelTraining') ?></dt>
                                    <dd><?= esc($financialDocument->training_text) ?></dd>
                                </div>
                            <?php endif ?>
                        </dl>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <!-- Tab 3 — Attachments -->
        <div class="tab-pane" id="qt-pane-files" role="tabpanel" aria-labelledby="qt-tab-files" tabindex="0">
            <?php if ($attachmentCount > 0): ?>
                <div class="erp-card">
                    <div class="card-body-custom">
                        <ul class="qt-files">
                            <?php foreach ($attachments as $attachment): ?>
                                <?php
                                if (empty($attachment->path)) { continue; }
                                $fileExt   = pathinfo($attachment->path, PATHINFO_EXTENSION);
                                $fileLabel = strtoupper($fileExt ?: 'FILE');
                                $fileUrl   = base_url($attachment->path);
                                $fileType  = (string) ($attachment->document_type ?? '');
                                $fileTitle = (string) ($attachment->title ?? $attachment->document_number ?? '');
                                $fileTitle = $fileTitle !== '' ? $fileTitle : $fileLabel;
                                ?>
                                <li class="qt-file qt-file--<?= $fileKind($fileExt) ?>">
                                    <a href="<?= esc($fileUrl) ?>" target="_blank" rel="noopener noreferrer" class="qt-file__main">
                                        <span class="qt-file__ext"><?= esc(mb_substr($fileLabel, 0, 4)) ?></span>
                                        <span class="qt-file__meta">
                                            <span class="qt-file__title"><?= esc($fileTitle) ?></span>
                                            <?php if ($fileType !== ''): ?><span class="qt-file__type"><?= esc($fileType) ?></span><?php endif ?>
                                        </span>
                                    </a>
                                    <a href="<?= esc($fileUrl) ?>" download class="qt-icon-btn" title="Download" aria-label="Download <?= esc($fileTitle) ?>">
                                        <i class="fas fa-download" aria-hidden="true"></i>
                                    </a>
                                    <button type="button" class="qt-icon-btn" title="Copy link" aria-label="Copy link to <?= esc($fileTitle) ?>" data-qt-copy-link="<?= esc($fileUrl) ?>">
                                        <i class="fas fa-link" aria-hidden="true"></i>
                                    </button>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <div class="erp-card"><div class="erp-empty">No attachments on this quote.</div></div>
            <?php endif ?>
        </div>
    </div>
</div><!-- /.qt-show -->

<?= view('App\Modules\Items\Views\_item_specs_modal') ?>
<div id="modals-container"></div>

<!-- Duplicate-quote confirmation — design-system dialog, manual .show pattern -->
<div id="qt-modal-host">
    <div class="modal fade erp-modal erp-confirm" id="qt-copy-modal" tabindex="-1" role="dialog" aria-labelledby="qt-copy-modal-title" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="erp-modal__body">
                    <div class="qt-confirm__head">
                        <div class="erp-confirm__icon qt-confirm__icon">
                            <i class="fas fa-copy" aria-hidden="true"></i>
                        </div>
                        <h5 class="erp-modal__title" id="qt-copy-modal-title"><?= lang('FinancialDocuments.copyQuote') ?></h5>
                        <p class="erp-modal__subtitle"><?= lang('FinancialDocuments.wantCopyQuote') ?></p>
                    </div>
                    <?php if ($referenceNumber !== ''): ?>
                        <div class="erp-context">
                            <div class="erp-context__row">
                                <span class="erp-context__label"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?></span>
                                <span class="erp-context__value"><?= esc($referenceNumber) ?></span>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
                <div class="erp-modal__foot">
                    <button type="button" class="erp-modal__btn erp-modal__btn--ghost" data-qt-dismiss><?= lang('FinancialDocuments.cancel') ?></button>
                    <button type="button" class="erp-modal__btn erp-modal__btn--primary" id="qt-copy-confirm">
                        <i class="fas fa-copy" aria-hidden="true"></i> <?= lang('FinancialDocuments.yesCopyQuote') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-backdrop fade" id="qt-copy-backdrop" style="display: none;"></div>
</div>

<div class="qt-toast" id="qt-toast" role="status" aria-live="polite">
    <span class="qt-toast__icon"><i class="fas fa-check" aria-hidden="true"></i></span>
    <span class="qt-toast__text"></span>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(function () {
    'use strict';

    /* Toast — prefers the app-wide showToast(), falls back to the on-page toast. */
    var toastEl    = document.getElementById('qt-toast');
    var toastTimer = null;

    function notify(message, type) {
        if (typeof showToast === 'function') {
            showToast(message, type || 'success');
            return;
        }
        if (! toastEl) { return; }
        toastEl.classList.toggle('qt-toast--danger', type === 'danger');
        var icon = toastEl.querySelector('.qt-toast__icon i');
        if (icon) { icon.className = type === 'danger' ? 'fas fa-exclamation' : 'fas fa-check'; }
        toastEl.querySelector('.qt-toast__text').textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('is-visible'); }, 2400);
    }

    /* Clipboard — async API with execCommand fallback for http:// hosts. */
    function fallbackCopyText(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
    }

    function qtCopyText(text, message) {
        var done = function () { notify(message || 'Copied to clipboard', 'success'); };
        var fail = function () {
            if (fallbackCopyText(text)) { done(); }
            else { notify('Copy failed. Select and copy manually.', 'danger'); }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done, fail);
        } else {
            fail();
        }
    }

    window.qtCopyText = qtCopyText;
    /* Legacy entry points kept for any markup still calling them. */
    window.copyAttachmentLink = function (url) { qtCopyText(url, 'Link copied'); };
    window.showCopyToast = function () { notify('Link copied', 'success'); };

    document.addEventListener('click', function (e) {
        var trigger = e.target && e.target.closest ? e.target.closest('[data-qt-copy], [data-qt-copy-link]') : null;
        if (! trigger) { return; }
        e.preventDefault();
        if (trigger.hasAttribute('data-qt-copy')) {
            qtCopyText(trigger.getAttribute('data-qt-copy'), trigger.getAttribute('data-qt-copy-msg') || 'Reference copied');
        } else {
            qtCopyText(trigger.getAttribute('data-qt-copy-link'), 'Link copied');
        }
    });

    /* Tabs: deep-link via #items / #terms / #files and remember the choice on reload. */
    (function () {
        var buttons = document.querySelectorAll('[data-qt-tab]');
        if (! buttons.length) { return; }

        var wanted = (window.location.hash || '').replace('#', '');
        if (/^[a-z]+$/.test(wanted) && window.bootstrap && window.bootstrap.Tab) {
            var target = document.querySelector('[data-qt-tab="' + wanted + '"]');
            if (target) { window.bootstrap.Tab.getOrCreateInstance(target).show(); }
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function () {
                try { history.replaceState(null, '', '#' + btn.getAttribute('data-qt-tab')); } catch (e) { /* ignore */ }
            });
        });
    })();

    /* Duplicate-quote confirmation: confirmCopy(event, url) → confirm navigates to the duplicate route. */
    var copyModal      = document.getElementById('qt-copy-modal');
    var copyBackdrop   = document.getElementById('qt-copy-backdrop');
    var copyConfirmBtn = document.getElementById('qt-copy-confirm');
    var pendingCopyUrl = null;
    var lastFocused    = null;
    var copyModalOpen  = false;

    function onCopyModalKeydown(e) {
        if (e.key === 'Escape') {
            e.preventDefault();
            closeCopyModal();
            return;
        }
        if (e.key === 'Tab' && copyModal) {
            var focusables = copyModal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (! focusables.length) { return; }
            var first = focusables[0];
            var last  = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (! e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }

    function openCopyModal() {
        if (! copyModal || ! copyBackdrop) {
            if (pendingCopyUrl) { window.location.href = pendingCopyUrl; }
            return;
        }
        lastFocused   = document.activeElement;
        copyModalOpen = true;
        copyBackdrop.style.display = 'block';
        copyModal.style.display = 'block';
        copyModal.removeAttribute('aria-hidden');
        copyModal.setAttribute('aria-modal', 'true');
        document.body.classList.add('modal-open');
        requestAnimationFrame(function () {
            copyBackdrop.classList.add('show');
            copyModal.classList.add('show');
        });
        var cancel = copyModal.querySelector('[data-qt-dismiss]');
        if (cancel) { cancel.focus(); }
        document.addEventListener('keydown', onCopyModalKeydown);
    }

    function closeCopyModal() {
        if (! copyModalOpen) { return; }
        copyModalOpen = false;
        copyModal.classList.remove('show');
        copyBackdrop.classList.remove('show');
        document.body.classList.remove('modal-open');
        document.removeEventListener('keydown', onCopyModalKeydown);
        setTimeout(function () {
            copyModal.style.display = 'none';
            copyBackdrop.style.display = 'none';
            copyModal.setAttribute('aria-hidden', 'true');
            copyModal.removeAttribute('aria-modal');
        }, 160);
        if (lastFocused && typeof lastFocused.focus === 'function') { lastFocused.focus(); }
    }

    window.confirmCopy = function (event, url) {
        if (event) { event.preventDefault(); }
        pendingCopyUrl = url;
        openCopyModal();
    };

    if (copyConfirmBtn) {
        copyConfirmBtn.addEventListener('click', function () {
            if (pendingCopyUrl) { window.location.href = pendingCopyUrl; }
        });
    }
    if (copyModal) {
        copyModal.addEventListener('click', function (e) {
            if (e.target === copyModal) { closeCopyModal(); }
        });
        copyModal.querySelectorAll('[data-qt-dismiss]').forEach(function (btn) {
            btn.addEventListener('click', closeCopyModal);
        });
    }

    /* HTMX form guards: lock the form while a request is in flight, unlock on finish/error. */
    function setFormDisabled(form, disabled) {
        form.querySelectorAll('input, textarea, select, button').forEach(function (el) { el.disabled = disabled; });
    }
    document.addEventListener('htmx:beforeRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, true); }
    });
    document.addEventListener('htmx:afterRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
    });
    document.addEventListener('htmx:responseError', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
        notify('An error occurred: ' + event.detail.xhr.statusText, 'danger');
    });

    /* HTMX JSON responses: same behaviour as before, but server messages are inserted as text, not HTML. */
    function showAlert(box, kind, message) {
        if (! box) { return false; }
        var el = document.createElement('div');
        el.className = 'alert alert-' + kind;
        el.textContent = message;
        box.replaceChildren(el);
        return true;
    }

    document.addEventListener('htmx:afterRequest', function (event) {
        var xhr = event.detail && event.detail.xhr;
        if (! xhr) { return; }
        var response    = xhr.response;
        var contentType = xhr.getResponseHeader('Content-Type');
        var box         = document.querySelector('#response-container');

        if (! response) {
            showAlert(box, 'danger', 'No response received from server.');
            return;
        }
        if (contentType && contentType.indexOf('application/json') !== -1) {
            try {
                var data = JSON.parse(response);
                if (data.status === 'success' && data.redirect) {
                    if (! showAlert(box, 'success', data.message || 'Saved')) { notify(data.message || 'Saved', 'success'); }
                    setTimeout(function () { window.location.href = data.redirect; }, 1000);
                } else if (data.status === 'error') {
                    if (! showAlert(box, 'danger', data.message || 'Something went wrong')) { notify(data.message || 'Something went wrong', 'danger'); }
                }
            } catch (e) {
                showAlert(box, 'danger', 'Invalid JSON response from server.');
            }
        }
    });
})();
</script>
<?php $this->endSection() ?>