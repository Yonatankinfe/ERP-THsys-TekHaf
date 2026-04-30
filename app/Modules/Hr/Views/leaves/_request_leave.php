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

                    <!-- HTMX response area (errors/success messages appear here) -->
                    <div id="modal-response"></div>

                    <style>
                        @media (max-width: 576px) {
                            .odoo-stepper {
                                flex-wrap: nowrap;
                            }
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
                            <li class="step <?= $status === 'draft' ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= in_array($status, ['pending', 'pending', 'pending'], true) ? 'active' : '' ?>"><?= lang('Hr.pending') ?></li>
                            <li class="step <?= $status === 'approval' ? 'active' : '' ?>"><?= lang('Hr.approvalOrReject') ?></li>
                        </ul>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name"><?= lang('Hr.name') ?> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" readonly value="<?= old('name', $fullName ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="approver_name">
                                <?= lang('Hr.directoryApprover') ?> <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="approver_name" value="<?= old('approver_name', $departmentHeadFullname  ?? '') ?>" readonly required>
                            <input type="hidden" id="approver" name="approver" value="<?= old('approver', $employee->supervisor_id ?? '') ?>">
                            <input type="hidden" id="gender" name="gender" value="<?= old('gender', $employee->gender ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="leave_type">
                                <?= lang('Hr.leaveType') ?> <span class="text-danger">*</span>
                            </label>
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
                            <input type="number" class="form-control" id="days_needed" name="days_needed" min="0.5" step="0.5" value="<?= old('days_needed', $leave->days_needed ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="start_date"><?= lang('Hr.startDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= old('start_date', $leave->start_date ?? '') ?>" required>
                            <small class="form-text text-muted"></small>
                        </div>
                        <div class="col-md-4">
                            <label for="end_date"><?= lang('Hr.endDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= old('end_date', $leave->end_date ?? '') ?>" required>
                            <small class="form-text text-muted"></small>
                        </div>
                        <div class="col-md-4">
                            <label for="return_date"><?= lang('Hr.returningDay') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="return_date" name="return_date" value="<?= old('return_date', $leave->return_date ?? '') ?>" required>
                        </div>
                        <!-- Date Calculation Info -->
                        <div class="col-12">
                            <div id="dateInfo" class="" style="display: none;">
                                <i data-lucide="info" class="me-1"></i>
                                <span>Calculated Leave Days (inclusive):</span>
                                <span id="calcDays">-</span>
                                <span id="dayStatus" style="display: none;"></span>
                            </div>
                        </div>
                    </div>

                    <ul class="nav nav-underline mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-normal" id="address-tab" data-bs-toggle="tab" data-bs-target="#address-tab-pane" type="button" role="tab" aria-controls="address-tab-pane" aria-selected="true">
                                <i data-lucide="map-pin"></i> <?= lang('Hr.address') ?>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-normal" id="reason-tab" data-bs-toggle="tab" data-bs-target="#reason-tab-pane" type="button" role="tab" aria-controls="reason-tab-pane" aria-selected="false">
                                <i data-lucide="file-text"></i> <?= lang('Hr.reason') ?>
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="address-tab-pane" role="tabpanel" aria-labelledby="address-tab" tabindex="0">
                            <div class="col-md-12">
                                <label for="phone_number"><?= lang('Hr.phoneNumber') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text">+251</span>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number" value="<?= old('phone_number', $leave->phone_number ?? '') ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="city"><?= lang('Hr.city') ?></label>
                                    <input type="text" class="form-control" id="city" name="city" value="<?= old('city', $leave->city ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="kebele_wereda"><?= lang('Hr.kebeleWereda') ?></label>
                                    <input type="text" class="form-control" id="kebele_wereda" name="kebele_wereda" value="<?= old('kebele_wereda', $leave->kebele_wereda ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="house_number"><?= lang('Hr.houseNo') ?></label>
                                    <input type="text" class="form-control" id="house_number" name="house_number" value="<?= old('house_number', $leave->house_number ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="reason-tab-pane" role="tabpanel" aria-labelledby="reason-tab" tabindex="0">
                            <div class="col-md-12">
                                <label for="reason"><?= lang('Hr.reason') ?></label>
                                <textarea class="form-control" id="reason" name="reason"><?= old('reason', $leave->reason ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Document Upload Section -->
                    <!-- <div id="documentUploadSection" class="mt-4" style="display: none;">
                        <label class="form-label"><?= lang('Hr.uploadSupportingDocuments') ?> <span class="text-danger">*</span></label>
                        <div id="dropZone" class="border border-2 border-dashed rounded p-4 text-center">
                            <input type="file" name="documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.png" class="d-none" id="fileInput">
                            <div id="noFilesMessage">
                                <i data-lucide="upload" class="mb-2" style="font-size: 24px;"></i>
                                <p><?= lang('Hr.dragAndDropFilesHereOr') ?> <a href="#" id="browseLink" class="text-primary">browse</a></p>
                                <small class="text-muted"><?= lang('Hr.supportedFormats') ?></small>
                            </div>
                            <div id="fileList" class="mt-2" style="display: none;">
                                <ul class="list-group" id="fileListItems"></ul>
                            </div>
                        </div>
                    </div> -->
                </div>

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
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <?= lang('Hr.requestButton') ?>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancelButton') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    // Initialize Lucide Icons
    lucide.createIcons();
    const holidayDates = <?= json_encode($holidayDates ?? []) ?>;
    
    // Base Flatpickr Config
    const flatpickrConfig = {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1
        },
        disable: holidayDates
    };
    // Initialize Flatpickr instances with linked dates
    const startDatePicker = flatpickr("#start_date", {
        ...flatpickrConfig,
        onChange: function(selectedDates, dateStr, instance) {
            const startDate = selectedDates[0];
            if (startDate) {
                // Set minDate for end_date and return_date
                endDatePicker.set('minDate', startDate);
                returnDatePicker.set('minDate', startDate);
                // If end_date is before new start, clear it and return_date
                const currentEnd = endDatePicker.selectedDates[0];
                if (currentEnd && currentEnd < startDate) {
                    endDatePicker.clear();
                    returnDatePicker.clear();
                }
                // Auto-fill end and return if days needed is set
                const days = parseFloat(daysNeeded.value);
                if (!isNaN(days) && days >= 0.5) {
                    autoFillEndAndReturn();
                }
            }
            updateDateCalculation();
        }
    });
    const endDatePicker = flatpickr("#end_date", {
        ...flatpickrConfig,
        onChange: function(selectedDates, dateStr, instance) {
            const endDate = selectedDates[0];
            if (endDate) {
                // Set minDate for return_date
                returnDatePicker.set('minDate', endDate);
                // If return_date is before new end, clear it
                const currentReturn = returnDatePicker.selectedDates[0];
                if (currentReturn && currentReturn < endDate) {
                    returnDatePicker.clear();
                }
            }
            updateDateCalculation();
        }
    });
    const returnDatePicker = flatpickr("#return_date", {
        ...flatpickrConfig,
        onChange: function(selectedDates, dateStr, instance) {
            updateDateCalculation();
        }
    });
    // Auto-fill end and return dates based on start and days needed
    function autoFillEndAndReturn() {
        const days = parseFloat(daysNeeded.value);
        if (isNaN(days) || days < 0.5) return;

        const start = startDatePicker.selectedDates[0];
        if (!start) return;

        // End date = calculated working days
        const end = addWorkingDays(start, days - 1); 
        endDatePicker.setDate(end);

        // Return date = next working day after end
        let returnDate = new Date(end);

        do {
            returnDate.setDate(returnDate.getDate() + 1);
        } while (isHoliday(returnDate));

        returnDatePicker.setDate(returnDate);
    }

    function addWorkingDays(startDate, daysNeeded) {
        let date = new Date(startDate);
        let addedDays = 0;

        while (addedDays < Math.ceil(daysNeeded)) {
            // Move to next day
            date.setDate(date.getDate() + 1);

            // Skip holidays
            if (isHoliday(date)) {
                continue;
            }

            addedDays++;
        }

        return date;
    }

    function isHoliday(date) {
        const formatted = date.toISOString().split('T')[0];
        return holidayDates.includes(formatted);
    }

    // Function to calculate days between start and end (inclusive)
    function calculateDays(startStr, endStr) {

        if (!startStr || !endStr) return null;

        let start = new Date(startStr);
        let end = new Date(endStr);

        if (start > end) return null;

        let count = 0;
        let current = new Date(start);

        while (current <= end) {
            if (!isHoliday(current)) {
                count++;
            }
            current.setDate(current.getDate() + 1);
        }

        return count;
    }

    // Function to update date calculation display
    function updateDateCalculation() {
        const calcDays = calculateDays(startDatePicker.element.value, endDatePicker.element.value);
        const dateInfoEl = document.getElementById('dateInfo');
        const calcDaysEl = document.getElementById('calcDays');
        const dayStatusEl = document.getElementById('dayStatus');
        if (calcDays !== null) {
            calcDaysEl.textContent = calcDays;
            const neededDays = parseFloat(daysNeeded.value) || 0;
            const requiredSpan = Math.ceil(neededDays);
            dayStatusEl.style.display = 'inline';
            if (calcDays > requiredSpan) {
                dayStatusEl.innerHTML = ` (Exceeds by ${calcDays - requiredSpan} days - adjust dates or days needed)`;
                dayStatusEl.className = 'text-danger fw-bold';
            } else if (calcDays === requiredSpan) {
                dayStatusEl.innerHTML = ' <span class="text-success">✓ Matches required span</span>';
                dayStatusEl.className = 'text-success fw-bold';
            } else {
                dayStatusEl.innerHTML = ` (Less than required: ${requiredSpan - calcDays} days short)`;
                dayStatusEl.className = 'text-warning fw-bold';
            }
            dateInfoEl.style.display = 'block';
        } else {
            dateInfoEl.style.display = 'none';
        }
        validateRequest(); // Re-validate form
    }
    // Pass PHP balance to JS
    const leaveBalance = <?= json_encode($leaveBalance ?? 0) ?>;
   
    // Pass leave types with max_days_per_year to JS
    const leaveTypes = <?= json_encode($leaveTypes) ?>;
    // Pass morning leave to JS
    const morningLeave = <?= json_encode($morningLeave ?? null) ?>;
    // Pass marriage leave to JS
    const marriageLeave = <?= json_encode($marriageLeave ?? null) ?>;
   
    // Get form elements
    const confirmBtn = document.getElementById('confirmApprovalBtn');
    const leaveType = document.getElementById('leave_type');
    const daysNeeded = document.getElementById('days_needed');
    const gender = document.getElementById('gender').value;
    const documentUploadSection = document.getElementById('documentUploadSection');
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const browseLink = document.getElementById('browseLink');
    const noFilesMessage = document.getElementById('noFilesMessage');
    const fileList = document.getElementById('fileList');
    const fileListItems = document.getElementById('fileListItems');
    //let files = [];
    // Disable button by default
    confirmBtn.disabled = true;
    // Function to check if selected leave type requires document upload
    function isSpecialLeave() {
       const selectedText = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase();
       return ['exam leave', 'sick leave', 'court leave'].includes(selectedText);
    }

    // Function to toggle document upload section visibility
    /** function toggleDocumentUploadSection() {
        documentUploadSection.style.display = isSpecialLeave() ? 'block' : 'none';
        validateRequest();
    } **/
    // Function to add files to the list
    function addFiles(newFiles) {
        const validTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/png'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        const validFiles = Array.from(newFiles).filter(file => {
            if (!validTypes.includes(file.type)) {
                alert(`File ${file.name} is not a supported type. Please upload PDF, DOC, DOCX, JPG, or PNG.`);
                return false;
            }
            if (file.size > maxSize) {
                alert(`File ${file.name} exceeds the 5MB size limit.`);
                return false;
            }
            return true;
        });
        files = [...files, ...validFiles];
        updateFileList();
        validateRequest();
    }
    // Function to update the file list UI
    function updateFileList() {
        fileListItems.innerHTML = '';
        if (files.length === 0) {
            noFilesMessage.style.display = 'block';
            fileList.style.display = 'none';
        } else {
            noFilesMessage.style.display = 'none';
            fileList.style.display = 'block';
            files.forEach((file, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                    <span>${file.name}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-index="${index}">
                        <i data-lucide="trash-2"></i>
                    </button>
                `;
                fileListItems.appendChild(li);
                li.querySelector('button').addEventListener('click', () => {
                    files.splice(index, 1);
                    updateFileList();
                    validateRequest();
                });
            });
            lucide.createIcons();
        }
    }
    // Drag and drop event handlers
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-secondary');
        dropZone.classList.add('border-primary', 'bg-light');
    });
    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-primary', 'bg-light');
        dropZone.classList.add('border-secondary');
    });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-primary', 'bg-light');
        dropZone.classList.add('border-secondary');
        addFiles(e.dataTransfer.files);
    });
    // File input event handler
    fileInput.addEventListener('change', () => {
        addFiles(fileInput.files);
    });
    // Browse link click handler
    browseLink.addEventListener('click', (e) => {
        e.preventDefault();
        fileInput.click();
    });
    // Form validation
    function validateRequest() {
        const typeSelected = leaveType.value.trim() !== '';
        const daysValue = parseFloat(daysNeeded.value);
        const daysEntered = !isNaN(daysValue) && daysValue >= 0.5;
        const selectedText = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase();
        const isSpecialLeaveType = isSpecialLeave();
        if (!typeSelected || !daysEntered) {
            confirmBtn.disabled = true;
            return;
        }
        // Additional validation: ensure calculated days do not exceed required span
        const calcDays = calculateDays(startDatePicker.element.value, endDatePicker.element.value);
        const requiredSpan = Math.ceil(daysValue);
        if (calcDays && calcDays > requiredSpan) {
            //confirmBtn.disabled = true;
            return; // Already shown in UI, but disable submit
        }
        const selectedLeaveType = leaveTypes.find(type => type.id == leaveType.value);
        // Handle maternity leave logic
        if (selectedText.includes('maternity')) {
            if (gender.toLowerCase() === 'male') {
                confirmBtn.disabled = true;
                alert('Male employees are not allowed to apply for maternity leave.');
                return;
            } else if (gender.toLowerCase() === 'female' && selectedLeaveType) {
                const maxDays = parseInt(selectedLeaveType.max_days_per_year, 10);
                if (daysValue > maxDays) {
                    confirmBtn.disabled = true;
                    alert(`For female employees, maternity leave is limited to ${maxDays} days.`);
                    return;
                }
            }
        }
        // Handle paternity leave logic
        if (selectedText.includes('paternity')) {
            if (gender.toLowerCase() === 'female') {
                confirmBtn.disabled = true;
                alert('Female employees are not allowed to apply for paternity leave.');
                return;
            } else if (gender.toLowerCase() === 'male' && selectedLeaveType) {
                const maxDays = parseInt(selectedLeaveType.max_days_per_year, 10);
                if (daysValue > maxDays) {
                    confirmBtn.disabled = true;
                    alert(`For male employees, paternity leave is limited to ${maxDays} days.`);
                    return;
                }
            }
        } else if (selectedText === 'annual leave' && daysValue > leaveBalance) {
            confirmBtn.disabled = true;
            return;
        }
        // Handle morning leave logic
        if (selectedLeaveType && morningLeave && selectedLeaveType.id === morningLeave.id) {
            const maxDays = parseInt(selectedLeaveType.max_days_per_year, 10);
            if (!isNaN(maxDays) && daysValue > maxDays) {
                confirmBtn.disabled = true;
                alert(`Morning leave is limited to ${maxDays} days.`);
                return;
            }
        }
        // Handle marriage leave logic
        if (selectedLeaveType && marriageLeave && selectedLeaveType.id === marriageLeave.id) {
            const maxDays = parseInt(selectedLeaveType.max_days_per_year, 10);
            if (!isNaN(maxDays) && daysValue > maxDays) {
                confirmBtn.disabled = true;
                alert(`Marriage leave is limited to ${maxDays} days.`);
                return;
            }
        }
        // Require files for special leave types
        /**if (isSpecialLeaveType && files.length === 0) {
            confirmBtn.disabled = true;
            alert('Please upload at least one supporting document for Exam, Sick, or Court leave.');
            return;
        }
            */
        // Enable button if all validations pass
        confirmBtn.disabled = false;
    }
    // Re-check whenever fields change
    leaveType.addEventListener('change', () => {
        //toggleDocumentUploadSection();
        validateRequest();
    });
    daysNeeded.addEventListener('input', () => {
        // Auto-fill if start date is already selected
        if (startDatePicker.selectedDates[0]) {
            autoFillEndAndReturn();
        }
        updateDateCalculation();
        validateRequest();
    });
    fileInput.addEventListener('change', validateRequest);
    // Initial calculation and validation
    //toggleDocumentUploadSection();
    updateDateCalculation();
    validateRequest();
</script>
<script>
// HTMX helpers for this modal (same pattern used in your updateLeaveBalance example)

document.addEventListener("htmx:beforeRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        // Disable all inputs during submission
        form.querySelectorAll("input, textarea, select, button").forEach(el => {
            el.disabled = true;
        });
        // Clear previous messages
        const responseDiv = document.getElementById("modal-response");
        if (responseDiv) responseDiv.innerHTML = '';
    }
});

document.addEventListener("htmx:afterRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        // Re-enable everything after request finishes
        form.querySelectorAll("input, textarea, select, button").forEach(el => {
            el.disabled = false;
        });
    }
});
</script>