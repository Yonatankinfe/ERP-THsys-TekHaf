<?php if (isset($success_message)): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="mdi mdi-check-circle me-2"></i> <?= esc($success_message) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form id="adjustmentForm" hx-post="<?= route_to('items-adjustment-store') ?>" 
      hx-target="#hx_response" 
      hx-swap="innerHTML">

<div class="row">               
<div class="col-md-12">
                        
    <div class="mb-2 row">
        <label for="item_code" class="col-md-3 form-label required"><?= lang('Items.itemCode2') ?></label>
        <div class="col-md-9">
       
        <input type="text" class="form-control" id="item_code" name="item_code" value="" required autocomplete="off" placeholder="Search by code, description...">     
        <input type="hidden" class="form-control" id="item_id" name="item_id" value="" placeholder="Item ID">         
        </div>
    </div>

    <div class="mb-2 row">
        <label for="item_name" class="col-md-3 form-label"><?= lang('Items.itemName') ?></label>
        <div class="col-md-9">
        <input type="text" class="form-control" id="item_name" name="item_name" value="" readonly>
        </div>
    </div>
    
    <div class="mb-3 row">
        <label for="current_stock" class="col-md-3 form-label"><?= lang('Items.currentStock') ?></label>
        <div class="col-md-9">
        <input type="text" class="form-control" id="current_stock" name="current_stock" value="" readonly>

        </div>
    </div>

</div>

</div>      
    

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="adjustment_date" class="form-label"><?= lang('Items.adjustmentDate') ?> <span class="text-danger">*</span></label>
                <input type="date" name="adjustment_date" id="adjustment_date" 
                       class="form-control" 
                       value="<?= date('Y-m-d') ?>" required>               
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="adjustment_type" class="form-label"><?= lang('Items.adjustmentType') ?> <span class="text-danger">*</span></label>
                <select name="adjustment_type" id="adjustment_type" 
                        class="form-select" required>
                    <option value="set"><?= lang('Items.typeSet') ?></option>
                    <option value="add"><?= lang('Items.typeAdd') ?></option>
                    <option value="subtract"><?= lang('Items.typeSubtract') ?></option>
                    
                </select>
                
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="quantity" class="form-label"><?= lang('Items.quantity') ?> <span class="text-danger">*</span></label>
        <input type="number" name="quantity" id="quantity" step="0.01" 
               class="form-control" 
               placeholder="0.00" required>
       
    </div>

    <div class="mb-3">
        <label for="reason" class="form-label"><?= lang('Items.reasonToAdjust') ?></label>
        <input type="text" name="reason" id="reason" 
               class="form-control" 
               placeholder="e.g., Stock count, Damage, Returns">
        
    </div>

    <div class="mb-3 d-none">
        <label for="reference_no" class="form-label"><?= lang('Items.referenceNo') ?></label>
        <input type="text" name="reference_no" id="reference_no" 
               class="form-control" 
               placeholder="Optional reference number">
        
    </div>

    <div class="mb-3">
        <label for="notes" class="form-label"><?= lang('Items.notes') ?></label>
        <textarea name="notes" id="notes" rows="2" 
                  class="form-control" 
                  placeholder="Additional notes"></textarea>       
    </div>

    <x-button-container>
        <x-button><?= lang('Items.saveAdjustment') ?></x-button>
    </x-button-container>
    
</form>