<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('Items.labelItemName'),
        'title'         => lang('Vehicles.chassis_number'),
        'category_type'         => lang('Vehicles.engine_number'),
        'type'         => lang('Vehicles.under_merchandise'),
        'quantity'       => lang('Banks.labelBankName'),
        'price'    => lang('Vehicles.merchandise_amount')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $vehicle) : ?>
            <tr>
                <?= view('App\Modules\Vehicles\Views\_row_info', ['vehicle' => $vehicle]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>