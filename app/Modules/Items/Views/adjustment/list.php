<?php $this->extend('master') ?>
<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= esc($title) ?></h2>
            </div>
            <?php if (auth()->user()->can('itemsadjustment.create')): ?>
                <div class="col-auto">
                    <a href="<?= route_to('items-adjustment-create') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill">
                        <i class="fas fa-plus me-2"></i> <?= lang('Items.newItemAdjustment') ?>
                    </a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>


<x-admin-box>
<div class="table-responsive mt-4">
<table id="itemAdjustmentsTable" class="table table-hover align-middle" style="width:100%"></table>
</div>
</x-admin-box>



<?= $this->endSection() ?>


<?php $this->section('scripts') ?>

<script type="text/javascript">
    let itemAdjustmentsTable;

    $(document).ready(function() {
        itemAdjustmentsTable = $('#itemAdjustmentsTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= $adminLink . 'get-data' ?>',
                dataSrc: 'data'
            },
            columns: [
                { title: '<?= lang('Items.itemCode2') ?>' },
                { title: '<?= lang('Items.itemName') ?>' },
                { title: '<?= lang('Items.date') ?>' },
                { title: '<?= lang('Items.quantity') ?>' },
                { title: '<?= lang('Items.previousStock') ?>' },
                { title: '<?= lang('Items.newStock') ?>' },
                { title: '<?= lang('Items.adjustmentType') ?>' },
                { title: '<?= lang('Items.createdAt') ?>' },
                { title: '<?= lang('Items.actions') ?>' },
            ],   
            pageLength: 25,

            order: [[2, 'desc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Items.search') ?? 'Search' ?>' // Custom search placeholder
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
                    title: 'Item adjustments list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }


            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            itemAdjustmentsTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
          
            $('#transactionType').val('');
            itemAdjustmentsTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });


var thtable = $('#itemAdjustmentsTable').DataTable();

$('#categoryFilter').on('change', function () {
        thtable.column(2).search($('#categoryFilter').val());
        thtable.draw();
    });

    });
</script>

<?php $this->endSection() ?>