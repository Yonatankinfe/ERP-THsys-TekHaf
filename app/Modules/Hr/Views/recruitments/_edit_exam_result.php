<?php
// Assuming $application contains the exam result data
$examDate = isset($recruitments->date) ? date('Y-m-d', strtotime($recruitments->date)) : '';
$result   = isset($recruitments->result) ? $recruitments->result : '';
$remark   = isset($recruitments->remarks) ? $recruitments->remarks : '';
$type     = isset($recruitments->type) ? $recruitments->type : '';

// Allow controller to override title and form action so this modal can be reused for technical exams.
$modalTitle = $modalTitle ?? 'Exam';
$formAction = $formAction ?? ($adminLink . 'editExam/' . esc($applicant['hash_id']) . '/' . esc($job->hash_id));
?>

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
    <form id="examResultForm" method="post" action="<?= esc($formAction) ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rejectModalLabel"><?= esc($modalTitle) ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
                <div class="mb-3">
                        <label for="exam_date" class="">Date</label>
                        <input type="date" class="form-control" name="exam_date" id="exam_date" value="<?= esc($examDate) ?>" required>                  
                </div>

                    <div class="mb-3">
                        <label for="resultInput" class="">Result</label>
                         <input type="number" class="form-control" name="result" id="resultInput" step="0.01" min="0" max="100" value="<?= esc($result) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="remarkInput" class="">Remark</label>
                        <textarea class="form-control" name="remark" id="remarkInput" rows="3"><?= esc($remark) ?></textarea>                    
                    </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill">Submit</button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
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