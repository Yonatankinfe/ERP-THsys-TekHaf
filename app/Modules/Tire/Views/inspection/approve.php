<?php
$this->extend('master');
$hash = rawurlencode((string) $inspection->hash_id);
$inventory = $inventory_tires ?? [];
?>
<?php $this->section('main') ?>
<div class="container-fluid py-3" id="approval-page" data-asset-type="<?= esc($inspection->asset_type) ?>" data-policy-days="<?= esc($inspection->policy_long_storage_days ?? 730) ?>">
    <a class="small text-decoration-none" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash)) ?>">← Inspection detail</a>
    <h1 class="h3 mt-2">Management approval</h1>
    <p class="text-muted">Review the full vehicle and tire history before authorizing a source. A physical visit is required under 12.17.</p>
    <?= view('App\\Modules\\Tire\\Views\\inspection\\_evidence', ['inspection' => $inspection]) ?>
    <?php if ($inspection->long_storage_restriction === 'BLOCK_TRUCK'): ?><div class="alert alert-danger">This long-stored new tire cannot be fitted on a truck by any means.</div><?php elseif ($inspection->long_storage_restriction === 'WARN_TRAILER'): ?><div class="alert alert-warning">Long storage warning: this new tire may be fitted on a trailer only.</div><?php endif ?>
    <div class="card mb-3"><div class="card-body">
        <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/approve')) ?>" id="approval-form">
            <?= csrf_field() ?>
            <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="physical_visit_confirmed" value="1" id="physical_visit_confirmed" required><label class="form-check-label fw-semibold" for="physical_visit_confirmed">I physically visited the vehicle and confirmed the condition</label></div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="authorized_source">Authorised source</label><select class="form-select" name="authorized_source" id="authorized_source" required><option value="">Select source</option><?php foreach (['NEW','RETREAD','INVENTORY','ROTATE','CANNIBALIZE','REPAIR','PURCHASE'] as $source): ?><option value="<?= $source ?>" <?= $source === 'RETREAD' && $inspection->asset_type !== 'trailer' ? 'disabled' : '' ?> <?= $source === 'ROTATE' && (int) $inspection->rotation_eligible !== 1 ? 'disabled' : '' ?>><?= esc($source) ?></option><?php endforeach ?></select></div>
                <div class="col-md-8"><label class="form-label" for="decision_reason">Decision notes</label><textarea class="form-control" name="decision_reason" id="decision_reason" rows="2" placeholder="Reason and any source / target details"><?= esc(old('decision_reason', '')) ?></textarea></div>
            </div>
            <div class="row g-3 mt-1" id="tire-picker" hidden>
                <div class="col-md-6"><label class="form-label" for="selected_tire_id">Available tire serial</label><select class="form-select" name="selected_tire_id" id="selected_tire_id"><option value="">Select a tire</option><?php foreach ($inventory as $tire): ?><option value="<?= (int) $tire->id ?>" data-condition="<?= esc(strtoupper((string) $tire->condition_status)) ?>" data-storage="<?= esc($tire->long_storage_restriction ?? '') ?>"><?= esc($tire->serial_no . ' · ' . ($tire->brand_name ?? '') . ' · ' . ($tire->tire_size ?? '')) ?><?= ! empty($tire->long_storage_restriction) ? ' · ' . $tire->long_storage_restriction : '' ?></option><?php endforeach ?></select><div id="storage-warning" class="small mt-1" role="alert"></div></div>
                <div class="col-md-6" id="target-picker" hidden><label class="form-label" for="target_vehicle_id">Trailer target vehicle</label><select class="form-select" name="target_vehicle_id" id="target_vehicle_id"><option value="">Select trailer</option><?php foreach ($trailers as $trailer): ?><option value="<?= (int) $trailer->id ?>" data-plate="<?= esc($trailer->plate_number) ?>"><?= esc($trailer->plate_number) ?> · <?= esc($trailer->current_odometer ?? 'Unknown') ?> km</option><?php endforeach ?></select></div>
                <div class="col-md-6" id="target-position-picker" hidden><label class="form-label" for="target_position_id">Trailer position</label><select class="form-select" name="target_position_id" id="target_position_id"><option value="">Select position</option><?php foreach ($trailer_positions as $position): ?><option value="<?= (int) $position->id ?>"><?= esc($position->position_code) ?></option><?php endforeach ?></select></div>
            </div>
            <div class="row g-3 mt-1" id="cannibalize-fields" hidden>
                <div class="col-12"><div class="alert alert-warning mb-0">Cannibalisation requires Transport Head approval and source / target plate and odometer details.</div></div>
                <div class="col-md-3"><label class="form-label">Source plate</label><input class="form-control" name="source_plate" placeholder="Source vehicle plate"></div>
                <div class="col-md-3"><label class="form-label">Source odometer (km)</label><input class="form-control" type="number" min="0" step="0.01" name="source_km"></div>
                <div class="col-md-3"><label class="form-label">Target plate</label><input class="form-control" name="target_plate" placeholder="Target vehicle plate"></div>
                <div class="col-md-3"><label class="form-label">Target odometer (km)</label><input class="form-control" type="number" min="0" step="0.01" name="target_km"></div>
                <div class="col-12"><label class="form-check"><input class="form-check-input" type="checkbox" name="transport_head_approved" value="1"><span class="form-check-label">I approve this cannibalisation as Transport Head</span></label></div>
            </div>
            <hr class="my-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4"><label class="form-label" for="work_order_id">Existing work order ID</label><input class="form-control" type="number" min="1" name="work_order_id" id="work_order_id" placeholder="Enter an existing work order ID"></div>
                <div class="col-md-2 text-center text-muted">or</div>
                <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="create_work_order" value="1" id="create_work_order"><span class="form-check-label fw-semibold">Generate a tire work order now</span></label></div>
                <div class="col-md-4 create-wo" hidden><label class="form-label" for="assigned_mechanic_id">Assigned mechanic</label><select class="form-select" name="assigned_mechanic_id" id="assigned_mechanic_id"><option value="">Select mechanic</option><?php foreach ($mechanics as $mechanic): $name = trim((string) ($mechanic->first_name ?? '') . ' ' . (string) ($mechanic->last_name ?? '')) ?: ($mechanic->username ?? ''); ?><option value="<?= (int) $mechanic->id ?>"><?= esc($name . ' · ' . $mechanic->employee_code) ?></option><?php endforeach ?></select></div>
                <div class="col-md-4 create-wo" hidden><label class="form-label" for="garage_section">Garage section</label><input class="form-control" name="garage_section" id="garage_section" placeholder="e.g. Tire bay"></div>
            </div>
            <div class="d-flex gap-2 mt-4"><button class="btn btn-success">Approve and link work order</button><a class="btn btn-outline-secondary" href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash)) ?>">Cancel</a></div>
        </form>
        <form class="mt-4 pt-3 border-top" method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . $hash . '/reject')) ?>">
            <?= csrf_field() ?><label class="form-label" for="decision-reject">Reject decision</label><div class="input-group"><input class="form-control" id="decision-reject" name="decision_reason" required minlength="3" placeholder="Rejection reason"><button class="btn btn-outline-danger">Reject</button></div>
        </form>
    </div></div>
</div>
<script>
(() => {
    const form = document.getElementById('approval-form');
    const source = document.getElementById('authorized_source');
    const tirePicker = document.getElementById('tire-picker');
    const target = document.getElementById('target-picker');
    const targetPosition = document.getElementById('target-position-picker');
    const cannibalize = document.getElementById('cannibalize-fields');
    const createWorkOrder = document.getElementById('create_work_order');
    const existingWorkOrder = document.getElementById('work_order_id');
    const storageWarning = document.getElementById('storage-warning');
    const tireSelect = document.getElementById('selected_tire_id');
    const sync = () => {
        const value = source.value;
        tirePicker.hidden = !['INVENTORY','NEW'].includes(value);
        [...tireSelect.options].forEach(option => {
            if (!option.value) return;
            option.disabled = value === 'NEW' && option.dataset.condition !== 'NEW';
        });
        if (tireSelect.selectedOptions[0]?.disabled) tireSelect.value = '';
        target.hidden = value !== 'ROTATE';
        targetPosition.hidden = value !== 'ROTATE';
        cannibalize.hidden = value !== 'CANNIBALIZE';
        document.querySelectorAll('.create-wo').forEach(el => el.hidden = !createWorkOrder.checked);
        existingWorkOrder.disabled = createWorkOrder.checked;
        document.getElementById('assigned_mechanic_id').required = createWorkOrder.checked;
        document.getElementById('garage_section').required = createWorkOrder.checked;
        tireSelect.required = ['INVENTORY','NEW'].includes(value);
        document.getElementById('target_vehicle_id').required = value === 'ROTATE';
        document.getElementById('target_position_id').required = value === 'ROTATE';
        storageWarning.textContent = tireSelect.selectedOptions[0]?.dataset.storage === 'BLOCK_TRUCK' ? 'This long-stored new tire cannot be fitted on a truck.' : tireSelect.selectedOptions[0]?.dataset.storage === 'WARN_TRAILER' ? 'Long-storage warning: trailer fitment is permitted.' : '';
        storageWarning.className = storageWarning.textContent ? (tireSelect.selectedOptions[0]?.dataset.storage === 'BLOCK_TRUCK' ? 'small mt-1 text-danger fw-semibold' : 'small mt-1 text-warning fw-semibold') : 'small mt-1';
    };
    source.addEventListener('change', sync);
    createWorkOrder.addEventListener('change', sync);
    tireSelect.addEventListener('change', sync);
    sync();
    form.addEventListener('submit', event => {
        const selected = tireSelect.selectedOptions[0];
        if (['INVENTORY','NEW'].includes(source.value) && !tireSelect.value) { event.preventDefault(); alert('Select an available tire.'); }
        if (['NEW','INVENTORY'].includes(source.value) && selected?.dataset.storage === 'BLOCK_TRUCK') { event.preventDefault(); alert('This long-stored new tire cannot be fitted on a truck.'); }
    });
})();
</script>
<?php $this->endSection() ?>
