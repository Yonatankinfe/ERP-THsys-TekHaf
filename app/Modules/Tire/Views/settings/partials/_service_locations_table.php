<div id="tire-service-location-list" hx-get="<?= url_to('tire-service-location-table') ?>"
    hx-trigger="tireServiceLocationsChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount = count(array_filter($serviceLocations, static fn ($location): bool => (bool) $location->is_active));
    $inactiveCount = count($serviceLocations) - $activeCount;
    $servicePointCount = count(array_filter($serviceLocations, static fn ($location): bool => (bool) $location->is_tire_service_point));
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-map-marker-alt me-1"></i>
            <strong class="text-dark"><?= number_format(count($serviceLocations)) ?></strong> <?= lang('Tire.configuredServiceLocationsCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                <?= number_format($servicePointCount) ?> <?= lang('Tire.approvedServicePointsCount') ?>
            </span>
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                <?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?>
            </span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                <?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?>
            </span>
        </div>
    </div>

    <?php if (empty($serviceLocations)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-map-marker-alt"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.emptyServiceLocationsHeading') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.emptyServiceLocationsBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-service-location-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-service-location-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.serviceLocationId') ?></th>
                        <th scope="col"><?= lang('Tire.branchName') ?></th>
                        <th scope="col"><?= lang('Tire.location') ?></th>
                        <th scope="col"><?= lang('Tire.tireServicePoint') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col"><?= lang('Tire.remarks') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($serviceLocations as $serviceLocation): ?>
                        <tr>
                            <td class="text-nowrap small text-muted" data-label="<?= esc(lang('Tire.serviceLocationId')) ?>" data-order="<?= (int) $serviceLocation->id ?>">
                                #<?= esc(str_pad((string) $serviceLocation->id, 6, '0', STR_PAD_LEFT)) ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.branchName')) ?>">
                                <span class="fw-medium"><?= esc($serviceLocation->branch_name) ?></span>
                            </td>
                            <td data-label="<?= esc(lang('Tire.location')) ?>"><?= esc($serviceLocation->location) ?></td>
                            <td data-label="<?= esc(lang('Tire.tireServicePoint')) ?>">
                                <?php if ($serviceLocation->is_tire_service_point): ?>
                                    <span class="badge badge-subtle theme-success"><?= lang('Tire.approved') ?></span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis"><?= lang('Tire.notApproved') ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <?php if ($serviceLocation->is_active): ?>
                                    <span class="badge badge-subtle theme-success"><?= lang('Tire.active') ?></span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis"><?= lang('Tire.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.remarks')) ?>">
                                <span class="d-inline-block text-truncate tire-service-location-remarks" title="<?= esc($serviceLocation->remarks ?? '') ?>">
                                    <?= esc($serviceLocation->remarks ?: '—') ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap align-middle" data-label="<?= esc(lang('Tire.actions')) ?>">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                        data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport"
                                        data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>"
                                        aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . $serviceLocation->branch_name) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#"
                                            hx-get="<?= url_to('tire-service-location-show', esc($serviceLocation->hash_id)) ?>"
                                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#"
                                                hx-get="<?= url_to('tire-service-location-edit', esc($serviceLocation->hash_id)) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#"
                                                hx-get="<?= url_to('tire-service-location-delete-modal', esc($serviceLocation->hash_id)) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Tire.delete') ?></a></li>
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
