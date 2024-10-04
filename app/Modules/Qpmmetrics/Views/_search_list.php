<table class="table table-hover">
    <?= $this->setData(['headers' => [
        //'id'            => lang('Qpmmetrics.id'),
        'period'         => lang('Qpmmetrics.period'),
        'month'       => lang('Qpmmetrics.month'),
        'year'       => lang('Qpmmetrics.year'),
        'updated_at'    => lang('Qpmmetrics.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $qpmmetric) : ?>
            <tr>
                <?= view('App\Modules\Qpmmetrics\Views\_row_info', ['qpmmetric' => $qpmmetric]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>