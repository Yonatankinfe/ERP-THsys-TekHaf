<div id="tire-specification-list" hx-get="<?= url_to('tire-specification-table') ?>"
    hx-trigger="tireSpecificationsChanged from:body" hx-swap="outerHTML">
    <?php
    use App\Modules\Tire\Constants\TireAxleTypes;

    $activeCount = count(array_filter($specifications, static fn ($specification): bool => (bool) $specification->is_active));
    $inactiveCount = count($specifications) - $activeCount;
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-dharmachakra me-1"></i>
            <strong class="text-dark"><?= number_format(count($specifications)) ?></strong> <?= lang('Tire.configuredSpecificationsCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2"><?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?></span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2"><?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?></span>
        </div>
    </div>

    <?php if (empty($specifications)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-dharmachakra"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.noSpecifications') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.noSpecificationsBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-policy-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-specification-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.tireSpecification') ?></th>
                        <th scope="col"><?= lang('Tire.axleSuitability') ?></th>
                        <th scope="col"><?= lang('Tire.item') ?></th>
                        <th scope="col"><?= lang('Tire.expectedDistance') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($specifications as $specification): ?>
                        <?php $active = (bool) $specification->is_active; ?>
                        <tr>
                            <td data-label="<?= esc(lang('Tire.tireSpecification')) ?>">
                                <div class="fw-semibold text-dark"><?= esc(trim(($specification->brand_name ?? lang('Tire.unknownBrand')) . ' ' . $specification->tire_size . ' ' . $specification->ply_rating . ' PR ' . $specification->pattern)) ?></div>
                            </td>
                            <td data-label="<?= esc(lang('Tire.axleSuitability')) ?>">
                                <?php
                                $axleLabels = array_map(static fn (string $key): string => lang($key), TireAxleTypes::LABELS);
                                $typeAxles = array_filter(explode(',', (string) $specification->suitable_axle_types), static fn (string $axle): bool => isset($axleLabels[$axle]));
                                ?>
                                <?= esc(implode(', ', array_map(static fn (string $axle): string => $axleLabels[$axle], $typeAxles))) ?: '—' ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.item')) ?>">
                                <?php if (! empty($specification->item_id)): ?>
                                    <div class="fw-medium text-dark"><?= esc($specification->item_title ?: 'Inventory item #' . (int) $specification->item_id) ?></div>
                                    <?php if (! empty($specification->item_code)): ?><div class="small text-muted"><?= esc($specification->item_code) ?></div><?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Not linked</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.expectedDistance')) ?>"><?= esc(rtrim(rtrim(number_format((float) $specification->expected_distance_km, 2, '.', ','), '0'), '.')) ?> km</td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <span class="<?= $active ? 'badge badge-subtle theme-success' : 'badge badge-subtle theme-secondary' ?>">
                                    <?= $active ? lang('Tire.active') : lang('Tire.inactive') ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap align-middle" data-label="<?= esc(lang('Tire.actions')) ?>">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed"
                                        data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>" aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . ($specification->brand_name ?? '') . ' ' . $specification->tire_size) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-specification-show', esc($specification->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-specification-edit', esc($specification->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('tire-specification-delete-modal', esc($specification->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.delete') ?></a></li>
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
