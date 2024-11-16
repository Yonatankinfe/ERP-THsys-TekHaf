<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('Items.itemCode'),
        'title'         => lang('Items.itemTitle'),
        'quantity'       => lang('Items.itemQuantity'),
        'price'    => lang('Items.itemPrice')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $item) : ?>
            <tr>
                <?= view('App\Modules\Items\Views\_row_info', ['item' => $item]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>