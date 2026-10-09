<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('Items.code'),
        'title'         => lang('Items.title'),
        'category_type'         => lang('Items.category'),
        'type'         => lang('Items.class'),
        'selling_price'       => lang('Items.sellingPrice'),
        'current_stock'    => lang('Items.currentStock')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $item) : ?>
            <tr>
                <?= view('App\Modules\Items\Views\_row_info', ['item' => $item]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>