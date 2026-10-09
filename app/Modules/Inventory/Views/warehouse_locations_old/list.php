<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('RawMaterials.warehouseLocationsTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('warehouselocations.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('warehouselocation-new') ?>" class="d-inline-flex align-items-center btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('RawMaterials.new') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

<x-admin-box>
<div class="table-responsive mt-4">
<table id="rawMaterialCategoriesTable" class="table table-hover table-sm dt-responsive nowrap" style="width:100%"></table>
</div>
</x-admin-box>


<style>

    .text-red {
        color: red;
        font-weight: bold;
    }
</style>



<?php $this->endSection() ?>

<?php $this->section('scripts') ?>




<script type="text/javascript">
    let rawMaterialCategoriesTable;

    $(document).ready(function() {
        rawMaterialCategoriesTable = $('#rawMaterialCategoriesTable').DataTable({
            responsive: false,
            processing: false, // Show processing indicator
            serverSide: false, // Set to true if you ever switch to server-side processing for large datasets
            ajax: {
                url: '<?= $adminLink . 'get-data' ?>', // or whatever your route is
                dataSrc: 'data'
            },
            columns: [
                { title: '<?= lang('RawMaterials.labelLocationName') ?>' },
                { title: '<?= lang('RawMaterials.labelZoneIdentifier') ?>' },
                { title: '<?= lang('RawMaterials.labelLocationType') ?>' },
                { title: '<?= lang('RawMaterials.labelCapacity') ?>' },
                { title: '<?= lang('RawMaterials.labelCurrentOccupancy') ?>' },
                { title: '<?= lang('RawMaterials.labelCreatedAt') ?>' },
                { title: '<?= lang('RawMaterials.labelActions') ?>' },
            ],    

            order: [[0, 'asc']], // Default sort by Transaction Date descending
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('RawMaterials.searchPlaceholder') ?? 'Search' ?>' // Custom search placeholder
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
                    title: 'Warehouse locations list',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }


            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            rawMaterialCategoriesTable.ajax.reload(); // Reloads table data with current filter values
        });

        $('#clearFilters').on('click', function() {
          
            $('#transactionType').val('');
            rawMaterialCategoriesTable.search('').columns().search('').ajax.reload(); // Clear DataTables internal search as well
        });


    });
</script>



<?php $this->endSection() ?>
