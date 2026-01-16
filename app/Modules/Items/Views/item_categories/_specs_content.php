<?php /** @var \App\Modules\Items\Entities\ItemCategory $category */ ?>
<?php $categoryId = (int) ($category->id ?? 0); ?>

<?php if (! empty($errors ?? [])) : ?>
    <div class="alert alert-danger py-2 px-3 small mb-3">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<h6 class="text-uppercase text-muted small mb-2"><?= lang('Items.generalParameters') ?></h6>
<?php if (! empty($generalParameters)) : ?>
    <div class="table-responsive mb-3">
        <table class="table table-sm table-hover align-middle mb-0 specs-table">
            <thead>
                <tr>
                    <th style="width: 1.5rem;"></th>
                    <th><?= lang('Items.name') ?></th>
                    <th><?= lang('Items.unit') ?></th>
                    <th class="text-end"><?= lang('Items.actions') ?></th>
                </tr>
            </thead>
            <tbody class="js-parameters-sortable" data-group-id="0">
                <?php foreach ($generalParameters as $parameter) : ?>
                    <tr data-parameter-id="<?= $parameter->id ?>">
                        <td class="text-muted align-middle specs-drag-cell">
                            <i class="fas fa-grip-vertical specs-drag-handle"></i>
                        </td>
                        <td><?= esc($parameter->parameter_name) ?></td>
                        <td><?= esc($parameter->measurement_unit) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-link text-secondary p-0 js-edit-parameter"
                                        title="<?= esc(lang('Items.edit')) ?>"
                                        data-id="<?= $parameter->id ?>"
                                        data-name="<?= esc($parameter->parameter_name) ?>"
                                        data-unit="<?= esc($parameter->measurement_unit) ?>"
                                        data-group-id="0">
                                    <i class="fas fa-pen"></i>
                                </button>

                                <form method="post"
                                      action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/parameter/' . $parameter->id . '/delete') ?>"
                                      class="js-specs-form"
                                      data-specs-action="delete-parameter">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="fa fa-trash-can"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else : ?>
    <p class="text-muted small fst-italic mb-3"><?= lang('Items.noGeneralParametersYet') ?></p>
<?php endif; ?>

<hr class="my-3">

<?php if (! empty($groups)) : ?>
    <div class="js-spec-groups-sortable">
        <?php foreach ($groups as $group) : ?>
            <?php $groupId = (int) ($group->id ?? 0); ?>
            <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

            <section class="mb-3 pt-2 border-top js-spec-group" data-group-id="<?= $groupId ?>">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted specs-drag-handle me-1">
                            <i class="fas fa-grip-vertical"></i>
                        </span>
                        <h6 class="mb-0"><?= esc($group->group_name) ?></h6>

                        <button type="button"
                                class="btn btn-sm btn-link text-secondary p-0 js-edit-group"
                                title="<?= esc(lang('Items.edit')) ?>"
                                data-group-id="<?= $groupId ?>"
                                data-group-name="<?= esc($group->group_name) ?>"
                                data-group-order="<?= esc($group->display_order) ?>">
                            <i class="fas fa-pen"></i>
                        </button>

                        <form method="post"
                              action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/group/' . $groupId . '/delete') ?>"
                              class="js-specs-form"
                              data-specs-action="delete-group">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="fa fa-trash-can"></i></button>
                        </form>
                    </div>

                    <button class="btn btn-sm btn-link text-primary px-1" type="button" data-bs-toggle="collapse" data-bs-target="#addParameterFormGroup<?= $groupId ?>" aria-expanded="false" aria-controls="addParameterFormGroup<?= $groupId ?>">
                        <i class="fas fa-plus me-1"></i> <?= lang('Items.addParameter') ?>
                    </button>
                </div>

                <div class="collapse mb-2" id="addParameterFormGroup<?= $groupId ?>">
                    <form action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/parameter') ?>"
                          method="post"
                          class="js-specs-form"
                          data-specs-action="save-parameter">
                        <?= csrf_field() ?>
                        <input type="hidden" name="specification_group_id" value="<?= $groupId ?>">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label"><?= lang('Items.parameterName') ?></label>
                                <input type="text" name="parameter_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label"><?= lang('Items.unitOptional') ?></label>
                                <input type="text" name="measurement_unit" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="submit" class="btn btn-sm btn-primary"><?= lang('Items.save') ?></button>
                            </div>
                        </div>
                    </form>
                </div>

                <?php if (! empty($groupParameters)) : ?>
                    <div class="table-responsive mb-1">
                        <table class="table table-sm table-hover align-middle mb-0 specs-table">
                            <thead>
                                <tr>
                                    <th style="width: 1.5rem;"></th>
                                    <th><?= lang('Items.name') ?></th>
                                    <th><?= lang('Items.unit') ?></th>
                                    <th class="text-end"><?= lang('Items.actions') ?></th>
                                </tr>
                            </thead>
                            <tbody class="js-parameters-sortable" data-group-id="<?= $groupId ?>">
                                <?php foreach ($groupParameters as $parameter) : ?>
                                    <tr data-parameter-id="<?= $parameter->id ?>">
                                        <td class="text-muted align-middle specs-drag-cell">
                                            <i class="fas fa-grip-vertical specs-drag-handle"></i>
                                        </td>
                                        <td><?= esc($parameter->parameter_name) ?></td>
                                        <td><?= esc($parameter->measurement_unit) ?></td>
                                        <td class="text-end">
                                            <div class="d-inline-flex align-items-center gap-2">
                                                <button type="button"
                                                        class="btn btn-sm btn-link text-secondary p-0 js-edit-parameter"
                                                        title="<?= esc(lang('Items.edit')) ?>"
                                                        data-id="<?= $parameter->id ?>"
                                                        data-name="<?= esc($parameter->parameter_name) ?>"
                                                        data-unit="<?= esc($parameter->measurement_unit) ?>"
                                                        data-group-id="<?= $groupId ?>">
                                                    <i class="fas fa-pen"></i>
                                                </button>

                                                <form method="post"
                                                      action="<?= site_url(ADMIN_AREA . '/items/categories/' . $categoryId . '/specs/parameter/' . $parameter->id . '/delete') ?>"
                                                      class="js-specs-form"
                                                      data-specs-action="delete-parameter">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="fa fa-trash-can"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else : ?>
                    <p class="text-muted small fst-italic mb-1"><?= lang('Items.noParametersInThisGroupYet') ?></p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
<?php else : ?>
    <p class="text-muted small fst-italic mb-0"><?= lang('Items.noGroupsYet')?></p>
<?php endif; ?>
