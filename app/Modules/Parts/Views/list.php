<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Parts.partTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('parts.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('part-new') ?>" class="btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('Parts.newPart') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>              

            <div class="row">
                <!-- List Parts -->
                <div class="col" id="content-list">
                    <?= $this->include('App\Modules\Parts\Views\_table') ?>
                </div>
                
            </div>
        

    </x-admin-box>
<?php $this->endSection() ?>
