<form action="<?= site_url(ADMIN_AREA . '/settings/tax-rates/delete-batch') ?>" method="post">
    <?= csrf_field() ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <?= $this->include('_table_head') ?>
            <tbody>
            <?php if (isset($taxrates) && count($taxrates)) : ?>
                <?php foreach ($taxrates as $taxRate) : ?>

                     <tr>
                       
                        <?= view('App\Modules\TaxRates\Views\_row_info', ['taxRate' => $taxRate]) ?>
                    </tr>
                    
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>

  
</form>
<div class="text-center">
    <?= $pager->links('default', 'bonfire_full_hx') ?>
</div>
