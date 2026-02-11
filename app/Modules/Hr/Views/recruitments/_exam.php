<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
<?php
    // Allow controller to override title and form action so this modal can be reused for technical exams.
    $modalTitle = $modalTitle ?? 'Exam';
    $formAction = $formAction ?? ($adminLink . 'saveExamResult/' . esc($applicant['hash_id']) . '/' . esc($job->hash_id));
?>
<form id="examResultForm" method="post" action="<?= esc($formAction) ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rejectModalLabel"><?= esc($modalTitle) ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                        <label for="exam_date" class="">Date</label>
                        <input type="date" class="form-control" name="exam_date" id="exam_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="resultInput" class="">Result</label>
                        <input type="number" class="form-control" name="result" id="resultInput" step="0.01" min="0" max="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="remarkInput" class="">Remark</label>
                        <textarea class="form-control" name="remark" id="remarkInput" rows="3"></textarea>
                    </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill">Submit</button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
            </div>
    </form>
</div>

<script>
flatpickr("#exam_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>
    <script>
    function closeModal() {
        $('#modal').removeClass('show');
        $('#modal-backdrop').removeClass('show');
        $('#modals-container').html('');
    }
    </script>