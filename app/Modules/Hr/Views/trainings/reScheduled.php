<?php 
use Bonfire\Users\Models\UserModel;
?>

<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .nav-underline .nav-link { color: #6c757d; }
    .nav-underline .nav-link.active { color: #0d6efd; font-weight: 600; }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/trainings') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToDashboard') ?>
            </a>
            <h2 class="fw-bold mb-0"><?= lang('Hr.reschedule') ?></h2>
        </div>
    </div>
</x-page-head>

<form action="<?= $adminLink.'/reScheduleTraning/' . $training->hash_id ?>" method="post" id="trainingForm">
    <?= csrf_field() ?>

    <!-- Step 1: Training Essentials -->
    <x-admin-box>
        <div class="p-3">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">1</span>
                <?= lang('Hr.trainingEssentials') ?>
            </h5>
            
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label fw-bold text-secondary small">
                        <?= lang('Hr.courseName') ?> <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" class="form-control rounded-3 px-3 py-2" placeholder="<?= lang('Hr.courseExample') ?>" value="<?= esc($training->name) ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold text-secondary small"><?= lang('Hr.trainingCategory') ?></label>
                    <select name="type" class="form-select rounded-3 px-3 py-2">
                        <option value="internal" <?= $training->type === 'internal' ? 'selected' : '' ?>><?= lang('Hr.internalWorkshop') ?></option>
                        <option value="external" <?= $training->type === 'external' ? 'selected' : '' ?>><?= lang('Hr.externalCourse') ?></option>
                        <option value="online" <?= $training->type === 'online' ? 'selected' : '' ?>><?= lang('Hr.onlineWebinar') ?></option>
                    </select>
                </div>
                
                <div class="col-12">
                    <label class="form-label fw-bold text-secondary small"><?= lang('Hr.learningStrategy') ?> <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-project-diagram text-muted"></i></span>
                        <select name="strategy" class="form-select border-start-0 ps-0" required>
                            <option value="" disabled><?= lang('Hr.selectStrategy') ?></option>
                            <optgroup label="<?= lang('Hr.onTheJobTraining') ?>">
                                <option value="Observation/Demonstration" <?= $training->strategy === 'Observation/Demonstration' ? 'selected' : '' ?>><?= lang('Hr.observationDemonstration') ?></option>
                                <option value="Delegation" <?= $training->strategy === 'Delegation' ? 'selected' : '' ?>><?= lang('Hr.delegation') ?></option>
                                <option value="Coaching" <?= $training->strategy === 'Coaching' ? 'selected' : '' ?>><?= lang('Hr.coaching') ?></option>
                                <option value="Mentoring" <?= $training->strategy === 'Mentoring' ? 'selected' : '' ?>><?= lang('Hr.mentoring') ?></option>
                            </optgroup>
                            <optgroup label="<?= lang('Hr.selfManagedLearning') ?>">
                                <option value="E-Learning" <?= $training->strategy === 'E-Learning' ? 'selected' : '' ?>><?= lang('Hr.eLearning') ?></option>
                                <option value="Reading" <?= $training->strategy === 'Reading' ? 'selected' : '' ?>><?= lang('Hr.readingSelfStudy') ?></option>
                                <option value="Further Education" <?= $training->strategy === 'Further Education' ? 'selected' : '' ?>><?= lang('Hr.furtherEducation') ?></option>
                            </optgroup>
                            <optgroup label="<?= lang('Hr.tutorLed') ?>">
                                <option value="Training Course" <?= $training->strategy === 'Training Course' ? 'selected' : '' ?>><?= lang('Hr.trainingCourseWorkshop') ?></option>
                                <option value="Seminar" <?= $training->strategy === 'Seminar' ? 'selected' : '' ?>><?= lang('Hr.seminarConference') ?></option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary small"><?= lang('Hr.startDate') ?> <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="far fa-calendar-alt"></i></span>
                        <input type="text" name="start_date" id="start_date" class="form-control date-picker" placeholder="<?= lang('Hr.selectStartDate') ?>" value="<?= esc($training->start_date) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary small"><?= lang('Hr.endDate') ?> <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="far fa-calendar-check"></i></span>
                        <input type="text" name="end_date" id="end_date" class="form-control date-picker" placeholder="<?= lang('Hr.selectEndDate') ?>" value="<?= esc($training->end_date) ?>" required>
                    </div>
                </div>
            </div>
        </div>

    <!-- Step 2: Tabs (Justification + Details) -->
    <div class="mt-4">
            <div class="p-3">
                <ul class="nav nav-underline mb-3 border-bottom" id="trainingTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-normal" id="justification-tab" data-bs-toggle="tab" data-bs-target="#justification-pane" type="button">
                            <i class="fas fa-pen me-1"></i> <?= lang('Hr.justification') ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-normal" id="details-tab" data-bs-toggle="tab" data-bs-target="#details-pane" type="button">
                            <i class="fas fa-info-circle me-1"></i> <?= lang('Hr.planningDetails') ?>
                        </button>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="justification-pane">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold"><?= lang('Hr.trainingObjective') ?></label>
                            <textarea name="justification" id="justificationTextarea" class="form-control" rows="5" placeholder="<?= lang('Hr.justificationPlaceholder') ?>" required><?= esc($training->justification) ?></textarea>
                            <div class="form-text text-end mt-2">
                                <span id="charCount">0</span>/<?= lang('Hr.characters') ?> 
                                <span id="charWarning" class="text-danger ms-2"><?= lang('Hr.minCharsRequired', [100]) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="details-pane">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold"><?= lang('Hr.planType') ?></label>
                                <select name="plan_type" class="form-select">
                                    <option value="" disabled><?= lang('Hr.selectPlanType') ?></option>
                                    <option value="short_term" <?= $training->plan_type === 'short_term' ? 'selected' : '' ?>><?= lang('Hr.shortTerm') ?></option>
                                    <option value="long_term" <?= $training->plan_type === 'long_term' ? 'selected' : '' ?>><?= lang('Hr.longTerm') ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary small fw-bold"><?= lang('Hr.locationMode') ?></label>
                                <select name="mode" class="form-select">
                                    <option value="" disabled><?= lang('Hr.selectMode') ?></option>
                                    <option value="Online" <?= $training->mode === 'Online' ? 'selected' : '' ?>><?= lang('Hr.onlineELearning') ?></option>
                                    <option value="In-Person" <?= $training->mode === 'In-Person' ? 'selected' : '' ?>><?= lang('Hr.inPerson') ?></option>
                                    <option value="Hybrid" <?= $training->mode === 'Hybrid' ? 'selected' : '' ?>><?= lang('Hr.hybrid') ?></option>
                                    <option value="On-the-Job" <?= $training->mode === 'On-the-Job' ? 'selected' : '' ?>><?= lang('Hr.onTheJob') ?></option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-secondary small fw-bold"><?= lang('Hr.trainingProvider') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                    <input type="text" name="provider" class="form-control" placeholder="<?= lang('Hr.providerExample') ?>" value="<?= esc($training->provider) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-secondary small fw-bold"><?= lang('Hr.estimatedCost') ?> (ETB)</label>
                                <div class="input-group">
                                    <span class="input-group-text">ETB</span>
                                    <input type="number" name="estimated_cost" class="form-control" placeholder="0.00" step="0.01" value="<?= esc($training->estimated_cost) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-admin-box>
    </div>
    <x-admin-box>
    <!-- Venue & Setup for External -->
    <div class="col-lg-7">
        <div class="card border-0 h-100">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                    <i data-lucide="map-pin" class="text-success me-2"></i> <?= lang('Hr.venueSetup') ?>
                </h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary"><?= lang('Hr.placeLocation') ?></label>
                        <input type="text" 
                            class="form-control" 
                            name="place" 
                            placeholder="<?= lang('Hr.locationPlaceholder') ?>"
                            value="<?= htmlspecialchars($traningVenueAndRefreshmentDetails->place ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary"><?= lang('Hr.seatingArrangement') ?></label>
                        <select class="form-select" name="seating_arrangement">
                            <option value="<?= lang('Hr.uShape') ?>" 
                                    <?= ($traningVenueAndRefreshmentDetails->seating_arrangement ?? '') === lang('Hr.uShape') ? 'selected' : '' ?>>
                                <?= lang('Hr.uShape') ?>
                            </option>
                            <option value="<?= lang('Hr.classroom') ?>" 
                                    <?= ($traningVenueAndRefreshmentDetails->seating_arrangement ?? '') === lang('Hr.classroom') ? 'selected' : '' ?>>
                                <?= lang('Hr.classroom') ?>
                            </option>
                            <option value="<?= lang('Hr.theater') ?>" 
                                    <?= ($traningVenueAndRefreshmentDetails->seating_arrangement ?? '') === lang('Hr.theater') ? 'selected' : '' ?>>
                                <?= lang('Hr.theater') ?>
                            </option>
                            <option value="<?= lang('Hr.roundTables') ?>" 
                                    <?= ($traningVenueAndRefreshmentDetails->seating_arrangement ?? '') === lang('Hr.roundTables') ? 'selected' : '' ?>>
                                <?= lang('Hr.roundTables') ?>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card border-0 shadow-sm bg-body-tertiary h-100">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                    <i data-lucide="coffee" class="text-warning me-2"></i> <?= lang('Hr.services') ?>
                </h5>
                <div class="row g-3">
                <!-- Refreshments -->
                <div class="col-6">
                    <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center h-100">
                        <label class="form-check-label fw-medium cursor-pointer" for="checkRefreshment2"><?= lang('Hr.refreshments') ?></label>
                        <input class="form-check-input m-0" 
                            type="checkbox" 
                            role="switch" 
                            id="checkRefreshment2" 
                            name="refreshments"
                            <?= !empty($traningVenueAndRefreshmentDetails->refreshments) ? 'checked' : '' ?>>
                    </div>
                </div>

                <!-- Lunch -->
                <div class="col-6">
                    <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center h-100">
                        <label class="form-check-label fw-medium cursor-pointer" for="checkLunch2"><?= lang('Hr.lunchProvided') ?></label>
                        <input class="form-check-input m-0" 
                            type="checkbox" 
                            role="switch" 
                            id="checkLunch2" 
                            name="lunch"
                            <?= !empty($traningVenueAndRefreshmentDetails->lunch) ? 'checked' : '' ?>>
                    </div>
                </div>

                <!-- Certificates -->
                <div class="col-6">
                    <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center h-100">
                        <label class="form-check-label fw-medium cursor-pointer" for="checkCert2"><?= lang('Hr.printCertificates') ?></label>
                        <input class="form-check-input m-0" 
                            type="checkbox" 
                            role="switch" 
                            id="checkCert2" 
                            name="certificate"
                            <?= !empty($traningVenueAndRefreshmentDetails->certificate) ? 'checked' : '' ?>>
                    </div>
                </div>

                <!-- Photography -->
                <div class="col-6">
                    <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center h-100">
                        <label class="form-check-label fw-medium cursor-pointer" for="checkPhoto2"><?= lang('Hr.photographer') ?></label>
                        <input class="form-check-input m-0" 
                            type="checkbox" 
                            role="switch" 
                            id="checkPhoto2" 
                            name="photography"
                            <?= !empty($traningVenueAndRefreshmentDetails->photography) ? 'checked' : '' ?>>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

    </x-admin-box>
    <!-- Step 3: Select Participants (Department Employees) -->
    <div class="mt-4">
        <x-admin-box>
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">3</span>
                        <?= lang('Hr.selectParticipantsFrom') ?>
                    </h5>
                    <div class="position-relative" style="width: 300px;">
                        <input type="text" id="tableSearch" class="form-control rounded-3 ps-5" placeholder="<?= lang('Hr.searchEmployees') ?>...">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="employeeTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center py-3 border-bottom text-secondary text-uppercase small" style="width: 50px;">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                    </th>
                                    <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold"><?= lang('Hr.employee') ?></th>
                                    <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold"><?= lang('Hr.jobTitle') ?></th>
                                    <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold"><?= lang('Hr.employeeCode') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($employeesResult)): ?>
                                    <?php 
                                    $attendeeIds = array_column($attendees, 'employee_user_id');
                                    foreach ($employeesResult as $emp): 
                                        $initials = strtoupper(substr($emp->first_name, 0, 1) . substr($emp->last_name, 0, 1));
                                        $colors = ['#e0e7ff', '#fce7f3', '#d1fae5', '#fee2e2', '#fef3c7', '#e0e7ff'];
                                        $bgColor = $colors[array_rand($colors)];
                                        $textColor = in_array($bgColor, ['#e0e7ff', '#d1fae5']) ? '#4338ca' : '#be185d';
                                    ?>
                                        <tr>
                                            <td class="text-center align-middle p-3">
                                                <input class="form-check-input user-checkbox" type="checkbox" name="user_ids[]" value="<?= esc($emp->user_id ?? $emp->id) ?>" style="width: 1.2em; height: 1.2em;" <?= in_array($emp->user_id ?? $emp->id, $attendeeIds) ? 'checked' : '' ?>>
                                            </td>
                                            <td class="align-middle p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold me-3 text-white" 
                                                         style="width: 40px; height: 40px; background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">
                                                        <?= esc($initials) ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark"><?= esc($emp->first_name . ' ' . $emp->last_name) ?></div>
                                                        <div class="small text-muted"><?= esc($emp->employee_code ?? 'N/A') ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle p-3 fw-bold text-dark"><?= esc($emp->job_title ?? '—') ?></td>
                                            <td class="align-middle p-3 text-muted"><?= esc($emp->employee_code ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <?= lang('Hr.noEmployeesFound') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <!-- Sticky Footer -->
    <div id="stickyFooter" class="position-fixed start-50 translate-middle-x bg-dark text-white rounded-pill shadow-lg d-flex align-items-center gap-4 px-4 py-3 z-3" 
         style="bottom: 30px; opacity: 0; pointer-events: none; transition: all 0.3s ease;">
        <div class="d-flex flex-column lh-1">
            <span class="fw-bold fs-6 mb-1"><span id="countDisplay">0</span> <?= lang('Hr.employeesSelected') ?></span>
            <small class="text-white-50" style="font-size: 0.75rem;"><?= lang('Hr.readyToUpdate') ?></small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-light rounded-pill px-4 btn-sm fw-bold" onclick="clearSelection()"><?= lang('Hr.cancel') ?></button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow"><?= lang('Hr.reschedule') ?></button>
        </div>
    </div>
</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter
        const textarea = document.getElementById('justificationTextarea');
        const charCountSpan = document.getElementById('charCount');
        const charWarning = document.getElementById('charWarning');
        const minChars = 100;

        textarea.addEventListener('input', function() {
            const len = this.value.length;
            charCountSpan.textContent = len;
            if (len >= minChars) {
                charWarning.style.display = 'none';
                charCountSpan.classList.replace('text-danger', 'text-success');
            } else {
                charWarning.style.display = 'inline';
                charCountSpan.classList.replace('text-success', 'text-danger');
            }
        });
        textarea.dispatchEvent(new Event('input')); // Initialize counter

        // Selection logic
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const footer = document.getElementById('stickyFooter');
        const countDisplay = document.getElementById('countDisplay');
        const searchInput = document.getElementById('tableSearch');
        const rows = document.querySelectorAll('#employeeTable tbody tr');

        function updateUI() {
            let checked = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) checked++;
                cb.closest('tr').classList.toggle('table-primary', cb.checked);
            });
            countDisplay.textContent = checked;
            footer.style.opacity = checked > 0 ? '1' : '0';
            footer.style.pointerEvents = checked > 0 ? 'all' : 'none';
        }

        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') cb.checked = selectAll.checked;
            });
            updateUI();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', updateUI));

        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
            // Re-sync selectAll checkbox when filtering
            const visibleCheckboxes = Array.from(checkboxes).filter(cb => cb.closest('tr').style.display !== 'none');
            const allChecked = visibleCheckboxes.length > 0 && visibleCheckboxes.every(cb => cb.checked);
            selectAll.checked = allChecked;
            selectAll.indeterminate = visibleCheckboxes.some(cb => cb.checked) && !allChecked;
        });

        window.clearSelection = function() {
            checkboxes.forEach(cb => cb.checked = false);
            selectAll.checked = false;
            updateUI();
        };

        updateUI(); // Initialize UI with pre-checked boxes
    });

    // Flatpickr + Duration
    const startDatePicker = flatpickr("#start_date", {
        dateFormat: "Y-m-d",
        disableMobile: true,
        onChange: (selectedDates, dateStr) => {
            endDatePicker.set('minDate', dateStr);
            if (endDatePicker.selectedDates.length && new Date(endDatePicker.selectedDates[0]) < new Date(dateStr)) {
                endDatePicker.clear();
            }
            calculateDuration();
        }
    });

    const endDatePicker = flatpickr("#end_date", {
        dateFormat: "Y-m-d",
        disableMobile: true,
        onChange: calculateDuration
    });

    function calculateDuration() {
        const start = document.getElementById('start_date').value;
        const end = document.getElementById('end_date').value;
        if (!start || !end) return;

        const diff = Math.ceil((new Date(end) - new Date(start)) / (1000 * 60 * 60 * 24)) + 1;
        const display = diff === 1 ? 'Duration: 1 day' : `Duration: ${diff} days`;
        // You can insert this wherever you want to show duration
        console.log(display);
    }

    calculateDuration(); // Initial calculation
</script>
<?php $this->endSection() ?>