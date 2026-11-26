<?php
$this->extend('master');
$hash = rawurlencode((string) $request->hash_id);
$source = strtoupper((string) ($request->authorized_source ?? ''));
$isApproved = strtoupper((string) $request->status) === 'APPROVED' && $source !== 'PURCHASE';
$isRepair = $source === 'REPAIR';
$active = $request->active_assignment;
$selectedTire = $request->selected_new_tire ?? null;
$targetPlate = $request->target_plate ?? $request->plate_number ?? '—';
$targetPosition = $request->target_position_code ?? $request->position_code ?? '—';
$selectedDriverId = $drivers['selected']['id'] ?? null;
$this->section('styles'); ?>
<style>
.tx-page{--tx-ink:#18344d;--tx-muted:#6c8093;--tx-line:#e1e9ef;--tx-soft:#f5f8fb;color:var(--tx-ink);max-width:1280px;margin:auto}.tx-top{margin-bottom:1rem}.tx-back{color:#58738b;text-decoration:none;font-weight:650}.tx-hero{padding:1.4rem 1.6rem;border:1px solid #dce7ef;border-radius:17px;background:linear-gradient(120deg,#fff 24%,#edf7f3);margin:1rem 0}.tx-eyebrow{font-size:.72rem;font-weight:800;letter-spacing:.1em;color:#56718a;text-transform:uppercase}.tx-title{font-size:1.5rem;font-weight:780;margin:.2rem 0}.tx-lead{color:var(--tx-muted);margin:0}.tx-grid{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(330px,.8fr);gap:1rem}.tx-card{border:1px solid var(--tx-line);border-radius:15px;background:#fff;overflow:hidden}.tx-head{padding:1rem 1.2rem;border-bottom:1px solid var(--tx-line);display:flex;gap:.8rem;align-items:center}.tx-icon{width:2.4rem;height:2.4rem;border-radius:11px;background:#eaf4ef;color:#287653;display:grid;place-items:center}.tx-head h2{font-size:1rem;font-weight:750;margin:0}.tx-head p{font-size:.82rem;color:var(--tx-muted);margin:.15rem 0 0}.tx-body{padding:1.2rem}.tx-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}.tx-fact{border:1px solid var(--tx-line);border-radius:11px;padding:.75rem;background:#fff}.tx-fact span{display:block;color:var(--tx-muted);font-size:.75rem}.tx-fact strong{display:block;margin-top:.18rem}.tx-section{font-size:.76rem;text-transform:uppercase;letter-spacing:.07em;font-weight:800;color:#5a7389;margin:1.2rem 0 .65rem}.tx-field{margin-bottom:.85rem}.tx-field label{font-size:.83rem;font-weight:680;margin-bottom:.35rem}.tx-help{font-size:.76rem;color:var(--tx-muted);margin-top:.3rem}.tx-band{border-radius:11px;padding:.8rem 1rem;background:#f4f8fb;color:#526b80}.tx-warning{border-left:4px solid #c33d35;background:#fff4f2;border-radius:10px;padding:.8rem 1rem;color:#87372e}.tx-actions{border-top:1px solid var(--tx-line);padding-top:1rem;margin-top:1rem}.tx-required{color:#c53b35}.tx-readonly{color:#526a7e}.tx-hidden{display:none!important}@media(max-width:900px){.tx-grid{grid-template-columns:1fr}}@media(max-width:560px){.tx-facts{grid-template-columns:1fr}}
</style>
<?php $this->endSection(); $this->section('content'); ?>
<main class="container-fluid tx-page py-3">
    <div class="tx-top"><a class="tx-back" href="<?= esc(site_url(ADMIN_AREA . '/tires/executions')) ?>"><i class="fas fa-arrow-left me-2" aria-hidden="true"></i>Approved tire changes</a></div>
    <header class="tx-hero"><div class="tx-eyebrow">Workshop execution · <?= esc($request->request_number) ?></div><h1 class="tx-title"><?= $isRepair ? 'Complete approved tire repair' : 'Record tire change' ?></h1><p class="tx-lead">Follow the approved source, capture odometer readings, record the removed tire destination and finish the linked work order.</p></header>
    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success" role="status"><?= esc($message) ?></div><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger" role="alert"><?= esc($error) ?></div><?php endif ?>
    <?php if ($source === 'PURCHASE'): ?><div class="alert alert-warning">This request is waiting for procurement. The installation and execution action remains unavailable.</div><?php endif ?>

    <div class="tx-grid">
        <section class="tx-card" aria-labelledby="tx-context-title">
            <div class="tx-head"><span class="tx-icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span><div><h2 id="tx-context-title">Approved request and work order</h2><p>Source: <?= esc($source) ?> · approved <?= esc($request->approved_at ?? '—') ?></p></div></div>
            <div class="tx-body">
                <div class="tx-facts">
                    <div class="tx-fact"><span>Request</span><strong><?= esc($request->request_number) ?></strong></div>
                    <div class="tx-fact"><span>Work order</span><strong>#<?= esc((string) ($request->work_order_id ?? '—')) ?> · <?= esc($request->work_order_status ?? 'Linked') ?></strong></div>
                    <div class="tx-fact"><span>Current tire and position</span><strong><?= esc($request->serial_no ?? 'Empty position') ?> · <?= esc($request->position_code ?? '—') ?></strong></div>
                    <div class="tx-fact"><span>Authorized target</span><strong><?= esc($targetPlate) ?> · <?= esc($targetPosition) ?></strong></div>
                    <div class="tx-fact"><span>Replacement / donor tire</span><strong><?= esc($selectedTire->serial_no ?? ($source === 'ROTATE' ? ($request->serial_no ?? 'Current tire') : 'Not applicable')) ?></strong></div>
                    <div class="tx-fact"><span>Linked work-order odometer</span><strong><?= $request->work_order_detail?->previous_km !== null ? esc(number_format((float) $request->work_order_detail->previous_km, 2)) . ' → ' : '' ?><?= $request->work_order_detail?->current_km !== null ? esc(number_format((float) $request->work_order_detail->current_km, 2)) . ' km' : '—' ?></strong></div>
                </div>
                <?php if ($active !== null): ?><div class="tx-band mt-3"><strong>Active assignment</strong><div class="small mt-1">Installed <?= esc($active->installed_date ?? '—') ?> · <?= $active->installed_odometer !== null ? esc(number_format((float) $active->installed_odometer, 2)) . ' km' : 'odometer unavailable' ?></div></div><?php endif ?>
                <?php if ($source === 'CANNIBALIZE' && $request->cannibalization !== null): ?><div class="tx-band mt-3"><strong>Form 24 donor record</strong><div class="small mt-1"><?= esc($request->cannibalization->tyre_serial ?? $selectedTire->serial_no ?? 'Tire') ?> from <?= esc($request->cannibalization->source_plate ?? 'donor vehicle') ?> / <?= esc($request->cannibalization->source_position_code ?? 'donor position') ?> at <?= esc(number_format((float) $request->cannibalization->source_km, 2)) ?> km · <?= esc($request->cannibalization->reason_source_stopped ?? '') ?></div></div><?php endif ?>
                <?php if ($isRepair): ?><div class="tx-band mt-3">This is a repair-only approval. No tire assignment or position will be changed.</div><?php endif ?>
            </div>
        </section>

        <section class="tx-card" aria-labelledby="tx-execute-title">
            <div class="tx-head"><span class="tx-icon"><i class="fas fa-screwdriver-wrench" aria-hidden="true"></i></span><div><h2 id="tx-execute-title">Execution details</h2><p>Saving completes the linked work order and request together.</p></div></div>
            <div class="tx-body">
                <?php if ($isApproved): ?>
                <form method="post" action="<?= esc(site_url(ADMIN_AREA . '/tires/final-approvals/' . $hash . '/execute')) ?>" id="tx-execution-form">
                    <?= csrf_field() ?>
                    <div class="tx-section">Removal</div>
                    <?php if ($isRepair): ?>
                        <div class="tx-band">Repair only: the fitted tire and its assignment will stay in place. No removal, disposition, or replacement mounting will be recorded.</div>
                    <?php elseif ($active !== null && $source !== 'ROTATE'): ?>
                        <div class="tx-field"><label for="tx-removal-date">Removal date <span class="tx-required">*</span></label><input class="form-control" type="date" id="tx-removal-date" name="removed_date" value="<?= esc(old('removed_date', date('Y-m-d'))) ?>" required></div>
                        <div class="tx-field"><label for="tx-removal-odo">Removed odometer (km) <span class="tx-required">*</span></label><input class="form-control" type="number" min="0" step="0.01" id="tx-removal-odo" name="removed_odometer" value="<?= esc(old('removed_odometer', $request->inspection_odometer ?? '')) ?>" required><div class="tx-help">This closes the current assignment and calculates the tire’s distance on this vehicle.</div></div>
                        <div class="tx-facts">
                            <div class="tx-field"><label for="tx-condition">Removed tire condition <span class="tx-required">*</span></label><select class="form-select" id="tx-condition" name="condition_after_removal" required><?php foreach (['NEW', 'USED_USABLE', 'REPAIRABLE', 'SCRAP'] as $condition): ?><option value="<?= esc($condition) ?>" <?= old('condition_after_removal', 'USED_USABLE') === $condition ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $condition)) ?></option><?php endforeach ?></select></div>
                            <div class="tx-field"><label for="tx-disposition">Disposition destination <span class="tx-required">*</span></label><select class="form-select" id="tx-disposition" name="disposition" required><?php foreach (['OWN_TRAILER', 'RETURN_TO_STORE', 'SEND_TO_REPAIR', 'STRIP_ACCESSORY', 'SCRAP', 'LOST'] as $destination): ?><option value="<?= esc($destination) ?>" <?= old('disposition', 'RETURN_TO_STORE') === $destination ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $destination)) ?></option><?php endforeach ?></select></div>
                        </div>
                        <div class="tx-field tx-location"><label for="tx-location">Warehouse / repair location <span class="tx-required">*</span></label><select class="form-select" id="tx-location" name="destination_location_id"><option value="">Select a destination</option><?php foreach ($serviceLocations as $location): ?><option value="<?= (int) $location->id ?>" <?= (string) old('destination_location_id') === (string) $location->id ? 'selected' : '' ?>><?= esc($location->name) ?></option><?php endforeach ?></select></div>
                        <div class="tx-field tx-lost-reason"><label for="tx-disposition-notes">Disposition / loss reason <span class="tx-required">*</span></label><textarea class="form-control" id="tx-disposition-notes" name="disposition_note" rows="2" minlength="20"><?= esc(old('disposition_note')) ?></textarea><div class="tx-help tx-lost-help">A lost tire requires a reason of at least 20 characters.</div></div>
                        <div class="tx-facts tx-accessory-fields"><label class="form-check"><input class="form-check-input" type="checkbox" name="recovered_flap" value="1" <?= old('recovered_flap') === '1' ? 'checked' : '' ?>><span class="form-check-label">Flap recovered</span></label><label class="form-check"><input class="form-check-input" type="checkbox" name="recovered_inner_tube" value="1" <?= old('recovered_inner_tube') === '1' ? 'checked' : '' ?>><span class="form-check-label">Inner tube recovered</span></label><div class="tx-field"><label for="tx-accessory-condition">Accessory condition</label><input class="form-control" id="tx-accessory-condition" name="accessory_condition" value="<?= esc(old('accessory_condition')) ?>"></div></div>
                        <div class="tx-facts"><div class="tx-field"><label for="tx-handed-over">Handed over to</label><input class="form-control" id="tx-handed-over" name="handed_over_to" value="<?= esc(old('handed_over_to')) ?>"></div><div class="tx-field"><label for="tx-received-by">Received by</label><input class="form-control" id="tx-received-by" name="received_by" value="<?= esc(old('received_by')) ?>"></div></div>
                        <div class="tx-field"><label for="tx-removal-reason">Removal reason</label><input class="form-control" id="tx-removal-reason" name="removal_reason" value="<?= esc(old('removal_reason', 'Approved tire request ' . $request->request_number)) ?>"></div>
                    <?php elseif ($source === 'ROTATE'): ?>
                        <div class="tx-band">The inspected tire will be moved to the approved trailer position. The existing truck assignment closes and a new trailer assignment is created.</div>
                        <div class="tx-field"><label for="tx-rotate-removed-odo">Removed odometer (km) <span class="tx-required">*</span></label><input class="form-control" type="number" min="0" step="0.01" id="tx-rotate-removed-odo" name="removed_odometer" value="<?= esc(old('removed_odometer', $request->inspection_odometer ?? '')) ?>" required></div>
                        <input type="hidden" name="removed_date" value="<?= esc(old('removed_date', date('Y-m-d'))) ?>">
                        <input type="hidden" name="condition_after_removal" value="USED_USABLE">
                        <input type="hidden" name="disposition" value="OWN_TRAILER">
                        <input type="hidden" name="disposition_note" value="Tire rotated to approved trailer position.">
                    <?php else: ?>
                        <div class="tx-band">No currently assigned tire is recorded for this request. The approved tire will be installed directly.</div>
                        <input type="hidden" name="removed_date" value="<?= esc(old('removed_date', date('Y-m-d'))) ?>">
                    <?php endif ?>

                    <?php if ($source === 'CANNIBALIZE'): ?><div class="tx-field"><label for="tx-source-odo">Donor vehicle odometer (km) <span class="tx-required">*</span></label><input class="form-control" type="number" min="0" step="0.01" id="tx-source-odo" name="source_odometer" value="<?= esc(old('source_odometer', $request->cannibalization?->source_odometer ?? '')) ?>" required></div><?php endif ?>

                    <?php if (! $isRepair): ?>
                    <div class="tx-section">Installation</div>
                    <div class="tx-field"><label for="tx-install-date">Installation date <span class="tx-required">*</span></label><input class="form-control" type="date" id="tx-install-date" name="installed_date" value="<?= esc(old('installed_date', date('Y-m-d'))) ?>" required></div>
                    <div class="tx-field"><label for="tx-install-odo">Installed odometer (km) <span class="tx-required">*</span></label><input class="form-control" type="number" min="0" step="0.01" id="tx-install-odo" name="installed_odometer" value="<?= esc(old('installed_odometer', $request->inspection_odometer ?? $request->current_odometer ?? '')) ?>" required></div>
                    <div class="tx-field"><label for="tx-driver">Responsible employee / driver <span class="tx-required">*</span></label><select class="form-select" id="tx-driver" name="employee_id" required><option value="">Select an active vehicle employee</option><?php foreach (($drivers['employees'] ?? []) as $driver): ?><option value="<?= (int) $driver['id'] ?>" <?= (string) old('employee_id', $selectedDriverId) === (string) $driver['id'] ? 'selected' : '' ?>><?= esc(trim($driver['employee_name'] . ' · ' . $driver['employee_code'])) ?></option><?php endforeach ?></select><div class="tx-help">The assignment stores the selected employee’s name and code as an immutable snapshot.</div></div>
                    <div class="tx-facts"><div class="tx-field"><label for="tx-pressure">Pressure at installation (bar)</label><input class="form-control" type="number" min="0" step="0.01" id="tx-pressure" name="pressure_at_install" value="<?= esc(old('pressure_at_install')) ?>"></div><div class="tx-field"><label for="tx-tread">Tread at installation (mm)</label><input class="form-control" type="number" min="0" step="0.01" id="tx-tread" name="tread_at_install" value="<?= esc(old('tread_at_install')) ?>"></div></div>
                    <label class="tx-confirm form-check mb-3"><input class="form-check-input" type="checkbox" name="axle_mismatch_ack" value="1" <?= old('axle_mismatch_ack') === '1' ? 'checked' : '' ?>><span class="form-check-label">I reviewed the axle and tire compatibility warning if one is shown.</span></label>
                    <?php else: ?>
                    <div class="tx-section">Repair completion</div><div class="tx-field"><label for="tx-current-odo">Current odometer (km) <span class="tx-required">*</span></label><input class="form-control" type="number" min="0" step="0.01" id="tx-current-odo" name="current_odometer" value="<?= esc(old('current_odometer', $request->inspection_odometer ?? $request->current_odometer ?? '')) ?>" required></div>
                    <?php endif ?>

                    <div class="tx-field"><label for="tx-note">Execution note</label><textarea class="form-control" id="tx-note" name="execution_note" rows="2"><?= esc(old('execution_note')) ?></textarea></div>
                    <div class="tx-actions"><button class="btn btn-success w-100" type="submit" id="tx-submit"><i class="fas fa-check me-1" aria-hidden="true"></i>Save and complete request</button><div class="tx-help text-center">Assignment, tire history, disposition and work order will be committed together.</div></div>
                </form>
                <?php elseif ($source !== 'PURCHASE'): ?><div class="alert alert-secondary mb-0">This request is not in the approved execution state. Current status: <strong><?= esc(str_replace('_', ' ', (string) $request->status)) ?></strong>.</div><?php endif ?>
            </div>
        </section>
    </div>
</main>
<script>
(() => {
    const disposition = document.getElementById('tx-disposition');
    const locationField = document.querySelector('.tx-location');
    const location = document.getElementById('tx-location');
    const form = document.getElementById('tx-execution-form');
    const lostNotes = document.getElementById('tx-disposition-notes');
    const accessoryFields = document.querySelector('.tx-accessory-fields');
    const submit = document.getElementById('tx-submit');
    if (!form) return;
    const sync = () => {
        const value = disposition?.value || '';
        const locationRequired = ['RETURN_TO_STORE', 'SEND_TO_REPAIR', 'SCRAP'].includes(value);
        locationField?.classList.toggle('tx-hidden', !locationRequired);
        if (location) location.required = locationRequired;
        const lost = value === 'LOST';
        document.querySelector('.tx-lost-reason')?.classList.toggle('tx-hidden', !lost);
        if (lostNotes) lostNotes.required = lost;
        accessoryFields?.classList.toggle('tx-hidden', value !== 'STRIP_ACCESSORY');
    };
    disposition?.addEventListener('change', sync);
    sync();
    let sending = false;
    form.addEventListener('submit', (event) => {
        if (sending) { event.preventDefault(); return; }
        if (!window.confirm('Save tire execution and complete the linked work order?')) { event.preventDefault(); return; }
        sending = true;
        if (submit) { submit.disabled = true; submit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Saving execution…'; }
    });
})();
</script>
<?php $this->endSection(); ?>
