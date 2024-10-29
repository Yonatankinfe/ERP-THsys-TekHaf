<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/settings/departments') ?>"
        class="back">&larr;
        <?= lang('Departments.departmentTitle') ?></a>
    <h2><?= ! is_null($department->id) ? lang('Departments.editPage') : lang('Departments.newPage') ?>
    </h2>
</x-page-head>

<?php if (isset($department) && $department->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Departments.departmentWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($department->deleted_at)->humanize() ?>.
    <a
        href="<?= url_to('recycler-restore', 'departments', $department->id) ?>"><?= lang('Departments.restorePage')?></a>
</div>
<?php endif; ?>

<x-admin-box>
    <form action="<?= $adminLink . 'save' ?>" method="post">

        <?= csrf_field() ?>

        <?php if (! is_null($department->id)) : ?>
        <input type="hidden" name="id" value="<?= $department->id ?>">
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
                        class="form-control" rows="5"
                        autocomplete="description"><?= old('description', $department->description ?? '') ?></textarea>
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
                    <label for="head_of_department"
                        class="form-label"><?= lang('Departments.head_of_department') ?></label>
                    <input placeholder="<?= lang('Departments.head_of_department') ?>" type="text" hx-target="#head_of_department_error"
                        hx-post="<?= $adminLink . 'validateField/head_of_department' ?>"
                        name="head_of_department" class="form-control" autocomplete="head_of_department"
                        value="<?= old('head_of_department', $department->head_of_department ?? '') ?>">
                    <p id="head_of_department_error" class="text-danger">
                        <?php if (has_error('head_of_department')) {
                            echo error('head_of_department');
                        } ?>
                    </p>
                </div> 


                  <div class="form-group col-12 col-lg-4">
                    <label for="number_of_employees"
                        class="form-label"><?= lang('Departments.number_of_employees') ?></label>
                    <input placeholder="<?= lang('Departments.number_of_employees') ?>" type="text" 
                        name="number_of_employees" class="form-control" autocomplete="number_of_employees"
                        value="<?= old('number_of_employees', $department->number_of_employees ?? '') ?>">
                    <p id="number_of_employees_error" class="text-danger">
                        <?php if (has_error('number_of_employees')) {
                            echo error('number_of_employees');
                        } ?>
                    </p>
                </div>  

                     <div class="form-group col-12 col-lg-4">
                    <label for="budget"
                        class="form-label"><?= lang('Departments.budget') ?></label>
                    <input placeholder="<?= lang('Departments.budget') ?>" type="text" 
                        name="budget" class="form-control" autocomplete="budget"
                        value="<?= old('budget', $department->budget ?? '') ?>">
                    <p id="budget_error" class="text-danger">
                        <?php if (has_error('budget')) {
                            echo error('budget');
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
