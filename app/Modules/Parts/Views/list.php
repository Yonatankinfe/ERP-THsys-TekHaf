<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-2">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Parts.partTitle') ?></li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= lang('Parts.partTitle') ?></h1>
        </div>

        <p class="st-head__sub">Spare parts catalogue — pricing and stock on hand.</p>
    </div>

    <div class="st-head__actions">
        <?php if (auth()->user()->can('parts.create')): ?>
            <a href="<?= url_to('part-new') ?>" class="st-btn st-btn--primary">
                <i class="fas fa-plus" aria-hidden="true"></i><?= lang('Parts.newPart') ?>
            </a>
        <?php endif ?>
    </div>
</div>

<!-- ======================= Parts list card ======================= -->
<div class="st-lines mb-2">

    <!-- Toolbar: search left, page-length right. Both live outside DT's own
         layout and drive the table via its API — keeps the pill styling. -->
    <div class="st-lines__head">
        <div class="po-bom-search">
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="text" id="parts-search" class="po-bom-search__input"
                   placeholder="Search part number or name…" autocomplete="off"
                   aria-label="Search parts">
        </div>

        <label class="d-flex align-items-center gap-2 mb-0 small text-secondary">
            Per page
            <select id="parts-length" class="form-select form-select-sm w-auto rounded-pill">
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </label>
    </div>

    <div id="content-list">
        <?= $this->include('App\Modules\Parts\Views\_table') ?>
    </div>
</div>

<?php $this->endSection() ?>