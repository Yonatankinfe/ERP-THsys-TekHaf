<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
    
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning"><?= lang('Clients.labelProcessing') ?></span>
</div>

<div id="hx_response"></div>

<div class="customer_item_interest_form" id="customer_item_interest_form">
<form id="frmSaveInterest" name="frmSaveInterest" hx-boost="false" method="post" action="" autocomplete="off" hx-include="closest .customer_item_interest_form" hx-post="<?= $adminLink . 'saveStatusFollowUp' ?>" hx-target="#hx_response" hx-swap="innerHTML" hx-disabled-elt="find input[type='submit']">
<?= csrf_field() ?> 

<div class="modal-header border-0">
<h5 class="modal-title"><?= lang('Clients.newCustomerStatusFollowUp') ?> - <?= esc(standardize_name($client->title)) ?></h5>
<button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>

<div class="modal-body">

<?php if (! is_null($client->id)) : ?>
<input type="hidden" id="entity_type" name="entity_type" value="client">
<input type="hidden" id="entity_id" name="entity_id" value="<?= $client->id ?>">
<?php endif; ?>

<input type="hidden" readonly id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">

<div class="mb-3">
    <label for="feedback_id" class="form-label required"><?= lang('Clients.predefinedFeedback') ?></label>
    <select class="form-control" id="feedback_id" name="feedback_id" required style="width: 100%;">
        <option value=""><?= lang('Clients.choosePredefinedFeedback') ?></option>
     <?php foreach ($predefinedFeedbacks as $feedback) : ?>
        <option value="<?= $feedback->id ?>">
                    <?= $feedback->feedback_text ?>
                </option>
    <?php endforeach; ?>

    </select>
    <div class="invalid-feedback"><?= lang('Clients.pleaseSelectPredefinedFeedback') ?></div>

</div>

<div class="row gy-3">

<div class="col-md-6">
<!-- Status -->
<div class="mb-3">
<label for="status" class="form-label"><?= lang('Clients.status') ?></label>
<select class="form-select" id="status" name="status" required>
<option value=""><?= lang('Clients.selectStatus') ?></option>
<option value="in_progress" selected><?= lang('Clients.statusInProgress') ?></option>
<option value="completed"><?= lang('Clients.statusCompleted') ?></option>
<option value="on_hold"><?= lang('Clients.statusOnHold') ?></option>
<option value="failed"><?= lang('Clients.statusFailed') ?></option>
</select>
</div>
</div>

<div class="col-md-6">
<!-- Priority -->
<div class="mb-3">
<label for="priority" class="form-label"><?= lang('Clients.priority') ?></label>
<select class="form-select" id="priority" name="priority" required>
<option value=""><?= lang('Clients.selectPriority') ?></option>
<option value="low"><?= lang('Clients.priorityLow') ?></option>
<option value="medium"><?= lang('Clients.priorityMedium') ?></option>
<option value="high"><?= lang('Clients.priorityHigh') ?></option>
</select>
</div>

</div>

</div>

<!-- Due Date -->
<div class="mb-3">
<label for="next_follow_up_date" class="form-label"><?= lang('Clients.nextFollowUpDate') ?></label>
<input type="text" class="form-control" id="next_follow_up_date" name="next_follow_up_date" placeholder="Next follw-up date" readonly required>
<div class="invalid-feedback"><?= lang('Clients.pleaseEnterNextFollowUpDate') ?></div>
</div>
<input type="hidden" class="form-control" id="follow_up_date" name="follow_up_date" value="<?= date('Y-m-d') ?>">

<div class="mb-3">
<label for="notes" class="form-label"><?= lang('Clients.labelRemarks') ?></label>
<textarea class="form-control" id="notes" name="notes" rows="3" placeholder="<?= lang('Clients.followUpRemarks') ?>"></textarea>
</div>

</div>

<div class="modal-footer border-top-0">
<input type="submit" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="<?= lang('Clients.saveStatus') ?>">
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
    const feedbackSelect = document.getElementById('feedback_id');
    if (feedbackSelect && !feedbackSelect.tomselect) {
        new TomSelect("#feedback_id", {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Choose predefined feedback...",
            dropdownParent: 'body'
        });
    }
    
    // Flatpickr initialization
    <?php
    $nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
    $today = date('Y-m-d', strtotime("today"));
    ?>
    
    flatpickr("#next_follow_up_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "<?= $today ?>",
        maxDate: "<?= $nextFollowUpDate ?>",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1 
        }
    });   
       

}, 50);
</script>