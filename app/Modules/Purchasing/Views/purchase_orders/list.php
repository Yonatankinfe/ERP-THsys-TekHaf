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
                <h2 class="text-2xl font-semibold"><?= lang('Purchasing.purchaseOrdersTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('purchaseorders.create')): ?>
                <div class="col-auto">          

            <a href="<?= url_to('purchaseorder-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"><i class="fas fa-plus me-2"></i><?= lang(
    'Purchasing.newPurchaseOrderPage',
) ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>


<div class="row mb-4">
<div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title"><?= lang('Purchasing.labelOrders') ?>  <br><span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelToday') ?></span>  
<br>
<span class="h2"><?= $todayCount ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($todaySum) ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title"><?= lang('Purchasing.labelOrders') ?>  
<br><span class="card-subtitle font-weight-light text-sm"><?= lang('Purchasing.labelPast7Days') ?></span>  
<br>
<span class="h2"><?= $past7DaysCount ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($past7DaysSum) ?></span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1"><?= lang('Purchasing.labelOrders') ?> 
<br>
<span class="font-weight-light text-sm"><?= lang('Purchasing.labelPast30Days') ?></span>
<br>
<span class="h2"><?= $past30DaysCount ?> <?= lang('Purchasing.verticalBar') ?> <?= short_number($past30DaysSum) ?></span>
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
                            <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="<?= lang('Purchasing.filterSearchPlaceholder') ?>" aria-controls="rawMaterialReceivingVouchersTable">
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
                            <label for="supplierName" class="form-label"><?= lang('Purchasing.labelSupplierShort') ?></label>
                            <select class="form-select" id="supplierName" name="supplierName">

                            <option value=""><?= lang('Purchasing.labelAllSuppliers') ?></option>
                            <?php if (isset($suppliers) && count($suppliers)): ?>

                            <?php foreach ($suppliers as $suppliers_item): ?>  

                            <?php
                            $supplierFullname = esc($suppliers_item->supp_name);
                            $supplierFullname = standardize_name($supplierFullname);
                            ?>

                            <option value="<?= $supplierFullname ?>"><?= $supplierFullname ?></option>    
                            <?php endforeach; ?>
                            <?php endif; ?>  
           
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="approvalStatus" class="form-label"><?= lang('Purchasing.status') ?></label>
                            <select class="form-select" id="approvalStatus" name="approvalStatus">
                                <option value=""><?= lang('Purchasing.labelAllStatuses') ?></option>
                                <option value="draft"><?= lang('Purchasing.statusDraft') ?></option>
                                <option value="pending"><?= lang('Purchasing.statusPending') ?></option>
                                <option value="sent"><?= lang('Purchasing.statusSent') ?></option>
                                <option value="received"><?= lang('Purchasing.statusReceived') ?></option>
                                <option value="approved"><?= lang('Purchasing.statusApproved') ?></option>
                                <option value="cancelled"><?= lang('Purchasing.statusCancelled') ?></option>
                                
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            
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

<table id="purchaseOrdersTable" class="table table-hover align-middle" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Purchasing.labelVoucherNumber') ?></th>
                    <th><?= lang('Purchasing.labelSupplierShort') ?></th>                    
                    <th><?= lang('Purchasing.labelOrderDate') ?></th>
                    <th><?= lang('Purchasing.labelPOTotal') ?></th>
                    <th><?= lang('Purchasing.labelIssuedBy') ?></th>                    
                    <th><?= lang('Purchasing.labelStatus') ?></th>
                    <th><?= lang('Purchasing.labelAction') ?></th>
                </tr>
            </thead>
            </table> 
</div>
</div>

</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    let purchaseOrdersTable;

    $(document).ready(function() {
        purchaseOrdersTable = $('#purchaseOrdersTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= $adminLink . 'get-purchase-orders-data' ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.approval_status = $('#approvalStatus').val();
                    d.supplier_name = $('#supplierName').val();
                    d.item_search = $('#item_search').val();
                    
                }
            },
            
            order: [[2, 'desc']],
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
                    title: 'Purchase_Orders_list<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }

            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            purchaseOrdersTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#supplierName').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            purchaseOrdersTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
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

    });
</script>

<script>
    
    flatpickr("#startDate", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#endDate", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "<?= $today ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });
</script>

<?= $this->endSection() ?>