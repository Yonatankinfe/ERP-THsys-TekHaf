<div class="row mb-4">
  <div class="col-md-6">
    <h6><?= mb_strtoupper(lang('Purchasing.labelReceivedFrom')) ?></h6>

        <p>
            <?= mb_strtoupper($supplier->name) ?><br>
            <?php if (!empty($supplier->tin)): ?>
            TIN: <?= $supplier->tin ?><br>
            <?php endif ?>
            Tel: <?= $supplier->phone ?><br>
            <?php if (!empty($supplier->primary_email)): ?>
            Email: <?= $supplier->primary_email ?>
            <?php endif ?>
        </p>
  </div>

  <div class="col-md-6 text-end">
    <p class="mb-1"><?= lang('Purchasing.labelGRVNumber') ?><?= lang('Purchasing.colon') ?> <?= $grv->reference_number ?></p>
    <p class="mb-1"><?= lang('Purchasing.labelReceivedDate') ?><?= lang('Purchasing.colon') ?> <?= date('d-M-Y', strtotime($grv->receipt_date)) ?></p>
    
      <?php if (!empty($order->id)): ?> 

    <p class="mb-1"><?= lang('Purchasing.labelOrderNumber') ?><?= lang('Purchasing.colon') ?> <a class="text-dark" href="<?= url_to('purchaseorder-show', $order->hash_id) ?>">
    <?= $order->reference_number ?></a></p>
    <?php endif ?>


    <p class="mb-1"><?= lang('Purchasing.labelCreatedBy') ?><?= lang('Purchasing.colon') ?> <?= $creator->first_name ?> <?= $creator->last_name ?></p>

    <?php if($grv->status === 'approved' &&  isset($approver)): ?>

     <p class="mb-1"><?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> <?= $approver->first_name ?> <?= $approver->last_name ?></p>
     <p class="mb-1"><?= lang('Purchasing.labelApprovedAt') ?><?= lang('Purchasing.colon') ?> <?= $grv->approved_at ?></p>

   <?php endif ?>

   <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($grv->status) ?></p>

        <!-- This is where server messages (success/error) from HTMX response will appear -->
        <div id="hx_response"></div>
        <!-- 'draft','received','checked','approved','cancelled' -->

        <form id="grv-form-1234">
                        
            <!-- Hidden inputs are still needed to send data to the backend -->
            <input type="hidden" name="hash_id" value="<?= $grv->hash_id ?>">
            
            <?php if ($grv->status === 'draft'): ?>
                <input type="hidden" name="status" value="approved">
                <button type="button" 
                        onclick="approveGrv(event, '<?= $adminLink . 'approve/' . $grv->id ?>', 'approved')"
                        class="btn btn-info btn-sm px-3 rounded-pill">
                    <?= lang('Purchasing.submitForApproval') ?>
                </button>
            <?php elseif ($grv->status === 'received'): ?>
                <input type="hidden" name="status" value="approved">
                <button type="button"
                        onclick="approveGrv(event, '<?= $adminLink . 'approve/' . $grv->id ?>', 'approved')"
                        class="btn btn-success btn-sm px-3 rounded-pill">
                    Approve (Add Stock)
                </button>
           
            <?php endif; ?>
        </form>



  </div>
</div>