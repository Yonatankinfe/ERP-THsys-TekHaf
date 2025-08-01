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

        <div id="low_stock_table_div"
             hx-get="<?= $adminLink . 'get-low-stock-table-data' ?>"
             hx-trigger="load"
             hx-swap="innerHTML"
             hx-indicator="#low-stock-spinner">
            <div id="low-stock-spinner" class="spinner-border text-secondary" role="status" style="display: none;">
                <span class="visually-hidden">Loading low stock data...</span>
            </div>
        </div>
</x-admin-box>



<?= $this->endSection() ?>


<?php $this->section('scripts') ?>




<script type="text/javascript">
    let lowStockDataTable;

    document.addEventListener('htmx:afterSwap', function(event) {
        const targetId = event.detail.target.id;
        if (targetId === 'low_stock_table_div') {
            if ($.fn.DataTable.isDataTable('#lowStockTable')) {
                lowStockDataTable.destroy();
            }
            setTimeout(() => {
                lowStockDataTable = $('#lowStockTable').DataTable({
                    responsive: true,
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
                            title: 'Low stock reorder list',
                            className: 'btn btn-success btn-sm me-1',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },

                         {
                            extend: 'print',
                            text: '<i class="fa fa-print"></i> Print',
                            title: 'Low stock reorder list',
                            className: 'btn btn-secondary btn-sm me-1',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ]
                });
            }, 0);
        }
    });

    $(document).ready(function() {
        // Initial DataTable load for when the page first loads with content
        if ($('#low_stock_table_div').find('#lowStockTable').length > 0) {
             lowStockDataTable = $('#lowStockTable').DataTable({
                responsive: true,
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
                        title: 'Low Stock Reorder List',
                        className: 'btn btn-success btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fa fa-file-csv"></i> Export to CSV',
                        title: 'Low Stock Reorder List',
                        className: 'btn btn-info btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                     {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i> Print',
                        title: 'Low Stock Reorder List',
                        className: 'btn btn-secondary btn-sm me-1',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ]
            });
        }
    });
</script>


<?= $this->endSection() ?>