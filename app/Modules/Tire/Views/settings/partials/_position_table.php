<div id="tire-position-list" hx-get="<?= url_to('tire-position-table') ?>"
    hx-trigger="tirePositionsChanged from:body" hx-swap="outerHTML">
    <?php
    $activeCount   = count(array_filter($positions, static fn ($position): bool => (bool) $position->is_active));
    $inactiveCount = count($positions) - $activeCount;
    $assetLabels = [
        'truck'   => lang('Tire.assetTruck'),
        'trailer' => lang('Tire.assetTrailer'),
        'spare'   => lang('Tire.assetSpare'),
    ];
    $axleLabels = [
        'steering' => lang('Tire.axleSteering'),
        'drive'    => lang('Tire.axleDrive'),
        'trailer'  => lang('Tire.axleTrailer'),
        'spare'    => lang('Tire.axleSpare'),
    ];
    $sideLabels = [
        'left'   => lang('Tire.sideLeft'),
        'right'  => lang('Tire.sideRight'),
        'center' => lang('Tire.sideCenter'),
    ];
    ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 tire-policy-summary">
        <span class="small text-muted">
            <i class="fas fa-grip-lines-vertical me-1"></i>
            <strong class="text-dark"><?= number_format(count($positions)) ?></strong> <?= lang('Tire.configuredPositionsCount') ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                <?= number_format($activeCount) ?> <?= lang('Tire.activeCount') ?>
            </span>
            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                <?= number_format($inactiveCount) ?> <?= lang('Tire.inactiveCount') ?>
            </span>
        </div>
    </div>

    <?php if (empty($positions)): ?>
        <div class="tire-policy-empty text-center py-5 px-3">
            <div class="tire-policy-empty__icon mx-auto mb-3"><i class="fas fa-grip-lines-vertical"></i></div>
            <h4 class="h5 fw-bold mb-2"><?= lang('Tire.emptyPositionsHeading') ?></h4>
            <p class="text-muted mb-0"><?= lang('Tire.emptyPositionsBody') ?></p>
        </div>
    <?php else: ?>
        <div class="tire-position-table-wrap table-responsive">
            <table class="table align-middle mb-0" id="tire-position-table" dir="ltr">
                <thead>
                    <tr>
                        <th scope="col"><?= lang('Tire.positionId') ?></th>
                        <th scope="col"><?= lang('Tire.assetType') ?></th>
                        <th scope="col"><?= lang('Tire.positionCode') ?></th>
                        <th scope="col"><?= lang('Tire.axleType') ?></th>
                        <th scope="col"><?= lang('Tire.side') ?></th>
                        <th scope="col"><?= lang('Tire.status') ?></th>
                        <th scope="col" class="text-end" style="width:90px;"><?= lang('Tire.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($positions as $position): ?>
                        <?php
                        $active      = (bool) $position->is_active;
                        $toggleLabel = $active ? lang('Tire.deactivatePosition') : lang('Tire.activatePosition');
                        ?>
                        <tr>
                            <td class="text-nowrap small text-muted" data-label="<?= esc(lang('Tire.positionId')) ?>" data-order="<?= (int) $position->id ?>">
                                #<?= esc(str_pad((string) $position->id, 6, '0', STR_PAD_LEFT)) ?>
                            </td>
                            <td data-label="<?= esc(lang('Tire.assetType')) ?>">
                                <span class="badge rounded-pill tire-position-asset tire-position-asset--<?= esc($position->asset_type) ?>">
                                    <?= esc($assetLabels[$position->asset_type] ?? ucfirst((string) $position->asset_type)) ?>
                                </span>
                            </td>
                            <td data-label="<?= esc(lang('Tire.positionCode')) ?>">
                                <div class="tire-position-code-cell">
                                    <code class="tire-policy-code"><?= esc($position->position_code) ?></code>
                                    <?php if ($position->description): ?>
                                        <div class="small text-muted text-truncate tire-position-description" title="<?= esc($position->description) ?>">
                                            <?= esc($position->description) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td data-label="<?= esc(lang('Tire.axleType')) ?>"><?= esc($axleLabels[$position->axle_type] ?? ucfirst((string) $position->axle_type)) ?></td>
                            <td data-label="<?= esc(lang('Tire.side')) ?>"><?= esc($sideLabels[$position->side] ?? lang('Tire.sideNotSpecified')) ?></td>
                            <td data-label="<?= esc(lang('Tire.status')) ?>">
                                <?php if ($canEdit): ?>
                                    <form class="tire-position-toggle-form" hx-post="<?= url_to('tire-position-toggle', esc($position->hash_id)) ?>"
                                        hx-target="#tire-position-feedback" hx-swap="innerHTML">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="is_active" value="<?= $active ? 0 : 1 ?>">
                                        <button type="submit" class="tire-policy-switch <?= $active ? 'is-active' : 'is-inactive' ?>"
                                            role="switch" aria-checked="<?= $active ? 'true' : 'false' ?>"
                                            aria-label="<?= esc($toggleLabel . ': ' . $position->position_code) ?>">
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
                                    <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                        data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport"
                                        data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true"
                                        title="<?= esc(lang('Tire.actionsMenu')) ?>"
                                        aria-label="<?= esc(lang('Tire.actionsMenu') . ': ' . $position->position_code) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="#"
                                            hx-get="<?= url_to('tire-position-show', esc($position->hash_id)) ?>"
                                            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Tire.show') ?></a></li>
                                        <?php if ($canEdit): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="#"
                                                hx-get="<?= url_to('tire-position-edit', esc($position->hash_id)) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"><?= lang('Tire.edit') ?></a></li>
                                        <?php endif; ?>
                                        <?php if ($canDelete): ?>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item text-danger" href="#"
                                                hx-get="<?= url_to('tire-position-delete-modal', esc($position->hash_id)) ?>"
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
