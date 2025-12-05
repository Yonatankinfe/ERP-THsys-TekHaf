<div class="row tr_input">
<div class="col-md-2 mb-2">
<input type="hidden" class="itemid" name="itemid[<?= esc($index) ?>]" id="itemid_<?= esc($index) ?>">
<input type="text" class="form-control itemcode" name="itemcode[<?= esc($index) ?>]" id="itemcode_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelMaterialCode') ?>" required>
</div>
<div class="col-md-4 mb-2">                    
<input type="text" class="form-control itemdescription" name="itemdescription[<?= esc($index) ?>]" id="itemdescription_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelMaterialDescription') ?>" required>
</div>
<div class="col-md-2 mb-2">                    
<input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= esc($index) ?>]" id="itemunitofmeasure_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelMaterialUM') ?>">
</div>
<div class="col-md-1 mb-2">
<input type="text" class="form-control itemquantity" name="itemquantity[<?= esc($index) ?>]" id="itemquantity_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelMaterialQty') ?>" value="1" min="1" required>
</div>    

<div class="col-md-2 mb-2">
<select class="form-control warehouselocation" name="warehouselocation[<?= esc($index) ?>]" id="warehouselocation_<?= esc($index) ?>">
    <option value="0"><?= lang('Purchasing.labelSelectLocation') ?></option>


    <?php if (!empty($locations)): ?>
        <?php foreach ($locations as $location) : ?>
        <option value="<?= $location->id ?>">
                    <?= esc($location->name) ?>
                </option>
        <?php endforeach; ?>
    <?php endif; ?>

</select>  
</div> 


<div class="col-md-1 mb-2"> <span class="text-danger" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span></div>
</div>
