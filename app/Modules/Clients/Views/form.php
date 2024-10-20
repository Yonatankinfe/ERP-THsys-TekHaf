<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/customers') ?>"
        class="back">&larr;
        <?= lang('Clients.clientTitle') ?></a>
    <h2><?= ! is_null($client->id) ? lang('Clients.editClient') : lang('Clients.newClient') ?>
    </h2>
</x-page-head>

<?php if (isset($client) && $client->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Clients.clientWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($client->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'salesrep', $client->id) ?>"><?= lang('Clients.restoreClient')?></a>
</div>
<?php endif; ?>


<x-admin-box>

       <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($client->id)) : ?>
        <input type="hidden" name="id" value="<?= $client->id ?>">
        <?php endif; ?>

            <fieldset class="first">
                
                
                   
                    

                        <div class="row mb-3">
                            <!-- First name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="title" class="form-label"><?= lang('Clients.title') ?></label>
                               <input type="text" hx-target="#title_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        id="title" name="title" class="form-control" autocomplete="off"
                        value="<?= old('title', $client->title ?? '') ?>">

                         <div id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                        echo error('title');
                        } ?>
                        </div>

                            </div>
                            <!-- Last name -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="tin" class="form-label"><?= lang('Clients.tin') ?></label>
                                <input type="text" name="tin" class="form-control" autocomplete="off" 
                                hx-target="#tin_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/tin' ?>" value="<?= old('tin', $client->tin ?? '') ?>">

                                <div id="tin_error" class="text-danger">
                                <?php if (has_error('tin')) {
                                echo error('tin');
                                } ?>
                                </div>

                               
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email Address -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="primary_email" class="form-label"><?= lang('Clients.primaryEmail') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text" id="primary_email">@</span>
                                    <input type="text" id="primary_email" name="primary_email" class="form-control" autocomplete="off"  
                                hx-target="#email_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/primary_email' ?>" value="<?= old('primary_email', $client->primary_email ?? '') ?>">
                                </div>

                                <div id="email_error" class="text-danger">
                                <?php if (has_error('primary_email')) {
                                echo error('primary_email');
                                } ?>
                                </div>

                              
                            </div>
                            <!-- Phone -->
                            <div class="form-group col-12 col-sm-6">
                                <label for="work_phone" class="form-label"><?= lang('Clients.workPhone') ?></label>
                                <input type="text" id="work_phone" name="work_phone" class="form-control" autocomplete="off"
                                hx-target="#phone_error" hx-trigger="keyup changed delay:500ms" 
                                hx-post="<?= $adminLink . 'validateField/phone' ?>"
                                value="<?= old('work_phone', $client->work_phone ?? '') ?>">

                                 <div id="phone_error" class="text-danger">
                                <?php if (has_error('work_phone')) {
                                echo error('work_phone');
                                } ?>
                                </div>

                               
                            </div>
                        </div>

                        
                    
                
            </fieldset>



            <x-button-container>
                    <x-button><?= lang('Clients.saveClient') ?></x-button>
            </x-button-container>

            </form>

</x-admin-box>

 
    
<?php $this->endSection() ?>