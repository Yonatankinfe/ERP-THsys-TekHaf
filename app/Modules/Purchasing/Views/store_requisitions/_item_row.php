<div class="row tr_input">
<div class="col-md-2 mb-2">
<input type="hidden" class="itemid" name="itemid[<?= esc($index) ?>]" id="itemid_<?= esc($index) ?>">
<input type="text" class="form-control itemcode" name="itemcode[<?= esc($index) ?>]" id="itemcode_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.searchCode') ?>" required>
</div>
<div class="col-md-3 mb-2">                    
<input type="text" class="form-control itemdescription" name="itemdescription[<?= esc($index) ?>]" id="itemdescription_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelDescription') ?>" onblur="this.value=this.value.toUpperCase()" required>
</div>

<div class="col-md-2 mb-2">
    
    <select name="vehicleid[<?= esc($index) ?>]" id="vehicleid_<?= esc($index) ?>" class="form-control vehicleid vehicle-select" autocomplete="off">
        <option value="">Select...</option>
        <?php foreach ($vehicles as $vehicle) : ?>
        <option value="<?= $vehicle->id ?>">
                <?= $vehicle->plate_number ?>
        </option>
    <?php endforeach; ?>
    </select>
</div>

<div class="col-md-2 mb-2">                    

<select class="form-control itemunitofmeasure" name="itemunitofmeasure[<?= esc($index) ?>]" id="itemunitofmeasure_<?= esc($index) ?>">
    <option value="PCS">PCS (Pieces)</option>
    <option value="UNIT">UNIT</option>
    <option value="SET">SET</option>
    <option value="PKT">PKT (Packet)</option>
    <option value="BOX">BOX</option>
    <option value="BAG">BAG</option>    
    <option value="LTR">LTR (Liter)</option>
    <option value="CAN">CAN</option>
    <option value="DRUM">DRUM</option>
    <option value="BOTTLE">BOTTLE</option>    
    <option value="KG">KG (Kilogram)</option>
    <option value="METER">METER</option>
    <option value="ROLL">ROLL</option>
    <option value="PAIR">PAIR</option>    
    <option value="REEM">REEM</option>
    <option value="HOUR">HOUR</option>
</select>

</div>
<div class="col-md-1 mb-2">
<input type="number" class="form-control itemquantity" name="itemquantity[<?= esc($index) ?>]" id="itemquantity_<?= esc($index) ?>" placeholder="<?= lang('Purchasing.labelQuantity') ?>" value="1" min="1" required>
</div>    

<div class="col-md-1 mb-2"> <span class="text-danger" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span></div>
</div>