<div id="tire-brand-category-list" hx-get="<?= url_to('tire-brand-category-table') ?>"
    hx-trigger="tireBrandCategoriesChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount   = count(array_filter($categories, static fn ($category): bool => (bool) $category->is_active));
    $inactiveCount = count($categories) - $activeCount;
    $basisLabels = [
        'premium' => lang('Tire.premiumPolicy'),
        'china'   => lang('Tire.chinaPolicy'),
        'custom'  => lang('Tire.customLimits'),
    ];
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-layer-group me-1"></i>
            <strong class="text-dark"><?= number_format(count($categories)) ?></strong> <?= lang('Tire.configuredBrandCategoriesCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2"><?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?></span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2"><?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?></span>
        </div>
    </div>

    <?php if (empty($categories)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-layer-group"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.noBrandCategories') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.noBrandCategoriesBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-policy-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-brand-category-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.brandCategoryId') ?></th>
                        <th scope="col"><?= lang('Tire.brandCategoryName') ?></th>
                        <th scope="col"><?= lang('Tire.policyBasis') ?></th>
                        <th scope="col"><?= lang('Tire.truckLimitKm') ?></th>
                        <th scope="col"><?= lang('Tire.totalLifeKm') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <?php
                        $active = (bool) $category->is_active;
                        $toggleLabel = $active ? lang('Tire.deactivateCategory') : lang('Tire.activateCategory');
                        $truckLimit = $category->effective_truck_limit_km;
                        $totalLife = $category->effective_total_life_km;
                        ?>
                        <tr>
                            <td class="text-nowrap small text-muted" data-label="<?= esc(lang('Tire.brandCategoryId')) ?>" data-order="<?= (int) $category->id ?>">
                                #<?= esc(str_pad((string) $category->id, 6, '0', STR_PAD_LEFT)) ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.brandCategoryName')) ?>">
                                <div class="fw-semibold text-dark"><?= esc($category->category_name) ?></div>
                                <?php if ($category->remarks): ?><div class="small text-muted text-truncate" title="<?= esc($category->remarks) ?>"><?= esc($category->remarks) ?></div><?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.policyBasis')) ?>">
                                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2"><?= esc($basisLabels[$category->policy_basis] ?? ucfirst((string) $category->policy_basis)) ?></span>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.truckLimitKm')) ?>">
                                <?= $truckLimit !== null ? number_format((int) $truckLimit) . ' km' : '—' ?>
                                <?php if ($category->policy_basis !== 'custom'): ?><div class="small text-muted"><?= lang('Tire.policyDefault') ?></div><?php endif; ?>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.totalLifeKm')) ?>">
                                <?= $totalLife !== null ? number_format((int) $totalLife) . ' km' : '—' ?>
                                <?php if ($category->policy_basis !== 'custom'): ?><div class="small text-muted"><?= lang('Tire.policyDefault') ?></div><?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <?php if ($canEdit): ?>
                                    <form hx-post="<?= url_to('tire-brand-category-toggle', esc($category->hash_id)) ?>" hx-target="#tire-brand-category-feedback" hx-swap="innerHTML">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="is_active" value="<?= $active ? 0 : 1 ?>">
                                        <button type="submit" class="tire-policy-switch <?= $active ? 'is-active' : 'is-inactive' ?>" role="switch"
                                            aria-checked="<?= $active ? 'true' : 'false' ?>" aria-label="<?= esc($toggleLabel . ': ' . $category->category_name) ?>">
                                            <span class="tire-policy-switch__track" aria-hidden="true"><span></span></span>
                                            <span class="tire-policy-switch__label"><?= $active ? lang('Tire.on') : lang('Tire.off') ?></span>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 <?= $active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>">
                                        <?= $active ? lang('Tire.active') : lang('Tire.inactive') ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap align-middle" data-label="<?= esc(lang('Tire.actions')) ?>">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed"
                                        data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>" aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . $category->category_name) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-brand-category-show', esc($category->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-brand-category-edit', esc($category->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('tire-brand-category-delete-modal', esc($category->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.delete') ?></a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
