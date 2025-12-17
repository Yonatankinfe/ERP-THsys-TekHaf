<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/departments') ?>"
        class="back">&larr;
        <?= lang('Departments.departmentTitle') ?></a>
    <h2><?= ! is_null($department->id) ? lang('Departments.editPage') : lang('Departments.newPage') ?>
    </h2>
</x-page-head>


<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($department->id)) : ?>
        <input type="hidden" name="id" value="<?= $department->id ?>">
        <?php endif; ?>

        <?php if (! is_null($department->hash_id)) : ?>
        <input type="hidden" name="hash_id" value="<?= $department->hash_id ?>">
        <?php endif; ?>        

        <fieldset class="first">
            <!-- <legend>Main Info</legend> todo: lang -->
            <div class="row">
                <!-- Title -->
                <div class="form-group col-12 col-lg-12">
                    <label for="title"
                        class="form-label"><?= lang('Departments.title') ?></label>
                    <input placeholder="<?= lang('Departments.title') ?>" type="text" hx-target="#title_error"
                        hx-post="<?= $adminLink . 'validateField/title' ?>"
                        name="title" class="form-control" autocomplete="title"
                        value="<?= old('title', $department->title ?? '') ?>">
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
                        class="form-label"><?= lang('Departments.description') ?></label>
                    <textarea id="description" name="description" hx-target="#description_error"
                        hx-post="<?= $adminLink . 'validateField/description' ?>"
                        class="form-control" rows="2"
                        autocomplete="description"><?= old('description', $department->description ?? '') ?></textarea>
                    <p id="description_error" class="text-danger">
                        <?php if (has_error('description')) {
                            echo error('description');
                        } ?>
                    </p>
                </div>
            </div>          

        
         
        </fieldset>

        <!-- Departments Meta Fields -->
        <?= view_cell('\App\Modules\Departments\Libraries\DepartmentCells::metaFormFields', ['department' => $department]) ?>

        <x-button-container>
            <x-button><?= lang('Departments.savePage') ?></x-button>
        </x-button-container>

    </form>

</x-admin-box>



<?php $this->endSection() ?>
