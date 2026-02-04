
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="interviewResultForm" method="post" action="<?= $adminLink . 'backToPendingApplicant/' .esc($job->hash_id).'/'.esc($applicant['hash_id'])?>">        
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="interviewModalLabel">Remove from Shortlist</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to remove this applicant from the shortlist?</p>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger rounded-pill">Yes, Remove</button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

