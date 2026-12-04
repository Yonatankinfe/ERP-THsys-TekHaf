<div class="modal fade" id="reject-inspection-modal" tabindex="-1" aria-labelledby="reject-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/reject')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="reject-inspection-title">Reject inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="decision-reason">Reason for rejection</label><textarea class="form-control" id="decision-reason" name="decision_reason" rows="4" minlength="10" required><?= esc(old('decision_reason', '')) ?></textarea><div class="form-text">Enter at least 10 characters.</div></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Reject inspection</button></div>
    </form></div></div>
</div>
