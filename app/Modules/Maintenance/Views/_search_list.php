<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'order_number'            => lang('Maintenance.orderNumber'),
        'vehicle_id'         => lang('Maintenance.plateNumber'),
        'problem_description'         => lang('Maintenance.problemDescription'),
        'requested_date'       => lang('Maintenance.requestedDate'),
        'reported_by'         => lang('Maintenance.requestedBy'),        
        'assigned_mechanic'    => lang('Maintenance.assignedMechanic')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $request) : ?>
            <tr>
                <?= view('App\Modules\Maintenance\Views\_row_info', ['request' => $request]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>