<div class="row tr_input">
<div class="col-md-2 mb-2">
<input type="hidden" class="itemid" name="itemid[<?= esc($index) ?>]" id="itemid_<?= esc($index) ?>">
<input type="text" class="form-control itemcode" name="itemcode[<?= esc($index) ?>]" id="itemcode_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" required>
</div>
<div class="col-md-4 mb-2">                    
<input type="text" class="form-control itemdescription" name="itemdescription[<?= esc($index) ?>]" id="itemdescription_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelDescription') ?>" required>
</div>
<div class="col-md-1 mb-2">                    

<select class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= esc($index) ?>]" id="itemunitofmeasure_<?= esc($index) ?>">

    <?php $config = config("Uom"); ?>
    <?php foreach ($config->uoms as $code => $name): ?>
        <option value="<?= esc($code) ?>"><?= esc($name) ?></option>
    <?php endforeach; ?>

</select>

</div>
<div class="col-md-1 mb-2">
<input type="number" class="form-control itemquantity" name="itemquantity[<?= esc($index) ?>]" id="itemquantity_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelQty') ?>" value="" min="1" required>
</div>    

<div class="col-md-3 mb-2">
<input type="text" class="form-control itemremark" name="itemremark[<?= esc($index) ?>]" id="itemremark_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelPurposeOfItemOrRemark') ?>" value="">
 
</div> 
<div class="col-md-1 mb-2">
<button type="button" class="btn btn-sm btn-danger remove-row" onclick="this.closest('.tr_input').remove();">
            <span class="fas fa-trash-alt"></span>
</button>   
</div>
</div>
