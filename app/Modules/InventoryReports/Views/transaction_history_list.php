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




<div class="card shadow-sm">
    <div class="card-header bg-transparent border-bottom-0">
        <h3 class="card-title"><?= esc($head) ?></h3>
        <div class="card-toolbar"><?= esc($tabTitle) ?></div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-3">
                <label for="startDate" class="form-label">Start date:</label>
                <input type="date" class="form-control" id="startDate">
            </div>
            <div class="col-md-3">
                <label for="endDate" class="form-label">End date:</label>
                <input type="date" class="form-control" id="endDate">
            </div>
            <div class="col-md-3">
                <label for="transactionType" class="form-label">Transaction type:</label>
                <select class="form-select" id="transactionType">
                    <option value="">All types</option>
                    <?php foreach ($transactionTypes as $type): ?>
                        <?php if (!empty($type->transaction_type)): // Only show non-empty types ?>
                            <option value="<?= esc($type->transaction_type) ?>">
                                <?= esc(ucwords(str_replace('_', ' ', $type->transaction_type))) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button id="applyFilters" class="btn btn-primary me-2">Apply</button>
                <button id="clearFilters" class="btn btn-secondary">Clear</button>
            </div>
        </div>

        <table id="transactionHistoryTable" class="table table-bordered table-hover table-striped dt-responsive nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>Trans. ID</th>
                    <th>Trans. date</th>
                    <th>Item name</th>
                    <th>Item code</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Reference</th>
                    <th>Remarks</th>
                    <th>Current stock</th>
                    <th>Trans. value</th>
                </tr>
            </thead>
            </table>
    </div>
</div>




<?= $this->endSection() ?>



<?php $this->section('scripts') ?>

<script type="text/javascript">
    let transactionHistoryTable;

    $(document).ready(function() {
        transactionHistoryTable = $('#transactionHistoryTable').DataTable({
            responsive: true,
            processing: true, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            ajax: {
                url: '<?= $adminLink . 'get-transaction-history-data' ?>',
                dataSrc: 'data', // Expects data in a 'data' key from the JSON response
                data: function (d) {
                    // Pass filter values to the server
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.transaction_type = $('#transactionType').val();
                    // d.item_search is handled by DataTables' default search input
                }
            },
            columns: [
                { title: 'Trans. ID' },
                { title: 'Trans. date' },
                { title: 'Item name' },
                { title: 'Item code' },
                { title: 'Type' },
                { title: 'Quantity' },
                { title: 'Reference' },
                { title: 'Remarks' },
                { title: 'Current stock' },
                { title: 'Trans. value' }
            ],
            order: [[1, 'desc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('InventoryReports.searchPlaceholder') ?? 'Search...' ?>' // Custom search placeholder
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
                    title: 'Inventory Transaction History',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                },

                 {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Print',
                    title: 'Inventory Transaction History',
                    className: 'btn btn-secondary btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            transactionHistoryTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#transactionType').val('');
            transactionHistoryTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });
    });
</script>

<script>
    
    flatpickr("#startDate", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

flatpickr("#endDate", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "",
    maxDate: "",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });
</script>

<?= $this->endSection() ?>