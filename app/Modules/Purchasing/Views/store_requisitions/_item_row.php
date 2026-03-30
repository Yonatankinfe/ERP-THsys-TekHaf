<div class="row tr_input">
<div class="col-md-2 mb-2">
<input type="hidden" class="itemid" name="itemid[<?= esc($index) ?>]" id="itemid_<?= esc($index) ?>">
<input type="text" class="form-control itemcode" name="itemcode[<?= esc($index) ?>]" id="itemcode_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" required>
</div>
<div class="col-md-4 mb-2">                    
<input type="text" class="form-control itemdescription" name="itemdescription[<?= esc($index) ?>]" id="itemdescription_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelDescription') ?>" onblur="this.value=this.value.toUpperCase()" required>
</div>
<div class="col-md-2 mb-2">                    
<select class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= esc($index) ?>]" id="itemunitofmeasure_<?= esc($index) ?>">
<option value="PCS">PCS</option>
<option value="KG">KG</option>
<option value="REEM">REEM</option>
<option value="METER">METER</option>
<option value="PACKET">PACKET</option>
<option value="SET">SET</option>
<option value="BAG">BAG</option>
<option value="BOTTLE">BOTTLE</option>
<option value="HOUR">HOUR</option>
</select>

</div>
<div class="col-md-2 mb-2">
<input type="number" class="form-control itemquantity" name="itemquantity[<?= esc($index) ?>]" id="itemquantity_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="1" min="1" required>
</div>    

<div class="col-md-1 mb-2"> <span class="text-danger" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span></div>
</div>
