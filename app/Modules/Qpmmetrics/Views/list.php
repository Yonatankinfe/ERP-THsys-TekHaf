<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Qpmmetrics.qpmmetricTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('qpmmetrics.delete')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('qpmmetric-new') ?>" class="btn btn-primary"><?= lang('Qpmmetrics.generatePage') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        <div x-data="{filtered: false}">
            <x-filter-link />

            <div class="row">
                <!-- List Qpmmetrics -->
                <div class="col" id="qpmmetric-list">
                    <form action="<?= site_url(ADMIN_AREA . '/qpmmetrics/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>

                        <?= $this->include('App\Modules\Qpmmetrics\Views\_table') ?>
                    </form>
                </div>

                <!-- Filters -->
                <div class="col-auto" x-show="filtered" x-transition.duration.240ms>
                    <?= view_cell('Bonfire\Core\Cells\Filters::renderList', 'model=App\Modules\Qpmmetrics\Models\QpmmetricsFilter target=#qpmmetric-list') ?>
                </div>
            </div>
        </div>

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
