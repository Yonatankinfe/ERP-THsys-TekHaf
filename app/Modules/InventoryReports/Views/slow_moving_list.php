<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        <a href="<?= url_to('inventoryreport-list') ?>"
class="back">&larr;
<?= lang('InventoryReports.pageTitle') ?></a>  
        <h2><?= lang('InventoryReports.pageTitle') ?></h2>
    </div>

</div>

</x-page-head>


<x-admin-box>

<h5><?= esc($head) ?></h5>

 <table id="slowMovingTable" class="table table-bordered table-hover table-striped dt-responsive nowrap" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('InventoryReports.tableHeaderItemName') ?></th>
                    <th>Item code</th>
                    <th>Category</th>
                    <th>Current stock</th>                    
                    <th><?= lang('InventoryReports.tableHeaderWeightedAverageCostWithNoETB') ?></th>
                    <th>Total value</th>
                    <th>Last sale Date</th>
                    <th>Days idle</th>
                </tr>
            </thead>
</table>       

</x-admin-box>

<?= $this->endSection() ?>

<?php $this->section('scripts') ?>

<script type="text/javascript">
    let slowMovingDataTable;

    $(document).ready(function() {
        // Initialize DataTables directly on document ready
        // No htmx:afterSwap needed for data loading
        slowMovingDataTable = $('#slowMovingTable').DataTable({
            responsive: true,
            // Configure DataTables to fetch data via AJAX
            ajax: {
                url: '<?= $adminLink . 'get-slow-moving-table-data' ?>',
                dataSrc: 'data' // Tells DataTables that the data array is under the 'data' key in the JSON response
            },
            // Define columns and their mapping to the data array
            columns: [
                { title: 'Item name' },
                { title: 'Item code' },
                { title: 'Category' },
                { title: 'Current stock' },                
                { title: '<?= lang('InventoryReports.tableHeaderWeightedAverageCostWithNoETB') ?>' },
                { title: 'Total value' },
                { title: 'Last sale date' },
                { title: 'Days idle' }
            ],
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('InventoryReports.searchPlaceholder') ?? 'Search...' ?>'
                    }
                },
                topEnd: [ 'pageLength', 'buttons' ],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Slow Moving Stock List',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                 {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Print',
                    title: 'Slow Moving Stock List',
                    className: 'btn btn-secondary btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });
    });
</script>

<?= $this->endSection() ?>