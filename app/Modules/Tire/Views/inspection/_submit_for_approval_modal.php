<div class="modal fade ti-submit-approval-modal" id="submit-inspection-approval-modal" tabindex="-1" aria-labelledby="submit-inspection-approval-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="submit-inspection-approval-form" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <span class="ti-submit-approval-icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
                    <div class="flex-grow-1">
                        <span class="ti-submit-approval-eyebrow">Inspection review</span>
                        <h2 class="modal-title fs-5" id="submit-inspection-approval-title">Approve inspection</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <p class="mb-3">Are you sure you want to send this inspection for final approval?</p>
                    <div class="form-check rounded-3 border bg-light p-3 ps-5">
                        <input class="form-check-input" id="submit-inspection-physical-visit" type="checkbox" name="physical_visit_confirmed" value="1" required>
                        <label class="form-check-label" for="submit-inspection-physical-visit">I verified the tire and vehicle during a physical visit.</label>
                    </div>
                    <label class="form-label small mt-3 mb-1" for="submit-inspection-verification-note">Visit note <span class="text-muted">(optional)</span></label>
                    <input class="form-control" id="submit-inspection-verification-note" type="text" name="verification_note" maxlength="1000" placeholder="Add a note about the visit">
                    <small class="text-muted d-block mt-2">The Transport Head will review the inspection and the confirmed physical visit.</small>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-pill px-3">Send for final approval</button>
                </div>
            </form>
        </div>
    </div>
</div>
