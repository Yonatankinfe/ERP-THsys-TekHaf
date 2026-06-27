<table class="table table-hover">
    <?= $this->setData(['headers' => [
          'name'         => lang('Banks.bank_name'),
                'swift_code'       => lang('Banks.swift_code'),
                'contact_number'       => lang('Banks.contact_number'),
                'website'       => lang('Banks.website'),
                'established_year'       => lang('Banks.established_year')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $bank) : ?>
            <tr>
                <?= view('App\Modules\Banks\Views\_row_info', ['bank' => $bank]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>