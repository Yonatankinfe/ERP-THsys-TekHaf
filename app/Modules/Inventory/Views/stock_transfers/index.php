<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<style>
    /* GR-style advanced filter panel */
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
<?php $this->endSection() ?>



<!-- ======================= Page header ======================= -->
<div class="st-head mt-3">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/inventory/stock-transfers') ?>">Inventory</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Inventory.stockTransfersTitle') ?></li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= lang('Inventory.stockTransfersTitle') ?></h1>
        </div>

        <p class="st-head__sub">
            Move stock between warehouses and track dispatch and receipt.
        </p>
    </div>

    <div class="st-head__actions">
        <a href="<?= $adminLink . 'create' ?>" class="st-btn st-btn--primary text-decoration-none">
            <i class="fas fa-plus" aria-hidden="true"></i><?= lang('Inventory.newStockTransferVoucher') ?>
        </a>
    </div>
</div>

<!-- ======================= Statistics strip ======================= -->
<div class="st-kpis">
    <div class="st-kpi">
        <span class="st-kpi__label">Stock Transfers</span>
        <span class="st-kpi__value"><?= (int) ($stats['totalCount'] ?? 0) ?></span>
        <span class="st-kpi__meta">all time</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Pending Approval</span>
        <span class="st-kpi__value"><?= (int) ($stats['pendingCount'] ?? 0) ?></span>
        <span class="st-kpi__meta<?= ($stats['pendingCount'] ?? 0) > 0 ? ' st-kpi__meta--warn' : '' ?>">awaiting review</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">In Transit</span>
        <span class="st-kpi__value"><?= (int) ($stats['inTransitCount'] ?? 0) ?></span>
        <span class="st-kpi__meta">dispatched, not yet received</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Growth · Month over Month</span>
        <span class="st-kpi__value <?= ($stats['growth'] ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
            <?php if (($stats['growth'] ?? 0) >= 0): ?>
                <i class="fas fa-arrow-up me-1" aria-hidden="true"></i>
            <?php else: ?>
                <i class="fas fa-arrow-down me-1" aria-hidden="true"></i>
            <?php endif ?>
            <?= abs($stats['growth'] ?? 0) ?>%
        </span>
        <span class="st-kpi__meta">
            avg <?= $stats['avgPerDay'] ?? 0 ?>/day · this month <?= $stats['currentMonth'] ?? 0 ?> · last <?= $stats['lastMonth'] ?? 0 ?>
        </span>
    </div>
</div>

<!-- ======================= Voucher list card ======================= -->

<div class="st-lines">
    <div class="p-3 p-md-4" x-data="{ filtersOpen: false }">

        <!-- Filter toggle — GR-style pill button -->
        <div class="d-flex justify-content-end mb-3">
            <button type="button"
                    @click="filtersOpen = !filtersOpen"
                    :class="{ 'collapsed': !filtersOpen }"
                    :aria-expanded="filtersOpen ? 'true' : 'false'"
                    class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill">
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

        <!-- Advanced filter panel — GR-style -->
        <div x-show="filtersOpen" x-collapse.duration.300ms class="filter-container">
            <form id="transfer-filters" autocomplete="off" onsubmit="return false;">
                <div class="row">
                    <div class="col-md-6 mb-3">


                        <input type="search" class="po-bom-search__input" id="item_search" name="item_search"
                               placeholder="Search transfer #, source or target warehouse…"
                               value="<?= esc($itemSearch) ?>"
                               aria-controls="transfersTable">
                    </div>
                    <div class="col-md-6 mb-3">
                        <select class="form-select w-auto rounded-pill" id="status" name="status" aria-label="Filter by status">
                            <option value="" <?= $status === '' ? 'selected' : '' ?>>All statuses</option>
                            <option value="draft"      <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="requested"  <?= $status === 'requested' ? 'selected' : '' ?>>Requested</option>
                            <option value="approved"   <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="dispatched" <?= $status === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                            <option value="received"   <?= $status === 'received' ? 'selected' : '' ?>>Received</option>
                            <option value="rejected"   <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </div>
                </div>


                <div class="row mb-4 border-bottom pb-4">
                    <div class="col-md-2">
                        <label for="startDate" class="form-label">Start Date</label>
                        <input type="text" class="form-control flatpickr" id="startDate" name="start_date"
                               autocomplete="off" placeholder="From" value="<?= esc($startDate) ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="endDate" class="form-label">End Date</label>
                        <input type="text" class="form-control flatpickr" id="endDate" name="end_date"
                               autocomplete="off" placeholder="To" value="<?= esc($endDate) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="source_warehouse_id" class="form-label">Source Warehouse</label>
                        <select id="source_warehouse_id" name="source_warehouse_id" class="form-select tom-select-warehouse">
                            <option value="">All warehouses</option>
                            <?php foreach ($warehouses as $wh): ?>
                                <option value="<?= (int) $wh->id ?>" <?= $sourceWarehouseId === (int) $wh->id ? 'selected' : '' ?>>
                                    [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="target_warehouse_id" class="form-label">Target Warehouse</label>
                        <select id="target_warehouse_id" name="target_warehouse_id" class="form-select tom-select-warehouse">
                            <option value="">All warehouses</option>
                            <?php foreach ($warehouses as $wh): ?>
                                <option value="<?= (int) $wh->id ?>" <?= $targetWarehouseId === (int) $wh->id ? 'selected' : '' ?>>
                                    [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-md-12 d-flex">
                        <button id="applyFilters" type="button" class="btn btn-dark rounded-pill me-2">
                            <i class="fas fa-search me-1"></i>Apply
                        </button>
                        <button id="clearFilters" type="button" class="btn btn-outline-dark rounded-pill">
                            <i class="fas fa-eraser me-1"></i>Clear
                        </button>
                        <button id="resetFilters" type="button" class="btn btn-outline-secondary rounded-pill ms-2">
                            <i class="fas fa-sync-alt me-1"></i>Reset All
                        </button>
                    </div>
                </div>
            </form>
        </div>

        
        <!-- DataTable — old st-table design (data loaded via get-table-data) -->
        <div class="st-table-wrap">
            <table id="transfersTable" class="st-table" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Transfer</th>
                        <th scope="col">Date</th>
                        <th scope="col">Route</th>
                        <th scope="col">Status</th>
                        <th scope="col">Requested By</th>
                        <th scope="col" class="text-end">Quantities</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Automatically inject CSRF header into all HTMX AJAX requests
    document.body.addEventListener('htmx:configRequest', function (evt) {
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfHeaderName = 'X-CSRF-TOKEN';

        const csrfInput = document.querySelector('input[name="' + csrfTokenName + '"]');
        if (csrfInput) {
            evt.detail.headers[csrfHeaderName] = csrfInput.value;
        }
    });

    // Close modal listener triggered by HTMX HX-Trigger
    document.body.addEventListener('closeModal', function () {
        if (typeof closeModal === 'function') {
            closeModal();
        }
    });

    // Flatpickr — GR-style date range filters
    $('.flatpickr').flatpickr({
        enableTime: false,
        dateFormat: 'Y-m-d',
        maxDate: '<?= date('Y-m-d') ?>',
        disableMobile: 'true',
        locale: { firstDayOfWeek: 1 }
    });

    // TomSelect — GR-style enhanced warehouse dropdowns
    if (typeof TomSelect !== 'undefined') {
        ['source_warehouse_id', 'target_warehouse_id'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el && !el.tomselect) {
                new TomSelect(el, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: 'All warehouses',
                    allowEmptyOption: true
                });
            }
        });
    }

    // DataTable — GR-style grid
    window.transfersTable = $('#transfersTable').DataTable({
        responsive: false,
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= $adminLink . 'get-table-data' ?>',
            dataSrc: 'data',
            data: function (d) {
                d.item_search = $('#item_search').val();
                d.start_date = $('#startDate').val();
                d.end_date = $('#endDate').val();
                d.status = $('#status').val();
                d.source_warehouse_id = $('#source_warehouse_id').val();
                d.target_warehouse_id = $('#target_warehouse_id').val();
            }
        },
        order: [[1, 'desc']],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            emptyTable: 'No stock transfers found',
            zeroRecords: 'No matching transfers found'
        },
        columns: [
            { data: 0, orderable: true },
            { data: 1, orderable: true },
            { data: 2, orderable: false },
            { data: 3, orderable: false },
            { data: 4, orderable: false },
            { data: 5, orderable: false, className: 'text-end' },
            { data: 6, orderable: false, className: 'text-end' }
        ],
        layout: {
            // Custom pill search (po-bom-search) replaces DataTables' built-in
            // search box — see inventory.css .po-bom-search.
            topStart: {
                div: {
                    html: '<div class="po-bom-search">'
                        + '<i class="fas fa-search" aria-hidden="true"></i>'
                        + '<input type="text" id="transfers-search" class="po-bom-search__input" '
                        + 'placeholder="Search transfer #, source, target…" autocomplete="off" '
                        + 'aria-label="Search stock transfers">'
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
                text: '<i class="fa fa-file-excel"></i> Export Excel',
                title: 'Stock_Transfers_list_<?= date('YmdHis') ?>',
                className: 'btn btn-success btn-sm me-1',
                exportOptions: { columns: ':visible' }
            }
        ]
    });

    // Custom po-bom-search input → DataTable global search (350ms debounce,
    // mirroring the old hx-trigger="keyup changed delay:350ms" behaviour).
    let gridSearchTimer = null;
    $('#transfers-search').on('input', function () {
        clearTimeout(gridSearchTimer);
        const value = this.value;
        gridSearchTimer = setTimeout(function () {
            window.transfersTable.search(value).draw();
        }, 350);
    });

    // ---------- Filter buttons (GR-style) ----------
    $('#applyFilters').on('click', function () {
        window.transfersTable.ajax.reload();
    });

    $('#clearFilters').on('click', function () {
        $('#item_search').val('');
        $('#transfers-search').val('');
        $('#startDate').val('');
        $('#endDate').val('');
        $('#status').val('');

        ['source_warehouse_id', 'target_warehouse_id'].forEach(function (id) {
            $('#' + id).val('');
            const ts = document.getElementById(id);
            if (ts && ts.tomselect) {
                ts.tomselect.clear();
            }
        });

        window.transfersTable.search('').columns().search('').ajax.reload();
    });

    $('#resetFilters').on('click', function () {
        $('#clearFilters').click();
    });

    // Enter key triggers the search
    $('#item_search').on('keypress', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#applyFilters').click();
        }
    });
});

// Refresh the grid after successful HTMX workflow actions
// (submit-approval / approve / reject / dispatch / receive / delete)
document.addEventListener('htmx:afterRequest', function (event) {
    if (!event.detail || !event.detail.successful || !window.transfersTable) {
        return;
    }
    const verb = event.detail.pathInfo ? event.detail.pathInfo.verb : 'POST';
    if (verb !== 'GET') {
        window.transfersTable.ajax.reload(null, false);
    }
});
</script>
<?php $this->endSection() ?>
