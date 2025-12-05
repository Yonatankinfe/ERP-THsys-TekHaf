<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
<?= lang('Inventory.stockTransferVoucherTitle') ?></a>
<h2><?= ! is_null($stv->id) ? lang('Inventory.editStockTransferVoucherVoucher') : lang('Inventory.newStockTransferVoucher') ?>
</h2>
</div>

<?php if (is_null($stv->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('stocktransfer-new') ?>" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Purchasing.new') ?></a>
</div>
<?php endif; ?>


<?php if (! is_null($stv->id)) : ?>
<div class="col-auto">
<a href="<?= url_to('stocktransfer-show', $stv->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary text-decoration-none px-3 rounded-pill">Show</a>
</div>
<?php endif ?>

</div>    

</x-page-head>


<div id="hx_response"></div>

<form id="myForm" method="POST" autocomplete="off" hx-post="<?= $adminLink . 'save' ?>" hx-target="#hx_response" hx-swap="innerHTML" class="needs-validation" novalidate>

<?= csrf_field() ?>

<?php if (isset($stv->id)) : ?>
    <input type="hidden" name="id" id="id" value="<?= $stv->id ?>">
<?php endif; ?>

<?php if (isset($stv->hash_id)) : ?>
    <input type="hidden" name="hash_id" id="hash_id" value="<?= $stv->hash_id ?>">
<?php endif; ?>

<?php if (isset($stv->raised_by_user_id)) : ?>
    <input type="hidden" name="raised_by_user_id" id="raised_by_user_id" value="<?= old('raised_by_user_id', $stv->raised_by_user_id ?? $raisedByUserId) ?>">
<?php endif; ?>



            <x-admin-box>    

                <!-- Header Information -->
                <div class="row g-4 mb-5">
                    <div class="col-md-5">
                        <label for="raised_by_user_id" class="form-label">Transfer by</label>
                        <input type="text" id="raised_by_user_full_name" name="raised_by_user_full_name" class="form-control" value="<?= $raisedByFullName ?>" readonly>

                    </div>                    

                    <div class="col-md-4">
                        <label for="transfer_date" class="form-label">Transfer date</label>
                        <input type="text" id="transfer_date" name="transfer_date" class="form-control" value="<?= esc($stv->transfer_date ?? date('Y-m-d')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="reference_number" class="form-label">STV number</label>
                        <input type="text" id="reference_number" name="reference_number" class="form-control" value="<?= old('reference_number', $stv->reference_number ?? $referenceNumber) ?>" readonly>
                    </div>
                    <div class="col-md-5">
                        <label for="source_entity_id" class="form-label">Source department</label>
                        <select class="form-select" name="source_entity_id" id="source_entity_id">
                            <option value="" disabled selected><?= lang('Inventory.labelSelectSourceDepartment') ?></option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $dept): ?>
                                <option value="<?= $dept->id ?>" <?= isset($stv->source_entity_id) && $stv->source_entity_id == $dept->id ? 'selected' : '' ?>>
                                    <?= esc($dept->title) ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>                         
                    </div>
                    <div class="col-md-4">
                        <label for="destination_entity_id" class="form-label">Destination department</label>
                        <select class="form-select" name="destination_entity_id" id="destination_entity_id">
                            <option value="0" disabled selected><?= lang('Inventory.labelSelectDestinationDepartment') ?></option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $destination): ?>
                                <option value="<?= $destination->id ?>" <?= isset($stv->destination_entity_id) && $stv->destination_entity_id == $destination->id ? 'selected' : '' ?>>
                                    <?= esc($destination->title) ?>
                                </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>                        
                    </div>
                    <div class="col-md-3">
                        <label for="current_status_label" class="form-label"><?= lang('Inventory.labelCurrentStatus') ?></label>
                        <input type="text" readonly class="form-control-plaintext fs-5 fw-bold text-primary" id="staticEmail" value="<?= old('status', ucfirst($stv->status) ?? 'Draft') ?>">
                    </div>
                </div>

                <!-- Items Table -->
                <h2 class="h5 text-dark mb-3"><?= lang('Inventory.labelTransferItems') ?></h2>
                <div class="row pb-2 mb-2">
                        <div class="col-md-3"><label class="form-label text-uppercase">Material</label></div>        
                        <div class="col-md-3"><label class="form-label text-uppercase">Source location</label></div>       
                        <div class="col-md-3"><label class="form-label text-uppercase">Destination location</label></div>            
                        <div class="col-md-2"><label class="form-label text-uppercase">Quantity</label></div>
                        <div class="col-md-1"><label class="form-label text-uppercase"> </label></div>                        
                </div>


                <div id="stv-items-container">
                <!-- Stock Transfer Voucher items -->

                <?php if (!empty($items)): ?>

                <?php $nextIndex = count($items) + 1; ?>
                <input type="hidden" name="next_item_index" id="next_item_index" value="<?= $nextIndex ?>">    

                <?php foreach ($items as $index => $item): ?>

                    <span id="row<?= $index + 1 ?>">
              <div class="row tr_input">
                <div class="col-md-3 mb-2">

                <select class="form-select" name="itemid[]" id="itemid_<?= $index + 1 ?>">
                    <option value="0" disabled selected><?= lang('Inventory.labelSelectMaterial') ?></option>

                    <?php if (!empty($materials)): ?>
                        <?php foreach ($materials as $material): ?>
                        <option value="<?= $material->id ?>" <?= old('item_id', $item->item_id ?? '') == $material->id ? 'selected' : '' ?>>
                                    <?= esc($material->name) ?> - <?= esc($material->code) ?>
                                </option>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </select> 
                </div>
                <div class="col-md-3 mb-2">                    
                <select class="form-select" name="sourcelocationid[]" id="sourcelocationid_<?= $index + 1 ?>">
                    <option value="0" disabled selected><?= lang('Inventory.labelSelectSourceLocation') ?></option>

                    <?php if (!empty($locations)): ?>
                        <?php foreach ($locations as $location): ?>
                        <option value="<?= $location->id ?>" <?= old('source_location_id', $item->source_location_id ?? '') == $location->id ? 'selected' : '' ?>>
                                    <?= esc($location->name) ?> - <?= esc($location->zone_identifier) ?>
                                </option>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </select> 
                </div>

                <div class="col-md-3 mb-2">

                <select class="form-select" name="destinationlocationid[]" id="destinationlocationid_<?= $index + 1 ?>">
                    <option value="0" disabled selected><?= lang('Inventory.labelSelectDestinationLocation') ?></option>
                    <?php if (!empty($locations)): ?>
                        <?php foreach ($locations as $destination): ?>
                        <option value="<?= $destination->id ?>" <?= old('destination_location_id', $item->destination_location_id ?? '') == $destination->id ? 'selected' : '' ?>>
                            <?= esc($destination->name) ?> - <?= esc($destination->zone_identifier) ?>
                        </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select> 
                </div>    

                <div class="col-md-2 mb-2">
                <input type="number" name="quantity[]" id="quantity_<?= $index + 1 ?>" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="0.00" value="<?= esc($item->quantity) ?? '1' ?>" required>
                </div> 


                <div class="col-md-1 mb-2">
                    <span name="remove" id="<?= $index + 1 ?>" class="text-danger remove" onclick="this.closest('.row').remove();"><span class="fas fa-trash-alt"></span></span>

                </div>

                </div>


                    </span>

                <?php endforeach; ?>
                <?php else: ?>
                <div class="row tr_input">
                <div class="col-md-3 mb-2">

                <select class="form-select" name="itemid[1]" id="itemid_1">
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
                <select class="form-select" name="sourcelocationid[1]" id="sourcelocationid_1">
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

                <select class="form-select" name="destinationlocationid[1]" id="destinationlocationid_1">
                    <option value="0" disabled selected><?= lang('Inventory.labelSelectDestinationLocation') ?></option>
                    <?php if (!empty($locations)): ?>
                        <?php foreach ($locations as $location): ?>
                        <option value="<?= $location->id ?>">
                            <?= esc($location->name) ?> - <?= esc($location->zone_identifier) ?>
                        </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select> 
                </div>    

                <div class="col-md-2 mb-2">
                <input type="number" name="quantity[1]" id="quantity_1" step="0.01" min="0.01" class="form-control form-control-sm" placeholder="0.00" required>
                </div> 


                <div class="col-md-1 mb-2"></div>
                </div>

                <input type="hidden" name="next_item_index" id="next_item_index" value="2">

                <?php endif; ?>

                </div>                

                <div class="mt-3 text-center">
                <button
                type="button"
                class="d-inline-flex align-items-center btn btn-light text-decoration-none px-4 rounded-pill"
                hx-post="<?= $adminLink . 'add-item-row' ?>"
                hx-target="#stv-items-container"
                hx-boost="true"
                hx-swap="beforeend"
                hx-include="#next_item_index"
                >
                <span class="fas fa-plus me-2"></span><?= lang('Inventory.labelAddItem') ?>
                </button>
                </div>

                <x-button-container>
                <x-button><?= lang('Inventory.save') ?></x-button>
                <a href="<?= $backLink ?>" class="btn btn-light btn-lg text-decoration-none px-4 rounded-pill"><?= lang('Inventory.cancel') ?></a>
                </x-button-container>

                </x-admin-box>

                </form>


<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<?php
$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
?>


<script>
flatpickr("#transfer_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });
</script>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });

</script>



<?php $this->endSection() ?>