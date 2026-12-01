<?php
$this->extend('master');
$requestHash = rawurlencode((string) $request->hash_id);
$status = strtoupper((string) $request->status);
$isPending = $status === 'PENDING_FINAL_APPROVAL';
$currentKm = $request->inspection_odometer ?? $request->current_odometer ?? '';
$previousKm = $request->current_odometer ?? '';
$this->section('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css">
<style>
.ta-page{--ta-ink:#17344d;--ta-muted:#6b8093;--ta-line:#e1e9ef;--ta-soft:#f5f8fb;color:var(--ta-ink);max-width:1500px;margin:auto}.ta-top{display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem}.ta-back{color:#58738b;text-decoration:none;font-weight:650}.ta-hero{padding:1.4rem 1.6rem;border:1px solid #dce7ef;border-radius:17px;background:linear-gradient(120deg,#fff 25%,#eef6fb);margin-bottom:1rem}.ta-eyebrow{font-size:.72rem;font-weight:800;letter-spacing:.1em;color:#56718a;text-transform:uppercase}.ta-title{font-size:1.5rem;font-weight:780;margin:.2rem 0}.ta-lead{margin:0;color:var(--ta-muted)}.ta-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(330px,.8fr);gap:1rem}.ta-card{border:1px solid var(--ta-line);border-radius:15px;background:#fff;overflow:hidden}.ta-card-head{padding:1rem 1.2rem;border-bottom:1px solid var(--ta-line);display:flex;align-items:center;gap:.8rem}.ta-card-icon{width:2.4rem;height:2.4rem;border-radius:11px;background:#eaf3f8;color:#276c8f;display:grid;place-items:center}.ta-card-head h2{font-size:1rem;font-weight:750;margin:0}.ta-card-head p{font-size:.82rem;color:var(--ta-muted);margin:.15rem 0 0}.ta-card-body{padding:1.2rem}.ta-snapshot{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.8rem}.ta-stat{border:1px solid var(--ta-line);border-radius:12px;padding:.8rem;background:#fff}.ta-stat span{display:block;color:var(--ta-muted);font-size:.75rem}.ta-stat strong{display:block;font-size:.98rem;margin-top:.2rem}.ta-safety{border-left:4px solid #cf4337;background:#fff4f2;border-radius:10px;padding:.8rem 1rem;color:#893329}.ta-safe{border-left:4px solid #2f8d5e;background:#f1faf5;border-radius:10px;padding:.8rem 1rem;color:#246442}.ta-section-label{font-size:.76rem;text-transform:uppercase;letter-spacing:.07em;font-weight:800;color:#5a7389;margin:1.2rem 0 .65rem}.ta-confirm{display:flex;gap:.65rem;align-items:flex-start;border:1px solid var(--ta-line);border-radius:11px;padding:.8rem .9rem;margin-bottom:.6rem}.ta-confirm input{margin-top:.25rem}.ta-confirm strong{display:block;font-size:.9rem}.ta-confirm small{color:var(--ta-muted)}.ta-field{margin-bottom:.85rem}.ta-field label{font-size:.83rem;font-weight:680;margin-bottom:.35rem}.ta-help{font-size:.76rem;color:var(--ta-muted);margin-top:.3rem}.ta-actions{display:flex;gap:.6rem;flex-wrap:wrap;border-top:1px solid var(--ta-line);padding-top:1rem;margin-top:1rem}.ta-reject{border:1px solid #f0d5d2;background:#fff9f8}.ta-hidden{display:none!important}.ta-history{color:var(--ta-muted);font-size:.88rem}.ta-history strong{color:var(--ta-ink)}@media(max-width:900px){.ta-grid{grid-template-columns:1fr}.ta-snapshot{grid-template-columns:1fr 1fr}}@media(max-width:580px){.ta-top{align-items:flex-start;flex-direction:column}.ta-snapshot{grid-template-columns:1fr}}
.ta-page .ts-wrapper{width:100%}.ta-page .ts-wrapper.single .ts-control{min-height:38px;padding:.45rem .75rem;border:1px solid #dfe5eb;border-radius:9px;background:#fff;color:#495969;box-shadow:none;font-size:.83rem}.ta-page .ts-wrapper.focus .ts-control{border-color:#86b7fe;box-shadow:0 0 0 .2rem rgba(13,110,253,.12)}.ta-final-approval-dropdown{z-index:2000!important;overflow:hidden;border-color:#d9e3eb!important;border-radius:10px!important;box-shadow:0 10px 28px rgba(20,45,65,.16)!important;font-size:.85rem}.ta-final-approval-dropdown .option{padding:.55rem .75rem}.ta-final-approval-dropdown .active{background:#eef5fb!important;color:#244f70!important}
</style>
<?php $this->endSection(); $this->section('main'); ?>
<main class="container-fluid ta-page py-3">
    <div class="ta-top"><a class="ta-back" href="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals')) ?>"><i class="fas fa-arrow-left me-2" aria-hidden="true"></i>Final approval queue</a><span class="badge <?= (int) ($request->safety_fail ?? 0) === 1 ? 'text-bg-danger' : 'text-bg-warning' ?>"><?= (int) ($request->safety_fail ?? 0) === 1 ? 'Safety failure' : 'Final review' ?></span></div>
    <header class="ta-hero"><div class="ta-eyebrow">Final authority review · <?= esc($request->request_number) ?></div><h1 class="ta-title">Approve the source and work order</h1><p class="ta-lead">Check both confirmations, review the tire history and record the authorized replacement path. Approval will enable workshop execution.</p></header>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success" role="status"><?= esc($message) ?></div><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>

    <div class="ta-grid">
        <section class="ta-card" aria-labelledby="ta-review-title">
            <div class="ta-card-head"><span class="ta-card-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span><div><h2 id="ta-review-title">Inspection and tire history</h2><p>Forwarded by <?= esc($request->forwarded_by_name ?? 'Garage Head') ?> · <?= esc($request->forwarded_at ?? 'date unavailable') ?></p></div></div>
            <div class="ta-card-body">
                <div class="ta-snapshot">
                    <div class="ta-stat"><span>Vehicle</span><strong><?= esc($request->plate_number ?? '—') ?> · <?= esc(ucwords(str_replace('_', ' ', (string) ($request->vehicle_type ?? 'vehicle')))) ?></strong></div>
                    <div class="ta-stat"><span>Position</span><strong><?= esc($request->position_code ?? '—') ?></strong></div>
                    <div class="ta-stat"><span>Fitted tire</span><strong><?= esc($request->serial_no ?? 'Empty position') ?></strong></div>
                    <div class="ta-stat"><span>Inspection finding</span><strong><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) ($request->inspector_finding ?? '—'))))) ?></strong></div>
                    <div class="ta-stat"><span>Recommendation</span><strong><?= esc(ucwords(strtolower(str_replace('_', ' ', (string) ($request->system_recommendation ?? '—'))))) ?></strong></div>
                    <div class="ta-stat"><span>Inspection reading</span><strong><?= $request->inspection_odometer !== null ? esc(number_format((float) $request->inspection_odometer, 2)) . ' km' : '—' ?></strong></div>
                </div>
                <div class="mt-3 <?= (int) ($request->safety_fail ?? 0) === 1 ? 'ta-safety' : 'ta-safe' ?>">
                    <strong><i class="fas <?= (int) ($request->safety_fail ?? 0) === 1 ? 'fa-triangle-exclamation' : 'fa-circle-check' ?> me-2" aria-hidden="true"></i><?= (int) ($request->safety_fail ?? 0) === 1 ? 'Safety failure recorded' : 'No safety failure recorded' ?></strong>
                    <div class="small mt-1">Physical check: <?= ! empty($request->garage_visit_confirmed) ? 'Garage Head confirmed' : 'not confirmed' ?> · inspection <?= esc($request->inspection_date ?? '—') ?></div>
                </div>
                <div class="ta-section-label">Complaint, findings and evidence</div>
                <div class="ta-snapshot">
                    <div class="ta-stat"><span>Driver complaint</span><strong><?= esc($request->reason ?? 'No complaint recorded') ?></strong></div>
                    <div class="ta-stat"><span>Inspector notes</span><strong><?= esc($inspection?->technical_notes ?: 'No additional notes') ?></strong></div>
                    <div class="ta-stat"><span>Measured pressure</span><strong><?= $inspection?->pressure_bar !== null ? esc(number_format((float) $inspection->pressure_bar, 2)) . ' bar' : '—' ?></strong></div>
                    <div class="ta-stat"><span>Measured tread</span><strong><?= $inspection?->tread_depth_mm !== null ? esc(number_format((float) $inspection->tread_depth_mm, 2)) . ' mm' : '—' ?></strong></div>
                    <div class="ta-stat"><span>Override reason</span><strong><?= esc($inspection?->override_reason ?: 'No override recorded') ?></strong></div>
                    <div class="ta-stat"><span>Garage verification note</span><strong><?= esc($request->verification_note ?: 'No note recorded') ?></strong></div>
                </div>
                <?php if (! empty($inspection?->photos)): ?><div class="d-flex flex-wrap gap-2 mt-3" aria-label="Inspection photos">
                    <?php foreach ($inspection->photos as $photo): ?><a href="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/photo/' . (int) $photo->id)) ?>" target="_blank" rel="noopener" aria-label="Open inspection photo"><img src="<?= esc(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/photo/' . (int) $photo->id)) ?>" alt="Inspection evidence" loading="lazy" style="width:7rem;height:5rem;object-fit:cover;border:1px solid #e1e9ef;border-radius:9px"></a><?php endforeach ?>
                </div><?php else: ?><p class="ta-help mt-2 mb-0">No inspection photos were attached.</p><?php endif ?>
                <div class="ta-section-label">History reviewed</div>
                <div class="ta-snapshot">
                    <div class="ta-stat"><span>Distance on current tire</span><strong><?= $request->snapshot_tire_segment_km !== null ? esc(number_format((float) $request->snapshot_tire_segment_km, 2)) . ' km' : '—' ?></strong></div>
                    <div class="ta-stat"><span>Total tire life</span><strong><?= $request->snapshot_total_km !== null ? esc(number_format((float) $request->snapshot_total_km, 2)) . ' km' : '—' ?></strong></div>
                    <div class="ta-stat"><span>Repair cost recorded</span><strong><?= $request->snapshot_repair_cost !== null ? esc(number_format((float) $request->snapshot_repair_cost, 2)) : 'No matching tire maintenance rows' ?></strong></div>
                    <div class="ta-stat"><span>Installed since</span><strong><?= esc($request->snapshot_installed_date ?? '—') ?></strong></div>
                    <div class="ta-stat"><span>Frozen pressure / tread policy</span><strong><?= $inspection?->policy_pressure_standard !== null ? esc(number_format((float) $inspection->policy_pressure_standard, 2)) . ' bar · ' : '— · ' ?><?= $inspection?->policy_min_tread !== null ? esc(number_format((float) $inspection->policy_min_tread, 2)) . ' mm' : '—' ?></strong></div>
                    <div class="ta-stat"><span>Frozen life limit / effective date</span><strong><?= $inspection?->policy_total_life_km !== null ? esc(number_format((float) $inspection->policy_total_life_km)) . ' km' : '—' ?> · <?= esc($inspection?->policy_effective_date ?? '—') ?></strong></div>
                </div>
                <p class="ta-history mt-3 mb-0">Repair cost is the recorded tire and vehicle maintenance amount available in the inspection snapshot. Review the full tire history and service records before confirming.</p>
            </div>
        </section>

        <div>
            <?php if ($canApprove && $isPending): ?>
            <section class="ta-card mb-3" aria-labelledby="ta-approval-title">
                <div class="ta-card-head"><span class="ta-card-icon"><i class="fas fa-stamp" aria-hidden="true"></i></span><div><h2 id="ta-approval-title">Final decision</h2><p>Both confirmations and a linked work order are required.</p></div></div>
                <div class="ta-card-body">
                    <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals/' . $requestHash . '/approve')) ?>" id="ta-approval-form">
                        <?= csrf_field() ?>
                        <label class="ta-confirm"><input type="checkbox" name="final_history_reviewed" value="1" required><span><strong>Tire history reviewed</strong><small>I reviewed the tire life, maintenance and inspection history before deciding.</small></span></label>

                        <div class="ta-section-label">Authorized source</div>
                        <div class="ta-field"><label for="ta-source">Tire source <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-source" name="authorized_source" required>
                                <option value="">Select an authorized source</option>
                                <?php foreach (['NEW' => 'New tire', 'RETREAD' => 'Retread', 'INVENTORY' => 'Existing inventory', 'ROTATE' => 'Rotate to trailer', 'CANNIBALIZE' => 'Cannibalize from another vehicle', 'REPAIR' => 'Repair current tire', 'PURCHASE' => 'Purchase required'] as $value => $label): ?>
                                    <?php if ($value === 'RETREAD' && strtolower((string) $request->vehicle_type) !== 'trailer'): continue; endif ?>
                                    <?php if ($value === 'ROTATE' && (int) ($request->rotation_eligible ?? 0) !== 1): continue; endif ?>
                                    <option value="<?= esc($value) ?>" <?= old('authorized_source') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="ta-field ta-source-tire ta-hidden"><label for="ta-tire">Available tire <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-tire" name="selected_new_tire_id">
                                <option value="">Select from active inventory</option>
                                <?php foreach ($availableTires as $tire): ?><option value="<?= (int) $tire->id ?>" data-condition="<?= esc(strtoupper((string) $tire->condition_status)) ?>" <?= (string) old('selected_new_tire_id') === (string) $tire->id ? 'selected' : '' ?>><?= esc($tire->serial_no) ?> · <?= esc($tire->condition_status) ?> · <?= esc($tire->lifecycle_status) ?></option><?php endforeach ?>
                            </select>
                        </div>
                        <div class="ta-field ta-donor-tire ta-hidden"><label for="ta-donor">Donor tire <span class="text-danger">*</span></label>
                            <select class="form-select" id="ta-donor" name="selected_new_tire_id">
                                <option value="">Select an assigned tire</option>
                                <?php foreach ($cannibalizableTires as $tire): if ((int) $tire->id === (int) ($request->tire_id ?? 0)) continue; ?><option value="<?= (int) $tire->id ?>" <?= (string) old('selected_new_tire_id') === (string) $tire->id ? 'selected' : '' ?>><?= esc($tire->serial_no) ?> · <?= esc($tire->plate_number ?? 'Vehicle') ?> / <?= esc($tire->position_code ?? 'Position') ?> · <?= esc($tire->condition_status) ?></option><?php endforeach ?>
                            </select>
                            <div class="ta-help">The donor vehicle, position, odometer and reason will be saved with the approval.</div>
                        </div>
                        <div class="ta-field ta-cannibalize ta-hidden"><label for="ta-cannibalize-reason">Why did the donor vehicle stop? <span class="text-danger">*</span></label><textarea class="form-control" id="ta-cannibalize-reason" name="reason_source_stopped" rows="2" minlength="10"><?= esc(old('reason_source_stopped', old('cannibalization_reason'))) ?></textarea><div class="ta-help">Record at least 10 characters for the Form 24 transfer record.</div></div>
                        <div class="ta-field ta-cannibalize ta-hidden"><label for="ta-source-odo">Donor vehicle odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-source-odo" type="number" min="0" step="0.01" name="source_odometer" value="<?= esc(old('source_odometer')) ?>"></div>
                        <div class="row g-2 ta-cannibalize ta-hidden">
                            <div class="col-md-6 ta-field"><label for="ta-donor-condition">Donor tire condition after removal <span class="text-danger">*</span></label><select class="form-select" id="ta-donor-condition" name="cannibal_condition_after_removal"><option value="">Select condition</option><?php foreach (['NEW', 'USED_USABLE', 'REPAIRABLE', 'SCRAP'] as $condition): ?><option value="<?= esc($condition) ?>" <?= old('cannibal_condition_after_removal') === $condition ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $condition)) ?></option><?php endforeach ?></select></div>
                            <div class="col-md-6 ta-field"><label for="ta-return-date">Expected return date <span class="text-danger">*</span></label><input class="form-control" id="ta-return-date" type="date" name="expected_return_date" value="<?= esc(old('expected_return_date')) ?>"></div>
                            <div class="col-md-6 ta-field"><label for="ta-part-price">New-part price <span class="text-danger">*</span></label><input class="form-control" id="ta-part-price" type="number" min="0" step="0.01" name="new_part_price" value="<?= esc(old('new_part_price')) ?>"><div class="ta-help">Use 0 if there is no charge.</div></div>
                            <div class="col-md-6 ta-field"><label>Target vehicle and position</label><div class="form-control bg-light" aria-readonly="true"><?= esc($request->plate_number ?? 'Vehicle') ?> · <?= esc($request->position_code ?? 'Position') ?></div></div>
                        </div>
                        <div class="ta-rotation ta-hidden">
                            <div class="ta-field"><label for="ta-target-vehicle">Trailer <span class="text-danger">*</span></label><select class="form-select" id="ta-target-vehicle" name="target_vehicle_id"><option value="">Select a trailer</option><?php foreach ($trailers as $trailer): ?><option value="<?= (int) $trailer->id ?>" <?= (string) old('target_vehicle_id') === (string) $trailer->id ? 'selected' : '' ?>><?= esc($trailer->plate_number) ?> · <?= esc(trim(($trailer->brand ?? '') . ' ' . ($trailer->model ?? ''))) ?></option><?php endforeach ?></select></div>
                            <div class="ta-field"><label for="ta-target-position">Trailer position <span class="text-danger">*</span></label><select class="form-select" id="ta-target-position" name="target_position_id"><option value="">Select a trailer position</option><?php foreach ($trailerPositions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) old('target_position_id') === (string) $position->id ? 'selected' : '' ?>><?= esc($position->position_code) ?> · <?= esc($position->side ?? 'spare') ?></option><?php endforeach ?></select></div>
                        </div>

                        <div class="ta-section-label">Work order and odometer</div>
                        <div class="ta-new-wo">
                            <div class="ta-field"><label for="ta-mechanic">Assigned mechanic <span class="text-danger">*</span></label><select class="form-select" id="ta-mechanic" name="assigned_mechanic_id" data-tom-select-placeholder="Search mechanics" required><option value=""><?= empty($mechanics) ? 'No active or probationary employees available' : 'Select a mechanic' ?></option><?php foreach ($mechanics as $mechanic): ?><option value="<?= (int) $mechanic->id ?>" <?= (string) old('assigned_mechanic_id') === (string) $mechanic->id ? 'selected' : '' ?>><?= esc(trim(($mechanic->employee_name ?: '') . ' · ' . ($mechanic->employee_code ?? ''))) ?></option><?php endforeach ?></select></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6 ta-field"><label for="ta-previous">Previous odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-previous" type="number" min="0" step="0.01" name="previous_odometer" value="<?= esc(old('previous_odometer', $previousKm)) ?>" required></div>
                            <div class="col-6 ta-field"><label for="ta-current">Current odometer (km) <span class="text-danger">*</span></label><input class="form-control" id="ta-current" type="number" min="0" step="0.01" name="current_odometer" value="<?= esc(old('current_odometer', $currentKm)) ?>" required></div>
                        </div>
                        <div class="ta-field"><label for="ta-note">Approval note</label><textarea class="form-control" id="ta-note" name="decision_note" rows="2"><?= esc(old('decision_note')) ?></textarea></div>
                        <div class="ta-actions"><button class="btn btn-success rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#ta-approve-confirm-modal">Approve</button></div>
                    </form>
                </div>
            </section>
            <?php endif ?>

            <?php if ($canReject && $isPending): ?>
            <section class="ta-card ta-reject mb-3" aria-labelledby="ta-reject-title">
                <div class="ta-card-head"><span class="ta-card-icon text-danger bg-danger-subtle"><i class="fas fa-ban" aria-hidden="true"></i></span><div><h2 id="ta-reject-title">Reject request</h2><p>A rejection comment is required and will be saved in the request history.</p></div></div>
                <div class="ta-card-body"><button class="btn btn-outline-danger rounded-pill px-4" type="button" data-bs-toggle="modal" data-bs-target="#ta-final-reject-modal">Reject request</button></div>
            </section>
            <?php endif ?>

            <?php if ($status === 'APPROVED' && $canExecute): ?><a class="btn btn-success w-100 mb-3" href="<?= esc(site_url(ADMIN_AREA . '/tires/executions/' . $requestHash)) ?>"><i class="fas fa-screwdriver-wrench me-2" aria-hidden="true"></i>Open workshop execution</a><?php endif ?>
            <?php if (! $isPending): ?><div class="alert alert-secondary">This request is no longer waiting for final approval. Current status: <strong><?= esc(str_replace('_', ' ', $status)) ?></strong>.</div><?php endif ?>
        </div>
    </div>
</main>
<?php if ($canApprove && $isPending): ?>
<?= view('App\\Modules\\Tire\\Views\\approval\\_final_approval_confirmation_modal') ?>
<?php endif ?>
<?php if ($canReject && $isPending): ?>
<?= view('App\\Modules\\Tire\\Views\\approval\\_final_rejection_modal', ['requestHash' => $requestHash]) ?>
<?php endif ?>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
(() => {
    const source = document.getElementById('ta-source');
    if (!source) return;
    const available = document.querySelector('.ta-source-tire');
    const donor = document.querySelector('.ta-donor-tire');
    const canibal = document.querySelectorAll('.ta-cannibalize');
    const rotation = document.querySelector('.ta-rotation');
    const availableSelect = document.getElementById('ta-tire');
    const donorSelect = document.getElementById('ta-donor');
    const targetVehicle = document.getElementById('ta-target-vehicle');
    const targetPosition = document.getElementById('ta-target-position');
    const canibalReason = document.getElementById('ta-cannibalize-reason');
    const sourceOdo = document.getElementById('ta-source-odo');
    const donorCondition = document.getElementById('ta-donor-condition');
    const returnDate = document.getElementById('ta-return-date');
    const partPrice = document.getElementById('ta-part-price');
    const mechanic = document.getElementById('ta-mechanic');
    if (mechanic && window.TomSelect && !mechanic.tomselect) {
        const mechanicOptions = Array.from(mechanic.options)
            .filter((option) => option.value !== '')
            .map((option) => ({value: option.value, text: option.textContent.trim()}));
        new TomSelect(mechanic, {
            create: false,
            allowEmptyOption: true,
            closeAfterSelect: true,
            dropdownParent: 'body',
            dropdownClass: 'ta-final-approval-dropdown',
            maxOptions: null,
            options: mechanicOptions,
            items: mechanic.value ? [mechanic.value] : [],
            placeholder: mechanic.dataset.tomSelectPlaceholder || 'Search mechanics',
            searchField: ['text'],
            onDropdownOpen: function () {
                this.dropdown.style.zIndex = '2000';
                this.positionDropdown();
            },
        });
    }
    const sync = () => {
        const value = source.value;
        available.classList.toggle('ta-hidden', !['NEW', 'RETREAD', 'INVENTORY'].includes(value));
        donor.classList.toggle('ta-hidden', value !== 'CANNIBALIZE');
        canibal.forEach((el) => el.classList.toggle('ta-hidden', value !== 'CANNIBALIZE'));
        rotation.classList.toggle('ta-hidden', value !== 'ROTATE');
        availableSelect.required = ['NEW', 'RETREAD', 'INVENTORY'].includes(value);
        donorSelect.required = value === 'CANNIBALIZE';
        availableSelect.disabled = !availableSelect.required;
        donorSelect.disabled = !donorSelect.required;
        canibalReason.required = sourceOdo.required = donorCondition.required = returnDate.required = partPrice.required = value === 'CANNIBALIZE';
        targetVehicle.required = targetPosition.required = value === 'ROTATE';
        targetVehicle.disabled = targetPosition.disabled = value !== 'ROTATE';
        mechanic.required = true;
    };
    source.addEventListener('change', sync);
    sync();
})();
document.getElementById('ta-approve-confirm-modal')?.addEventListener('show.bs.modal', (event) => {
    const form = document.getElementById('ta-approval-form');
    if (form && !form.reportValidity()) event.preventDefault();
});
document.getElementById('ta-approval-form')?.addEventListener('submit', () => {
    const button = document.querySelector('[data-approval-submit]');
    if (!button) return;
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Approving…';
});
</script>
<?php $this->endSection(); ?>
