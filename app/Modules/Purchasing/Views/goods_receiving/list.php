<?php use App\Modules\Purchasing\Constants\GoodsReceivingStatus; ?>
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
            <h2 class="text-2xl font-semibold"><?= lang('Purchasing.goodsReceivingVouchersTitle') ?></h2>
        </div>
        <?php if ($canCreate ?? false): ?>
            <div class="col-auto">          
                <a href="<?= url_to('grv-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                    <i class="fas fa-plus me-2"></i><?= lang('Purchasing.newGoodsReceivingVoucherPage') ?>
                </a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>    

    <!-- Enhanced Statistics Cards -->
    <div class="row mb-3">
        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelGRV') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelToday') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $stats['today']['total_count'] ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            <span class="h5"><?= short_number($stats['today']['total_amount']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelGRV') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast7Days') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $stats['past7Days']['total_count'] ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            <span class="h5"><?= short_number($stats['past7Days']['total_amount']) ?></span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 col-md-6 col-xl-3 mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title"><?= lang('Purchasing.labelGRV') ?> <br>
                        <span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast30Days') ?></span>
                    </h6>
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="h2"><?= $stats['past30Days']['total_count'] ?></span>
                            <small class="text-muted"><?= lang('Purchasing.statVouchers') ?></small>
                            <br>
                            <span class="h5"><?= short_number($stats['past30Days']['total_amount']) ?></span>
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
                        <small class="text-muted d-block">
                            Avg Amount: <?= short_number($stats['avgAmountPerDay']) ?>/day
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
                        <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="Search by reference, supplier, item code, description or notes..." aria-controls="goodsReceivingVouchersTable">
                    </div>
                    <div class="col-md-4 mb-3">
                        <input type="text" class="form-control" id="reference_number" name="reference_number" 
                                placeholder="<?= lang('Purchasing.filterReferenceNumber') ?>">
                    </div>                    
                </div>

                <div class="row mb-4 border-bottom pb-4">
                    <div class="col-md-2">
                        <label for="startDate" class="form-label"><?= lang('Purchasing.labelStartDate') ?></label>
                        <input type="text" class="form-control flatpickr" id="startDate" autocomplete="off" placeholder="From">
                    </div>
                    <div class="col-md-2">
                        <label for="endDate" class="form-label"><?= lang('Purchasing.labelEndDate') ?></label>
                        <input type="text" class="form-control flatpickr" id="endDate" autocomplete="off" placeholder="To">
                    </div>
                    <div class="col-md-2">
                        <label for="supplierName" class="form-label"><?= lang('Purchasing.labelSupplierShort') ?></label>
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

                    <div class="col-md-2">
                        <label for="vehicle_id" class="form-label"><?= lang('Purchasing.labelVehicle') ?></label>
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

                    <div class="col-md-2">
                        <label for="approvalStatus" class="form-label">Status</label>
                        <select class="form-select" id="approvalStatus" name="approvalStatus">
                            <option value=""><?= lang('Purchasing.labelAllStatuses') ?></option>
                            <option value="draft"><?= lang('Purchasing.statusDraft') ?></option>
                            <option value="received"><?= lang('Purchasing.statusReceived') ?></option>
                            <option value="checked"><?= lang('Purchasing.statusChecked') ?></option>
                            <option value="approved"><?= lang('Purchasing.statusApproved') ?></option>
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
                <table id="goodsReceivingVouchersTable" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th><?= lang('Purchasing.labelVoucherNumber') ?></th>
                            <th><?= lang('Purchasing.labelDate') ?></th>
                            <th><?= lang('Purchasing.labelSupplier') ?></th>
                            <th><?= lang('Purchasing.labelOrderNumber') ?></th>                            
                            <th><?= lang('Purchasing.tableAmounts') ?></th>
                            <th><?= lang('Purchasing.labelReceivedBy') ?></th>
                            <th><?= lang('Purchasing.labelStatus') ?></th>
                            <th class="text-end"><?= lang('Purchasing.labelAction') ?></th>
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
    let goodsReceivingVouchersTable;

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

        // Initialize TomSelect for supplier dropdown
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
                    div: {
                    html: '<div class="erp-bom-search">'
                        + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                        + '<input type="text" id="dt_search" name="dt_search" class="erp-bom-search__input" '
                        + 'placeholder="Search voucher #, supplier…" autocomplete="off" '
                        + 'aria-label="Search voucher #, supplier…">'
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
                    title: 'Goods_Receiving_Vouchers_list_<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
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
            window.goodsReceivingVouchersTable.search(value).draw();
        }, 350);
    });
        

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            window.goodsReceivingVouchersTable.ajax.reload();
        });



        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#supplierName').val('');
            $('#vehicle_id').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            $('#reference_number').val('');
            
            // Clear TomSelect if exists
            if ($('#supplierName')[0]?.tomselect) {
                $('#supplierName')[0].tomselect.clear();
            }

            if ($('#vehicle_id')[0]?.tomselect) {
                $('#vehicle_id')[0].tomselect.clear();
            }            
            
            goodsReceivingVouchersTable.search('').columns().search('').ajax.reload();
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
</script>


<?= $this->endSection() ?>