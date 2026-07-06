<div id="quickview-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div id="quickview-modal" class="modal fade show" style="display:block;" tabindex="-1">

<div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">

<div class="modal-header border-0">
    <h5 class="modal-title">
        <i class="fas fa-box text-primary me-2"></i>
        <?= lang('Purchasing.storeRequisitionsTitle') ?>: <span class="text-primary">SR-<?= esc($voucher->reference_number) ?></span>
    </h5>
    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= lang('Inventory.labelCloseModal') ?>" onclick="closeQuickView()"></button>
</div>

<div class="modal-body">

<div class="row justify-content-end">
<div class="col-auto">
<?php if (isset($voucher->id)): ?>
<?= renderStepper($voucher->approval_status, 'store_requisitions') ?>
<?php endif ?>

</div>
</div> 

<?php if ($voucher->is_converted_to_pr): ?>
    <div class="alert alert-info d-flex align-items-center" role="alert">
        <i class="fas fa-exchange-alt me-3 fa-2x"></i>
        <div>
            <h5 class="alert-heading mb-1"><?= lang('Purchasing.convertedToPurchaseRequisition') ?></h5>
            <p class="mb-0">
                <?= lang('Purchasing.handledByPurchasing') ?>
                <strong>Linked PR:</strong> 
                <a href="<?= url_to('purchaserequisition-show', $purchaseRequisition->hash_id) ?>" class="alert-link">
                    <?= $purchaseRequisition->reference_number ?? 'View PR Detail' ?>
                </a> 
                <span class="ms-3 text-muted">| <?= lang('Purchasing.convertedBy') ?>: <?= $voucher->store_keeper_first_name ?> <?= $voucher->store_keeper_last_name ?></span>
            </p>
        </div>
    </div>
<?php endif; ?>

    <br>

    <?= view('App\Modules\Purchasing\Views\store_requisitions\quick_view_header_info', ['voucher' => $voucher, 'supervisor' => $supervisor]) ?>
    
    <h5 class="mb-1"><?= lang('Purchasing.items') ?></h5>
    <div class="table-responsive">
        <?= view('App\Modules\Purchasing\Views\store_requisitions\_items_list', ['items' => $items]) ?>
    </div>


</div>

<div class="modal-footer border-top-0">

    <a href="<?= url_to('storerequisition-show', $voucher->hash_id) ?>" class="btn btn-secondary text-decoration-none px-3 rounded-pill">
        <i class="fas fa-external-link-alt me-1"></i> <?= lang('Purchasing.labelShow') ?>
    </a>


    <!-- Edit -->
    <?php if (auth()->user()->can('storerequisitions.edit') && $voucher->approval_status === 'draft'): ?>
    <a class="btn btn-secondary text-decoration-none px-4 rounded-pill" href="<?= url_to('storerequisition-edit', $voucher->hash_id) ?>">
            <i class="fas fa-pencil-alt me-1"></i> <?= lang('Purchasing.edit') ?></a>
    <?php endif ?>

    <button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeQuickView()">
        <i class="fas fa-times me-1"></i> <?= lang('Purchasing.labelClose') ?>
    </button>

</div>

</div>
</div>
</div>

<style>
.info-box {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}
#quickview-modal .modal-body {
    max-height: 70vh;
    overflow-y: auto;
}
</style>

<script>
function closeQuickView() {
    const modal = document.getElementById('quickview-modal');
    const backdrop = document.getElementById('quickview-backdrop');
    if (modal) modal.remove();
    if (backdrop) backdrop.remove();
    
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

function openDispatchFromQuickView(transferId, transferRef) {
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