<div class="modal fade tr-request-submit-modal" id="submit-tire-request-modal" tabindex="-1" aria-labelledby="submit-tire-request-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="submit-tire-request-form" method="post" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <span class="tr-request-submit-icon" aria-hidden="true"><i class="fas fa-paper-plane"></i></span>
                    <div class="flex-grow-1">
                        <span class="tr-request-submit-eyebrow">Tire request</span>
                        <h2 class="modal-title fs-5" id="submit-tire-request-title">Submit for inspection</h2>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="tr-request-submit-summary" role="group" aria-label="Request summary">
                        <div><span>Request</span><strong data-submit-request-detail="requestNumber">—</strong></div>
                        <div><span>Vehicle</span><strong data-submit-request-detail="vehicle">—</strong></div>
                        <div><span>Tire / position</span><strong data-submit-request-detail="tirePosition">—</strong></div>
                        <div><span>Priority</span><strong data-submit-request-detail="priority">—</strong></div>
                    </div>
                    <p class="mb-0">Submit this tire request for inspection?</p>
                    <small class="text-muted d-block mt-2">The request will be sent to the tire inspection team.</small>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-3"><i class="fas fa-paper-plane me-1" aria-hidden="true"></i> <span data-submit-request-label>Submit request</span></button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/_submit_request_modal_scripts.php'; ?>
