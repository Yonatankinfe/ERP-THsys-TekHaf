<div class="modal fade ta-approve-confirm-modal" id="ta-approve-confirm-modal" tabindex="-1" aria-labelledby="ta-approve-confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <span class="ta-card-icon text-success bg-success-subtle" aria-hidden="true"><i class="fas fa-check"></i></span>
                <div class="flex-grow-1">
                    <span class="ta-eyebrow">Final approval</span>
                    <h2 class="modal-title fs-5" id="ta-approve-confirm-title">Approve request</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <p class="mb-0">Are you sure you want to approve this tire request?</p>
                <small class="text-muted d-block mt-2">This records the final decision and links the selected work order.</small>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="ta-approval-form" class="btn btn-success rounded-pill px-3" data-approval-submit>Approve</button>
            </div>
        </div>
    </div>
</div>
