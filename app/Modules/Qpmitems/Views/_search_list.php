<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Qpmitems.id'),
        'title'         => lang('Qpmitems.title'),
        'target_value'       => lang('Qpmitems.targetValue'),
        'updated_at'    => lang('Qpmitems.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $qpmitem) : ?>
            <tr>
                <?= view('App\Modules\Qpmitems\Views\_row_info', ['qpmitem' => $qpmitem]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>