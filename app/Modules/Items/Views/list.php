<?php
// app/Modules/Items/Views/list.php

use App\Modules\Items\Constants\ItemStatus;

$this->extend('master') ?>

<?php
// Define route URLs for JavaScript
$routeShow = site_url(ADMIN_AREA . '/items/show');
$routeEdit = site_url(ADMIN_AREA . '/items/edit');
$routeDelete = site_url(ADMIN_AREA . '/items/delete');
$routeTableData = route_to('items-table-data');
?>

<?php $this->section('main') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
    .stat-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: default;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .stat-card .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .stat-card .stat-number {
        font-size: 1.75rem;
        font-weight: 600;
        line-height: 1.2;
    }
    .filter-section {
        background: #f8f9fa;
        padding: 1.25rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e9ecef;
    }
    .filter-section .form-label {
        font-weight: 500;
        font-size: 0.85rem;
        color: #495057;
    }
    .filter-actions {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
    }
    .badge-status {
        font-size: 0.75rem;
        padding: 0.35rem 0.75rem;
    }
    .stock-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
    .stock-indicator-in-stock { background-color: #198754; }
    .stock-indicator-low { background-color: #ffc107; }
    .stock-indicator-out { background-color: #dc3545; }
    
    /* Quick action buttons */
    .quick-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .quick-actions .btn {
        padding: 0.25rem 0.75rem;
        font-size: 0.8rem;
    }
    
    /* Responsive table */
    @media (max-width: 768px) {
        .stat-card .stat-number {
            font-size: 1.25rem;
        }
        .filter-actions {
            flex-wrap: wrap;
        }
    }
</style>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2><?= lang('Items.itemTitle') ?></h2>
            <p class="text-muted small mb-0 d-none">Manage your inventory items, specifications, and stock levels</p>
        </div>
        <div class="col-auto">
            <div class="d-flex gap-2 flex-wrap">
                <?php if ($canImport ?? false): ?>
                    <a href="<?= route_to('item-import') ?>" class="btn btn-outline-secondary text-decoration-none px-3 rounded-pill d-none">
                        <i class="fas fa-file-import me-2"></i><?= lang('Items.labelImport') ?>
                    </a>
                <?php endif ?>
                <?php if ($canCreate ?? false): ?>
                    <a href="<?= route_to('item-new') ?>" class="btn btn-primary text-decoration-none px-4 rounded-pill">
                        <i class="fas fa-plus me-2"></i><?= lang('Items.newItem') ?>
                    </a>
                <?php endif ?>
            </div>
        </div>
    </div>
</x-page-head>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary-subtle text-primary me-3">
                        <i class="fas fa-boxes fa-lg"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $statistics['total'] ?? 0 ?></div>
                        <div class="text-muted small"><?= lang('Items.totalItems') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success-subtle text-success me-3">
                        <i class="fas fa-check-circle fa-lg"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $statistics['active'] ?? 0 ?></div>
                        <div class="text-muted small"><?= lang('Items.activeItems') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning-subtle text-warning me-3">
                        <i class="fas fa-exclamation-triangle fa-lg"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $statistics['low_stock'] ?? 0 ?></div>
                        <div class="text-muted small"><?= lang('Items.lowStock') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-danger-subtle text-danger me-3">
                        <i class="fas fa-times-circle fa-lg"></i>
                    </div>
                    <div>
                        <div class="stat-number"><?= $statistics['out_of_stock'] ?? 0 ?></div>
                        <div class="text-muted small"><?= lang('Items.outOfStock') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <!-- Filter Section -->
    <div class="filter-section">
        <div class="row align-items-end g-3">
            <div class="col-md-10">
                <input type="text" id="searchFilter" class="form-control" 
                       placeholder="<?= lang('Items.searchPlaceholder') ?>" 
                       value="<?= esc($search ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label for="categoryFilter" class="form-label">
                    <i class="fas fa-tags me-1"></i><?= lang('Items.itemCategoryType') ?>
                </label>
                <select id="categoryFilter" class="form-select">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <option value="spareparts" <?= ($category_type ?? '') === 'spareparts' ? 'selected' : '' ?>><?= lang('Items.labelSpareParts') ?></option>
                    <option value="tractors" <?= ($category_type ?? '') === 'tractors' ? 'selected' : '' ?>><?= lang('Items.labelTractors') ?></option>
                    <option value="implements" <?= ($category_type ?? '') === 'implements' ? 'selected' : '' ?>><?= lang('Items.labelImplements') ?></option>
                    <option value="transport" <?= ($category_type ?? '') === 'transport' ? 'selected' : '' ?>><?= lang('Items.labelTransport') ?></option>
                    <option value="export" <?= ($category_type ?? '') === 'export' ? 'selected' : '' ?>><?= lang('Items.labelConstructionMachinery') ?></option>
                    <option value="thresher" <?= ($category_type ?? '') === 'thresher' ? 'selected' : '' ?>><?= lang('Items.labelThresher') ?></option>
                    <option value="tyre" <?= ($category_type ?? '') === 'tyre' ? 'selected' : '' ?>><?= lang('Items.labelTyre') ?></option>
                    <option value="other" <?= ($category_type ?? '') === 'other' ? 'selected' : '' ?>><?= lang('Items.labelOther') ?></option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="itemClassFilter" class="form-label">
                    <i class="fas fa-layer-group me-1"></i><?= lang('Items.itemClass') ?>
                </label>
                <select id="itemClassFilter" class="form-select">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <option value="stock_item" <?= ($type ?? '') === 'stock_item' ? 'selected' : '' ?>><?= lang('Items.labelStockItem') ?></option>
                    <option value="non_stock_item" <?= ($type ?? '') === 'non_stock_item' ? 'selected' : '' ?>><?= lang('Items.labelNonStockItem') ?></option>
                    <option value="description_only" <?= ($type ?? '') === 'description_only' ? 'selected' : '' ?>><?= lang('Items.labelDescriptionOnly') ?></option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="stockStatusFilter" class="form-label">
                    <i class="fas fa-clipboard-list me-1"></i><?= lang('Items.stockStatus') ?>
                </label>
                <select id="stockStatusFilter" class="form-select">
                    <option value=""><?= lang('Items.labelAll') ?></option>
                    <option value="in_stock" <?= ($stock_status ?? '') === 'in_stock' ? 'selected' : '' ?>><?= lang('Items.inStock') ?></option>
                    <option value="low_stock" <?= ($stock_status ?? '') === 'low_stock' ? 'selected' : '' ?>><?= lang('Items.lowStock') ?></option>
                    <option value="out_of_stock" <?= ($stock_status ?? '') === 'out_of_stock' ? 'selected' : '' ?>><?= lang('Items.outOfStock') ?></option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="filter-actions">
                    <button id="applyFilters" class="btn btn-dark rounded-pill px-4">
                        <i class="fas fa-search me-1"></i><?= lang('Purchasing.filterApply') ?>
                    </button>
                    <button id="clearFilters" class="btn btn-outline-dark rounded-pill px-4">
                        <i class="fas fa-eraser me-1"></i><?= lang('Purchasing.filterClear') ?>
                    </button>
                    
                </div>
            </div>
        </div>
        
        <!-- Quick Filters -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="quick-actions">
                    <span class="text-muted small me-2"><?= lang('Items.quickFilters') ?>:</span>
                    <button class="btn btn-outline-secondary btn-sm quick-filter" data-filter="all">
                        <?= lang('Items.allItems') ?>
                    </button>
                    <button class="btn btn-outline-success btn-sm quick-filter" data-filter="in_stock">
                        <span class="stock-indicator stock-indicator-in-stock"></span><?= lang('Items.inStock') ?>
                    </button>
                    <button class="btn btn-outline-warning btn-sm quick-filter" data-filter="low_stock">
                        <span class="stock-indicator stock-indicator-low"></span><?= lang('Items.lowStock') ?>
                    </button>
                    <button class="btn btn-outline-danger btn-sm quick-filter" data-filter="out_of_stock">
                        <span class="stock-indicator stock-indicator-out"></span><?= lang('Items.outOfStock') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table id="itemsDatatable" class="table table-hover align-middle" width="100%">
            <thead>
                <tr>
                    <th class="text-first"><?= lang('Items.itemCode') ?></th>
                    <th><?= lang('Items.labelName') ?></th>
                    <th><?= lang('Items.itemCategoryType') ?></th>
                    <th><?= lang('Items.itemClass') ?></th>
                    <th><?= lang('Items.itemSellingPrice') ?></th>
                    <th><?= lang('Items.currentStock') ?></th>
                    <th><?= lang('Items.status') ?></th>
                    <th class="text-end"><?= lang('Items.labelAction') ?></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
$(document).ready(function() {
    // Define routes from PHP (using JavaScript variables)
    const routeShow = '<?= $routeShow ?>';
    const routeEdit = '<?= $routeEdit ?>';
    const routeDelete = '<?= $routeDelete ?>';
    
    // Get language strings
    const langView = '<?= lang('Items.view') ?>';
    const langEdit = '<?= lang('Items.edit') ?>';
    const langDelete = '<?= lang('Items.delete') ?>';
    const langInStock = '<?= lang('Items.inStock') ?>';
    const langLowStock = '<?= lang('Items.lowStock') ?>';
    const langOutOfStock = '<?= lang('Items.outOfStock') ?>';
    const langStockItem = '<?= lang('Items.labelStockItem') ?>';
    const langNonStockItem = '<?= lang('Items.labelNonStockItem') ?>';
    const langDescriptionOnly = '<?= lang('Items.labelDescriptionOnly') ?>';
    const langConfirmDelete = '<?= lang('Items.confirmDelete') ?>';
    const langDeleteWarning = '<?= lang('Items.deleteItemWarning') ?>';
    const langYesDelete = '<?= lang('Items.yesDelete') ?>';
    const langCancel = '<?= lang('Items.cancel') ?>';
    const langDeleted = '<?= lang('Items.deleted') ?>';
    const langItemDeleted = '<?= lang('Items.itemDeleted') ?>';
    const langError = '<?= lang('Items.error') ?>';
    const langDeleteError = '<?= lang('Items.deleteError') ?>';
    
    // Initialize DataTable
    const itemsTable = $('#itemsDatatable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= $routeTableData ?>',
            dataSrc: 'data',
            data: function(d) {
                d.search = $('#searchFilter').val();
                d.category_type = $('#categoryFilter').val();
                d.type = $('#itemClassFilter').val();
                d.stock_status = $('#stockStatusFilter').val();
            }
        },
        order: [[0, 'asc']],
        pageLength: 25,
        language: {
            search: "<?= lang('Items.search') ?>:",
            lengthMenu: "<?= lang('Items.show') ?> _MENU_ <?= lang('Items.entries') ?>",
            info: "<?= lang('Items.showing') ?> _START_ <?= lang('Items.to') ?> _END_ <?= lang('Items.of') ?> _TOTAL_ <?= lang('Items.entries') ?>",
            emptyTable: "<?= lang('Items.noDataAvailable') ?>",
            zeroRecords: "<?= lang('Items.noMatchingRecords') ?>"
        },
        columns: [
            { 
                data: null,
                render: function(data, type, row) {
                    return `<a href="${routeShow}/${row.id}" class="fw-medium text-primary">${row.code}</a>`;
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return `<a href="${routeEdit}/${row.id}" class="text-dark text-decoration-none">${row.title}</a>`;
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    const category = row.category_type || 'other';
                    const colors = {
                        'spareparts': 'primary',
                        'tractors': 'success',
                        'implements': 'warning',
                        'transport': 'info',
                        'thresher': 'secondary',
                        'tyre': 'dark',
                        'export': 'success',
                        'other': 'secondary'
                    };
                    return `<span class="badge bg-${colors[category] || 'secondary'}-subtle text-${colors[category] || 'secondary'} rounded-pill">${row.category_label || category}</span>`;
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    const typeLabels = {
                        'stock_item': langStockItem,
                        'non_stock_item': langNonStockItem,
                        'description_only': langDescriptionOnly
                    };
                    return typeLabels[row.type] || row.type;
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(row.price || 0);
                },
                className: 'text-end'
            },
            { 
                data: null,
                render: function(data, type, row) {
                    const qty = row.current_quantity || 0;
                    let statusClass = 'text-success';
                    let indicator = 'in-stock';
                    let label = '';
                    if (qty <= 0) {
                        statusClass = 'text-danger';
                        indicator = 'out';
                        label = langOutOfStock;
                    } else if (qty <= 10) {
                        statusClass = 'text-warning';
                        indicator = 'low';
                        label = langLowStock;
                    } else {
                        label = langInStock;
                    }
                    return `<span class="${statusClass}" title="${label}"><span class="stock-indicator stock-indicator-${indicator}"></span>${qty}</span>`;
                },
                className: 'text-center'
            },
            { 
                data: null,
                render: function(data, type, row) {
                    const qty = row.current_quantity || 0;
                    let badgeClass = 'bg-success';
                    let label = langInStock;
                    if (qty <= 0) {
                        badgeClass = 'bg-danger';
                        label = langOutOfStock;
                    } else if (qty <= 10) {
                        badgeClass = 'bg-warning text-dark';
                        label = langLowStock;
                    }
                    return `<span class="badge ${badgeClass} rounded-pill px-3">${label}</span>`;
                },
                className: 'text-center'
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="dropdown text-end">
                            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown"></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a href="${routeShow}/${row.id}" class="dropdown-item"><i class="fas fa-eye me-2"></i>${langView}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a href="${routeEdit}/${row.id}" class="dropdown-item"><i class="fas fa-edit me-2"></i>${langEdit}</a></li>
                                <li class="d-none"><hr class="dropdown-divider"></li>
                                <li class="d-none"><button class="dropdown-item text-danger delete-item" data-id="${row.id}"><i class="fas fa-trash me-2"></i>${langDelete}</button></li>
                            </ul>
                        </div>
                    `;
                },
                className: 'text-end'
            }
        ],
        layout: {
            topStart: {
                search: {
                    placeholder: '<?= lang('Items.searchPlaceholder') ?>'
                }
            },
            topEnd: ['pageLength', 'buttons'],
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel"></i> <?= lang('Items.exportExcel') ?>',
                title: 'Items_list_<?= date('YmdHis') ?>',
                className: 'btn btn-success btn-sm me-1',
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fa fa-file-pdf"></i> <?= lang('Items.exportPDF') ?>',
                title: 'Items_list_<?= date('YmdHis') ?>',
                className: 'btn btn-danger btn-sm me-1',
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            },
            // {
            //     text: '<i class="fa fa-print"></i> <?= lang('Items.print') ?>',
            //     className: 'btn btn-secondary btn-sm me-1',
            //     action: function(e, dt, node, config) {
            //         window.print();
            //     }
            // }
        ],
        autoWidth: false,
        responsive: true
    });

    // ========== FILTER HANDLING ==========
    
    // Apply filters
    $('#applyFilters').on('click', function() {
        itemsTable.ajax.reload();
    });

    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#searchFilter').val('');
        $('#categoryFilter').val('');
        $('#itemClassFilter').val('');
        $('#stockStatusFilter').val('');
        itemsTable.ajax.reload();
    });

    // Quick filters
    $('.quick-filter').on('click', function() {
        const filter = $(this).data('filter');
        $('#searchFilter').val('');
        $('#categoryFilter').val('');
        $('#itemClassFilter').val('');
        $('#stockStatusFilter').val(filter === 'all' ? '' : filter);
        itemsTable.ajax.reload();
    });

    // Enter key triggers search
    $('#searchFilter').on('keypress', function(e) {
        if (e.which === 13) {
            $('#applyFilters').click();
        }
    });

    // ========== DELETE CONFIRMATION ==========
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
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: langDeleted,
                            text: langItemDeleted,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        itemsTable.ajax.reload();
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

    // ========== EXPORT HANDLER ==========
    $('#exportBtn').on('click', function() {
        const button = itemsTable.button('.buttons-excel');
        if (button) {
            button.trigger();
        }
    });

    // ========== TOOLTIP INITIALIZATION ==========
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});
</script>

<?php $this->endSection() ?>