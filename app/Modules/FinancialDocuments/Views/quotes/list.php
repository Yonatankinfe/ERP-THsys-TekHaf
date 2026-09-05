<?php

$this->extend('master') ?>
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
    /* Status badge colors */
    .badge-status-draft { background-color: #e2e3e5; color: #383d41; }
    .badge-status-pending { background-color: #fff3cd; color: #856404; }
    .badge-status-approved { background-color: #d4edda; color: #155724; }
    .badge-status-converted { background-color: #cce5ff; color: #004085; }
    .badge-status-rejected { background-color: #f8d7da; color: #721c24; }
</style>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('FinancialDocuments.quoteName') ?></h2>
            <p class="text-muted small mb-0"><?= lang('FinancialDocuments.manageProformas') ?? 'Manage proforma invoices and quotes' ?></p>
        </div>
        <?php if ($canCreate ?? false): ?>
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= url_to('quote-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                        <i class="fas fa-plus me-2"></i><?= lang('FinancialDocuments.newQuote') ?>
                    </a>
                </div>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<!-- Statistics Cards -->
<div class="row mb-3">
    <!-- Today's Quotes -->
    <div class="col-12 col-md-6 col-xl-3 mb-3">
        <div class="card border rounded-3 shadow-sm">
            <div class="card-body">
                <h6 class="card-title"><?= lang('FinancialDocuments.quoteName') ?>
                <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelToday') ?></span>
            </h6>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <span class="h2"><?= $stats['today']['total_count'] ?? 0 ?></span>
                    <small class="text-muted"><?= lang('FinancialDocuments.quotes') ?></small>
                    <br>
                    <span class="h5"><?= short_number($stats['today']['total_amount'] ?? 0) ?></span>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Avg: <?= short_number($stats['today']['avg_amount'] ?? 0) ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Past 7 Days Quotes -->
<div class="col-12 col-md-6 col-xl-3 mb-3">
    <div class="card border rounded-3 shadow-sm">
        <div class="card-body">
            <h6 class="card-title"><?= lang('FinancialDocuments.quoteName') ?>
            <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast7Days') ?></span>
        </h6>
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <span class="h2"><?= $stats['past7Days']['total_count'] ?? 0 ?></span>
                <small class="text-muted"><?= lang('FinancialDocuments.quotes') ?></small>
                <br>
                <span class="h5"><?= short_number($stats['past7Days']['total_amount'] ?? 0) ?></span>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">Avg: <?= short_number($stats['past7Days']['avg_amount'] ?? 0) ?></small>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Past 30 Days Quotes -->
<div class="col-12 col-md-6 col-xl-3 mb-3">
    <div class="card border rounded-3 shadow-sm">
        <div class="card-body">
            <h6 class="card-title"><?= lang('FinancialDocuments.quoteName') ?>
            <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.labelPast30Days') ?></span>
        </h6>
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <span class="h2"><?= $stats['past30Days']['total_count'] ?? 0 ?></span>
                <small class="text-muted"><?= lang('FinancialDocuments.quotes') ?></small>
                <br>
                <span class="h5"><?= short_number($stats['past30Days']['total_amount'] ?? 0) ?></span>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">Avg: <?= short_number($stats['past30Days']['avg_amount'] ?? 0) ?></small>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Growth Indicator Card -->
<div class="col-12 col-md-6 col-xl-3 mb-3">
    <div class="card border rounded-3 shadow-sm <?= ($stats['monthOverMonthGrowth'] ?? 0) >= 0 ? 'border-success' : 'border-danger' ?>">
        <div class="card-body">
            <h6 class="card-title"><?= lang('FinancialDocuments.statGrowth') ?? 'Growth' ?>
            <br><span class="card-subtitle font-weight-light text-sm"><?= lang('FinancialDocuments.statMonthOverMonth') ?? 'Month over Month' ?></span>
        </h6>
        <div class="d-flex align-items-center">
            <span class="h2 me-2">
                <?php if (($stats['monthOverMonthGrowth'] ?? 0) >= 0): ?>
                    <i class="fas fa-arrow-up text-success"></i>
                <?php else: ?>
                    <i class="fas fa-arrow-down text-danger"></i>
                <?php endif; ?>
                <?= number_format(abs($stats['monthOverMonthGrowth'] ?? 0), 1) ?>%
            </span>
            <div>
                <small class="text-muted d-block">
                    <?= lang('FinancialDocuments.avgAmountPerDay') ?? 'Avg Amount' ?>: <?= short_number($stats['avgAmountPerDay'] ?? 0) ?>/day
                </small>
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
            class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill"
            type="button"
            >
            <span x-text="filtersOpen ? '<?= lang('FinancialDocuments.hideFilters') ?? 'Hide filters' ?>' : '<?= lang('FinancialDocuments.showFilters') ?? 'Show filters' ?>'"></span>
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
                <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" 
                placeholder="<?= lang('FinancialDocuments.searchByClientRefOrDate') ?? 'Search by client, reference, or date...' ?>">
            </div>
            <div class="col-md-4 mb-3">
                <input type="text" class="form-control" id="reference_number" name="reference_number" 
                placeholder="<?= lang('FinancialDocuments.filterReferenceNumber') ?? 'Filter by reference number' ?>">
            </div>
        </div>

        <div class="row mb-4 border-bottom pb-4">
            <div class="col-md-2">
                <label for="startDate" class="form-label"><?= lang('FinancialDocuments.labelStartDate') ?></label>
                <input type="text" class="form-control flatpickr" id="startDate" autocomplete="off" placeholder="From">
            </div>
            <div class="col-md-2">
                <label for="endDate" class="form-label"><?= lang('FinancialDocuments.labelEndDate') ?></label>
                <input type="text" class="form-control flatpickr" id="endDate" autocomplete="off" placeholder="To">
            </div>
            <div class="col-md-2">
                <label for="clientFilter" class="form-label"><?= lang('FinancialDocuments.labelClient') ?></label>
                <select class="form-select tom-select-client" id="clientFilter">
                    <option value=""><?= lang('FinancialDocuments.allClients') ?? 'All Clients' ?></option>
                    <?php if (isset($clients_list) && count($clients_list)): ?>
                    <?php foreach ($clients_list as $client): ?>
                        <option value="<?= esc($client['id']) ?>"><?= esc($client['display']) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label for="createdByFilter" class="form-label"><?= lang('FinancialDocuments.labelCreatedBy') ?></label>
            <select class="form-select tom-select-creator" id="createdByFilter">
                <option value=""><?= lang('FinancialDocuments.labelAllUsers') ?? 'All Users' ?></option>
                <?php if (isset($creators_list) && count($creators_list)): ?>
                <?php foreach ($creators_list as $creator): ?>
                    <option value="<?= esc($creator['user_id']) ?>">
                        <?= esc(standardize_name($creator['first_name'] . ' ' . $creator['last_name'])) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="col-md-2">
        <label for="approvalStatus" class="form-label"><?= lang('FinancialDocuments.labelStatus') ?></label>
        <select class="form-select" id="approvalStatus" name="approvalStatus">
            <option value=""><?= lang('FinancialDocuments.labelAllStatuses') ?? 'All Statuses' ?></option>
            <option value="draft"><?= lang('FinancialDocuments.statusDraft') ?></option>
            <option value="pending"><?= lang('FinancialDocuments.statusPending') ?></option>
            <option value="approved"><?= lang('FinancialDocuments.statusApproved') ?></option>
            <option value="converted"><?= lang('FinancialDocuments.statusConverted') ?></option>
            <option value="rejected"><?= lang('FinancialDocuments.statusRejected') ?></option>
        </select>
    </div>                
</div>
<div class="row">
    <div class="col-md-12 d-flex">
        <button id="applyFilters" class="btn btn-dark rounded-pill me-2">
            <i class="fas fa-search me-1"></i><?= lang('FinancialDocuments.filterApply') ?? 'Apply Filters' ?>
        </button>
        <button id="clearFilters" class="btn btn-outline-dark rounded-pill">
            <i class="fas fa-eraser me-1"></i><?= lang('FinancialDocuments.filterClear') ?? 'Clear' ?>
        </button>
        <button id="resetFilters" class="btn btn-outline-secondary rounded-pill ms-2">
            <i class="fas fa-sync-alt me-1"></i><?= lang('FinancialDocuments.filterResetAll') ?? 'Reset All' ?>
        </button>
    </div>
</div>
</div>

<div class="table-responsive mt-4">
    <table id="quotesTable" class="table table-hover align-middle" style="width:100%">
        <thead>
            <tr>
                <th><?= lang('FinancialDocuments.labelQuoteReferenceNumber') ?></th>
                <th><?= lang('FinancialDocuments.labelCustomerName') ?></th>
                <th><?= lang('FinancialDocuments.labelDate') ?></th>
                <th><?= lang('FinancialDocuments.labelAmount') ?></th>
                <th><?= lang('FinancialDocuments.labelValidUntil') ?></th>
                <th><?= lang('FinancialDocuments.labelCreatedBy') ?></th>
                <th><?= lang('FinancialDocuments.labelStatus') ?></th>
                <th class="text-end"><?= lang('FinancialDocuments.labelAction') ?></th>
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
    let quotesTable;

    $(document).ready(function() {
    // Initialize Flatpickr for date inputs
        $(".flatpickr").flatpickr({
            enableTime: false,
            dateFormat: "Y-m-d",
            maxDate: "<?= $today ?? date('Y-m-d') ?>",
            disableMobile: "true",
            locale: {
                firstDayOfWeek: 1
            }
        });

    // Initialize TomSelect for dropdowns
        if (typeof TomSelect !== 'undefined') {
            const clientSelect = document.getElementById('clientFilter');
            if (clientSelect && !clientSelect.tomselect) {
                new TomSelect(clientSelect, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: 'All clients',
                    allowEmptyOption: true
                });
            }

            const creatorSelect = document.getElementById('createdByFilter');
            if (creatorSelect && !creatorSelect.tomselect) {
                new TomSelect(creatorSelect, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: 'All users',
                    allowEmptyOption: true
                });
            }
        }

    // Initialize DataTable
        quotesTable = $('#quotesTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= $adminLink . 'get-table-data' ?>',
                dataSrc: 'data',
                data: function (d) {
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.approval_status = $('#approvalStatus').val();
                    d.client_id = $('#clientFilter').val();
                    d.created_by = $('#createdByFilter').val();
                    d.reference_number = $('#reference_number').val();
                    d.item_search = $('#item_search').val();
                }
            },
            order: [[2, 'desc']],
            pageLength: 25,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                emptyTable: "No data available",
                zeroRecords: "No matching records found"
            },
            columns: [
                { data: 0, orderable: true },
                { data: 1, orderable: true },
                { data: 2, orderable: true },
                { data: 3, orderable: true },
                { data: 4, orderable: true },
                { data: 5, orderable: true },
                { data: 6, orderable: true },
                { data: 7, orderable: false, className: 'text-end' }
            ],
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('FinancialDocuments.filterQuickSearch') ?? 'Search...' ?>'
                    }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> <?= lang('FinancialDocuments.exportExcel') ?? 'Export to Excel' ?>',
                    title: 'Quotes_list_<?= date('YmdHis') ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf"></i> <?= lang('FinancialDocuments.exportPDF') ?? 'Export to PDF' ?>',
                    title: 'Quotes_list_<?= date('YmdHis') ?>',
                    className: 'btn btn-danger btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });

    // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            quotesTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#supplierName').val('');
            $('#clientFilter').val('');
            $('#createdByFilter').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            $('#reference_number').val('');
            
        // Clear TomSelect if exists
            if ($('#clientFilter')[0]?.tomselect) {
                $('#clientFilter')[0].tomselect.clear();
            }
            if ($('#createdByFilter')[0]?.tomselect) {
                $('#createdByFilter')[0].tomselect.clear();
            }
            
            quotesTable.search('').columns().search('').ajax.reload();
        });

        $('#resetFilters').on('click', function() {
            $('#clearFilters').click();
        });

    // Enter key triggers search
        $('#item_search, #reference_number').on('keypress', function(e) {
            if (e.which === 13) {
                $('#applyFilters').click();
            }
        });

    });
</script>


<script>
// Handle Quick View button clicks
// Quick View handler
    $(document).on('click', '.quick-view-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const quoteId = $(this).data('voucher-id');
        const quoteRef = $(this).data('voucher-ref');
        
        if (typeof htmx !== 'undefined') {
            htmx.ajax('GET', `<?= $adminLink ?>quick-view/${quoteId}`, {
                target: '#quickview-container',
                swap: 'innerHTML'
            });
        }
    });

// Handle Dispatch button clicks
    $(document).on('click', '.quote-approval-request-btn', function(e) {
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


<?= $this->endSection() ?>