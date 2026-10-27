<?php
$editing = $position !== null;
$action  = $editing
    ? url_to('tire-position-update', esc($position->hash_id))
    : url_to('tire-position-store');
$assetType = old('asset_type', $position->asset_type ?? 'truck');
$axleType  = old('axle_type', $position->axle_type ?? '');
$side      = old('side', $position->side ?? '');
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true"
    aria-labelledby="tirePositionModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-plus' ?>"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tirePositionModalTitle">
                            <?= $editing ? lang('Tire.editPosition') : lang('Tire.addPosition') ?>
                        </h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.positionModalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <?php if ($editing): ?>
                                <div class="mb-3">
                                    <span class="small text-muted"><?= lang('Tire.positionId') ?></span>
                                    <span class="badge rounded-pill bg-light text-secondary border ms-2">#<?= esc(str_pad((string) $position->id, 6, '0', STR_PAD_LEFT)) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="position_asset_type"><?= lang('Tire.assetType') ?> *</label>
                                    <select class="form-select rounded-3" id="position_asset_type" name="asset_type" required>
                                        <option value=""><?= lang('Tire.chooseAssetType') ?></option>
                                        <option value="truck" <?= $assetType === 'truck' ? 'selected' : '' ?>><?= lang('Tire.assetTruck') ?></option>
                                        <option value="trailer" <?= $assetType === 'trailer' ? 'selected' : '' ?>><?= lang('Tire.assetTrailer') ?></option>
                                        <option value="spare" <?= $assetType === 'spare' ? 'selected' : '' ?>><?= lang('Tire.assetSpare') ?></option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="position_code"><?= lang('Tire.positionCode') ?> *</label>
                                    <input class="form-control rounded-3 text-uppercase" id="position_code" name="position_code" type="text"
                                        maxlength="30" pattern="[A-Za-z0-9_-]+" placeholder="1-1L" required autocomplete="off"
                                        value="<?= esc(old('position_code', $position->position_code ?? '')) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="position_axle_type"><?= lang('Tire.axleType') ?> *</label>
                                    <select class="form-select rounded-3" id="position_axle_type" name="axle_type" required>
                                        <option value=""><?= lang('Tire.chooseAxleType') ?></option>
                                        <option value="steering" <?= $axleType === 'steering' ? 'selected' : '' ?>><?= lang('Tire.axleSteering') ?></option>
                                        <option value="drive" <?= $axleType === 'drive' ? 'selected' : '' ?>><?= lang('Tire.axleDrive') ?></option>
                                        <option value="trailer" <?= $axleType === 'trailer' ? 'selected' : '' ?>><?= lang('Tire.axleTrailer') ?></option>
                                        <option value="spare" <?= $axleType === 'spare' ? 'selected' : '' ?>><?= lang('Tire.axleSpare') ?></option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="position_side"><?= lang('Tire.side') ?></label>
                                    <select class="form-select rounded-3" id="position_side" name="side">
                                        <option value=""><?= lang('Tire.sideNotSpecified') ?></option>
                                        <option value="left" <?= $side === 'left' ? 'selected' : '' ?>><?= lang('Tire.sideLeft') ?></option>
                                        <option value="right" <?= $side === 'right' ? 'selected' : '' ?>><?= lang('Tire.sideRight') ?></option>
                                        <option value="center" <?= $side === 'center' ? 'selected' : '' ?>><?= lang('Tire.sideCenter') ?></option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium" for="position_description"><?= lang('Tire.description') ?></label>
                                    <textarea class="form-control rounded-3" id="position_description" name="description" rows="2" maxlength="2000"
                                        placeholder="<?= esc(lang('Tire.positionDescriptionPlaceholder')) ?>"><?= esc(old('description', $position->description ?? '')) ?></textarea>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch tire-policy-active-switch">
                                        <input class="form-check-input" id="position_is_active" name="is_active" type="checkbox" value="1"
                                            <?= old('is_active', $position->is_active ?? true) ? 'checked' : '' ?>>
                                        <div class="tire-policy-active-copy">
                                            <label class="form-check-label fw-medium" for="position_is_active"><?= lang('Tire.active') ?></label>
                                            <div class="form-text mt-0"><?= lang('Tire.inactivePositionHint') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                     <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.savePosition') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()">
                        <?= lang('Tire.cancel') ?>
                    </button>
                   
                </div>
            </form>
        </div>
    </div>
</div>
