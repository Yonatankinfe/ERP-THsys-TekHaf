<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Banks.bankTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('banks.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('bank-new') ?>" class="btn btn-primary"><?= lang('Banks.newBank') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        <div x-data="{filtered: false}">
            <x-filter-link />

            <div class="row">
                <!-- List Banks -->
                <div class="col" id="bank-list">
                    <form action="<?= site_url(ADMIN_AREA . '/settings/banks/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>

                        <?= $this->include('App\Modules\Banks\Views\_table') ?>
                    </form>
                </div>

                <!-- Filters -->
                <div class="col-auto" x-show="filtered" x-transition.duration.240ms>
                    <?= view_cell('Bonfire\Core\Cells\Filters::renderList', 'model=App\Modules\Banks\Models\BanksFilter target=#bank-list') ?>
                </div>
            </div>
        </div>

    </x-admin-box>

    
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
