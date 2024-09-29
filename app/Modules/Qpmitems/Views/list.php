<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Qpmitems.qpmitemTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('qpmitems.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('qpmitem-new') ?>" class="btn btn-primary"><?= lang('Qpmitems.newPage') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        <div x-data="{filtered: false}">
            <x-filter-link />

            <div class="row">
                <!-- List Qpmitems -->
                <div class="col" id="qpmitem-list">
                    <form action="<?= site_url(ADMIN_AREA . '/settings/qpmitems/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>

                        <?= $this->include('App\Modules\Qpmitems\Views\_table') ?>
                    </form>
                </div>

                <!-- Filters -->
                <div class="col-auto" x-show="filtered" x-transition.duration.240ms>
                    <?= view_cell('Bonfire\Core\Cells\Filters::renderList', 'model=App\Modules\Qpmitems\Models\QpmitemsFilter target=#qpmitem-list') ?>
                </div>
            </div>
        </div>

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
