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
$getWarrantyPeriodLabel = $financialDocumentModel->getWarrantyPeriodLabel($financialDocument->warranty_period);

$this->extend('master') ?>
<?php $this->section('main') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('FinancialDocuments.quoteName') ?></a>
</div>

<div class="col-auto">

<?php if ($financialDocument->approval_status === 'draft'): ?>
<button 
    class="btn btn-primary px-4 rounded-pill mb-1"
    hx-boost="true"
    hx-get="<?= url_to('quote-approval-modal', $financialDocument->id) ?>" 
    hx-target='#modals-container' 
    hx-trigger="click" 
    hx-swap='innerHTML' 
    _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
    <i class="fas fa-paper-plane me-2"></i><?= lang('FinancialDocuments.labelSubmitForApproval') ?>
</button>

<?php elseif ($financialDocument->approval_status === 'pending'): ?>

    <?php if ($user->inGroup('superadmin', 'general_manager', 'marketing_manager')): ?>
      <a class='btn btn-outline-warning text-decoration-none px-4 rounded-pill mb-1 me-1' hx-boost="true" hx-get='<?= url_to('quote-return-to-draft-modal', $financialDocument->id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
      <i class="fas fa-undo me-2"></i><?= lang('FinancialDocuments.labelReturnToDraft') ?> (Admin)
      </a>     

      <a class='btn btn-success text-decoration-none px-4 rounded-pill mb-1' 
          hx-boost="true" 
          hx-get='<?= url_to('quote-approval-modal', $financialDocument->id) ?>' 
          hx-target='#modals-container' 
          hx-trigger='click' 
          hx-swap='innerHTML' 
          _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
          <i class="fas fa-check-circle me-2"></i><?= lang('FinancialDocuments.labelApproveProforma') ?> (Admin)
      </a>

    <?php elseif ($supervisor): ?>

      <a class='btn btn-outline-primary text-decoration-none px-4 rounded-pill mb-1 me-1' hx-boost="true" hx-get='<?= url_to('quote-return-to-draft-modal', $financialDocument->id) ?>' hx-target='#modals-container' hx-trigger='click' hx-swap='innerHTML' _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
      <i class="fas fa-undo me-2"></i><?= lang('FinancialDocuments.labelReturnToDraft') ?>
      </a>
          
      <a class='btn btn-primary text-decoration-none px-4 rounded-pill mb-1 me-2' 
          hx-boost="true" 
          hx-get='<?= url_to('quote-show-modal', $financialDocument->hash_id) ?>' 
          hx-target='#modals-container' 
          hx-trigger='click' 
          hx-swap='innerHTML' 
          _='on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop'>
          <i class="fas fa-check-circle me-2"></i><?= lang('FinancialDocuments.labelApproveProforma') ?>
      </a>  
    <?php endif; ?>

<?php else: ?>
    <span class="badge bg-secondary d-none">
        Status: <?= esc($financialDocument->approval_status) ?>
    </span>
<?php endif; ?>

<?php if (auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'draft'): ?>
<a class="btn btn-primary text-decoration-none px-4 rounded-pill mb-1 me-2" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>"><i class="fas fa-pencil-alt me-2"></i><?= lang('FinancialDocuments.edit') ?></a>
<?php endif ?>


<?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>
<a class="btn btn-outline-dark text-decoration-none px-4 rounded-pill mb-1 me-2" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>"><i class="fas fa-print me-2"></i><?= lang('FinancialDocuments.print') ?></a>
<?php endif ?>

<div class="btn-group">
  <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots-new" data-bs-toggle="dropdown" aria-expanded="false" title="More actions"></button>
  <ul class="dropdown-menu">
   
    <li>
      <a href="#" class="dropdown-item" onclick="confirmCopy(event, '<?= url_to('quote-duplicate', $financialDocument->id) ?>')">
      <span class="fas fa-copy me-3"></span> <?= lang('FinancialDocuments.copy') ?>
      </a>
    </li>

    <?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>"><span class="fas fa-print me-3"></span> <?= lang('FinancialDocuments.print') ?></a></li>
    <?php endif ?>

  </ul>
</div>
</div>
</div>
</x-page-head>

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'proformas') ?>
<?php endif ?>
</div>
</div>

<x-admin-box>
<!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2><?= lang('FinancialDocuments.quoteTitleOptional') ?></h2>

        <?php if ($financialDocument->reference_number): ?>
            <span class="badge bg-secondary rounded-pill">
                <i class="fas fa-hashtag me-1"></i> <?= esc($financialDocument->reference_number) ?>
            </span>
        <?php endif; ?>         
        
      </div>
      <div class="text-end">
        <h5>TEKHAF TRADING PLC</h5>
        <p>
          Kirkos Sub City Woreda 02<br>
          <?= lang('FinancialDocuments.email') ?>: info@tekhaftrading.com<br>
          <?= lang('FinancialDocuments.phone') ?>: +251 11 470 3793
        </p>
      </div>
    </div>

    <!-- Client and Invoice Info -->
    <div class="row mb-4">
      <div class="col-md-6">
        <h6><?= lang('FinancialDocuments.billTo') ?>:</h6>
        <p>
          <?= mb_strtoupper($financialDocument->client_with_bank) ?><br>
          <?php if (!empty($client->tin)): ?>
          <?= lang('FinancialDocuments.tin') ?>: <?= $client->tin ?><br>
          <?php endif ?>
          <?= lang('FinancialDocuments.phone') ?>: <?= $client->phone ?><br>
          <?php if (!empty($client->primary_email)): ?>
          <?= lang('FinancialDocuments.email') ?>: <?= $client->primary_email ?>
          <?php endif ?>
        </p>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>: <?= $financialDocument->reference_number ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteDate') ?>: <?= date('F d, Y', strtotime($financialDocument->issue_date)) ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelValidUntil') ?>: <?= date('F d, Y', strtotime($financialDocument->valid_until)) ?></p>        
        <p class="mb-1"><?= lang('FinancialDocuments.labelIssuedBy') ?>: <?= $agent->first_name ?> <?= $agent->last_name ?></p>

        <?php if ($financialDocument->approval_status === 'approved' &&  isset($approver)): ?>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= $approver->first_name ?> <?= $approver->last_name ?></p>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedAt') ?>: <?= $financialDocument->approved_at ?></p>
       <?php endif ?>

        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

</x-admin-box>
        
<x-admin-box>

<h5><?= lang('FinancialDocuments.quoteItems') ?></h5>
    <!-- Invoice Table -->
    <div class="table-responsive mb-3">
        <?= view('App\Modules\FinancialDocuments\Views\quotes\_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
    </div>
</x-admin-box>


<!--  -->
<x-admin-box>


<h6 class="fw-bold text-uppercase mb-2 text-dark">
    <i class="fas fa-handshake me-1 text-accent"></i> Terms & Conditions
</h6>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle mtl-table-labels">
                <tbody>
                    <tr>
                        <th class="w-25 small text-uppercase">COUNTRY OF ORIGIN</th>
                        <td class="w-25 fw-medium"><?= esc(mb_strtoupper($financialDocument->country_of_origin) ?? 'N/A') ?></td>                                                     
                        <th class="w-25 small text-uppercase">YEAR OF MANUFACTURE</th>
                        <td class="w-25 fw-medium"><?= esc($financialDocument->year_of_manufacture ?? 'N/A') ?></td>
                    </tr>

                    <tr>
                        <th class="w-25 small text-uppercase">MANUFACTURER</th>
                        <td class="w-25 fw-medium"><?= esc($financialDocument->manufacturer ?? 'N/A') ?></td>                                                        
                        <th class="w-25 small text-uppercase">PRICE CONDITION</th>
                        <td class="w-25 fw-medium"><?= esc($financialDocument->price_condition  ?? 'N/A') ?></td>
                    </tr>                     
                    <tr>
                        <th class="w-25 small text-uppercase"><?= lang('FinancialDocuments.labelOfferValidity') ?></th>
                        <td class="w-25 fw-medium"><?= esc($offerLabel) ?></td>
                        <th class="w-25 small text-uppercase"><?= lang('FinancialDocuments.labelDeliveryTime') ?></th>
                        <td class="w-25 fw-medium"><?= esc($deliveryTimeLabel) ?></td>
                    </tr>
                    <tr>
                        <th class="small text-uppercase"><?= lang('FinancialDocuments.labelPaymentMethod') ?></th>
                        <td class="fw-medium"><?= esc($paymentMethodLabel) ?></td>
                        <th class="small text-uppercase"><?= lang('FinancialDocuments.labelPaymentTerms') ?></th>
                        <td class="fw-medium"><?= esc($financialDocument->payment_terms) ?></td>
                    </tr>
                    <tr>
                        <th class="small text-uppercase"><?= lang('FinancialDocuments.labelWarrantyPeriod') ?></th>
                        <td class="fw-medium"><?= esc($getWarrantyPeriodLabel) ?></td>
                        <th class="small text-uppercase"><?= lang('FinancialDocuments.labelAfterSalesService') ?></th>
                        <td class="fw-medium"><?= !empty($financialDocument->after_sales_service_text) ? esc($financialDocument->after_sales_service_text) : 'N/A' ?></td>
                    </tr>
                    <tr>
                        <th class="small text-uppercase"><?= lang('FinancialDocuments.labelTraining') ?></th>
                        <td colspan="3" class="fw-medium"><?= !empty($financialDocument->training_text) ? esc($financialDocument->training_text) : 'N/A' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php if (! empty($proformaAttachments ?? [])) : ?>
    <div class="mt-4">
        <h5 class="mb-2">Attachments</h5>
        <div class="d-flex flex-wrap gap-3">
            <?php
                $attachmentTypeColors = [
                    'attachment-type-0',
                    'attachment-type-1',
                    'attachment-type-2',
                    'attachment-type-3',
                    'attachment-type-4',
                ];
    $attachmentTypeMap = [];
    ?>
            <?php foreach ($proformaAttachments as $attachment) : ?>
                <?php
            $attachmentTitle   = $attachment->title ?? $attachment->document_number;
                $attachmentExt     = ! empty($attachment->path) ? pathinfo($attachment->path, PATHINFO_EXTENSION) : '';
                $attachmentUrl     = ! empty($attachment->path) ? base_url($attachment->path) : null;
                $attachmentLabel   = strtoupper($attachmentExt ?: 'FILE');
                $attachmentDocType = $attachment->document_type ?? '';
                $attachmentTypeKey = strtolower(trim($attachmentDocType ?: $attachmentLabel));

                if ($attachmentTypeKey === '') {
                    $attachmentTypeKey = 'default';
                }

                if (! isset($attachmentTypeMap[$attachmentTypeKey])) {
                    $index = count($attachmentTypeMap) % count($attachmentTypeColors);
                    $attachmentTypeMap[$attachmentTypeKey] = $attachmentTypeColors[$index];
                }

                $attachmentColorClass = $attachmentTypeMap[$attachmentTypeKey];
                ?>

                <?php if ($attachmentUrl) : ?>
                    <div class="attachment-card <?= esc($attachmentColorClass) ?>">
                        <a href="<?= esc($attachmentUrl) ?>" target="_blank" rel="noopener noreferrer" class="attachment-card-main">
                            <div class="attachment-thumb">
                                <div class="attachment-corner"></div>
                                <span class="attachment-thumb-label"><?= esc($attachmentLabel) ?></span>
                            </div>
                            <div class="attachment-meta">
                                <span class="attachment-ext-badge"><?= esc($attachmentDocType ?: $attachmentLabel) ?></span>
                                <span class="attachment-title"><?= esc($attachmentTitle) ?></span>
                            </div>
                        </a>
                        <a href="<?= esc($attachmentUrl) ?>" download class="attachment-download-btn" title="Download">
                            <i class="fas fa-download"></i>
                        </a>
                        <button type="button"
                                class="attachment-share-btn"
                                title="Copy link"
                                onclick="copyAttachmentLink('<?= esc($attachmentUrl) ?>')">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>


</x-admin-box>


<?= view('App\Modules\Items\Views\_item_specs_modal') ?>

<div id="modals-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<style>
    .attachment-card {
        position: relative;
        width: 240px;
        border: 1px solid #dadce0;
        border-radius: 8px;
        background-color: #ffffff;
        overflow: hidden;
        transition: box-shadow 0.2s ease;
        display: flex;
        align-items: center;
        padding: 12px;
        gap: 12px;
        margin-bottom: 12px;
    }

    .attachment-card:hover {
        box-shadow: 0 1px 3px rgba(60, 64, 67, 0.3);
    }

    .attachment-card-main {
        display: flex;
        align-items: center;
        flex: 1;
        gap: 12px;
        text-decoration: none !important;
        color: inherit;
        min-width: 0;
    }

    .attachment-thumb {
        position: relative;
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 6px;
        background-color: #f1f3f4;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .attachment-type-0 .attachment-thumb { background-color: #e8f0fe; }
    .attachment-type-1 .attachment-thumb { background-color: #fce8e6; }
    .attachment-type-2 .attachment-thumb { background-color: #e8eaed; }
    .attachment-type-3 .attachment-thumb { background-color: #f6e9ff; }
    .attachment-type-4 .attachment-thumb { background-color: #e6f4ea; }

    .attachment-corner {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        background: linear-gradient(135deg, transparent 50%, rgba(0,0,0,0.1) 50%);
        border-top-left-radius: 2px;
    }

    .attachment-type-0 .attachment-corner { background: linear-gradient(135deg, transparent 50%, rgba(66, 133, 244, 0.2) 50%); }
    .attachment-type-1 .attachment-corner { background: linear-gradient(135deg, transparent 50%, rgba(234, 67, 53, 0.2) 50%); }
    .attachment-type-2 .attachment-corner { background: linear-gradient(135deg, transparent 50%, rgba(95, 99, 104, 0.2) 50%); }
    .attachment-type-3 .attachment-corner { background: linear-gradient(135deg, transparent 50%, rgba(168, 85, 247, 0.2) 50%); }
    .attachment-type-4 .attachment-corner { background: linear-gradient(135deg, transparent 50%, rgba(52, 168, 83, 0.2) 50%); }

    .attachment-thumb-label {
        font-size: 12px;
        font-weight: 600;
        color: #5f6368;
        text-transform: uppercase;
        position: relative;
        z-index: 1;
    }

    .attachment-meta {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .attachment-title {
        font-size: 14px;
        font-weight: 400;
        color: #202124;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4;
    }

    .attachment-ext-badge {
        font-size: 11px;
        color: #5f6368;
        font-weight: 400;
    }

    .attachment-download-btn,
    .attachment-share-btn {
        position: static;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: transparent;
        color: #5f6368;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none !important;
        border: none;
        opacity: 0;
        transition: opacity 0.2s ease, background-color 0.2s ease;
    }

    .attachment-card:hover .attachment-download-btn,
    .attachment-card:hover .attachment-share-btn {
        opacity: 1;
    }

    .attachment-download-btn:hover,
    .attachment-share-btn:hover {
        background-color: #f1f3f4;
        color: #202124;
    }

    .d-flex.flex-wrap.gap-3 {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
</style>

<script>
  function confirmCopy(event, url) {
    event.preventDefault();
    Swal.fire({
      title: "<?= lang('FinancialDocuments.copyQuote') ?>",
      text: "<?= lang('FinancialDocuments.wantCopyQuote') ?>",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      // cancelButtonColor: '#d33',
      confirmButtonText: '<?= lang('FinancialDocuments.yesCopyQuote') ?>',
      cancelButtonText: '<?= lang('FinancialDocuments.cancel') ?>'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  }
</script>

<script>
  function showCopyToast() {
    if (typeof showToast === 'function') {
      showToast('Link copied to clipboard', 'success');
    } else if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        icon: 'success',
        title: 'Link copied to clipboard',
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true
      });
    } else {
      alert('Link copied to clipboard');
    }
  }

  function copyAttachmentLink(url) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url)
        .then(function () {
          showCopyToast();
        })
        .catch(function () {
          fallbackCopyAttachmentLink(url);
        });
    } else {
      fallbackCopyAttachmentLink(url);
    }
  }

  function fallbackCopyAttachmentLink(text) {
    var tempInput = document.createElement('input');
    tempInput.value = text;
    document.body.appendChild(tempInput);
    tempInput.select();

    try {
      document.execCommand('copy');
    } catch (e) {
      console.error('Copy failed', e);
    }

    document.body.removeChild(tempInput);

    showCopyToast();
  }
</script>

<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; 
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; 
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
    });

    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>

<script>
document.addEventListener('htmx:afterRequest', function (event) {
    const xhr = event.detail.xhr;
    const response = xhr.response;
    const contentType = xhr.getResponseHeader('Content-Type');

    if (!response) {
        document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">No response received from server.</div>`;
        return;
    }

    if (contentType && contentType.includes('application/json')) {
        try {
            const data = JSON.parse(response);
            if (data.status === 'success' && data.redirect) {
                // Display success message and redirect
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000); // Redirect after 1 second
            } else if (data.status === 'error') {
                // Display error message
                document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            }
        } catch (e) {
            // Handle JSON parsing error
            document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Invalid JSON response from server.</div>`;
        }
    } else {
        // Handle non-JSON response (e.g., HTML or plain text)
      //  document.querySelector('#response-container').innerHTML = `<div class="alert alert-danger">Unexpected response format: ${contentType}</div>`;
    }
});

</script>

<?php $this->endSection() ?>