<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/predefined-feedback') ?>"
        class="back">&larr;
        <?= lang('PredefinedFeedback.predefinedFeedbackTitle') ?></a>
    <h2><?= ! is_null($feedback->id) ? lang('PredefinedFeedback.editPredefinedFeedback') : lang('PredefinedFeedback.newPredefinedFeedback') ?>
    </h2>
</x-page-head>

<?php if (isset($feedback) && $feedback->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('PredefinedFeedback.predefinedFeedbackWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($feedback->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'feedback', $feedback->id) ?>"><?= lang('PredefinedFeedback.restoreSalesRep')?></a>
</div>
<?php endif; ?>


<x-admin-box>

       <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($feedback->id)) : ?>
        <input type="hidden" name="id" value="<?= $feedback->id ?>">
        <?php endif; ?>

            <fieldset class="first">
                 

                <div class="row">
                   
                    <div class="col">

                        <div class="row mb-3">
                            <!-- Feedback text -->
                            <div class="form-group col-12 col-sm-12">
                                <label for="feedback_text" class="form-label"><?= lang('PredefinedFeedback.feedbackText') ?></label>
                               <input type="text" hx-target="#feedback_text_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/feedback_text' ?>"
                        id="feedback_text" name="feedback_text" class="form-control" maxlength="250" autocomplete="off"
                        value="<?= old('feedback_text', $feedback->feedback_text ?? '') ?>">

                         <div id="feedback_text_error" class="text-danger">
                        <?php if (has_error('feedback_text')) {
                        echo error('feedback_text');
                        } ?>
                        </div>

                            </div>
                            
                           
                        </div>

                        

                        
                    </div>
                </div>

                 <div class="row mb-3">
                <!-- Event -->
                <div class="form-group col-12 col-sm-12">
                    <label for="event"
                        class="form-label"><?= lang('PredefinedFeedback.labelEvent') ?></label>
                    <select id="event" name="event" class="form-select">
                        <?php foreach ($feedbackEvent as $eventKey => $eventValue) : ?>
                        <option value="<?= $eventKey ?>" <?php if (isset($feedback) && $feedback->event == $eventKey) : ?>
                            selected <?php endif ?>>
                            <?= $eventValue ?>
                        </option>
                        <?php endforeach ?>
                    </select>

                    <?php if (has_error('event')) : ?>
                    <p class="text-danger">
                        <?= error('event') ?>
                    </p>
                    <?php endif ?>
                </div>
            </div>

             <div class="row mb-3">
                <!-- Category -->
                <div class="form-group col-12 col-sm-12">
                    <label for="category"
                        class="form-label"><?= lang('PredefinedFeedback.category') ?></label>
                    <select id="category" name="category" class="form-select">
                        <?php foreach ($predefinedFeedbackCategories as $key => $value) : ?>
                        <option value="<?= $key ?>" <?php if (isset($feedback) && $feedback->category == $key) : ?>
                            selected <?php endif ?>>
                            <?= $value ?>
                        </option>
                        <?php endforeach ?>
                    </select>

                    <?php if (has_error('category')) : ?>
                    <p class="text-danger">
                        <?= error('category') ?>
                    </p>
                    <?php endif ?>
                </div>
            </div>


             <div class="row">
                 
                <div class="form-group col-12 col-sm-6">
                    <label for="active"
                        class="form-label"><?= lang('PredefinedFeedback.active') ?></label>
                    <select name="active" id="active" class="form-select">
                   

                     <?php foreach ($feedbackActive as $activeKey => $activeValue) : ?>
                        <option value="<?= $activeKey ?>" <?php if (isset($feedback) && $feedback->active == $activeKey) : ?>
                            selected <?php endif ?>>
                            <?= $activeValue ?>
                        </option>
                        <?php endforeach ?>
                    </select>

                    <?php if (has_error('active')) : ?>
                    <p class="text-danger">
                        <?= error('active') ?>
                    </p>
                    <?php endif ?>
                </div>

                 <div class="form-group col-12 col-sm-6">
                    <label for="position"
                        class="form-label"><?= lang('PredefinedFeedback.position') ?></label>
                    <input type="number" name="position" id="position" class="form-control" value="<?= old('position', $feedback->position ?? '99') ?>">

                    <?php if (has_error('position')) : ?>
                    <p class="text-danger">
                        <?= error('position') ?>
                    </p>
                    <?php endif ?>
                </div>

            </div>


            </fieldset>

        

            <x-button-container>
                    <x-button><?= lang('PredefinedFeedback.savePredefinedFeedback') ?></x-button>
            </x-button-container>

            </form>

</x-admin-box>

 
    
<?php $this->endSection() ?>