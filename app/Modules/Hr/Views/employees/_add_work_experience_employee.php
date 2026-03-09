<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        
        <!-- ONLY ADDED THIS LINE (required for alerts) -->
        <div id="import-response"></div>
        
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.add') ?></h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            
            <form 
                method="post" 
                hx-post="<?= $adminLink . '/AddWorkExperanceEmployee/' . esc($employee->hash_id) ?>"
                hx-target="#import-response"
                hx-swap="innerHTML"
                hx-disabled-elt="this, #saveWorkBtn"
                class="modal-content shadow-lg border-0">
                
                <!-- ONLY ADDED THIS LINE (CSRF protection) -->
                <?= csrf_field() ?>

                <div class="modal-body">
                    <style>
                        .work-entry {
                            border: 1px solid white;
                            border-radius: 10px;
                            margin-bottom: 15px;
                            background-color: white;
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

                    <div id="work-experience-container">
                        <!-- Default work experience entry -->
                        <div class="work-entry">
                            <div class="form-group">
                                <label for="role"><?= lang('Hr.role') ?></label>
                                <input type="text" name="role[]" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label for="institution"><?= lang('Hr.institution') ?></label>
                                <input type="text" name="institution[]" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label for="start_date"><?= lang('Hr.startDate') ?></label>
                                <input type="date" id="start_date" name="start_date[]" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date"><?= lang('Hr.endDate') ?></label>
                                <input type="date" id="end_date" name="end_date[]" required>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary rounded-pill add-btn" type="button" onclick="addWorkExperience()">+ <?= lang('Hr.addWorkExperience') ?></button>

                    <script>
                        function addWorkExperience() {
                            const container = document.getElementById('work-experience-container');
                            const wrapper = document.createElement('div');
                            wrapper.className = 'work-entry';
                            wrapper.innerHTML = `
                                <button class="btn btn-outline-danger btn-sm rounded-pill" type="button" onclick="this.parentElement.remove()">Remove</button>
                                <div class="p-2 form-group">
                                    <label for="role">Role</label>
                                    <input type="text" name="role[]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label for="institution">Institution</label>
                                    <input type="text" name="institution[]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" id="start_date" class="start_date"  name="start_date[]" required>
                                </div>
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" id="end_date" class="end_date" name="end_date[]" required>
                                </div>
                            `;
                            container.appendChild(wrapper);

                            // Initialize Flatpickr for the new inputs
                            flatpickr(wrapper.querySelector('.start_date'), {
                                enableTime: false,
                                dateFormat: "Y-m-d",
                                disableMobile: "true",
                                locale: { firstDayOfWeek: 1 }
                            });
                            flatpickr(wrapper.querySelector('.end_date'), {
                                enableTime: false,
                                dateFormat: "Y-m-d",
                                disableMobile: "true",
                                locale: { firstDayOfWeek: 1 }
                            });
                        }
                    </script>
                </div>
                
                <div class="modal-footer border-0">
                    <!-- ONLY ADDED id="saveWorkBtn" here -->
                    <button type="submit" id="saveWorkBtn" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
flatpickr("#start_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    disableMobile: "true",
    "locale": { "firstDayOfWeek": 1 }
});

flatpickr("#end_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    disableMobile: "true",
    "locale": { "firstDayOfWeek": 1 }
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