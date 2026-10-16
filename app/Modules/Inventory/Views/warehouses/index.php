<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-3">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/inventory') ?>">Inventory</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Inventory.warehousesTitle') ?></li>
            </ol>
        </nav>
        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= lang('Inventory.warehousesTitle') ?></h1>
        </div>

        <p class="st-head__sub">
            Manage warehouse locations, storage bins and active status.
        </p>
    </div>

    <div class="st-head__actions">
        <button
            type="button"
            class="st-btn st-btn--primary"
            hx-get="<?= $adminLink . 'new' ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML"
        >
            <i class="fas fa-plus" aria-hidden="true"></i>New Warehouse
        </button>
    </div>
</div>

<!-- ======================= Warehouse list card (no KPI strip) ======================= -->
<div class="st-lines">
    <div class="p-3 p-md-4">

        <!-- DataTable — st-table design (rows loaded via get-table-data) -->
        <div class="st-table-wrap">
            <table id="warehousesTable" class="st-table" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Code</th>
                        <th scope="col">Warehouse name</th>
                        <th scope="col">Location / Address</th>
                        <th scope="col" class="text-end">Storage Bins</th>
                        <th scope="col">Status</th>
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

        // Grab current CSRF hash from form or meta if exists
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

    // DataTable — st-table grid (same design as Stock Transfers)
    window.warehousesTable = $('#warehousesTable').DataTable({
        responsive: false,
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= $adminLink . 'get-table-data' ?>',
            dataSrc: 'data',
            data: function (d) {
                d.status = $('#warehouses-status').val() || '';
            }
        },
        order: [[0, 'asc']],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            emptyTable: 'No warehouses found',
            zeroRecords: 'No matching warehouses found'
        },
        columns: [
            { data: 0, orderable: true },
            { data: 1, orderable: true },
            { data: 2, orderable: true },
            { data: 3, orderable: false, className: 'text-end' },
            { data: 4, orderable: true },
            { data: 5, orderable: false, className: 'text-end' }
        ],
        layout: {
            // Custom pill search (erp-bom-search) replaces DataTables' built-in
            // search box — see erp.css .erp-bom-search.
            topStart: {
                div: {
                    html: '<div class="d-flex flex-wrap align-items-center gap-2 mb-3">'
                        + '<div class="erp-bom-search">'
                        + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                        + '<input type="text" id="warehouses-search" class="erp-bom-search__input" '
                        + 'placeholder="Search code, name, or location…" autocomplete="off" '
                        + 'aria-label="Search warehouses">'
                        + '</div>'
                        + '<select id="warehouses-status" class="form-select form-select-sm w-auto rounded-pill" aria-label="Filter by status">'
                        + '<option value="">All statuses</option>'
                        + '<option value="1">Active</option>'
                        + '<option value="0">Inactive</option>'
                        + '</select>'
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
                title: 'Warehouses_list_<?= date('YmdHis') ?>',
                className: 'btn btn-success btn-sm me-1',
                exportOptions: { columns: ':visible' }
            }
        ]
    });

    // Custom pill search input → DataTable global search (350ms debounce,
    // mirroring the Stock Transfers grid behaviour).
    let gridSearchTimer = null;
    $('#warehouses-search').on('input', function () {
        clearTimeout(gridSearchTimer);
        const value = this.value;
        gridSearchTimer = setTimeout(function () {
            window.warehousesTable.search(value).draw();
        }, 350);
    });

    // Status select → refetch the grid with the status filter applied server-side.
    $('#warehouses-status').on('change', function () {
        window.warehousesTable.ajax.reload();
    });
});

// Refresh the grid after successful HTMX actions (save / toggle / delete)
document.addEventListener('htmx:afterRequest', function (event) {
    if (!event.detail || !event.detail.successful || !window.warehousesTable) {
        return;
    }
    const verb = event.detail.pathInfo ? event.detail.pathInfo.verb : 'GET';
    if (verb !== 'GET') {
        window.warehousesTable.ajax.reload(null, false);
    }
});
</script>
<?php $this->endSection() ?>