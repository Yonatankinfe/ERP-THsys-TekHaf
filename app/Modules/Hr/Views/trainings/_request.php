<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <form id="trainingRequestForm" method="post" action="<?= $adminLink . 'requestTraining' ?>">
            <div class="modal-content">
                 <!-- Header -->
                <div class="modal-header border-0">
                    <div class="d-flex align-items-center w-100">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; color: var(--primary-color);">
                            <i class="fas fa-graduation-cap fa-xl"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-1"><?= lang('Hr.request') ?></h5>
                            <p class="text-muted small mb-0">Fill in the details below to submit your application.</p>
                        </div>
                        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <!-- Employee Info (Auto-filled or hidden) -->
                    <input type="hidden" name="employee_id" value="<?= esc($employeeID) ?>">                    
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class=""><?= lang('Hr.courseName') ?><span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                <input type="text" name="training_title" class="form-control" placeholder="" required>
                            </div>
                        </div>
                        
                        <!-- Dates -->
                        <div class="col-md-6">
                            <label class=""><?= lang('Hr.startDate') ?> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                <input type="text" name="start_date" id="start_date" class="form-control flatpickr-input" 
                                    placeholder="" required autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class=""><?= lang('Hr.endDate') ?> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="far fa-calendar-check"></i></span>
                                <input type="text" name="end_date" id="end_date" class="form-control flatpickr-input" 
                                    placeholder="" required autocomplete="off">
                            </div>
                            <!-- Duration display -->
                            <small id="durationDisplay" class="text-muted d-block mt-1" style="font-size: 0.8em;"></small>
                            <small id="dateError" class="text-danger d-none" style="font-size: 0.8em;">
                                <?= lang('Hr.dateError') ?>
                            </small>
                        </div>

                        <!-- Strategy -->
                        <div class="col-12">
                            <label class="form-label"><?= lang('Hr.learningStrategy') ?> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-project-diagram"></i></span>
                                <select name="strategy" class="form-select" required>
                                    <option value="" selected disabled><?= lang('Hr.selectStrategy') ?></option>
                                    <optgroup label="<?= lang('Hr.onTheJobTraining') ?>">
                                        <option value="Observation/Demonstration"><?= lang('Hr.observationDemonstration') ?></option>
                                        <option value="Delegation"><?= lang('Hr.delegation') ?></option>
                                        <option value="Coaching"><?= lang('Hr.coaching') ?></option>
                                        <option value="Mentoring"><?= lang('Hr.mentoring') ?></option>
                                    </optgroup>
                                    <optgroup label="<?= lang('Hr.selfManagedLearning') ?>">
                                        <option value="E-Learning"><?= lang('Hr.eLearning') ?></option>
                                        <option value="Reading"><?= lang('Hr.readingSelfStudy') ?></option>
                                        <option value="Further Education"><?= lang('Hr.furtherEducation') ?></option>
                                    </optgroup>
                                    <optgroup label="<?= lang('Hr.tutorLed') ?>">
                                        <option value="Training Course"><?= lang('Hr.trainingCourseWorkshop') ?></option>
                                        <option value="Seminar"><?= lang('Hr.seminarConference') ?></option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-underline mb-3" id="trainingTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-normal text-dark" 
                                id="justification-tab" 
                                data-bs-toggle="tab" 
                                data-bs-target="#justification-pane" 
                                type="button" 
                                role="tab" 
                                aria-controls="justification-pane" 
                                aria-selected="true">

                                <i class="fas fa-pen me-1"></i> <?= lang('Hr.justification') ?>
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-normal text-dark" 
                                id="details-tab" 
                                data-bs-toggle="tab" 
                                data-bs-target="#details-pane" 
                                type="button" 
                                role="tab" 
                                aria-controls="details-pane" 
                                aria-selected="false">

                                <i class="fas fa-info-circle me-1"></i> <?= lang('Hr.details') ?>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3" id="trainingTabsContent">
                        <!-- Justification Tab -->
                        <div class="tab-pane fade show active" id="justification-pane" role="tabpanel">
                            <div class="mb-3">
                                <textarea name="justification" id="justificationTextarea" class="form-control form-control-lg" rows="6"
                                    placeholder="" required></textarea>

                                <div class="form-text text-end mt-2">
                                    <span id="charCount">0</span>/<?= lang('Hr.characters') ?> 
                                    <span id="charWarning" class="text-danger ms-2">(<?= lang('Hr.minCharsRequired', [100]) ?>)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Details Tab -->
                        <div class="tab-pane fade" id="details-pane" role="tabpanel" aria-labelledby="details-tab">
                            <div class="row g-3">
                                <!-- Plan Type -->
                                <div class="col-md-6">
                                    <label for="planType" class=""><?= lang('Hr.planType') ?> </label>
                                    <select name="plan_type" id="planType" class="form-select form-select-lg" >
                                        <option value=""><?= lang('Hr.selectPlanType') ?></option>
                                        <option value="short_term"><?= lang('Hr.shortTerm') ?></option>
                                        <option value="long_term"><?= lang('Hr.longTerm') ?></option>
                                    </select>
                                </div>

                                <!-- Location / Mode -->
                                <div class="col-md-6">
                                    <label for="mode" class=""><?= lang('Hr.locationMode') ?></label>
                                    <select name="mode" id="mode" class="form-select form-select-lg">
                                        <option value=""><?= lang('Hr.selectMode') ?></option>
                                        <option value="Online"><?= lang('Hr.onlineELearning') ?></option>
                                        <option value="In-Person"><?= lang('Hr.inPerson') ?></option>
                                        <option value="Hybrid"><?= lang('Hr.hybrid') ?></option>
                                        <option value="On-the-Job"><?= lang('Hr.onTheJob') ?></option>
                                    </select>
                                </div>

                                <!-- Training Provider / Institution -->
                                <div class="col-md-12">
                                    <label for="provider" class=""><?= lang('Hr.trainingProvider') ?></label>
                                    <input type="text" name="provider" id="provider" class="form-control form-control-lg" placeholder="">
                                </div>

                                <!-- Estimated Cost -->
                                <div class="col-md-12">
                                    <label for="estimatedCost" class=""><?= lang('Hr.estimatedCost') ?> (ETB)</label>
                                    <input type="number" name="estimated_cost" id="estimatedCost" class="form-control form-control-lg" placeholder="" step="1.00">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <div class="modal-footer border-0">
                <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill" disabled>
                    <?= lang('Hr.submit') ?>
                </button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                    <?= lang('Hr.cancel') ?>
                </button>
            </div>
                <script>
                    const justificationTextarea = document.getElementById('justificationTextarea');
                    const charCount             = document.getElementById('charCount');
                    const charWarning           = document.getElementById('charWarning');
                    const submitBtn             = document.getElementById('submitBtn');
                    const form                  = document.getElementById('trainingRequestForm');

                    if (justificationTextarea && submitBtn && form && charCount && charWarning) {

                        const checkForm = function() {
                            const length = justificationTextarea.value.length;
                            const isLongEnough = length >= 100;
                            const allRequiredValid = form.checkValidity();

                            // Update counter
                            charCount.textContent = length;

                            // Show/hide warning
                            if (isLongEnough) {
                                charWarning.style.display = 'none';
                            } else {
                                charWarning.style.display = 'inline';
                            }

                            // Enable button only if justification >= 100 AND all required fields are valid
                            submitBtn.disabled = !(isLongEnough && allRequiredValid);
                        };

                        // Run on every keystroke in justification
                        justificationTextarea.addEventListener('input', checkForm);

                        // Run when any required field changes (topic, dates, strategy...)
                        form.querySelectorAll('[required]').forEach(field => {
                            field.addEventListener('input', checkForm);
                            field.addEventListener('change', checkForm);
                        });

                        // Initial state
                        checkForm();
                    }
                </script>
            </div>
        </form>
    </div>
</div>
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


