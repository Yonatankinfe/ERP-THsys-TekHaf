<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('Items.labelItemName'),
        'title'         => lang('VehiclesIdentification.chassis_number'),
        'category_type'         => lang('VehiclesIdentification.engine_number'),
        'type'         => lang('VehiclesIdentification.under_merchandise'),
        'quantity'       => lang('Banks.labelBankName'),
        'price'    => lang('VehiclesIdentification.merchandise_amount')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $vehicle) : ?>
            <tr>
                <?= view('App\Modules\VehiclesIdentification\Views\_row_info', ['vehicle' => $vehicle]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>