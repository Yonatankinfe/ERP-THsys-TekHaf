<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php
use App\Modules\Items\Constants\ItemStatus;

$statistics = $statistics ?? [];
$canCreate = $canCreate ?? false;
$canEdit = $canEdit ?? false;
$canDelete = $canDelete ?? false;
$canImport = $canImport ?? false;
$categories = $categories ?? [];
$search = $search ?? '';
$type = $type ?? '';
$stock_status = $stock_status ?? '';

// Define route URLs for JavaScript
$routeShow = site_url(ADMIN_AREA . '/items/show');
$routeEdit = site_url(ADMIN_AREA . '/items/edit');
$routeDelete = site_url(ADMIN_AREA . '/items/delete');
$routeTableData = route_to('items-table-data');
?>

<!-- ======================= Page header ======================= -->
<div class="erp-page-head mt-3 mb-2">
    <div class="erp-page-head__main">
        <nav class="erp-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>"><?= lang('Bonfire.dashboard') ?? 'Dashboard' ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Items.itemTitle') ?></li>
            </ol>
        </nav>

        <div class="erp-page-head__title-row">
            <h1 class="erp-page-head__title"><?= lang('Items.itemTitle') ?></h1>
        </div>

        <p class="erp-page-head__sub">
            <?= lang('Items.manageItemsDescription') ?? 'Manage your inventory items, specifications, and stock levels' ?>
        </p>
    </div>

    <div class="col-auto">
        <div class="d-flex gap-2 flex-wrap">
            <?php if ($canImport): ?>
                <a href="<?= route_to('item-import') ?>" class="erp-btn erp-btn--ghost px-3 rounded-pill d-none">
                    <i class="fas fa-file-import me-2"></i><?= lang('Items.labelImport') ?>
                </a>
            <?php endif ?>
            <?php if ($canCreate): ?>
                <a href="<?= route_to('item-new') ?>" class="erp-btn erp-btn--primary px-4 py-2 rounded-pill">
                    <i class="fas fa-plus me-2"></i><?= lang('Items.newItem') ?>
                </a>
            <?php endif ?>
        </div>
    </div>
</div>

<!-- ======================= Statistics strip ======================= -->
<div class="erp-kpis">
    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Items.totalItems') ?></span>
        <span class="erp-kpi__value"><?= $statistics['total'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('Items.itemTitle') ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Items.activeItems') ?></span>
        <span class="erp-kpi__value"><?= $statistics['active'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('Items.inStock') ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Items.lowStock') ?></span>
        <span class="erp-kpi__value"><?= $statistics['low_stock'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('Items.lowStock') ?></span>
    </div>

    <div class="erp-kpi">
        <span class="erp-kpi__label"><?= lang('Items.outOfStock') ?></span>
        <span class="erp-kpi__value text-danger"><?= $statistics['out_of_stock'] ?? 0 ?></span>
        <span class="erp-kpi__meta"><?= lang('Items.outOfStock') ?></span>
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
            <span x-text="filtersOpen ? '<?= lang('Items.hideFilters') ?? 'Hide filters' ?>' : '<?= lang('Items.showFilters') ?? 'Show filters' ?>'"></span>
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
                    <input type="search" class="erp-bom-search__input" id="searchFilter" name="searchFilter" 
                           placeholder="<?= lang('Items.searchPlaceholder') ?>" 
                           value="<?= esc($search ?? '') ?>" 
                           aria-controls="itemsDatatable">
                </div>
            </div>
        </div>

        <div class="row mb-4 border-bottom pb-4">
            <div class="col-md-3 mb-2">
                <label for="categoryFilter" class="form-label"><?= lang('Items.itemCategoryType') ?></label>
                <select class="form-control sr-filter tom-select-category" id="categoryFilter">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <?php if (isset($categories) && count($categories)): ?>
                        <?php foreach ($categories as $categories_item): ?>
                            <option value="<?= esc($categories_item->category_name) ?>">
                                <?= esc(standardize_name($categories_item->category_name)) ?>
                            </option>    
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label for="itemClassFilter" class="form-label"><?= lang('Items.itemClass') ?></label>
                <select class="form-control sr-filter" id="itemClassFilter">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <option value="stock_item" <?= ($type ?? '') === 'stock_item' ? 'selected' : '' ?>><?= lang('Items.labelStockItem') ?></option>
                    <option value="non_stock_item" <?= ($type ?? '') === 'non_stock_item' ? 'selected' : '' ?>><?= lang('Items.labelNonStockItem') ?></option>
                    <option value="description_only" <?= ($type ?? '') === 'description_only' ? 'selected' : '' ?>><?= lang('Items.labelDescriptionOnly') ?></option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label for="stockStatusFilter" class="form-label"><?= lang('Items.stockStatus') ?></label>
                <select class="form-control sr-filter" id="stockStatusFilter">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <option value="in_stock" <?= ($stock_status ?? '') === 'in_stock' ? 'selected' : '' ?>><?= lang('Items.inStock') ?></option>
                    <option value="low_stock" <?= ($stock_status ?? '') === 'low_stock' ? 'selected' : '' ?>><?= lang('Items.lowStock') ?></option>
                    <option value="out_of_stock" <?= ($stock_status ?? '') === 'out_of_stock' ? 'selected' : '' ?>><?= lang('Items.outOfStock') ?></option>
                </select>
            </div>

            <div class="col-md-3 mb-2 d-flex align-items-end">
                <button id="applyFilters" type="button" class="btn btn-dark rounded-pill me-2">
                    <i class="fas fa-search me-1"></i><?= lang('Purchasing.filterApply') ?? 'Apply' ?>
                </button>
                <button id="clearFilters" type="button" class="btn btn-outline-dark rounded-pill">
                    <i class="fas fa-eraser me-1"></i><?= lang('Purchasing.filterClear') ?? 'Clear' ?>
                </button>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="row">
            <div class="col-12">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-muted small me-1"><?= lang('Items.quickFilters') ?>:</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 quick-filter active" data-filter="all">
                        <?= lang('Items.allItems') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 quick-filter" data-filter="in_stock">
                        <i class="fas fa-circle text-success me-1 fa-2xs"></i><?= lang('Items.inStock') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3 quick-filter" data-filter="low_stock">
                        <i class="fas fa-circle text-warning me-1 fa-2xs"></i><?= lang('Items.lowStock') ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 quick-filter" data-filter="out_of_stock">
                        <i class="fas fa-circle text-danger me-1 fa-2xs"></i><?= lang('Items.outOfStock') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table id="itemsDatatable" class="table erp-table erp-table--compact nowrap" style="width:100%">
            <thead>
                <tr>
                    <th scope="col"><?= lang('Items.itemCode') ?></th>
                    <th scope="col"><?= lang('Items.labelName') ?></th>
                    <th scope="col"><?= lang('Items.itemCategoryType') ?></th>
                    <th scope="col"><?= lang('Items.itemClass') ?></th>
                    <th scope="col" class="erp-th--num"><?= lang('Items.itemSellingPrice') ?></th>
                    <th scope="col" class="text-center"><?= lang('Items.currentStock') ?></th>
                    <th scope="col" class="text-center"><?= lang('Items.status') ?></th>
                    <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Items.labelAction') ?></span></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script type="text/javascript">
$(document).ready(function() {
    // Route URLs
    const routeShow = '<?= $routeShow ?>';
    const routeEdit = '<?= $routeEdit ?>';
    const routeDelete = '<?= $routeDelete ?>';
    const routeTableData = '<?= $routeTableData ?>';

    // Permissions
    const canEdit = <?= json_encode((bool) $canEdit) ?>;
    const canDelete = <?= json_encode((bool) $canDelete) ?>;

    // Language strings
    const langView = '<?= lang('Items.show') ?? 'View' ?>';
    const langEdit = '<?= lang('Items.edit') ?? 'Edit' ?>';
    const langDelete = '<?= lang('Items.delete') ?? 'Delete' ?>';
    const langInStock = '<?= lang('Items.inStock') ?? 'In Stock' ?>';
    const langLowStock = '<?= lang('Items.lowStock') ?? 'Low Stock' ?>';
    const langOutOfStock = '<?= lang('Items.outOfStock') ?? 'Out of Stock' ?>';
    const langStockItem = '<?= lang('Items.labelStockItem') ?? 'Stock item' ?>';
    const langNonStockItem = '<?= lang('Items.labelNonStockItem') ?? 'Non-stock item' ?>';
    const langDescriptionOnly = '<?= lang('Items.labelDescriptionOnly') ?? 'Description only' ?>';
    const langConfirmDelete = '<?= lang('Items.confirmDelete') ?? 'Confirm Delete' ?>';
    const langDeleteWarning = '<?= lang('Items.deleteItemWarning') ?? 'Are you sure you want to delete this item? This action cannot be undone.' ?>';
    const langYesDelete = '<?= lang('Items.yesDelete') ?? 'Yes, delete it!' ?>';
    const langCancel = '<?= lang('Items.cancel') ?? 'Cancel' ?>';
    const langDeleted = '<?= lang('Items.deleted') ?? 'Deleted!' ?>';
    const langItemDeleted = '<?= lang('Items.itemDeleted') ?? 'Item deleted successfully.' ?>';
    const langError = '<?= lang('Items.error') ?? 'Error' ?>';
    const langDeleteError = '<?= lang('Items.deleteError') ?? 'Failed to delete item.' ?>';

    // Helper: HTML escape
    function escapeHtml(str) {
        if (str == null) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Active filter badge count
    function updateFilterBadge() {
        var n = 0;
        ['#searchFilter', '#categoryFilter', '#itemClassFilter', '#stockStatusFilter'].forEach(function(sel) {
            if ($(sel).length && $(sel).val()) { n++; }
        });
        $('#activeFilterCount').text(n).toggleClass('d-none', n === 0);
    }

    // Debounced reload so rapid filter changes don't abort in-flight requests
    var reloadTimer = null;
    function debouncedReload() {
        clearTimeout(reloadTimer);
        reloadTimer = setTimeout(function () {
            updateFilterBadge();
            if (window.itemsTable) {
                window.itemsTable.ajax.reload();
            }
        }, 300);
    }

    // Initialize TomSelect for category dropdown if available
    if (typeof TomSelect !== 'undefined') {
        const categorySelect = document.getElementById('categoryFilter');
        if (categorySelect && !categorySelect.tomselect) {
            new TomSelect(categorySelect, {
                controlClass: 'ts-control form-control',
                copyClassesToDropdown: false,
                plugins: ['clear_button'],
                maxOptions: 500,
                placeholder: '<?= lang('Items.labelAll') ?? 'All' ?>',
                allowEmptyOption: true
            });
        }
    }

    // Prevent duplicate initialization on HTMX swaps / Turbo
    if ($.fn.DataTable.isDataTable('#itemsDatatable')) {
        $('#itemsDatatable').DataTable().destroy();
    }

    // Initialize DataTable
    window.itemsTable = $('#itemsDatatable').DataTable({
        responsive: false,
        processing: true,
        serverSide: false,
        pageLength: 25,
        ajax: {
            url: routeTableData,
            dataSrc: 'data',
            data: function(d) {
                d.search = $('#searchFilter').val();
                d.category_type = $('#categoryFilter').val();
                d.type = $('#itemClassFilter').val();
                d.stock_status = $('#stockStatusFilter').val();
            }
        },
        order: [[0, 'asc']],
        columns: [
            // Code link
            { 
                data: null,
                render: function(data, type, row) {
                    return `<a href="${routeShow}/${row.id}" class="text-primary">${escapeHtml(row.code)}</a>`;
                }
            },
            // Title link
            { 
                data: null,
                render: function(data, type, row) {
                    return `<a href="${routeEdit}/${row.id}" class="text-dark text-decoration-none">${escapeHtml(row.title)}</a>`;
                }
            },
            // Category badge
            { 
                data: null,
                render: function(data, type, row) {
                    const category = row.category_type || 'N/A';
                    return `<span class="badge badge-subtle theme-secondary">${escapeHtml(category)}</span>`;
                }
            },
            // Item Class
            { 
                data: null,
                render: function(data, type, row) {
                    const typeLabels = {
                        'stock_item': langStockItem,
                        'non_stock_item': langNonStockItem,
                        'description_only': langDescriptionOnly
                    };
                    return escapeHtml(typeLabels[row.type] || row.type || '');
                }
            },
            // Selling price
            { 
                data: null,
                render: function(data, type, row) {
                    return new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(row.price || 0);
                },
                className: 'erp-td--num'
            },
            // Current stock quantity
            { 
                data: null,
                render: function(data, type, row) {
                    const qty = row.current_quantity || 0;
                    let textClass = 'text-success';
                    if (qty <= 0) {
                        textClass = 'text-danger';
                    } else if (qty <= 10) {
                        textClass = 'text-warning';
                    }
                    // return `<span class="fw-semibold ${textClass}">${qty}</span>`;
                    return `${qty}`;
                },
                className: 'text-center'
            },
            // Stock status badge
            { 
                data: null,
                render: function(data, type, row) {
                    const qty = row.current_quantity || 0;
                    let badgeTheme = 'theme-success';
                    let label = langInStock;
                    if (qty <= 0) {
                        badgeTheme = 'theme-danger';
                        label = langOutOfStock;
                    } else if (qty <= 10) {
                        badgeTheme = 'theme-warning';
                        label = langLowStock;
                    }
                    return `<span class="badge badge-subtle ${badgeTheme}">${label}</span>`;
                },
                className: 'text-center'
            },
            // Actions
            { 
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    let actions = [];
                    actions.push(`<li><a href="${routeShow}/${row.id}" class="dropdown-item"><i class="fas fa-eye me-2 text-muted"></i>${langView}</a></li>`);
                    if (canEdit) {
                        actions.push(`<li><hr class="dropdown-divider"></li><li><a href="${routeEdit}/${row.id}" class="dropdown-item"><i class="fas fa-pencil-alt me-2 text-muted"></i>${langEdit}</a></li>`);
                    }
                    if (canDelete) {
                        actions.push(`<li><hr class="dropdown-divider"></li><li><button type="button" class="dropdown-item text-danger delete-item" data-id="${row.id}"><i class="fas fa-trash me-2"></i>${langDelete}</button></li>`);
                    }
                    return `
                        <div class="dropdown text-end">
                            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false"></button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                ${actions.join('')}
                            </ul>
                        </div>
                    `;
                },
                className: 'text-end'
            }
        ],
        layout: {
            topStart: {
                div: {
                    html: '<div class="erp-bom-search">'
                        + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                        + '<input type="text" id="items_grid_search" class="erp-bom-search__input" '
                        + 'placeholder="<?= lang('Items.searchPlaceholder') ?>" autocomplete="off" '
                        + 'aria-label="<?= lang('Items.search') ?>">'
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
                text: '<i class="fa fa-file-excel"></i> <?= lang('Items.exportExcel') ?? 'Export to Excel' ?>',
                title: 'Items_list_<?= date('YmdHis') ?>',
                className: 'btn btn-success btn-sm me-1',
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf"></i> <?= lang('Items.exportPDF') ?? 'Export to PDF' ?>',
                title: 'Items_list_<?= date('YmdHis') ?>',
                className: 'btn btn-danger btn-sm me-1',
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            }
        ],
        language: {
            search: "",
            lengthMenu: "<?= lang('Items.show') ?? 'Show' ?> _MENU_ <?= lang('Items.entries') ?? 'entries' ?>",
            info: "<?= lang('Items.showing') ?? 'Showing' ?> _START_ <?= lang('Items.to') ?? 'to' ?> _END_ <?= lang('Items.of') ?? 'of' ?> _TOTAL_ <?= lang('Items.entries') ?? 'entries' ?>",
            emptyTable: "<?= lang('Items.noDataAvailable') ?? 'No data available' ?>",
            zeroRecords: "<?= lang('Items.noMatchingRecords') ?? 'No matching records found' ?>"
        }
    });

    // Update filter badge initially
    updateFilterBadge();

    // Selects change event
    $(document).on('change', '.sr-filter', debouncedReload);

    // Free-text search inside collapsible filter panel
    var searchTimer = null;
    $('#searchFilter').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(debouncedReload, 400);
    });

    // Enter key triggers apply in searchFilter
    $('#searchFilter').on('keypress', function(e) {
        if (e.which === 13) {
            debouncedReload();
        }
    });

    // Toolbar search (client-side DataTables filtering)
    let gridSearchTimer = null;
    $(document).on('input', '#items_grid_search', function () {
        clearTimeout(gridSearchTimer);
        const value = this.value;
        gridSearchTimer = setTimeout(function () {
            window.itemsTable.search(value).draw();
        }, 350);
    });

    // Apply button
    $('#applyFilters').on('click', debouncedReload);

    // Clear filters button
    $('#clearFilters').on('click', function() {
        $('#searchFilter').val('');
        $('#itemClassFilter').val('');
        $('#stockStatusFilter').val('');

        if ($('#categoryFilter')[0]?.tomselect) {
            $('#categoryFilter')[0].tomselect.clear();
        } else {
            $('#categoryFilter').val('');
        }

        $('.quick-filter').removeClass('active');
        $('.quick-filter[data-filter="all"]').addClass('active');

        $('#items_grid_search').val('');
        window.itemsTable.search('').columns().search('');
        debouncedReload();
    });

    // Quick filters click
    $(document).on('click', '.quick-filter', function(e) {
        e.preventDefault();
        const filter = $(this).data('filter');
        $('.quick-filter').removeClass('active');
        $(this).addClass('active');

        $('#stockStatusFilter').val(filter === 'all' ? '' : filter);
        debouncedReload();
    });

    // Sync quick filters when stockStatusFilter dropdown changes
    $('#stockStatusFilter').on('change', function() {
        const val = $(this).val();
        $('.quick-filter').removeClass('active');
        if (!val) {
            $('.quick-filter[data-filter="all"]').addClass('active');
        } else {
            $(`.quick-filter[data-filter="${val}"]`).addClass('active');
        }
    });

    // Delete confirmation handler
    $(document).on('click', '.delete-item', function() {
        const id = $(this).data('id');
        
        Swal.fire({
            title: langConfirmDelete,
            text: langDeleteWarning,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: langYesDelete,
            cancelButtonText: langCancel
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: routeDelete + '/' + id,
                    method: 'POST',
                    data: {
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    success: function() {
                        Swal.fire({
                            icon: 'success',
                            title: langDeleted,
                            text: langItemDeleted,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        window.itemsTable.ajax.reload();
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: langError,
                            text: langDeleteError
                        });
                    }
                });
            }
        });
    });

    // Export button trigger helper if invoked externally
    $('#exportBtn').on('click', function() {
        const button = window.itemsTable.button('.buttons-excel');
        if (button) {
            button.trigger();
        }
    });

    // Prevent dropdown from closing when clicking inside
    $(document).on('click', '.dropdown-menu', function(e) {
        e.stopPropagation();
    });

    // Tooltip initialization
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
</script>

<?php $this->endSection() ?>
