<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Departments.departmentTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('departments.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('department-new') ?>" class="btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('Departments.newPage') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        
            

            <div class="row">
                <!-- List Departments -->
                <div class="col" id="department-list">

                        <?= $this->include('App\Modules\Departments\Views\_table') ?>                  
                </div>


            </div>
        

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    
$(document).ready(function() {



new DataTable('#departmentsDatatable', {

    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
    autoWidth: false
});

});

</script>

<?php $this->endSection() ?>