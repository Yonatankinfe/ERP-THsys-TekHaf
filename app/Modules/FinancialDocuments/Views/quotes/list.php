<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
$stats = $stats ?? [];
$canCreate = $canCreate ?? false;
$clients_list = $clients_list ?? [];
$creators_list = $creators_list ?? [];
$today = $today ?? date('Y-m-d');
?>

<?php $this->section('styles') ?>
<?= load_module_css('FinancialDocuments', 'financialdocuments') ?>
<?php $this->endSection() ?>

<!-- ======================= Page header ======================= -->
<div class="erp-page-head mt-3 mb-2">
    <div class="erp-page-head__main">
        <nav class="erp-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>"><?= lang('Bonfire.dashboard') ?? 'Dashboard' ?></a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>"><?= lang('FinancialDocuments.quoteName') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('FinancialDocuments.quoteName') ?></li>
            </ol>
        </nav>

        <div class="erp-page-head__title-row">
            <h1 class="erp-page-head__title"><?= lang('FinancialDocuments.quoteName') ?></h1>
        </div>

        <p class="erp-page-head__sub">
            <?= lang('FinancialDocuments.manageProformas') ?? 'Manage proforma invoices and quotes' ?>
        </p>
    </div>

    <div class="col-auto">
        <?php if ($canCreate): ?>
            <a href="<?= url_to('quote-new') ?>" class="erp-btn erp-btn--primary px-4 py-2 rounded-pill">
                <i class="fas fa-plus me-2"></i><?= lang('FinancialDocuments.newQuote') ?>
            </a>
        <?php endif ?>
    </div>
</div>

<!-- ======================= Statistics strip ======================= -->
<div class="erp-kpis">
    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('FinancialDocuments.quoteName') ?></span>
        <span class="erp-kpi__value"><?= $stats['today']['total_count'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('FinancialDocuments.labelToday') ?></span>
        <span class="erp-kpi__unit"><?= short_number($stats['today']['total_amount'] ?? 0) ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('FinancialDocuments.quoteName') ?></span>
        <span class="erp-kpi__value"><?= $stats['past7Days']['total_count'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('FinancialDocuments.labelPast7Days') ?></span>
        <span class="erp-kpi__unit"><?= short_number($stats['past7Days']['total_amount'] ?? 0) ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('FinancialDocuments.quoteName') ?></span>
        <span class="erp-kpi__value"><?= $stats['past30Days']['total_count'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('FinancialDocuments.labelPast30Days') ?></span>
        <span class="erp-kpi__unit"><?= short_number($stats['past30Days']['total_amount'] ?? 0) ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('FinancialDocuments.statGrowth') ?? 'Growth' ?></span>
        <span class="erp-kpi__value <?= (($stats['monthOverMonthGrowth'] ?? 0) >= 0) ? 'text-success' : 'text-danger' ?>">
            <?php if (($stats['monthOverMonthGrowth'] ?? 0) >= 0): ?>
                <i class="fas fa-arrow-up me-1" aria-hidden="true"></i>
            <?php else: ?>
                <i class="fas fa-arrow-down me-1" aria-hidden="true"></i>
            <?php endif; ?>
            <?= number_format(abs($stats['monthOverMonthGrowth'] ?? 0), 1) ?>%
        </span>
        <span class="erp-kpi__meta"><?= lang('FinancialDocuments.statMonthOverMonth') ?? 'Month over Month' ?></span>
        <span class="erp-kpi__hint"><?= lang('FinancialDocuments.avgAmountPerDay') ?? 'Avg Amount' ?>: <?= short_number($stats['avgAmountPerDay'] ?? 0) ?>/day</span>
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
            <span class="badge bg-primary ms-2 d-none" id="activeFilterCount">0</span>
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

        <div class="row mb-3">
            <div class="col-md-6 mb-2">
                <div class="erp-bom-search">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" class="erp-bom-search__input" id="item_search" name="item_search" placeholder="<?= lang('FinancialDocuments.searchByClientRefOrDate') ?? 'Search by client, reference, or date...' ?>" aria-controls="quotesTable">
                </div>
            </div>
        </div>

        <div class="row mb-4 border-bottom pb-4">
            <div class="col-md-2 mb-2">
                <label for="startDate" class="form-label"><?= lang('FinancialDocuments.labelStartDate') ?></label>
                <input type="text" class="form-control sr-filter flatpickr" id="startDate" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label for="endDate" class="form-label"><?= lang('FinancialDocuments.labelEndDate') ?></label>
                <input type="text" class="form-control sr-filter flatpickr" id="endDate" autocomplete="off">
            </div>
            <div class="col-md-2 mb-2">
                <label for="clientFilter" class="form-label"><?= lang('FinancialDocuments.labelClient') ?></label>
                <select class="form-control sr-filter tom-select-client" id="clientFilter">
                    <option value=""><?= lang('FinancialDocuments.allClients') ?? 'All Clients' ?></option>
                    <?php if (isset($clients_list) && count($clients_list)): ?>
                    <?php foreach ($clients_list as $client): ?>
                        <option value="<?= esc($client['id']) ?>"><?= esc($client['display']) ?></option>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <label for="createdByFilter" class="form-label"><?= lang('FinancialDocuments.labelCreatedBy') ?></label>
                <select class="form-control sr-filter tom-select-creator" id="createdByFilter">
                    <option value=""><?= lang('FinancialDocuments.allUsers') ?? 'All Users' ?></option>
                    <?php if (isset($creators_list) && count($creators_list)): ?>
                    <?php foreach ($creators_list as $creator): ?>
                        <option value="<?= esc($creator['user_id']) ?>">
                            <?= esc(standardize_name($creator['first_name'] . ' ' . $creator['last_name'])) ?>
                        </option>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <label for="approvalStatus" class="form-label"><?= lang('FinancialDocuments.labelStatus') ?></label>
                <select class="form-control sr-filter" id="approvalStatus" name="approvalStatus">
                    <option value=""><?= lang('FinancialDocuments.allStatuses') ?? 'All Statuses' ?></option>
                    <option value="draft"><?= lang('FinancialDocuments.statusDraft') ?></option>
                    <option value="pending"><?= lang('FinancialDocuments.statusPending') ?></option>
                    <option value="approved"><?= lang('FinancialDocuments.statusApproved') ?></option>
                    <option value="converted"><?= lang('FinancialDocuments.statusConverted') ?></option>
                    <option value="rejected"><?= lang('FinancialDocuments.statusRejected') ?></option>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <label for="reference_number" class="form-label"><?= lang('FinancialDocuments.filterReferenceNumber') ?></label>
                <input type="text" class="form-control sr-filter" id="reference_number" name="reference_number" placeholder="<?= lang('FinancialDocuments.filterReferenceNumber') ?? 'Filter by reference number' ?>">
            </div>

            <div class="col-md-3 mb-2 d-flex align-items-end">
                <button id="applyFilters" type="button" class="btn btn-dark rounded-pill me-2">
                    <i class="fas fa-search me-1"></i><?= lang('FinancialDocuments.filterApply') ?? 'Apply' ?>
                </button>
                <button id="clearFilters" type="button" class="btn btn-outline-dark rounded-pill">
                    <i class="fas fa-eraser me-1"></i><?= lang('FinancialDocuments.filterClear') ?? 'Clear' ?>
                </button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
    <table id="quotesTable" class="table erp-table erp-table--compact nowrap" style="width:100%">
        <thead>
            <tr>
                <th scope="col"><?= lang('FinancialDocuments.labelQuoteReferenceNumber') ?></th>
                <th scope="col"><?= lang('FinancialDocuments.labelCustomerName') ?></th>
                <th scope="col"><?= lang('FinancialDocuments.labelDate') ?></th>
                <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelAmount') ?></th>
                <th scope="col"><?= lang('FinancialDocuments.labelValidUntil') ?></th>
                <th scope="col"><?= lang('FinancialDocuments.labelCreatedBy') ?></th>
                <th scope="col"><?= lang('FinancialDocuments.labelStatus') ?></th>
                <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('FinancialDocuments.labelAction') ?></span></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    </div>

</div>

</x-admin-box>

<div id="quickview-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script type="text/javascript">
    let quotesTable;

    function updateFilterBadge() {
        var n = 0;
        ['#startDate', '#endDate', '#clientFilter', '#createdByFilter', '#approvalStatus', '#item_search', '#reference_number'].forEach(function(sel) {
            if ($(sel).length && $(sel).val()) { n++; }
        });
        $('#activeFilterCount').text(n).toggleClass('d-none', n === 0);
    }

    // Debounced reload so rapid filter changes don't abort in-flight AJAX requests (NS_BINDING_ABORTED)
    var reloadTimer = null;
    function debouncedReload() {
        clearTimeout(reloadTimer);
        reloadTimer = setTimeout(function () {
            updateFilterBadge();
            window.quotesTable.ajax.reload();
        }, 300);
    }

    $(document).ready(function() {
    // Initialize Flatpickr for date inputs
        $(".flatpickr").flatpickr({
            enableTime: false,
            dateFormat: "Y-m-d",
            maxDate: "<?= $today ?>",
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
         window.quotesTable = $('#quotesTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: false,
            pageLength: 25,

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
            columns: [
                { data: 0, orderable: true },
                { data: 1, orderable: true },
                { data: 2, orderable: true },
                { data: 3, orderable: true, className: 'erp-td--num' },
                { data: 4, orderable: true },
                { data: 5, orderable: true },
                { data: 6, orderable: false },
                { data: 7, orderable: false, className: 'text-end' }
            ],

            layout: {
            topStart: {
                    div: {
                        html: '<div class="erp-bom-search">'
                            + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                            + '<input type="text" id="quotes_search" class="erp-bom-search__input" '
                            + 'placeholder="Search proforma #, customer, or date…" autocomplete="off" '
                            + 'aria-label="Search quotes">'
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
            ],
            language: {
                search: "",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                emptyTable: "No data available",
                zeroRecords: "No matching records found"
            }
        });

        updateFilterBadge();

    // Selects and dates reload on change (debounced)
        $(document).on('change', '.sr-filter', debouncedReload);

    // Free-text search in filter panel is debounced
        var searchTimer;
        $('#item_search').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(debouncedReload, 400);
        });

    // Toolbar search is debounced (mirrors htmx keyup changed delay)
        let gridSearchTimer = null;
        $('#quotes_search').on('input', function () {
            clearTimeout(gridSearchTimer);
            const value = this.value;
            gridSearchTimer = setTimeout(function () {
                window.quotesTable.search(value).draw();
            }, 350);
        });

        $('#applyFilters').on('click', debouncedReload);

        $('#clearFilters').on('click', function() {
            $('#startDate, #endDate, #clientFilter, #createdByFilter, #approvalStatus, #item_search, #reference_number').val('');

        // Clear TomSelect if exists
            if ($('#clientFilter')[0]?.tomselect) {
                $('#clientFilter')[0].tomselect.clear();
            }
            if ($('#createdByFilter')[0]?.tomselect) {
                $('#createdByFilter')[0].tomselect.clear();
            }

            window.quotesTable.search('').columns().search('');
            debouncedReload();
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
        if (typeof quotesTable !== 'undefined') {
            quotesTable.ajax.reload(null, false);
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
