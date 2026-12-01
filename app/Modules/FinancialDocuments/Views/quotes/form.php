<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php

/* ---- Presentation-only state (server contract unchanged: same field names, same save endpoint) ---- */
$isNew          = is_null($financialDocument->id);
$isEditable     = ! isset($financialDocument) || $financialDocument->approval_status !== 'approved';
$status         = strtolower(trim((string) ($financialDocument->approval_status ?? '')));
$statusBadgeMap = ['draft' => 'draft', 'pending' => 'pending', 'approved' => 'approved', 'completed' => 'completed', 'rejected' => 'rejected', 'declined' => 'rejected', 'cancelled' => 'cancelled'];
$statusClass    = $statusBadgeMap[$status] ?? 'draft';
$statusLabel    = $status !== '' ? ucfirst($status) : 'Draft';

/* Escaped value: the old() input first, then the stored/default value (escaped exactly once). */
$v = static fn (string $key, $default = ''): string => esc((string) old($key, $default, false));

$referenceNumber = (string) old('reference_number', $financialDocument->reference_number ?? ($reference_number ?? ''), false);

$hasClient   = ! is_null($financialDocument->client_id) && isset($client);
$clientName  = $hasClient ? mb_strtoupper((string) ($client->title ?? '')) : '';
$clientTin   = $hasClient ? (string) ($client->tin ?? '') : '';
$clientPhone = $hasClient ? (string) ($client->phone ?? '') : '';


$money = static fn ($value): string => number_format((float) $value, 2);

$warrantyOptions = [
    'none'                                           => 'No warranty',
    '3_months'                                       => '3 months',
    '6_months'                                       => '6 months',
    '1_year'                                         => '1 year',
    '2_years_or_2000_hr'                             => '2 years or 2000Hr (which comes first)',
    '2_years_or_2000_hr_and_6_months_for_implements' => '2 years or 2000Hr (which comes first) for tractors and 6 months for implements',
];

/* Line items: existing rows, or one blank row. */
$itemRows  = ! empty($items) ? array_values((array) $items) : [[]];
$lineCount = count($itemRows);

/* ONE definition of a line row — used for the server-rendered rows and for the JS "add item" <template>. */
$renderLine = static function (string $n, array $row, bool $locked): string {
    $desc    = (string) ($row['item_description'] ?? '');
    $itemId  = (string) ($row['item_id'] ?? '');
    $price   = (string) ($row['unit_price'] ?? '');
    $qty     = array_key_exists('quantity', $row) ? (string) intval($row['quantity']) : '1';
    $amount  = (string) ($row['line_amount'] ?? '');
    $taxAmt  = (string) ($row['line_tax_amount'] ?? '0.00');
    $taxId   = (string) ($row['tax_rate_id'] ?? '');
    $taxRate = (string) ($row['tax_rate'] ?? '0.15');

    ob_start();
    ?>
    <div class="qf-line" id="row<?= $n ?>" data-row="<?= $n ?>">
        <div class="qf-line__lead">
            <span class="qf-grip cursor-move" title="Drag to reorder" aria-hidden="true"><i class="fas fa-grip-vertical"></i></span>
            <span class="qf-line__no" aria-hidden="true"></span>
        </div>

        <div class="qf-line__cell qf-line__item">
            <label class="qf-line__label" for="itemdescription_<?= $n ?>"><?= lang('FinancialDocuments.labelItemDescription') ?></label>
            <input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $n ?>"
                   placeholder="<?= esc(lang('FinancialDocuments.placeholderSearchDescription'), 'attr') ?>"
                   value="<?= esc($desc, 'attr') ?>" required>
            <input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $n ?>" value="<?= esc($itemId, 'attr') ?>">
        </div>

        <div class="qf-line__cell qf-line__price">
            <label class="qf-line__label" for="itemprice_<?= $n ?>"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></label>
            <input type="text" inputmode="decimal" class="form-control qf-r itemprice changesNo" name="itemprice[]" id="itemprice_<?= $n ?>"
                   placeholder="0.00" value="<?= esc($price, 'attr') ?>" required>
        </div>

        <div class="qf-line__cell qf-line__qty">
            <label class="qf-line__label" for="itemquantity_<?= $n ?>"><?= lang('FinancialDocuments.labelItemQuantity') ?></label>
            <input type="text" inputmode="numeric" class="form-control qf-r itemquantity changesNo" name="itemquantity[]" id="itemquantity_<?= $n ?>"
                   placeholder="1" value="<?= esc($qty, 'attr') ?>" required>
        </div>

        <div class="qf-line__cell qf-line__total">
            <label class="qf-line__label" for="amount_<?= $n ?>"><?= lang('FinancialDocuments.labelItemLineTotal') ?></label>
            <input type="text" class="form-control qf-r qf-amount amount" name="line_total[]" id="amount_<?= $n ?>"
                   placeholder="0.00" value="<?= esc($amount, 'attr') ?>" readonly tabindex="-1">
            <input type="hidden" class="linetaxamount" name="line_tax_amount[]" id="line_tax_amount_<?= $n ?>" value="<?= esc($taxAmt, 'attr') ?>">
            <input type="hidden" class="itemdefaulttaxrateid" name="itemdefaulttaxrateid[]" id="itemdefaulttaxrateid_<?= $n ?>" value="<?= esc($taxId, 'attr') ?>">
            <input type="hidden" class="itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_<?= $n ?>" value="<?= esc($taxRate, 'attr') ?>">
        </div>

        <div class="qf-line__del">
            <button type="button" class="qf-icon-btn qf-remove" title="Remove line" aria-label="Remove line"<?= $locked ? ' disabled data-locked' : '' ?>>
                <i class="fas fa-trash-alt" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <?php

    return (string) ob_get_clean();
};
?>

<?php $this->section('styles') ?>
<?= load_module_css('FinancialDocuments', 'financialdocuments') ?>
<?php $this->endSection() ?>

<div class="qf-show">

    <!-- ================================================================
         PAGE HEADER
         ================================================================ -->
    <div class="erp-page-head mt-3">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= esc($backLink) ?>"><i class="fas fa-arrow-left me-1" aria-hidden="true"></i><?= lang('FinancialDocuments.quoteTitle') ?></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $isNew ? lang('FinancialDocuments.newQuote') : esc($referenceNumber) ?></li>
                </ol>
            </nav>

            <h1 class="erp-page-head__title"><?= $isNew ? lang('FinancialDocuments.newQuote') : lang('FinancialDocuments.editQuote') ?></h1>

            <?php if (! $isNew): ?>
                <div class="erp-page-head__sub">
                    <span class="status-badge <?= $statusClass ?>"><?= esc($statusLabel) ?></span>
                    <?php if ($referenceNumber !== ''): ?>
                        <span class="separator" aria-hidden="true"></span>
                        <span class="qf-mono"><?= esc($referenceNumber) ?></span>
                    <?php endif ?>
                </div>
            <?php endif ?>
        </div>

        <div class="erp-page-head__actions">
            <?php if ($isNew): ?>
                <a href="<?= url_to('quote-new') ?>" class="erp-btn erp-btn--ghost">
                    <i class="fas fa-rotate-right" aria-hidden="true"></i> <?= lang('FinancialDocuments.new') ?>
                </a>
            <?php else: ?>
                <a href="<?= url_to('quote-show', $financialDocument->hash_id) ?>" class="erp-btn erp-btn--ghost">
                    <i class="far fa-eye" aria-hidden="true"></i> <?= lang('FinancialDocuments.show') ?>
                </a>
            <?php endif ?>
        </div>
    </div>

    <div id="hx_response"></div>

    <form id="quote-form"
          method="post"
          autocomplete="off"
          hx-post="<?= $adminLink . 'save' ?>"
          hx-target="#hx_response"
          hx-swap="innerHTML"
          hx-indicator="#quote-submit-indicator">

        <?= csrf_field() ?>

        <?php if (! $isEditable): ?>
            <div class="erp-hint erp-hint--warning qf-section" role="alert">
                <i class="fas fa-lock" aria-hidden="true"></i>
                <div>
                    <strong><?= lang('FinancialDocuments.restrictedAccessTitle') ?></strong>
                    <p class="mb-1 mt-1">
                        <?= lang('FinancialDocuments.restrictedAccessBodyProforma', ['status' => strtoupper($financialDocument->approval_status)]) ?>
                        <strong><?= esc(strtoupper($financialDocument->approval_status)) ?></strong>.
                    </p>
                    <p class="mb-1"><?= lang('FinancialDocuments.restrictedAccessBody2') ?></p>
                    <p class="mb-0 small"><strong><?= lang('FinancialDocuments.note') ?>:</strong> <?= lang('FinancialDocuments.restrictedAccessNote') ?></p>
                </div>
            </div>
        <?php endif ?>

        <?php if (! is_null($financialDocument->id)): ?>
            <input type="hidden" name="id" value="<?= esc($financialDocument->id, 'attr') ?>">
        <?php endif ?>
        <?php if (! is_null($financialDocument->hash_id)): ?>
            <input type="hidden" name="hash_id" id="hash_id" value="<?= esc($financialDocument->hash_id, 'attr') ?>">
        <?php endif ?>
        <?php if (! is_null($financialDocument->user_id)): ?>
            <input type="hidden" name="user_id" value="<?= esc($financialDocument->user_id, 'attr') ?>">
        <?php endif ?>
        <input type="hidden" id="approval_status" name="approval_status" value="<?= $v('approval_status', $financialDocument->approval_status ?? 'draft') ?>">

        <!-- ============================================================
             1 · WHO IT IS FOR + DOCUMENT FACTS
             ============================================================ -->
                <div class="erp-card qf-party">

            <!-- Bill to: label on the left, field on the right -->
            <div class="qf-hrows">
                <div class="qf-hrow">
                    <label class="qf-hrow__label" for="company_name"><?= lang('Clients.labelClientNameOrPerson') ?> <span class="erp-req">*</span></label>
                    <div>
                        <input type="hidden" id="client_id" name="client_id" value="<?= $v('client_id', $financialDocument->client_id ?? '') ?>">
                        <input type="text" class="form-control" id="company_name" name="company_name"
                               value="<?= esc($clientName, 'attr') ?>"
                               placeholder="<?= esc(lang('FinancialDocuments.placeholderSearchCompany'), 'attr') ?>" required>
                    </div>
                </div>

                <div class="qf-hrow">
                    <label class="qf-hrow__label" for="tin"><?= lang('Clients.labelClientTIN') ?></label>
                    <input type="text" class="form-control qf-ro qf-mono" id="tin" name="tin" value="<?= esc($clientTin, 'attr') ?>" readonly>
                </div>

                <div class="qf-hrow">
                    <label class="qf-hrow__label" for="phone"><?= lang('Clients.labelClientCellPhone') ?></label>
                    <input type="tel" class="form-control qf-ro" id="phone" name="phone" value="<?= esc($clientPhone, 'attr') ?>" readonly>
                </div>

                <div class="qf-hrow">
                    <label class="qf-hrow__label" for="bank_id"><?= lang('FinancialDocuments.labelBank') ?></label>
                    <select name="bank_id" id="bank_id" class="form-control" autocomplete="off">
                        <option value="">-- <?= lang('FinancialDocuments.none') ?> --</option>
                        <?php foreach ($banks as $bank): ?>
                            <option value="<?= esc($bank->id, 'attr') ?>" <?= isset($financialDocument->bank_id) && $financialDocument->bank_id == $bank->id ? 'selected' : '' ?>>
                                <?= standardize_name(esc($bank->name)) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <!-- Document: floating labels -->
            <div class="qf-doc">
                <div class="form-floating">
                    <input type="text" class="form-control" id="issue_date" name="issue_date" placeholder=" " value="<?= $v('issue_date', $financialDocument->issue_date ?? '') ?>" readonly>
                    <label for="issue_date"><?= lang('FinancialDocuments.labelQuoteDate') ?></label>
                    <i class="far fa-calendar qf-float__icon" aria-hidden="true"></i>
                </div>

                <div class="form-floating">
                    <input type="text" class="form-control qf-ro qf-mono" id="reference_number" name="reference_number" placeholder=" " value="<?= esc($referenceNumber, 'attr') ?>" readonly>
                    <label for="reference_number"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?></label>
                </div>

                <div>
                    <div class="form-floating">
                        <input type="text" class="form-control" id="valid_until" name="valid_until" placeholder=" " value="<?= $v('valid_until', $financialDocument->valid_until ?? '') ?>" readonly>
                        <label for="valid_until"><?= lang('FinancialDocuments.labelQuoteValidUntil') ?></label>
                        <i class="far fa-calendar-check qf-float__icon" aria-hidden="true"></i>
                    </div>
                    <p class="erp-field__hint" id="valid_until_hint">Follows Offer validity (III) in Terms</p>
                </div>
            </div>
        </div>

        <!-- ============================================================
             2 · PRODUCT & PRICING BASIS
             ============================================================ -->
        <div class="mb-3 row gy-2 mb-3">
            <div class="erp-field col-md-5">
                <label class="erp-field__label" for="price_condition"><?= lang('FinancialDocuments.priceCondition') ?></label>
                <input type="text" name="price_condition" id="price_condition" class="form-control"
                       value="<?= $v('price_condition', $financialDocument->price_condition ?? 'Delivery Duty Unpaid (DDU) Price of Tractor at TEKHAF Addis Ababa Kality warehouse') ?>">
            </div>

            <div class="erp-field col-md-3">
                <label class="erp-field__label" for="manufacturer"><?= lang('FinancialDocuments.manufacturer') ?></label>
                <input type="text" name="manufacturer" id="manufacturer" class="form-control" value="<?= $v('manufacturer', $financialDocument->manufacturer ?? 'ITL') ?>">
            </div>

            <div class="erp-field col-md-2">
                <label class="erp-field__label" for="country_of_origin"><?= lang('FinancialDocuments.countryOfOrigin') ?></label>
                <input type="text" name="country_of_origin" id="country_of_origin" class="form-control" value="<?= $v('country_of_origin', $financialDocument->country_of_origin ?? 'India') ?>">
            </div>

            <div class="erp-field col-md-2">
                <label class="erp-field__label" for="year_of_manufacture"><?= lang('FinancialDocuments.yearOfManufacture') ?></label>
                <input type="number" max="<?= date('Y') ?>" min="2020" name="year_of_manufacture" id="year_of_manufacture" class="form-control"
                       value="<?= $v('year_of_manufacture', $financialDocument->year_of_manufacture ?? '2025') ?>" oninput="if (typeof limitLength === 'function') { limitLength(this); }">
            </div>
        </div>


        <!-- ============================================================
             3 · LINE ITEMS
             ============================================================ -->
        <div class="erp-lines qf-section">
            <div class="erp-lines__head">
                <div class="erp-lines__head-text">
                    <h2 class="erp-lines__title"><span class="qf-step">3</span><?= lang('FinancialDocuments.quoteItems') ?></h2>
                    <p class="erp-lines__sub" id="qf-line-count"><?= $lineCount ?> <?= $lineCount === 1 ? 'line' : 'lines' ?></p>
                </div>

            <?php if ($isEditable): ?>
                <button type="button" class="erp-btn erp-btn--ghost" data-qf-add>
                    <i class="fas fa-plus" aria-hidden="true"></i> <?= lang('FinancialDocuments.labelAddLineItem') ?>
                </button>
            <?php else: ?>
                <button type="button" class="erp-btn erp-btn--ghost" disabled data-locked>
                    <i class="fas fa-lock" aria-hidden="true"></i> <?= lang('FinancialDocuments.labelAddLineItem') ?> <?= lang('FinancialDocuments.labelLocked') ?>
                </button>
            <?php endif ?>

            </div>         

            <div id="invoice-items">
                <div class="qf-lines__cols" aria-hidden="true">
                    <span></span>
                    <span><?= lang('FinancialDocuments.labelItemDescription') ?></span>
                    <span class="qf-r"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></span>
                    <span class="qf-r"><?= lang('FinancialDocuments.labelItemQuantity') ?></span>
                    <span class="qf-r"><?= lang('FinancialDocuments.labelItemLineTotal') ?></span>
                    <span></span>
                </div>

                <div class="qf-lines__body" id="qf-lines-body">
                    <?php foreach ($itemRows as $i => $row): ?>
                        <?= $renderLine((string) ($i + 1), (array) $row, ! $isEditable) ?>
                    <?php endforeach ?>
                </div>
            </div>

            <div class="pr-lines__foot">
            <?php if ($isEditable): ?>
                <button type="button" class="erp-btn erp-btn--ghost" data-qf-add>
                    <i class="fas fa-plus" aria-hidden="true"></i> <?= lang('FinancialDocuments.labelAddLineItem') ?>
                </button>
            <?php else: ?>
                <button type="button" class="erp-btn erp-btn--ghost" disabled data-locked>
                    <i class="fas fa-lock" aria-hidden="true"></i> <?= lang('FinancialDocuments.labelAddLineItem') ?> <?= lang('FinancialDocuments.labelLocked') ?>
                </button>
            <?php endif ?>
            </div>            

            <!-- Totals: the visible numbers are display-only; the hidden inputs carry the posted values (same names as before). -->
            <div class="qf-totals-wrap">
                <div class="erp-totals">
                    <div class="erp-totals__row">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></span>
                        <span class="erp-totals__value" id="qf-subtotal"><?= $money($financialDocument->sub_total_amount ?? 0) ?></span>
                    </div>
                    <div class="erp-totals__row">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></span>
                        <span class="erp-totals__value" id="qf-vat"><?= $money($financialDocument->tax_amount ?? 0) ?></span>
                    </div>
                    <div class="erp-totals__row erp-totals__row--total">
                        <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></span>
                        <span class="erp-totals__value" id="qf-grand"><?= $money($financialDocument->grand_total_amount ?? 0) ?></span>
                    </div>
                </div>
                <input type="hidden" id="sub_total_amount" name="sub_total_amount" value="<?= $v('sub_total_amount', $financialDocument->sub_total_amount ?? '0.00') ?>">
                <input type="hidden" id="tax_amount" name="tax_amount" value="<?= $v('tax_amount', $financialDocument->tax_amount ?? '0.00') ?>">
                <input type="hidden" id="grand_total_amount" name="grand_total_amount" value="<?= $v('grand_total_amount', $financialDocument->grand_total_amount ?? '0.00') ?>">
            </div>
        </div>

        <!-- ============================================================
             4 · TERMS & CONDITIONS
             ============================================================ -->
        <div class="erp-card qf-section">
            <div class="card-header-custom border-bottom-0">
                <h6><span class="qf-step">4</span>Terms &amp; conditions</h6>
            </div>
            <div class="card-body-custom">
                <div class="qf-grid">

                    <div class="erp-field qf-col-4">
                        <label class="erp-field__label" for="offer_validity"><span class="qf-num">III</span><?= lang('FinancialDocuments.labelOfferValidity') ?> <span class="erp-req">*</span></label>
                        <select class="form-select" aria-label="Offer validity" id="offer_validity" name="offer_validity" required>
                            <option value=""><?= lang('FinancialDocuments.labelSelectOfferValidity') ?></option>
                            <?php foreach ($offerValidityOptions as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= old('offer_validity', $financialDocument->offer_validity ?? '') == $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="erp-field qf-col-4">
                        <label class="erp-field__label" for="delivery_time"><span class="qf-num">IV</span><?= lang('FinancialDocuments.labelDeliveryTimeLong') ?> <span class="erp-req">*</span></label>
                        <select class="form-select" id="delivery_time" name="delivery_time" required>
                            <option value=""><?= lang('FinancialDocuments.labelSelectDeliveryTime') ?></option>
                            <?php foreach ($deliveryTimeOptions as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= old('delivery_time', $financialDocument->delivery_time ?? '') == $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="erp-field qf-col-4">
                        <label class="erp-field__label" for="payment_method"><span class="qf-num">V</span><?= lang('FinancialDocuments.labelPaymentMethod') ?> <span class="erp-req">*</span></label>
                        <select class="form-select" aria-label="Payment method" id="payment_method" name="payment_method" required>
                            <option value=""><?= lang('FinancialDocuments.labelSelectPaymentMethod') ?></option>
                            <?php foreach ($paymentMethodOptions as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= old('payment_method', $financialDocument->payment_method ?? '') == $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="erp-field qf-col-8">
                        <label class="erp-field__label" for="payment_terms"><span class="qf-num">VI</span><?= lang('FinancialDocuments.labelPaymentTerms') ?> <span class="erp-req">*</span></label>
                        <textarea class="form-control" id="payment_terms" name="payment_terms" rows="3"
                                  placeholder="<?= esc(lang('FinancialDocuments.addPaymentTerms'), 'attr') ?>" required><?= $v('payment_terms', $financialDocument->payment_terms ?? 'Price is calculated on today exchange rate. Final price will be based on the exchange rate on the date of contract sign in') ?></textarea>
                    </div>

                    <div class="erp-field qf-col-8">
                        <label class="erp-field__label" for="warranty_period"><span class="qf-num">VII</span><?= lang('FinancialDocuments.labelWarrantyPeriod') ?> <span class="erp-req">*</span></label>
                        <select class="form-select" id="warranty_period" name="warranty_period" required>
                            <option value=""><?= lang('FinancialDocuments.labelSelectWarrantyPeriod') ?></option>
                            <?php foreach ($warrantyOptions as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= old('warranty_period', $financialDocument->warranty_period ?? '') == $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="erp-field qf-col-8">
                        <label class="erp-field__label" for="after_sales_service_text"><span class="qf-num">VIII</span><?= lang('FinancialDocuments.labelAfterSalesService') ?></label>
                        <textarea class="form-control" id="after_sales_service_text" name="after_sales_service_text" rows="3"
                                  placeholder="<?= esc(lang('FinancialDocuments.addAfterSalesService'), 'attr') ?>"><?= $v('after_sales_service_text', $financialDocument->after_sales_service_text ?? '') ?></textarea>
                    </div>

                    <div class="erp-field qf-col-8">
                        <label class="erp-field__label" for="training_text"><span class="qf-num">IX</span><?= lang('FinancialDocuments.labelTraining') ?></label>
                        <textarea class="form-control" id="training_text" name="training_text" rows="3"
                                  placeholder="<?= esc(lang('FinancialDocuments.addTraining'), 'attr') ?>"><?= $v('training_text', $financialDocument->training_text ?? '') ?></textarea>
                    </div>

                </div>
            </div>
        </div>

        <!-- ============================================================
             SAVE BAR — live total always in view
             ============================================================ -->
        <div class="qf-savebar">
            <div class="qf-savebar__total">
                <span class="qf-savebar__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></span>
                <span class="qf-savebar__value" id="qf-savebar-total"><?= $money($financialDocument->grand_total_amount ?? 0) ?></span>
                <span class="qf-savebar__meta" id="qf-savebar-lines"><?= $lineCount ?> <?= $lineCount === 1 ? 'line' : 'lines' ?></span>
            </div>
            <div class="qf-savebar__actions">
                <?php if ($isEditable): ?>
                    <button type="submit" class="erp-btn erp-btn--primary" id="quote-submit">
                        <span id="quote-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm d-none" role="status"></span>
                        <?= lang('FinancialDocuments.save') ?>
                    </button>
                <?php else: ?>
                    <button type="submit" class="erp-btn erp-btn--primary" id="quote-submit">
                        <span id="quote-submit-indicator" class="htmx-indicator spinner-border spinner-border-sm d-none" role="status"></span>
                        <i class="fas fa-lock" aria-hidden="true"></i> <?= lang('FinancialDocuments.save') ?> <?= lang('FinancialDocuments.labelLocked') ?>
                    </button>
                <?php endif ?>
                <a href="<?= esc($backLink) ?>" class="erp-btn erp-btn--ghost"><?= lang('FinancialDocuments.cancel') ?></a>                
            </div>
        </div>

        <!-- Blank line for "Add item" (inert until cloned; {{n}} becomes the next row number). -->
        <template id="qf-line-template"><?= $renderLine('{{n}}', [], false) ?></template>
    </form>
</div><!-- /.qf-show -->

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>

<?php
$startDate         = date('Y-m-d', strtotime('-5 years'));
$endDate           = date('Y-m-d', strtotime('today'));
$endDateForDueDate = date('Y-m-d', strtotime('+60 days'));
?>
<script>
$(function () {
    'use strict';

    var URLS = {
        client:     <?= json_encode($adminLink . 'clientAutocomplete/', JSON_UNESCAPED_SLASHES) ?>,
        item:       <?= json_encode($adminLink . 'itemAutocomplete/', JSON_UNESCAPED_SLASHES) ?>,
        itemDetail: <?= json_encode($adminLink . 'itemAutocompleteTwo/', JSON_UNESCAPED_SLASHES) ?>
    };

    var body = document.getElementById('qf-lines-body');
    var tpl  = document.getElementById('qf-line-template');

    /* ---------------------------------------------------------------- helpers */
    function num(value) {
        var n = parseFloat(String(value == null ? '' : value).replace(/,/g, ''));
        return isNaN(n) ? 0 : n;
    }
    function fmt(n) {
        return n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function setIf(selector, value) {
        if (value !== undefined && value !== null) { $(selector).val(value); }
    }


    function utcDate(iso) {
        var p = String(iso || '').split('-');
        return p.length === 3 ? Date.UTC(+p[0], +p[1] - 1, +p[2]) : NaN;
    }

    /* ------------------------------------------------- autocomplete rendering */
    function escHtml(s) { return $('<div>').text(s == null ? '' : s).html(); }

    /* Escape the text, wrapping what the user typed in <mark> (matches on the raw text, so entities never split). */
    function highlight(text, term) {
        text = String(text == null ? '' : text);
        term = $.trim(term || '');
        if (!term) { return escHtml(text); }
        var re = new RegExp($.ui.autocomplete.escapeRegex(term), 'ig');
        var out = '', last = 0, m;
        while ((m = re.exec(text)) !== null) {
            out += escHtml(text.slice(last, m.index)) + '<mark class="qf-ac__hl">' + escHtml(m[0]) + '</mark>';
            last = m.index + m[0].length;
        }
        return out + escHtml(text.slice(last));
    }

    /* Give one autocomplete the .qf-ac look and structured rows. */
    function styleAutocomplete($input, renderRow) {
        var inst = $input.autocomplete('instance');
        $input.autocomplete('widget').addClass('qf-ac');
        inst._renderItem = function (ul, item) {
            return $('<li>').append($('<div>').html(renderRow(item, inst.term))).appendTo(ul);
        };
    }

    /* Client row: name, then TIN / phone on the right. */
    function clientRow(item, term) {
        var meta = [];
        if (item.tin)   { meta.push('<span class="qf-ac__code">TIN ' + escHtml(item.tin) + '</span>'); }
        if (item.phone) { meta.push(escHtml(item.phone)); }
        return '<span class="qf-ac__name">' + highlight(item.label, term) + '</span>'
             + (meta.length ? '<span class="qf-ac__meta">' + meta.join('') + '</span>' : '');
    }

    /* Item row: code in mono, then the name. */
    function itemRow(item, term) {
        return (item.code ? '<span class="qf-ac__code">' + highlight(item.code, term) + '</span>' : '')
             + '<span class="qf-ac__name">' + highlight(item.label, term) + '</span>';
    }    

    /* ----------------------------------------------------------------- dates */
    var fpIssue = flatpickr('#issue_date', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        minDate: <?= json_encode($startDate) ?>,
        maxDate: <?= json_encode($endDate) ?>,
        disableMobile: 'true',
        locale: { firstDayOfWeek: 1 },
        onChange: function () { syncValidUntil(false); }
    });

    flatpickr('#valid_until', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        minDate: <?= json_encode($startDate) ?>,
        maxDate: <?= json_encode($endDateForDueDate) ?>,
        disableMobile: 'true',
        locale: { firstDayOfWeek: 1 },
        onChange: function () { updateValidityHint(); }
    });

    function updateValidityHint() {
        var a = utcDate($('#issue_date').val());
        var b = utcDate($('#valid_until').val());
        var $hint = $('#valid_until_hint');
        if (isNaN(a) || isNaN(b)) {
            $hint.text('Follows Offer validity (III) in Terms');
            return;
        }
        var days = Math.round((b - a) / 86400000);
        $hint.text(days >= 0 ? 'Valid for ' + days + (days === 1 ? ' day' : ' days') : 'Earlier than the proforma date');
    }

    /* valid until = issue date + Offer validity (days). `force` also clears it when no validity is chosen. */
    function syncValidUntil(force) {
        var days = parseInt($('#offer_validity').val(), 10);
        var base = utcDate($('#issue_date').val());
        if (days && !isNaN(base)) {
            $('#valid_until').val(new Date(base + days * 86400000).toISOString().slice(0, 10));
        } else if (force) {
            $('#valid_until').val('');
        }
        updateValidityHint();
    }

    $('#offer_validity').on('change', function () { syncValidUntil(true); });

    if (!$('#issue_date').val()) {
        var t = new Date();
        var today = t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
        fpIssue.setDate(today, false);
        $('#issue_date').val(today);
    }
    updateValidityHint();

    /* ------------------------------------------------------------ bank select */
    if (window.TomSelect && document.getElementById('bank_id')) {
        new TomSelect('#bank_id', {
            allowEmptyOption: true,
            create: false,
            /* .erp-card has overflow:hidden, which clips an absolutely-positioned dropdown at the card's
               bottom edge (the bank field is the last field in the Bill-to card). Render it on <body>.
               .ts-dropdown already has z-index 1060 in admin.css, so it stays above the page. */
            dropdownParent: 'body'
        });
    }

    /* ------------------------------------------------------- client lookup */

    $('#company_name').autocomplete({
        source: function (request, response) {
            $.ajax({
                url: URLS.client,
                type: 'GET',
                dataType: 'json',
                data: { term: request.term },
                success: function (data) {
                    response($.map(data, function (item) {
                        return { label: item.title, value: item.value, id: item.id, tin: item.tin, phone: item.phone };
                    }));
                },
                error: function () { response([]); }
            });
        },
        minLength: 2,
        select: function (event, ui) {
            $('#company_name').val(ui.item.value);
            $('#client_id').val(ui.item.id);
            $('#tin').val(ui.item.tin || '');
            $('#phone').val(ui.item.phone || '');
            return false;
        }
    });

    styleAutocomplete($('#company_name'), clientRow);    

    /* ----------------------------------------------------------- line items */
    function rowIndex(el) {
        return $(el).closest('.qf-line').attr('data-row');
    }

    function recalcRow(i) {
        var amount = num($('#itemprice_' + i).val()) * num($('#itemquantity_' + i).val());
        $('#amount_' + i).val(amount.toFixed(2));
        $('#line_tax_amount_' + i).val((amount * num($('#itemdefaulttaxrateamount_' + i).val())).toFixed(2));
    }

    window.calculateTotal = function () {
        var sub = 0, tax = 0;
        $('#qf-lines-body .amount').each(function () { sub += num($(this).val()); });
        $('#qf-lines-body .linetaxamount').each(function () { tax += num($(this).val()); });
        var grand = sub + tax;

        $('#sub_total_amount').val(sub.toFixed(2));
        $('#tax_amount').val(tax.toFixed(2));
        $('#grand_total_amount').val(grand.toFixed(2));

        $('#qf-subtotal').text(fmt(sub));
        $('#qf-vat').text(fmt(tax));
        $('#qf-grand').text(fmt(grand));
        $('#qf-savebar-total').text(fmt(grand));

        var count = body.querySelectorAll('.qf-line').length;
        var label = count + (count === 1 ? ' line' : ' lines');
        $('#qf-line-count').text(label);
        $('#qf-savebar-lines').text(label);
    };

    $(document).on('input change blur', '.changesNo', function () {
        recalcRow(rowIndex(this));
        window.calculateTotal();
    });

    function nextIndex() {
        var max = 0;
        body.querySelectorAll('.qf-line').forEach(function (r) {
            var n = parseInt(r.getAttribute('data-row'), 10);
            if (n > max) { max = n; }
        });
        return max + 1;
    }

    $(document).on('click', '[data-qf-add]', function () {
        body.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/\{\{n\}\}/g, nextIndex()));
        var input = body.lastElementChild.querySelector('.itemdescription');
        if (input) { input.focus(); }
        window.calculateTotal();
    });

    $(document).on('click', '.qf-remove', function () {
        if (body.querySelectorAll('.qf-line').length <= 1) { return; }
        $(this).closest('.qf-line').remove();
        window.calculateTotal();
    });

    /* Drag to reorder — numbering is CSS-driven, and the posted arrays follow DOM order. */
    if (typeof Sortable !== 'undefined') {
        new Sortable(body, { handle: '.cursor-move', animation: 150, ghostClass: 'qf-line--ghost' });
    }

    /* Item search: initialised once per input, on first focus. */
    function initItemAutocomplete($input) {
        if ($input.data('uiAutocomplete')) { return; }
        $input.autocomplete({
            source: function (request, response) {
                $.ajax({
                    url: URLS.item,
                    type: 'GET',
                    dataType: 'json',
                    data: { term: request.term, request: 1 },
                    success: response,
                    error: function () { response([]); }
                });
            },
            select: function (event, ui) {
                var i = rowIndex(this);
                $(this).val(ui.item.label);
                $.ajax({
                    url: URLS.itemDetail,
                    type: 'GET',
                    data: { userid: ui.item.code, request: 2 },
                    dataType: 'json',
                    success: function (res) {
                        if (!res || !res.length) { return; }
                        var r = res[0];
                        setIf('#itemid_' + i, r.itemid);
                        setIf('#itemdescription_' + i, r.itemdescription);
                        setIf('#itemprice_' + i, r.itemprice);
                        setIf('#itemquantity_' + i, r.itemquantity);
                        setIf('#itemdefaulttaxrateid_' + i, r.itemdefaulttaxrateid);
                        setIf('#itemdefaulttaxrateamount_' + i, r.itemdefaulttaxrateamount);
                        recalcRow(i);
                        window.calculateTotal();
                    }
                });
                return false;
            }
        });
        styleAutocomplete($input, itemRow);        
    }
    $(document).on('focus', '.itemdescription', function () { initItemAutocomplete($(this)); });
});
</script>

<script>
/* HTMX form guards: lock the form while a request is in flight, unlock on finish/error. */
(function () {
    'use strict';

    function setFormDisabled(form, disabled) {
        form.querySelectorAll('input, textarea, select, button').forEach(function (el) {
            if (!disabled && el.hasAttribute('data-locked')) { return; }
            el.disabled = disabled;
        });
    }

    document.addEventListener('htmx:beforeRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, true); }
    });

    document.addEventListener('htmx:afterRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
    });

    document.addEventListener('htmx:responseError', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
        var msg = 'An error occurred: ' + event.detail.xhr.statusText;
        if (typeof showToast === 'function') { showToast(msg, 'danger'); } else { alert(msg); }
    });

    /* The server answer lands at the top of the page; bring it into view from the sticky save bar. */
    document.body.addEventListener('htmx:afterSwap', function (event) {
        var t = event.detail && event.detail.target;
        if (t && t.id === 'hx_response') { t.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    });

    var form = document.getElementById('quote-form');
    if (!form) { return; }

    function setSubmitState(loading) {
        var btn  = document.getElementById('quote-submit');
        var spin = document.getElementById('quote-submit-indicator');
        if (!btn || !spin) { return; }
        btn.disabled = loading;
        spin.classList.toggle('d-none', !loading);
        var icon = btn.querySelector('i');
        if (icon) { icon.style.display = loading ? 'none' : ''; }
    }

    form.addEventListener('htmx:configRequest', function () { setSubmitState(true); });

    form.addEventListener('htmx:afterRequest', function (evt) {
        setSubmitState(false);

        var contentType = evt.detail.xhr.getResponseHeader('Content-Type');
        if (contentType && contentType.indexOf('application/json') !== -1) {
            try {
                var response = JSON.parse(evt.detail.xhr.response);
                if (response.success) {
                    if (typeof closeModal === 'function') { setTimeout(closeModal, 1500); }
                    setTimeout(function () { window.location.reload(); }, 2000);
                }
            } catch (e) {
                /* Not JSON — keep the HTML response. */
            }
        }
    });
})();
</script>

<?php $this->endSection() ?>