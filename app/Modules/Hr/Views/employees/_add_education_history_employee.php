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
                    </style>

            <div id="education-container">
                    <div class="education-entry">
                        <div class="mb-3">
                            <label for="degree_name" class="form-label"><?= lang('Hr.degree') ?></label>
                            <select class="form-select" name="degree_name[]" id="degree_name" required>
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
                            </select>
                        </div>


        <div class="form-group">
            <label for="field_of_study"><?= lang('Hr.fieldOfStudy') ?></label>
            <input type="text" name="field_of_study[]" placeholder="" required>
        </div>
        <div class="form-group">
            <label for="institution"><?= lang('Hr.institution') ?></label>
            <input type="text" name="institution[]" placeholder="" required>
        </div>
        <div class="form-group">
            <label for="start_date"><?= lang('Hr.startDate') ?></label>
            <input type="text" class="start-date" name="start_date[]">
        </div>
        <div class="form-group">
            <label for="end_date"><?= lang('Hr.endDate') ?></label>
            <input type="text" class="end-date" name="end_date[]">
        </div>
        <div class="form-group">
            <label for="cgpa"><?= lang('Hr.cgpa') ?></label>
            <input type="text" name="cgpa[]" placeholder="">
        </div>
    </div>
</div>

<button class="btn btn-outline-primary rounded-pill add-btn" type="button" onclick="addEducation()">+ Add Education</button>

<script>
    function addEducation() {
        const container = document.getElementById('education-container');
        const wrapper = document.createElement('div');
        wrapper.className = 'education-entry';
        wrapper.innerHTML = `
            <button class="btn btn-outline-danger btn-sm rounded-pill" type="button" onclick="this.parentElement.remove()">Remove</button>
            <div id="education-container">
                <div class="education-entry">
                    <div class="mb-3">
                        <label for="degree_name" class="form-label"><?= lang('Hr.degree') ?></label>
                        <select class="form-select" name="degree_name[]" id="degree_name" required>
                                <option value="certificate">Certificate</option>
                                <option value="diploma">Diploma</option>
                                <option value="advanced_diploma">Advanced Diploma</option>
                                <option value="bachelor's_degree">Bachelor's Degree</option>
                                <option value="master's_Degree">Master's Degree</option>
                                <option value="doctorate/phD">Doctorate / PhD</option>
                                <option value="professional_certification">Professional Certification</option>
                                <option value="TVET_level_I">TVET Level I</option>
                                <option value="TVET_level_II">TVET Level II</option>
                                <option value="TVET_level_III">TVET Level III</option>
                                <option value="TVET_level_IV">TVET Level IV</option>
                                <option value="TVET_level_V">TVET Level V</option>
                        </select>
                    </div>
            <div class="form-group">
                <label for="field_of_study">Field of Study</label>
                <input type="text" name="field_of_study[]" placeholder="" required>
            </div>
            <div class="form-group">
                <label for="institution">Institution</label>
                <input type="text" name="institution[]" placeholder="" required>
            </div>
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="text" class="start-date" name="start_date[]">
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="text" class="end-date" name="end_date[]">
            </div>
            <div class="form-group">
                <label for="cgpa">CGPA</label>
                <input type="text" name="cgpa[]" placeholder="">
            </div>
        `;
        
    container.appendChild(wrapper);
    // Initialize Flatpickr for the new inputs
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

// Initialize Flatpickr for initial inputs
document.addEventListener('DOMContentLoaded', () => {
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
});
</script>
<div class="modal-footer border-0">
    <button type="submit" id='submitBtn' class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
</div>

<script>

flatpickr(".start-date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

  flatpickr(".end-date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>
<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);

                
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
                if (typeof closeModal === 'function') {
                    closeModal();
                    }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);


        }
        
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>
