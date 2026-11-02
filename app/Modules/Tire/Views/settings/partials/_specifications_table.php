<div id="tire-type-list" hx-get="<?= url_to('tire-type-table') ?>"
    hx-trigger="tireTypesChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount = count(array_filter($types, static fn ($type): bool => (bool) $type->is_active));
    $inactiveCount = count($types) - $activeCount;
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-dharmachakra me-1"></i>
            <strong class="text-dark"><?= number_format(count($types)) ?></strong> <?= lang('Tire.configuredTypesCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2"><?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?></span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2"><?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?></span>
        </div>
    </div>

    <?php if (empty($types)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-dharmachakra"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.noTypes') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.noTypesBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-policy-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-type-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.typeId') ?></th>
                        <th scope="col"><?= lang('Tire.tireSpecification') ?></th>
                        <th scope="col"><?= lang('Tire.axleSuitability') ?></th>
                        <th scope="col"><?= lang('Tire.tubeType') ?></th>
                        <th scope="col"><?= lang('Tire.standardPressure') ?></th>
                        <th scope="col"><?= lang('Tire.expectedDistance') ?></th>
                        <th scope="col"><?= lang('Tire.minimumTruckTread') ?></th>
                        <th scope="col"><?= lang('Tire.minimumTrailerTread') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($types as $type): ?>
                        <?php $active = (bool) $type->is_active; ?>
                        <tr>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.typeId')) ?>">#<?= esc(str_pad((string) $type->id, 6, '0', STR_PAD_LEFT)) ?></td>
                            <td data-label="<?= esc(lang('Tire.tireSpecification')) ?>">
                                <div class="fw-semibold text-dark"><?= esc(trim(($type->brand_name ?? lang('Tire.unknownBrand')) . ' ' . $type->tire_size . ' ' . $type->ply_rating . ' PR ' . $type->pattern)) ?></div>
                                <?php if ($type->description): ?><div class="small text-muted text-truncate" title="<?= esc($type->description) ?>"><?= esc($type->description) ?></div><?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.axleSuitability')) ?>">
                                <?php
                                $axleLabels = ['steering' => lang('Tire.axleSteering'), 'drive' => lang('Tire.axleDrive'), 'trailer' => lang('Tire.axleTrailer'), 'spare' => lang('Tire.axleSpare')];
                                $typeAxles = array_filter(explode(',', (string) $type->suitable_axle_types), static fn (string $axle): bool => isset($axleLabels[$axle]));
                                ?>
                                <?= esc(implode(', ', array_map(static fn (string $axle): string => $axleLabels[$axle], $typeAxles))) ?: '—' ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.tubeType')) ?>"><?= esc(lang($type->tube_type === 'tube' ? 'Tire.tube' : 'Tire.tubeless')) ?></td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.standardPressure')) ?>">
                                <?= $type->effective_standard_pressure !== null ? esc(rtrim(rtrim(number_format((float) $type->effective_standard_pressure, 2, '.', ','), '0'), '.')) . ' ' . esc($type->standard_pressure_unit) : '—' ?>
                                <div class="small text-muted"><?= lang($type->standard_pressure !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></div>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.expectedDistance')) ?>"><?= esc(rtrim(rtrim(number_format((float) $type->expected_distance_km, 2, '.', ','), '0'), '.')) ?> km</td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.minimumTruckTread')) ?>">
                                <?= $type->effective_minimum_truck_tread_mm !== null ? esc(rtrim(rtrim(number_format((float) $type->effective_minimum_truck_tread_mm, 2, '.', ','), '0'), '.')) . ' ' . esc($type->minimum_truck_tread_unit) : '—' ?>
                                <div class="small text-muted"><?= lang($type->minimum_truck_tread_mm !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></div>
                            </td>
                            <td class="text-nowrap" data-label="<?= esc(lang('Tire.minimumTrailerTread')) ?>">
                                <?= $type->effective_minimum_trailer_tread_mm !== null ? esc(rtrim(rtrim(number_format((float) $type->effective_minimum_trailer_tread_mm, 2, '.', ','), '0'), '.')) . ' ' . esc($type->minimum_trailer_tread_unit) : '—' ?>
                                <div class="small text-muted"><?= lang($type->minimum_trailer_tread_mm !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></div>
                            </td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <span class="<?= $active ? 'badge badge-subtle theme-success' : 'badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis' ?>">
                                    <?= $active ? lang('Tire.active') : lang('Tire.inactive') ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap align-middle" data-label="<?= esc(lang('Tire.actions')) ?>">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed"
                                        data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>" aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . ($type->brand_name ?? '') . ' ' . $type->tire_size) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-type-show', esc($type->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#" hx-get="<?= url_to('tire-type-edit', esc($type->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#" hx-get="<?= url_to('tire-type-delete-modal', esc($type->hash_id)) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= lang('Tire.delete') ?></a></li>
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
