<div class="table-responsive">
    <table class="table table-sm table-hover" style="width:100%;">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col"><?= lang('Items.name') ?></th>
                <th scope="col"><?= lang('Items.description') ?></th>
                <th scope="col" ><?= lang('Items.actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if (! empty($categories) && count($categories)) : ?>
                <?php foreach ($categories as $index => $category) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <a href="#"
                               class="category-specs-link"
                               data-category-id="<?= $category->id ?>"
                               data-category-name="<?= esc($category->name) ?>">
                                <?= esc($category->name) ?>
                            </a>
                        </td>
                        <td><?= esc($category->description) ?></td>
                        <td class="justify-content-end">
                            <?php if (auth()->user()->can('items.edit') || auth()->user()->can('items.delete') || auth()->user()->can('items.list')): ?>
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false"></button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a href="<?= site_url(ADMIN_AREA . '/items/categories/' . $category->id . '/show') ?>"
                                               class="dropdown-item">
                                                <?= lang('Items.view') ?>
                                            </a>
                                        </li> 

                                        <li>
                                            <a href="#"
                                               class="dropdown-item category-specs-link"
                                               data-category-id="<?= $category->id ?>"
                                               data-category-name="<?= esc($category->name) ?>">
                                                <?= lang('Items.specifications') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>

                                        <?php if (auth()->user()->can('items.edit')): ?>
                                            <li>
                                                <a href="#"
                                                   class="dropdown-item"
                                                   data-bs-toggle="modal"
                                                   data-bs-target="#categoryModal"
                                                   data-id="<?= $category->id ?>"
                                                   data-name="<?= esc($category->name) ?>"
                                                   data-description="<?= esc($category->description) ?>">
                                                    <?= lang('Bonfire.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if (auth()->user()->can('items.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a href="#"
                                                   class="dropdown-item"
                                                   hx-get="<?= $adminLink . $category->id . '/delete-confirm' ?>"
                                                   hx-target="#modals-container"
                                                   hx-swap="innerHTML">
                                                    <?= lang('Bonfire.delete') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="text-center text-muted"><?= lang('Items.noCategoriesFound') ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

