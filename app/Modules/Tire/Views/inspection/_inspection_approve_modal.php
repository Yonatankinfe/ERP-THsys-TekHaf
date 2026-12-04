<div class="modal fade" id="approve-inspection-modal" tabindex="-1" aria-labelledby="approve-inspection-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspection-requests/' . $hash . '/approve')) ?>">
            <?= csrf_field() ?>
            <div class="modal-header"><h2 class="modal-title fs-5" id="approve-inspection-title">Approve inspection</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="physical_visit_confirmed" value="1" id="physical-visit-confirmed" required><label class="form-check-label" for="physical-visit-confirmed">I physically visited the vehicle and confirmed the condition</label></div>
                <label class="form-label" for="authorized-source">Authorised source</label>
                <select class="form-select mb-3" name="authorized_source" id="authorized-source" required>
                    <option value="">Select source</option>
                    <?php foreach (['NEW', 'RETREAD', 'INVENTORY', 'ROTATE', 'CANNIBALIZE', 'REPAIR', 'PURCHASE'] as $source): ?>
                        <?php if ($source === 'RETREAD' && strtolower((string) $inspection->asset_type) !== 'trailer') continue; ?>
                        <?php if ($source === 'ROTATE' && (int) $inspection->rotation_eligible !== 1) continue; ?>
                        <option value="<?= esc($source) ?>"><?= esc($source) ?></option>
                    <?php endforeach ?>
                </select>
                <div class="row g-3 mb-3" id="rotation-target" hidden>
                    <div class="col-md-6"><label class="form-label" for="target-vehicle">Trailer</label><select class="form-select" name="target_vehicle_id" id="target-vehicle"><option value="">Select trailer</option><?php foreach ($trailerVehicles as $trailer): ?><option value="<?= (int) $trailer->id ?>"><?= esc($trailer->plate_number) ?></option><?php endforeach ?></select></div>
                    <div class="col-md-6"><label class="form-label" for="target-position">Trailer position</label><select class="form-select" name="target_position_id" id="target-position"><option value="">Select position</option><?php foreach ($trailerPositions as $position): ?><option value="<?= (int) $position->id ?>"><?= esc($position->position_code) ?></option><?php endforeach ?></select></div>
                </div>
                <div class="alert alert-warning py-2" id="transport-head-note" hidden>Cannibalization requires Transport Head approval before any cross-vehicle tire move.</div>
                <label class="form-label" for="decision-note">Decision note <span class="text-muted">(optional)</span></label>
                <textarea class="form-control" id="decision-note" name="decision_note" rows="3" placeholder="Add a short decision note"><?= esc(old('decision_note', '')) ?></textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success">Approve inspection</button></div>
        </form>
    </div></div>
</div>
