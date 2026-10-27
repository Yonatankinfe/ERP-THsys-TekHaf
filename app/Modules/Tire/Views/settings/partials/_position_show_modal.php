<?php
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
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block tire-policy-show-modal" id="modal" tabindex="-1" role="dialog"
    aria-modal="true" aria-labelledby="showTirePositionTitle" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas fa-grip-lines-vertical"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="showTirePositionTitle">
                            <?= esc($position->position_code) ?>
                        </h2>
                        <span class="small text-muted"><?= lang('Tire.positionId') ?> #<?= esc(str_pad((string) $position->id, 6, '0', STR_PAD_LEFT)) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.assetType') ?></div>
                                <div class="fw-semibold"><?= esc($assetLabels[$position->asset_type] ?? ucfirst((string) $position->asset_type)) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.axleType') ?></div>
                                <div class="fw-semibold"><?= esc($axleLabels[$position->axle_type] ?? ucfirst((string) $position->axle_type)) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.side') ?></div>
                                <div class="fw-semibold"><?= esc($sideLabels[$position->side] ?? lang('Tire.sideNotSpecified')) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.status') ?></div>
                                <span class="badge rounded-pill px-3 py-2 <?= $position->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>">
                                    <?= $position->is_active ? lang('Tire.active') : lang('Tire.inactive') ?>
                                </span>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted mb-1"><?= lang('Tire.description') ?></div>
                                <div><?= $position->description ? nl2br(esc($position->description)) : lang('Tire.noDescription') ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.created') ?></div>
                                <div class="small"><?= $position->created_at ? esc(date('M d, Y H:i', strtotime((string) $position->created_at))) : '—' ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.lastUpdated') ?></div>
                                <div class="small"><?= $position->updated_at ? esc(date('M d, Y H:i', strtotime((string) $position->updated_at))) : '—' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()">
                    <?= lang('Tire.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>
