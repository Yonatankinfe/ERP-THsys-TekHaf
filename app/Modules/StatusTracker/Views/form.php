<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/pages') ?>"
        class="back">&larr;
        <?= lang('StatusTracker.pageTitle') ?></a>
    <h2><?= ! is_null($statusTracker->id) ? lang('StatusTracker.editPage') : lang('StatusTracker.newPage') ?>
    </h2>
</x-page-head>

<?php if (isset($statusTracker) && $statusTracker->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('StatusTracker.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'pages', $statusTracker->id) ?>"><?= lang('StatusTracker.restorePage')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($statusTracker->id)) : ?>
        <input type="hidden" name="id" value="<?= $statusTracker->id ?>">
        <?php endif; ?>

        <fieldset class="first">
            <!-- <legend>Main Info</legend> todo: lang -->
            <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-12">
                    <label for="title"
                        class="form-label"><?= lang('StatusTracker.title') ?></label>
                    <input placeholder="<?= lang('StatusTracker.title') ?>" type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $statusTracker->title ?? '') ?>">
                    <p id="title_error" class="text-danger">
                        <?php if (has_error('title')) {
                            echo error('title');
                        } ?>
                    </p>
                </div>

                <!-- URL slug -->
                <?php if (! is_null($statusTracker->id)) : ?>
                <div class="form-group col-12 col-lg-12">
                    <label for="slug"
                        class="form-label"><?= lang('StatusTracker.urlSlug') ?></label>
                    <input type="text" hx-target="#slug_error" hx-trigger="keyup changed delay:500ms"
                        hx-post="<?= $adminLink . 'validateField/slug' ?>"
                        name="slug" class="form-control form-control-sm" autocomplete="slug"
                        value="<?= old('slug', $statusTracker->slug ?? '') ?>">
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
            <x-button><?= lang('StatusTracker.savePage') ?></x-button>
        </x-button-container>

    </form>



</x-admin-box>

 
    
            
    
<?php $this->endSection() ?>