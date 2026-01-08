<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/leaves') ?>" class="back">&larr; <?= lang('Leaves.departmentTitle') ?></a>
    <h2><?= ! is_null($department->id ?? null) ? lang('Leaves.editDepartment') : lang('Leaves.newDepartment') ?></h2> 
</x-page-head>
<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($department->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $department->id ?>">
    <?php endif; ?>

    <x-admin-box>
        <div class="tab-content  p-2" id="infoTabsContent"> <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
            <div class="col mb-2">
                 <!-- Title Field -->
                    <div class="col-md-4 mb-2">
                        <label for="title" class="form-label"><?= lang('Leaves.title') ?>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= old('title', $department->title ?? '') ?>">
                    </div>

                <!-- Description Field -->
                    <div class="row-md-8 mb-2">
                        <label for="description" class="form-label"><?= lang('Leaves.description') ?></label>
                        <textarea class="form-control" name="description" rows="3"><?= old('description', $department->description ?? '') ?></textarea>
                    </div>
                 </div>
            </div>
        <div class="text-end mt-4 pt-3">
                <button type="submit" class="d-inline-flex align-items-center btn btn-primary btn-lg rounded-pill">
                     <?= lang('Employees.save') ?>
                </button>
            <br/>
        </div>
    </x-admin-box> 
</form>  
   
        

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>