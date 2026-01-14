<?php /** @var \App\Modules\Items\Entities\Item $item */ ?>
<?php /** @var \App\Modules\Items\Entities\ItemCategory|null $category */ ?>

<?php $itemId = (int) ($item->id ?? 0); ?>

<div class="mb-2">
    <div class="small text-muted mb-1 d-flex justify-content-between align-items-center">
        <div>
            <?= lang('Items.itemTitle') ?>:
            <span class="fw-semibold"><?= esc($item->title) ?></span>
            <span class="text-muted">(<?= esc($item->code) ?>)</span>
        </div>

        <?php if ($itemId > 0) : ?>
            <a href="<?= url_to('item-specs-print', $itemId) ?>"
               target="_blank"
               class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="fas fa-print me-1"></i>
                <?= lang('Items.specifications') ?>
            </a>
        <?php endif; ?>
    </div>

    <?php if (! empty($category)) : ?>
        <div class="small text-muted mt-1">
            <?= lang('Items.categoryLabel') ?>:
            <span class="badge bg-primary"><?= esc($category->name) ?></span>
        </div>
    <?php endif; ?>
</div>

<?php $hasAnyValue = false; ?>

<?php if (! empty($generalParameters) || ! empty($groups)) : ?>
    <div class="table-responsive mt-2">
        <table class="table table-sm table-hover align-middle mb-0 specs-table">
            <thead>
                <tr>
                    <th><?= lang('Items.name') ?></th>
                    <th><?= lang('Items.value') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $generalHasAny = false; ?>

                <?php if (! empty($generalParameters)) : ?>
                    <?php foreach ($generalParameters as $parameter) : ?>
                        <?php $paramId  = (int) $parameter->id; ?>
                        <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                        <?php
                            $rawValue = trim((string) ($existing->specification_value ?? ''));
                            if ($rawValue === '') {
                                continue;
                            }
                            $unit         = (string) ($parameter->measurement_unit ?? '');
                            $valueWithUnit = trim($rawValue . ($unit !== '' ? ' ' . $unit : ''));
                        ?>

                        <?php if (! $generalHasAny) : ?>
                            <tr class="table-light">
                                <td colspan="2" class="fw-semibold small text-uppercase">
                                    <?= lang('Items.generalParameters') ?>
                                </td>
                            </tr>
                            <?php $generalHasAny = true; ?>
                        <?php endif; ?>

                        <tr>
                            <td><?= esc($parameter->parameter_name) ?></td>
                            <td><?= esc($valueWithUnit) ?></td>
                        </tr>

                        <?php $hasAnyValue = true; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (! empty($groups)) : ?>
                    <?php foreach ($groups as $group) : ?>
                        <?php $groupId         = (int) ($group->id ?? 0); ?>
                        <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>
                        <?php $groupHasAny     = false; ?>

                        <?php if (! empty($groupParameters)) : ?>
                            <?php foreach ($groupParameters as $parameter) : ?>
                                <?php $paramId  = (int) $parameter->id; ?>
                                <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                                <?php
                                    $rawValue = trim((string) ($existing->specification_value ?? ''));
                                    if ($rawValue === '') {
                                        continue;
                                    }
                                    $unit          = (string) ($parameter->measurement_unit ?? '');
                                    $valueWithUnit = trim($rawValue . ($unit !== '' ? ' ' . $unit : ''));
                                ?>

                                <?php if (! $groupHasAny) : ?>
                                    <tr class="table-light">
                                        <td colspan="2" class="fw-semibold small text-uppercase">
                                            <?= esc($group->group_name) ?>
                                        </td>
                                    </tr>
                                    <?php $groupHasAny = true; ?>
                                <?php endif; ?>

                                <tr>
                                    <td><?= esc($parameter->parameter_name) ?></td>
                                    <td><?= esc($valueWithUnit) ?></td>
                                </tr>

                                <?php $hasAnyValue = true; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (! $hasAnyValue) : ?>
                    <tr>
                        <td colspan="2" class="text-muted text-center">
                            <?= lang('Items.noSpecificationsForItem') ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php else : ?>
    <p class="text-muted mb-0">
        <?= lang('Items.noSpecificationsForItem') ?>
    </p>
<?php endif; ?>
