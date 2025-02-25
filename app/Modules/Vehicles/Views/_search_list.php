<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'plate_number'         => lang('Vehicles.plateNumber'),
        'brand'       => lang('Vehicles.brand'),
        'vehicle_type'       => lang('Vehicles.vehicleType'),
        'status'       => lang('Vehicles.status'),
        'updated_at'    => lang('Vehicles.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $vehicle) : ?>
            <tr>
                <?= view('App\Modules\Vehicles\Views\_row_info', ['vehicle' => $vehicle]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>