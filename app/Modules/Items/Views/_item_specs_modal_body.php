<?php /** @var \App\Modules\Items\Entities\Item $item */ ?>
<?php /** @var \App\Modules\Items\Entities\ItemCategory $category */ ?>
<?php $itemId = (int) ($item->id ?? 0); ?>
<?php $categoryId = (int) ($category->id ?? 0); ?>

<div class="mb-2">
    <div class="small text-muted mb-1">
        <?= lang('Items.itemTitle') ?>:
        <span class="fw-semibold"><?= esc($item->title) ?></span>
        <span class="text-muted">(<?= esc($item->code) ?>)</span>
    </div>
    <div class="small text-muted">
        <?= lang('Items.categoryLabel') ?>:
        <span class="badge bg-primary"><?= esc($category->name) ?></span>
    </div>
</div>

<form
    id="itemSpecsForm"
    hx-post="<?= site_url(ADMIN_AREA . '/items/' . $itemId . '/specs') ?>"
    hx-target="#itemSpecsBody"
    hx-swap="innerHTML"
>
    <?= csrf_field() ?>

    <?php if (! empty($generalParameters)) : ?>
    <div class="mt-3">
        <h6 class="text-uppercase text-muted small mb-2"><?= lang('Items.generalParameters') ?></h6>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-hover align-middle mb-0 specs-table">
                    <thead>
                        <tr>
                            <th><?= lang('Items.name') ?></th>
                            <th><?= lang('Items.unit') ?></th>
                            <th><?= lang('Items.value') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($generalParameters as $parameter) : ?>
                            <?php $paramId = (int) $parameter->id; ?>
                            <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                            <tr>
                                <td><?= esc($parameter->parameter_name) ?></td>
                                <td><?= esc($parameter->measurement_unit) ?></td>
                                <td style="min-width: 140px;">
                                    <input type="text"
                                           name="spec_values[<?= $paramId ?>]"
                                           class="form-control form-control-sm"
                                           value="<?= esc($existing->specification_value ?? '') ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
  
        <?php endif; ?>
    </div>

    <?php if (! empty($groups)) : ?>
        <hr class="my-3">

        <?php foreach ($groups as $group) : ?>
            <?php $groupId = (int) ($group->id ?? 0); ?>
            <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

            <section class="mb-3 pt-2 border-top">
                <h6 class="mb-2"><?= esc($group->group_name) ?></h6>

                <?php if (! empty($groupParameters)) : ?>
                    <div class="table-responsive mb-1">
                        <table class="table table-sm table-hover align-middle mb-0 specs-table">
                            <thead>
                                <tr>
                                    <th><?= lang('Items.name') ?></th>
                                    <th><?= lang('Items.unit') ?></th>
                                    <th><?= lang('Items.value') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($groupParameters as $parameter) : ?>
                                    <?php $paramId = (int) $parameter->id; ?>
                                    <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                                    <tr>
                                        <td><?= esc($parameter->parameter_name) ?></td>
                                        <td><?= esc($parameter->measurement_unit) ?></td>
                                        <td style="min-width: 140px;">
                                            <input type="text"
                                                   name="spec_values[<?= $paramId ?>]"
                                                   class="form-control form-control-sm"
                                                   value="<?= esc($existing->specification_value ?? '') ?>">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
               
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="mt-3 text-end">
        <button type="submit" class="btn btn-sm btn-primary">
            <?= lang('Items.save') ?>
        </button>
    </div>
</form>
