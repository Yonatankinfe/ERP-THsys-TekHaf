<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Parts.id'),
        'part_number'         => lang('Parts.partNumber'),
        'description'       => lang('Parts.description'),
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