<div class="row tr_input">
<div class="col-md-3 mb-2">

<select class="form-select" name="itemid[<?= esc($index) ?>]" id="itemid_<?= esc($index) ?>">
    <option value="0" disabled selected><?= lang('Inventory.labelSelectMaterial') ?></option>


    <?php if (!empty($materials)): ?>
        <?php foreach ($materials as $material): ?>
        <option value="<?= $material->id ?>">
                    <?= esc($material->name) ?> - <?= esc($material->code) ?>
                </option>
        <?php endforeach; ?>
    <?php endif; ?>

</select> 
</div>
<div class="col-md-3 mb-2">                    
<select class="form-select" name="sourcelocationid[<?= esc($index) ?>]" id="sourcelocationid_<?= esc($index) ?>">
    <option value="0" disabled selected><?= lang('Inventory.labelSelectSourceLocation') ?></option>


    <?php if (!empty($locations)): ?>
        <?php foreach ($locations as $location): ?>
        <option value="<?= $location->id ?>">
                    <?= esc($location->name) ?> - <?= esc($location->zone_identifier) ?>
                </option>
        <?php endforeach; ?>
    <?php endif; ?>

</select> 
</div>

<div class="col-md-3 mb-2">

<select class="form-select" name="destinationlocationid[<?= esc($index) ?>]" id="destinationlocationid_<?= esc($index) ?>">
    <option value="0" disabled selected><?= lang('Inventory.labelSelectDestinationLocation') ?></option>
    <?php if (!empty($locations)): ?>
        <?php foreach ($locations as $location): ?>
        <option value="<?= $location->id ?>">
            <?= esc($location->name) ?> - <?= esc($location->name) ?>
        </option>
        <?php endforeach; ?>
    <?php endif; ?>
</select> 
</div>    

<div class="col-md-2 mb-2">
<input type="number" name="quantity[<?= esc($index) ?>]" id="quantity_<?= esc($index) ?>" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="0.00" required>
</div> 


<div class="col-md-1 mb-2"><span class="text-danger" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span></div>
</div>

