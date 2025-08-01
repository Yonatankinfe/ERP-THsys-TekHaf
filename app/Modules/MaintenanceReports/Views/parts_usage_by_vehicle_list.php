<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>



<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">

<a href="<?= url_to('maintenancereport-list') ?>"
class="back">&larr;
<?= lang('MaintenanceReports.pageTitle') ?></a>          
        <h2><?= lang('MaintenanceReports.pageTitle') ?></h2>
    </div>

</div>

</x-page-head>



<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title"><?= esc($head) ?></h3>
        </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-2">
                <label for="startDate" class="form-label">Start date:</label>
                <input type="date" class="form-control" id="startDate">
            </div>
            <div class="col-md-2">
                <label for="endDate" class="form-label">End date:</label>
                <input type="date" class="form-control" id="endDate">
            </div>
            <div class="col-md-3">
                <label for="plateNumber" class="form-label">Vehicle plate:</label>
                <input type="text" class="form-control" id="plateNumber" placeholder="Search by plate number">
            </div>
            <div class="col-md-3">
                <label for="partSearch" class="form-label">Part name/number:</label>
                <input type="text" class="form-control" id="partSearch" placeholder="Search by part name or number">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button id="applyFilters" class="btn btn-primary me-2">Apply</button>
                <button id="clearFilters" class="btn btn-secondary">Clear</button>
            </div>
        </div>

        <table id="partsUsageTable" class="table table-bordered table-hover table-striped dt-responsive nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>Req. No.</th>
                    <th>Date</th>
                    <th>Plate No.</th>
                    <th>Brand</th>
                    <th>Part Name</th>
                    <th>Part No.</th>
                    <th>Quantity</th>
                    <th>Unit Cost</th>
                    <th>Total Cost</th>
                </tr>
            </thead>
            </table>
    </div>
</div>


<script type="text/javascript">
    let partsUsageTable;

    $(document).ready(function() {
        partsUsageTable = $('#partsUsageTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= $adminLink . 'get-parts-usage-data' ?>',
                dataSrc: 'data',
                data: function (d) {
                    d.start_date = $('#startDate').val();
                    d.end_date = $('#endDate').val();
                    d.plate_number = $('#plateNumber').val();
                    d.part_search = $('#partSearch').val();
                }
            },
            columns: [
                { title: 'Order number' },
                { title: 'Date' },
                { title: 'Plate number' },
                { title: 'Brand' },
                { title: 'Part name' },
                { title: 'Part number' },
                { title: 'Quantity' },
                { title: 'Unit cost' },
                { title: 'Total cost' }
            ],
            order: [[1, 'desc']],
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('MaintenanceReports.searchPlaceholder') ?? 'Search...' ?>' // Custom search placeholder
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
                    title: 'Spare Parts Usage by Vehicle',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                
                 {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Print',
                    title: 'Spare Parts Usage by Vehicle',
                    className: 'btn btn-secondary btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }
            ]
        });

        // Event listener for filter buttons
        $('#applyFilters').on('click', function() {
            partsUsageTable.ajax.reload();
        });

        $('#clearFilters').on('click', function() {
            $('#startDate').val('');
            $('#endDate').val('');
            $('#plateNumber').val('');
            $('#partSearch').val('');
            partsUsageTable.ajax.reload();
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