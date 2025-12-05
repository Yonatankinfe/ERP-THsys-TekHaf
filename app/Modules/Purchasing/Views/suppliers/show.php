<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<x-page-head>
<div class="row">
<div class="col">
<a href="<?= site_url(ADMIN_AREA . '/purchasing/suppliers') ?>"
class="back">&larr;
<?= lang('Purchasing.suppliersTitle') ?></a>

</div>
<?php if (auth()->user()->can('suppliers.edit')): ?>
<div class="col-auto">
<a class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill mb-1" href="<?= url_to('supplier-edit', $supplier->hash_id) ?>"><?= lang('Purchasing.edit') ?></a>
</div>
<?php endif ?>
</div>
</x-page-head>



<span style="font-size: 1.75rem;"><?= mb_strtoupper($supplier->name) ?></span>
<div class="row">
<div class="col-12 col-sm-12 col-md-8 mb-3">
<div class="card border rounded-3 shadow-sm h-100">
<div class="card-body" style="min-height: 200px;">
<div class="row">
<div class="col-md-7">
<h5><?= lang('Purchasing.labelSupplierDetails') ?></h5>

<div class="mb-1">
<?php if (!empty($supplier->tin)): ?>
<?= lang('Purchasing.labelTin') ?>: <?= $supplier->tin ?>
<?php endif ?>
</div>
<div class="mb-1">
<?php if (!empty($supplier->place)): ?>
<?= lang('Purchasing.labelPlace') ?>: <?= standardize_name($supplier->place) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->city)): ?>
<?= lang('Purchasing.labelCity') ?>: <?= standardize_name($supplier->city) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->zone)): ?>
<?= lang('Purchasing.labelZone') ?>: <?= standardize_name($supplier->zone) ?>
<?php endif ?>

<?php if (!empty($supplier->wereda)): ?>
<?= lang('Purchasing.labelWereda') ?>: <?= standardize_name($supplier->wereda) ?>
<?php endif ?>

<?php if (!empty($supplier->kebele)): ?>
<?= lang('Purchasing.labelKebele') ?>: <?= standardize_name($supplier->kebele) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->address)): ?>
<?= lang('Purchasing.labelAddress') ?>: <?= $supplier->address ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if ($supplier->region_id > 0): ?>
<?= lang('Purchasing.labelRegion') ?>: <?= standardize_name($regionTitle) ?>
<?php endif ?>
</div>

<p class="mb-0 mt-3"><strong><?= lang('Purchasing.labelHistory') ?></strong></p>

<?php if ($supplier->user_id > 0): ?>
<div class="text-secondary"><?= lang('Purchasing.labelAddedBy') ?> <?= standardize_name($agent->first_name) ?> <?= standardize_name($agent->last_name) ?></div>
<?php endif ?>

<div class="text-secondary"><?= lang('Purchasing.labelAddedToSuppliers') ?>: 
<?=  date('H:i - d-M-y', strtotime($supplier->created_at)) ?> 
(<?= $supplier->created_at !== null ? $supplier->created_at->humanize() : '' ?>)
</div> 

<div class="text-secondary"><?= lang('Purchasing.labelLastEdited') ?>: 
<?=  date('H:i - d-M-y', strtotime($supplier->updated_at)) ?> 
(<?= $supplier->updated_at !== null ? $supplier->updated_at->humanize() : '' ?>)
</div> 


</div>
<div class="col-md-5">
<h5><?= lang('Purchasing.labelContactInformation') ?></h5>

<div class="mb-1">
<?php if (!empty($supplier->contact_person)): ?>
<b><?= esc(standardize_name($supplier->contact_person)) ?></b>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->position)): ?>
<i class="fas fa-id-badge me-2"></i><?= esc(standardize_name($supplier->position)) ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->phone)): ?>
<i class="fas fa-phone me-2"></i><?= $supplier->phone ?>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->primary_email)): ?>
<i class="fas fa-envelope me-2"></i><a class="text-secondary" href="mailto: <?= $supplier->primary_email ?>"><?= $supplier->primary_email ?></a>
<?php endif ?>
</div>

<div class="mb-1">
<?php if (!empty($supplier->web)): ?>
<i class="fas fa-globe me-2"></i><a href="http://<?= $supplier->web ?>" target="_new"><?= $supplier->web ?></a>
<br> 
<?php endif ?>
</div>


</div>
</div>
</div>
</div>
</div>
<div class="col-12 col-sm-12 col-md-4 mb-3">
<div class="card border rounded-3 shadow-sm h-100">
<div class="card-body">
<h3 class="card-title">Transactions</h3>
<div class="container">
<li>Orders amount to date: ETB <?= number_format($poTotalAmountToDate, 2) ?></li>
<li>GRV amount to date: ETB <?= number_format($grvTotalAmountToDate, 2) ?></li>
</div>
</div>
</div>
</div>
</div>

<div class="card border rounded-3 shadow-sm mt-4 mb-5">
<div class="card-body p-0">
<div class="embed-responsive embed-responsive-4by3" style="max-height: 450px; min-height: 450px;">
<iframe loading="lazy" class="embed-responsive-item" src="https://maps.google.it/maps?q=<?= urlencode(trim($supplier->place)) ?? "Kirkos" ?>&output=embed&z=14" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
</div>
</div>

<ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs" style="margin-bottom: -2px;">

<li class="nav-item">
<a href="#tabs-purchase-orders" class="nav-link active" data-bs-toggle="tab">
<?= lang('Purchasing.purchaseOrdersTitle') ?>
</a>
</li>

<li class="nav-item">
<a href="#tabs-grv" class="nav-link" data-bs-toggle="tab">
<?= lang('Purchasing.goodsReceivingVouchersTitle') ?>
</a>
</li>

</ul>

<x-admin-box>

<div class="tab-content">

<div class="tab-pane active show" id="tabs-purchase-orders">

<div class="row">
<div class="col-12">
<div class="table-responsive">			

<table id="purchasingOrdersTable" class="table table-sm table-hover nowrap"  width="100%" style="width:100%;">
            <thead>
                <tr>
                    <th><?= lang('Purchasing.labelOrderNumber') ?></th>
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
</div>

</div>

<div class="tab-pane" id="tabs-grv">

<div class="row">
<div class="col-12">

<div class="table-responsive mt-4">

<table id="goodsReceivingVouchersTable" class="table table-sm table-hover nowrap" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Purchasing.labelGRVNumber') ?></th>
                    <th><?= lang('Purchasing.labelOrderNumber') ?></th>
                    <th><?= lang('Purchasing.labelDate') ?></th>
                    <th><?= lang('Purchasing.labelTotalAmount') ?></th>
                    <th><?= lang('Purchasing.labelReceivedBy') ?></th>
                    <th><?= lang('Purchasing.labelStatus') ?></th>
                    <th><?= lang('Purchasing.labelAction') ?></th>
                </tr>
            </thead>
</table> 
</div>   


</div>
</div>

</div>

</div>

</x-admin-box>

<div id="modals-container"></div>
<br/>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>



<script type="text/javascript">
    let purchasingOrdersTable;

    $(document).ready(function() {
        purchasingOrdersTable = $('#purchasingOrdersTable').DataTable({
            responsive: false,
            processing: false, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            ajax: {
                url: '<?= $adminLink . 'get-purchase-orders-by-supplier-id-data/' . $supplier->id ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.priority = $('#priority').val();
                    d.approvalStatus = $('#approvalStatus').val();
                    // d.item_search is handled by DataTables' default search input
                }
            },
            
            order: [[1, 'desc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Purchasing.searchPlaceholder') ?? 'Search' ?>' // Custom search placeholder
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
                    title: 'Supplier purchase orders list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }

            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            purchasingOrdersTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#priority').val('');
            $('#approvalStatus').val('');
            purchasingOrdersTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });
    });
</script>




<script type="text/javascript">
    let goodsReceivingVouchersTable;

    $(document).ready(function() {
        goodsReceivingVouchersTable = $('#goodsReceivingVouchersTable').DataTable({
            responsive: false,
            processing: false, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            ajax: {
                url: '<?= $adminLink . 'get-goods-receiving-vouchers-by-supplier-id-data/' . $supplier->id ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.approval_status = $('#approvalStatus').val();
                    d.supplier_name = $('#supplierName').val();
                    // d.item_search is handled by DataTables' default search input
                }
            },
            
            order: [[2, 'desc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Purchasing.searchPlaceholder') ?? 'Search' ?>' // Custom search placeholder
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
                    title: 'Supplier Goods Receiving Vouchers list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }

            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            goodsReceivingVouchersTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#priority').val('');
            $('#supplierName').val('');
            $('#approvalStatus').val('');
            goodsReceivingVouchersTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });
    });
</script>


<?php $this->endSection() ?>