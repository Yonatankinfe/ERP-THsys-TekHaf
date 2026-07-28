<?php
$nextIndex = $_POST['next_item_index'] ?? 1;
?>
<span id="row<?= $nextIndex ?>">
    <div class="row tr_input mb-1 align-items-center" data-row-id="<?= $nextIndex ?>">
        <div class="col-md-2">
            <input type="hidden" class="itemid" name="itemid[]">
            <input type="text" class="form-control itemcode" name="itemcode[]" 
            placeholder="<?= lang('Purchasing.searchCode') ?>" required>
        </div>
        <div class="col-md-3">                    
            <input type="text" class="form-control itemdescription" name="itemdescription[]" 
            placeholder="Description" required>
        </div>

        <div class="col-md-1">
           
            <select class="form-control vehicleid vehicle-select" name="vehicleid[]" autocomplete="off">
                <option value="">Select...</option>
                    <?php foreach ($vehicles as $vehicle) : ?>
                    <option value="<?= $vehicle->id ?>"><?= $vehicle->plate_number ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-1">                    
            <?= getUomSelectOptions(null, $nextIndex) ?>
        </div>   

        <div class="col-md-1 mb-1">
        <input type="number" class="form-control receivedquantity changesNo" name="receivedquantity[]" placeholder="<?= lang('Purchasing.labelReceived') ?>" value="" min="1" required>
        </div>

        <div class="col-md-1">
            <input type="number" step="0.01" class="form-control itemunitprice" name="itemunitprice[]" placeholder="<?= lang('Purchasing.labelUnitPrice') ?>" value="" min="0">
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" class="form-control itemlinetotal" name="itemlinetotal[]" placeholder="Total" value="" readonly>

            <!-- Tax rate and amount -->
            <input readonly type="hidden" class="form-control itemtaxrateamount" name="itemtaxrateamount[]" value="0.15" placeholder="Tax rate amount">  
            
            <input readonly type="hidden" class="form-control itemlinetaxamount" name="itemlinetaxamount[]" placeholder="Line tax amount" value="0.00">
        </div>
        <div class="col-md-1">
            <select class="form-control warehouselocation" name="warehouselocation[]" required>
                <option value=""><?= lang('Purchasing.labelWarehouse') ?></option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?= esc($location->id) ?>"><?= esc($location->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-danger remove-row" onclick="removeRow(this)">
                <span class="fas fa-trash-alt"></span>
            </button>
        </div>
    </div>
</span>
<input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex + 1 ?>">