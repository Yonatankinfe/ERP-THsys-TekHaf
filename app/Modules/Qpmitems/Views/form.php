<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/qpmitems') ?>"
        class="back">&larr;
        <?= lang('Qpmitems.qpmitemTitle') ?></a>
    <h2><?= ! is_null($qpmitem->id) ? lang('Qpmitems.editPage') : lang('Qpmitems.newPage') ?>
    </h2>
</x-page-head>

<?php if (isset($qpmitem) && $qpmitem->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Qpmitems.qpmitemWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($qpmitem->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'qpmitems', $qpmitem->id) ?>"><?= lang('Qpmitems.restorePage')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($qpmitem->id)) : ?>
        <input type="hidden" name="id" value="<?= $qpmitem->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            <!-- <legend>Main Info</legend> todo: lang -->
            <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-12">
                    <label for="title"
                        class="form-label"><?= lang('Qpmitems.title') ?></label>
                    <input placeholder="<?= lang('Qpmitems.title') ?>" type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $qpmitem->title ?? '') ?>">
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                            echo error('title');
                        } ?>
                    </p>
                </div>  
          
            </div>


               <div class="row">
                <!-- Content -->
                <div class="form-group col-12">
                    <label for="description"
                        class="form-label"><?= lang('Qpmitems.description') ?></label>

                        <input placeholder="<?= lang('Qpmitems.description') ?>" type="text" hx-target="#description_error"
                        hx-post="<?= $adminLink . 'validateField/description' ?>"
                        name="description" class="form-control" autocomplete="description"
                        value="<?= old('description', $qpmitem->description ?? '') ?>">

                 
                    <p id="description_error" class="text-danger">
                        <?php if (has_error('description')) {
                            echo error('description');
                        } ?>
                    </p>
                </div>
            </div>    


             <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-4">
                    <label for="target_value"
                        class="form-label"><?= lang('Qpmitems.targetValue') ?></label>
                    <input placeholder="<?= lang('Qpmitems.targetValue') ?>" type="text" hx-target="#target_value_error"
                        hx-post="<?= $adminLink . 'validateField/target_value' ?>"
                        name="target_value" class="form-control" autocomplete="target_value"
                        value="<?= old('target_value', $qpmitem->target_value ?? '') ?>">
                    <p id="target_value_error" class="text-danger">
                        <?php if (has_error('target_value')) {
                            echo error('target_value');
                        } ?>
                    </p>
                </div> 


                  <div class="form-group col-12 col-lg-4">
                    <label for="measurement_unit"
                        class="form-label"><?= lang('Qpmitems.measurementUnit') ?></label>
                    <input placeholder="<?= lang('Qpmitems.measurementUnit') ?>" type="text" 
                        name="measurement_unit" class="form-control" autocomplete="measurement_unit"
                        value="<?= old('measurement_unit', $qpmitem->measurement_unit ?? '') ?>">
                    <p id="number_of_employees_error" class="text-danger">
                        <?php if (has_error('measurement_unit')) {
                            echo error('measurement_unit');
                        } ?>
                    </p>
                </div>  

                     <div class="form-group col-12 col-lg-4">
                    <label for="measurement_frequency"
                        class="form-label"><?= lang('Qpmitems.measurementFrequency') ?></label>
                    <input placeholder="<?= lang('Qpmitems.measurementFrequency') ?>" type="text" 
                        name="measurement_frequency" class="form-control" autocomplete="measurement_frequency"
                        value="<?= old('measurement_frequency', $qpmitem->measurement_frequency ?? '') ?>">
                    <p id="measurement_frequency_error" class="text-danger">
                        <?php if (has_error('measurement_frequency')) {
                            echo error('measurement_frequency');
                        } ?>
                    </p>
                </div>  
           
          
            </div>   


        
         
        </fieldset>

        <!-- Qpmitems Meta Fields -->
        <?= view_cell('\App\Modules\Qpmitems\Libraries\QpmitemCells::metaFormFields', ['qpmitem' => $qpmitem]) ?>

        <x-button-container>
            <x-button><?= lang('Qpmitems.save') ?></x-button>
        </x-button-container>

    </form>

</x-admin-box>



<?php $this->endSection() ?>
