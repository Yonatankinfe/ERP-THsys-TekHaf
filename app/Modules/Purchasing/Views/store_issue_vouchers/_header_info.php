<div class="row mb-4">
  <div class="col-md-6">
    <h6 class="mb-1"><?= mb_strtoupper(lang('Purchasing.labelIssuedTo')) ?></h6>
    <p>
    <?= mb_strtoupper($department->title) ?><br>
    </p>        

  </div>

  <div class="col-md-6 text-end">
    <p class="mb-0"><?= lang('Purchasing.labelSIVNumber') ?><?= lang('Purchasing.colon') ?> <?= $siv->reference_number ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelDate') ?><?= lang('Purchasing.colon') ?> <?= date('F d, Y', strtotime($siv->issue_date)) ?></p>
    <p class="mb-0"><?= lang('Purchasing.labelWorkOrderNumber') ?><?= lang('Purchasing.colon') ?> <?= $siv->work_order_id ?></p>
    
    <p class="mb-0"><?= lang('Purchasing.labelIssuedBy') ?><?= lang('Purchasing.colon') ?>
        <?php if (!empty($issuer)): ?> 
            <?= $issuer->first_name ?> <?= $issuer->last_name ?>
        <?php else: ?>
            Undefined
        <?php endif ?>
        </p>
    
    <p><?= lang('Purchasing.labelStatus') ?><?= lang('Purchasing.colon') ?> <?= getApprovalBadge($siv->status) ?></p>
    
                <?php if ($siv->status === 'draft' || $siv->status === 'submitted' || $siv->status === 'approved'): ?>
                <div class="mt-1">
                    <h6 class="mb-2"><?= lang('Purchasing.updateStatus') ?></h6>

        <!-- This is where server messages (success/error) from HTMX response will appear -->
        <div id="hx_response"></div>

        <form id="siv-form-1234">
                        
            <!-- Hidden inputs are still needed to send data to the backend -->
            <input type="hidden" name="hash_id" value="<?= $siv->hash_id ?>">
            
            <?php if ($siv->status === 'draft'): ?>
                <input type="hidden" name="status" value="submitted">
                <button type="button" 
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $siv->id ?>', 'submitted')"
                        class="btn btn-info btn-sm px-3 rounded-pill">
                    <?= lang('Purchasing.submitForApproval') ?>
                </button>
            <?php elseif ($siv->status === 'submitted'): ?>
                <input type="hidden" name="status" value="approved">
                <button type="button"
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $siv->id ?>', 'approved')"
                        class="btn btn-success btn-sm px-3 rounded-pill">
                    <?= lang('Purchasing.approve') ?>
                </button>
            <?php elseif ($siv->status === 'approved'): ?>
                <!-- This is the 'Issue' action which corresponds to your approveSIV controller method -->
                <input type="hidden" name="status" value="issued">
                <button type="button" 
                        onclick="approveSiv(event, '<?= $adminLink . 'approve/' . $siv->id ?>', 'issued')"
                        class="btn btn-primary btn-sm px-3 rounded-pill">
                    Issue (Deduct Stock)
                </button>
            <?php endif; ?>
        </form>

              </div>
                <?php endif; ?>

              
</div>
</div>


