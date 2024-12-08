<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Banks.id'),
        'name'         => lang('Banks.name'),
        'swift_code'       => lang('Banks.swiftCode'),
        'updated_at'    => lang('Banks.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $bank) : ?>
            <tr>
                <?= view('App\Modules\Banks\Views\_row_info', ['bank' => $bank]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>