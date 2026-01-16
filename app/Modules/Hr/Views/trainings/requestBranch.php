<?php 
use Bonfire\Users\Models\UserModel;
// Mocking data 
?>

<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* Minimal custom fix for tab active state if using older BS5 versions */
    .nav-underline .nav-link { color: #6c757d; }
    .nav-underline .nav-link.active { color: #0d6efd; font-weight: 600; }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/trainings') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
            <h2 class="fw-bold mb-0"><?= lang('Trainings.requestTraining') ?></h2>
            <p class="text-muted">Create a new training session and select participants.</p>
        </div>
    </div>
</x-page-head>

<form action="<?= site_url(ADMIN_AREA . '/trainings/saveRequest') ?>" method="post" id="trainingForm">
    <?= csrf_field() ?>

    <x-admin-box>
        <div class="p-3">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">1</span>
                Training Essentials
            </h5>
            
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label fw-bold text-secondary small">
                        Course Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control rounded-3 px-3 py-2" placeholder="e.g., Advanced Project Management" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold text-secondary small">Training Category</label>
                    <select name="type" class="form-select rounded-3 px-3 py-2">
                        <option value="internal">Internal Workshop</option>
                        <option value="external">External Course</option>
                        <option value="online">Online / Webinar</option>
                    </select>
                </div>
                
                <div class="col-12">
                    <label class="form-label fw-bold text-secondary small">Learning Strategy <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-project-diagram text-muted"></i></span>
                        <select name="strategy" class="form-select border-start-0 ps-0" required>
                            <option value="" selected disabled>Select a strategy...</option>
                            <optgroup label="On the Job Training">
                                <option value="Observation/Demonstration">Observation / Demonstration</option>
                                <option value="Delegation">Delegation</option>
                                <option value="Coaching">Coaching</option>
                                <option value="Mentoring">Mentoring</option>
                            </optgroup>
                            <optgroup label="Self-Managed Learning">
                                <option value="E-Learning">E-Learning</option>
                                <option value="Reading">Reading / Self-Study</option>
                                <option value="Further Education">Further Education</option>
                            </optgroup>
                            <optgroup label="Tutor-Led">
                                <option value="Training Course">Training Course / Workshop</option>
                                <option value="Seminar">Seminar / Conference</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary small">Start Date <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="far fa-calendar-alt"></i></span>
                        <input type="text" name="start_date" id="start_date" class="form-control date-picker" placeholder="Select start date" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-secondary small">End Date <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="far fa-calendar-check"></i></span>
                        <input type="text" name="end_date" id="end_date" class="form-control date-picker" placeholder="Select end date" required>
                    </div>
                </div>
            </div>
        </div>
   

    <div class="mt-4">
        
            <div class="p-3">
                <ul class="nav nav-underline mb-3 border-bottom" id="trainingTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-normal" id="justification-tab" data-bs-toggle="tab" data-bs-target="#justification-pane" type="button" role="tab" aria-controls="justification-pane" aria-selected="true">
                            <i class="fas fa-pen me-1"></i> Justification
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-normal" id="details-tab" data-bs-toggle="tab" data-bs-target="#details-pane" type="button" role="tab" aria-controls="details-pane" aria-selected="false">
                            <i class="fas fa-info-circle me-1"></i> Planning Details
                        </button>
                    </li>
                </ul>

                <div class="tab-content mt-3" id="trainingTabsContent">
                    <div class="tab-pane fade show active" id="justification-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label text-secondary small fw-bold">Training Objective / Business Case</label>
                            <textarea name="justification" id="justificationTextarea" class="form-control" rows="5" placeholder="Explain why this training is required..." required></textarea>
                            <div class="form-text text-end mt-2">
                                <span id="charCount">0</span>/100 characters 
                                <span id="charWarning" class="text-danger ms-2" style="display: inline;">(Minimum 100 characters required)</span>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="details-pane" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="planType" class="form-label text-secondary small fw-bold">Plan Type</label>
                                <select name="plan_type" id="planType" class="form-select">
                                    <option value="" selected disabled>Select Type...</option>
                                    <option value="short_term">Short-term</option>
                                    <option value="long_term">Long-term</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="mode" class="form-label text-secondary small fw-bold">Location / Mode</label>
                                <select name="mode" id="mode" class="form-select">
                                    <option value="" selected disabled>Select Mode...</option>
                                    <option value="Online">Online (E-Learning)</option>
                                    <option value="In-Person">In-Person</option>
                                    <option value="Hybrid">Hybrid</option>
                                    <option value="On-the-Job">On-the-Job</option>
                                </select>
                            </div>

                            <div class="col-md-8">
                                <label for="provider" class="form-label text-secondary small fw-bold">Training Provider / Institution</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                    <input type="text" name="provider" id="provider" class="form-control" placeholder="e.g. Udemy, Internal HR, External Vendor">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="estimatedCost" class="form-label text-secondary small fw-bold">Estimated Cost (ETB)</label>
                                <div class="input-group">
                                    <span class="input-group-text">ETB</span>
                                    <input type="number" name="estimated_cost" id="estimatedCost" class="form-control" placeholder="0.00" step="1.00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-admin-box>
    </div>

    <div class="mt-4">
        <x-admin-box>
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">3</span>
                        Select Participants
                    </h5>
                    
                    <div class="position-relative" style="width: 300px;">
                        <input type="text" id="tableSearch" class="form-control rounded-3 ps-5" placeholder="Search employees...">
                        <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="employeeTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center py-3 border-bottom text-secondary text-uppercase small" style="width: 50px;">
                                        <input class="form-check-input" type="checkbox" id="selectAll" style="cursor: pointer;">
                                    </th>
                                    <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Employee</th>
                                    <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Job Title</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($employeesResult)): ?>
                                    <?php foreach ($employeesResult as $emp): 
                                        $initials = strtoupper(substr($emp->first_name, 0, 1) . substr($emp->last_name, 0, 1));
                                        $colors = ['#e0e7ff', '#fce7f3', '#d1fae5', '#fee2e2', '#fef3c7', '#e0e7ff'];
                                        $bgColor = $colors[array_rand($colors)];
                                        $textColor = $bgColor === '#e0e7ff' ? '#4338ca' : '#be185d'; // simple contrast
                                    ?>
                                        <tr>
                                            <td class="text-center align-middle p-3">
                                                <input class="form-check-input user-checkbox" type="checkbox" name="user_ids[]" value="<?= esc($emp->id) ?>" style="width: 1.2em; height: 1.2em; cursor: pointer;">
                                            </td>
                                            <td class="align-middle p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold me-3 text-white" 
                                                        style="width: 40px; height: 40px; background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">
                                                        <?= esc($initials) ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">
                                                            <?= esc($emp->first_name . ' ' . $emp->last_name) ?>
                                                        </div>
                                                        <div class="small text-muted"><?= esc($emp->employee_code) ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle p-3">
                                                <div class="fw-bold text-dark">
                                                    <?= esc($emp->job_title) ?>
                                                </div>
                                                   
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No employees found in this branch.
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

    <div id="stickyFooter" class="position-fixed start-50 translate-middle-x bg-dark text-white rounded-pill shadow-lg d-flex align-items-center gap-4 px-4 py-3 z-3" 
         style="bottom: 30px; opacity: 0; pointer-events: none; transition: all 0.3s ease;">
        
        <div class="d-flex flex-column lh-1">
            <span class="fw-bold fs-6 mb-1"><span id="countDisplay">0</span> Employees Selected</span>
            <small class="text-white-50" style="font-size: 0.75rem;">Ready to request training</small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-light rounded-pill px-4 btn-sm fw-bold" onclick="clearSelection()">Cancel</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow">Submit Request</button>
        </div>
    </div>

</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 2. Character Counter for Justification
        const textarea = document.getElementById('justificationTextarea');
        const charCountSpan = document.getElementById('charCount');
        const charWarning = document.getElementById('charWarning');
        const minChars = 100;

        textarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            charCountSpan.textContent = currentLength;
            
            if(currentLength >= minChars) {
                charWarning.style.display = 'none';
                charCountSpan.classList.remove('text-danger');
                charCountSpan.classList.add('text-success');
            } else {
                charWarning.style.display = 'inline';
                charCountSpan.classList.add('text-danger');
                charCountSpan.classList.remove('text-success');
            }
        });

        // 3. Table Selection Logic
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const footer = document.getElementById('stickyFooter');
        const countDisplay = document.getElementById('countDisplay');
        const searchInput = document.getElementById('tableSearch');
        const tableRows = document.querySelectorAll('#employeeTable tbody tr');

        function updateUI() {
            let checkedCount = 0;
            checkboxes.forEach(cb => {
                const row = cb.closest('tr');
                if(cb.checked) {
                    checkedCount++;
                    row.classList.add('table-primary'); 
                } else {
                    row.classList.remove('table-primary');
                }
            });

            countDisplay.textContent = checkedCount;
            
            if(checkedCount > 0) {
                footer.style.opacity = '1';
                footer.style.pointerEvents = 'all';
            } else {
                footer.style.opacity = '0';
                footer.style.pointerEvents = 'none';
            }
        }

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                if(cb.closest('tr').style.display !== 'none') {
                    cb.checked = selectAll.checked;
                }
            });
            updateUI();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateUI);
        });

        searchInput.addEventListener('keyup', function() {
            const term = this.value.toLowerCase();
            tableRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });

        window.clearSelection = function() {
            checkboxes.forEach(cb => cb.checked = false);
            selectAll.checked = false;
            updateUI();
        };
    });
</script>
<script>
    // Initialize Flatpickr
    const startDatePicker = flatpickr("#start_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: true,
        locale: { firstDayOfWeek: 1 },
        onChange: function(selectedDates, dateStr, instance) {
            // When start date changes → update minDate of end date
            endDatePicker.set('minDate', dateStr);

            // If end date is already selected and is before new start date, clear it
            if (endDatePicker.selectedDates.length > 0) {
                if (new Date(endDatePicker.selectedDates[0]) < new Date(dateStr)) {
                    endDatePicker.clear();
                }
            }
            calculateDuration();
        }
    });

    const endDatePicker = flatpickr("#end_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: true,
        locale: { firstDayOfWeek: 1 },
        onChange: function() {
            calculateDuration();
        }
    });

    // Calculate and display number of days (inclusive)
    function calculateDuration() {
        const startInput = document.getElementById('start_date');
        const endInput   = document.getElementById('end_date');
        const durationEl = document.getElementById('durationDisplay');
        const errorEl    = document.getElementById('dateError');

        if (!startInput.value || !endInput.value) {
            durationEl.textContent = '';
            errorEl.classList.add('d-none');
            return;
        }

        const start = new Date(startInput.value);
        const end   = new Date(endInput.value);

        if (end < start) {
            durationEl.textContent = '';
            errorEl.classList.remove('d-none');
            submitBtn.disabled = true; // optional: also disable submit if dates invalid
            return;
        }

        errorEl.classList.add('d-none');

        // Calculate difference in days (inclusive)
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // +1 to include both days

        if (diffDays === 1) {
            durationEl.textContent = 'Duration: 1 day';
        } else {
            durationEl.textContent = `Duration: ${diffDays} days`;
        }
    }

    // Also run when user manually types/pastes (in case they bypass picker)
    document.getElementById('start_date').addEventListener('change', calculateDuration);
    document.getElementById('end_date').addEventListener('change', calculateDuration);

    // Integrate with your existing form validation (optional but recommended)
    const originalCheckForm = checkForm;
    checkForm = function() {
        originalCheckForm(); // call your existing logic

        const start = document.getElementById('start_date').value;
        const end   = document.getElementById('end_date').value;
        const hasError = end && start && new Date(end) < new Date(start);

        if (hasError) {
            submitBtn.disabled = true;
        }
    };
</script>
<?php $this->endSection() ?>