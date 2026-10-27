<div id="tire-brand-list" hx-get="<?= url_to('tire-brand-table') ?>"
    hx-trigger="tireBrandsChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount   = count(array_filter($brands, static fn ($brand): bool => (bool) $brand->is_active));
    $inactiveCount = count($brands) - $activeCount;
    $basisLabels = [
        'premium' => lang('Tire.premiumPolicy'),
        'china'   => lang('Tire.chinaPolicy'),
        'custom'  => lang('Tire.customLimits'),
    ];
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-tag me-1"></i>
            <strong class="text-dark"><?= number_format(count($brands)) ?></strong> <?= lang('Tire.configuredBrandsCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2"><?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?></span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2"><?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?></span>
        </div>
    </div>

    <?php if (empty($brands)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-tag"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.noBrands') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.noBrandsBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-policy-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-brand-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.brandId') ?></th>
                        <th scope="col"><?= lang('Tire.brandName') ?></th>
                        <th scope="col"><?= lang('Tire.brandCategory') ?></th>
                        <th scope="col"><?= lang('Tire.truckLimitKm') ?></th>
                        <th scope="col"><?= lang('Tire.totalLifeKm') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($brands as $brand): ?>
                        <?php
                        $active = (bool) $brand->is_active;
                        $toggleLabel = $active ? lang('Tire.deactivateBrand') : lang('Tire.activateBrand');
                        $truckOverridden = $brand->truck_limit_km !== null;
                        $lifeOverridden = $brand->total_life_km !== null;
                        ?>
                        <tr>
                            <td class="text-nowrap small text-muted" data-label="<?= esc(lang('Tire.brandId')) ?>" data-order="<?= (int) $brand->id ?>">
                                #<?= esc(str_pad((string) $brand->id, 6, '0', STR_PAD_LEFT)) ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.brandName')) ?>">
                                <div class="fw-semibold text-dark"><?= esc($brand->brand_name) ?></div>
                                <?php if ($brand->remarks): ?><div class="small text-muted text-truncate" title="<?= esc($brand->remarks) ?>"><?= esc($brand->remarks) ?></div><?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.brandCategory')) ?>">
                                <div class="fw-medium"><?= esc($brand->category_name ?? '—') ?></div>
                                <?php if (isset($basisLabels[$brand->category_policy_basis])): ?>
                                    <span class="small text-muted"><?= esc($basisLabels[$brand->category_policy_basis]) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.truckLimitKm')) ?>">
                                <?= $brand->effective_truck_limit_km !== null ? number_format((int) $brand->effective_truck_limit_km) . ' km' : '—' ?>
                                <div class="small text-muted"><?= lang($truckOverridden ? 'Tire.limitOverridden' : 'Tire.limitInherited') ?></div>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.totalLifeKm')) ?>">
                                <?= $brand->effective_total_life_km !== null ? number_format((int) $brand->effective_total_life_km) . ' km' : '—' ?>
                                <div class="small text-muted"><?= lang($lifeOverridden ? 'Tire.limitOverridden' : 'Tire.limitInherited') ?></div>
                            </td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <?php if ($canEdit): ?>
                                    <form hx-post="<?= url_to('tire-brand-toggle', esc($brand->hash_id)) ?>" hx-target="#tire-brand-feedback" hx-swap="innerHTML">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="is_active" value="<?= $active ? 0 : 1 ?>">
                                        <button type="submit" class="tire-policy-switch <?= $active ? 'is-active' : 'is-inactive' ?>" role="switch"
                                            aria-checked="<?= $active ? 'true' : 'false' ?>" aria-label="<?= esc($toggleLabel . ': ' . $brand->brand_name) ?>">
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
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>" aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . $brand->brand_name) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-brand-show', esc($brand->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-brand-edit', esc($brand->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('tire-brand-delete-modal', esc($brand->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.delete') ?></a></li>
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
