<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-sm-down">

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
                        $status = strtolower((string) (($leave->status ?? null) ?: 'draft'));
                    ?>
                    <div class="mb-3 overflow-auto" style="max-width: 100%;">
                        <ul class="odoo-stepper flex-nowrap" style="min-width: max-content;">
                            <li class="step <?= $status === 'draft'   ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= $status === 'pending'  ? 'active' : '' ?>"><?= lang('Hr.pending') ?></li>
                            <li class="step <?= $status === 'approval' ? 'active' : '' ?>"><?= lang('Hr.approvalOrReject') ?></li>
                        </ul>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name"><?= lang('Hr.name') ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   readonly value="<?= old('name', $fullName ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="approver_name"><?= lang('Hr.directoryApprover') ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="approver_name"
                                   value="<?= old('approver_name', $departmentHeadFullname ?? '') ?>" readonly required>
                            <input type="hidden"  name="approver_employee_number" id="approver_employee_number"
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
                            <!-- Half-day badge shown dynamically via JS -->
                            <div id="halfDayBadge" class="mt-1" style="display:none;">
                                <span class="badge bg-info text-dark">
                                    <i data-lucide="clock" style="width:12px;height:12px;"></i>
                                    Half-day leave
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

                        <!-- Date Calculation Info -->
                        <div class="col-12">
                            <div id="dateInfo" style="display:none;">
                                <i data-lucide="info" class="me-1"></i>
                                <span>Calculated Leave Days (inclusive):</span>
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
                                <textarea class="form-control" id="reason" name="reason"><?= old('reason', $leave->reason ?? '') ?></textarea>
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
                        <button type="submit" class="btn btn-primary rounded-pill" id="confirmApprovalBtn">
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm me-2"
                                  role="status" aria-hidden="true"></span>
                            <?= lang('Hr.requestButton') ?>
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
            ? Object.keys(halfDaySettings).filter(code => halfDaySettings[code]?.is_half_day === true)
            : []
    );

    function isHalfDayDate(date) {
        return halfDayCodes.has(dayIndexToCode[date.getDay()]);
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
    function countWorkingDays(startDate, endDate) {
        if (!startDate || !endDate) return 0;

        const start = startDate instanceof Date ? new Date(startDate) : parseLocalDate(startDate);
        const end   = endDate instanceof Date   ? new Date(endDate)   : parseLocalDate(endDate);
        start.setHours(0, 0, 0, 0);
        end.setHours(0, 0, 0, 0);

        let count   = 0;
        let current = new Date(start);
        while (current <= end) {
            if (!isDisabledDate(current)) {
                count += isHalfDayDate(current) ? 0.5 : 1;
            }
            current.setDate(current.getDate() + 1);
        }
        return Math.round(count * 100) / 100; // avoid float drift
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

                const days = parseFloat(daysNeeded.value);
                if (!isNaN(days) && days >= 0.5) autoFillEndAndReturn();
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
        let accumulated = 0;
        let safety = 0;

        // ✅ Safety cap (~4 years of calendar days) — prevents an infinite loop
        // if working days/holidays are misconfigured (e.g. all days disabled).
        while (safety++ < 1500) {
            if (!isDisabledDate(current)) {
                accumulated = Math.round((accumulated + (isHalfDayDate(current) ? 0.5 : 1)) * 100) / 100;
                if (accumulated >= totalDays) return current;
            }
            current.setDate(current.getDate() + 1);
        }
        return current;
    }

    function autoFillEndAndReturn() {
        const days = parseFloat(daysNeeded.value);
        if (isNaN(days) || days < 0.5) return;

        const start = startDatePicker.selectedDates[0];
        if (!start) return;

        const end = getEndDate(start, days);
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

        const daysValue = parseFloat(daysNeeded.value) || 0;
        const isHalfDay = (daysValue % 1 === 0.5);

        // Show/hide half-day badge
        halfDayBadge.style.display = isHalfDay ? 'block' : 'none';
        if (isHalfDay) lucide.createIcons();

        if (!startVal || !endVal) {
            dateInfoEl.style.display = 'none';
            validateRequest();
            return;
        }

        // ✅ FIXED: parse as LOCAL dates (new Date('Y-m-d') was UTC)
        const calcDays = countWorkingDays(parseLocalDate(startVal), parseLocalDate(endVal));
        const diff     = Math.round((calcDays - daysValue) * 100) / 100;
        const isExact  = Math.abs(diff) < 0.01;

        // Always show "X of Y days" so the user sees both numbers
        calcDaysEl.textContent = `${calcDays} of ${daysValue} day(s)`;
        dayStatusEl.style.display = 'inline';

        if (isExact) {
            dayStatusEl.innerHTML = ' <span class="text-success fw-semibold">✓ Correct</span>';
            dayStatusEl.className = '';
        } else if (diff > 0) {
            dayStatusEl.innerHTML = ` <span class="text-danger fw-semibold">↑ ${diff} day(s) over — shorten the date range</span>`;
            dayStatusEl.className = '';
        } else {
            const short = Math.abs(diff);
            dayStatusEl.innerHTML = ` <span class="text-warning fw-semibold">↓ ${short} day(s) short — extend the end date</span>`;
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
        const daysValue    = parseFloat(daysNeeded.value);
        const daysEntered  = !isNaN(daysValue) && daysValue >= 0.5;

        if (!typeSelected || !daysEntered) {
            confirmBtn.disabled = true;
            return;
        }

        // Validate that daysValue is a multiple of 0.5
        if ((daysValue * 2) % 1 !== 0) {
            confirmBtn.disabled = true;
            return;
        }

        const selectedText      = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase() ?? '';
        const selectedLeaveType = leaveTypes.find(t => t.id == leaveType.value);

        // ── Block if calendar span covers MORE than requested days ──────────────
        const startVal = startDatePicker.element.value;
        const endVal   = endDatePicker.element.value;
        if (startVal && endVal) {
            const calcDays = countWorkingDays(parseLocalDate(startVal), parseLocalDate(endVal));
            const diff     = Math.round((calcDays - daysValue) * 100) / 100;
            if (diff > 0.01) {
                // ✅ FIXED: this was `confirmBtn.disabled = false;` which let
                // over-length ranges through. Must be `true`.
                confirmBtn.disabled = true;
                return;
            }
        }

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
        if (selectedText === 'annual leave' && daysValue > parseFloat(leaveBalance)) {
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