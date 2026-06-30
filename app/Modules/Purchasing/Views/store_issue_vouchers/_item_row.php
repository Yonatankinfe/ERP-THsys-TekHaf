<?php
$nextIndex = $_POST['next_item_index'] ?? 1;
?>
<span id="row<?= $nextIndex ?>">
    <div class="row tr_input mb-2 align-items-center" data-row-id="<?= $nextIndex ?>">
        <div class="col-md-1">
            <span class="cursor-move text-muted d-inline-block text-center" style="cursor: grab;">
                <span class="fas fa-grip-vertical fa-lg"></span>
            </span>
        </div>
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
            <?= getUomSelectOptions(null, $nextIndex) ?>
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" class="form-control itemquantity" name="itemquantity[]" 
                placeholder="Qty" value="1" min="0.01" required>
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" class="form-control unitcost" name="unitcost[]" 
                placeholder="Unit Cost" value="0" min="0">
        </div>
        <div class="col-md-1">
            <input type="number" step="0.01" class="form-control totalcost" name="totalcost[]" 
                placeholder="Total" value="0" readonly>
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