<?php /** @var \App\Modules\Items\Entities\ItemCategory $category */ ?>
<?php $categoryId = (int) ($category->id ?? 0); ?>

<div class="d-flex justify-content-between align-items-center mb-2">
    <div class="d-flex align-items-center gap-2 small">
        <button class="btn btn-sm btn-link text-primary px-1" type="button" data-bs-toggle="collapse" data-bs-target="#addGeneralParameterForm" aria-expanded="false" aria-controls="addGeneralParameterForm">
            <i class="fas fa-plus me-1"></i> <?= lang('Items.generalParameter') ?>
        </button>
        <span class="text-muted">·</span>
        <button class="btn btn-sm btn-link text-secondary px-1" type="button" data-bs-toggle="collapse" data-bs-target="#addGroupForm" aria-expanded="false" aria-controls="addGroupForm">
            <i class="fas fa-layer-group me-1"></i> <?= lang('Items.group') ?>
        </button>
    </div>
</div>

<div class="collapse mb-3" id="addGeneralParameterForm">
    <form action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/parameter') ?>"
          method="post"
          class="js-specs-form"
          data-specs-action="save-general-parameter">
        <?= csrf_field() ?>
        <input type="hidden" name="specification_group_id" value="">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="general_parameter_name" class="form-label"><?= lang('Items.parameterName') ?></label>
                <input type="text" name="parameter_name" id="general_parameter_name" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4">
                <label for="general_measurement_unit" class="form-label"><?= lang('Items.unitOptional') ?></label>
                <input type="text" name="measurement_unit" id="general_measurement_unit" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-sm btn-primary"><?= lang('Items.save') ?></button>
            </div>
        </div>
    </form>
</div>

<div class="collapse mb-4" id="addGroupForm">
    <form action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/group') ?>"
          method="post"
          class="js-specs-form"
          data-specs-action="save-group">
        <?= csrf_field() ?>
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="group_name" class="form-label"><?= lang('Items.groupName') ?></label>
                <input type="text" name="group_name" id="group_name" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-4">
                <label for="group_display_order" class="form-label"><?= lang('Items.orderOptional') ?></label>
                <input type="number" name="display_order" id="group_display_order" class="form-control form-control-sm" min="0">
            </div>
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-sm btn-primary"><?= lang('Items.save') ?></button>
            </div>
        </div>
    </form>
</div>

<div id="categorySpecsContent">
    <?= view('App\\Modules\\Items\\Views\\item_categories\\_specs_content', [
        'category'          => $category,
        'groups'            => $groups,
        'generalParameters' => $generalParameters,
        'parametersByGroup' => $parametersByGroup,
        'errors'            => $errors ?? [],
    ]) ?>
</div>
