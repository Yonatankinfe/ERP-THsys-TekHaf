<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Departments.departmentTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('departments.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('department-new') ?>" class="btn btn-primary"><?= lang('Departments.newPage') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        <div x-data="{filtered: false}">
            <x-filter-link />

            <div class="row">
                <!-- List Departments -->
                <div class="col" id="department-list">
                    <form action="<?= site_url(ADMIN_AREA . '/settings/departments/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>

                        <?= $this->include('App\Modules\Departments\Views\_table') ?>
                    </form>
                </div>

                <!-- Filters -->
                <div class="col-auto" x-show="filtered" x-transition.duration.240ms>
                    <?= view_cell('Bonfire\Core\Cells\Filters::renderList', 'model=App\Modules\Departments\Models\DepartmentsFilter target=#department-list') ?>
                </div>
            </div>
        </div>

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
