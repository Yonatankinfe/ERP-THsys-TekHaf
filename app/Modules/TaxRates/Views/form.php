<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/tax-rates') ?>"
        class="back">&larr;
        <?= lang('TaxRates.taxRateTitle') ?></a>
    <h2><?= ! is_null($taxRate->id) ? lang('TaxRates.editTaxRate') : lang('TaxRates.newTaxRate') ?>
    </h2>
</x-page-head>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($taxRate->id)) : ?>
        <input type="hidden" name="id" value="<?= $taxRate->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            
            <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-6">
                    <label for="title"
                        class="form-label"><?= lang('TaxRates.title') ?></label>
                    <input type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $taxRate->title ?? '') ?>">
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                            echo error('title');
                        } ?>
                    </p>
                </div>


                 <div class="form-group col-12 col-lg-6">
                    <label for="rate"
                        class="form-label"><?= lang('TaxRates.rate') ?></label>
                    <input type="text" hx-target="#rate_error"
                        hx-post="<?= $adminLink . 'validateField/rate' ?>"
                        name="rate" class="form-control" autocomplete="rate"
                        value="<?= old('rate', $taxRate->rate ?? '') ?>">
                    <p id="rate_error" class="text-danger">
                        <?php if (has_error('rate')) {
                            echo error('rate');
                        } ?>
                    </p>
                </div>

          
            </div>



         

        </fieldset>

        
        

        <x-button-container>
            <x-button><?= lang('TaxRates.saveTaxRate') ?></x-button>
        </x-button-container>

    </form>

</x-admin-box>

<?php $this->endSection() ?>
