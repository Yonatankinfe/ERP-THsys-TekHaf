<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered"> 
        <div id="modal-response"></div>
            <form id="rejectForm" 
                hx-post="<?= $adminLink . 'edit-request/' . esc($leave->hash_id) ?>"
                hx-encoding="multipart/form-data"
                hx-target="#modal-response"
                hx-swap="innerHTML"
                hx-indicator="#submitSpinner">

            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="approvalModalLabel"><?= lang('Hr.leaveApplicationForm') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    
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
                            <input type="text" class="form-control" id="approver_name" value="<?= old('approver_name', $supervisorFullname ?? '') ?>" readonly required>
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
                                        <?= old('leave_type', $leave->leave_type_id ?? '') == $type->id ? 'selected' : '' ?>>
                                        <?= esc($type->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="days_needed"><?= lang('Hr.daysNeeded') ?> <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="days_needed" name="days_needed" min="1" value="<?= old('days_needed', $leave->days_needed ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="start_date"><?= lang('Hr.startDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= old('start_date', $leave->start_date ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="end_date"><?= lang('Hr.endDate') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= old('end_date', $leave->end_date ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="return_date"><?= lang('Hr.returningDay') ?> <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="return_date" name="return_date" value="<?= old('return_date', $leave->return_date ?? '') ?>" required>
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
                            <div class="col-md-4">
                                <label for="phone_number"><?= lang('Hr.phoneNumber') ?> </label>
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
                    <div id="documentUploadSection" class="mt-4" style="display: none;">
                        <label class="form-label"><?= lang('Hr.uploadSupportingDocuments') ?> <span class="text-danger">*</span></label>
                        <div id="dropZone" class="border border-2 border-dashed rounded p-4 text-center">
                            <input 
                                type="file" 
                                name="documents[]" 
                                multiple 
                                accept=".pdf,.doc,.docx,.jpg,.png" 
                                class="d-none" 
                                id="fileInput"
                            >
                            <div id="noFilesMessage">
                                <i data-lucide="upload" class="mb-2" style="font-size: 24px;"></i>
                                <p><?= lang('Hr.dragAndDropFilesHereOr') ?> <a href="#" id="browseLink" class="text-primary">browse</a></p>
                                <small class="text-muted"><?= lang('Hr.supportedFormats') ?></small>
                            </div>
                            <div id="fileList" class="mt-2" style="display: none;">
                                <ul class="list-group" id="fileListItems"></ul>
                            </div>
                            <!-- Existing Documents Section -->
                            <?php if (!empty($documents)): ?>
                                <div id="existingDocuments" class="mt-3">
                                    <h6><?= lang('Hr.existingDocuments') ?></h6>
                                    <ul class="list-group" id="existingDocumentsList">
                                        <?php foreach ($documents as $document): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span class="me-auto"><?= esc($document->document_number ?: basename($document->path)) ?></span>
                                                <div>
                                                  <?php $document_path = str_replace('\\', '/', $document->path); ?>
                                                    <a href="<?= base_url(str_replace('public/', '', $document_path)) ?>"  download class="btn btn-sm btn-primary  me-2">
                                                        <i data-lucide="download"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger delete-existing-document" data-document-id="<?= esc($document->id) ?>">
                                                        <i data-lucide="trash-2"></i>
                                                    </button>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                        <?php if ('N/B' == $supervisorFullname): ?>
                         <div class="alert alert-warning d-flex align-items-center w-100" role="alert">
                            <i data-lucide="alert-triangle" class="me-2"></i>
                            <div>
                                <?= lang('Hr.needApproverMessage') ?: 'You must have an assigned approver to submit a request.' ?>
                            </div>
                        </div>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary rounded-pill" id="confirmApprovalBtn">
                                <span id="submitSpinner" class="htmx-indicator spinner-border spinner-border-sm me-1" role="status"></span>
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

    // Initialize Flatpickr Date Pickers
    const flatpickrConfig = {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1
        },
    };

    flatpickr("#start_date", flatpickrConfig);
    flatpickr("#end_date", flatpickrConfig);
    flatpickr("#return_date", flatpickrConfig);

    // Pass PHP balance to JS
    const leaveBalance = <?= json_encode($leaveBalance ?? 0) ?>;

    // Pass leave types with max_days_per_year to JS
    const leaveTypes = <?= json_encode($leaveTypes) ?>;

    // Pass existing documents to JS
    const existingDocuments = <?= json_encode($documents ?? []) ?>;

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
    let files = [];

    // Disable button by default
    confirmBtn.disabled = true;

    // Function to check if selected leave type requires document upload
    function isSpecialLeave() {
        const selectedText = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase();
        return ['exam leave', 'sick leave', 'court leave'].includes(selectedText);
    }

    // Function to toggle document upload section visibility
    function toggleDocumentUploadSection() {
        documentUploadSection.style.display = isSpecialLeave() ? 'block' : 'none';
        validateRequest();
    }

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
        const totalDocuments = files.length + (existingDocuments ? existingDocuments.length : 0);
        if (totalDocuments === 0) {
            noFilesMessage.style.display = 'block';
            fileList.style.display = 'none';
        } else {
            noFilesMessage.style.display = 'none';
            fileList.style.display = 'block';
            files.forEach((file, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                    <span class="me-auto">${file.name}</span>
                    <button type="button" class="btn btn-sm btn-danger" data-index="${index}">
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

    // Handle deletion of existing documents
    document.querySelectorAll('.delete-existing-document').forEach(button => {
        button.addEventListener('click', function() {
            const documentId = this.getAttribute('data-document-id');
            if (confirm('Are you sure you want to delete this document?')) {
                fetch('<?= $adminLink ?>delete-document/' + documentId, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.closest('li').remove();
                        existingDocuments = existingDocuments.filter(doc => doc.id != documentId);
                        updateFileList();
                        validateRequest();
                        alert('Document deleted successfully.');
                    } else {
                        alert('Failed to delete document: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error deleting document:', error);
                    alert('An error occurred while deleting the document.');
                });
            }
        });
    });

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
        const daysValue = parseInt(daysNeeded.value, 10);
        const daysEntered = !isNaN(daysValue) && daysValue > 0;
        const selectedText = leaveType.options[leaveType.selectedIndex]?.text.toLowerCase();
        const isSpecialLeaveType = isSpecialLeave();

        if (!typeSelected || !daysEntered) {
            confirmBtn.disabled = true;
            return;
        }

        const selectedLeaveType = leaveTypes.find(type => type.id == leaveType.value);

        // Handle maternity leave logic
        if (selectedText.includes('maternity')) {
            if (gender.toLowerCase() === 'male') {
                if (daysValue > 3) {
                    confirmBtn.disabled = true;
                    alert('For male employees, maternity leave is limited to 3 days or less.');
                    return;
                }
            } else if (gender.toLowerCase() === 'female' && selectedLeaveType) {
                const maxDays = parseInt(selectedLeaveType.max_days_per_year, 10);
                if (daysValue > maxDays) {
                    confirmBtn.disabled = true;
                    alert(`For female employees, maternity leave is limited to ${maxDays} days.`);
                    return;
                }
            }
        } else if (selectedText === 'annual leave' && daysValue > leaveBalance) {
            confirmBtn.disabled = true;
            return;
        }

        // Require files for special leave types
        if (isSpecialLeaveType && files.length === 0 && (existingDocuments ? existingDocuments.length : 0) === 0) {
            confirmBtn.disabled = true;
            alert('Please upload at least one supporting document for Exam, Sick, or Court leave.');
            return;
        }

        // Enable button if all validations pass
        confirmBtn.disabled = false;
    }

    // Re-check whenever fields change
    leaveType.addEventListener('change', () => {
        toggleDocumentUploadSection();
        validateRequest();
    });
    daysNeeded.addEventListener('input', validateRequest);
    fileInput.addEventListener('change', validateRequest);

    // Initial check for document upload section visibility
    toggleDocumentUploadSection();

    // Initial update for file list to handle existing documents in noFilesMessage
    updateFileList();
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