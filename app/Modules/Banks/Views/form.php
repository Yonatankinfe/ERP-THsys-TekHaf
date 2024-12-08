<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/bank') ?>"
        class="back">&larr;
        <?= lang('Banks.bankTitle') ?></a>
    <h2><?= ! is_null($bank->id) ? lang('Banks.editBank') : lang('Banks.newBank') ?>
    </h2>
</x-page-head>

<?php if (isset($bank) && $bank->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Banks.bankWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($bank->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'banks', $bank->id) ?>"><?= lang('Banks.restoreBank')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($bank->id)) : ?>
        <input type="hidden" name="id" value="<?= $bank->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            
            <div class="row">
                <!-- Name -->
                <div class="form-group col-12 col-lg-12">
                    <label for="name"
                        class="form-label"><?= lang('Banks.labelBankName') ?></label>
                    <input placeholder="<?= lang('Banks.labelBankName') ?>" type="text" hx-target="#name_error"
                        hx-post="<?= $adminLink . 'validateField/name' ?>"
                        name="name" class="form-control" autocomplete="name"
                        value="<?= old('name', $bank->name ?? '') ?>">
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('name')) {
                            echo error('name');
                        } ?>
                    </p>
                </div>

                <!-- URL slug -->
                <?php if (! is_null($bank->id)) : ?>
                <div class="form-group col-12 col-lg-12">
                    <label for="slug"
                        class="form-label"><?= lang('Banks.urlSlug') ?></label>
                    <input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        name="slug" class="form-control form-control-sm" autocomplete="slug"
                        value="<?= old('slug', $bank->slug ?? '') ?>">
                    <p id="slug_error" class="text-danger">
                        <?php if (has_error('slug')) {
                            echo error('slug');
                        } ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>



            
        </fieldset>

       

        <x-button-container>
            <x-button><?= lang('Banks.saveBank') ?></x-button>
        </x-button-container>

    </form>



</x-admin-box>

 
    
            
    
<?php $this->endSection() ?>