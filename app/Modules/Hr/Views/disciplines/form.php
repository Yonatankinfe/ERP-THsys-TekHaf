<?php 
$employees = []; 
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Hr.disciplineTitle') ?></a>
    <h2><?= ! is_null($discipline->id ?? null) ? lang('Hr.editCase') : lang('Hr.newCase') ?></h2>
</x-page-head>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>


<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off" id="incidentForm">
    <?= csrf_field() ?>
    <?php if (! is_null($discipline->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $discipline->id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div id="errorAlert" class="alert alert-danger d-none mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <span id="errorMessage">Please fill all required fields before proceeding.</span>
        </div>
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="progress w-100" style="height: 10px;">
                    <div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 33.33%;" aria-valuenow="33.33" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="d-flex justify-content-between text-muted small">
                <span class="fw-medium" id="stepLabel1"><?= lang('Hr.incidentDetails') ?></span>
                <span class="text-muted" id="stepLabel2"><?= lang('Hr.investigation') ?></span>
            </div>
        </div>

        <div id="section1" class="section">
            <h3 class="fs-5 fw-semibold mb-3"><?= lang('Hr.incidentDetails') ?></h3>
            <div class="row g-3">
                
                <div class="col-md-12">
                    <label for="employee_autocomplete"><?= lang('Hr.employee') ?> <span class="text-danger">*</span></label>
                    <input type="text" id="employee_autocomplete" class="form-control ui-autocomplete-input" placeholder="" autocomplete="off">
                    <input type="hidden" id="employee_id" name="employee_id" value="<?= old('employee_id', $discipline->employee_id ?? '') ?>" required>
                    <div class="invalid-feedback">The employee is required.</div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control flatpickr" id="date_of_incident_input" placeholder="Date of Incident">
                        <input type="hidden" id="date_of_incident" name="date_of_incident" value="<?= old('date_of_incident', $discipline->date_of_incident ?? '') ?>" required>
                        <label for="date_of_incident_input"><?= lang('Hr.dateOfIncident') ?>*</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control flatpickr" id="date_reported_input" placeholder="Date Reported">
                        <input type="hidden" id="date_reported" name="date_reported" value="<?= old('date_reported', $discipline->date_reported ?? '') ?>" required>
                        <label for="date_reported_input"><?= lang('Hr.dateReported') ?>*</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <select class="form-select" id="offence_type" name="offence_type" aria-label="Offence type">
                            <option selected disabled></option>
                            <option value="insubordination" <?= old('offence_type', $discipline->offence_type ?? '') === 'insubordination' ? 'selected' : '' ?>>Insubordination</option>
                            <option value="tardiness" <?= old('offence_type', $discipline->offence_type ?? '') === 'tardiness' ? 'selected' : '' ?>>Tardiness</option>
                            <option value="policy_violation" <?= old('offence_type', $discipline->offence_type ?? '') === 'policy_violation' ? 'selected' : '' ?>>Policy Violation</option>
                            <option value="other" <?= old('offence_type', $discipline->offence_type ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <label for="offence_type"><?= lang('Hr.offenceType') ?></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <select class="form-select" id="severity" name="severity" aria-label="Severity Level">
                            <option selected disabled></option>
                            <option value="low" <?= old('severity', $discipline->severity ?? '') === 'low' ? 'selected' : '' ?>>Low</option>
                            <option value="medium" <?= old('severity', $discipline->severity ?? '') === 'medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="high" <?= old('severity', $discipline->severity ?? '') === 'high' ? 'selected' : '' ?>>High</option>
                            <option value="critical" <?= old('severity', $discipline->severity ?? '') === 'critical' ? 'selected' : '' ?>>Critical</option>
                        </select>
                        <label for="severity"><?= lang('Hr.severity') ?></label>
                    </div>
                </div>
                <div class="col-12">
                    <label for="description" class=""><?= lang('Hr.descriptionOfIncident') ?> <span class="text-danger">*</span></label>
                    <div id="description"></div>
                    <input type="hidden" id="description_hidden" name="description" required value="<?= old('description', $discipline->description ?? '') ?>">
                    <div class="invalid-feedback d-none" id="description_error">The description is required.</div>
                </div>
            </div>
        </div>

        <div id="section2" class="section d-none">
            <h3 class="fs-5 fw-semibold mb-3"><?= lang('Hr.investigationAndAction') ?></h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="policy_violated" name="policy_violated" placeholder="Policy Violated (e.g., Code of Conduct 4.2)" value="<?= old('policy_violated', $discipline->policy_violated ?? '') ?>">
                        <label for="policy_violated"><?= lang('Hr.policyViolated') ?></label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <select class="form-select" id="status" name="status" aria-label="Status">
                            <option value="pending" <?= old('status', $discipline->status ?? 'pending') === 'pending' ? 'selected' : '' ?>><?= lang('Hr.pending') ?></option>
                            <option value="under_investigation" <?= old('status', $discipline->status ?? '') === 'under_investigation' ? 'selected' : '' ?>><?= lang('Hr.underInvestigation') ?></option>
                            <option value="resolved" <?= old('status', $discipline->status ?? '') === 'resolved' ? 'selected' : '' ?>><?= lang('Hr.resolved') ?></option>
                            <option value="appealed" <?= old('status', $discipline->status ?? '') === 'appealed' ? 'selected' : '' ?>><?= lang('Hr.appealed') ?></option>
                            <option value="closed" <?= old('status', $discipline->status ?? '') === 'closed' ? 'selected' : '' ?>><?= lang('Hr.closed') ?></option>
                        </select>
                        <label for="status">Status</label>
                    </div>
                </div>
            </div>
            <div class="accordion py-4" id="investigationAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="findingsHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#findingsCollapse" aria-expanded="false" aria-controls="findingsCollapse">
                            <?= lang('Hr.findingsSummary') ?>
                        </button>
                    </h2>
                    <div id="findingsCollapse" class="accordion-collapse collapse" aria-labelledby="findingsHeading" data-bs-parent="#investigationAccordion">
                        <div class="accordion-body">
                            <textarea class="form-control" id="findings_summary" name="findings_summary" rows="4" placeholder=""><?= old('findings_summary', $discipline->findings_summary ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="actionDetailsHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#actionDetailsCollapse" aria-expanded="false" aria-controls="actionDetailsCollapse">
                            <?= lang('Hr.actionDetails') ?>
                        </button>
                    </h2>
                    <div id="actionDetailsCollapse" class="accordion-collapse collapse" aria-labelledby="actionDetailsHeading" data-bs-parent="#investigationAccordion">
                        <div class="accordion-body">
                            <textarea class="form-control" id="action_details" name="action_details" rows="3" placeholder=""><?= old('action_details', $discipline->action_details ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <div id="form-navigation" class="d-flex justify-content-start gap-2 mt-4 pt-3 border-top">
            <button type="button" id="prevBtn" class="btn btn-secondary btn rounded-pill d-none">
                <i class="bi bi-arrow-left me-2"></i> <?= lang('Hr.previous') ?>
            </button>
            <button type="button" id="nextBtn" class="btn btn-primary btn rounded-pill">
                <?= lang('Hr.next') ?> <i class="bi bi-arrow-right ms-2"></i>
            </button>
            <button type="submit" id="saveBtn" class="btn btn-primary btn rounded-pill d-none">
                <i class="bi bi-save me-2"></i> <?= lang('Hr.save') ?>
            </button>
        </div>
    </x-admin-box>
</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    var availableEmployees = [
        <?php if (!empty($employeesAll)): ?>
            <?php foreach ($employeesAll as $e): 
                $fullName = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $details = trim(($e->telephone_number ?? '') . ' ' . ($e->cell_phone ?? ''));
                $code = $e->employee_code ?? 'N/A';
            ?>
                {   label: "<?= addslashes($fullName . ' (' . $code . ')' . (!empty($details) ? ' - +251 ' . $details : '')) ?>",   
                    value: "<?= $e->employee_id ?>" 
                },
            <?php endforeach; ?>
        <?php endif; ?>
    ];
</script>
<script>
$(document).ready(function() {
    // jQuery UI Autocomplete for Employee
    $( "#employee_autocomplete" ).autocomplete({
        source: availableEmployees,
        minLength: 0, // Show all on focus/click; adjust to 2 if you prefer typing first
        select: function( event, ui ) {
            event.preventDefault();
            $( "#employee_autocomplete" ).val( ui.item.label );
            $( "#employee_id" ).val( ui.item.value );
        },
        focus: function( event, ui ) {
            event.preventDefault();
            $( "#employee_autocomplete" ).val( ui.item.label );
        }
    });

    // Set initial value if editing
    const initialEmployeeId = '<?= old('employee_id', $discipline->employee_id ?? '') ?>';
    if (initialEmployeeId) {
        const initialEmp = availableEmployees.find(emp => emp.value === initialEmployeeId);
        if (initialEmp) {
            $( "#employee_autocomplete" ).val( initialEmp.label );
        }
    }

    // Summernote for description
    $('#description').summernote({
        height: 200,
        tabsize: 2,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onChange: function(contents) {
                $('#description_hidden').val(contents);
            }
        }
    });

    const descriptionContent = '<?= addslashes(old('description', $discipline->description ?? '')) ?>';
    if (descriptionContent) {
        $('#description').summernote('code', descriptionContent);
        $('#description_hidden').val(descriptionContent);
    }

    // Flatpickr initializations
    $("#date_of_incident_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('date_of_incident', $discipline->date_of_incident ?? '') ?>',
        onChange: function(selectedDates, dateStr) {
            $("#date_of_incident").val(dateStr);
        }
    });

    $("#date_reported_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('date_reported', $discipline->date_reported ?? '') ?>',
        onChange: function(selectedDates, dateStr) {
            $("#date_reported").val(dateStr);
        }
    });

    $("#action_date_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('action_date', $discipline->action_date ?? '') ?>',
        onChange: function(selectedDates, dateStr) {
            $("#action_date").val(dateStr);
        }
    });

    $("#resolution_date_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('resolution_date', $discipline->resolution_date ?? '') ?>',
        onChange: function(selectedDates, dateStr) {
            $("#resolution_date").val(dateStr);
        }
    });

});

document.addEventListener('DOMContentLoaded', function () {
        let currentStep = 1;
        const totalSteps = 2;

        const sections = document.querySelectorAll('.section');
        const progressBar = document.getElementById('progressBar');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const saveBtn = document.getElementById('saveBtn');
        const errorAlert = document.getElementById('errorAlert');

        const stepLabels = [
            document.getElementById('stepLabel1'),
            document.getElementById('stepLabel2')
        ];

        nextBtn.addEventListener('click', function () {
            if (validateStep(currentStep)) {
                errorAlert.classList.add('d-none');
                if (currentStep < totalSteps) {
                    currentStep++;
                    updateUI();
                }
            } else {
                errorAlert.classList.remove('d-none');
            }
        });

        prevBtn.addEventListener('click', function () {
            if (currentStep > 1) {
                currentStep--;
                updateUI();
            }
        });

        function validateStep(step) {
            const currentSection = document.getElementById(`section${step}`);
            const inputs = currentSection.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            if (step === 1) {
                const descHidden = document.getElementById('description_hidden');
                const summernoteContent = descHidden.value.trim();
                if (!summernoteContent || $('#description').summernote('isEmpty')) {
                    isValid = false;
                    $('#description_error').removeClass('d-none');
                }

                // Specific validation for employee autocomplete
                const employeeHidden = document.getElementById('employee_id');
                const employeeInput = document.getElementById('employee_autocomplete');
                if (!employeeHidden.value.trim()) {
                    isValid = false;
                    employeeInput.classList.add('is-invalid');
                } else {
                    employeeInput.classList.remove('is-invalid');
                }
            }

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    // Skip adding is-invalid to hidden employee input; handled above
                    if (input.id !== 'employee_id') {
                        input.classList.add('is-invalid');
                    }
                } else {
                    input.classList.remove('is-invalid');
                }
            });
            return isValid;
        }

        function updateUI() {
            sections.forEach((section, index) => {
                section.classList.toggle('d-none', index + 1 !== currentStep);
            });

            const progressPercent = (currentStep / totalSteps) * 100;
            progressBar.style.width = `${progressPercent}%`;

            stepLabels.forEach((label, index) => {
                label.classList.toggle('fw-medium', index + 1 === currentStep);
                label.classList.toggle('text-muted', index + 1 !== currentStep);
            });

            prevBtn.classList.toggle('d-none', currentStep === 1);
            nextBtn.classList.toggle('d-none', currentStep === totalSteps);
            saveBtn.classList.toggle('d-none', currentStep !== totalSteps);
        }

        updateUI(); // initialize
    });
</script>
<?php $this->endSection() ?>