<!--
    Add once in your main layout <head>, if not already included globally:

    <link href="https://cdnjs.cloudflare.com/ajax/libs/tom-select/2.3.1/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tom-select/2.3.1/js/tom-select.complete.min.js"></script>
-->

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.add') ?></h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form
                hx-post="<?= $adminLink .'/AddEmployeeEducation' .'/'. esc($employee->hash_id) ?>"
                hx-target="#modal-response"
                hx-swap="innerHTML"
                hx-disabled-elt="#submitBtn"
                hx-indicator="#loading-spinner">
                <div class="modal-body">
                    <style>
                        .work-entry {
                            border: 1px solid #ccc;
                            padding: 15px;
                            border-radius: 10px;
                            margin-bottom: 15px;
                            background-color: #f9f9f9;
                            position: relative;
                        }

                        .remove-btn {
                            position: absolute;
                            top: 10px;
                            right: 10px;
                            background-color: crimson;
                            color: white;
                            border: none;
                            border-radius: 50%;
                            width: 25px;
                            height: 25px;
                            font-size: 16px;
                            cursor: pointer;
                        }

                        .add-btn {
                            background-color: #007bff;
                            color: white;
                            padding: 10px 20px;
                            border: none;
                            border-radius: 8px;
                            cursor: pointer;
                        }

                        .form-group {
                            margin-bottom: 10px;
                        }

                        .form-group label {
                            font-weight: 500;
                        }

                        .form-group input {
                            width: 100%;
                            padding: 8px;
                            margin-top: 4px;
                            border-radius: 5px;
                            border: 1px solid #ccc;
                        }

                        /* Tom Select sizing to match Bootstrap form-select */
                        .ts-wrapper.form-select {
                            padding: 0;
                        }

                        .required-star {
                            color: #dc3545;
                            margin-left: 3px;
                        }
                    </style>

                    <div id="education-container">
                        <div class="education-entry">
                            <div class="mb-3">
                                <label for="degree_name" class="form-label"><?= lang('Hr.qualification') ?> <span class="required-star">*</span></label>
                                <select class="form-select degree-select" name="degree_name[]" required>
                                    <option value=""></option>
                                    <option value="certificate"><?= lang('Hr.certificate') ?></option>
                                    <option value="diploma"><?= lang('Hr.diploma') ?></option>
                                    <option value="advanced_diploma"><?= lang('Hr.advancedDiploma') ?></option>
                                    <option value="bachelor's_degree"><?= lang('Hr.bachelorsDegree') ?></option>
                                    <option value="master's_Degree"><?= lang('Hr.mastersDegree') ?></option>
                                    <option value="doctorate/phD"><?= lang('Hr.doctoratePhD') ?></option>
                                    <option value="professional_certification"><?= lang('Hr.professionalCertification') ?></option>
                                    <option value="TVET_level_I"><?= lang('Hr.TVETLevelI') ?></option>
                                    <option value="TVET_level_II"><?= lang('Hr.TVETLevelII') ?></option>
                                    <option value="TVET_level_III"><?= lang('Hr.TVETLevelIII') ?></option>
                                    <option value="TVET_level_IV"><?= lang('Hr.TVETLevelIV') ?></option>
                                    <option value="TVET_level_V"><?= lang('Hr.TVETLevelV') ?></option>
                                    <option value="grade_12"><?= lang('Hr.grade12') ?></option>
                                    <option value="grade_11"><?= lang('Hr.grade11') ?></option>
                                    <option value="grade_10"><?= lang('Hr.grade10') ?></option>
                                    <option value="grade_9"><?= lang('Hr.grade9') ?></option>
                                    <option value="grade_8"><?= lang('Hr.grade8') ?></option>
                                    <option value="grade_7"><?= lang('Hr.grade7') ?></option>
                                    <option value="grade_6"><?= lang('Hr.grade6') ?></option>
                                    <option value="grade_5"><?= lang('Hr.grade5') ?></option>
                                    <option value="grade_4"><?= lang('Hr.grade4') ?></option>
                                    <option value="grade_3"><?= lang('Hr.grade3') ?></option>
                                    <option value="grade_2"><?= lang('Hr.grade2') ?></option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="field_of_study"><?= lang('Hr.fieldOfStudy') ?> </label>
                                <input type="text" name="field_of_study[]" placeholder="">
                            </div>
                            <div class="form-group">
                                <label for="institution"><?= lang('Hr.institution') ?> <span class="required-star">*</span></label>
                                <input type="text" name="institution[]" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label for="start_date"><?= lang('Hr.startDate') ?><span class="required-star">*</span></label>
                                <input type="text" class="start-date" name="start_date[]" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date"><?= lang('Hr.endDate') ?><span class="required-star">*</span></label>
                                <input type="text" class="end-date" name="end_date[]" required>
                            </div>
                            <div class="form-group">
                                <label for="cgpa"><?= lang('Hr.cgpa') ?></label>
                                <input type="text" name="cgpa[]" placeholder="">
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary rounded-pill add-btn" type="button" onclick="addEducation()">+ <?= lang('Hr.addEducation') ?></button>

                    <script>
                        // Builds the degree <option> markup once at render time (PHP lang() runs server-side,
                        // so this string already contains the correctly translated labels for the current locale).
                        const DEGREE_OPTIONS_HTML = `
                            <option value=""></option>
                            <option value="certificate"><?= lang('Hr.certificate') ?></option>
                            <option value="diploma"><?= lang('Hr.diploma') ?></option>
                            <option value="advanced_diploma"><?= lang('Hr.advancedDiploma') ?></option>
                            <option value="bachelor's_degree"><?= lang('Hr.bachelorsDegree') ?></option>
                            <option value="master's_Degree"><?= lang('Hr.mastersDegree') ?></option>
                            <option value="doctorate/phD"><?= lang('Hr.doctoratePhD') ?></option>
                            <option value="professional_certification"><?= lang('Hr.professionalCertification') ?></option>
                            <option value="TVET_level_I"><?= lang('Hr.TVETLevelI') ?></option>
                            <option value="TVET_level_II"><?= lang('Hr.TVETLevelII') ?></option>
                            <option value="TVET_level_III"><?= lang('Hr.TVETLevelIII') ?></option>
                            <option value="TVET_level_IV"><?= lang('Hr.TVETLevelIV') ?></option>
                            <option value="TVET_level_V"><?= lang('Hr.TVETLevelV') ?></option>
                            <option value="grade_12"><?= lang('Hr.grade12') ?></option>
                            <option value="grade_11"><?= lang('Hr.grade11') ?></option>
                            <option value="grade_10"><?= lang('Hr.grade10') ?></option>
                            <option value="grade_9"><?= lang('Hr.grade9') ?></option>
                            <option value="grade_8"><?= lang('Hr.grade8') ?></option>
                            <option value="grade_7"><?= lang('Hr.grade7') ?></option>
                            <option value="grade_6"><?= lang('Hr.grade6') ?></option>
                            <option value="grade_5"><?= lang('Hr.grade5') ?></option>
                            <option value="grade_4"><?= lang('Hr.grade4') ?></option>
                            <option value="grade_3"><?= lang('Hr.grade3') ?></option>
                            <option value="grade_2"><?= lang('Hr.grade2') ?></option>
                        `;

                        function initTomSelect(selectEl) {
                            if (!selectEl || selectEl.tomselect) return; // skip if already initialized
                            new TomSelect(selectEl, {
                                create: false,
                                allowEmptyOption: true
                            });
                        }

                        function initFlatpickr(wrapper) {
                            flatpickr(wrapper.querySelector('.start-date'), {
                                enableTime: false,
                                dateFormat: "Y-m-d",
                                disableMobile: "true",
                                locale: { firstDayOfWeek: 1 }
                            });
                            flatpickr(wrapper.querySelector('.end-date'), {
                                enableTime: false,
                                dateFormat: "Y-m-d",
                                disableMobile: "true",
                                locale: { firstDayOfWeek: 1 }
                            });
                        }

                        function addEducation() {
                            const container = document.getElementById('education-container');
                            const wrapper = document.createElement('div');
                            wrapper.className = 'education-entry';
                            wrapper.innerHTML = `
                                <button class="btn btn-outline-danger btn-sm rounded-pill" type="button" onclick="this.parentElement.remove()"><?= lang('Hr.remove') ?></button>
                                <div class="mb-3">
                                    <label class="form-label"><?= lang('Hr.qualification') ?> <span class="required-star">*</span></label>
                                    <select class="form-select degree-select" name="degree_name[]" required>
                                        ${DEGREE_OPTIONS_HTML}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label><?= lang('Hr.fieldOfStudy') ?> </label>
                                    <input type="text" name="field_of_study[]" placeholder="">
                                </div>
                                <div class="form-group">
                                    <label><?= lang('Hr.institution') ?> <span class="required-star">*</span></label>
                                    <input type="text" name="institution[]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label><?= lang('Hr.startDate') ?><span class="required-star">*</span></label>
                                    <input type="text" class="start-date" name="start_date[]" required>
                                </div>
                                <div class="form-group">
                                    <label><?= lang('Hr.endDate') ?><span class="required-star">*</span></label>
                                    <input type="text" class="end-date" name="end_date[]" required>
                                </div>
                                <div class="form-group">
                                    <label><?= lang('Hr.cgpa') ?></label>
                                    <input type="text" name="cgpa[]" placeholder="">
                                </div>
                            `;

                            container.appendChild(wrapper);
                            initFlatpickr(wrapper);
                            initTomSelect(wrapper.querySelector('.degree-select'));
                        }

                        // Initialize Tom Select + Flatpickr for the entry rendered server-side.
                        // NOTE: this modal markup is injected into the page via htmx (it's loaded
                        // on demand, not present at initial page load), so 'DOMContentLoaded' has
                        // already fired by the time this <script> runs and that listener would
                        // never execute. Run the init immediately instead — this script block
                        // itself only runs once this HTML has actually been inserted into the DOM.
                        document.querySelectorAll('.degree-select').forEach(initTomSelect);

                        flatpickr('.start-date', {
                            enableTime: false,
                            dateFormat: "Y-m-d",
                            disableMobile: "true",
                            locale: { firstDayOfWeek: 1 }
                        });
                        flatpickr('.end-date', {
                            enableTime: false,
                            dateFormat: "Y-m-d",
                            disableMobile: "true",
                            locale: { firstDayOfWeek: 1 }
                        });
                    </script>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" id='submitBtn' class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Add event listener for `htmx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `htmx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);

            if (typeof closeModal === 'function') {
                closeModal();
            }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }

        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>