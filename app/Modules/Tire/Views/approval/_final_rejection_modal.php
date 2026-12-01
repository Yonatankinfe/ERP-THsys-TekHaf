<div class="modal fade" id="ta-final-reject-modal" tabindex="-1" aria-labelledby="ta-final-reject-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0 d-flex align-items-center gap-3">
                <i class="fas fa-ban fs-4 text-danger" aria-hidden="true"></i>
                <div class="flex-grow-1">
                    <small class="d-block text-uppercase text-muted fw-semibold">Final decision</small>
                    <h2 class="modal-title fs-5" id="ta-final-reject-title">Reject request</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals/' . $requestHash . '/reject')) ?>">
                <?= csrf_field() ?>
                <div class="modal-body pt-3">
                    <p>Are you sure you want to reject this request?</p>
                    <div class="mb-0">
                        <label class="form-label" for="ta-final-rejection-reason">Rejection comment <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="ta-final-rejection-reason" name="decision_reason" rows="4" minlength="10" maxlength="2000" placeholder="Explain why this request is being rejected" required><?= esc(old('decision_reason')) ?></textarea>
                        <div class="form-text">Enter at least 10 characters. The comment will be included in the request history.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-3">Confirm rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>
