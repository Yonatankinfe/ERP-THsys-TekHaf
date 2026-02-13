<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <?php $adminLink = site_url(ADMIN_AREA . '/hr/leaves/'); ?>
    <a href=" <?= $adminLink ?>" class="back">&larr; <?= lang('Hr.leaveTitle') ?></a>
    <h2><?= lang('Hr.renewal') ?></h2> 
</x-page-head>

<!-- Stats Cards -->
<div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <!-- Eligible for Renewal -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-info-subtle text-info rounded-circle me-4">
                    <i data-lucide="award"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $eligibleCount ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.eligibleForRenewal') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Total active Employees  -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                    <i data-lucide="users"></i>
                </div>
                <div>
                    <h5 class="fs-2 text-dark mb-0"><?= $countActiveEmployee ?></h5>
                    <h5 class="text-muted mb-1"><?= lang('Hr.totalActiveEmployees') ?></h5>
                </div>
            </div>
        </div>
    </div>

    
</div>

<x-admin-box>
    <!-- Including Flatpickr CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
   

       <!-- Eligible for Renewal Tab -->
            <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="eligible-search-filter" class="form-control border-start-0" placeholder="Search eligible...">
                                <button id="eligible-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="eligible-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="eligible-updated-from-filter" class="form-label"><?= lang('Hr.hiredFrom') ?></label>
                                        <input type="text" id="eligible-updated-from-filter" class="form-control flatpickr" placeholder="Select from date">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="eligible-updated-to-filter" class="form-label"><?= lang('Hr.hiredTo') ?></label>
                                        <input type="text" id="eligible-updated-to-filter" class="form-control flatpickr" placeholder="Select to date">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="eligible-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clearFilters') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form id="bulk-renewal-form">
                <?= csrf_field() ?>  
                <div class="table-responsive">
                    <table class="table table-border-1 table-hover align-middle" id="eligible-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3"><?= lang('Hr.employeeName') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.hiredDate') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.renewedBalance') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($eligible as $index => $item) : ?>
                                <tr data-row="<?= $index ?>">
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= esc($item->employee_name) ?></div>
                                        <input type="hidden" name="rows[<?= $index ?>][employee_id]" value="<?= $item->lb->employee_id ?>">
                                        <input type="hidden" name="rows[<?= $index ?>][leave_type_id]" value="<?= $item->lb->leave_type_id ?>">
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="fw-medium"><?= date('M j, Y', strtotime($item->hired_date)) ?></div>
                                    </td>
                                    <td class="px-4 py-2">
                                        <div class="input-group input-group-sm">
                                            <input type="number" 
                                                class="form-control renewal-input" 
                                                name="rows[<?= $index ?>][current_balance]" 
                                                value="<?= esc($item->renewal_amount) ?>" 
                                                step="0.5" 
                                                min="0" 
                                                required>
                                            <span class="input-group-text"><?= lang('Hr.days') ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" id="bulk-save-btn" class="btn btn-primary rounded-pill">
                        <i class="fas fa-save me-1"></i><?= lang('Hr.saveAllRenewals') ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Bulk Confirmation Modal (Add this outside the tab, e.g., at the end of the view) -->
        
        <div class="modal fade" id="bulk-confirmation-modal" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="bulkConfirmModalLabel"><?= lang('Hr.confirmBulkRenewal') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeBulkModal()"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to insert the fields?</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" id="confirm-yes-btn" class="btn btn-primary rounded-pill"><?= lang('Hr.yes') ?></button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeBulkModal()"><?= lang('Hr.cancel') ?></button>
                    </div>
                </div>
            </div>
        </div>

        <script>
        $(document).ready(function() {
            let pendingFormData = null;  

            $('#bulk-renewal-form').on('submit', function(e) {
                e.preventDefault();
                
                pendingFormData = $(this).serialize();  // Store serialized data
                
                $('#bulk-confirmation-modal').modal('show');
            });

            $('#confirm-yes-btn').on('click', function() {
                if (!pendingFormData) return;
                
                $.ajax({
                    url: '<?= site_url('admin/hr/leaves/bulkRenewalSave') ?>',
                    type: 'POST',
                    data: pendingFormData,
                    dataType: 'json',
                    beforeSend: function() {
                        $('#bulk-save-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i>Saving...');
                        $('#bulk-confirmation-modal').modal('hide');  // Hide modal during save
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('Bulk renewal requests saved successfully!');  // Or use a toast/modal
                            location.reload();  // Reload to update the table
                        } else {
                            alert('Error: ' + (response.message || 'Failed to save renewals.'));
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr);  
                        alert('Error: ' + xhr.responseJSON?.message || 'An error occurred (Status: ' + xhr.status + ').');
                    },
                    complete: function() {
                        $('#bulk-save-btn').prop('disabled', false).html('<i class="fas fa-save me-1"></i>Save All Renewals');
                        pendingFormData = null;  
                    }
                });
            });

            $('.renewal-input').on('input', function() {
                const val = parseFloat($(this).val());
                if (isNaN(val) || val < 0) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        });

        function closeBulkModal() {
            $('#bulk-confirmation-modal').modal('hide');
            pendingFormData = null;  
        }
        </script>
    </div>

    <script>
        $(document).ready(function() {
            // --- Initialize Flatpickr for date pickers ---
            flatpickr(".flatpickr", {
                dateFormat: "M j, Y",
                allowInput: true
            });

            // --- DataTable Initialization for Pending Table ---
            const pendingTable = $('#pending-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": [2, 4]
                }]
            });

            // --- DataTable Initialization for Eligible Table ---
            const eligibleTable = $('#eligible-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 2
                }]
            });

            // --- DataTable Initialization for Not Requested Table ---
            const notRequestedTable = $('#not-requested-table').DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "columnDefs": [{
                    "orderable": false,
                    "targets": 2
                }]
            });

            // --- Get references to Pending DOM elements ---
            const pendingFilterToggleButton = $('#pending-filter-toggle-button');
            const pendingFilterPanel = $('#pending-filter-panel');
            const pendingClearButton = $('#pending-clear-filters-button');
            const pendingUpdatedFromFilter = $('#pending-updated-from-filter');
            const pendingUpdatedToFilter = $('#pending-updated-to-filter');

            // --- Get references to Eligible DOM elements ---
            const eligibleFilterToggleButton = $('#eligible-filter-toggle-button');
            const eligibleFilterPanel = $('#eligible-filter-panel');
            const eligibleClearButton = $('#eligible-clear-filters-button');
            const eligibleUpdatedFromFilter = $('#eligible-updated-from-filter');
            const eligibleUpdatedToFilter = $('#eligible-updated-to-filter');

            // --- Get references to Not Requested DOM elements ---
            const notRequestedFilterToggleButton = $('#not-requested-filter-toggle-button');
            const notRequestedFilterPanel = $('#not-requested-filter-panel');
            const notRequestedClearButton = $('#not-requested-clear-filters-button');
            const notRequestedHiredFromFilter = $('#not-requested-hired-from-filter');
            const notRequestedHiredToFilter = $('#not-requested-hired-to-filter');

            // --- Real-time search for Pending ---
            $('#pending-search-filter').on('keyup', function() {
                pendingTable.search(this.value).draw();
            });

            // --- Real-time search for Eligible ---
            $('#eligible-search-filter').on('keyup', function() {
                eligibleTable.search(this.value).draw();
            });

            // --- Real-time search for Not Requested ---
            $('#not-requested-search-filter').on('keyup', function() {
                notRequestedTable.search(this.value).draw();
            });

            // --- Date Filter Logic for Pending ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'pending-table') return true;
                    const fromDate = pendingUpdatedFromFilter.val();
                    const toDate = pendingUpdatedToFilter.val();
                    const rowDate = data[1];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!fromDate && !toDate) return true;

                    const rowD = parseDate(rowDate);
                    const fD = fromDate ? parseDate(fromDate) : null;
                    const tD = toDate ? parseDate(toDate) : null;

                    if (fD && rowD < fD) return false;
                    if (tD && rowD > tD) return false;

                    return true;
                }
            );

            pendingUpdatedFromFilter.on('change', function() {
                pendingTable.draw();
            });

            pendingUpdatedToFilter.on('change', function() {
                pendingTable.draw();
            });

            // --- Date Filter Logic for Eligible (now on hired date, column 1) ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'eligible-table') return true;
                    const fromDate = eligibleUpdatedFromFilter.val();
                    const toDate = eligibleUpdatedToFilter.val();
                    const rowDate = data[1];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!fromDate && !toDate) return true;

                    const rowD = parseDate(rowDate);
                    const fD = fromDate ? parseDate(fromDate) : null;
                    const tD = toDate ? parseDate(toDate) : null;

                    if (fD && rowD < fD) return false;
                    if (tD && rowD > tD) return false;

                    return true;
                }
            );

            eligibleUpdatedFromFilter.on('change', function() {
                eligibleTable.draw();
            });

            eligibleUpdatedToFilter.on('change', function() {
                eligibleTable.draw();
            });

            // --- Date Filter Logic for Not Requested (hired date, column 1) ---
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (settings.nTable.id !== 'not-requested-table') return true;
                    const fromDate = notRequestedHiredFromFilter.val();
                    const toDate = notRequestedHiredToFilter.val();
                    const rowDate = data[1];

                    const parseDate = (dateStr) => {
                        return new Date(dateStr);
                    };

                    if (!fromDate && !toDate) return true;

                    const rowD = parseDate(rowDate);
                    const fD = fromDate ? parseDate(fromDate) : null;
                    const tD = toDate ? parseDate(toDate) : null;

                    if (fD && rowD < fD) return false;
                    if (tD && rowD > tD) return false;

                    return true;
                }
            );

            notRequestedHiredFromFilter.on('change', function() {
                notRequestedTable.draw();
            });

            notRequestedHiredToFilter.on('change', function() {
                notRequestedTable.draw();
            });

            // --- Function to toggle filter panels ---
            const toggleFilterPanel = (panel) => {
                panel.toggleClass('d-none');
            };

            // --- Event Listeners for Pending Filter Panel ---
            pendingFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(pendingFilterPanel);
            });

            // --- Event Listeners for Eligible Filter Panel ---
            eligibleFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(eligibleFilterPanel);
            });

            // --- Event Listeners for Not Requested Filter Panel ---
            notRequestedFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                toggleFilterPanel(notRequestedFilterPanel);
            });

            // --- Clear all filters for Pending ---
            pendingClearButton.on('click', function() {
                $('#pending-search-filter').val('');
                $('#pending-updated-from-filter').val('');
                $('#pending-updated-to-filter').val('');
                pendingTable.search('').draw();
                toggleFilterPanel(pendingFilterPanel);
            });

            // --- Clear all filters for Eligible ---
            eligibleClearButton.on('click', function() {
                $('#eligible-search-filter').val('');
                $('#eligible-updated-from-filter').val('');
                $('#eligible-updated-to-filter').val('');
                eligibleTable.search('').draw();
                toggleFilterPanel(eligibleFilterPanel);
            });

            // --- Clear all filters for Not Requested ---
            notRequestedClearButton.on('click', function() {
                $('#not-requested-search-filter').val('');
                $('#not-requested-hired-from-filter').val('');
                $('#not-requested-hired-to-filter').val('');
                notRequestedTable.search('').draw();
                toggleFilterPanel(notRequestedFilterPanel);
            });

            // --- Close filter panels when clicking outside ---
            $(window).on('click', function(event) {
                // Pending Panel
                const isClickInsidePendingPanel = pendingFilterPanel.is(event.target) || pendingFilterPanel.has(event.target).length > 0;
                const isClickOnPendingToggleButton = pendingFilterToggleButton.is(event.target) || pendingFilterToggleButton.has(event.target).length > 0;
                if (!pendingFilterPanel.hasClass('d-none') && !isClickInsidePendingPanel && !isClickOnPendingToggleButton) {
                    toggleFilterPanel(pendingFilterPanel);
                }
                // Eligible Panel
                const isClickInsideEligiblePanel = eligibleFilterPanel.is(event.target) || eligibleFilterPanel.has(event.target).length > 0;
                const isClickOnEligibleToggleButton = eligibleFilterToggleButton.is(event.target) || eligibleFilterToggleButton.has(event.target).length > 0;
                if (!eligibleFilterPanel.hasClass('d-none') && !isClickInsideEligiblePanel && !isClickOnEligibleToggleButton) {
                    toggleFilterPanel(eligibleFilterPanel);
                }
                // Not Requested Panel
                const isClickInsideNotRequestedPanel = notRequestedFilterPanel.is(event.target) || notRequestedFilterPanel.has(event.target).length > 0;
                const isClickOnNotRequestedToggleButton = notRequestedFilterToggleButton.is(event.target) || notRequestedFilterToggleButton.has(event.target).length > 0;
                if (!notRequestedFilterPanel.hasClass('d-none') && !isClickInsideNotRequestedPanel && !isClickOnNotRequestedToggleButton) {
                    toggleFilterPanel(notRequestedFilterPanel);
                }
            });
        });
    </script>
</x-admin-box>

<?php $this->endSection() ?>