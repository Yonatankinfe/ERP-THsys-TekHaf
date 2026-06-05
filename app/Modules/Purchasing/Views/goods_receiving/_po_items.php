<?php if (!empty($poItems)): ?>
<?php foreach ($poItems as $key => $item): ?>

<?php
$lineTotal = esc($item->quantity) * esc($item->unit_price);

?>	

<span id="row<?= $key + 1 ?>">

<div class="row tr_input">

<div class="col-md-2 mb-2">
<input type="hidden" class="itemid" name="itemid[]" id="itemid_<?= $key + 1 ?>" value="<?= esc($item->item_id ?? '') ?>" placeholder="Item ID" readonly>
<input type="text" class="form-control itemcode" name="itemcode[]" id="itemcode_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" value="<?= esc($item->item_code ?? '') ?>" readonly>
</div>

<div class="col-md-3 mb-2">                    
<input type="text" class="form-control itemdescription" name="itemdescription[]" id="itemdescription_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" value="<?= esc($item->item_description ?? '') ?>" required>               
</div>
<div class="col-md-1 mb-2">
<input type="text" class="form-control bg-white" name="itemunitofmeasure[]" id="itemunitofmeasure_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>" value="<?= esc(standardize_name($item->unit_of_measure) ?? '') ?>" readonly>
</div>
<div class="col-md-1 mb-2">
<input type="text" class="form-control bg-white" name="itemquantity[]" id="itemquantity_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelOrderedQty') ?>" value="<?= esc(intval($item->quantity) ?? '1') ?>" min="1" readonly>
</div>


<div class="col-md-1 mb-2">
<input type="text" class="form-control receivedquantity changesNo" name="receivedquantity[]" id="receivedquantity_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelReceived') ?>" value="<?= esc(intval($item->quantity) ?? '1') ?>" min="1" required>
</div>

<div class="col-md-1 mb-2">
<input type="text" class="form-control itemunitprice changesNo" name="itemunitprice[]" id="itemunitprice_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="<?= esc($item->unit_price) ?? '0.00' ?>" min="1" required>
</div>  

<div class="col-md-1 mb-2">
<input type="text" class="form-control itemlinetotal" name="itemlinetotal[]" id="itemlinetotal_<?= $key + 1 ?>" placeholder="<?= lang('Purchasing.labelLineTotal') ?>" value="<?= $lineTotal ?>">

<!-- Tax Rate-->
<input readonly type="hidden" class="form-control itemtaxrate" name="itemtaxrate[]" id="itemtaxrate_<?= $key + 1 ?>" placeholder="Tax rate id" value="<?= esc($item->tax_rate ?? '0.15') ?>">
<input readonly type="hidden" class="form-control linetaxamount" name="linetaxamount[]" id="linetaxamount_<?= $key + 1 ?>" placeholder="Line tax amount" value="<?= esc($item->line_tax_amount ?? '') ?>">
<input readonly type="hidden" class="form-control itemdefaulttaxrateamount" name="itemdefaulttaxrateamount[]" id="itemdefaulttaxrateamount_<?= $key + 1 ?>" value="<?= esc($item->tax_rate ?? '0.15') ?>" placeholder="Tax rate amount">

</div>


<div class="col-md-1 mb-2">
<select class="form-control warehouselocation" name="warehouselocation[]" id="warehouselocation_<?= $key + 1 ?>">
    <option value="0"><?= lang('Purchasing.labelSelectLocation') ?></option>

    <?php if (!empty($locations)): ?>
        <?php foreach ($locations as $location) : ?>
        <option value="<?= $location->id ?>">
                    <?= esc($location->name) ?> - <?= esc($location->location_type) ?>
                </option>
        <?php endforeach; ?>
    <?php endif; ?>

</select>  
</div> 


<div class="col-md-1 mb-2">
<span name="remove" id="<?= $key + 1 ?>" class="text-danger remove"><span class="fas fa-trash-alt"></span></span>
</div>
</div>

</span>

<?php endforeach; ?>
<?php endif; ?>