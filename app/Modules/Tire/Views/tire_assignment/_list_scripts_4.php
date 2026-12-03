<script type="application/json" id="tire-assignment-list-config"><?= json_encode([
    'dataUrl' => url_to('tire-assignment-data'),
    'labels' => [
        'quickView' => lang('Tire.quickView'),
        'actions' => lang('Tire.actions'),
        'sparePosition' => lang('Tire.sparePosition'),
        'notRecorded' => lang('Tire.notRecorded'),
        'removedBy' => lang('Tire.removedBy'),
        'active' => lang('Tire.active'),
        'closed' => lang('Tire.closed'),
        'viewVehicleCard' => lang('Tire.viewVehicleCard'),
        'removeTire' => lang('Tire.removeTire'),
    ],
    'language' => [
        'lengthMenu' => lang('Tire.dataTableLengthMenu'),
        'info' => lang('Tire.assignmentDataTableInfo'),
        'infoEmpty' => lang('Tire.assignmentDataTableInfoEmpty'),
        'infoFiltered' => lang('Tire.assignmentDataTableInfoFiltered'),
        'zeroRecords' => lang('Tire.assignmentDataTableZeroRecords'),
        'emptyTable' => lang('Tire.assignmentDataTableEmptyTable'),
        'processing' => lang('Tire.dataTableProcessing'),
        'paginate' => ['previous' => lang('Tire.dataTablePrevious'), 'next' => lang('Tire.dataTableNext')],
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?></script>
