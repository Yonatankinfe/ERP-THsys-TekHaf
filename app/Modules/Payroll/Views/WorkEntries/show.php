<?= $this->extend('master') ?>

<?= $this->section('main') ?>
<div class="container-fluid px-4 py-3">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none"><?= lang('WorkEntries.workEntriesTitle') ?></a></li>
                            <li class="breadcrumb-item active text-muted"><?= $workEntry->getFormattedDate() ?></li>
                        </ol>
                    </nav>
                    
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 rounded p-2">
                            <i data-lucide="calendar" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h1 class="h3 mb-1"><?= lang('WorkEntries.workEntryDetails') ?></h1>
                            <?php $employeeFullName = is_object($employee ?? null) ? trim((string) ($employee->first_name ?? '') . ' ' . (string) ($employee->last_name ?? '')) : ''; ?>
                            <p class="text-muted mb-0"><?= lang('WorkEntries.attendanceRecordFor', ['name' => esc($employeeFullName), 'date' => $workEntry->getFormattedDate()]) ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex flex-column gap-2 text-end">
                    <div class="d-flex gap-2 justify-content-end">
                        <?php if ($workEntry->status === 'Logged' && ($workEntry->employment_status ?? 'Active') === 'Active'): ?>
                            <?php if (auth()->user()->can('workentries.approve')): ?>
                                <form action="<?= url_to('payroll-work-entries-approve', $workEntry->hash_id) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i data-lucide="check-circle" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.approve') ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if (auth()->user()->can('workentries.reject')): ?>
                                <form action="<?= url_to('payroll-work-entries-reject', $workEntry->hash_id) ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i data-lucide="x-circle" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.reject') ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php
                            $canEdit = true;
                            $employmentStatus = strtolower(trim((string) ($employee->employment_status ?? '')));
                            if ($employmentStatus === 'terminated') {
                                $canEdit = false;
                            }

                            $entryEmploymentStatus = strtolower(trim((string) ($workEntry->employment_status ?? 'active')));
                            if (in_array($entryEmploymentStatus, ['unhired', 'terminated'], true)) {
                                $canEdit = false;
                            }

                            $hireDate = trim((string) ($employee->hire_date ?? ''));
                            if ($canEdit && $hireDate !== '' && ! in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                                $hireTs = strtotime($hireDate);
                                $entryTs = strtotime((string) ($workEntry->date ?? ''));
                                if ($hireTs !== false && $entryTs !== false && $entryTs < $hireTs) {
                                    $canEdit = false;
                                }
                            }
                        ?>
                        <?php if ($canEdit && auth()->user()->can('workentries.edit')): ?>
                            <a href="<?= url_to('payroll-work-entries-edit', $workEntry->hash_id) ?>" class="btn btn-primary btn-sm">
                                <i data-lucide="edit-2" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.edit') ?>
                            </a>
                        <?php endif; ?>
                        <a href="<?= url_to('payroll-work-entries-list') ?>" class="btn btn-outline-secondary btn-sm">
                            <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.back') ?>
                        </a>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="d-flex gap-3 mt-2 text-muted small">
                        <div class="d-flex align-items-center gap-1">
                            <i data-lucide="clock" style="width: 14px; height: 14px;"></i>
                            <span><?= number_format($workEntry->getTotalHours(), 2) ?>h <?= lang('WorkEntries.totalHours') ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <i data-lucide="zap" style="width: 14px; height: 14px;"></i>
                            <span><?= number_format($workEntry->calculated_overtime_hours ?? 0, 2) ?>h <?= lang('WorkEntries.overtime') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 20px;">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i data-lucide="user" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                            <?= lang('WorkEntries.employeeProfile') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i data-lucide="user" class="text-primary" style="width: 32px; height: 32px;"></i>
                            </div>
                            <h5 class="mb-1"><?= esc($employeeFullName) ?></h5>
                            <p class="text-muted mb-2"><?= esc((is_object($employee ?? null) ? ($employee->employee_code ?? null) : null) ?? lang('WorkEntries.noId')) ?></p>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">
                                <?= esc((is_object($employee ?? null) ? ($employee->department_name ?? null) : null) ?? lang('WorkEntries.noDepartment')) ?>
                            </span>
                        </div>
                        
                        <div class="border-top pt-3">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="text-muted small mb-1"><?= lang('WorkEntries.totalHours') ?></div>
                                    <div class="fw-bold fs-5 text-primary"><?= number_format($workEntry->getTotalHours(), 1) ?>h</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small mb-1"><?= lang('WorkEntries.overtime') ?></div>
                                    <div class="fw-bold fs-5 text-warning"><?= number_format($workEntry->calculated_overtime_hours ?? 0, 1) ?>h</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Schedule Information -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i data-lucide="calendar" class="me-2 text-info" style="width: 18px; height: 18px;"></i>
                            <?= lang('WorkEntries.scheduleDetails') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="timeline">
                            <div class="timeline-item mb-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-info bg-opacity-10 rounded p-2 mt-1">
                                        <i data-lucide="clock" class="text-info" style="width: 16px; height: 16px;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted small mb-1"><?= lang('WorkEntries.workSchedule') ?></label>
                                        <div class="fw-semibold">
                                            <?php if ($workEntry->on_duty && $workEntry->off_duty): ?>
                                                <?= date('g:i A', strtotime($workEntry->on_duty)) ?> - <?= date('g:i A', strtotime($workEntry->off_duty)) ?>
                                            <?php else: ?>
                                                <?= lang('WorkEntries.notScheduled') ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="timeline-item mb-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-secondary bg-opacity-10 rounded p-2 mt-1">
                                        <i data-lucide="calendar" class="text-secondary" style="width: 16px; height: 16px;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted small mb-1"><?= lang('WorkEntries.timetable') ?></label>
                                        <div class="fw-medium"><?= esc($workEntry->timetable ?? 'Default') ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="timeline-item">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-success bg-opacity-10 rounded p-2 mt-1">
                                        <i data-lucide="check-circle" class="text-success" style="width: 16px; height: 16px;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <label class="form-label text-muted small mb-1"><?= lang('WorkEntries.attendance') ?></label>
                                        <div>
                                            <span class="badge <?= $workEntry->getAttendanceStatusBadgeClass() ?> rounded-pill">
                                                <?= $workEntry->getAttendanceStatus() ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 px-4 py-3">
                            <h6 class="mb-0 fw-semibold">
                                <i data-lucide="clock-4" class="me-2 text-success" style="width: 18px; height: 18px;"></i>
                                <?= lang('WorkEntries.clockTimes') ?>
                            </h6>
                        </div>
                        <div class="card-body px-4 py-4">
                            <div class="text-center">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                                <i data-lucide="log-in" class="text-success" style="width: 24px; height: 24px;"></i>
                                            </div>
                                            <div class="text-muted small mb-1"><?= lang('WorkEntries.clockIn') ?></div>
                                            <div class="fw-bold fs-4 <?= ($workEntry->clock_in && !$workEntry->absent) ? 'text-success' : 'text-muted' ?>">
                                                <?php if ($workEntry->absent): ?>
                                                    00:00
                                                <?php else: ?>
                                                    <?= $workEntry->clock_in ? date('H:i', strtotime($workEntry->clock_in)) : '--:--' ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i data-lucide="log-out" class="text-danger" style="width: 24px; height: 24px;"></i>
                                        </div>
                                        <div class="text-muted small mb-1"><?= lang('WorkEntries.clockOut') ?></div>
                                        <div class="fw-bold fs-4 <?= ($workEntry->clock_out && !$workEntry->absent) ? 'text-danger' : 'text-muted' ?>">
                                            <?php if ($workEntry->absent): ?>
                                                00:00
                                            <?php else: ?>
                                                <?= $workEntry->clock_out ? date('H:i', strtotime($workEntry->clock_out)) : '--:--' ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($workEntry->absent): ?>
                                <div class="mt-3 p-2 bg-warning bg-opacity-10 rounded">
                                    <i data-lucide="alert-triangle" class="text-warning me-1" style="width: 16px; height: 16px;"></i>
                                    <small class="text-warning"><?= lang('WorkEntries.employeeMarkedAsAbsent') ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Punctuality -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 px-4 py-3">
                            <h6 class="mb-0 fw-semibold">
                                <i data-lucide="trending-up" class="me-2 text-warning" style="width: 18px; height: 18px;"></i>
                                <?= lang('WorkEntries.punctuality') ?>
                            </h6>
                        </div>
                        <div class="card-body px-4 py-4">
                            <div class="text-center">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                                <i data-lucide="alert-triangle" class="text-warning" style="width: 24px; height: 24px;"></i>
                                            </div>
                                            <div class="text-muted small mb-1"><?= lang('WorkEntries.lateMinutes') ?></div>
                                            <div class="fw-bold fs-4 <?= ($workEntry->late_minutes ?? 0) > 0 ? 'text-warning' : 'text-success' ?>">
                                                <?= $workEntry->absent ? '0.0' : number_format($workEntry->late_minutes ?? 0, 1) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i data-lucide="trending-down" class="text-info" style="width: 24px; height: 24px;"></i>
                                        </div>
                                        <div class="text-muted small mb-1"><?= lang('WorkEntries.earlyMinutes') ?></div>
                                        <div class="fw-bold fs-4 text-info">
                                            <?= $workEntry->absent ? '0.0' : number_format($workEntry->early_minutes ?? 0, 1) ?>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($workEntry->absent): ?>
                                <div class="mt-3">
                                    <small class="text-muted"><?= lang('WorkEntries.punctualityNotApplicable') ?></small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hours Breakdown -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="bar-chart-3" class="me-2 text-primary" style="width: 18px; height: 18px;"></i>
                        <?= lang('WorkEntries.hoursBreakdown') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3">
                            <div class="bg-primary bg-opacity-10 rounded p-3 mx-auto mb-2" style="width: 80px;">
                                <i data-lucide="clock" class="text-primary" style="width: 24px; height: 24px;"></i>
                            </div>
                            <div class="text-muted small mb-1"><?= lang('WorkEntries.normalHours') ?></div>
                            <div class="fw-bold fs-3 text-primary"><?= number_format($workEntry->normal ?? 0, 1) ?>h</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="bg-info bg-opacity-10 rounded p-3 mx-auto mb-2" style="width: 80px;">
                                <i data-lucide="calculator" class="text-info" style="width: 24px; height: 24px;"></i>
                            </div>
                            <div class="text-muted small mb-1"><?= lang('WorkEntries.calculatedHours') ?></div>

                            <div class="fw-bold fs-3 text-info ">
                                                <?php if ($workEntry->absent): ?>
                                                    0.0h
                                                <?php else: ?>
                                                    <?= number_format($workEntry->calculated_hours ?? 0, 1) ?>h                                                <?php endif; ?>
                            </div>



                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="bg-warning bg-opacity-10 rounded p-3 mx-auto mb-2" style="width: 80px;">
                                <i data-lucide="zap" class="text-warning" style="width: 24px; height: 24px;"></i>
                            </div>
                            <div class="text-muted small mb-1"><?= lang('WorkEntries.overtimeHours') ?></div>
                            <div class="fw-bold fs-3 text-warning"><?= number_format($workEntry->calculated_overtime_hours ?? 0, 1) ?>h</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="bg-success bg-opacity-10 rounded p-3 mx-auto mb-2" style="width: 80px;">
                                <i data-lucide="target" class="text-success" style="width: 24px; height: 24px;"></i>
                            </div>
                            <div class="text-muted small mb-1"><?= lang('WorkEntries.totalHours') ?></div>
                            <div class="fw-bold fs-3 text-success"><?= number_format($workEntry->getTotalHours(), 1) ?>h</div>
                        </div>
                    </div>
                    <?php if ($workEntry->absent): ?>
                    <div class="mt-3 p-3 bg-secondary bg-opacity-10 rounded text-center">
                        <i data-lucide="info" class="text-secondary me-2" style="width: 16px; height: 16px;"></i>
                        <small class="text-muted"><?= lang('WorkEntries.allHoursZeroForAbsent') ?></small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Additional Information -->
            <?php if ($workEntry->exception || $workEntry->approved_by): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 px-4 py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i data-lucide="file-text" class="me-2 text-secondary" style="width: 18px; height: 18px;"></i>
                        <?= lang('WorkEntries.additionalInformation') ?>
                    </h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="row">
                        <?php if ($workEntry->exception): ?>
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted small mb-2"><?= lang('WorkEntries.exceptionNotes') ?></label>
                            <div class="border rounded p-3 bg-light bg-opacity-50">
                                <div class="d-flex align-items-start gap-2">
                                    <i data-lucide="alert-circle" class="text-warning mt-1" style="width: 16px; height: 16px;"></i>
                                    <div class="flex-grow-1">
                                        <?= esc($workEntry->exception) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($workEntry->approved_by): ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small mb-2"><?= lang('WorkEntries.approvedBy') ?></label>
                            <div class="d-flex align-items-center gap-2">
                                <i data-lucide="user-check" class="text-success" style="width: 16px; height: 16px;"></i>
                                <span class="fw-medium"><?= esc($approvedByName ?? $workEntry->approved_by) ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($workEntry->approved_at): ?>
                        <div class="col-md-6 mb-0">
                            <label class="form-label text-muted small mb-2"><?= lang('WorkEntries.approvedAt') ?></label>
                            <div class="d-flex align-items-center gap-2">
                                <i data-lucide="calendar" class="text-info" style="width: 16px; height: 16px;"></i>
                                <span class="fw-medium"><?= date('M d, Y \a\t g:i A', strtotime($workEntry->approved_at)) ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?= $this->endSection() ?>