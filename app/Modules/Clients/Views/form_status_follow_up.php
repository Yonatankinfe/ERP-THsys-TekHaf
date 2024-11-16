<script>
    $('#feedback_id').select2({
        dropdownParent: $('#modal')        
    });
</script>

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">

<div id="indicator" class="htmx-indicator text-center">
<span class="badge badge-warning">Processing...</span>
</div>

<div id="hx_response"></div>

<div class="customer_item_interest_form" id="customer_item_interest_form">
<form id="frmSaveInterest" name="frmSaveInterest" hx-boost="false" method="post" action="" autocomplete="off" hx-include="closest .customer_item_interest_form" hx-post="<?= $adminLink . 'saveStatusFollowUp' ?>" hx-target="#hx_response" hx-swap="innerHTML" hx-disabled-elt="find input[type='submit']" class="needs-validation" novalidate>
<?= csrf_field() ?> 


<div class="modal-header border-0">
<h5 class="modal-title">New customer status follow-up - <?= esc(standardize_name($client->title)) ?></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
</div>


<div class="modal-body">

<?php if (! is_null($client->id)) : ?>
<input type="hidden" id="entity_type" name="entity_type" value="client">
<input type="hidden" id="entity_id" name="entity_id" value="<?= $client->id ?>">
<?php endif; ?>

<input type="hidden" readonly id="user_id" name="user_id" value="<?= old('user_id', $client->user_id ?? auth()->id()) ?>">



<div class="mb-3">
    <label for="feedback_id" class="form-label">Predefined feedback</label>
    <select class="form-control" id="feedback_id" name="feedback_id" required style="width: 100%;">
        <option value="">Choose predefined feedback...</option>
     <?php foreach ($predefinedFeedbacks as $feedback) : ?>
        <option value="<?= $feedback->id ?>">
                    <?= $feedback->feedback_text ?>
                </option>
    <?php endforeach; ?>

    </select>
    <div class="invalid-feedback">Please select a predefined feedback.</div>

</div>


    <div class="row gy-3">

    <div class="col-md-6">

        <!-- Status -->
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="">Select status</option>
                    <option value="pending">Pending</option>
                    <option value="in_progress">In progress</option>
                    <option value="completed">Completed</option>
                    <option value="on_hold">On hold</option>
                    <option value="failed">Failed</option>
                </select>
                <div class="invalid-feedback">Please select a status.</div>
            </div>

    </div>



<div class="col-md-6">

                <!-- Priority -->
            <div class="mb-3">
                <label for="priority" class="form-label">Priority</label>
                <select class="form-select" id="priority" name="priority" required>
                    <option value="">Select priority</option>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
                <div class="invalid-feedback">Please select a priority level.</div>
            </div>

    </div>
    
    </div>



            <!-- Due Date -->
            <div class="mb-3">
                <label for="next_follow_up_date" class="form-label">Next follow-up date</label>
               
                <input type="text" class="form-control" id="next_follow_up_date" name="next_follow_up_date" placeholder="Next follw-up date" readonly required>
                <div class="invalid-feedback">Please enter a next follow-up date.</div>
            </div>
             <input type="hidden" class="form-control" id="follow_up_date" name="follow_up_date" value="<?= date('Y-m-d') ?>">


        <div class="mb-3">
        <label for="notes" class="form-label">Remarks</label>
        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Follow-up remarks"></textarea>
        </div>


</div>


<div class="modal-footer border-top-0">
<input type="submit" class="btn btn-primary" id="btnSave" name="btnSave" value="Save status">
<button type="button" class="btn btn-light" onclick="closeModal()">Close</button>

</div>
</form>
</div>

</div>
</div>
</div>


<script>
        // Bootstrap form validation
        (function () {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>


<script>

<?php
$nextFollowUpDate = date('Y-m-d', strtotime("+30 days"));
$today = date('Y-m-d', strtotime("today"));

?>

flatpickr("#next_follow_up_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $today ?>",
    maxDate: "<?= $nextFollowUpDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>