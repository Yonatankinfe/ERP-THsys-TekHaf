<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('TaxRates.id'),
        'title'         => lang('TaxRates.title'),
        'rate'       => lang('TaxRates.rate'),
        'updated_at'    => lang('TaxRates.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $taxRate) : ?>
            <tr>
                <?= view('App\Modules\TaxRates\Views\_row_info', ['taxRate' => $taxRate]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>