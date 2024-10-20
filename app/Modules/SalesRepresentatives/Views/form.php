<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/salesrep') ?>"
        class="back">&larr;
        <?= lang('SalesRepresentatives.salesRepTitle') ?></a>
    <h2><?= ! is_null($salesRep->id) ? lang('SalesRepresentatives.editSalesRep') : lang('SalesRepresentatives.newSalesRep') ?>
    </h2>
</x-page-head>

<?php if (isset($salesRep) && $salesRep->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('SalesRepresentatives.salesRepWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($salesRep->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'salesrep', $salesRep->id) ?>"><?= lang('SalesRepresentatives.restoreSalesRep')?></a>
</div>
<?php endif; ?>


<x-admin-box>

       <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($salesRep->id)) : ?>
        <input type="hidden" name="id" value="<?= $salesRep->id ?>">
        <?php endif; ?>

            <fieldset class="first">
                <legend>Basic info</legend>

                <div class="row">
                   
                    <div class="col">

                        <div class="row mb-3">
                            <!-- First name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="first_name" class="form-label"><?= lang('SalesRepresentatives.firstName') ?></label>
                               <input type="text" hx-target="#first_name_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/first_name' ?>"
                        id="first_name" name="first_name" class="form-control" autocomplete="off"
                        value="<?= old('first_name', $salesRep->first_name ?? '') ?>">

                         <div id="first_name_error" class="text-danger">
                        <?php if (has_error('first_name')) {
                        echo error('first_name');
                        } ?>
                        </div>

                            </div>
                            <!-- Last name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="last_name" class="form-label"><?= lang('SalesRepresentatives.lastName') ?></label>
                                <input type="text" name="last_name" class="form-control" autocomplete="off" 
                                hx-target="#last_name_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/last_name' ?>" value="<?= old('last_name', $salesRep->last_name ?? '') ?>">

                                <div id="last_name_error" class="text-danger">
                                <?php if (has_error('last_name')) {
                                echo error('last_name');
                                } ?>
                                </div>

                               
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email Address -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="email" class="form-label"><?= lang('SalesRepresentatives.email') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text" id="email">@</span>
                                    <input type="text" id="email" name="email" class="form-control" autocomplete="off"  
                                hx-target="#email_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/email' ?>" value="<?= old('email', $salesRep->email ?? '') ?>">
                                </div>

                                <div id="email_error" class="text-danger">
                                <?php if (has_error('email')) {
                                echo error('email');
                                } ?>
                                </div>

                              
                            </div>
                            <!-- Phone -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="phone" class="form-label"><?= lang('SalesRepresentatives.phone') ?></label>
                                <input type="text" id="phone" name="phone" class="form-control" autocomplete="off"
                                hx-target="#phone_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/phone' ?>"
                                value="<?= old('phone', $salesRep->phone ?? '') ?>">

                                 <div id="phone_error" class="text-danger">
                                <?php if (has_error('phone')) {
                                echo error('phone');
                                } ?>
                                </div>

                               
                            </div>
                        </div>

                        
                    </div>
                </div>
            </fieldset>



            <x-button-container>
                    <x-button><?= lang('SalesRepresentatives.saveSalesRep') ?></x-button>
            </x-button-container>

            </form>

</x-admin-box>

 
    
<?php $this->endSection() ?>