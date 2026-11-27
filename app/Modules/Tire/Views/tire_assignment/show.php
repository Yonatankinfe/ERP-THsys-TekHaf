<?php $this->extend('master') ?>
<?php $this->section('styles') ?><style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style><?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
$active = $assignment->status === 'ACTIVE';

$driverCode = trim((string) ($assignment->responsible_employee_code ?? ''));
$driverNameRaw = trim((string) ($assignment->responsible_employee_name ?? ''));
$hasEmployee = $assignment->employee_id !== null;
$driverName = $hasEmployee
    ? ($driverNameRaw !== '' && $driverNameRaw !== 'Not recorded' ? $driverNameRaw : ($driverCode !== '' && $driverCode !== 'Not recorded' ? $driverCode : 'Not recorded'))
    : 'Not recorded';
$driverInitials = '';
if ($driverName !== 'Not recorded') {
    $driverWords = preg_split('/\s+/', $driverName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    foreach (array_slice($driverWords, 0, 2) as $driverWord) {
        $driverInitials .= mb_substr($driverWord, 0, 1);
    }
    $driverInitials = strtoupper($driverInitials !== '' ? $driverInitials : mb_substr($driverName, 0, 1));
}
$driverMetaParts = array_filter([
    $driverCode !== '' && $driverCode !== 'Not recorded' ? $driverCode : null,
    trim((string) ($assignment->responsible_employee_job_title ?? '')),
    trim((string) ($assignment->responsible_employee_department ?? '')),
], static fn ($value): bool => $value !== null && trim((string) $value) !== '' && trim((string) $value) !== 'Not recorded');
$driverMeta = implode(' · ', $driverMetaParts);

$employeeSource = (string) ($assignment->employee_source ?? '');
$employeeSourceLabel = match ($employeeSource) {
    'AUTO' => 'Auto',
    'OVERRIDE' => 'Override',
    default => $employeeSource !== '' ? ucfirst(strtolower(str_replace('_', ' ', $employeeSource))) : '',
};
$employeeSourceTone = match ($employeeSource) {
    'AUTO' => 'is-info',
    'OVERRIDE' => 'is-warning',
    default => 'is-neutral',
};

$fmtDate = static function ($value): string {
    if ($value === null || $value === '') return '—';
    $timestamp = strtotime((string) $value);
    return $timestamp === false ? (string) $value : date('d M Y', $timestamp);
};
$fmtKm = static fn ($value): string => $value === null || $value === '' ? '—' : number_format((float) $value, 2);
$metric = static function ($value, string $unit): string {
    if ($value === null || $value === '') return '—';
    return number_format((float) $value, 2) . '<span>' . $unit . '</span>';
};

$segmentKm = $active ? $assignment->active_segment_km : $assignment->segment_km;
?>
<div class="ta-page">
 <x-page-head><div class="ta-page-head"><div><a class="ta-back" href="<?= url_to('tire-assignment-list') ?>"><i class="fas fa-arrow-left-long"></i> <?= esc(lang('Tire.backToAssignments')) ?></a><h2 class="bsc-headline mb-0"><?= esc($assignment->assignment_number ?: 'TA-' . $assignment->id) ?></h2><p><?= esc($assignment->serial_no . ' · ' . ($assignment->plate_number ?? lang('Tire.sparePosition')) . ' · ' . $assignment->position_code) ?></p></div>
  <div class="ta-page-actions"><?php if ($canChangeDriver): ?><button class="btn btn-outline-primary rounded-pill" hx-get="<?= url_to('tire-assignment-change-driver-modal', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML">Change Driver</button><?php endif; ?><?php if ($canRemove): ?><button class="btn btn-danger rounded-pill" hx-get="<?= url_to('tire-assignment-remove-modal', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button><?php endif; ?><?php if ($canReassign): ?><button class="btn btn-primary rounded-pill" hx-get="<?= url_to('tire-assignment-reassign-modal', $assignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.reassignTire')) ?></button><?php endif; ?></div>
 </div></x-page-head>
 <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success rounded-3 py-2"><?= esc($message) ?></div><?php endif; ?>
 <section class="ta-detail-hero"><div><span class="ta-eyebrow"><?= esc(lang('Tire.tireAssignment')) ?></span><h3><?= esc($assignment->serial_no) ?></h3><p><?= esc(trim(($assignment->brand_name ?? '') . ' · ' . ($assignment->tire_size ?? '') . ' · ' . ($assignment->ply_rating ?? '') . ' PR · ' . ($assignment->pattern ?? ''), ' ·')) ?></p></div><span class="ta-status-badge <?= $active ? 'is-active' : 'is-closed' ?>"><?= esc($active ? lang('Tire.active') : lang('Tire.closed')) ?></span></section>
 <div class="row g-3"><div class="col-lg-8"><section class="ta-surface ta-assignment-details">
  <header class="ta-assignment-details-head">
   <div class="ta-assignment-details-title">
    <span class="ta-assignment-details-icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span>
    <div><h3><?= esc(lang('Tire.assignmentDetails')) ?></h3><small>Fitment, driver and service information</small></div>
   </div>
   <span class="ta-detail-asset"><i class="fas fa-truck" aria-hidden="true"></i><?= esc(ucfirst($assignment->asset_type)) ?></span>
  </header>

  <div class="ta-fitment-grid">
   <div class="ta-fitment-cell">
    <span class="ta-fitment-icon"><i class="fas fa-truck" aria-hidden="true"></i></span>
    <div class="ta-fitment-body">
     <small><?= esc(lang('Tire.vehicle')) ?></small>
     <strong><?= esc($assignment->plate_number ?? lang('Tire.sparePosition')) ?></strong>
    </div>
   </div>
   <div class="ta-fitment-cell">
    <span class="ta-fitment-icon"><i class="fas fa-crosshairs" aria-hidden="true"></i></span>
    <div class="ta-fitment-body">
     <small><?= esc(lang('Tire.position')) ?></small>
     <strong><?= esc($assignment->position_code) ?></strong>
     <?php if (! empty($assignment->axle_type)): ?><span><?= esc(ucfirst($assignment->axle_type)) ?> axle</span><?php endif ?>
    </div>
   </div>
   <div class="ta-fitment-cell">
    <span class="ta-fitment-icon"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
    <div class="ta-fitment-body">
     <small><?= esc(lang('Tire.installedDate')) ?></small>
     <strong><?= esc($fmtDate($assignment->installed_date)) ?></strong>
     <span><?= $assignment->installed_odometer === null ? 'Odometer not recorded' : esc($fmtKm($assignment->installed_odometer)) . ' km' ?></span>
    </div>
   </div>
  </div>

  <div class="ta-driver-card<?= $hasEmployee ? '' : ' is-empty' ?>">
   <span class="ta-driver-avatar" aria-hidden="true"><?= $hasEmployee ? esc($driverInitials) : '<i class="fas fa-user"></i>' ?></span>
   <div class="ta-driver-card-body">
    <small><?= esc(lang('Tire.responsibleEmployee')) ?></small>
    <strong><?= esc($driverName) ?></strong>
    <?php if ($driverMeta !== ''): ?><span class="ta-driver-card-meta"><?= esc($driverMeta) ?></span><?php endif ?>
   </div>
   <?php if ($employeeSourceLabel !== ''): ?><span class="ta-status-badge ta-driver-source <?= $employeeSourceTone ?>" title="Employee source: <?= esc($employeeSource) ?>"><?= esc($employeeSourceLabel) ?></span><?php endif ?>
  </div>
  <?php if (! empty($assignment->employee_override_reason)): ?>
   <div class="ta-driver-override">
    <i class="fas fa-circle-info" aria-hidden="true"></i>
    <div><small>Override reason</small><span><?= esc($assignment->employee_override_reason) ?></span></div>
   </div>
  <?php endif ?>

  <div class="ta-metric-grid">
   <div class="ta-metric">
    <span class="ta-metric-icon"><i class="fas fa-route" aria-hidden="true"></i></span>
    <div class="ta-metric-body"><small><?= esc(lang('Tire.segmentKm')) ?></small><strong><?= $metric($segmentKm, 'km') ?></strong></div>
   </div>
   <div class="ta-metric">
    <span class="ta-metric-icon"><i class="fas fa-gauge-high" aria-hidden="true"></i></span>
    <div class="ta-metric-body"><small><?= esc(lang('Tire.pressureAtInstallation')) ?></small><strong><?= $metric($assignment->pressure_at_install, 'bar') ?></strong></div>
   </div>
   <div class="ta-metric">
    <span class="ta-metric-icon"><i class="fas fa-ruler-vertical" aria-hidden="true"></i></span>
    <div class="ta-metric-body"><small><?= esc(lang('Tire.treadAtInstallation')) ?></small><strong><?= $metric($assignment->tread_at_install, 'mm') ?></strong></div>
   </div>
  </div>

  <div class="ta-note-list">
   <div class="ta-note-item">
    <span class="ta-note-icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></span>
    <div class="ta-note-body">
     <small><?= esc(lang('Tire.assignmentReason')) ?></small>
     <p><?= $assignment->assignment_reason ? nl2br(esc($assignment->assignment_reason)) : '—' ?></p>
    </div>
   </div>
   <?php if ($assignment->remarks): ?>
    <div class="ta-note-item">
     <span class="ta-note-icon"><i class="fas fa-comment-dots" aria-hidden="true"></i></span>
     <div class="ta-note-body">
      <small><?= esc(lang('Tire.remarks')) ?></small>
      <p><?= nl2br(esc($assignment->remarks)) ?></p>
     </div>
    </div>
   <?php endif ?>
  </div>

  <?php if (! $active): ?>
   <section class="ta-removal-panel">
    <header class="ta-removal-head">
     <span class="ta-removal-icon"><i class="fas fa-circle-minus" aria-hidden="true"></i></span>
     <div><strong>Removal details</strong><small>How and why this tyre left service</small></div>
    </header>
    <div class="ta-removal-grid">
     <div><small><?= esc(lang('Tire.removedDate')) ?></small><strong><?= esc($fmtDate($assignment->removed_date)) ?></strong></div>
     <div><small><?= esc(lang('Tire.removedOdometer')) ?></small><strong><?= $assignment->removed_odometer === null ? '—' : esc($fmtKm($assignment->removed_odometer)) . ' km' ?></strong></div>
     <div><small><?= esc(lang('Tire.conditionAfterRemoval')) ?></small><strong><?= esc($assignment->condition_after_removal ? ucwords(strtolower(str_replace('_', ' ', $assignment->condition_after_removal))) : '—') ?></strong></div>
    </div>
    <div class="ta-removal-reason"><small><?= esc(lang('Tire.removalReason')) ?></small><p><?= $assignment->removal_reason ? nl2br(esc($assignment->removal_reason)) : '—' ?></p></div>
   </section>
  <?php endif ?>
 </section></div><div class="col-lg-4"><section class="ta-side-card"><span class="ta-eyebrow"><?= esc(lang('Tire.tire')) ?></span><h3><?= esc($assignment->serial_no) ?></h3><p><?= esc($assignment->barcode ?: lang('Tire.noBarcode')) ?></p><div class="ta-side-meta"><span><?= esc(lang('Tire.totalLife')) ?></span><strong><?= esc(number_format((float) ($assignment->display_total_life_km ?? $assignment->total_life_km), 2)) ?> km</strong></div><div class="ta-side-meta"><span><?= esc(lang('Tire.latestTreadDepth')) ?></span><strong><?= $assignment->latest_tread_depth === null ? '—' : esc($assignment->latest_tread_depth . ' mm') ?></strong></div><div class="ta-side-meta"><span><?= esc(lang('Tire.latestPressure')) ?></span><strong><?= $assignment->latest_pressure_bar === null ? '—' : esc($assignment->latest_pressure_bar . ' bar') ?></strong></div>
 <?php if ($canViewTire): ?><a class="btn btn-outline-primary rounded-pill w-100 mt-3" href="<?= url_to('tire-master-show', $assignment->tire_hash_id) ?>"><?= esc(lang('Tire.viewTire')) ?> <i class="fas fa-arrow-right ms-1"></i></a><?php endif; ?><?php if ($canViewVehicleCard && ! empty($assignment->vehicle_hash_id)): ?><a class="btn btn-light rounded-pill w-100 mt-2" href="<?= url_to('tire-vehicle-card-show', $assignment->vehicle_hash_id) ?>"><?= esc(lang('Tire.vehicleTireCard')) ?></a><?php endif; ?></section></div></div>
</div><div id="modals-container"></div>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?><script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-selects.js') ?></script><script>
document.body.addEventListener('htmx:afterSwap',(event)=>{if(event.detail?.target?.id==='modals-container'){const modal=document.querySelector('#modals-container #modal');if(modal){requestAnimationFrame(()=>{modal.classList.add('show');document.querySelector('#modal-backdrop')?.classList.add('show');});}}});
document.body.addEventListener('htmx:beforeSwap',(event)=>{if(event.detail.xhr.status===422&&event.detail.target?.id==='modal-response')event.detail.shouldSwap=true;});
document.body.addEventListener('htmx:afterRequest',(event)=>{const token=event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');if(token)document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input)=>input.value=token);});
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script><?php $this->endSection() ?>
