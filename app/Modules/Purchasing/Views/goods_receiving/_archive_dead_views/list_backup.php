<?php use App\Modules\Purchasing\Constants\GoodsReceivingStatus; ?>
<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<style>
    .grv-page-head .head-title {
        font-size: 1.5rem;
        font-weight: 500;
        letter-spacing: -0.01em;
        color: var(--erp-text);
        margin: 0;
    }
    .grv-page-head .head-sub {
        margin-top: 0.25rem;
        font-size: 0.875rem;
        color: var(--erp-text-muted);
    }
    .grv-table-wrap {
        min-width: 34rem;
    }
    .grv-ref {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--erp-primary);
        white-space: nowrap;
    }
    .grv-amount {
        text-align: right;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        color: var(--erp-text);
    }
    .grv-actions {
        display: flex;
        gap: 0.375rem;
        justify-content: center;
        align-items: center;
    }
    .grv-actions .erp-btn {
        min-height: 34px;
        padding: 0.22rem 0.6rem;
        font-size: 0.8125rem;
    }
    .grv-empty {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--erp-text-muted);
    }
    .grv-empty i {
        font-size: 3rem;
        opacity: 0.45;
        margin-bottom: 1rem;
        display: block;
    }
    .grv-kpi-growth.is-up .erp-kpi__value {
        color: var(--erp-success);
    }
    .grv-kpi-growth.is-down .erp-kpi__value {
        color: var(--erp-danger);
    }
    .grv-kpi-growth .erp-kpi__value i {
        font-size: 0.85em;
    }
</style>

<x-page-head>
    <div class="row">
        <div class="col grv-page-head">
            <h2 class="head-title"><?= lang('Purchasing.goodsReceivingVouchersTitle') ?></h2>
            <div class="head-sub"><?= lang('Purchasing.labelGRV') ?> &middot; <?= lang('Purchasing.labelReceived') ?></div>
        </div>
        <div class="col-auto">
            <?php if ($canCreate ?? false): ?>
                <a href="<?= url_to('grv-new') ?>" class="erp-btn erp-btn--primary">
                    <i class="fas fa-plus me-2"></i><?= lang('Purchasing.newGoodsReceivingVoucherPage') ?>
                </a>
            <?php endif ?>
        </div>
    </div>
</x-page-head>

<!-- KPI Strip — 4 summary cards (incl. Growth MoM) -->
<div class="erp-kpis">
    <div class="erp-kpi">
        <div class="erp-kpi__label"><?= lang('Purchasing.labelGRV') ?> &middot; <?= lang('Purchasing.labelToday') ?></div>
        <div class="erp-kpi__value"><?= $stats['today']['total_count'] ?></div>
        <div class="erp-kpi__meta"><?= lang('Purchasing.statVouchers') ?> &middot; <?= short_number($stats['today']['total_amount']) ?></div>
    </div>

    <div class="erp-kpi">
        <div class="erp-kpi__label"><?= lang('Purchasing.labelGRV') ?> &middot; <?= lang('Purchasing.labelPast7Days') ?></div>
        <div class="erp-kpi__value"><?= $stats['past7Days']['total_count'] ?></div>
        <div class="erp-kpi__meta"><?= lang('Purchasing.statVouchers') ?> &middot; <?= short_number($stats['past7Days']['total_amount']) ?></div>
    </div>

    <div class="erp-kpi">
        <div class="erp-kpi__label"><?= lang('Purchasing.labelGRV') ?> &middot; <?= lang('Purchasing.labelPast30Days') ?></div>
        <div class="erp-kpi__value"><?= $stats['past30Days']['total_count'] ?></div>
        <div class="erp-kpi__meta"><?= lang('Purchasing.statVouchers') ?> &middot; <?= short_number($stats['past30Days']['total_amount']) ?></div>
    </div>

    <div class="erp-kpi grv-kpi-growth <?= ($stats['monthOverMonthGrowth'] ?? 0) >= 0 ? 'is-up' : 'is-down' ?>">
        <div class="erp-kpi__label"><?= lang('Purchasing.statGrowth') ?> &middot; <?= lang('Purchasing.statMonthOverMonth') ?></div>
        <div class="erp-kpi__value">
            <?php $growth = $stats['monthOverMonthGrowth'] ?? 0; ?>
            <i class="fas fa-<?= $growth >= 0 ? 'arrow-up' : 'arrow-down' ?> me-1"></i>
            <?= $growth >= 0 ? '+' : '' ?><?= number_format(abs($growth), 1) ?>%
        </div>
        <div class="erp-kpi__meta"><?= lang('Purchasing.statAveragePerDay') ?>: <?= short_number($stats['avgAmountPerDay']) ?>/<?= lang('Purchasing.labelDay') ?></div>
    </div>
</div>

<x-admin-box>
    <div x-data="{ filtersOpen: false }">
        <!-- Filter Toggle Button -->
        <div class="d-flex justify-content-end mb-3">
            <button
                @click="filtersOpen = !filtersOpen"
                :class="{ 'collapsed': !filtersOpen }"
                class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill px-4 py-2"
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
                <div class="col-md-6 mb-3">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.labelItemSearch') ?></label>
                        <div class="erp-field__control">
                            <i class="fas fa-search"></i>
                            <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="<?= lang('Purchasing.filterSearchPlaceholder') ?>" aria-controls="goodsReceivingVouchersTable">
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.filterReferenceNumber') ?></label>
                        <div class="erp-field__control">
                            <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="<?= lang('Purchasing.filterReferenceNumber') ?>">
                        </div>
                    </div>
                </div>
                <div class="col-md-2 mb-3">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.labelVehicle') ?></label>
                        <select class="form-select tom-select-plate-number" id="vehicle_id" name="vehicle_id">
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
                </div>
            </div>

            <div class="row mb-4 border-bottom pb-4">
                <div class="col-md-2">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.labelStartDate') ?></label>
                        <input type="text" class="form-control" id="startDate" autocomplete="off" placeholder="From">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.labelEndDate') ?></label>
                        <input type="text" class="form-control" id="endDate" autocomplete="off" placeholder="To">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.labelSupplierShort') ?></label>
                        <select class="form-select tom-select-supplier" id="supplierName">
                            <option value=""><?= lang('Purchasing.labelAllSuppliers') ?></option>
                            <?php if (isset($suppliers) && count($suppliers)): ?>
                                <?php foreach ($suppliers as $suppliers_item): ?>
                                    <option value="<?= esc($suppliers_item->supp_name) ?>">
                                        <?= esc(standardize_name($suppliers_item->supp_name)) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="erp-field">
                        <label class="erp-field__label"><?= lang('Purchasing.status') ?></label>
                        <select class="form-select" id="approvalStatus" name="approvalStatus">
                            <option value=""><?= lang('Purchasing.labelAllStatuses') ?></option>
                            <option value="draft"><?= lang('Purchasing.statusDraft') ?></option>
                            <option value="received"><?= lang('Purchasing.statusReceived') ?></option>
                            <option value="checked"><?= lang('Purchasing.statusChecked') ?></option>
                            <option value="approved"><?= lang('Purchasing.statusApproved') ?></option>
                            <option value="cancelled"><?= lang('Purchasing.statusCancelled') ?></option>
                            <option value="partially_received"><?= lang('Purchasing.statusReceived') ?> (Partial)</option>
                            <option value="fully_received"><?= lang('Purchasing.statusReceived') ?> (Full)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mb-4 border-bottom pb-4">
                <div class="col-md-12 d-flex">
                    <button id="applyFilters" class="erp-btn erp-btn--primary me-2">
                        <i class="fas fa-search me-1"></i><?= lang('Purchasing.filterApply') ?>
                    </button>
                    <button id="clearFilters" class="erp-btn erp-btn--ghost">
                        <i class="fas fa-eraser me-1"></i><?= lang('Purchasing.filterClear') ?>
                    </button>
                    <button id="resetFilters" class="erp-btn erp-btn--ghost ms-2">
                        <i class="fas fa-sync-alt me-1"></i><?= lang('Purchasing.filterResetAll') ?>
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-4 grv-table-wrap">
            <table id="goodsReceivingVouchersTable" class="erp-table table-hover align-middle nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('Purchasing.labelGRVNumber') ?></th>
                        <th><?= lang('Purchasing.labelDate') ?></th>
                        <th><?= lang('Purchasing.labelSupplier') ?></th>
                        <th><?= lang('Purchasing.labelOrderNumber') ?></th>
                        <th class="erp-th--num"><?= lang('Purchasing.tableAmounts') ?></th>
                        <th><?= lang('Purchasing.labelReceivedBy') ?></th>
                        <th><?= lang('Purchasing.labelStatus') ?></th>
                        <th class="erp-th--act"><?= lang('Purchasing.labelAction') ?></th>
                    </tr>
                </thead>
            </table>
        </div>

        <!-- Empty state (shown by DataTables when no records) -->
        <div id="grv-empty-state" class="grv-empty" style="display:none;">
            <i class="fas fa-inbox"></i>
            <h3><?= lang('Purchasing.errorNoRecords') ?></h3>
            <p><?= lang('Purchasing.errorLoadingData') ?></p>
        </div>
    </div>
</x-admin-box>

<div id="quickview-container"></div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script type="text/javascript">
    let goodsReceivingVouchersTable;

    // Status -> badge theme + label map (kept in sync with GoodsReceivingStatus)
    const GRV_STATUS_BADGE = {
        'draft': { theme: 'theme-secondary', label: '<?= lang('Purchasing.statusDraft') ?>' },
        'received': { theme: 'theme-info', label: '<?= lang('Purchasing.statusReceived') ?>' },
        'checked': { theme: 'theme-primary', label: '<?= lang('Purchasing.statusChecked') ?>' },
        'approved': { theme: 'theme-success', label: '<?= lang('Purchasing.statusApproved') ?>' },
        'cancelled': { theme: 'theme-danger', label: '<?= lang('Purchasing.statusCancelled') ?>' },
        'partially_received': { theme: 'theme-warning', label: 'Partial' },
        'fully_received': { theme: 'theme-success', label: 'Fully Received' }
    };

    $(document).ready(function() {
        // TomSelect for supplier dropdown
        if (typeof TomSelect !== 'undefined') {
            const supplierSelect = document.getElementById('supplierName');
            if (supplierSelect && !supplierSelect.tomselect) {
                new TomSelect(supplierSelect, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: 'All suppliers',
                    allowEmptyOption: true
                });
            }

            const plateNumberSelect = document.getElementById('vehicle_id');
            if (plateNumberSelect && !plateNumberSelect.tomselect) {
                new TomSelect(plateNumberSelect, {
                    controlClass: 'ts-control form-control',
                    copyClassesToDropdown: false,
                    plugins: ['clear_button'],
                    maxOptions: 500,
                    placeholder: 'All vehicles',
                    allowEmptyOption: true
                });
            }
        }

        window.goodsReceivingVouchersTable = $('#goodsReceivingVouchersTable').DataTable({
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
                    d.supplier_name = $('#supplierName').val();
                    d.vehicle_id = $('#vehicle_id').val();
                    d.item_search = $('#item_search').val();
                    d.reference_number = $('#reference_number').val();
                }
            },
            order: [[1, 'desc']],
            pageLength: 25,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                emptyTable: "No data available",
                zeroRecords: "No matching records found"
            },
            columns: [
                { data: 0, orderable: true, className: 'grv-ref' },
                { data: 1, orderable: true },
                { data: 2, orderable: true },
                { data: 3, orderable: true },
                { data: 4, orderable: true, className: 'grv-amount erp-td--num' },
                { data: 5, orderable: true },
                { data: 6, orderable: true, render: function (data, type, row) {
                    if (type !== 'display') return data;
                    const info = GRV_STATUS_BADGE[data] || { theme: 'theme-secondary', label: data };
                    return '<span class="badge badge-subtle ' + info.theme + '">' + info.label + '</span>';
                }},
                { data: 7, orderable: false, className: 'erp-td--act', render: function (data, type, row) {
                    const id = row[8] ?? row.id ?? '';
                    const ref = row[0] ?? '';
                    const hash = row[9] ?? '';
                    const status = row[6] ?? '';
                    const canPrint = ['approved', 'received', 'checked'].includes(status);
                    const canEdit = ['draft', 'received'].includes(status);
                    let html = '';
                    html += '<a href="#" class="erp-btn erp-btn--ghost quick-view-btn" data-voucher-id="' + id + '" data-voucher-ref="' + ref + '" title="Quick View"><i class="fas fa-eye"></i></a>';
                    if (canPrint && hash) {
                        html += '<a href="#" class="erp-btn erp-btn--ghost print-voucher-btn" data-hash-id="' + hash + '" title="Print"><i class="fas fa-print"></i></a>';
                    }
                    if (canEdit) {
                        html += '<a href="#" class="erp-btn erp-btn--ghost edit-voucher-btn" data-voucher-id="' + id + '" title="Edit"><i class="fas fa-pen"></i></a>';
                    }
                    return '<div class="grv-actions">' + html + '</div>';
                }}
            ],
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
                    title: 'Goods_Receiving_Vouchers_list_<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible',
                        format: {
                            body: function (data, row, column, node) {
                                return $('<div>').html(data).text();
                            }
                        }
                    }
                }
            ],
            drawCallback: function () {
                var api = this.api();
                var $empty = $('#grv-empty-state');
                if (api.rows().data().length === 0) {
                    $empty.show();
                } else {
                    $empty.hide();
                }
            }
        });

        // Custom quick-search input → DataTable global search (350ms debounce)
        let gridSearchTimer = null;
        $('#dt_search').on('input', function () {
            clearTimeout(gridSearchTimer);
            const value = this.value;
            gridSearchTimer = setTimeout(function () {
                window.goodsReceivingVouchersTable.search(value).draw();
            }, 350);
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function () {
            window.goodsReceivingVouchersTable.ajax.reload();
        });

        $('#clearFilters').on('click', function () {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#supplierName').val('');
            $('#vehicle_id').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            $('#reference_number').val('');

            if ($('#supplierName')[0]?.tomselect) {
                $('#supplierName')[0].tomselect.clear();
            }
            if ($('#vehicle_id')[0]?.tomselect) {
                $('#vehicle_id')[0].tomselect.clear();
            }

            goodsReceivingVouchersTable.search('').columns().search('').ajax.reload();
        });

        $('#resetFilters').on('click', function () {
            $('#clearFilters').click();
        });

        // Enter key triggers search
        $('#item_search, #reference_number').on('keypress', function (e) {
            if (e.which === 13) {
                $('#applyFilters').click();
            }
        });
    });
</script>

<script>
    // Handle Quick View button clicks (htmx)
    $(document).on('click', '.quick-view-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const voucherId = $(this).data('voucher-id');
        const voucherRef = $(this).data('voucher-ref');

        if (typeof htmx !== 'undefined') {
            htmx.ajax('GET', `<?= $adminLink ?>quick-view/${voucherId}`, {
                target: '#quickview-container',
                swap: 'innerHTML'
            });
        }
    });

    // Handle Print button clicks
    $(document).on('click', '.print-voucher-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const hashId = $(this).data('hash-id');
        if (hashId) {
            window.open(`<?= $adminLink ?>print/${hashId}`, '_blank');
        }
    });

    // Handle Edit button clicks
    $(document).on('click', '.edit-voucher-btn', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const voucherId = $(this).data('voucher-id');
        window.location.href = `<?= $adminLink ?>edit/${voucherId}`;
    });
</script>

<script>
    flatpickr("#startDate", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "",
        maxDate: "<?= $today ?? date('Y-m-d') ?>",
        disableMobile: "true",
        locale: { firstDayOfWeek: 1 }
    });

    flatpickr("#endDate", {
        enableTime: false,
        dateFormat: "Y-m-d",
        minDate: "",
        maxDate: "<?= $today ?? date('Y-m-d') ?>",
        disableMobile: "true",
        locale: { firstDayOfWeek: 1 }
    });
</script>

<?php $this->endSection() ?>
