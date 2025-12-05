<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Inventory.stockTransferVoucherTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('stocktransfer.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('stocktransfer-new') ?>" class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('Inventory.newStockTransferVoucherShort') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>



<div class="row mb-4">
<div class="col-12 col-md-6 col-xl d-none d-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title"><?= lang('Inventory.labelSTV') ?>  <br><span class="card-subtitle font-weight-light text-sm"><?= lang('Inventory.labelToday') ?></span>  
<br>
<span class="h2"><?= $todayCount ?></span>
</h6>
</div>
</div>
</div>
<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title"><?= lang('Inventory.labelSTV') ?>  
<br><span class="card-subtitle font-weight-light text-sm"><?= lang('Inventory.labelPast7Days') ?></span>  
<br>
<span class="h2"><?= $past7DaysCount ?></span>
</h6>
</div>
</div>
</div>

<div class="col-12 col-md-6 col-xl d9-none d9-lg-block mb-3">
<div class="card border rounded-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1"><?= lang('Inventory.labelSTV') ?> 
<br>
<span class="font-weight-light text-sm"><?= lang('Inventory.labelPast30Days') ?></span>
<br>
<span class="h2"><?= $past30DaysCount ?></span>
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
                        class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center"
                        type="button"
                    >
                        <span x-text="filtersOpen ? 'Hide Filters' : 'Show Filters'"></span>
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
                        <div class="col-md-10 mb-3">
                            <input type="search" class="form-control form-control-sm" id="item_search" name="item_search" placeholder="<?= lang('Inventory.searchPlaceholder') ?? 'Search' ?>" aria-controls="stockTransferVouchersTable">
                        </div>  
                        
                    </div>

                    <div class="row mb-4 border-bottom pb-4">  

                        <div class="col-md-2">
                            <label for="startDate" class="form-label"><?= lang('Inventory.startDate') ?></label>
                            <input type="text" class="form-control" id="startDate" autocomplete="off">
                        </div>
                        <div class="col-md-2">
                            <label for="endDate" class="form-label"><?= lang('Inventory.endDate') ?></label>
                            <input type="text" class="form-control" id="endDate" autocomplete="off">
                        </div>
                        <div class="col-md-2">
                            <label for="sourceDepartment" class="form-label"><?= lang('Inventory.labelSourceDepartment') ?></label>
                            <select class="form-select" id="sourceDepartment" name="sourceDepartment">

                            <option value="">All</option>
                            <?php if (isset($sourceDepartments) && count($sourceDepartments)): ?>
                            <?php foreach ($sourceDepartments as $source_departments_item): ?>  

                            <?php
                            $sourceDepartment = esc($source_departments_item->dept_name);
                            $sourceDepartment = standardize_name($sourceDepartment);
                            ?>
                            <option value="<?= esc($source_departments_item->source_id) ?>"><?= $sourceDepartment ?></option>    
                            <?php endforeach; ?>
                            <?php endif; ?>  
           
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="destinationDepartment" class="form-label"><?= lang('Inventory.labelDestinationDepartment') ?></label>
                            <select class="form-select" id="destinationDepartment" name="destinationDepartment">

                            <option value="">All</option>
                            <?php if (isset($destinationDepartments) && count($destinationDepartments)): ?>
                            <?php foreach ($destinationDepartments as $destination_departments_item): ?>  

                            <?php
                            $destinationDepartment = esc($destination_departments_item->dept_name);
                            $destinationDepartment = standardize_name($destinationDepartment);
                            ?>
                            <option value="<?= esc($destination_departments_item->destination_id) ?>"><?= $destinationDepartment ?></option>    
                            <?php endforeach; ?>
                            <?php endif; ?>  
           
                            </select>
                        </div>


                        <div class="col-md-2">
                            <!-- 'draft','pending','approved','in_transit','completed','cancelled','rejected' -->
                            
                            <label for="approvalStatus" class="form-label">Status</label>
                            <select class="form-control" id="approvalStatus" name="approvalStatus">
                                <option value="">All</option>
                                <option value="draft">Draft</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button id="applyFilters" class="btn btn-dark me-2">Apply</button>
                            <button id="clearFilters" class="btn btn-outline-dark">Clear</button>
                        </div>


                    </div>
                </div>        


<div class="table-responsive mt-4">

<table id="stockTransferVouchersTable" class="table table-sm table-hover nowrap" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Inventory.labelSTVNumber') ?></th>
                    <th><?= lang('Inventory.labelDate') ?></th>
                    <th><?= lang('Inventory.labelTotalQuantity') ?></th>
                    <th><?= lang('Inventory.labelSourceDepartment') ?></th>
                    <th><?= lang('Inventory.labelDestinationDepartment') ?></th>
                    <th><?= lang('Inventory.labelPriority') ?></th>
                    <th><?= lang('Inventory.labelTransferBy') ?></th>
                    <th><?= lang('Inventory.labelStatus') ?></th>
                    <th><?= lang('Inventory.labelAction') ?></th>
                </tr>
            </thead>
            </table> 
</div>   

</div>

</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    let stockTransferVouchersTable;

    $(document).ready(function() {
        stockTransferVouchersTable = $('#stockTransferVouchersTable').DataTable({
            responsive: false,
            processing: false, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            ajax: {
                url: '<?= $adminLink . 'get-data' ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.approval_status = $('#approvalStatus').val();
                    d.source_department_name = $('#sourceDepartment').val();
                    d.destination_department_name = $('#destinationDepartment').val();
                    d.item_search = $('#item_search').val();
                    // d.item_search is handled by DataTables' default search input
                }
            },
            
            order: [[1, 'desc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Inventory.searchPlaceholder') ?? 'Search' ?>' // Custom search placeholder
                    }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Stock Transfer list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }

            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            stockTransferVouchersTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#priority').val('');
            $('#sourceDepartment').val('');
            $('#destinationDepartment').val('');
            $('#approvalStatus').val('');
            $('#item_search').val('');
            stockTransferVouchersTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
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

<?php $this->endSection() ?>