<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelOrderedTo')) ?></h6>

<?php if (!empty($record)): ?>
    <p>
        <?php 
        // Check if it's an array or object and access appropriately
        if (is_array($record)) {
            echo mb_strtoupper($record['supplier_name'] ?? 'N/A') . '<br>';
        } else {
            echo mb_strtoupper($record->supplier_name ?? 'N/A') . '<br>';
        }
        
        // TIN
        if (is_array($record)) {
            if (!empty($record['supplier_tin'])) echo 'TIN: ' . $record['supplier_tin'] . '<br>';
        } else {
            if (!empty($record->supplier_tin)) echo 'TIN: ' . $record->supplier_tin . '<br>';
        }
        
        // Phone
        if (is_array($record)) {
            echo 'Tel: ' . ($record['supplier_phone'] ?? '') . '<br>';
        } else {
            echo 'Tel: ' . ($record->supplier_phone ?? '') . '<br>';
        }
        
        // Email
        if (is_array($record)) {
            if (!empty($record['supplier_primary_email'])) echo 'Email: ' . $record['supplier_primary_email'];
        } else {
            if (!empty($record->supplier_primary_email)) echo 'Email: ' . $record->supplier_primary_email;
        }
        ?>
    </p>
<?php endif ?>

  </div>
  <div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('Purchasing.labelOrderNumberLong') ?><?= lang('Purchasing.colon') ?> <?= $record->reference_number ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelOrderDateLong') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($record->order_date)) ?></p>
    
    <p class="mb-1"><?= lang('Purchasing.labelPRNumber') ?><?= lang('Purchasing.colon') ?> <?= !empty($record->purchase_requisition_id) ? $record->reference_number : 'N/A' ?></p>
    

    <p class="mb-1">
        <?= lang('Purchasing.labelDeliveryDate') ?>
        <?= lang('Purchasing.colon') ?> 
        <?php if (!empty($record->expected_delivery_date) && $record->expected_delivery_date !== '0000-00-00'): ?>
            <?= date('d-M-Y', strtotime($record->expected_delivery_date)) ?>
        <?php else: ?>
            N/A
        <?php endif ?>
    </p>
    
    <?php if($record->approval_status === 'approved' &&  isset($record)): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $record->approver_first_name ?> <?= $record->approver_last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $record->approved_at ?></p>

   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($record->approval_status) ?></p>
  </div>
</div>