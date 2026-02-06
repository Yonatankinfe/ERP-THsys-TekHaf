<?= $this->extend('master') ?>

<?= $this->section('main') ?>
<div class="container-fluid px-4 py-3">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?= $adminLink ?>"><?= lang('WorkEntries.workEntriesTitle') ?></a></li>
                    <li class="breadcrumb-item"><a href="<?= url_to('payroll-work-entries-show', $workEntry->hash_id) ?>"><?= $workEntry->getFormattedDate() ?></a></li>
                    <li class="breadcrumb-item active"><?= lang('WorkEntries.editWorkEntry') ?></li>
                </ol>
            </nav>
            <h1 class="h3 mb-1"><?= lang('WorkEntries.editWorkEntry') ?></h1>
            <p class="text-muted mb-0"><?= esc($employee->first_name . ' ' . $employee->last_name) ?> - <?= $workEntry->getFormattedDate() ?></p>
        </div>
        <div>
            <a href="<?= url_to('payroll-work-entries-show', $workEntry->hash_id) ?>" class="btn btn-secondary btn-sm">
                <i data-lucide="arrow-left" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.back') ?>
            </a>
        </div>
    </div>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="<?= url_to('payroll-work-entries-save') ?>" method="post" id="workEntryForm">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $workEntry->id ?>">
        <input type="hidden" name="hash_id" value="<?= $workEntry->hash_id ?>">

        <div class="row">
            <!-- Employee Information (Read-only) -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h6 class="mb-0">
                            <i data-lucide="user" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= lang('WorkEntries.employeeInformation') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="mb-3">
                            <label class="form-label text-muted"><?= lang('WorkEntries.fullName') ?></label>
                            <div class="fw-medium"><?= esc($employee->first_name . ' ' . ($employee->middle_name ? $employee->middle_name . ' ' : '') . $employee->last_name) ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted"><?= lang('WorkEntries.date') ?></label>
                            <div class="fw-medium"><?= $workEntry->getFormattedDate() ?> (<?= $workEntry->getDayOfWeek() ?>)</div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label text-muted"><?= lang('WorkEntries.status') ?></label>
                            <div>
                                <span class="badge <?= $workEntry->getStatusBadgeClass() ?> rounded-pill">
                                    <?= esc($workEntry->status) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clock In/Out Times -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h6 class="mb-0">
                            <i data-lucide="clock" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= lang('WorkEntries.clockInOutTimes') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="clock_in" class="form-label"><?= lang('WorkEntries.clockInTime') ?></label>
                                <input type="time" 
                                       class="form-control" 
                                       id="clock_in" 
                                       name="clock_in" 
                                       value="<?= old('clock_in', $workEntry->clock_in ? date('H:i', strtotime($workEntry->clock_in)) : '') ?>">
                                <div class="form-text"><?= lang('WorkEntries.leaveEmptyIfNotClocked') ?></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="clock_out" class="form-label"><?= lang('WorkEntries.clockOutTime') ?></label>
                                <input type="time" 
                                       class="form-control" 
                                       id="clock_out" 
                                       name="clock_out" 
                                       value="<?= old('clock_out', $workEntry->clock_out ? date('H:i', strtotime($workEntry->clock_out)) : '') ?>">
                                <div class="form-text"><?= lang('WorkEntries.leaveEmptyIfNotClocked') ?></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="late_minutes" class="form-label"><?= lang('WorkEntries.lateMinutes') ?></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="late_minutes" 
                                       name="late_minutes" 
                                       step="0.1" 
                                       min="0"
                                       value="<?= old('late_minutes', $workEntry->late_minutes ?? 0) ?>">
                            </div>
                            <div class="col-md-6 mb-0">
                                <label for="early_minutes" class="form-label"><?= lang('WorkEntries.earlyMinutes') ?></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="early_minutes" 
                                       name="early_minutes" 
                                       step="0.1" 
                                       min="0"
                                       value="<?= old('early_minutes', $workEntry->early_minutes ?? 0) ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Regular Work Hours -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-primary bg-opacity-10 border-0 px-4 py-3">
                        <h6 class="mb-0 text-primary">
                            <i data-lucide="briefcase" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= lang('WorkEntries.regularWorkHours') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                       
                        
                        <div class="mb-3">
                            <label for="work_time" class="form-label fw-semibold">
                                <i data-lucide="clock" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= lang('WorkEntries.actualWorkTimeHours') ?>
                            </label>
                            <input type="number" 
                                   class="form-control form-control-lg" 
                                   id="work_time" 
                                   name="work_time" 
                                   step="0.01" 
                                   min="0"
                                   value="<?= old('work_time', $workEntry->work_time ?? 0) ?>"
                                   placeholder="0.00">
                            <div class="form-text"><?= lang('WorkEntries.hoursWorkedExcludingBreaks') ?></div>
                        </div>
                        
                        <div class="mb-0">
                            <label for="calculated_hours" class="form-label fw-semibold">
                                <i data-lucide="check-circle" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= lang('WorkEntries.payableRegularHours') ?> <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control form-control-lg border-primary" 
                                   id="calculated_hours" 
                                   name="calculated_hours" 
                                   step="0.01" 
                                   min="0"
                                   max="8"
                                   value="<?= old('calculated_hours', $workEntry->calculated_hours ?? 0) ?>"
                                   placeholder="0.00"
                                   required>
                            <div class="form-text"><?= lang('WorkEntries.payableRegularHoursHelp') ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Total Overtime Summary -->
            <div class="col-lg-6 mb-4"> 
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-warning bg-opacity-10 border-0 px-4 py-3">
                        <h6 class="mb-0 text-warning">
                            <i data-lucide="zap" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= lang('WorkEntries.totalOvertimeHours') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                       
                        
                        <div class="mb-3">
                            <label for="calculated_overtime_hours" class="form-label fw-semibold">
                                <i data-lucide="trending-up" class="me-1" style="width: 16px; height: 16px;"></i>
                                <?= lang('WorkEntries.totalOvertimeHoursLabel') ?>
                            </label>
                            <input type="number" 
                                   class="form-control form-control-lg border-warning bg-warning bg-opacity-10" 
                                   id="calculated_overtime_hours" 
                                   name="calculated_overtime_hours" 
                                   step="0.01" 
                                   min="0"
                                   value="<?= old('calculated_overtime_hours', $workEntry->calculated_overtime_hours ?? 0) ?>"
                                   placeholder="0.00"
                                   readonly>
                            <div class="form-text"><?= lang('WorkEntries.autoCalculatedFromBreakdown') ?></div>
                        </div>
                        
                        <!-- Hidden field for backward compatibility -->
                        <input type="hidden" 
                               id="overtime_time" 
                               name="overtime_time" 
                               value="<?= old('overtime_time', $workEntry->overtime_time ?? 0) ?>">
                        
                        <div class="bg-light rounded p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted"><?= lang('WorkEntries.quickSummary') ?>:</small>
                            </div>
                            <div id="overtime-summary" class="small">
                                <div class="d-flex justify-content-between py-1">
                                    <span><i data-lucide="sun" style="width: 14px; height: 14px;"></i> <?= lang('WorkEntries.workingDay') ?>:</span>
                                    <strong><span id="summary-normal">0.00</span> <?= lang('WorkEntries.hoursShort') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span><i data-lucide="moon" style="width: 14px; height: 14px;"></i> <?= lang('WorkEntries.nightTime') ?>:</span>
                                    <strong><span id="summary-night">0.00</span> <?= lang('WorkEntries.hoursShort') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between py-1">
                                    <span><i data-lucide="calendar" style="width: 14px; height: 14px;"></i> <?= lang('WorkEntries.weekendShort') ?>:</span>
                                    <strong><span id="summary-weekend">0.00</span> <?= lang('WorkEntries.hoursShort') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between py-1 border-top pt-2">
                                    <span><i data-lucide="gift" style="width: 14px; height: 14px;"></i> <?= lang('WorkEntries.holidayShort') ?>:</span>
                                    <strong><span id="summary-holiday">0.00</span> <?= lang('WorkEntries.hoursShort') ?></strong>
                                </div>
                                <div class="d-flex justify-content-between py-2 border-top mt-2 pt-2">
                                    <strong><?= lang('WorkEntries.totalOvertimeLabel') ?>:</strong>
                                    <strong class="text-warning"><span id="summary-total">0.00</span> <?= lang('WorkEntries.hoursShort') ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Overtime Type Breakdown -->
            <div class="col-lg-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning bg-opacity-10 border-0 px-4 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 text-warning">
                                <i data-lucide="layers" class="me-2" style="width: 20px; height: 20px;"></i>
                                <?= lang('WorkEntries.overtimeBreakdown') ?>
                            </h6>
                            <small class="text-muted"><?= lang('WorkEntries.differentRatesApplyToOvertimeTypes') ?></small>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <!-- Day Type Indicators -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label fw-semibold mb-3">
                                    <i data-lucide="calendar-check" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <?= lang('WorkEntries.dayTypeClassification') ?>
                                </label>
                                <div class="d-flex gap-4">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_weekend" 
                                               name="is_weekend" 
                                               value="1" 
                                               <?= old('is_weekend', $workEntry->is_weekend) ? 'checked' : '' ?>
                                               onchange="updateOvertimeTypes()">
                                        <label class="form-check-label" for="is_weekend">
                                            <i data-lucide="calendar" class="me-1" style="width: 14px; height: 14px;"></i>
                                            <?= lang('WorkEntries.weekendDay') ?>
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_holiday" 
                                               name="is_holiday" 
                                               value="1" 
                                               <?= old('is_holiday', $workEntry->is_holiday) ? 'checked' : '' ?>
                                               onchange="updateOvertimeTypes()">
                                        <label class="form-check-label" for="is_holiday">
                                            <i data-lucide="gift" class="me-1" style="width: 14px; height: 14px;"></i>
                                            <?= lang('WorkEntries.publicHoliday') ?>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-text"><?= lang('WorkEntries.dayTypeClassificationHelp') ?></div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Overtime Type Fields -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <label for="normal_days_overtime" class="form-label fw-semibold">
                                        <i data-lucide="sun" class="me-1 text-primary" style="width: 16px; height: 16px;"></i>
                                        <?= lang('WorkEntries.workingDayOvertime') ?>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="number" 
                                               class="form-control" 
                                               id="normal_days_overtime" 
                                               name="normal_days_overtime" 
                                               step="0.01" 
                                               min="0"
                                               value="<?= old('normal_days_overtime', $workEntry->normal_days_overtime ?? 0) ?>"
                                               placeholder="0.00">
                                        <span class="input-group-text"><?= lang('WorkEntries.hoursShort') ?></span>
                                    </div>
                                    <div class="form-text mt-2">
                                        <small><?= lang('WorkEntries.overtimeWorkingDayRate') ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <label for="night_overtime" class="form-label fw-semibold">
                                        <i data-lucide="moon" class="me-1 text-info" style="width: 16px; height: 16px;"></i>
                                        <?= lang('WorkEntries.nightTimeOvertime') ?>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="number" 
                                               class="form-control" 
                                               id="night_overtime" 
                                               name="night_overtime" 
                                               step="0.01" 
                                               min="0"
                                               value="<?= old('night_overtime', $workEntry->night_overtime ?? 0) ?>"
                                               placeholder="0.00">
                                        <span class="input-group-text"><?= lang('WorkEntries.hoursShort') ?></span>
                                    </div>
                                    <div class="form-text mt-2">
                                        <small><?= lang('WorkEntries.overtimeNightRate') ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <label for="weekend_overtime" class="form-label fw-semibold">
                                        <i data-lucide="calendar" class="me-1 text-success" style="width: 16px; height: 16px;"></i>
                                        <?= lang('WorkEntries.weekendOvertime') ?>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="number" 
                                               class="form-control" 
                                               id="weekend_overtime" 
                                               name="weekend_overtime" 
                                               step="0.01" 
                                               min="0"
                                               value="<?= old('weekend_overtime', $workEntry->weekend_overtime ?? 0) ?>"
                                               placeholder="0.00">
                                        <span class="input-group-text"><?= lang('WorkEntries.hoursShort') ?></span>
                                    </div>
                                    <div class="form-text mt-2">
                                        <small><?= lang('WorkEntries.overtimeWeekendRate') ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <label for="holiday_overtime" class="form-label fw-semibold">
                                        <i data-lucide="gift" class="me-1 text-danger" style="width: 16px; height: 16px;"></i>
                                        <?= lang('WorkEntries.holidayOvertime') ?>
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="number" 
                                               class="form-control" 
                                               id="holiday_overtime" 
                                               name="holiday_overtime" 
                                               step="0.01" 
                                               min="0"
                                               value="<?= old('holiday_overtime', $workEntry->holiday_overtime ?? 0) ?>"
                                               placeholder="0.00">
                                        <span class="input-group-text"><?= lang('WorkEntries.hoursShort') ?></span>
                                    </div>
                                    <div class="form-text mt-2">
                                        <small><?= lang('WorkEntries.overtimeHolidayRate') ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 mt-3">
                            <div class="d-flex align-items-start">
                                <i data-lucide="lightbulb" class="text-info me-2 flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                                <div>
                                    <strong><?= lang('WorkEntries.tip') ?? 'Tip:' ?></strong>
                                    <?= lang('WorkEntries.differentRatesApplyToOvertimeTypes') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                  <!-- Attendance Status -->
                  <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 px-4 py-3">
                        <h6 class="mb-0">
                            <i data-lucide="user-check" class="me-2" style="width: 20px; height: 20px;"></i>
                            <?= lang('WorkEntries.attendanceStatus') ?>
                        </h6>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="absent" 
                                       name="absent" 
                                       value="1" 
                                       <?= old('absent', $workEntry->absent) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="absent">
                                    <?= lang('WorkEntries.markAsAbsent') ?>
                                </label>
                            </div>
                            <div class="form-text"><?= lang('WorkEntries.absentEntireDay') ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="exception" class="form-label"><?= lang('WorkEntries.exceptionNotes') ?></label>
                            <textarea class="form-control" 
                                      id="exception" 
                                      name="exception" 
                                      rows="3" 
                                      placeholder="<?= lang('WorkEntries.addExceptionNotes') ?>"><?= old('exception', $workEntry->exception ?? '') ?></textarea>
                        </div>

                        <!-- Quick Time Calculation -->
                        <!-- <div class="alert alert-info border-0 bg-info bg-opacity-10">
                            <div class="d-flex">
                                <i data-lucide="calculator" class="text-info me-2 flex-shrink-0" style="width: 20px; height: 20px;"></i>
                                <div>
                                    <strong>Quick Calculation</strong><br>
                                    <small class="text-muted">
                                        <span id="calculatedTime">Use the clock in/out times to auto-calculate work hours</span>
                                    </small>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="calculateHours()">
                                            Calculate Hours
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        
      
        </div>

        <!-- Form Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body px-4 py-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="<?= url_to('payroll-work-entries-show', $workEntry->hash_id) ?>" class="btn btn-secondary">
                                    <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.cancel') ?>
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i data-lucide="save" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <?= lang('WorkEntries.saveChanges') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function calculateHours() {
    const clockIn = document.getElementById('clock_in').value;
    const clockOut = document.getElementById('clock_out').value;
    
    if (!clockIn || !clockOut) {
        document.getElementById('calculatedTime').innerHTML = '';
        return;
    }
    
    const clockInTime = new Date('2000-01-01 ' + clockIn);
    const clockOutTime = new Date('2000-01-01 ' + clockOut);
    
    if (clockOutTime <= clockInTime) {
        alert("<?= lang('WorkEntries.clockOutAfterClockIn') ?>");
        return;
    }
    
    const companyWorkHours = <?= $companyWorkSettings['daily_work_hours'] ?? 8 ?>;
    const companyBreakHours = <?= $companyWorkSettings['break_hours'] ?? 1 ?>;
    const workStartTime = new Date('2000-01-01 ' + '<?= $companyWorkSettings['work_start_time'] ?? '08:30' ?>');
    const workEndTime = new Date('2000-01-01 ' + '<?= $companyWorkSettings['work_end_time'] ?? '17:30' ?>');
    
    const diffMs = clockOutTime - clockInTime;
    const diffHours = diffMs / (1000 * 60 * 60);
    
    const workHours = Math.max(0, diffHours - companyBreakHours);
    
    let lateMinutes = 0;
    if (clockInTime > workStartTime) {
        const lateDiffMs = clockInTime - workStartTime;
        lateMinutes = Math.round(lateDiffMs / (1000 * 60)); 
    }
    
    let earlyMinutes = 0;
    if (clockOutTime < workEndTime) {
        const earlyDiffMs = workEndTime - clockOutTime;
        earlyMinutes = Math.round(earlyDiffMs / (1000 * 60));
    }
    
    document.getElementById('work_time').value = workHours.toFixed(2);
    document.getElementById('calculated_hours').value = Math.min(workHours, companyWorkHours).toFixed(2);
    document.getElementById('late_minutes').value = lateMinutes;
    document.getElementById('early_minutes').value = earlyMinutes;
    
    const overtimeHours = Math.max(0, workHours - companyWorkHours);
    if (overtimeHours > 0) {
        document.getElementById('calculated_overtime_hours').value = overtimeHours.toFixed(2);
    }
    
    document.getElementById('calculatedTime').innerHTML = `
        <div class="alert alert-info border-0 bg-info bg-opacity-10">
            <div class="d-flex align-items-start">
                <i data-lucide="calculator" class="text-info me-2 flex-shrink-0 mt-1" style="width: 16px; height: 16px;"></i>
                <div class="flex-grow-1">
                    <strong><?= lang('WorkEntries.timeCalculationTitle') ?>:</strong><br>
                    <div class="row mt-2 small">
                        <div class="col-md-6">
                            <strong><?= lang('WorkEntries.totalClockedTime') ?>:</strong> ${diffHours.toFixed(2)} <?= lang('WorkEntries.hoursShort') ?><br>
                            <strong><?= lang('WorkEntries.breakTime') ?>:</strong> ${companyBreakHours} <?= lang('WorkEntries.hoursShort') ?><br>
                            <strong><?= lang('WorkEntries.actualWorkTime') ?>:</strong> ${workHours.toFixed(2)} <?= lang('WorkEntries.hoursShort') ?><br>
                            <strong><?= lang('WorkEntries.regularHoursMax') ?>:</strong> ${Math.min(workHours, companyWorkHours).toFixed(2)} <?= lang('WorkEntries.hoursShort') ?>
                        </div>
                        <div class="col-md-6">
                            <strong><?= lang('WorkEntries.scheduledStart') ?>:</strong> <?= date('H:i', strtotime($companyWorkSettings['work_start_time'] ?? '08:30')) ?><br>
                            <strong><?= lang('WorkEntries.scheduledEnd') ?>:</strong> <?= date('H:i', strtotime($companyWorkSettings['work_end_time'] ?? '17:30')) ?><br>
                            <strong class="${lateMinutes > 0 ? 'text-warning' : 'text-success'}"><?= lang('WorkEntries.lateMinutes') ?>:</strong> ${lateMinutes} minutes<br>
                            <strong class="${earlyMinutes > 0 ? 'text-info' : 'text-success'}"><?= lang('WorkEntries.earlyMinutes') ?>:</strong> ${earlyMinutes} minutes
                            ${overtimeHours > 0 ? `<br><strong class="text-warning"><?= lang('WorkEntries.overtimeHoursLabel') ?>:</strong> ${overtimeHours.toFixed(2)} <?= lang('WorkEntries.hoursShort') ?>` : ''}
                        </div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i data-lucide="info" class="me-1" style="width: 12px; height: 12px;"></i>
                        <?= lang('WorkEntries.overtimeBreakdownNote') ?>
                    </small>
                </div>
            </div>
        </div>
    `;
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

document.getElementById('clock_in').addEventListener('change', function() {
    if (document.getElementById('clock_out').value) {
        calculateHours();
    }
});

document.getElementById('clock_out').addEventListener('change', function() {
    if (document.getElementById('clock_in').value) {
        calculateHours();
    }
});

document.getElementById('absent').addEventListener('change', function() {
    const isAbsent = this.checked;
    const timeInputs = ['clock_in', 'clock_out', 'work_time', 'calculated_hours', 'calculated_overtime_hours'];
    
    timeInputs.forEach(function(inputId) {
        const input = document.getElementById(inputId);
        if (isAbsent) {
            input.value = inputId === 'calculated_hours' ? '0' : '';
            input.disabled = true;
        } else {
            input.disabled = false;
        }
    });
});
function updateOvertimeTypes() {
    const isWeekend = document.getElementById('is_weekend').checked;
    const isHoliday = document.getElementById('is_holiday').checked;
    
    distributeOvertime();
}

function distributeOvertime() {
    const totalOvertime = parseFloat(document.getElementById('calculated_overtime_hours').value) || 0;
    const isWeekend = document.getElementById('is_weekend').checked;
    const isHoliday = document.getElementById('is_holiday').checked;
    
    document.getElementById('normal_days_overtime').value = '0';
    document.getElementById('weekend_overtime').value = '0';
    document.getElementById('holiday_overtime').value = '0';
    
    if (totalOvertime > 0) {
        if (isHoliday) {
            document.getElementById('holiday_overtime').value = totalOvertime.toFixed(2);
        } else if (isWeekend) {
            document.getElementById('weekend_overtime').value = totalOvertime.toFixed(2);
        } else {
            document.getElementById('normal_days_overtime').value = totalOvertime.toFixed(2);
        }
    }
}

function updateTotalOvertime() {
    const normalOvertime = parseFloat(document.getElementById('normal_days_overtime').value) || 0;
    const nightOvertime = parseFloat(document.getElementById('night_overtime').value) || 0;
    const weekendOvertime = parseFloat(document.getElementById('weekend_overtime').value) || 0;
    const holidayOvertime = parseFloat(document.getElementById('holiday_overtime').value) || 0;
    
    const totalOvertime = normalOvertime + nightOvertime + weekendOvertime + holidayOvertime;
    document.getElementById('calculated_overtime_hours').value = totalOvertime.toFixed(2);
    
    document.getElementById('summary-normal').textContent = normalOvertime.toFixed(2);
    document.getElementById('summary-night').textContent = nightOvertime.toFixed(2);
    document.getElementById('summary-weekend').textContent = weekendOvertime.toFixed(2);
    document.getElementById('summary-holiday').textContent = holidayOvertime.toFixed(2);
    document.getElementById('summary-total').textContent = totalOvertime.toFixed(2);
    
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    ['normal_days_overtime', 'night_overtime', 'weekend_overtime', 'holiday_overtime'].forEach(function(id) {
        document.getElementById(id).addEventListener('input', updateTotalOvertime);
    });
    
    updateTotalOvertime();
});
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    if (document.getElementById('absent').checked) {
        document.getElementById('absent').dispatchEvent(new Event('change'));
    }
    const clockInInput = document.getElementById('clock_in');
    const clockOutInput = document.getElementById('clock_out');
    
    if (clockInInput && clockOutInput) {
        clockInInput.addEventListener('change', calculateHours);
        clockOutInput.addEventListener('change', calculateHours);
        
        clockInInput.addEventListener('blur', calculateHours);
        clockOutInput.addEventListener('blur', calculateHours);
    }
});
</script>

<?= $this->endSection() ?>