<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approvalModalLabel"><?= lang('Jobs.add') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <form action="<?= $adminLink .'/AddWorkExperanceEmployee'.'/'. esc($employee->hash_id) ?>" method="post">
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

                    <div id="work-experience-container">
                        <!-- Default work experience entry -->
                        <div class="work-entry">
                            <div class="form-group">
                                <label for="role"><?= lang('Jobs.role') ?></label>
                                <input type="text" name="role[]" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label for="institution"><?= lang('Jobs.institution') ?></label>
                                <input type="text" name="institution[]" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label for="start_date"><?= lang('Jobs.startDate') ?></label>
                                <input type="date" id="start_date" name="start_date[]">
                            </div>
                            <div class="form-group">
                                <label for="end_date"><?= lang('Jobs.endDate') ?></label>
                                <input type="date" id="end_date" name="end_date[]">
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary rounded-pill add-btn" type="button" onclick="addWorkExperience()">+ <?= lang('Jobs.addWorkExperience') ?></button>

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
                                    <input type="date" id="start_date" class="start_date"  name="start_date[]">
                                </div>
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" id="end_date" class="end_date" name="end_date[]">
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
                            

                                // Initialize Flatpickr for initial inputs
                                document.addEventListener('DOMContentLoaded', () => {
                                    flatpickr('.start_date', {
                                        enableTime: false,
                                        dateFormat: "Y-m-d",
                                        disableMobile: "true",
                                        locale: { firstDayOfWeek: 1 }
                                    });
                                    flatpickr('.end_date', {
                                        enableTime: false,
                                        dateFormat: "Y-m-d",
                                        disableMobile: "true",
                                        locale: { firstDayOfWeek: 1 }
                                    });
                                });
                            }

                    </script>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Jobs.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

flatpickr("#start_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

  flatpickr("#end_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD

    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

</script>