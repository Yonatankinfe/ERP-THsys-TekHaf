<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<style>
    .filter-toggle-btn {
        transition: all 0.3s ease;
    }
    .filter-toggle-btn.collapsed {
        border-color: #dee2e6;
    }
    .filter-container {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
    }
    .ts-control {
        border-color: #dee2e6;
    }
    .ts-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>


<x-page-head>
    <div class="row">
        <div class="col">
            <h2 class="text-2xl font-semibold"><?= lang('Purchasing.storeIssueVouchersTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('storeissuevouchers.create')): ?>
        <div class="col-auto">          
            <a href="<?= url_to('store-issue-voucher-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                <i class="fas fa-plus me-2"></i><?= lang('Purchasing.newStoreIssueVoucherPage') ?>
            </a>
        </div>
    <?php endif ?>
</div>
</x-page-head>

<!-- Enhanced Statistics Cards -->

<div class="st-kpis d-none">
    <div class="st-kpi">
        <span class="st-kpi__label"><?= lang('Purchasing.labelToday') ?></span>
        <span class="st-kpi__value"><?= $stats['today']['total_count'] ?></span>
        <span class="st-kpi__meta"><?= short_number($stats['today']['total_amount']) ?></span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label"><?= lang('Purchasing.labelPast7Days') ?></span>
        <span class="st-kpi__value"><?= $stats['past7Days']['total_count'] ?></span>
        <span class="st-kpi__meta"><?= short_number($stats['past7Days']['total_amount']) ?></span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label"><?= lang('Purchasing.labelPast30Days') ?></span>
        <span class="st-kpi__value"><?= $stats['past30Days']['total_count'] ?></span>
        <span class="st-kpi__meta"><?= short_number($stats['past30Days']['total_amount']) ?></span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Growth · Month over Month</span>
        <span class="st-kpi__value text-success">
                            <i class="fas fa-arrow-up me-1" aria-hidden="true"></i>
                        350%
        </span>
        <span class="st-kpi__meta">
            avg 0.3/day · this month 9 · last 2        </span>
    </div>
</div>


<div class="row mb-3">
    <div class="col-12 col-md-6 col-xl-3 mb-3">
        <div class="card border rounded-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-title"><?= lang('Purchasing.labelSIV') ?> <br>
                    <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelToday') ?></span>
                </h6>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <span class="h2"><?= $stats['today']['total_count'] ?></span>
                        <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                        <br>
                        <span class="h5"><?= short_number($stats['today']['total_amount']) ?></span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border rounded-pill px-2"><?= lang('Purchasing.statInternal') ?>: <?= $stats['today']['internal_count'] ?></span><br>
                        <span class="badge bg-light text-dark border rounded-pill px-2 mt-1"><?= lang('Purchasing.statExternal') ?>: <?= $stats['today']['external_count'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-xl-3 mb-3">
        <div class="card border rounded-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-title"><?= lang('Purchasing.labelSIV') ?> <br>
                    <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast7Days') ?></span>
                </h6>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <span class="h2"><?= $stats['past7Days']['total_count'] ?></span>
                        <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                        <br>
                        <span class="h5"><?= short_number($stats['past7Days']['total_amount']) ?></span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border rounded-pill px-2"><?= lang('Purchasing.statInternal') ?>: <?= $stats['past7Days']['internal_count'] ?></span><br>
                        <span class="badge bg-light text-dark border rounded-pill px-2 mt-1"><?= lang('Purchasing.statExternal') ?>: <?= $stats['past7Days']['external_count'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 col-xl-3 mb-3">
        <div class="card border rounded-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-title"><?= lang('Purchasing.labelSIV') ?> <br>
                    <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast30Days') ?></span>
                </h6>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <span class="h2"><?= $stats['past30Days']['total_count'] ?></span>
                        <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                        <br>
                        <span class="h5"><?= short_number($stats['past30Days']['total_amount']) ?></span>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border rounded-pill px-2"><?= lang('Purchasing.statInternal') ?>: <?= $stats['past30Days']['internal_count'] ?></span><br>
                        <span class="badge bg-light text-dark border rounded-pill px-2 mt-1"><?= lang('Purchasing.statExternal') ?>: <?= $stats['past30Days']['external_count'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Growth Indicator Card -->
    <div class="col-12 col-md-6 col-xl-3 mb-3">
        <div class="card border rounded-3 shadow-sm <?= $stats['monthOverMonthGrowth'] >= 0 ? 'border-success' : 'border-danger' ?>">
            <div class="card-body">
                <h6 class="card-title"><?= lang('Purchasing.statGrowth') ?> <br>
                    <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.statMonthOverMonth') ?></span>
                </h6>
                <div class="d-flex align-items-center">
                    <span class="h2 me-2">
                        <?php if ($stats['monthOverMonthGrowth'] >= 0): ?>
                            <i class="fas fa-arrow-up text-success"></i>
                        <?php else: ?>
                            <i class="fas fa-arrow-down text-danger"></i>
                        <?php endif; ?>
                        <?= number_format(abs($stats['monthOverMonthGrowth']), 1) ?>%
                    </span>
                    <div>
                        <small class="text-muted"><?= lang('Purchasing.statAveragePerDay') ?>: <?= short_number($stats['avgPerDay']) ?>/<?= lang('Purchasing.labelDay') ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <div x-data="{ 
        filtersOpen: false, 
        transactionType: '',
        showInternalFilters: false,
        showExternalFilters: false
    }">
    <!-- Filter Toggle Button -->
    <div class="d-flex justify-content-end mb-3">
        <button 
        @click="filtersOpen = !filtersOpen" 
        :class="{ 'collapsed': !filtersOpen }"
        class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill"
        type="button"
        >
        <span x-text="filtersOpen ? '<?= lang('Purchasing.filterHide') ?>' : '<?= lang('Purchasing.filterShow') ?>'"></span>
        <span class="ms-2">
            <svg x-show="!filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
            </svg>
            <svg x-show="filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-up" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/>
            </svg>
        </span>
    </button>
</div>

<!-- Filter Section -->
<div x-show="filtersOpen" x-collapse.duration.300ms class="filter-container">
    <div class="row">
        <div class="col-md-6 mb-3">
            <input type="search" class="form-control" id="item_search" name="item_search" 
            placeholder="<?= lang('Purchasing.filterSearchPlaceholder') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <input type="text" class="form-control" id="reference_number" 
            placeholder="<?= lang('Purchasing.filterReferenceNumber') ?>">
        </div>
    </div>

    <div class="row mb-4 border-bottom pb-4">
        <div class="col-md-2">
            <label for="startDate" class="form-label"><?= lang('Purchasing.labelStartDate') ?></label>
            <input type="text" class="form-control" id="startDate" autocomplete="off" placeholder="From">
        </div>
        <div class="col-md-2">
            <label for="endDate" class="form-label"><?= lang('Purchasing.labelEndDate') ?></label>
            <input type="text" class="form-control" id="endDate" autocomplete="off" placeholder="To">
        </div>
        <div class="col-md-2">
            <label for="transactionType" class="form-label"><?= lang('Purchasing.filterTransactionType') ?></label>
            <select class="form-select rounded-pill" id="transactionType" x-model="transactionType" 
            @change="showInternalFilters = (transactionType == 'internal'); 
            showExternalFilters = (transactionType == 'external')">
            <option value=""><?= lang('Purchasing.filterAllTypes') ?></option>
            <option value="internal"><?= lang('Purchasing.filterInternal') ?></option>
            <option value="external"><?= lang('Purchasing.filterExternal') ?></option>
        </select>
    </div>
    <div class="col-md-2">
        <label for="approvalStatus" class="form-label"><?= lang('Purchasing.filterApprovalStatus') ?></label>
        <select class="form-select rounded-pill" id="approvalStatus" name="approvalStatus">
            <option value=""><?= lang('Purchasing.labelAll') ?></option>
            <option value="draft"><?= lang('Purchasing.filterDraft') ?></option>
            <option value="pending"><?= lang('Purchasing.filterPending') ?></option>
            <option value="approved"><?= lang('Purchasing.filterApproved') ?></option>
            <option value="cancelled"><?= lang('Purchasing.filterCancelled') ?></option>
        </select>
    </div>
    <div class="col-md-2">
        <label for="issueReason" class="form-label"><?= lang('Purchasing.filterIssueReason') ?></label>
        <select class="form-select rounded-pill" id="issueReason">
            <option value=""><?= lang('Purchasing.filterAllReasons') ?></option>
            <option value="production"><?= lang('Purchasing.filterProduction') ?></option>
            <option value="repair"><?= lang('Purchasing.filterRepair') ?></option>
            <option value="sales"><?= lang('Purchasing.filterSales') ?></option>
            <option value="sample"><?= lang('Purchasing.filterSample') ?></option>
            <option value="damaged"><?= lang('Purchasing.filterDamaged') ?></option>
            <option value="return_to_vendor"><?= lang('Purchasing.filterReturnToVendor') ?></option>
            <option value="internal_transfer"><?= lang('Purchasing.filterInternalTransfer') ?></option>
        </select>
    </div>
</div>

<!-- Dynamic Internal Filters -->
<div x-show="showInternalFilters" x-transition.duration.300ms>
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="departmentFilter" class="form-label"><?= lang('Purchasing.filterDepartment') ?></label>
            <select class="form-control" id="departmentFilter">
                <option value=""><?= lang('Purchasing.filterAllDepartments') ?></option>
                <?php if (isset($departments)): ?>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept->id ?>"><?= esc($dept->title) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>
</div>

<!-- Dynamic External Filters -->
<div x-show="showExternalFilters" x-transition.duration.300ms>
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="customerFilter" class="form-label"><?= lang('Purchasing.filterCustomer') ?></label>
            <select class="form-control" id="customerFilter">
                <option value=""><?= lang('Purchasing.filterAllCustomers') ?></option>
                <?php if (isset($customers)): ?>
                    <?php foreach ($customers as $cust): ?>
                        <option value="<?= $cust->id ?>"><?= esc($cust->title) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label for="deliveryNote" class="form-label"><?= lang('Purchasing.filterDeliveryNote') ?></label>
            <input type="text" class="form-control" id="deliveryNote" placeholder="<?= lang('Purchasing.filterDeliveryNotePlaceholder') ?>">
        </div>
        <div class="col-md-3">
            <label for="trackingNumber" class="form-label"><?= lang('Purchasing.filterTrackingNumber') ?></label>
            <input type="text" class="form-control" id="trackingNumber" placeholder="<?= lang('Purchasing.filterTrackingPlaceholder') ?>">
        </div>
    </div>
</div>

<div class="row mb-4 border-bottom pb-4">
    <div class="col-md-12 d-flex">
        <button id="applyFilters" class="btn btn-dark rounded-pill me-2">
            <i class="fas fa-search me-1"></i><?= lang('Purchasing.filterApply') ?>
        </button>
        <button id="clearFilters" class="btn btn-outline-dark rounded-pill">
            <i class="fas fa-eraser me-1"></i><?= lang('Purchasing.filterClear') ?>
        </button>
        <button id="resetFilters" class="btn btn-outline-secondary rounded-pill ms-2">
            <i class="fas fa-sync-alt me-1"></i><?= lang('Purchasing.filterResetAll') ?>
        </button>
    </div>
</div>
</div>

<div class="table-responsive mt-4">
    <table id="storeIssueVouchersTable" class="table table-hover align-middle" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('Purchasing.labelVoucherNumber') ?></th>
                <th><?= lang('Purchasing.labelIssueDate') ?></th>
                <th><?= lang('Purchasing.tableIssuedType') ?></th>
                <th><?= lang('Purchasing.tableIssuedTo') ?></th>
                <th><?= lang('Purchasing.tableAmounts') ?></th>
                <th><?= lang('Purchasing.labelStatus') ?></th>
                <th><?= lang('Purchasing.labelAction') ?></th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>
</div>
</x-admin-box>

<div id="quickview-container"></div>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>
<script>
    let storeIssueVouchersTable;

    $(document).ready(function() {
        window.storeIssueVouchersTable = $('#storeIssueVouchersTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: false,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            ajax: {
                url: '<?= $adminLink . 'get-store-issue-vouchers-data' ?>',
                dataSrc: 'data',
                data: function (d) {
                    // Pass all filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.approval_status = $('#approvalStatus').val();
                    d.transaction_type = $('#transactionType').val();
                    d.department_id = $('#departmentFilter').val();
                    d.customer_id = $('#customerFilter').val();
                    d.issue_reason = $('#issueReason').val();
                    d.item_search = $('#item_search').val();
                    d.reference_number = $('#reference_number').val();
                    d.delivery_note = $('#deliveryNote').val();
                    d.tracking_number = $('#trackingNumber').val();
                }
            },
            order: [[1, 'desc']],
            columns: [
                { data: 0, orderable: true },
                { data: 1, orderable: true },
                { data: 2, orderable: true },
                { data: 3, orderable: true },
                { data: 4, orderable: true },
                { data: 5, orderable: true },
                { data: 6, orderable: false, className: 'text-end' }
            ],            
            layout: {
                topStart: {
                    div: {
                    html: '<div class="erp-bom-search">'
                        + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                        + '<input type="text" id="dt_search" name="dt_search" class="erp-bom-search__input" '
                        + 'placeholder="Search voucher #, Issued to…" autocomplete="off" '
                        + 'aria-label="Search voucher #, Issued to">'
                        + '</div>'
                }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> <?= lang('Purchasing.exportExcel') ?>',
                    title: 'Store_Issue_Vouchers_List_<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf"></i> Export to PDF',
                    title: 'Store Issue Vouchers List',
                    className: 'btn btn-danger btn-sm me-1',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                }
            ]
        });


    // Custom po-bom-search input → DataTable global search (350ms debounce,
    // mirroring the old hx-trigger="keyup changed delay:350ms" behaviour).
    let gridSearchTimer = null;
    $('#dt_search').on('input', function () {
        clearTimeout(gridSearchTimer);
        const value = this.value;
        gridSearchTimer = setTimeout(function () {
            window.storeIssueVouchersTable.search(value).draw();
        }, 350);
    });


        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            window.storeIssueVouchersTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#approvalStatus').val('');
            $('#transactionType').val('');
            $('#departmentFilter').val('');
            $('#customerFilter').val('');
            $('#issueReason').val('');
            $('#item_search').val('');
            $('#reference_number').val('');
            $('#deliveryNote').val('');
            $('#trackingNumber').val('');
            $('#dt_search').val('');
            
            // Reset Alpine.js state
            if (typeof window.Alpine !== 'undefined') {
                // This will be handled by the Alpine component
            }

            window.storeIssueVouchersTable.search('').columns().search('').ajax.reload();            
            // storeIssueVouchersTable.ajax.reload();
        });

        $('#resetFilters').on('click', function() {
            $('#clearFilters').click();
        });

        // Enter key search
        $('#item_search, #reference_number, #deliveryNote, #trackingNumber').on('keypress', function(e) {
            if (e.which == 13) {
                $('#applyFilters').click();
            }
        });
    });
</script>


<script>
// Handle Quick View button clicks
    $(document).on('click', '.quick-view-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const transferId = $(this).data('voucher-id');
        const transferRef = $(this).data('voucher-ref');
        
    // Open quick view modal
        if (typeof htmx !== 'undefined') {
            htmx.ajax('GET', `<?= $adminLink ?>quick-view/${transferId}`, {
                target: '#quickview-container',
                swap: 'innerHTML'
            });
        }
    });

    // Handle Dispatch button clicks
    $(document).on('click', '.dispatch-transfer-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const transferId = $(this).data('voucher-id');
        const transferRef = $(this).data('voucher-ref');
        
        if (typeof htmx !== 'undefined') {
            htmx.ajax('GET', `<?= $adminLink ?>approval-modal/${transferId}`, {
                target: '#modals-container',
                swap: 'innerHTML'
            });
        }
        
    });

    // Handle Print button clicks
    $(document).on('click', '.print-voucher-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const hashId = $(this).data('hash-id');
        if (hashId) {
            window.open(`<?= $adminLink ?>print/${hashId}`, '_blank');
        }
    });


    $(document).on('click', '.print-gate-pass-voucher-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const hashId = $(this).data('hash-id');
        if (hashId) {
            window.open(`<?= $adminLink ?>print-gate-pass/${hashId}`, '_blank');
        }
    });


    // Global modal close functions
    window.closeModal = function() {
        const modal = document.getElementById('modal');
        const backdrop = document.getElementById('modal-backdrop');
        if (modal) modal.remove();
        if (backdrop) backdrop.remove();
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
    // Refresh table after modal closes
        if (typeof storeIssueVouchersTable !== 'undefined') {
            storeIssueVouchersTable.ajax.reload(null, false);
        }
    };

    window.closeQuickView = function() {
        const modal = document.getElementById('quickview-modal');
        const backdrop = document.getElementById('quickview-backdrop');
        if (modal) modal.remove();
        if (backdrop) backdrop.remove();
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    };

// Close modals on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (document.getElementById('quickview-modal')) {
                closeQuickView();
            } else if (document.getElementById('modal')) {
                closeModal();
            }
        }
    });

// Prevent dropdown from closing when clicking inside modals
    $(document).on('click', '.dropdown-menu', function(e) {
        e.stopPropagation();
    });
</script>

<script>
    flatpickr("#startDate", {
        enableTime: false,
        dateFormat: "Y-m-d",
        maxDate: "<?= $today ?>",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1 
        },
    });

    flatpickr("#endDate", {
        enableTime: false,
        dateFormat: "Y-m-d",
        maxDate: "<?= $today ?>",
        disableMobile: "true",
        locale: {
            firstDayOfWeek: 1 
        },
    });
</script>



<?php $this->endSection() ?>