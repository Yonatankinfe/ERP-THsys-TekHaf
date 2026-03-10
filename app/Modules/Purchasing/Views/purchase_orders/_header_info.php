<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelOrderedTo')) ?></h6>

<?php if (!empty($supplier)): ?>
    <p>
        <?php 
        // Check if it's an array or object and access appropriately
        if (is_array($supplier)) {
            echo mb_strtoupper($supplier['name'] ?? 'N/A') . '<br>';
        } else {
            echo mb_strtoupper($supplier->name ?? 'N/A') . '<br>';
        }
        
        // TIN
        if (is_array($supplier)) {
            if (!empty($supplier['tin'])) echo 'TIN: ' . $supplier['tin'] . '<br>';
        } else {
            if (!empty($supplier->tin)) echo 'TIN: ' . $supplier->tin . '<br>';
        }
        
        // Phone
        if (is_array($supplier)) {
            echo 'Tel: ' . ($supplier['phone'] ?? '') . '<br>';
        } else {
            echo 'Tel: ' . ($supplier->phone ?? '') . '<br>';
        }
        
        // Email
        if (is_array($supplier)) {
            if (!empty($supplier['primary_email'])) echo 'Email: ' . $supplier['primary_email'];
        } else {
            if (!empty($supplier->primary_email)) echo 'Email: ' . $supplier->primary_email;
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
    
    <?php if($record->approval_status === 'approved' &&  isset($approver)): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $approver->first_name ?> <?= $approver->last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $record->approved_at ?></p>

   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($record->approval_status) ?></p>
  </div>
</div>