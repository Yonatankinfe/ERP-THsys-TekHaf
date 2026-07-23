<?php
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;
/**
 * @var object $grv The GRV object
 * @var object|null $supplier The supplier object
 * @var object|null $purchaseOrder The purchase order object
 * @var object|null $creator The creator user object
 */
?>

<!-- Client and GRV Info -->
<div class="row mb-4">
    <div class="col-md-6">
        <h6><?= lang('Purchasing.labelSupplier') ?>:</h6>
        <p>
            <?= mb_strtoupper($supplier->name ?? '') ?><br>
            <?php if (!empty($supplier->tin ?? '')): ?>
                TIN: <?= esc($supplier->tin) ?><br>
            <?php endif ?>
            Tel: <?= esc($supplier->phone ?? '') ?><br>
            <?php if (!empty($supplier->email ?? '')): ?>
                Email: <?= esc($supplier->email) ?>
            <?php endif ?>
        </p>
        <?php if ($purchaseOrder): ?>
            <div class="mt-2">
                <span class="badge bg-info">
                    <i class="fas fa-file-contract me-1"></i>
                    PO: <?= esc($purchaseOrder->reference_number ?? 'N/A') ?>
                </span>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-md-6 text-end">
        <p class="mb-1"><strong><?= lang('Purchasing.labelGRVNumber') ?>:</strong> GRV-<?= esc($grv->reference_number) ?></p>
        <p class="mb-1"><strong><?= lang('Purchasing.labelDate') ?>:</strong> <?= date('F d, Y', strtotime($grv->receipt_date)) ?></p>
        <?php if (!empty($grv->supplier_delivery_note_number)): ?>
            <p class="mb-1"><strong>Supplier DN:</strong> <?= esc($grv->supplier_delivery_note_number) ?></p>
        <?php endif; ?>
        <?php if (!empty($grv->delivery_note_number)): ?>
            <p class="mb-1"><strong>Delivery Note:</strong> <?= esc($grv->delivery_note_number) ?></p>
        <?php endif; ?>
        <p class="mb-1"><strong><?= lang('Purchasing.labelReceivedBy') ?>:</strong> <?= esc($creator->first_name ?? '') ?> <?= esc($creator->last_name ?? '') ?></p>
        <p class="mb-1"><strong><?= lang('Purchasing.labelReceivedAt') ?>:</strong> 
            <?= date('H:i - d-M-y', strtotime($grv->created_at)) ?>
        </p>
        <?php if($grv->status === GoodsReceivingStatus::APPROVED && !empty($grv->approved_by)): ?>
            <p class="mb-1"><strong><?= lang('Purchasing.labelApprovedBy') ?>:</strong> 
                <?php 
                $approver = model('Bonfire\Users\Models\UserModel')->find($grv->approved_by);
                echo esc($approver->first_name ?? '') . ' ' . esc($approver->last_name ?? '');
                ?>
            </p>
            <p class="mb-1"><strong><?= lang('Purchasing.labelApprovedAt') ?>:</strong> 
                <?= date('H:i - d-M-y', strtotime($grv->approved_at)) ?>
            </p>
        <?php endif; ?>
        <p><strong><?= lang('Purchasing.labelStatus') ?>:</strong> <?= getApprovalBadge($grv->status) ?></p>
    </div>
</div>