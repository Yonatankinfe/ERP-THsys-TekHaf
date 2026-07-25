<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2 class="text-2xl font-semibold"><?= lang('Purchasing.suppliersTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('suppliers.create')): ?>
                <div class="col-auto">          

            <a href="<?= url_to('supplier-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"><i class="fas fa-plus me-2"></i><?= lang(
    'Purchasing.newSupplierPage',
) ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>


<x-admin-box>

<div class="table-responsive mt-4">

<table id="suppliersTable" class="table table-hover align-middle" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Purchasing.labelSupplierName') ?></th>
                    <th><?= lang('Purchasing.labelTin') ?></th>
                    <th><?= lang('Purchasing.labelContactPerson') ?></th>
                    <th><?= lang('Purchasing.labelPhone') ?></th>
                    <th><?= lang('Purchasing.headingCreated') ?></th>
                    <th><?= lang('Purchasing.labelAction') ?></th>
                </tr>
            </thead>
            </table> 
</div>   

</x-admin-box>


<?php $this->endSection() ?>


<?php $this->section('scripts') ?>

<script>
    let suppliersTable;

    $(document).ready(function() {
        suppliersTable = $('#suppliersTable').DataTable({
            responsive: false,
            processing: true, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            pageLength: 25,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ suppliers",
                info: "Showing _START_ to _END_ of _TOTAL_ suppliers",
                emptyTable: "No data available",
                zeroRecords: "No matching records found"
            },            
            ajax: {
                url: '<?= $adminLink . 'get-suppliers-data' ?>',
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
            
            order: [[0, 'asc']], // Default sort by Transaction Date descending
            columns: [
                { data: 0, orderable: true },
                { data: 1, orderable: true },
                { data: 2, orderable: true },
                { data: 3, orderable: true },
                { data: 4, orderable: true },
                { data: 5, orderable: false, className: 'text-end' }
            ],            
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
                    text: '<i class="fa fa-file-excel"></i> <?= lang('Purchasing.exportExcel') ?>',
                    title: 'Suppliers_list<?= date("YmdHis") ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }

            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            suppliersTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#priority').val('');
            $('#supplierName').val('');
            $('#approvalStatus').val('');
            suppliersTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });
    });
</script>



<?= $this->endSection() ?>