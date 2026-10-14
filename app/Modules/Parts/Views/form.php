<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<?php $isEdit = ! is_null($part->id); ?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-2">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/parts') ?>"><?= lang('Parts.partTitle') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= $isEdit ? lang('Parts.editPart') : lang('Parts.newPart') ?>
                </li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= $isEdit ? lang('Parts.editPart') : lang('Parts.newPart') ?></h1>
        </div>

        <p class="st-head__sub">
            <?php if ($isEdit): ?>
                Editing <strong><?= esc($part->part_name) ?></strong>
                <span aria-hidden="true">·</span>
                <span class="st-node__code"><?= esc($part->part_number) ?></span>
            <?php else: ?>
                Create a spare part record used across inventory and billing.
            <?php endif ?>
        </p>
    </div>

    <div class="st-head__actions">
        <a href="<?= site_url(ADMIN_AREA . '/parts') ?>" class="st-btn st-btn--ghost">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>Back
        </a>
    </div>
</div>

<!-- Deleted-record banner (std. §15) -->
<?php if (isset($part) && $part->deleted_at !== null) : ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <i class="fas fa-triangle-exclamation flex-shrink-0" aria-hidden="true"></i>
        <span>
            <?= lang('Parts.partWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($part->deleted_at)->humanize() ?>.
            <a href="<?= url_to('recycler-restore', 'parts', $part->id) ?>"><?= lang('Parts.restorePart') ?></a>
        </span>
    </div>
<?php endif; ?>

<form id="part-form" autocomplete="off" method="post" action="<?= $adminLink . 'save' ?>">
    <?= csrf_field() ?>

    <?php if ($isEdit) : ?>
        <input type="hidden" name="id" value="<?= $part->id ?>">
        <input type="hidden" name="slug" value="<?= old('slug', $part->slug ?? '') ?>">
    <?php endif; ?>

    <!-- ======================= Part details card ======================= -->
    <div class="st-lines">

        <div class="st-lines__head">
            <div class="st-lines__head-text">
                <h2 class="st-lines__title">Part details</h2>
                <p class="st-lines__sub">Number, name, price and description.</p>
            </div>
        </div>

        <div class="p-3 p-md-4">

            <!-- Part number -->
            <div class="mb-3">
                <label for="part_number" class="form-label">
                    <?= lang('Parts.partNumber') ?> <span class="po-req" aria-hidden="true">*</span>
                </label>
                <input type="text" id="part_number" name="part_number"
                       class="form-control" autocomplete="off"
                       placeholder="e.g. WG9000361405"
                       hx-target="#part_number_error"
                       hx-post="<?= $adminLink . 'validateField/part_number' ?>"
                       value="<?= old('part_number', $part->part_number ?? '') ?>">
                <p id="part_number_error" class="text-danger small mb-0">
                    <?php if (has_error('part_number')) {
                        echo error('part_number');
                    } ?>
                </p>
            </div>

            <!-- Part name -->
            <div class="mb-3">
                <label for="part_name" class="form-label">
                    <?= lang('Parts.partName') ?> <span class="po-req" aria-hidden="true">*</span>
                </label>
                <input type="text" id="part_name" name="part_name"
                       class="form-control" autocomplete="off"
                       placeholder="Short, descriptive name"
                       hx-target="#title_error"
                       hx-post="<?= $adminLink . 'validateField/part_name' ?>"
                       value="<?= old('part_name', $part->part_name ?? '') ?>">
                <p id="title_error" class="text-danger small mb-0">
                    <?php if (has_error('part_name')) {
                        echo error('part_name');
                    } ?>
                </p>
            </div>

            <!-- Unit price -->
            <div class="mb-3">
                <label for="unit_price" class="form-label">
                    <?= lang('Parts.unitPrice') ?> <span class="po-req" aria-hidden="true">*</span>
                </label>
                <input type="text" id="unit_price" name="unit_price"
                       class="form-control" placeholder="0.00"
                       hx-target="#unit_price_error"
                       hx-post="<?= $adminLink . 'validateField/unit_price' ?>"
                       value="<?= old('unit_price', $part->unit_price ?? '') ?>">
                <p id="unit_price_error" class="text-danger small mb-0">
                    <?php if (has_error('unit_price')) {
                        echo error('unit_price');
                    } ?>
                </p>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">
                    <?= lang('Parts.description') ?>
                    <small class="text-secondary fw-normal">(optional)</small>
                </label>
                <textarea id="description" name="description"
                          class="form-control" rows="3"
                          hx-target="#description_error"
                          hx-post="<?= $adminLink . 'validateField/description' ?>"><?= old('description', $part->description ?? '') ?></textarea>
                <p id="description_error" class="text-danger small mb-0">
                    <?php if (has_error('description')) {
                        echo error('description');
                    } ?>
                </p>
            </div>

        </div>
    </div>

    <!-- ======================= Sticky action bar ======================= -->
    <div class="sg-sticky-actions">
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="<?= site_url(ADMIN_AREA . '/parts') ?>" class="st-btn st-btn--ghost">
                Cancel
            </a>
            <button type="submit" id="part-save-btn" class="st-btn st-btn--primary">
                <i class="fas fa-check" aria-hidden="true"></i><?= lang('Parts.savePart') ?>
            </button>
        </div>
    </div>
</form>

<script>
// Loading state (std. §17) — disable on submit to prevent double-saves.
document.getElementById('part-form').addEventListener('submit', function () {
    var btn = document.getElementById('part-save-btn');
    if (!btn) { return; }
    btn.disabled = true;
    btn.classList.add('opacity-50', 'pe-none');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>Saving…';
});
</script>

<?php $this->endSection() ?>