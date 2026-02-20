<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="examResultForm" method="post" action="<?= $adminLink . 'saveInterviewResult/' .esc($applicant['hash_id'].'/'.esc($job->hash_id)) ?>">  
          <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rejectModalLabel">Interview</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                        <label for="interview_date" class="">Date</label>
                        <input type="date" class="form-control" name="interview_date" id="interview_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="resultInput" class="">Result</label>
                        <input type="number" class="form-control" name="result" id="resultInput" step="0.01" min="0" max="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="resultInput" class="">Expected salary</label>
                        <input type="number" class="form-control" name="expected_salary" id="expected_salary"  required>
                    </div>

                    <div>
                        <ul class="nav nav-underline mb-3" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-normal" id="interviewer-tab" data-bs-toggle="tab" data-bs-target="#interviewer-tab-pane" type="button" role="tab" aria-controls="interviewer-tab-pane" aria-selected="false">
                                    Interviewer
                                </button>
                            </li>
                           <li class="nav-item" role="presentation">
                                <button class="nav-link  fw-normal" id="remark-tab" data-bs-toggle="tab" data-bs-target="#remark-tab-pane" type="button" role="tab" aria-controls="remark-tab-pane" aria-selected="true">
                                    Remarks
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            
                            <div class="tab-pane fade show active" id="interviewer-tab-pane" role="tabpanel" aria-labelledby="interviewer-tab" tabindex="0">
                            
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="" id="interviewerInput" name="interviewerInput" style="height: 120px"></textarea>
                            </div>

                            </div>

                            <div class="tab-pane fade" id="remark-tab-pane" role="tabpanel" aria-labelledby="remark-tab" tabindex="0">
                            
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="" id="remarkInput" name="remarkInput" style="height: 120px"></textarea>
                            </div>

                            </div>
                        </div>
                    </div>
                </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill">Submit</button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
            </div>
    </form>
</div>

<script>
flatpickr("#interview_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>