<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('Clients.itemCode'),
        'title'         => lang('Clients.itemTitle'),
        'quantity'       => lang('Clients.itemQuantity'),
        'price'    => lang('Clients.itemPrice')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $item) : ?>
            <tr>
                <?= view('App\Modules\Clients\Views\_row_info', ['item' => $item]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>