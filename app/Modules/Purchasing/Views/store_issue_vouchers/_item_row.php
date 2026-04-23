<?php
$nextIndex = $_POST['next_item_index'] ?? 1;
?>
<div class="row tr_input mb-2">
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
        <input type="text" class="form-control itemunitofmeasure" name="itemunitofmeasure[]" 
            placeholder="UOM" readonly>
    </div>
    <div class="col-md-1">
        <input type="number" step="0.01" class="form-control itemquantity" name="itemquantity[]" 
            placeholder="Qty" value="1" min="0.01" required>
    </div>
    <div class="col-md-1">
        <input type="number" step="0.01" class="form-control unitcost" name="unitcost[]" 
            placeholder="Unit Cost" value="0" min="0">
    </div>
    <div class="col-md-2">
        <input type="number" step="0.01" class="form-control totalcost" name="totalcost[]" 
            placeholder="Total" value="0" readonly>
    </div>
    <div class="col-md-1">
        <select class="form-control warehouselocation" name="warehouselocation[]" required>
            <option value="">Select location</option>
            <?php foreach ($locations as $location): ?>
                <option value="<?= esc($location->id) ?>"><?= esc($location->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-1">
        <button type="button" class="btn btn-sm btn-danger remove-row" onclick="this.closest('.tr_input').remove(); updateTotals();">
            <span class="fas fa-trash-alt"></span>
        </button>
    </div>
</div>
<input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex + 1 ?>">