<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Clients.processing') ?></span>
</div>

<div id="hx_response"></div>

<div class="customer_item_interest_form" id="customer_item_interest_form">
<form id="frmSaveInterest" name="frmSaveInterest" hx-boost="false" method="post" action="" autocomplete="off" hx-include="closest .customer_item_interest_form" hx-post="<?= $adminLink . 'saveInterest' ?>" hx-target="#hx_response" hx-swap="innerHTML" hx-disabled-elt="find input[type='submit']">
<?= csrf_field() ?> 

<div class="modal-header border-0">
<h5 class="modal-title">New customer item interest - <?= esc(standardize_name($client->title)) ?></h5>
<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>

<div class="modal-body">

<?php if (! is_null($client->id)) : ?>
<input type="hidden" id="client_id" name="client_id" value="<?= $client->id ?>">
<?php endif; ?>

<input type="hidden" readonly id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">

<div class="mb-3">
    <label for="item_id" class="form-label required"><?= lang('Clients.labelItemCode') ?></label>
    <select class="form-control" id="item_id" name="item_id" required>
        <option value=""><?= lang('Clients.chooseItemCode') ?></option>
     <?php foreach ($items as $item) : ?>
        <option value="<?= $item->id ?>">
                    <?= $item->code ?> - <?= mb_strtoupper(mb_strtolower($item->title)) ?>
                </option>
    <?php endforeach; ?>
    </select>
</div>

<div class="row gy-3">

    <div class="col-md-6">
    <label for="quantity" class="form-label"><?= lang('Clients.labelQuantity') ?></label>  
    <select class="form-select" id="quantity" name="quantity" required>
    <option value=""><?= lang('Clients.selectQuantity') ?></option>
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    <option value="6">6</option>
    <option value="7">7</option>
    <option value="8">8</option>
    <option value="9">9</option>
    <option value="10">10</option>
    </select>    
    </div>

    <div class="col-md-6">
    <label for="interest_level" class="form-label"><?= lang('Clients.labelInterestLevel') ?></label>

    <select class="form-select" id="interest_level" name="interest_level" required>
        <option value="" selected disabled><?= lang('Clients.selectInterestLevel') ?></option>
        <?php foreach ($interestLevels as $code => $name): ?>
            <option value="<?= esc($code) ?>">
                <?= esc($name) ?>
            </option>
        <?php endforeach; ?>
    </select>
    </div>    

    </div>            
<br/>
<div class="mb-3">
<label for="notes" class="form-label"><?= lang('Clients.labelRemarks') ?></label>
<textarea class="form-control" id="notes" name="notes" rows="3" placeholder="<?= lang('Clients.labelRemarks') ?>"></textarea>
</div>
</div>

<div class="modal-footer border-top-0">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="<?= lang('Clients.saveInterest') ?>">
<button type="button" class="btn btn-light px-4 rounded-pill" onclick="closeModal()"><?= lang('Clients.close') ?></button>

</div>
</form>
</div>

</div>
</div>
</div>

<script>
// Wait a tiny bit for DOM to settle after HTMX swap
setTimeout(function() {
    // TomSelect initialization
    const feedbackSelect = document.getElementById('item_id');
    if (feedbackSelect && !feedbackSelect.tomselect) {
        new TomSelect("#item_id", {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Choose item code...",
            dropdownParent: 'body'
        });
    }
    
}, 50);
</script>