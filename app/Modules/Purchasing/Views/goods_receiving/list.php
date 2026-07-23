<?php 
use App\Modules\Purchasing\Constants\GoodsReceivingStatus;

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
    .card .h2 {
        font-size: 1.75rem;
        font-weight: 600;
    }
    .card-subtitle {
        font-size: 0.8rem;
        color: #6c757d;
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

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">
                        <?= lang('Purchasing.labelGRV') ?>  
                        <br><span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelToday') ?></span>  
                        <br>
                        <span class="h2"><?= $todayCount ?? 0 ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($todaySum ?? 0) ?></span>
                    </h6>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">
                        <?= lang('Purchasing.labelGRV') ?>  
                        <br><span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast7Days') ?></span>  
                        <br>
                        <span class="h2"><?= $past7DaysCount ?? 0 ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($past7DaysSum ?? 0) ?></span>
                    </h6>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">
                        <?= lang('Purchasing.labelGRV') ?> 
                        <br><span class="font-weight-light text-sm"><?= lang('Purchasing.labelPast30Days') ?></span>
                        <br>
                        <span class="h2"><?= $past30DaysCount ?? 0 ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($past30DaysSum ?? 0) ?></span>
                    </h6>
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
                    <div class="col-md-8 mb-3">
                        <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="Search by reference, supplier, or notes..." aria-controls="goodsReceivingVouchersTable">
                    </div>  
                </div>

                <div class="row mb-4 border-bottom pb-4">
                    <div class="col-md-2">
                        <label for="startDate" class="form-label">Start date:</label>
                        <input type="text" class="form-control flatpickr" id="startDate" autocomplete="off" placeholder="From">
                    </div>
                    <div class="col-md-2">
                        <label for="endDate" class="form-label">End date:</label>
                        <input type="text" class="form-control flatpickr" id="endDate" autocomplete="off" placeholder="To">
                    </div>
                    <div class="col-md-2">
                        <label for="supplierName" class="form-label"><?= lang('Purchasing.labelSupplierShort') ?></label>
                        <select class="form-select tom-select-supplier" id="supplierName">
                            <option value="">All Suppliers</option>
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
                        <label for="approvalStatus" class="form-label">Status</label>
                        <select class="form-select" id="approvalStatus" name="approvalStatus">
                            <option value="">All Statuses</option>
                            <option value="draft">Draft</option>
                            <option value="received">Received</option>
                            <option value="checked">Checked</option>
                            <option value="approved">Approved</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button id="applyFilters" class="btn btn-dark rounded-pill me-2">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                        <button id="clearFilters" class="btn btn-outline-dark rounded-pill">
                            <i class="fas fa-times me-1"></i> Clear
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
                            <th><?= lang('Purchasing.labelSupplierShort') ?></th>
                            <th><?= lang('Purchasing.labelOrderNumber') ?></th>                            
                            <th><?= lang('Purchasing.labelTotalAmount') ?></th>
                            <th><?= lang('Purchasing.labelReceivedBy') ?></th>
                            <th><?= lang('Purchasing.labelStatus') ?></th>
                            <th class="text-end"><?= lang('Purchasing.labelAction') ?></th>
                        </tr>
                    </thead>
                </table> 
            </div>   
        </div>
    </x-admin-box>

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
                    placeholder: 'All Suppliers',
                    allowEmptyOption: true
                });
            }
        }

        goodsReceivingVouchersTable = $('#goodsReceivingVouchersTable').DataTable({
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
                    d.item_search = $('#item_search').val();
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
                    search: {
                        placeholder: '<?= lang('Purchasing.filterQuickSearch') ?? 'Search' ?>'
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

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            goodsReceivingVouchersTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#supplierName').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            
            // Clear TomSelect if exists
            if ($('#supplierName')[0]?.tomselect) {
                $('#supplierName')[0].tomselect.clear();
            }
            
            goodsReceivingVouchersTable.search('').columns().search('').ajax.reload();
        });

        // Enter key triggers search
        $('#item_search').on('keypress', function(e) {
            if (e.which === 13) {
                $('#applyFilters').click();
            }
        });
    });
</script>
<?= $this->endSection() ?>