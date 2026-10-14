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
            <h2>
                <?= lang('Purchasing.pendingApprovals') ?> 
                <span id="pending-count-badge" 
                      class="badge bg-secondary rounded-pill"
                      hx-get="<?= $adminLink . 'get-pending-count' ?>" 
                      hx-trigger="every 10s">
                    <?= count($requisitions) ?>
                </span>
            </h2>
        </div>
    </div>
</x-page-head>


<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="btn-group" role="group" aria-label="Pending Filters">
        <button type="button" class="btn btn-outline-secondary status-filter active" value="">All Pending</button>
        <button type="button" class="btn btn-outline-warning status-filter" value="pending supervisor">Supervisor Review</button>
        <button type="button" class="btn btn-outline-primary status-filter" value="pending procurement">Procurement Review</button>
    </div>

<div class="ms-3 d-inline-block">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
        <label class="form-check-label" for="autoRefreshToggle" id="refreshLabel">
            Auto-Refresh: ON (10s)
        </label>
        <small class="text-muted ms-2" id="lastUpdatedContainer">
            Last sync: <span id="lastUpdatedTime">Never</span>
        </small>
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
                        <span x-text="filtersOpen ? 'Hide Filters' : 'Show Filters'"></span>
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
                        <div class="col-md-8 mb-3">
                            <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="<?= lang('Purchasing.filterSearchPlaceholder') ?>" aria-controls="storeRequisitionsVouchersTable">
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
                            <select class="form-control" id="department_name" name="department_name">
                            <option value=""><?= lang('Purchasing.labelAllDepartments') ?></option>

                            <?php if (isset($departments) && count($departments)): ?>

                            <?php foreach ($departments as $departments_item): ?>  

                            <?php
                            $departmentName = esc($departments_item->department_name);                            
                            ?>

                            <option value="<?= $departmentName ?>"><?= $departmentName ?></option>    
                            <?php endforeach; ?>
                            <?php endif; ?>                                 
                               
                            </select>
                        </div>
                        <div class="col-md-2 d-none">
                            <!-- 'low','normal','urgent','top_urgent' -->
                            <label for="requested_by_user_id" class="form-label"><?= lang('Purchasing.labelRequestedBy') ?></label>
                            <select class="form-control" id="requested_by_user_id" name="requested_by_user_id">
                            <option value=""><?= lang('Purchasing.labelAll') ?></option>                           
                               
                            </select>
                        </div>                        
                        
                        <div class="col-md-2">
                            <label for="approvalStatus" class="form-label">Status</label>
                            <select class="form-control" id="approvalStatus" name="approvalStatus">
                                <option value=""><?= lang('Purchasing.labelAll') ?></option>
                                <option value="pending_supervisor"><?= lang('Purchasing.labelPendingSupervisor') ?></option>
                                <option value="pending_procurement"><?= lang('Purchasing.labelPendingProcurement') ?></option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                           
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
    let refreshInterval; 

    $(document).ready(function() {
        // 1. INITIALIZE THE TABLE FIRST
        storeRequisitionsTable = $('#storeRequisitionsTable').DataTable({
            responsive: false,
            processing: false, 
            serverSide: false, 
            ajax: {
                url: '<?= $adminLink . "get-pending-store-requisitions-data" ?>',
                dataSrc: 'data', 
                data: function (d) {
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.department_name = $('#department_name').val();
                    d.requested_by_user_id = $('#requested_by_user_id').val();
                    d.approvalStatus = $('#approvalStatus').val();
                    d.item_search = $('#item_search').val();
                }
            },
            order: [[1, 'desc']],
            pageLength: 25,
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang("Purchasing.filterQuickSearch") ?? "Quick search..." ?>'
                    }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Store requisitions list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: { columns: ':visible' }
                }
            ]
        });

        // 2. DEFINE THE TIMESTAMP FUNCTION
        function updateTimestamp() {
            const now = new Date();
            const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                               now.getMinutes().toString().padStart(2, '0') + ':' + 
                               now.getSeconds().toString().padStart(2, '0');
            $('#lastUpdatedTime').text(timeString);
        }

        // 3. ATTACH EVENTS TO THE TABLE (Now that it exists)
        storeRequisitionsTable.on('xhr', function() {
            updateTimestamp();
        });

        // Set initial time
        updateTimestamp();

        // 4. AUTO-REFRESH LOGIC
        function startAutoRefresh() {
            // Clear any existing interval first to avoid duplicates
            if (refreshInterval) clearInterval(refreshInterval);
            
            refreshInterval = setInterval(function() {
                storeRequisitionsTable.ajax.reload(null, false);
            }, 10000); 
        }

        // Start auto-refresh by default
        startAutoRefresh();

        // 5. FILTER & TOGGLE EVENT LISTENERS
        $('#autoRefreshToggle').on('change', function() {
            if ($(this).is(':checked')) {
                startAutoRefresh();
                $('#refreshLabel').text('Auto-Refresh: ON (10s)').addClass('text-success').removeClass('text-muted');
                $('#lastUpdatedContainer').fadeIn();
            } else {
                clearInterval(refreshInterval);
                $('#refreshLabel').text('Auto-Refresh: PAUSED').addClass('text-muted').removeClass('text-success');
            }
        });

        $('#applyFilters').on('click', function() {
            storeRequisitionsTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate, #endDate, #department_name, #requested_by_user_id, #approvalStatus, #item_search').val('');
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



        $('.status-filter').on('click', function () {
            $('.status-filter').removeClass('active');
            $(this).addClass('active');
            let filterValue = $(this).val();
            // Exact match search on column index 5 (Status)
            storeRequisitionsTable.column(5).search(filterValue ? '^' + filterValue + '$' : '', true, false).draw();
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