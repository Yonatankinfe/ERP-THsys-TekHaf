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
            <h2 class="text-2xl font-semibold"><?= lang('Purchasing.storeRequisitionsTitle') ?></h2>
        </div>            
        <div class="col-auto">        
            <a href="<?= url_to('storerequisitions-pending-list') ?>" class="d-inline-flex align-items-center btn btn-outline-warning px-4 py-2 text-decoration-none rounded-pill me-2"><i class="fas fa-spinner  me-2" title="Pending Approval"></i> <?= lang(
            'Purchasing.pendingApprovals',
            ) ?></a>

            <?php if (auth()->user()->can('storerequisitions.create')): ?>
                <a href="<?= url_to('storerequisition-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                    <i class="fas fa-plus me-2"></i><?= lang('Purchasing.newRequisitionPage') ?>
                </a>
            <?php endif ?>

            </div>            
    </div>
</x-page-head>

<div class="row mb-2">

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelRequisitions') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelToday') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $requisitionsToday ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelRequisitions') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast7Days') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $requisitions7Days ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelRequisitions') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast30Days') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $requisitions30Days ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Growth Indicator Card -->
        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm border-success">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.statGrowth') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.statMonthOverMonth') ?></span>
                    </h6>
                    <div class="d-flex align-items-center">
                        <span class="h2 me-2">
                            <i class="fas fa-arrow-up text-success"></i>
                            0%
                        </span>
                        <div>
                            <small class="text-muted"><?= lang('Purchasing.statAveragePerDay') ?>: 0/<?= lang('Purchasing.labelDay') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</div>

<x-admin-box>

<div x-data="{ filtersOpen: false }">
                <!-- Filter Toggle Button -->
                <div class="d-flex justify-content-end mb-3">
                    <button 
                        @click="filtersOpen = !filtersOpen" 
                        :class="{ 'collapsed': !filtersOpen }"
                        class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill px-4"
                        type="button"
                    >
                        <span x-text="filtersOpen ? 'Hide filters' : 'Show filters'"></span>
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
                        <div class="col-md-10 mb-3">
                            <input type="search" 
                            class="form-control form-control-sm" 
                            id="item_search" 
                            name="item_search" 
                            placeholder="<?= lang('Purchasing.filterSearchPlaceholder') ?>" 
                            aria-controls="storeRequisitionsVouchersTable">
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
                            <!-- 'low','normal','urgent','top_urgent' -->
                            <label for="department_name" class="form-label"><?= lang('Purchasing.labelDepartment') ?></label>
                            <select class="form-select" id="department_name" name="department_name">
                            <option value=""><?= lang('Purchasing.labelAllDepartments') ?></option>

                            <?php if (isset($departments) && count($departments)): ?>
                                <?php foreach ($departments as $departments_item): ?>
                                <?php $departmentName = esc($departments_item->department_name); ?>
                                <option value="<?= $departmentName ?>"><?= $departmentName ?></option>    
                                <?php endforeach; ?>
                            <?php endif; ?>                                 
                               
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="vehicleId" class="form-label"><?= lang('Purchasing.labelVehicle') ?></label>
                            <select class="form-select" id="vehicleId" name="vehicleId">
                            <option value=""><?= lang('Purchasing.labelAllVehicles') ?></option>
                            <?php if (isset($vehicles) && count($vehicles)): ?>
                                <?php foreach ($vehicles as $vehicles_item): ?>
                                <?php $vehicleId = esc($vehicles_item->vehicle_id); ?>
                                <?php $plateNumber = esc($vehicles_item->plate_number); ?>
                                <option value="<?= $vehicleId ?>"><?= $plateNumber ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                               
                            </select>
                        </div>

                        <div class="col-md-2 d-none">
                            <!-- 'low','normal','urgent','top_urgent' -->
                            <label for="requested_by_user_id" class="form-label"><?= lang('Purchasing.labelRequestedBy') ?></label>
                            <select class="form-select" id="requested_by_user_id" name="requested_by_user_id">
                            <option value=""><?= lang('Purchasing.labelAll') ?></option>                           
                               
                            </select>
                        </div>    
                    
                        <div class="col-md-2">
                            <label for="approvalStatus" class="form-label"><?= lang('Purchasing.status') ?></label>
                            <select class="form-select" id="approvalStatus" name="approvalStatus">
                                <option value=""><?= lang('Purchasing.labelAllStatuses') ?></option>
                                <option value="draft"><?= lang('Purchasing.statusDraft') ?></option>
                                <option value="pending_supervisor"><?= lang('Purchasing.statusPendingSupervisor') ?></option>
                                <option value="pending_procurement"><?= lang('Purchasing.statusPendingProcurement') ?></option>
                                <option value="pending_gm"><?= lang('Purchasing.statusPendingGm') ?></option>
                                <option value="approved"><?= lang('Purchasing.statusApproved') ?></option>
                                <option value="converted_to_pr"><?= lang('Purchasing.statusConvertedToPr') ?></option>
                            </select>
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
        <table id="storeRequisitionsTable" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th><?= lang('Purchasing.labelVoucherNumber') ?></th>
                            <th><?= lang('Purchasing.labelDate') ?></th>
                            <th><?= lang('Purchasing.labelQty') ?></th>
                            <th><?= lang('Purchasing.labelRequestedBy') ?></th>
                            <th><?= lang('Purchasing.labelDepartment') ?></th>
                            <th><?= lang('Purchasing.labelStatus') ?></th>
                            <th><?= lang('Purchasing.labelAction') ?></th>
                        </tr>
                    </thead>
        </table>
        </div>

 </div>
</x-admin-box>

<div id="quickview-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script type="text/javascript">
    let storeRequisitionsTable;

    $(document).ready(function() {

        storeRequisitionsTable = $('#storeRequisitionsTable').DataTable({

            responsive: false,
            processing: true, // Show processing indicator
            
            ajax: {
                url: '<?= $adminLink . 'get-store-requisitions-data' ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.department_name = $('#department_name').val();
                    d.vehicleId = $('#vehicleId').val();
                    d.requested_by_user_id = $('#requested_by_user_id').val();
                    d.approvalStatus = $('#approvalStatus').val();
                    d.item_search = $('#item_search').val();
                    // d.item_search is handled by DataTables' default search input
                }
            },
            
            order: [[1, 'desc']],        
            pageLength: 25,
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Purchasing.filterQuickSearch') ?? 'Quick search...' ?>'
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
                    title: 'Store_Requisitions_<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5], // Exclude the action column (index 6)
                        format: {
                            body: function (data, row, column, node) {
                                // Strip HTML tags from cell data for cleaner Excel export
                                return stripHtml(data);
                            }
                        }
                    },
                    customize: function(xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        // Optional: Add custom styling or formatting to the Excel file
                        $('row c', sheet).attr('s', '25');
                    }
                }
            ]

        });

    // Helper function to strip HTML tags
    function stripHtml(html) {
        if (!html) return '';
        var tmp = document.createElement('DIV');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            storeRequisitionsTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#department_name').val('');
            $('#vehicleId').val('');
            $('#requested_by_user_id').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            storeRequisitionsTable.search('').columns().search('').ajax.reload();
        });

        $('#resetFilters').on('click', function() {
            $('#clearFilters').click();
        }); 

        // Enter key triggers search
        $('#item_search').on('keypress', function(e) {
            if (e.which === 13) {
                $('#applyFilters').click();
            }
        });        


    });
</script>


<?php
$today = date('Y-m-d', strtotime("today"));
$startDate = date('Y-m-d', strtotime("-5 years"));
$endDate = date('Y-m-d', strtotime("today"));
$endDateForDueDate = date('Y-m-d', strtotime("+60 days"));
?>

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

// Handle Print button clicks
$(document).on('click', '.print-voucher-btn', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const hashId = $(this).data('hash-id');
    if (hashId) {
        window.open(`<?= $adminLink ?>print/${hashId}`, '_blank');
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
enableTime: false,    // Disable time selection (date only)
dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
minDate: "",
maxDate: "<?= $endDate ?>",
disableMobile: "true",
"locale": {
"firstDayOfWeek": 1 
},
});

flatpickr("#endDate", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "<?= $endDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });
</script>

<?= $this->endSection() ?>