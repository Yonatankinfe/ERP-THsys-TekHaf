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

                 <!-- branch_name -->
                <div class="form-group col-12 col-lg-4">
                    <label for="branch_name"
                        class="form-label"><?= lang('Banks.branch_name') ?></label>
                    <input placeholder="<?= lang('Banks.branch_name') ?>" type="text" name="branch_name" class="form-control" autocomplete="branch_name"
                        value="<?= old('branch_name', $bank->branch_name ?? '') ?>">
                    <p id="branch_name_error" class="text-danger">
                        <?php if (has_error('branch_name')) {
                            echo error('branch_name');
                        } ?>
                    </p>
                </div>

                  <!-- swift_code -->
                <div class="form-group col-12 col-lg-4">
                    <label for="swift_code"
                        class="form-label"><?= lang('Banks.swift_code') ?></label>
                    <input placeholder="<?= lang('Banks.swift_code') ?>" type="text" name="swift_code" class="form-control" autocomplete="swift_code"
                        value="<?= old('swift_code', $bank->swift_code ?? '') ?>">
                    <p class="text-danger">
                        <?php if (has_error('swift_code')) {
                            echo error('swift_code');
                        } ?>
                    </p>
                </div>


                 <!-- contact_number -->
                <div class="form-group col-12 col-lg-4">
                    <label for="contact_number"
                        class="form-label"><?= lang('Banks.contact_number') ?></label>
                    <input placeholder="<?= lang('Banks.contact_number') ?>" type="text" name="contact_number" class="form-control" autocomplete="contact_number"
                        value="<?= old('contact_number', $bank->contact_number ?? '') ?>">
                    <p class="text-danger">
                        <?php if (has_error('contact_number')) {
                            echo error('contact_number');
                        } ?>
                    </p>
                </div>


                <!-- head_office_address -->
                <div class="form-group col-12 col-lg-4">
                    <label for="head_office_address"
                        class="form-label"><?= lang('Banks.head_office_address') ?></label>
                    <input placeholder="<?= lang('Banks.head_office_address') ?>" type="text" name="head_office_address" class="form-control" autocomplete="head_office_address"
                        value="<?= old('head_office_address', $bank->head_office_address ?? '') ?>">
                    <p class="text-danger">
                        <?php if (has_error('head_office_address')) {
                            echo error('head_office_address');
                        } ?>
                    </p>
                </div>


                <!-- website -->
                <div class="form-group col-12 col-lg-4">
                    <label for="website"
                        class="form-label"><?= lang('Banks.website') ?></label>
                    <input placeholder="<?= lang('Banks.website') ?>" type="text" name="website" class="form-control" autocomplete="website"
                        value="<?= old('website', $bank->website ?? '') ?>">
                    <p class="text-danger">
                        <?php if (has_error('website')) {
                            echo error('website');
                        } ?>
                    </p>
                </div>

                <!-- established_year -->
                <div class="form-group col-12 col-lg-4">
                    <label for="established_year"
                        class="form-label"><?= lang('Banks.established_year') ?></label>
                    <input placeholder="<?= lang('Banks.established_year') ?>" type="text" name="established_year" class="form-control" autocomplete="established_year"
                        value="<?= old('established_year', $bank->established_year ?? '') ?>">
                    <p class="text-danger">
                        <?php if (has_error('established_year')) {
                            echo error('established_year');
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