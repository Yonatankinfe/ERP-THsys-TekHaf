<div class="modal fade" id="rework-inspection-modal" tabindex="-1" aria-labelledby="rework-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/return')) ?>">
        <?= csrf_field() ?><div class="modal-header"><h2 class="modal-title fs-5" id="rework-inspection-title">Return for rework</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label class="form-label" for="rework-note">What needs to be corrected?</label><textarea class="form-control" id="rework-note" name="rework_note" rows="4" required><?= esc(old('rework_note', '')) ?></textarea></div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-warning">Return for rework</button></div>
    </form></div></div>
</div>
