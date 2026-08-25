<?php
$nextIndex = $_POST['next_item_index'] ?? 1;
?>
<span id="row<?= $nextIndex ?>">
    <div class="d-flex flex-wrap align-items-center gap-2 tr_input mb-2" data-row-id="<?= $nextIndex ?>">
        
        <!-- Drag handle -->
        <div style="min-width: 40px; flex: 0 0 40px;">
            <span class="cursor-move text-muted d-inline-block text-center" style="cursor: grab;">
                <span class="fas fa-grip-vertical fa-lg"></span>
            </span>
        </div>
        
        <!-- Code -->
        <div style="min-width: 150px; flex: 2;">
            <input type="hidden" class="itemid" name="itemid[]">
            <input type="text" class="form-control form-control--sm itemcode" name="itemcode[]" 
                placeholder="<?= lang('Purchasing.searchCode') ?>" required>
        </div>

        <!-- Description -->
        <div style="min-width: 150px; flex: 2;">                    
            <input type="text" class="form-control form-control--sm itemdescription" name="itemdescription[]" 
                placeholder="Description" required>
        </div>

        <!-- Plate Number -->
        <div style="min-width: 80px; flex: 1;">
            <select class="form-control form-control--sm vehicleid vehicle-select" name="vehicleid[]" autocomplete="off">
                <option value="">Select...</option>
                <?php foreach ($vehicles as $vehicle) : ?>
                    <option value="<?= $vehicle->id ?>"><?= $vehicle->plate_number ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- UOM -->
        <div style="min-width: 80px; flex: 1;">                    
            <?= getUomSelectOptions(null, $nextIndex) ?>
        </div>
        
        <!-- Quantity -->
        <div style="min-width: 80px; flex: 1;">
            <input type="number" step="0.01" class="form-control form-control--sm itemquantity" name="itemquantity[]" 
                placeholder="Qty" value="1" min="0.01" required>
        </div>
        
        <!-- Unit Cost -->
        <div style="min-width: 100px; flex: 1;">
            <input type="number" step="0.01" class="form-control form-control--sm unitcost" name="unitcost[]" 
                placeholder="Unit Cost" value="0" min="0">
        </div>
        
        <!-- Total -->
        <div style="min-width: 100px; flex: 1;">
            <input type="number" step="0.01" class="form-control form-control--sm totalcost" name="totalcost[]" 
                placeholder="Total" value="0" readonly>
        </div>
        
        <!-- Warehouse -->
        <div style="min-width: 80px; flex: 1;">
            <select class="form-control form-control--sm warehouselocation" name="warehouselocation[]" required>
                <option value=""><?= lang('Purchasing.labelWarehouse') ?></option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?= esc($location->id) ?>"><?= esc($location->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Delete button -->
        <div style="min-width: 30px; flex: 0 0 40px;">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row" onclick="removeRow(this)">
                <span class="fas fa-trash-alt"></span>
            </button>
        </div>
    </div>
</span>
<input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex + 1 ?>">