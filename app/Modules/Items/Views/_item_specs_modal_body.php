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

<?php if (! empty($copyItems ?? [])) : ?>
    <?php
        $copyItemsData   = [];
        $selectedDisplay = '';

        foreach ($copyItems as $copyItem) {
            $copyId  = (int) ($copyItem->id ?? 0);
            $display = trim(($copyItem->code ?? '') . ' - ' . ($copyItem->title ?? ''));

            $copyItemsData[] = [
                'id'   => $copyId,
                'text' => $display,
            ];

            if (isset($copiedFromId) && $copiedFromId === $copyId) {
                $selectedDisplay = $display;
            }
        }

        $copyItemsJson = json_encode($copyItemsData);
    ?>

    <div class="d-flex justify-content-end align-items-center mt-2 mb-2" data-copy-specs-wrapper="1">
        <label for="copyFromItemSearch" class="me-2 small text-muted mb-0">Copy specs from:</label>
        <div class="position-relative">
            <div class="input-group input-group-sm w-auto">
                <input
                    type="text"
                    id="copyFromItemSearch"
                    class="form-control form-control-sm"
                    autocomplete="off"
                    placeholder="Type code or title..."
                    value="<?= esc($selectedDisplay) ?>"
                    data-copy-items='<?= esc($copyItemsJson, 'attr') ?>'
                >
                <span class="input-group-text">
                    <i class="fas fa-copy"></i>
                </span>
            </div>
            <div id="copyFromItemSuggestions" class="dropdown-menu w-100 shadow-sm mt-1 d-none"></div>
        </div>
        <input
            type="hidden"
            id="copyFromItemId"
            name="copy_from"
            value="<?= isset($copiedFromId) && $copiedFromId ? (int) $copiedFromId : '' ?>"
            hx-get="<?= site_url(ADMIN_AREA . '/items/' . $itemId . '/specs') ?>"
            hx-target="#itemSpecsBody"
            hx-swap="innerHTML"
            hx-trigger="change"
        >
    </div>
<?php endif; ?>

<form
    id="itemSpecsForm"
    hx-post="<?= site_url(ADMIN_AREA . '/items/' . $itemId . '/specs') ?>"
    hx-target="#itemSpecsBody"
    hx-swap="innerHTML"
    hx-disabled-elt="#itemSpecsForm input, #itemSpecsForm button"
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
        <button type="submit" class="btn rounded-pill btn-md btn-primary">
            <?= lang('Items.save') ?>
        </button>
    </div>
</form>
