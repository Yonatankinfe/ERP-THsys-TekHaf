<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <form id="performanceForm" method="post" action="<?= $adminLink . 'newPerformanceSave' ?>" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="performanceModalLabel"><?= lang('Hr.createPerformancePeriod') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <style>
                        .nav-tabs .nav-link {
                            padding: 12px 20px;
                            border-radius: 8px 8px 0 0;
                            font-size: 1.05rem;
                        }

                        .nav-tabs .nav-link.active {
                            background-color: #0d6efd !important;
                            color: white !important;
                            border-color: #0d6efd;
                        }

                        .attachment-row {
                            transition: all 0.3s ease;
                            border: 1px solid #dee2e6 !important;
                        }

                        .attachment-row:hover {
                            border-color: #0d6efd !important;
                            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1);
                        }
                    </style>
                    
                    <div class="row">
                        <!-- Title -->
                        <div class="col-12 mb-4">
                            <label for="title" class=" ">
                                <?= lang('Hr.titlePerformnace') ?> <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="title" 
                                   name="title" 
                                   required>
                        </div>
                        <!-- Description -->
                        <div class="col-12 mb-4">
                            <label for="description" class=" ">
                                <?= lang('Hr.description') ?>
                            </label>
                            <textarea class="form-control" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                            ></textarea>
                        </div>
                    </div>

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-underline mb-4" id="performanceTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" 
                                    id="general-tab" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#general" 
                                    type="button" 
                                    role="tab">
                                <i class="fas fa-cog me-2"></i> <?= lang('Hr.general') ?>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" 
                                    id="attachments-tab" 
                                    data-bs-toggle="tab" 
                                    data-bs-target="#attachments" 
                                    type="button" 
                                    role="tab">
                                <i class="fas fa-paperclip me-2"></i> <?= lang('Hr.attachments') ?>
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="performanceTabContent">
                        <!-- General Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="start_date" class=" ">
                                        <?= lang('Hr.startDate') ?> <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="start_date" 
                                           name="start_date" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="end_date" class=" ">
                                        <?= lang('Hr.endDate') ?> <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control" 
                                           id="end_date" 
                                           name="end_date" 
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class=" ">
                                        <?= lang('Hr.status') ?> <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value=""><?= lang('Hr.selectStatus') ?></option>
                                        <option value="draft"><?= lang('Hr.draft') ?></option>
                                        <option value="active"><?= lang('Hr.active') ?></option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="total_weight" class=" ">
                                        <?= lang('Hr.totalWeight') ?> <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           class="form-control text-primary"
                                           id="total_weight"
                                           name="total_weight"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           required>
                                    <div class="form-text text-muted mt-2">
                                        <!-- Optional help text -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attachments Tab -->
                        <div class="tab-pane fade" id="attachments" role="tabpanel" aria-labelledby="attachments-tab">
                            <div id="attachmentsContainer" class="mb-4">
                                <!-- Initial attachment row -->
                                <div class="attachment-row row align-items-end g-3 mb-3 p-3 border rounded-3 bg-light shadow-sm">
                                    <div class="row-md-12">
                                        <div class="col-lg-9 col-md-8">
                                            <label class="text-muted small">
                                                <?= lang('Hr.document') ?> <span class="text-secondary"><?= lang('Hr.optional') ?></span>
                                            </label>
                                            <input type="file"
                                                   name="performance_attachments[]"
                                                   class="form-control"
                                                   accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
                                        </div>
                                        <div class="col-lg-3 col-md-4">
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm w-100 remove-attachment d-none">
                                                <i class="fas fa-trash me-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" 
                                    id="addAttachment" 
                                    class="btn btn-outline-primary rounded-pill px-4 shadow-sm">
                                <i class="fas fa-plus me-2"></i> <?= lang('Hr.addAttachment') ?>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.createPerformancePeriodButton') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Initialize flatpickr for date inputs
    flatpickr("#start_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1
        }
    });

    flatpickr("#end_date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1
        }
    });

    // Optional: Validate that end_date is not before start_date
    document.getElementById('performanceForm').addEventListener('submit', function(e) {
        const startDate = new Date(document.getElementById('start_date').value);
        const endDate = new Date(document.getElementById('end_date').value);

        if (endDate < startDate) {
            e.preventDefault();
            alert('End date cannot be earlier than start date.');
        }
    });
</script>

<script>
    document.getElementById('addAttachment').addEventListener('click', function() {
        const container = document.getElementById('attachmentsContainer');
        const rowCount = container.querySelectorAll('.attachment-row').length + 1;

        const row = document.createElement('div');
        row.className = 'attachment-row row align-items-end g-3 mb-3 p-3 border rounded-3 bg-light shadow-sm position-relative';

        row.innerHTML = `
           <div class="row mb-3 align-items-end">
            <div class="col-lg-9 col-md-8">
                <label class="form-label fw-semibold small text-muted">
                    <?= lang('Hr.document') ?> #${rowCount} <span class="text-secondary"><?= lang('Hr.optional') ?></span>
                </label>
                <input type="file" 
                       name="performance_attachments[]" 
                       class="form-control"
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg">
            </div>

            <div class="col-lg-3 col-md-4">
                <button type="button" class="btn btn-danger btn-sm w-100 remove-attachment">
                    <i class="fas fa-trash me-1"></i> 
                </button>
            </div>
        </div>`;

        container.appendChild(row);

        // Remove button functionality
        row.querySelector('.remove-attachment').addEventListener('click', function() {
            row.style.transition = 'all 0.3s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            setTimeout(() => row.remove(), 300);
        });
    });
</script>