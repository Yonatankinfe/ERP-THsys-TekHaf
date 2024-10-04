<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'title'         => lang('Qpmitems.title'),
        'targetValue'         => lang('Qpmitems.targetValue'),
        'measurement_unit'       => lang('Qpmitems.measurementUnit'),
        'measurement_frequency'       => lang('Qpmitems.measurementFrequency'),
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