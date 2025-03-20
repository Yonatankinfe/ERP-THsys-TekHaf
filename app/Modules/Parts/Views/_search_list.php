<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Parts.id'),
        'part_number'         => lang('Parts.partNumber'),
        'part_name'       => lang('Parts.partName'),
        'unit_price'       => lang('Parts.unitPrice'),
        'updated_at'    => lang('Parts.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $part) : ?>
            <tr>
                <?= view('App\Modules\Parts\Views\_row_info', ['part' => $part]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>