<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <a href="<?= site_url(ADMIN_AREA . '/items') ?>" class="back">&larr; <?= lang('Items.itemTitle') ?></a>
            <h2 class="mb-0"><?= lang('Items.itemCategories') ?></h2>
        </div>
        <?php if (auth()->user()->can('items.create')): ?>
            <button type="button" class="btn btn-primary  rounded-pill" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <?= lang('Items.newCategory') ?>
            </button>
        <?php endif; ?>
    </div>
</x-page-head>

<x-admin-box>
    <div id="categories_table_wrapper">
        <?= view('App\\Modules\\Items\\Views\\item_categories\\_table', [
            'categories' => $categories,
            'pager'      => $pager,
            'adminLink'  => $adminLink,
        ]) ?>
    </div>
</x-admin-box>

<div id="modals-container"></div>

<?= view('App\\Modules\\Items\\Views\\item_categories\\_modal_form', [
    'adminLink' => $adminLink,
]) ?>

<?= view('App\\Modules\\Items\\Views\\item_categories\\_specs_modal') ?>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php $this->endSection() ?>
