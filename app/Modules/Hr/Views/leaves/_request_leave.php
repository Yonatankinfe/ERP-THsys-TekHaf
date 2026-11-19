<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade lv-application-modal" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <form id="rejectForm"
              hx-post="<?= $adminLink . 'request-approval/' . esc($employee->hash_id) ?>"
              hx-target="#modal-response"
              hx-swap="innerHTML"
              hx-disabled-elt="#confirmApprovalBtn"
              hx-indicator="#loading-spinner"
              hx-encoding="multipart/form-data"
              enctype="multipart/form-data">

            <?= csrf_field() ?>

            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.leaveApplicationForm') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                            data-bs-dismiss="modal" aria-label="<?= lang('Hr.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">

                    <div id="modal-response"></div>

                    <style>
                        @media (max-width: 576px) {
                            .odoo-stepper { flex-wrap: nowrap; }
                            .odoo-stepper .step {
                                min-width: 90px;
                                padding: 8px 12px 8px 20px;
                                font-size: 0.85rem;
                            }
                        }
                    </style>

                    <?php
                        $status = strtolower((string) (($leave->status ?? null) ?: \App\Modules\Hr\Constants\LeaveConstants::STATUS_DRAFT));
                    ?>
                    <div class="mb-3 overflow-auto d-none" style="max-width: 100%;">
                        <ul class="odoo-stepper flex-nowrap" style="min-width: max-content;">
                            <li class="step <?= $status === \App\Modules\Hr\Constants\LeaveConstants::STATUS_DRAFT ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= $status === \App\Modules\Hr\Constants\LeaveConstants::STATUS_PENDING ? 'active' : '' ?>"><?= lang('Hr.pending') ?></li>
                            <li class="step <?= $status === \App\Modules\Hr\Constants\LeaveConstants::STEP_APPROVAL ? 'active' : '' ?>"><?= lang('Hr.approvalOrReject') ?></li>
                        </ul>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="lv-person-field">
                                <label class="lv-person-label" for="name"><i data-lucide="user-round" aria-hidden="true"></i><?= lang('Hr.name') ?> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control lv-person-input" id="name" name="name"
                                       readonly value="<?= old('name', $fullName ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="lv-person-field">
                                <label class="lv-person-label" for="approver_name"><i data-lucide="user-check" aria-hidden="true"></i><?= lang('Hr.directoryApprover') ?> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control lv-person-input" id="approver_name"
                                       value="<?= old('approver_name', $departmentHeadFullname ?? '') ?>" readonly required>
                            </div>
                            <input type="hidden" name="approver_employee_number" id="approver_employee_number"
                                   value="<?= old('approver_employee_number', $departmentHeadFullnameEmployeeIdNumber ?? '') ?>">
                            <input type="hidden" id="gender" name="gender"
                                   value="<?= old('gender', $employee->gender ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="leave_type"><?= lang('Hr.leaveType') ?> <span class="text-danger">*</span></label>
                            <select class="form-select" id="leave_type" name="leave_type" required>
                                <option value=""><?= lang('Hr.selectLeaveType') ?></option>
                                <?php foreach ($leaveTypes as $type): ?>
                                    <option value="<?= esc($type->id) ?>"
                                        <?= old('leave_type', $leave->leave_type ?? '') == $type->id ? 'selected' : '' ?>>
                                        <?= esc($type->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="days_needed"><?= lang('Hr.daysNeeded') ?> <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="days_needed" name="days_needed"
                                   min="0.5" step="0.5"
                                   value="<?= old('days_needed', $leave->days_needed ?? '') ?>" required>
                            <div id="halfDayBadge" class="mt-1" style="display:none;">
                                <span class="badge bg-info text-dark">
                                    <i data-lucide="clock" style="width:12px;height:12px;"></i>
                                    <?= lang('Hr.halfDayLeave') ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="start_date"><?= lang('Hr.startDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date"
                                   value="<?= old('start_date', $leave->start_date ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="end_date"><?= lang('Hr.endDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date"
                                   value="<?= old('end_date', $leave->end_date ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="return_date"><?= lang('Hr.returningDay') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="return_date" name="return_date"
                                   value="<?= old('return_date', $leave->return_date ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <div id="dateInfo" style="display:none;" role="status" aria-live="polite">
                                <i data-lucide="info" class="me-1"></i>
                                <span><?= lang('Hr.calculatedLeaveDays') ?>:</span>
                                <span id="calcDays">-</span>
                                <span id="dayStatus" style="display:none;"></span>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-underline mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-normal" id="address-tab"
                                    data-bs-toggle="tab" data-bs-target="#address-tab-pane"
                                    type="button" role="tab" aria-controls="address-tab-pane" aria-selected="true">
                                <i data-lucide="map-pin"></i> <?= lang('Hr.address') ?>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-normal" id="reason-tab"
                                    data-bs-toggle="tab" data-bs-target="#reason-tab-pane"
                                    type="button" role="tab" aria-controls="reason-tab-pane" aria-selected="false">
                                <i data-lucide="file-text"></i> <?= lang('Hr.reason') ?>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="address-tab-pane"
                             role="tabpanel" aria-labelledby="address-tab" tabindex="0">
                            <div class="col-md-12 mb-2">
                                <label for="phone_number"><?= lang('Hr.phoneNumber') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text">+251</span>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number"
                                           value="<?= old('phone_number', $leave->phone_number ?? '') ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="city"><?= lang('Hr.city') ?></label>
                                    <input type="text" class="form-control" id="city" name="city"
                                           value="<?= old('city', $leave->city ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="kebele_wereda"><?= lang('Hr.kebeleWereda') ?></label>
                                    <input type="text" class="form-control" id="kebele_wereda" name="kebele_wereda"
                                           value="<?= old('kebele_wereda', $leave->kebele_wereda ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="house_number"><?= lang('Hr.houseNo') ?></label>
                                    <input type="text" class="form-control" id="house_number" name="house_number"
                                           value="<?= old('house_number', $leave->house_number ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reason-tab-pane"
                             role="tabpanel" aria-labelledby="reason-tab" tabindex="0">
                            <div class="col-md-12">
                                <label for="reason"><?= lang('Hr.reason') ?></label>
                                <textarea class="form-control" id="reason" name="reason" rows="3"><?= old('reason', $leave->reason ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                </div><!-- /.modal-body -->

                <div class="modal-footer border-top-0">
                    <?php if ('N/B' == $departmentHeadFullname): ?>
                        <div class="alert alert-warning d-flex align-items-center w-100" role="alert">
                            <i data-lucide="alert-triangle" class="me-2"></i>
                            <div>
                                <?= lang('Hr.needApproverMessage') ?: 'You must have an assigned approver to submit a request.' ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary rounded-pill" id="confirmApprovalBtn" disabled>
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm me-2"
                                  role="status" aria-hidden="true"></span>
                            <?= lang('Hr.save') ?>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-light rounded-pill"
                            data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancelButton') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .lv-application-modal .modal-dialog {
        max-width: 860px;
        margin: 1.75rem auto;
    }
    .lv-application-modal .modal-dialog-centered::before {
        display: none !important;
        height: 0 !important;
    }
    .lv-application-modal form {
        width: 100%;
        height: auto !important;
        min-height: 0 !important;
    }
    .lv-application-modal .modal-content {
        height: auto !important;
        min-height: 0 !important;
        font-family: 'Roboto', 'Segoe UI', Arial, sans-serif;
        font-size: .875rem;
    }
    .lv-application-modal .modal-body {
        flex: 0 0 auto !important;
        min-height: 0 !important;
        padding-bottom: 0.75rem;
    }
    .lv-application-modal .tab-content,
    .lv-application-modal .tab-pane {
        min-height: 0 !important;
    }
    .lv-application-modal #confirmApprovalBtn,
    .lv-application-modal #confirmApprovalBtn:hover,
    .lv-application-modal #confirmApprovalBtn:focus,
    .lv-application-modal #confirmApprovalBtn:active {
        box-shadow: none !important;
        transform: none !important;
        transition: none !important;
    }
    .lv-application-modal #confirmApprovalBtn:hover:not(:disabled) {
        color: var(--bs-btn-color);
        border-color: var(--bs-btn-border-color);
        background-color: var(--bs-btn-bg);
    }
    .lv-application-modal .modal-title {
        color: var(--erp-text, #202124);
        font-size: 1rem;
        font-weight: 600;
    }
    .lv-person-field {
        height: 100%;
        padding: .7rem .85rem;
        border: 1px solid var(--erp-border, #eceff1);
        border-radius: var(--erp-radius-md, 12px);
        background: var(--erp-surface, #fff);
    }
    .lv-person-label {
        display: flex;
        align-items: center;
        gap: .4rem;
        margin-bottom: .4rem;
        color: var(--erp-text-muted, #5f6368);
        font-size: .75rem;
        font-weight: 500;
    }
    .lv-person-label [data-lucide] {
        width: 14px;
        height: 14px;
        color: var(--erp-primary, #0b57d0);
    }
    .lv-person-input,
    .lv-person-input[readonly] {
        min-height: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        color: var(--erp-text, #202124);
        background: transparent;
        box-shadow: none;
        font-size: .95rem;
        font-weight: 600;
        line-height: 1.4;
    }
</style>

<script>
    lucide.createIcons();

    // ── Working Day Config ──────────────────────────────────────────────────────
    const workingDays     = <?= json_encode($workingDays ?? []) ?>;
    const holidayDates    = <?= json_encode($holidayDates ?? []) ?>;
    const halfDaySettings = <?= json_encode($halfDaySettings ?? []) ?>;

    const dayNameToIndex = {
        'Sun': 0, 'Mon': 1, 'Tue': 2, 'Wed': 3,
        'Thu': 4, 'Fri': 5, 'Sat': 6
    };
    const dayIndexToCode = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    // ✅ Normalize working days so 'mon', 'MONDAY', 'Mon' all work.
    const workingDayIndexes = new Set(
        (Array.isArray(workingDays) ? workingDays : [])
            .map(d => String(d).trim())
            .filter(Boolean)
            .map(d => d.charAt(0).toUpperCase() + d.slice(1, 3).toLowerCase())
            .map(code => dayNameToIndex[code])
            .filter(i => i !== undefined)
    );
    // Safety: if config arrives empty/broken, don't disable every single day
    if (workingDayIndexes.size === 0) {
        [1, 2, 3, 4, 5].forEach(i => workingDayIndexes.add(i)); // default Mon–Fri
    }

    // ✅ FIXED: normalize holidays into a Set of 'YYYY-MM-DD' strings.
    // Works whether PHP sends plain strings, datetimes, or objects with a date key.
    const holidaySet = new Set(
        (Array.isArray(holidayDates) ? holidayDates : [])
            .map(d => {
                if (!d) return '';
                if (typeof d === 'string') return d.slice(0, 10);
                if (typeof d === 'object') return String(d.date ?? d.start_date ?? '').slice(0, 10);
                return '';
            })
            .filter(Boolean)
    );

    // Normalize half-day settings into a Set of day codes, e.g. {'Sat'}
    const halfDayCodes = new Set(
        (halfDaySettings && typeof halfDaySettings === 'object' && !Array.isArray(halfDaySettings))
            ? Object.entries(halfDaySettings)
                .filter(([, settings]) => [true, 1, '1', 'true'].includes(settings?.is_half_day))
                .map(([day]) => day.charAt(0).toUpperCase() + day.slice(1, 3).toLowerCase())
                .filter(code => dayNameToIndex[code] !== undefined)
            : []
    );

    function isHalfDayDate(date) {
        return halfDayCodes.has(dayIndexToCode[date.getDay()]);
    }

    function toHalfDayUnits(value) {
        if (value === '' || value === null || value === undefined) return null;
        const numericValue = Number(value);
        if (!Number.isFinite(numericValue)) return null;
        const units = Math.round(numericValue * 2);
        return Math.abs((numericValue * 2) - units) < 0.000001 ? units : null;
    }

    function formatHalfDayUnits(units) {
        return Number.isInteger(units / 2) ? String(units / 2) : (units / 2).toFixed(1);
    }

    // ── FIXED: timezone-safe date helpers ───────────────────────────────────────
    // The old code used date.toISOString(), which converts to UTC. In UTC+3 that
    // shifts local midnight back 3 hours → holidays were checked/disabled on the
    // WRONG (previous) day. Always build the string from LOCAL components.
    function toLocalDateString(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    // new Date('2025-01-07') parses as UTC midnight — parse as LOCAL instead.
    function parseLocalDate(str) {
        const [y, m, d] = String(str).split('-').map(Number);
        return new Date(y, m - 1, d);
    }

    function isDisabledDate(date) {
        if (!workingDayIndexes.has(date.getDay())) return true;
        return holidaySet.has(toLocalDateString(date));   // ✅ local-safe comparison
    }

    /**
     * Count working-day units between two dates (inclusive).
     * Accepts Date objects or 'YYYY-MM-DD' strings. Half-days count as 0.5.
     */
    function countWorkingDayUnits(startDate, endDate) {
        if (!startDate || !endDate) return 0;

        const start = startDate instanceof Date ? new Date(startDate) : parseLocalDate(startDate);
        const end   = endDate instanceof Date   ? new Date(endDate)   : parseLocalDate(endDate);
        start.setHours(0, 0, 0, 0);
        end.setHours(0, 0, 0, 0);

        let halfDayUnits = 0;
        let current = new Date(start);
        while (current <= end) {
            if (!isDisabledDate(current)) {
                halfDayUnits += isHalfDayDate(current) ? 1 : 2;
            }
            current.setDate(current.getDate() + 1);
        }
        return halfDayUnits;
    }

    /**
     * Advance from startDate by exactly `daysToAdd` working-day units.
     * (Kept for compatibility — currently unused, auto-fill uses getEndDate.)
     */
    function addWorkingDays(startDate, daysToAdd) {
        const date = startDate instanceof Date ? new Date(startDate) : parseLocalDate(startDate);
        date.setHours(0, 0, 0, 0);
        let remaining = daysToAdd;

        while (remaining > 0.001) {
            date.setDate(date.getDate() + 1);
            if (!isDisabledDate(date)) {
                remaining = Math.round((remaining - (isHalfDayDate(date) ? 0.5 : 1)) * 100) / 100;
            }
        }
        return date;
    }

    function nextWorkingDay(date) {
        let next = new Date(date);
        next.setHours(0, 0, 0, 0);
        do {
            next.setDate(next.getDate() + 1);
        } while (isDisabledDate(next));
        return next;
    }

    // ── Flatpickr Config ────────────────────────────────────────────────────────
    const flatpickrConfig = {
        dateFormat : "Y-m-d",
        locale     : { firstDayOfWeek: 1 },
        disable    : [date => isDisabledDate(date)],
        // ✅ Native mobile pickers ignore `disable` entirely — force flatpickr
        //    on phones so holidays/weekends are actually unselectable.
        disableMobile: true,
    };

    const startDatePicker = flatpickr("#start_date", {
        ...flatpickrConfig,
        onChange(selectedDates) {
            const startDate = selectedDates[0];
            if (startDate) {
                endDatePicker.set('minDate', startDate);
                returnDatePicker.set('minDate', startDate);

                if (endDatePicker.selectedDates[0] && endDatePicker.selectedDates[0] < startDate) {
                    endDatePicker.clear();
                    returnDatePicker.clear();
                }

                if ((toHalfDayUnits(daysNeeded.value) ?? 0) >= 1) autoFillEndAndReturn();
            }
            updateDateCalculation();
        }
    });

    const endDatePicker = flatpickr("#end_date", {
        ...flatpickrConfig,
        onChange(selectedDates) {
            const endDate = selectedDates[0];
            if (endDate) {
                returnDatePicker.set('minDate', endDate);
                if (returnDatePicker.selectedDates[0] && returnDatePicker.selectedDates[0] < endDate) {
                    returnDatePicker.clear();
                }
            }
            updateDateCalculation();
        }
    });

    const returnDatePicker = flatpickr("#return_date", {
        ...flatpickrConfig,
        onChange() { updateDateCalculation(); }
    });

    /**
     * Walk forward from startDate, accumulating working-day units (0.5 for half-days),
     * and return the date where the total exactly reaches `totalDays`.
     */
    function getEndDate(startDate, totalDays) {
        const current = startDate instanceof Date ? new Date(startDate) : parseLocalDate(startDate);
        current.setHours(0, 0, 0, 0);
        const targetUnits = toHalfDayUnits(totalDays);
        if (targetUnits === null || targetUnits < 1) return current;
        let accumulatedUnits = 0;
        let safety = 0;

        // ✅ Safety cap (~4 years of calendar days) — prevents an infinite loop
        // if working days/holidays are misconfigured (e.g. all days disabled).
        while (safety++ < 1500) {
            if (!isDisabledDate(current)) {
                accumulatedUnits += isHalfDayDate(current) ? 1 : 2;
                if (accumulatedUnits >= targetUnits) return current;
            }
            current.setDate(current.getDate() + 1);
        }
        return current;
    }

    function autoFillEndAndReturn() {
        const daysUnits = toHalfDayUnits(daysNeeded.value);
        if (daysUnits === null || daysUnits < 1) return;

        const start = startDatePicker.selectedDates[0];
        if (!start) return;

        const end = getEndDate(start, daysUnits / 2);
        endDatePicker.setDate(end);
        returnDatePicker.setDate(nextWorkingDay(end));
    }

    // ── Date Calculation Display ────────────────────────────────────────────────
    function updateDateCalculation() {
        const startVal = startDatePicker.element.value;
        const endVal   = endDatePicker.element.value;

        const dateInfoEl   = document.getElementById('dateInfo');
        const calcDaysEl   = document.getElementById('calcDays');
        const dayStatusEl  = document.getElementById('dayStatus');
        const halfDayBadge = document.getElementById('halfDayBadge');

        const requestedUnits = toHalfDayUnits(daysNeeded.value);
        const isHalfDay = requestedUnits !== null && requestedUnits % 2 === 1;

        // Show/hide half-day badge
        halfDayBadge.style.display = isHalfDay ? 'block' : 'none';
        if (isHalfDay) lucide.createIcons();

        if (!startVal || !endVal) {
            dateInfoEl.style.display = 'none';
            validateRequest();
            return;
        }

        // ✅ FIXED: parse as LOCAL dates (new Date('Y-m-d') was UTC)
        const calendarUnits = countWorkingDayUnits(parseLocalDate(startVal), parseLocalDate(endVal));
        // The request quantity may include a half day on a normal full workday.
        // In that case the final working date is the partial day in the range.
        const calculatedUnits = requestedUnits !== null
            && calendarUnits === requestedUnits + 1
                ? requestedUnits
                : calendarUnits;
        const diffUnits = requestedUnits === null ? 0 : calculatedUnits - requestedUnits;
        const isExact = requestedUnits !== null && diffUnits === 0;

        // Show the calculated amount and requested amount without float comparisons.
        calcDaysEl.textContent = requestedUnits === null
            ? `${formatHalfDayUnits(calendarUnits)} work day(s) in range`
            : `${formatHalfDayUnits(calculatedUnits)} of ${formatHalfDayUnits(requestedUnits)} day(s)`;
        dayStatusEl.style.display = 'inline';

        if (requestedUnits === null) {
            dayStatusEl.innerHTML = ' <span class="text-muted">Enter a duration in 0.5-day increments.</span>';
        } else if (isExact) {
            dayStatusEl.innerHTML = ' <span class="text-success fw-semibold">✓ Correct</span>';
            dayStatusEl.className = '';
        } else if (diffUnits > 0) {
            dayStatusEl.innerHTML = ` <span class="text-warning fw-semibold">↑ ${formatHalfDayUnits(diffUnits)} day(s) over the date range. You can still submit this request.</span>`;
            dayStatusEl.className = '';
        } else {
            dayStatusEl.innerHTML = ` <span class="text-warning fw-semibold">↓ ${formatHalfDayUnits(Math.abs(diffUnits))} day(s) short of the date range. You can still submit this request.</span>`;
            dayStatusEl.className = '';
        }

        dateInfoEl.style.display = 'block';
        validateRequest();
    }

    // ── PHP → JS data ───────────────────────────────────────────────────────────
    const leaveBalance  = <?= json_encode($leaveBalance ?? 0) ?>;
    const leaveTypes    = <?= json_encode($leaveTypes) ?>;
    const morningLeave  = <?= json_encode($morningLeave ?? null) ?>;
    const marriageLeave = <?= json_encode($marriageLeave ?? null) ?>;

    // ── Form elements ───────────────────────────────────────────────────────────
    const confirmBtn = document.getElementById('confirmApprovalBtn');
    const leaveType  = document.getElementById('leave_type');
    const daysNeeded = document.getElementById('days_needed');
    const gender     = document.getElementById('gender')?.value ?? '';

    // ✅ GUARD: button doesn't exist when approver is 'N/B' —
    // the old code crashed here and killed all the date logic below it.
    if (confirmBtn) confirmBtn.disabled = true;

    // ── Validation ──────────────────────────────────────────────────────────────
    function validateRequest() {
        if (!confirmBtn) return; // no submit button → nothing to validate

        const typeSelected = leaveType.value.trim() !== '';
        const startDateSelected = startDatePicker.element.value.trim() !== '';
        const daysValue    = Number(daysNeeded.value);
        const daysInHalfUnits = toHalfDayUnits(daysNeeded.value);
        const daysEntered  = Number.isFinite(daysValue) && daysInHalfUnits !== null && daysInHalfUnits >= 1;

        if (!typeSelected || !startDateSelected || !daysEntered) {
            confirmBtn.disabled = true;
            return;
        }

        const selectedText      = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase() ?? '';
        const selectedLeaveType = leaveTypes.find(t => t.id == leaveType.value);

        // ── Maternity ───────────────────────────────────────────────────────────
        if (selectedText.includes('maternity')) {
            if (gender.toLowerCase() === 'male') {
                confirmBtn.disabled = true;
                alert('Male employees are not allowed to apply for maternity leave.');
                return;
            }
            if (selectedLeaveType) {
                const maxDays = parseFloat(selectedLeaveType.max_days_per_year);
                if (daysValue > maxDays) {
                    confirmBtn.disabled = true;
                    alert(`Maternity leave is limited to ${maxDays} days.`);
                    return;
                }
            }
        }

        // ── Paternity ───────────────────────────────────────────────────────────
        if (selectedText.includes('paternity')) {
            if (gender.toLowerCase() === 'female') {
                confirmBtn.disabled = true;
                alert('Female employees are not allowed to apply for paternity leave.');
                return;
            }
            if (selectedLeaveType) {
                const maxDays = parseFloat(selectedLeaveType.max_days_per_year);
                if (daysValue > maxDays) {
                    confirmBtn.disabled = true;
                    alert(`Paternity leave is limited to ${maxDays} days.`);
                    return;
                }
            }
        }

        // ── Annual leave balance ────────────────────────────────────────────────
        if (selectedText === <?= json_encode(\App\Modules\Hr\Constants\LeaveConstants::TYPE_ANNUAL) ?> && daysValue > parseFloat(leaveBalance)) {
            confirmBtn.disabled = true;
            return;
        }

        // Morning leave cap
        if (selectedLeaveType && morningLeave && selectedLeaveType.id === morningLeave.id) {
            const maxDays = parseFloat(selectedLeaveType.max_days_per_year);
            if (!isNaN(maxDays) && daysValue > maxDays) {
                confirmBtn.disabled = true;
                alert(`Morning leave is limited to ${maxDays} days.`);
                return;
            }
        }

        // ── Marriage leave cap ──────────────────────────────────────────────────
        if (selectedLeaveType && marriageLeave && selectedLeaveType.id === marriageLeave.id) {
            const maxDays = parseFloat(selectedLeaveType.max_days_per_year);
            if (!isNaN(maxDays) && daysValue > maxDays) {
                confirmBtn.disabled = true;
                alert(`Marriage leave is limited to ${maxDays} days.`);
                return;
            }
        }

        confirmBtn.disabled = false;
    }

    // ── Event listeners ─────────────────────────────────────────────────────────
    leaveType.addEventListener('change', validateRequest);
    startDatePicker.element.addEventListener('input', validateRequest);
    startDatePicker.element.addEventListener('change', validateRequest);

    daysNeeded.addEventListener('input', () => {
        if (startDatePicker.selectedDates[0]) autoFillEndAndReturn();
        updateDateCalculation();
        validateRequest();
    });

    // ── Init ────────────────────────────────────────────────────────────────────
    updateDateCalculation();
    validateRequest();
</script>

<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form && form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
            const responseDiv = document.getElementById("modal-response");
            if (responseDiv) responseDiv.innerHTML = '';
        }
    });

    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form && form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
    });
</script>
