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
?>

<div id="quickview-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div id="quickview-modal" class="modal fade show" style="display:block;" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="quickviewModalLabel">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title pe-5" id="quickviewModalLabel">
        <i class="fas fa-credit-card text-primary me-2"></i>
        <?= lang('FinancialDocuments.quoteTitleOptional') ?>: <span class="text-primary"><?= esc($financialDocument->reference_number) ?></span>
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= lang('Inventory.labelCloseModal') ?>" onclick="closeQuickView()"></button>
</div>

<div class="modal-body mtl-modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($financialDocument->id)): ?>
<?= renderStepper($financialDocument->approval_status, 'proformas') ?>
<?php endif ?>
</div>
</div>    
    
    <!-- Client and Invoice Info -->
    <div class="row">
      <div class="col-md-6">
        <h6><?= lang('FinancialDocuments.billTo') ?>:</h6>
        <p>
          <?= esc(mb_strtoupper($financialDocument->client_with_bank)) ?><br>
          <?php if (!empty($client->tin)): ?>
          <?= lang('FinancialDocuments.tin') ?>: <?= esc($client->tin) ?><br>
          <?php endif ?>
          <?= lang('FinancialDocuments.phone') ?>: <?= esc($client->phone) ?><br>
          <?php if (!empty($client->primary_email)): ?>
          <?= lang('FinancialDocuments.email') ?>: <?= esc($client->primary_email) ?>
          <?php endif ?>
        </p>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteReferenceNumberPlaceholder') ?>: <?= esc($financialDocument->reference_number) ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelQuoteDate') ?>: <?= date('F d, Y', strtotime($financialDocument->issue_date)) ?></p>
        <p class="mb-1"><?= lang('FinancialDocuments.labelValidUntil') ?>: <?= date('F d, Y', strtotime($financialDocument->valid_until)) ?></p>        
        <p class="mb-1"><?= lang('FinancialDocuments.labelIssuedBy') ?>: <?= esc($agent->first_name) ?> <?= esc($agent->last_name) ?></p>

        <?php if ($financialDocument->approval_status === 'approved' &&  isset($approver)): ?>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedBy') ?>: <?= esc($approver->first_name) ?> <?= esc($approver->last_name) ?></p>
         <p class="mb-1"><?= lang('FinancialDocuments.labelApprovedAt') ?>: <?= esc($financialDocument->approved_at) ?></p>
       <?php endif ?>

        <p><?= lang('FinancialDocuments.labelStatus') ?>: <?= getApprovalBadge($financialDocument->approval_status) ?></p>
      </div>
    </div>

    <h5><?= lang('FinancialDocuments.quoteItems') ?></h5>
    <!-- Proforma Table -->
    <div class="table-responsive mb-3">
        <?= view('App\Modules\FinancialDocuments\Views\quotes\_quick_items_list', ['items' => $items, 'financialDocument' => $financialDocument]) ?>
    </div>    
    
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
    
</div>

<div class="modal-footer border-top-0">

    <?php if (auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'draft'): ?>
        <button type="button" 
                class="btn btn-primary px-4 rounded-pill"
                onclick="openApprovalRequestFromQuickView(<?= $financialDocument->id ?>, '<?= esc($financialDocument->reference_number) ?>')">
            <i class="fas fa-paper-plane me-2"></i><?= lang('FinancialDocuments.labelSubmitForApproval') ?>
        </button>

    <?php elseif ($financialDocument->approval_status === 'pending'): ?>

                <?php if ($user->inGroup('superadmin', 'general_manager', 'deputy_general_manager', 'marketing_manager')): ?>
                  <button type="button" 
                            class="btn btn-success px-4 rounded-pill"
                            onclick="openApprovalRequestFromQuickView(<?= $financialDocument->id ?>, '<?= esc($financialDocument->reference_number) ?>')">
                      <i class="fas fa-check-circle me-2"></i><?= lang('FinancialDocuments.labelApproveProforma') ?> (Admin)
                  </button>

            <?php elseif ($supervisor): ?>                  
              <button type="button" 
                            class="btn btn-success px-4 rounded-pill"
                            onclick="openApprovalRequestFromQuickView(<?= $financialDocument->id ?>, '<?= esc($financialDocument->reference_number) ?>')">
                  <i class="fas fa-check-circle me-2"></i><?= lang('FinancialDocuments.labelApproveProforma') ?>
              </button>  
            <?php endif; ?>

    <?php else: ?>
    <span class="badge bg-secondary d-none">
        Status: <?= esc($financialDocument->approval_status) ?>
    </span>
<?php endif; ?>

    <a href="<?= url_to('quote-show', $financialDocument->hash_id) ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">
        <i class="fas fa-external-link-alt me-2"></i><?= lang('FinancialDocuments.labelShow') ?>
    </a>

    <!-- Edit -->
    <?php if (auth()->user()->can('quotes.edit') && $financialDocument->approval_status === 'draft'): ?>
    <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" href="<?= url_to('quote-edit', $financialDocument->hash_id) ?>">
            <i class="fas fa-pencil-alt me-2"></i><?= lang('FinancialDocuments.edit') ?></a>
    <?php endif ?>

    <?php if (auth()->user()->can('quotes.view') && $financialDocument->approval_status === 'approved'): ?>

         <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" target="_new" href="<?= url_to('quote-print', $financialDocument->hash_id) ?>">
            <i class="fas fa-print me-2"></i> <?= lang('FinancialDocuments.print') ?></a>

    <?php endif ?>


    <button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeQuickView()">
        <i class="fas fa-times me-1"></i> <?= lang('FinancialDocuments.labelClose') ?>
    </button>

</div>

</div>
</div>
</div>

<script>
// Close Quick
function closeQuickView() {
    const modal = document.getElementById('quickview-modal');
    const backdrop = document.getElementById('quickview-backdrop');
    if (modal) modal.remove();
    if (backdrop) backdrop.remove();
    
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

// 
function openApprovalRequestFromQuickView(transferId, transferRef) {
    // Close quick view first
    closeQuickView();
    
    // Open dispatch modal
    htmx.ajax('GET', `<?= $adminLink ?>approval-modal/${transferId}`, {
        target: '#modals-container',
        swap: 'innerHTML'
    });
}

// Close on ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickView();
    }
});

// Prevent body scroll when modal is open
document.body.classList.add('modal-open');
document.body.style.overflow = 'hidden';
document.body.style.paddingRight = '15px';
</script>