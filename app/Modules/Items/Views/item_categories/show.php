<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <a href="<?= site_url(ADMIN_AREA . '/items/categories') ?>" class="back">&larr; <?= lang('Items.itemCategories') ?></a>
            <h2 class="mb-0"><?= lang('Items.categoryLabel') ?>: <?= esc($category->name) ?></h2>
            <?php if (! empty($category->description)): ?>
                <p class="text-muted mb-0 small"><?= esc($category->description) ?></p>
            <?php endif; ?>
        </div>
    </div>
</x-page-head>

<x-admin-box>
    <?php if (! empty($generalParameters)): ?>
    <h5 class="mb-3"><?= lang('Items.generalParameters') ?></h5>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th><?= lang('Items.name') ?></th>
                        <th><?= lang('Items.unit') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($generalParameters as $parameter): ?>
                        <tr>
                            <td><?= esc($parameter->parameter_name) ?></td>
                            <td><?= esc($parameter->measurement_unit) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <?php if (! empty($groups)): ?>
    <!-- <hr class="my-4"> -->

    <h5 class="mb-3"><?= lang('Items.specificationGroups') ?></h5>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th><?= lang('Items.name') ?></th>
                        <th><?= lang('Items.unit') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($groups as $group): ?>
                        <?php $groupId = (int) ($group->id ?? 0); ?>
                        <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

                        <tr class="table-light">
                            <th colspan="2" class="fw-semibold"><?= esc($group->group_name) ?></th>
                        </tr>

                        <?php if (! empty($groupParameters)): ?>
                            <?php foreach ($groupParameters as $parameter): ?>
                                <tr>
                                    <td><?= esc($parameter->parameter_name) ?></td>
                                    <td><?= esc($parameter->measurement_unit) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-muted small fst-italic"><?= lang('Items.noParametersInThisGroup') ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    
    <?php endif; ?>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<?php $this->endSection() ?>
