<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Regions.id'),
        'title'         => lang('Regions.title'),
        'updated_at'    => lang('Regions.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $region) : ?>
            <tr>
                <?= view('App\Modules\Regions\Views\_row_info', ['region' => $region]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>