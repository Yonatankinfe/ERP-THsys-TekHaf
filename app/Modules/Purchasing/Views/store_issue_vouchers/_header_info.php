<div class="row mb-4">
  <div class="col-md-6">
    <h6 class="mb-1"><?= mb_strtoupper(lang('Purchasing.labelIssuedTo')) ?></h6>
    <p>
    <?= mb_strtoupper($voucher->department_name) ?><br>
    </p>        

  </div>

  <div class="col-md-6 text-end">
    <p class="mb-0"><?= lang('Purchasing.labelSIVNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->reference_number ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('F d, Y', strtotime($voucher->issue_date)) ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelWorkOrderNumber') ?><?= lang('Purchasing.colon') ?> <?= $voucher->work_order_id ?></p>
    
    <p class="mb-0"><?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?>
        <?php if (!empty($issuer)): ?> 
            <?= $issuer->first_name ?> <?= $issuer->last_name ?>
        <?php else: ?>
            Undefined
        <?php endif ?>
        </p>
    
    <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($voucher->status) ?></p>
    
                <?php if ($voucher->status === 'draft' || $voucher->status === 'submitted' || $voucher->status === 'approved'): ?>
                <div class="mt-1">
                    <h6 class="mb-2"><?= lang('Purchasing.updateStatus') ?></h6>

        <!-- This is where server messages (success/error) from HTMX response will appear -->
        <div id="hx_response"></div>

        <form id="siv-form-1234">
                        
            <!-- Hidden inputs are still needed to send data to the backend -->
            <input type="hidden" name="hash_id" value="<?= $voucher->hash_id ?>">
            
            <?php if ($voucher->status === 'draft'): ?>
                <input type="hidden" name="status" value="submitted">
                <button type="button" 
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'submitted')"
                        class="btn btn-info btn-sm px-3 rounded-pill">
                    <?= lang('Purchasing.submitForApproval') ?>
                </button>
            <?php elseif ($voucher->status === 'submitted'): ?>
                <input type="hidden" name="status" value="approved">
                <button type="button"
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'approved')"
                        class="btn btn-success btn-sm px-3 rounded-pill">
                    <?= lang('Purchasing.approve') ?>
                </button>
            <?php elseif ($voucher->status === 'approved'): ?>
                <!-- This is the 'Issue' action which corresponds to your approveSIV controller method -->
                <input type="hidden" name="status" value="issued">
                <button type="button" 
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $voucher->id ?>', 'issued')"
                        class="btn btn-primary btn-sm px-3 rounded-pill">
                    Issue (Deduct Stock)
                </button>
            <?php endif; ?>
        </form>

              </div>
                <?php endif; ?>

              
</div>
</div>


